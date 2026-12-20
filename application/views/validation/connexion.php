	<?php
	require __DIR__.'/../header.php';
	require __DIR__.'/../recensement/style.php';
	?>
	<section class="banner-area relative">
		<div class="overlay overlay-bg"></div>
		<div class="container">
			<div class="row justify-content-lg-end align-items-center banner-content">
				<div class="col-lg-5">
					<h1 class="text-white">Validation du recensement</h1>
					<p>Espace réservé aux CDS et aux CSR</p>
				</div>
			</div>
		</div>
	</section>

	<section class="section-gap recensement">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-lg-5 col-md-8">
					<h2 class="contact-title"><i class="fa fa-lock"></i> Connexion</h2>
					<p>Connectez-vous avec l'identifiant de votre district (CDS) ou de votre région (CSR) remis par le Commissariat National.</p>
					<?php if($erreur != ''){ ?>
						<div class="alert alert-danger"><?php echo htmlspecialchars($erreur) ?></div>
					<?php } ?>
					<form method="post" action="<?php echo lien('Validation','connexion') ?>" class="form-contact">
						<div class="form-group">
							<label class="champ" for="login"><i class="fa fa-user"></i> Identifiant</label>
							<input class="form-control" type="text" id="login" name="login" placeholder="ex. cds-parakou ou csr-zou-collines" autocomplete="username" autocapitalize="none" required>
						</div>
						<div class="form-group">
							<label class="champ" for="motDePasse"><i class="fa fa-key"></i> Mot de passe</label>
							<input class="form-control" type="password" id="motDePasse" name="motDePasse" autocomplete="current-password" required>
						</div>
						<button type="submit" class="primary-btn" style="border: none; cursor: pointer;"><i class="fa fa-sign-in"></i> Se connecter</button>
					</form>
				</div>
			</div>
		</div>
	</section>

	<?php
	require __DIR__.'/../footer.php';
	?>
