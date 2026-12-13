	<?php
	require 'header.php';
	?>
	<!-- Start top-section Area -->
	<section class="banner-area relative" style="backgrounds:url('<?php echo $sessionImage?>');">
		<div class="overlay overlay-bg"></div>
		<div class="container">
			<div class="row justify-content-lg-end align-items-center banner-content">
				<div class="col-lg-5">
					<h1 class="text-white">À l'abri de la matraitance</h1>
					<p> </p>
				</div>
			</div>
		</div>
	</section>
	<!-- End top-section Area -->
	<?php
		$documents = array(
			'politique' => array("1", "Politique Nationale"),
			'questions' => array("questions", "Questionnaire"),
			'codeconduite' => array("codeconduite", "Code de conduite"),
			'signalements' => array("2", "Système de signalements"),
			'protocole' => array("3", "Protocole de Vérification des Antécédents"),
			'question' => array("question", "Questionnaire pour personnes de référence"),
			'engagement' => array("engagement", "Fiche d'Engagement à la Protection des Enfants et Jeunes"),
			'fichesignalement' => array("fichesignalement", "Fiche de signalement"),
			'consentement' => array("consentement", "Formulaire de Consentement à la vérification des antécédents"),
			'suivie' => array("suivie", "Fiche de Suivi de vérification des antécédents"),
			'autorisationimage' => array("autorisationimage", "Fiche d'Autorisation de reproduction et d’utilisation d’image"),
			'candidature' => array("candidature", "Formulaire de candidature à la vérification des antécédents"),
		);
	?>

	<!-- Start Sample Area -->
	<section class="sample-text-area">
		<div class="container">
			<h3 class="text-heading">La protection des enfants et jeunes : une responsabilité partagée</h3>
			<p class="sample-text">
				Le Scoutisme Béninois place la protection des enfants et des jeunes au cœur de sa mission éducative. Être scout, c’est grandir dans un environnement sûr, respectueux et bienveillant. Aucun enfant/jeune ne doit subir de violence, d’exploitation, de harcèlement ou d’abus dans le cadre de nos activités. <br>
				La politique « À l’Abri de la Maltraitance » définit les principes, règles et procédures qui garantissent :

				<div style="padding-left: 50px;">
					<li>la sécurité physique, émotionnelle et morale des jeunes,</li>
					<li>un cadre clair pour les adultes,</li>
					<li>des mécanismes transparents de prévention, de signalement et de gestion de cas.</li>
				</div>

				Tous les membres – chefs, responsables, bénévoles, parents et partenaires – sont appelés à s’approprier ces documents et à les appliquer avec rigueur. La protection des enfants et des jeunes n’est pas une option, elle est un engagement fondamental du Scoutisme Béninois.

			</p>
			<br>
			<h3 class="text-heading">La Politique nationale « À l’Abri de la Maltraitance »</h3>
			<p>
              Ce document constitue le cadre officiel de protection des enfants et des jeunes au sein du Scoutisme Béninois. Il définit :
				<div style="padding-left: 50px;">
					<li>le cadre général de la politique,</li>
					<li>les éléments de la politique,</li>
					<li>les cas relevant de « À l’Abri de la Maltraitance »,</li>
					<li>les structures de gouvernance « À l’Abri de la Maltraitance ».</li>
				</div>

				La Politique nationale s’inscrit dans les standards internationaux de protection de l’enfance et dans les valeurs éducatives du scoutisme. Elle sert de référence pour toutes les structures de l’organisation. Toute action scoute doit garantir la sécurité et la dignité du jeune.

				<br><a style="text-decoration: underline;" href="<?php echo alabri_url($documents['politique'][0]) ?>.pdf" download="<?php echo($documents['politique'][1]) ?>.pdf"> Télécharger ici au format PDF la politique nationale </a>
            </p>


            <br>
			<h3 class="text-heading">Le code de conduite</h3>
			<p>
              	Le Code de conduite précise les comportements attendus et les comportements interdits pour tous les adultes membres du Scoutisme Béninois. Il encadre les relations adultes-jeunes de même que les comportements entre adultes. Ce document vise à prévenir les situations à risque, protéger les jeunes et protéger également les adultes. Le respect du Code de conduite est obligatoire pour toute personne exerçant une responsabilité au sein de l’organisation.

				<br><a style="text-decoration: underline;"  href="<?php echo alabri_url($documents['codeconduite'][0]) ?>.pdf" download="<?php echo alabri_url($documents['codeconduite'][1]) ?>.pdf"> Télécharger ici au format PDF le code de conduite </a>
            </p>


            <br>
			<h3 class="text-heading">Le Système de procédures de signalements</h3>
			<p>
				La protection des jeunes exige des mécanismes clairs et accessibles. Ce document décrit :
				<div style="padding-left: 50px;">
					<li>comment signaler un cas suspect ou avéré,</li>
					<li>les étapes de traitement d’un signalement,</li>
					<li>les mesures de protection immédiate,</li>
					<li>les garanties de confidentialité.</li>
				</div>

				Le signalement n’est pas une accusation, c’est un acte de responsabilité et de protection. Tout membre ayant connaissance d’un fait préoccupant a le devoir de le signaler selon les procédures établies.

				<br><a style="text-decoration: underline;" href="<?php echo alabri_url($documents['signalements'][0]) ?>.pdf" download="<?php echo($documents['signalements'][1]) ?>.pdf"> Télécharger ici au format PDF la procédures de signalements </a>
            </p>


            <br>
			<h3 class="text-heading">Le Protocole de vérification des antécédents des adultes</h3>
			<p>
				Afin de garantir un environnement sûr, le Scoutisme Béninois met en place un dispositif de vérification des antécédents pour les adultes exerçant des responsabilités. Ce protocole précise les obligations des adultes candidats à une fonction, les documents requis, et les procédures de vérification. Ce dispositif vise à prévenir les risques et à renforcer la confiance des familles et partenaires. La prévention commence avant même l’entrée en fonction.

				<br><a style="text-decoration: underline;" href="<?php echo alabri_url($documents['protocole'][0]) ?>.pdf" download="<?php echo($documents['protocole'][1]) ?>.pdf"> Télécharger ici au format PDF le protocole de vérification des antécédents des adultes</a>
            </p>

            <br>
			<h3 class="text-heading">Les fiches et formulaires officiels</h3>
			<p>
				Pour assurer l’application effective de la politique, des outils pratiques sont mis à la disposition des membres et structures de l’association. Il s’agit de :
				<div style="padding-left: 50px;">
					<li> La fiche d’engagement à la protection des enfants et jeunes <a href="<?php echo alabri_url($documents['engagement'][0]) ?>.pdf" download="<?php echo($documents['engagement'][1]) ?>.pdf" style="text-decoration:underline;">(Télécharger la fiche)</a>,</li>

					<li> La fiche d’autorisation de reproduction et d’utilisation d’image <a href="<?php echo alabri_url($documents['autorisationimage'][0]) ?>.pdf" download="<?php echo($documents['autorisationimage'][1]) ?>.pdf" style="text-decoration:underline;">(Télécharger la fiche)</a>,</li>

					<li> La fiche de signalement <a href="<?php echo alabri_url($documents['fichesignalement'][0]) ?>.pdf" download="<?php echo($documents['fichesignalement'][1]) ?>.pdf" style="text-decoration:underline;">(Télécharger la fiche)</a></li>

					<li> Le formulaire de candidature à la vérification des antécédents <a href="<?php echo alabri_url($documents['candidature'][0]) ?>.pdf" download="<?php echo($documents['candidature'][1]) ?>.pdf" style="text-decoration:underline;">(Télécharger la fiche)</a>, </li>

					<li> Le formulaire de consentement à la vérification des antécédents <a href="<?php echo alabri_url($documents['consentement'][0]) ?>.pdf" download="<?php echo($documents['consentement'][1]) ?>.pdf" style="text-decoration:underline;">(Télécharger la fiche)</a>,</li>

					<li> La fiche de suivi de vérification des antécédents <a href="<?php echo alabri_url($documents['suivie'][0]) ?>.pdf" download="<?php echo($documents['suivie'][1]) ?>.pdf" style="text-decoration:underline;">(Télécharger la fiche)</a>,</li>
					
					<li> Le questionnaire pour personnes de références dans le cadre de la vérification des antécédents <a href="<?php echo alabri_url($documents['questions'][0]) ?>.pdf" download="<?php echo($documents['questions'][1]) ?>.pdf" style="text-decoration:underline;">(Télécharger la fiche)</a>.</li>
				</div>
            </p>


            <p>
            	Le Scoutisme Béninois réaffirme que la protection des enfants et des jeunes est une priorité absolue. Aucun comportement inapproprié ne sera toléré. Ensemble, construisons un Scoutisme sûr, responsable et exemplaire.
            </p>
			<center>
				<img src="<?php echo img_url('abri.jpeg'); ?>" alt="" style="width:150px;">
				<img src="<?php echo img_url('logo.jpg'); ?>" alt="" style="width:160px;">
</center>

		</div>
	</section>
	<?
	require 'footer.php';
	?>
