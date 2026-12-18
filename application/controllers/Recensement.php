<?php
class Recensement extends CI_Controller {

	// Formulaire de recensement (4 étapes)
	public function index()
	{
		$variables = initSession("Recensement des unités au Scoutisme Béninois");
		$this->load->model('Recensement_model','Recensement');
		$variables['regions'] = $this->Recensement->regions(true);
		$variables['communes'] = $this->Recensement->communes();
		$variables['branches'] = $this->Recensement->branches();
		// Jeton anti-envoi frauduleux (CSRF) : vérifié dans enregistrer()
		$_SESSION['recensement_jeton'] = bin2hex(random_bytes(16));
		$variables['jeton'] = $_SESSION['recensement_jeton'];
		$this->load->view('recensement/formulaire',$variables);
	}

	// JSON : districts d'une région
	public function districts($region = 0)
	{
		$this->load->model('Recensement_model','Recensement');
		$this->json($this->Recensement->districts(intval($region)));
	}

	// JSON : arrondissements d'une commune
	public function arrondissements($commune = 0)
	{
		$this->load->model('Recensement_model','Recensement');
		$this->json($this->Recensement->arrondissements(intval($commune)));
	}

	// Réception du formulaire (POST, réponse JSON)
	public function enregistrer()
	{
		initSession("");
		if($_SERVER['REQUEST_METHOD'] != 'POST'){
			header('Location:'.lien('Recensement','index'));
			return;
		}
		if(!isset($_POST['jeton']) OR !isset($_SESSION['recensement_jeton']) OR !hash_equals($_SESSION['recensement_jeton'], $_POST['jeton'])){
			$this->json(array('statut'=>'erreur', 'message'=>"Votre session a expiré. Rechargez la page et recommencez."));
			return;
		}

		$this->load->model('Recensement_model','Recensement');
		$texte = function($cle, $max = 255){
			return isset($_POST[$cle]) ? mb_substr(trim(strip_tags($_POST[$cle])), 0, $max) : '';
		};
		$entier = function($cle){
			return (isset($_POST[$cle]) AND is_numeric($_POST[$cle])) ? intval($_POST[$cle]) : -1;
		};

		$unite = array(
			'region' => $entier('region'),
			'district' => $entier('district'),
			'branche' => $entier('branche'),
			'commune' => $entier('commune'),
			'arrondissement' => $entier('arrondissement'),
			'quartier' => $texte('quartier', 300),
			'nomUnite' => $texte('nomUnite'),
			'effectifFemme' => $entier('effectifFemme'),
			'effectifHomme' => $entier('effectifHomme'),
			'facebook' => $texte('facebook', 512),
			'chefUnite' => $texte('chefUnite'),
			'telephone' => $texte('telephone'),
			'email' => $texte('email'),
			'adjoint' => $texte('adjoint'),
			'telephoneAdjoint' => $texte('telephoneAdjoint'),
			'assistant1' => $texte('assistant1'),
			'assistant2' => $texte('assistant2'),
		);

		$erreurs = [];
		if(!$this->Recensement->districtDansRegion($unite['district'], $unite['region'])) $erreurs[] = "Région ou district invalide.";
		if(!$this->Recensement->regionChoisissable($unite['region'])) $erreurs[] = "Région invalide.";
		if(!$this->Recensement->communeDansRegion($unite['commune'], $unite['region'])) $erreurs[] = "Cette commune n'appartient pas à la région choisie.";
		if(!$this->Recensement->arrondissementDansCommune($unite['arrondissement'], $unite['commune'])) $erreurs[] = "Commune ou arrondissement invalide.";
		if(!$this->Recensement->brancheExiste($unite['branche'])) $erreurs[] = "Branche invalide.";
		if($unite['quartier']=="") $erreurs[] = "Le village / quartier est obligatoire.";
		if($unite['nomUnite']=="") $erreurs[] = "Le nom de l'unité est obligatoire.";
		if($unite['effectifFemme'] < 0 OR $unite['effectifHomme'] < 0) $erreurs[] = "Les effectifs doivent être des nombres positifs.";
		if($unite['effectifFemme'] + $unite['effectifHomme'] == 0) $erreurs[] = "L'effectif total ne peut pas être nul.";
		if($unite['chefUnite']=="") $erreurs[] = "Le nom du chef / de la cheftaine d'unité est obligatoire.";
		if($unite['telephone']=="" OR !preg_match('/^[0-9 +().-]{8,20}$/', $unite['telephone'])) $erreurs[] = "Le téléphone est invalide.";
		if($unite['telephoneAdjoint']!="" AND !preg_match('/^[0-9 +().-]{8,20}$/', $unite['telephoneAdjoint'])) $erreurs[] = "Le téléphone de l'adjoint(e) est invalide.";
		if($unite['email']!="" AND !filter_var($unite['email'], FILTER_VALIDATE_EMAIL)) $erreurs[] = "L'adresse e-mail est invalide.";
		if(!isset($_POST['acceptTerms'])) $erreurs[] = "Vous devez attester l'exactitude des informations.";

		if(sizeof($erreurs)==0 AND $this->Recensement->existeDeja($unite['nomUnite'], $unite['district'], $unite['branche'])){
			$erreurs[] = "Cette unité est déjà recensée dans ce district pour cette branche.";
		}

		if(sizeof($erreurs) > 0){
			$this->json(array('statut'=>'erreur', 'message'=>implode("\n", $erreurs)));
			return;
		}

		$idUnite = $this->Recensement->ajouter($unite);
		if($idUnite){
			unset($_SESSION['recensement_jeton']);
			$_SESSION['recensement_ok'] = $unite['nomUnite'];
			$this->json(array('statut'=>'ok', 'redirection'=>lien('Recensement','merci')));
		}else{
			$this->json(array('statut'=>'erreur', 'message'=>"Une erreur est survenue lors de l'enregistrement. Réessayez."));
		}
	}

