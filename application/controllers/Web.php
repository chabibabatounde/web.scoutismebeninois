<?php


class Web extends CI_Controller {
	// private : ne doit pas être appelable depuis une URL (/Web/compressImg/...)
	private function compressImg($input, $output, $q)
  {
  $api_key = "f5q6jRD3f4Jh1Vv79WwtpDwvVSw6BZg0";
  $request = curl_init();
  curl_setopt_array($request, array(
      CURLOPT_URL => "https://api.tinify.com/shrink",
      CURLOPT_USERPWD => "api:" . $api_key,
      CURLOPT_POSTFIELDS => file_get_contents($input),
      CURLOPT_BINARYTRANSFER => true,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_HTTPHEADER => array("Content-Type: application/octet-stream")
  ));

  curl_setopt($request, CURLOPT_CONNECTTIMEOUT, 10);
  curl_setopt($request, CURLOPT_TIMEOUT, 30);
  $response = curl_exec($request);
  curl_close($request);
  $response_data = json_decode($response, true);

  // Si l'API de compression échoue (quota, réseau, clé invalide), on garde l'image d'origine
  $ok = false;
  if(isset($response_data["output"]["url"])){
    $data = @file_get_contents($response_data["output"]["url"]);
    if($data !== false){
      $ok = (file_put_contents($output, $data) !== false);
    }
  }
  if(!$ok){
    copy($input, $output);
  }
  }


	public function login()
	{
		$variables = initSession("Administration");
		if(isset($_POST['login']) AND isset($_POST['password'])){
			if($_POST['login']=='ccom2019' AND $_POST['password']=='@sbccom2019'){
				$_SESSION['ccom'] = 'connecté';
				$this->load->model('Article_model','Article');
				$variables['articles']= $this->Article->getAll();
				$this->load->model('Categorie_model','Categorie');
				$variables['categories']= $this->Categorie->gets();
				///REDIRECT TO ARTICLE - INDEX
				$this->load->view('admin_article',$variables);
			}else{
				echo "<center>Informations de connexion sont incorrectes</center>";				
				$this->load->view('admin',$variables);
			}
		}
		else{
			$this->load->view('admin',$variables);
		}	
	}

	# sudo usermod -aG www-data scoutismebeninois
	# sudo chgrp -R www-data /home/scoutismebeninois/www
	# sudo chmod -R 775 /home/scoutismebeninois/www

	public function deconnect()
	{
		if(session_status() == PHP_SESSION_NONE){
			session_start();
		}
		session_destroy();
		$this->load->view('admin');
	}

	public function articles($page, $id='0')
	{
		$variables = initSession("Administration");
		$this->load->model('Article_model','Article');
		$this->load->model('Categorie_model','Categorie');
		$variables['categories']= $this->Categorie->gets();
		if(isset($_SESSION['ccom'])){
			switch ($page) {
			case 'index':
				if(isset($_POST['categorie'])){
					$basename = getcwd().'/assets/img/news/';
				    $name = date("siHdmYmdHis").".jpg";
				    $couverture = $name;
				    $source = $basename.$name;
				    // print_r($_FILES['coover-input']);
				    if(move_uploaded_file($_FILES['coover-input']["tmp_name"], $source)){
				    	// echo "<img src='".$_FILES['coover-input']["tmp_name"]."'>";
					    $destination = $basename."thumb-".$name;
					    $quality = 50;
					    $this->compressImg($source, $destination, $quality);
					    sleep(1);
					    $basename = getcwd().'/assets/piecejointe/';
					    $fichiers =[];
					    for ($i=1; $i < 11; $i++) {
					    	if(isset($_FILES['file'.($i)])){
					    		$name = "joined-".$i."-".date("siHdmYmdHis").".jpg";
							    move_uploaded_file($_FILES['file'.($i)]["tmp_name"], $basename.$name);
					    		$source = $basename.$name;
							    $destination = $basename."pj-".$name;
							    $quality = 50;
							    $this->compressImg($source, $destination, $quality);
							    unlink($source);
					    		$fichiers[] =  "pj-".$name;
					    	}
					    }
				    	$this->Article->add($_POST, $couverture, $fichiers);
						echo ('Article ajouté!<br>');
				    }else{
						echo ("Erreur : impossible d'enregistrer l'image de couverture (droits d'écriture sur assets/img/news ?)<br>");
				    }
				}
				$variables['articles']= $this->Article->getAll();
				$this->load->view('admin_article',$variables);
				break;
			case 'delete':
				if($id!=0){
					$this->Article->del($id);
				}
				break;
			case 'update':
				if($id!=0){
					if(isset($_POST['categorie'])){
						echo ('Article modifié!');
						$this->Article->update($_POST,$id);

						$variables['articles']= $this->Article->getAll();
						$this->load->view('admin_article',$variables);
					}else{
						$variables['article']= $this->Article->get($id);
						$this->load->view('admin_editArticle',$variables);
					}
				}
				break;
			default:
				break;
			}
		}else{
			$this->load->view('admin',$variables);
		}
	}

