<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

// Validation du recensement par les responsables :
//  - CDS (Commissaire de District) : unités de son district
//  - CSR (Commissaire Scout Régional) : unités de sa région
// Chaque niveau donne sa propre décision (table ValidationUnite, une ligne par unité et par niveau).
// Pas de ligne pour un niveau = décision « en attente ».
class Validation_model extends CI_Model
{
	const ECHECS_MAX = 5;          // tentatives de connexion ratées avant blocage
	const MINUTES_BLOCAGE = 15;    // durée du blocage

	public static $statuts = array(
		'en_attente' => 'En attente',
		'valide' => 'Validée',
		'rejete' => 'Rejetée',
		'inconnu' => 'Inconnue',
	);

	// ---------- Comptes ----------

	public function responsableParLogin($login)
	{
		$query = $this->db->query('SELECT * FROM ResponsableRecensement WHERE login = ?', array($login));
		$resultat = $query->row_array();
		return $resultat ? $resultat : null;
	}

	public function responsable($id)
	{
		$query = $this->db->query('SELECT * FROM ResponsableRecensement WHERE idResponsable = ? AND actif = 1', array($id));
		$resultat = $query->row_array();
		return $resultat ? $resultat : null;
	}

	public function estBloque($responsable)
	{
		return $responsable['bloqueJusqua'] !== null AND strtotime($responsable['bloqueJusqua']) > time();
	}

	public function connexionReussie($id)
	{
		$this->db->query('UPDATE ResponsableRecensement SET echecs = 0, bloqueJusqua = NULL, derniereConnexion = NOW() WHERE idResponsable = ?', array($id));
	}

