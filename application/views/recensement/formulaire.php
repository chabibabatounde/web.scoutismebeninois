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
					<h1 class="text-white">Recensement des unités</h1>
					<p>Faites connaître votre unité au Scoutisme Béninois</p>
				</div>
			</div>
		</div>
	</section>

	<section class="section-gap recensement">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-lg-9">
					<h2 class="contact-title">Recensement des unités au Scoutisme Béninois</h2>
					<p>Remplissez les 4 étapes du formulaire. Les champs marqués d'une <strong>*</strong> sont obligatoires.</p>
					<div class="alert alert-warning note-importante">
						<strong>Note importante :</strong> La participation à ce recensement constitue une démarche purement statistique et administrative ; elle ne vaut en aucun cas reconnaissance tacite des unités scoutes enregistrées.
					</div>

					<div class="etapes">
						<div class="etape active" data-etape="1">1. Localisation</div>
						<div class="etape" data-etape="2">2. Unité</div>
						<div class="etape" data-etape="3">3. Responsables</div>
						<div class="etape" data-etape="4">4. Récapitulatif</div>
					</div>

					<div class="alert alert-danger" id="erreurs" style="display: none; white-space: pre-line;"></div>

					<form id="scoutForm" class="form-contact contact_form" novalidate>
						<input type="hidden" name="jeton" value="<?php echo $jeton ?>">

						<!-- Page 1: Localisation -->
						<div class="form-page active" id="page1">
							<h4 class="page-title"><i class="fa fa-globe"></i>Localisez votre unité</h4>
							<div class="row">
								<div class="col-md-6">
									<div class="form-group">
										<label class="champ" for="region"><i class="fa fa-map-signs"></i> Région scoute *</label>
										<select class="form-control RegistraForm" id="region" name="region" required>
											<option value="">Choisir votre région</option>
											<?php
											foreach ($regions as $region) {
											?>
											<option value="<?php echo $region['idRegion'] ?>"><?php echo htmlspecialchars($region['nomRegion']) ?></option>
											<?php
											}
											?>
										</select>
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<label class="champ" for="district"><i class="fa fa-map-marker"></i> District scout *</label>
										<select class="form-control RegistraForm" id="district" name="district" required>
											<option value="">Choisir votre district</option>
										</select>
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<label class="champ" for="branche"><i class="fa fa-tags"></i> Branche de l'unité *</label>
										<select class="form-control RegistraForm" id="branche" name="branche" required>
											<option value="">Choisir branche scoute</option>
											<option value="1">Jaune (Meute)</option>
											<option value="2">Verte (Troupe féminine)</option>
											<option value="3">Verte (Troupe masculine)</option>
											<option value="4">Orange (Légion)</option>
											<option value="5">Rouge (Clan)</option>
										</select>
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<label class="champ" for="commune"><i class="fa fa-map-pin"></i> Commune d'implantation *</label>
										<select class="form-control RegistraForm" id="commune" name="commune" required>
											<option value="">Choisir la commune</option>
											<?php
											foreach ($communes as $commune) {
											?>
											<option value="<?php echo $commune['idCommune'] ?>" data-region="<?php echo $commune['region'] ?>"><?php echo htmlspecialchars($commune['nomCommune']) ?></option>
											<?php
											}
											?>
										</select>
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<label class="champ" for="arrondissement"><i class="fa fa-map-o"></i> Arrondissement d'implantation *</label>
										<select class="form-control RegistraForm" id="arrondissement" name="arrondissement" required>
											<option value="">Choisir l'arrondissement</option>
										</select>
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<label class="champ" for="quartier"><i class="fa fa-home"></i> Village / Quartier de ville *</label>
										<input class="form-control RegistraForm" id="quartier" name="quartier" type="text" maxlength="300" placeholder="Village / Quartier de ville" required>
									</div>
								</div>
							</div>
						</div>

						<!-- Page 2: Enregistrement de l'unité -->
						<div class="form-page" id="page2">
							<h4 class="page-title"><i class="fa fa-fire"></i>Enregistrez votre unité</h4>
							<div class="row">
								<div class="col-md-12">
									<div class="form-group">
										<label class="champ" for="nomUnite"><i class="fa fa-keyboard-o"></i> Nom de votre unité *</label>
										<input class="form-control RegistraForm" id="nomUnite" name="nomUnite" type="text" maxlength="255" placeholder="Nom de votre unité" required>
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<label class="champ" for="efffemme"><i class="fa fa-venus"></i> Effectif féminin *</label>
										<input class="form-control RegistraForm" id="efffemme" name="effectifFemme" type="number" min="0" placeholder="0" required>
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<label class="champ" for="effmasc"><i class="fa fa-mars"></i> Effectif masculin *</label>
										<input class="form-control RegistraForm" id="effmasc" name="effectifHomme" type="number" min="0" placeholder="0" required>
									</div>
								</div>
								<div class="col-md-12">
									<div class="form-group">
										<label class="champ" for="facebook"><i class="fa fa-facebook-square"></i> Page facebook de l'unité</label>
										<input class="form-control RegistraForm" id="facebook" name="facebook" type="text" maxlength="512" placeholder="Lien de la page facebook">
									</div>
								</div>
							</div>
						</div>

						<!-- Page 3: Responsables de l'unité -->
						<div class="form-page" id="page3">
							<h4 class="page-title"><i class="fa fa-user-circle"></i>Responsables</h4>
							<div class="row">
								<div class="col-md-12">
									<div class="form-group">
										<label class="champ" for="chefUnite"><i class="fa fa-user"></i> Chef / Cheftaine d'unité *</label>
										<input class="form-control RegistraForm" id="chefUnite" name="chefUnite" type="text" maxlength="255" placeholder="Nom et prénoms" required>
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<label class="champ" for="telephone"><i class="fa fa-phone"></i> Téléphone Chef/Cheftaine d'unité *</label>
										<input class="form-control RegistraForm" id="telephone" name="telephone" type="tel" pattern="\+?[0-9 ]{8,20}" placeholder="Numéro de téléphone" required>
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<label class="champ" for="email"><i class="fa fa-envelope-o"></i> Email</label>
										<input class="form-control RegistraForm" id="email" name="email" type="email" maxlength="255" placeholder="Adresse e-mail">
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<label class="champ" for="adjoint"><i class="fa fa-user-plus"></i> Chef / Cheftaine d'unité adjoint.e</label>
										<input class="form-control RegistraForm" id="adjoint" name="adjoint" type="text" maxlength="255" placeholder="Nom et prénoms">
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<label class="champ" for="telephoneAdjoint"><i class="fa fa-phone"></i> Téléphone Chef/Cheftaine d'unité adjoint.e</label>
										<input class="form-control RegistraForm" id="telephoneAdjoint" name="telephoneAdjoint" type="tel" pattern="\+?[0-9 ]{8,20}" placeholder="Numéro de téléphone">
									</div>
								</div>

								<div class="col-md-6">
									<div class="form-group">
										<label class="champ" for="assistant1"><i class="fa fa-user-plus"></i> 1er(e) assistant(e)</label>
										<input class="form-control RegistraForm" id="assistant1" name="assistant1" type="text" maxlength="255" placeholder="Nom et prénoms">
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<label class="champ" for="assistant2"><i class="fa fa-user-plus"></i> 2eme assistant(e)</label>
										<input class="form-control RegistraForm" id="assistant2" name="assistant2" type="text" maxlength="255" placeholder="Nom et prénoms">
									</div>
								</div>
							</div>
						</div>

						<!-- Page 4: Récapitulatif des informations -->
						<div class="form-page" id="page4">
							<h4 class="page-title"><i class="fa fa-check-square-o"></i>Récapitulatif des informations</h4>
							<div class="recap">
								<div class="row ligne"><div class="col-md-12"><strong><i class="fa fa-keyboard-o"></i>Mon unité</strong> : <span class="field" data-champ="nomUnite"></span></div></div>
								<div class="row ligne"><div class="col-md-12"><strong><i class="fa fa-tags"></i>Branche</strong> : <span class="field" data-champ="branche"></span></div></div>
								<div class="row ligne">
									<div class="col-md-6"><strong><i class="fa fa-venus"></i>Eff. Féminin</strong> : <span class="field" data-champ="efffemme"></span></div>
									<div class="col-md-6"><strong><i class="fa fa-mars"></i>Eff. Masculin</strong> : <span class="field" data-champ="effmasc"></span></div>
								</div>
								<div class="row ligne">
									<div class="col-md-6"><strong><i class="fa fa-map-signs"></i>Région</strong> : <span class="field" data-champ="region"></span></div>
									<div class="col-md-6"><strong><i class="fa fa-map-marker"></i>District</strong> : <span class="field" data-champ="district"></span></div>
								</div>
								<div class="row ligne"><div class="col-md-12"><strong><i class="fa fa-map-pin"></i>Localisation</strong> : <span class="field" data-champ="localisation"></span></div></div>
								<div class="row ligne">
									<div class="col-md-6"><strong><i class="fa fa-phone"></i>Téléphone</strong> : <span class="field" data-champ="telephone"></span></div>
									<div class="col-md-6"><strong><i class="fa fa-envelope-o"></i>E-mail</strong> : <span class="field" data-champ="email"></span></div>
								</div>
								<div class="row ligne"><div class="col-md-12"><strong><i class="fa fa-user"></i>Chef d'unité</strong> : <span class="field" data-champ="chefUnite"></span></div></div>
								<div class="row ligne"><div class="col-md-12"><strong><i class="fa fa-user"></i>Adjoint(e)</strong> : <span class="field" data-champ="adjoint"></span></div></div>
								<div class="row ligne"><div class="col-md-12"><strong><i class="fa fa-phone"></i>Téléphone adjoint(e)</strong> : <span class="field" data-champ="telephoneAdjoint"></span></div></div>
								<div class="row ligne">
									<div class="col-md-6"><strong><i class="fa fa-user-plus"></i>1er(e) Assistant(e)</strong> : <span class="field" data-champ="assistant1"></span></div>
									<div class="col-md-6"><strong><i class="fa fa-user-plus"></i>2eme Assistant(e)</strong> : <span class="field" data-champ="assistant2"></span></div>
								</div>
							</div>
							<div class="form-check" style="margin-top: 25px;">
								<input class="form-check-input" type="checkbox" id="acceptTerms" name="acceptTerms" value="1" required>
								<label class="form-check-label" for="acceptTerms">
									J'atteste que les informations fournies sont exactes et complètes
								</label>
							</div>
						</div>
					</form>

					<div class="navigation">
						<button type="button" class="secondary-btn" id="prevBtn" style="display: none;"><i class="fa fa-arrow-left"></i> Précédent</button>
						<button type="button" class="primary-btn" id="nextBtn">Suivant <i class="fa fa-arrow-right"></i></button>
						<button type="button" class="primary-btn" id="submitBtn" style="display: none;" disabled title="Cochez d'abord la case d'attestation"><i class="fa fa-check"></i> Valider</button>
					</div>
				</div>
			</div>
		</div>
	</section>

	<?php
	require __DIR__.'/../footer.php';
	?>
	<script type="text/javascript">
		var URL_DISTRICTS = "<?php echo lien('Recensement','districts/') ?>";
		var URL_ARRONDISSEMENTS = "<?php echo lien('Recensement','arrondissements/') ?>";
		var URL_ENREGISTRER = "<?php echo lien('Recensement','enregistrer') ?>";
		var pageActuelle = 1;
		var nbPages = 4;

		// Les <select> du site sont transformés par nice-select (main.js) : on le met à jour après chaque changement
		function remplirSelect(id, liste, cle, libelle, premier) {
			var select = $("#" + id);
			select.empty().append($("<option>").val("").text(premier));
			$.each(liste, function (i, element) {
				select.append($("<option>").val(element[cle]).text(element[libelle]));
			});
			select.niceSelect("update");
		}

		// Toutes les communes (chargées dans la page) : on n'affiche que celles de la région choisie
		var toutesCommunes = $("#commune option").filter(function () { return this.value != ""; }).map(function () {
			return { idCommune: this.value, nomCommune: $(this).text(), region: $(this).data("region") };
		}).get();

		function filtrerCommunes(region) {
			var liste = toutesCommunes.filter(function (c) { return c.region == region; });
			// Région sans commune rattachée (ex. Université d'Abomey-Calavi) : toutes les communes
			if (liste.length == 0) liste = toutesCommunes;
			remplirSelect("commune", liste, "idCommune", "nomCommune", "Choisir la commune");
			remplirSelect("arrondissement", [], "", "", "Choisir l'arrondissement");
		}

		$("#region").on("change", function () {
			filtrerCommunes(this.value);
			if (this.value == "") { remplirSelect("district", [], "", "", "Choisir votre district"); return; }
			remplirSelect("district", [], "", "", "Chargement...");
			$.getJSON(URL_DISTRICTS + this.value, function (liste) {
				remplirSelect("district", liste, "idDistrict", "nomDistrict", "Choisir votre district");
			});
		});

		$("#commune").on("change", function () {
			if (this.value == "") { remplirSelect("arrondissement", [], "", "", "Choisir l'arrondissement"); return; }
			remplirSelect("arrondissement", [], "", "", "Chargement...");
			$.getJSON(URL_ARRONDISSEMENTS + this.value, function (liste) {
				remplirSelect("arrondissement", liste, "idArrondissement", "nomArrondissement", "Choisir l'arrondissement");
			});
		});

		function marquer(champ, invalide) {
			$(champ).toggleClass("is-invalid", invalide);
			$(champ).next(".nice-select").toggleClass("is-invalid", invalide);
		}

		// Vérifie les champs de la page affichée avant de passer à la suivante
		function pageValide(numero) {
			var valide = true;
			// nice-select recopie la classe RegistraForm sur ses <div> : on ne vise que les vrais champs
			$("#page" + numero).find("input.RegistraForm, select.RegistraForm, #acceptTerms").each(function () {
				var invalide = !this.checkValidity();
				marquer(this, invalide);
				if (invalide) valide = false;
			});
			if (numero == 2) {
				var total = parseInt($("#efffemme").val() || 0) + parseInt($("#effmasc").val() || 0);
				if (total == 0) {
					marquer("#efffemme", true);
					marquer("#effmasc", true);
					valide = false;
				}
			}
			return valide;
		}

		function texteSelect(id) {
			var s = document.getElementById(id);
			return s.selectedIndex > 0 ? s.options[s.selectedIndex].text : "";
		}

		function remplirRecapitulatif() {
			var valeurs = {
				nomUnite: $("#nomUnite").val(),
				branche: texteSelect("branche"),
				efffemme: $("#efffemme").val(),
				effmasc: $("#effmasc").val(),
				region: texteSelect("region"),
				district: texteSelect("district"),
				localisation: $("#quartier").val() + ", " + texteSelect("arrondissement") + ", " + texteSelect("commune"),
				telephone: $("#telephone").val(),
				email: $("#email").val(),
				chefUnite: $("#chefUnite").val(),
				adjoint: $("#adjoint").val(),
				telephoneAdjoint: $("#telephoneAdjoint").val(),
				assistant1: $("#assistant1").val(),
				assistant2: $("#assistant2").val()
			};
			$(".recap .field").each(function () {
				$(this).text(valeurs[$(this).data("champ")] || "—");
			});
		}

		function afficherPage(numero) {
			$(".form-page").removeClass("active");
			$("#page" + numero).addClass("active");
			$(".etape").each(function () {
				$(this).toggleClass("active", parseInt($(this).data("etape")) <= numero);
			});
			$("#prevBtn").toggle(numero > 1);
			$("#nextBtn").toggle(numero < nbPages);
			$("#submitBtn").toggle(numero == nbPages);
			if (numero == nbPages) remplirRecapitulatif();
			pageActuelle = numero;
			$("html, body").animate({ scrollTop: $(".recensement").offset().top - 80 }, 300);
		}

		$("#nextBtn").on("click", function () {
			if (pageValide(pageActuelle)) afficherPage(pageActuelle + 1);
		});
		$("#prevBtn").on("click", function () {
			afficherPage(pageActuelle - 1);
		});

		// Le bouton Valider reste inactif tant que l'attestation n'est pas cochée
		$("#acceptTerms").on("change", function () {
			$("#submitBtn").prop("disabled", !this.checked);
		});

		$("#submitBtn").on("click", function () {
			if (!$("#acceptTerms").is(":checked") || !pageValide(4)) return;
			var bouton = $(this);
			bouton.prop("disabled", true);
			$("#erreurs").hide();
			$.ajax({ url: URL_ENREGISTRER, method: "POST", data: $("#scoutForm").serialize(), dataType: "json" })
				.done(function (reponse) {
					if (reponse.statut == "ok") {
						window.location.href = reponse.redirection;
					} else {
						$("#erreurs").text(reponse.message).show();
						bouton.prop("disabled", false);
						$("html, body").animate({ scrollTop: $(".recensement").offset().top - 80 }, 300);
					}
				})
				.fail(function () {
					$("#erreurs").text("Impossible de joindre le serveur. Vérifiez votre connexion et réessayez.").show();
					bouton.prop("disabled", false);
				});
		});
	</script>