	public function newsletter()
	{
		$variables = initSession("Administration");
		if(isset($_SESSION['ccom'])){	
			if(isset($_POST['contenu'])){
				$this->load->model('Newsletter_model','Newsletter');
				$liste = $this->Newsletter->gets();
				//mail(to, subject, message)
				echo ('Mail envoyé!');
			}
			$this->load->view("admin_newsletter",$variables);
		}else{
			$this->load->view('admin',$variables);
		}
	}

	public function bibliotheque($page, $id=0){
		$variables = initSession("Administration");
		$this->load->model('Bibliotheque_model','Bibliotheque');
		$variables['bibliotheques']= $this->Bibliotheque->gets();
		switch ($page) {
		case 'index':
			if(isset($_SESSION['ccom'])){
				if(isset($_POST['nomDocument'])){
					$basename = getcwd().'/assets/mediatheque/livre/';
					$exten = explode(".", $_FILES["fichier"]['name']);
					$extension = strtolower($exten[count($exten)-1]);
					// Seuls les documents sont acceptés (jamais de .php ou autre script)
					$extensionsAutorisees = ['pdf','doc','docx','xls','xlsx','ppt','pptx','odt','ods','odp','txt','jpg','jpeg','png','zip'];
					if(in_array($extension, $extensionsAutorisees)){
			    		$name = date("siHdmYmdHis").".".$extension;
					    move_uploaded_file($_FILES['fichier']["tmp_name"], $basename.$name);
						$liste = $this->Bibliotheque->add($_POST['nomDocument'], $name);
					}else{
						echo ('Type de fichier non autorisé!<br>');
					}
					$variables['bibliotheques']= $this->Bibliotheque->gets();
				}
				$this->load->view("admin_bibliotheque",$variables);
			}
			else{
				$this->load->view('admin',$variables);
			}
			break;
		case 'delete':
			if($id!=0 AND isset($_SESSION['ccom'])){
				$this->Bibliotheque->del($id);
			}
			break;
		}
	}

	public function evenements($page, $id='0')
	{
		$variables = initSession("Administration");
		$this->load->model('Evenement_model','Evenement');
		$this->load->model('Categorie_model','Categorie');
		$variables['categories']= $this->Categorie->gets();

		if(isset($_SESSION['ccom'])){	
			switch ($page) {
			case 'index':
				if(isset($_POST['categorie'])){
						echo ('Evenement ajouté!');
						$basename = getcwd().'/assets/img/event/';
					    $name = date("siHdmYmdHis").".jpg";
					    move_uploaded_file($_FILES['couverture']["tmp_name"], $basename.$name);

					    $source = $basename.$name;
					    $destination = $basename."thumb-".$name;
					    $quality = 50;
					    $info = getimagesize($source);
					    if ($info['mime'] == 'image/jpeg') 
					        $image = imagecreatefromjpeg($source);
					    elseif ($info['mime'] == 'image/gif') 
					        $image = imagecreatefromgif($source);
					    elseif ($info['mime'] == 'image/png') 
					        $image = imagecreatefrompng($source);
					    compressImg($source, $destination, $quality);


						$this->Evenement->add($_POST, $name);
						$variables['evenements']= $this->Evenement->getAll();
						$this->load->view('admin_evenement',$variables);
				}else{
					$variables['evenements']= $this->Evenement->getAll();
					$this->load->view('admin_evenement',$variables);
				}
				break;
			case 'delete':
				if($id!=0){
					$this->Evenement->del($id);
				}
				break;
			case 'update':
				if($id!=0){
					if(isset($_POST['categorie'])){
						echo ('Evenement modifié!');
						$this->Evenement->update($_POST,$id);
						$variables['evenements']= $this->Evenement->getAll();
						$this->load->view('admin_evenement',$variables);
					}else{
						$variables['evenement']= $this->Evenement->get($id);
						$this->load->view('admin_editEvenement',$variables);
					}
				}
				break;
			default:
				break;
			}
		}else{
			$this->load->view('admin',$variables);
		}
	}

}
