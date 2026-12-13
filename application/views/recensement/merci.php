	<?php
	require __DIR__.'/../header.php';
	require 'style.php';
	?>
	<!-- Start top-section Area -->
	<section class="banner-area relative">
		<div class="overlay overlay-bg"></div>
		<div class="container">
			<div class="row justify-content-lg-end align-items-center banner-content">
				<div class="col-lg-5">
					<h1 class="text-white">Merci !</h1>
					<p>Votre unité est recensée</p>
				</div>
			</div>
		</div>
	</section>

	<section class="section-gap recensement">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-lg-8 text-center">
					<i class="fa fa-check-circle" style="font-size: 70px; color: #050a2d;"></i>
					<h2 class="contact-title" style="margin-top: 20px;">Merci pour votre participation !</h2>
					<p>
						L'unité <strong><?php echo htmlspecialchars($nomUnite) ?></strong> a bien été recensée.<br>
						Votre contribution aide le Scoutisme Béninois à mieux connaître et accompagner ses unités.
					</p>
					<br>
					<a class="primary-btn" href="<?php echo lien('Recensement','index') ?>"><i class="fa fa-plus"></i> Recenser une autre unité</a>
					<a class="secondary-btn" style="display: inline-block; margin-left: 10px;" href="<?php echo lien('Welcome','') ?>"><i class="fa fa-home"></i> Retour à l'accueil</a>
				</div>
			</div>
		</div>
	</section>

	<?php
	require __DIR__.'/../footer.php';
	?>