	// Page de confirmation
	public function merci()
	{
		$variables = initSession("Merci ! Votre unité est recensée");
		if(!isset($_SESSION['recensement_ok'])){
			header('Location:'.lien('Recensement','index'));
			return;
		}
		$variables['nomUnite'] = $_SESSION['recensement_ok'];
		unset($_SESSION['recensement_ok']);
		$this->load->view('recensement/merci',$variables);
	}

	// Administration : liste des unités recensées (connexion admin du site requise)
	public function liste($region = 0)
	{
		$variables = initSession("Unités recensées");
		if(!isset($_SESSION['ccom'])){
			$this->load->view('admin',$variables);
			return;
		}
		$this->load->model('Recensement_model','Recensement');
		$variables['region'] = intval($region);
		$variables['regions'] = $this->Recensement->regions();
		$variables['unites'] = $this->Recensement->liste(intval($region));
		$variables['statistiques'] = $this->Recensement->statistiques();
		$this->load->view('recensement/liste',$variables);
	}

	// Administration : export CSV (ouvrable dans Excel)
	public function export($region = 0)
	{
		initSession("");
		if(!isset($_SESSION['ccom'])){
			header('Location:'.lien('Web','login'));
			return;
		}
		$this->load->model('Recensement_model','Recensement');
		$unites = $this->Recensement->liste(intval($region));
		header('Content-Type: text/csv; charset=utf-8');
		header('Content-Disposition: attachment; filename="recensement_unites_'.date('Y-m-d').'.csv"');
		$sortie = fopen('php://output', 'w');
		fwrite($sortie, "\xEF\xBB\xBF"); // BOM pour les accents dans Excel
		fputcsv($sortie, array('Unité','Branche','Région','District','Commune','Arrondissement','Quartier','Filles','Garçons','Total','Chef d\'unité','Téléphone','E-mail','Adjoint(e)','Téléphone adjoint(e)','1er assistant','2e assistant','Facebook','Date'), ';');
		foreach ($unites as $u) {
			fputcsv($sortie, array($u['nomUnite'], $u['intituleBranche'], $u['nomRegion'], $u['nomDistrict'], $u['nomCommune'], $u['nomArrondissement'], $u['quartier'],
				$u['effectifFemme'], $u['effectifHomme'], $u['effectifFemme'] + $u['effectifHomme'],
				$u['chefUnite'], $u['telephone'], $u['email'], $u['adjoint'], $u['telephoneAdjoint'], $u['assistant1'], $u['assistant2'], $u['facebook'], $u['dateRecensement']), ';');
		}
		fclose($sortie);
	}

	private function json($donnees)
	{
		header('Content-Type: application/json; charset=utf-8');
		echo json_encode($donnees);
	}
}