	public function connexionRatee($id)
	{
		$this->db->query('UPDATE ResponsableRecensement
			SET echecs = echecs + 1,
				bloqueJusqua = IF(echecs >= ?, DATE_ADD(NOW(), INTERVAL ? MINUTE), bloqueJusqua),
				echecs = IF(echecs >= ?, 0, echecs)
			WHERE idResponsable = ?', array(self::ECHECS_MAX, self::MINUTES_BLOCAGE, self::ECHECS_MAX, $id));
	}

	// ---------- Unités ----------

	// Condition SQL limitant les unités au périmètre du responsable
	private function perimetre($responsable, &$params)
	{
		if($responsable['type'] == 'CDS'){
			$params[] = $responsable['district'];
			return 'Unite.district = ?';
		}
		$params[] = $responsable['region'];
		return 'Unite.region = ?';
	}

	// Alias SQL de la décision du niveau du responsable connecté
	private function monNiveau($responsable)
	{
		return $responsable['type'] == 'CDS' ? 'vCDS' : 'vCSR';
	}

	// $filtres : 'statut' (clé de $statuts, décision de MON niveau) et 'district' (CSR uniquement)
	// Le CSR voit la décision du CDS ; le CDS ne voit PAS celle du CSR (colonnes renvoyées à NULL).
	public function unites($responsable, $filtres = array())
	{
		$params = array();
		$colonnesCSR = $responsable['type'] == 'CSR'
			? 'vCSR.statut AS statutCSR, vCSR.commentaire AS commentaireCSR, vCSR.dateValidation AS dateCSR'
			: 'NULL AS statutCSR, NULL AS commentaireCSR, NULL AS dateCSR';
		$sql = "SELECT Unite.*, EncadrementUnite.chefUnite, EncadrementUnite.adjoint, EncadrementUnite.telephoneAdjoint,
				EncadrementUnite.assistant1, EncadrementUnite.assistant2,
				Region.nomRegion, District.nomDistrict, Branche.intituleBranche, Commune.nomCommune, Arrondissement.nomArrondissement,
				vCDS.statut AS statutCDS, vCDS.commentaire AS commentaireCDS, vCDS.dateValidation AS dateCDS,
				".$colonnesCSR."
			FROM Unite
			LEFT JOIN EncadrementUnite ON EncadrementUnite.unite = Unite.idUnite
			LEFT JOIN Region ON Region.idRegion = Unite.region
			LEFT JOIN District ON District.idDistrict = Unite.district
			LEFT JOIN Branche ON Branche.idBranche = Unite.branche
			LEFT JOIN Commune ON Commune.idCommune = Unite.commune
			LEFT JOIN Arrondissement ON Arrondissement.idArrondissement = Unite.arrondisement
			LEFT JOIN ValidationUnite vCDS ON vCDS.unite = Unite.idUnite AND vCDS.niveau = 'CDS'
			LEFT JOIN ValidationUnite vCSR ON vCSR.unite = Unite.idUnite AND vCSR.niveau = 'CSR'
			WHERE ".$this->perimetre($responsable, $params);

		if($responsable['type'] == 'CSR' AND !empty($filtres['district'])){
			$sql .= ' AND Unite.district = ?';
			$params[] = intval($filtres['district']);
		}
		if(!empty($filtres['statut']) AND isset(self::$statuts[$filtres['statut']])){
			if($filtres['statut'] == 'en_attente'){
				$sql .= ' AND '.$this->monNiveau($responsable).'.statut IS NULL';
			}else{
				$sql .= ' AND '.$this->monNiveau($responsable).'.statut = ?';
				$params[] = $filtres['statut'];
			}
		}
		$sql .= ' ORDER BY District.nomDistrict ASC, Branche.idBranche ASC, Unite.nomUnite ASC';
		$query = $this->db->query($sql, $params);
		return ($query->result_array());
	}

	// Nombre d'unités par décision (du niveau du responsable) dans son périmètre
	public function compteurs($responsable)
	{
		$params = array($responsable['type']);
		$sql = "SELECT COUNT(Unite.idUnite) AS total,
				COALESCE(SUM(v.statut IS NULL),0) AS en_attente,
				COALESCE(SUM(v.statut = 'valide'),0) AS valide,
				COALESCE(SUM(v.statut = 'rejete'),0) AS rejete,
				COALESCE(SUM(v.statut = 'inconnu'),0) AS inconnu,
				COALESCE(SUM(Unite.effectifFemme),0) AS filles,
				COALESCE(SUM(Unite.effectifHomme),0) AS garcons
			FROM Unite
			LEFT JOIN ValidationUnite v ON v.unite = Unite.idUnite AND v.niveau = ?
			WHERE ";
		$sql .= $this->perimetre($responsable, $params);
		$query = $this->db->query($sql, $params);
		return $query->row_array();
	}

	// Districts de la région (filtre du CSR)
	public function districts($responsable)
	{
		$query = $this->db->query('SELECT idDistrict, TRIM(nomDistrict) AS nomDistrict FROM District WHERE region = ? ORDER BY TRIM(nomDistrict) ASC', array($responsable['region']));
		return ($query->result_array());
	}

	public function uniteDansPerimetre($idUnite, $responsable)
	{
		$params = array($idUnite);
		$sql = 'SELECT idUnite FROM Unite WHERE idUnite = ? AND '.$this->perimetre($responsable, $params);
		$query = $this->db->query($sql, $params);
		return (sizeof($query->result_array()) == 1);
	}

	// Enregistre (ou remplace) la décision du niveau du responsable pour une unité
	public function enregistrerDecision($idUnite, $responsable, $statut, $commentaire)
	{
		return $this->db->query('INSERT INTO ValidationUnite (unite, niveau, statut, commentaire, responsable, dateValidation)
			VALUES (?,?,?,?,?,NOW())
			ON DUPLICATE KEY UPDATE statut = VALUES(statut), commentaire = VALUES(commentaire),
				responsable = VALUES(responsable), dateValidation = VALUES(dateValidation)',
			array($idUnite, $responsable['type'], $statut, $commentaire, $responsable['idResponsable']));
	}
}
