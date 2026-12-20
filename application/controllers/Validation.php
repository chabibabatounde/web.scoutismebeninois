<?php
// Espace de validation du recensement des unités.
// Comptes : CDS (Commissaire de District, voit son district) et CSR (Commissaire Scout Régional, voit sa région).
// Tables : ResponsableRecensement, ValidationUnite (voir sql/validation_recensement.sql).
class Validation extends CI_Controller {

	const SESSION = 'validation_responsable';

	// Liste des unités du responsable connecté (ou formulaire de connexion)
	public function index()
	{
		$variables = initSession("Validation du recensement");
		$responsable = $this->responsableConnecte();
		$variables['erreur'] = isset($_SESSION['validation_erreur']) ? $_SESSION['validation_erreur'] : '';
		unset($_SESSION['validation_erreur']);
		if(!$responsable){
			$this->load->view('validation/connexion', $variables);
			return;
		}
		$filtres = $this->filtres();
		$variables['responsable'] = $responsable;
		$variables['filtres'] = $filtres;
		$variables['statuts'] = Validation_model::$statuts;
		$variables['unites'] = $this->Validation->unites($responsable, $filtres);
		$variables['compteurs'] = $this->Validation->compteurs($responsable);
		$variables['districts'] = $responsable['type'] == 'CSR' ? $this->Validation->districts($responsable) : array();
		$variables['jeton'] = $_SESSION['validation_jeton'];
		$this->load->view('validation/liste', $variables);
	}

	public function connexion()
	{
		initSession("");
		if($_SERVER['REQUEST_METHOD'] != 'POST'){
			header('Location:'.lien('Validation','index'));
			return;
		}
		$this->load->model('Validation_model','Validation');
		$login = isset($_POST['login']) ? strtolower(trim($_POST['login'])) : '';
		$motDePasse = isset($_POST['motDePasse']) ? $_POST['motDePasse'] : '';
		$responsable = $login != '' ? $this->Validation->responsableParLogin($login) : null;

		$erreur = "Identifiant ou mot de passe incorrect.";
		if(!$responsable){
			// même durée de traitement qu'un compte existant, pour ne pas révéler les identifiants valides
			password_hash($motDePasse, PASSWORD_BCRYPT);
		}elseif(!$responsable['actif']){
			$erreur = "Ce compte est désactivé. Contactez le Commissariat National.";
		}elseif($this->Validation->estBloque($responsable)){
			$erreur = "Trop de tentatives ratées. Réessayez dans ".Validation_model::MINUTES_BLOCAGE." minutes.";
		}elseif(password_verify($motDePasse, $responsable['motDePasse'])){
			session_regenerate_id(true);
			$this->Validation->connexionReussie($responsable['idResponsable']);
			$_SESSION[self::SESSION] = $responsable['idResponsable'];
			$_SESSION['validation_jeton'] = bin2hex(random_bytes(16));
			header('Location:'.lien('Validation','index'));
			return;
		}else{
			$this->Validation->connexionRatee($responsable['idResponsable']);
		}
		sleep(1);
		$_SESSION['validation_erreur'] = $erreur;
		header('Location:'.lien('Validation','index'));
	}

	public function deconnexion()
	{
		initSession("");
		unset($_SESSION[self::SESSION], $_SESSION['validation_jeton']);
		session_regenerate_id(true);
		header('Location:'.lien('Validation','index'));
	}

	// Décision sur une unité : valide / rejete / inconnu (POST ; réponse JSON si appel AJAX)
	public function decision()
	{
		initSession("");
		$ajax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
		$responsable = $this->responsableConnecte();
		$erreur = '';
		if(!$responsable){
			$erreur = "Votre session a expiré. Reconnectez-vous.";
		}elseif($_SERVER['REQUEST_METHOD'] != 'POST' OR !isset($_POST['jeton']) OR !hash_equals($_SESSION['validation_jeton'], (string) $_POST['jeton'])){
			$erreur = "Requête invalide. Rechargez la page.";
		}else{
			$idUnite = isset($_POST['unite']) ? intval($_POST['unite']) : 0;
			$statut = isset($_POST['statut']) ? $_POST['statut'] : '';
			$commentaire = isset($_POST['commentaire']) ? mb_substr(trim(strip_tags($_POST['commentaire'])), 0, 500) : '';
			if(!in_array($statut, array('valide','rejete','inconnu'), true)){
				$erreur = "Décision invalide.";
			}elseif(!$this->Validation->uniteDansPerimetre($idUnite, $responsable)){
				$erreur = "Cette unité ne fait pas partie de votre ".($responsable['type'] == 'CDS' ? 'district' : 'région').".";
			}elseif(!$this->Validation->enregistrerDecision($idUnite, $responsable, $statut, $commentaire)){
				$erreur = "La décision n'a pas pu être enregistrée. Réessayez.";
			}
		}

		if($ajax){
			header('Content-Type: application/json; charset=utf-8');
			if($erreur != ''){
				echo json_encode(array('statut'=>'erreur', 'message'=>$erreur));
			}else{
				echo json_encode(array(
					'statut'=>'ok',
					'decision'=>$statut,
					'libelle'=>Validation_model::$statuts[$statut],
					'commentaire'=>$commentaire,
					'date'=>date('d/m/Y'),
					'compteurs'=>$this->Validation->compteurs($responsable),
				));
			}
			return;
		}
		if($erreur != '') $_SESSION['validation_erreur'] = $erreur;
		$retour = array_filter(array(
			'statut' => isset($_POST['filtre_statut']) ? $_POST['filtre_statut'] : '',
			'district' => isset($_POST['filtre_district']) ? intval($_POST['filtre_district']) : '',
		));
		header('Location:'.lien('Validation','index').(sizeof($retour) ? '?'.http_build_query($retour) : '').(isset($idUnite) ? '#unite-'.$idUnite : ''));
	}

