<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Recensement_model extends CI_Model
{
	// $formulaire = true : sans la région « Non définie » (non proposée dans le formulaire public)
	public function regions($formulaire = false)
	{
		$sql = 'SELECT * FROM Region';
		if($formulaire) $sql .= " WHERE TRIM(nomRegion) <> 'Non définie'";
		$query = $this->db->query($sql.' ORDER BY nomRegion ASC', array());
		return ($query->result_array());
	}

	public function regionChoisissable($region)
	{
		$query = $this->db->query("SELECT idRegion FROM Region WHERE idRegion = ? AND TRIM(nomRegion) <> 'Non définie'", array($region));
		return (sizeof($query->result_array()) == 1);
	}

	// La commune doit appartenir à la région ; une région sans commune rattachée (ex. UAC) accepte toutes les communes
	public function communeDansRegion($commune, $region)
	{
		$query = $this->db->query('SELECT idCommune FROM Commune WHERE idCommune = ? AND (region = ? OR NOT EXISTS (SELECT 1 FROM Commune c2 WHERE c2.region = ?))', array($commune, $region, $region));
		return (sizeof($query->result_array()) == 1);
	}

	public function districts($region)
	{
		$query = $this->db->query('SELECT * FROM District WHERE region = ? ORDER BY nomDistrict ASC', array($region));
		return ($query->result_array());
	}

	public function communes()
	{
		$query = $this->db->query('SELECT * FROM Commune ORDER BY nomCommune ASC', array());
		return ($query->result_array());
	}

	public function arrondissements($commune)
	{
		$query = $this->db->query('SELECT * FROM Arrondissement WHERE commune = ? ORDER BY nomArrondissement ASC', array($commune));
		return ($query->result_array());
	}

	public function branches()
	{
		$query = $this->db->query('SELECT * FROM Branche ORDER BY idBranche ASC', array());
		return ($query->result_array());
	}

	// Vérifie que le district appartient bien à la région choisie
	public function districtDansRegion($district, $region)
	{
		$query = $this->db->query('SELECT idDistrict FROM District WHERE idDistrict = ? AND region = ?', array($district, $region));
		return (sizeof($query->result_array()) == 1);
	}

	// Vérifie que l'arrondissement appartient bien à la commune choisie
	public function arrondissementDansCommune($arrondissement, $commune)
	{
		$query = $this->db->query('SELECT idArrondissement FROM Arrondissement WHERE idArrondissement = ? AND commune = ?', array($arrondissement, $commune));
		return (sizeof($query->result_array()) == 1);
	}

	public function brancheExiste($branche)
	{
		$query = $this->db->query('SELECT idBranche FROM Branche WHERE idBranche = ?', array($branche));
		return (sizeof($query->result_array()) == 1);
	}

	// Une même unité (même nom, même district, même branche) ne doit être recensée qu'une fois
	public function existeDeja($nomUnite, $district, $branche)
	{
		$query = $this->db->query('SELECT idUnite FROM Unite WHERE LOWER(TRIM(nomUnite)) = LOWER(TRIM(?)) AND district = ? AND branche = ?', array($nomUnite, $district, $branche));
		return (sizeof($query->result_array()) > 0);
	}

	public function ajouter($unite)
	{
		$resultat = false;
		$this->db->trans_start();
		$this->db->query('INSERT INTO Unite (nomUnite, region, district, groupe, branche, commune, arrondisement, quartier, effectifFemme, effectifHomme, email, telephone, facebook, dateRecensement) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,NOW())',
		array(
			$unite['nomUnite'],
			$unite['region'],
			$unite['district'],
			0, // plus de groupe : 0 = non rattaché
			$unite['branche'],
			$unite['commune'],
			$unite['arrondissement'],
			$unite['quartier'],
			$unite['effectifFemme'],
			$unite['effectifHomme'],
			$unite['email'],
			$unite['telephone'],
			$unite['facebook'],
		));
		$idUnite = $this->db->insert_id();
		$this->db->query('INSERT INTO EncadrementUnite (unite, chefUnite, adjoint, telephoneAdjoint, assistant1, assistant2) VALUES (?,?,?,?,?,?)',
		array(
			$idUnite,
			$unite['chefUnite'],
			$unite['adjoint'],
			$unite['telephoneAdjoint'],
			$unite['assistant1'],
			$unite['assistant2'],
		));
		$this->db->trans_complete();
		if($this->db->trans_status()){
			$resultat = $idUnite;
		}
		return $resultat;
	}

	public function liste($region = 0)
	{
		$sql = 'SELECT Unite.*, EncadrementUnite.chefUnite, EncadrementUnite.adjoint, EncadrementUnite.telephoneAdjoint, EncadrementUnite.assistant1, EncadrementUnite.assistant2,
				Region.nomRegion, District.nomDistrict, Branche.intituleBranche, Commune.nomCommune, Arrondissement.nomArrondissement
			FROM Unite
			LEFT JOIN EncadrementUnite ON EncadrementUnite.unite = Unite.idUnite
			LEFT JOIN Region ON Region.idRegion = Unite.region
			LEFT JOIN District ON District.idDistrict = Unite.district
			LEFT JOIN Branche ON Branche.idBranche = Unite.branche
			LEFT JOIN Commune ON Commune.idCommune = Unite.commune
			LEFT JOIN Arrondissement ON Arrondissement.idArrondissement = Unite.arrondisement';
		$params = array();
		if($region != 0){
			$sql .= ' WHERE Unite.region = ?';
			$params[] = $region;
		}
		$sql .= ' ORDER BY Region.nomRegion ASC, District.nomDistrict ASC, Unite.nomUnite ASC';
		$query = $this->db->query($sql, $params);
		return ($query->result_array());
	}

	public function statistiques()
	{
		$query = $this->db->query('SELECT Region.idRegion, Region.nomRegion, COUNT(Unite.idUnite) AS unites,
				COALESCE(SUM(Unite.effectifFemme),0) AS filles, COALESCE(SUM(Unite.effectifHomme),0) AS garcons
			FROM Region LEFT JOIN Unite ON Unite.region = Region.idRegion
			GROUP BY Region.idRegion, Region.nomRegion ORDER BY Region.nomRegion ASC', array());
		return ($query->result_array());
	}
}