	// Export PDF de la liste (mêmes filtres que l'écran)
	public function pdf()
	{
		initSession("");
		$responsable = $this->responsableConnecte();
		if(!$responsable){
			header('Location:'.lien('Validation','index'));
			return;
		}
		require_once APPPATH.'libraries/RecensementPdf.php';
		$filtres = $this->filtres();
		$unites = $this->Validation->unites($responsable, $filtres);
		$statuts = Validation_model::$statuts;

		$perimetre = $responsable['type'] == 'CDS' ? 'District '.$responsable['libelle'] : 'Région '.$responsable['libelle'];
		$precisions = array();
		if(!empty($filtres['district'])){
			foreach ($this->Validation->districts($responsable) as $d) {
				if($d['idDistrict'] == $filtres['district']) $precisions[] = 'district '.$d['nomDistrict'];
			}
		}
		if(!empty($filtres['statut'])) $precisions[] = 'décision '.$responsable['type'].' : '.$statuts[$filtres['statut']];
		$filles = 0; $garcons = 0;
		foreach ($unites as $u) { $filles += $u['effectifFemme']; $garcons += $u['effectifHomme']; }

		$pdf = new RecensementPdf('L', 'mm', 'A4');
		$pdf->titre = 'Recensement des unités — '.$perimetre;
		$pdf->sousTitre = sizeof($unites).' unité(s), '.($filles + $garcons).' membres ('.$filles.' F, '.$garcons.' G)'
			.(sizeof($precisions) ? ' — filtre : '.implode(', ', $precisions) : '')
			.' — édité par '.$responsable['type'].' '.$responsable['libelle'];
		$pdf->SetTitle(RecensementPdf::t($pdf->titre));
		$pdf->SetMargins(10, 10, 10);
		$pdf->SetAutoPageBreak(true, 15);
		$pdf->AliasNbPages();
		// Le CDS ne voit pas la décision du CSR : sa colonne n'existe pas dans son PDF (largeur redistribuée)
		$estCSR = $responsable['type'] == 'CSR';
		$colonnes = array(
			array('#', 8, 'C'),
			array('Unité', $estCSR ? 38 : 48, 'L'),
			array('Branche', 22, 'L'),
			array('District', 28, 'L'),
			array('Localisation', $estCSR ? 42 : 52, 'L'),
			array('F', 9, 'C'),
			array('G', 9, 'C'),
			array("Chef d'unité", $estCSR ? 37 : 45, 'L'),
			array('Contact', 28, 'L'),
			array('Décision CDS', 28, 'L'),
		);
		if($estCSR) $colonnes[] = array('Décision CSR', 28, 'L');
		$pdf->definirColonnes($colonnes);
		$pdf->AddPage();
		if(sizeof($unites) == 0){
			$pdf->Ln(4);
			$pdf->Cell(0, 8, RecensementPdf::t('Aucune unité ne correspond à cette sélection.'), 0, 1, 'C');
		}
		$decision = function($statut, $commentaire) use ($statuts){
			$texte = $statuts[$statut ? $statut : 'en_attente'];
			return $commentaire != '' ? $texte."\n(".$commentaire.')' : $texte;
		};
		$i = 0;
		foreach ($unites as $u) {
			$i++;
			$valeurs = array(
				$i,
				$u['nomUnite'],
				$u['intituleBranche'],
				trim($u['nomDistrict']),
				$u['quartier']."\n".$u['nomArrondissement'].', '.$u['nomCommune'],
				$u['effectifFemme'],
				$u['effectifHomme'],
				$u['chefUnite'],
				trim($u['telephone']."\n".$u['email']),
				$decision($u['statutCDS'], $u['commentaireCDS']),
			);
			if($estCSR) $valeurs[] = $decision($u['statutCSR'], $u['commentaireCSR']);
			$pdf->ligne($valeurs, $i % 2 == 0);
		}
		$nomFichier = 'recensement_'.strtolower($responsable['login']).'_'.date('Y-m-d').'.pdf';
		$pdf->Output('D', $nomFichier);
	}

	// Responsable connecté (relu en base à chaque requête : un compte désactivé perd l'accès aussitôt)
	private function responsableConnecte()
	{
		$this->load->model('Validation_model','Validation');
		if(!isset($_SESSION[self::SESSION]) OR !isset($_SESSION['validation_jeton'])) return null;
		$responsable = $this->Validation->responsable($_SESSION[self::SESSION]);
		if(!$responsable){
			unset($_SESSION[self::SESSION], $_SESSION['validation_jeton']);
		}
		return $responsable;
	}

	private function filtres()
	{
		$statut = isset($_GET['statut']) ? (string) $_GET['statut'] : '';
		return array(
			'statut' => isset(Validation_model::$statuts[$statut]) ? $statut : '',
			'district' => isset($_GET['district']) ? intval($_GET['district']) : 0,
		);
	}
}
