	<?php
	require __DIR__.'/../header.php';
	require __DIR__.'/../recensement/style.php';
	$monNiveau = $responsable['type'];
	$perimetre = $monNiveau == 'CDS' ? 'District '.$responsable['libelle'] : 'Région '.$responsable['libelle'];
	$requete = http_build_query(array_filter($filtres));
	// Le CDS ne voit que sa propre décision ; le CSR voit aussi celle du CDS
	$niveauxVisibles = $monNiveau == 'CSR' ? array('CDS', 'CSR') : array('CDS');
	$badge = function($statut, $commentaire, $date) use ($statuts, $showDate){
		$cle = $statut ? $statut : 'en_attente';
		$html = '<span class="badge-statut statut-'.$cle.'">'.$statuts[$cle].'</span>';
		$html .= '<small class="detail-decision">'.($date ? 'le '.$showDate($date) : '').($commentaire != '' ? '<br>« '.htmlspecialchars($commentaire).' »' : '').'</small>';
		return $html;
	};
	?>
	<style type="text/css">
		.validation .entete { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 10px; margin-bottom: 20px; }
		.validation .entete h2 { margin: 0; color: #050a2d; }
		.validation .compteurs { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 20px; }
		.validation .compteur { flex: 1; min-width: 120px; padding: 12px; background: #f9f9ff; border-bottom: 3px solid #ececec; text-align: center; color: #050a2d; }
		.validation .compteur strong { display: block; font-size: 24px; font-family: "Lora", serif; }
		.validation .compteur.actif { border-bottom-color: #050a2d; }
		.validation .compteur:hover { text-decoration: none; background: #f0f0fa; }
		.validation .filtres { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; margin-bottom: 15px; }
		.validation .filtres .nice-select { min-width: 200px; }
		.validation table { width: 100%; font-size: 13px; border-collapse: collapse; }
		.validation th { background: #050a2d; color: #fff; padding: 8px 6px; font-weight: normal; white-space: nowrap; }
		.validation td { border-bottom: 1px solid #ececec; padding: 8px 6px; vertical-align: top; color: #333; }
		.validation tr:target td, .validation tr.maj td { background: #fffbe6; }
		.validation td small { color: #777; }
		.badge-statut { display: inline-block; padding: 2px 8px; border-radius: 10px; font-size: 12px; white-space: nowrap; }
		.statut-en_attente { background: #ececec; color: #555; }
		.statut-valide { background: #d4edda; color: #155724; }
		.statut-rejete { background: #f8d7da; color: #721c24; }
		.statut-inconnu { background: #fff3cd; color: #856404; }
		.detail-decision { display: block; margin-top: 3px; }
		.boutons-decision { display: flex; gap: 4px; margin-top: 6px; }
		.btn-dec { border: 1px solid #ccc; background: #fff; padding: 3px 7px; font-size: 12px; cursor: pointer; white-space: nowrap; }
		.btn-dec.valide.actif, .btn-dec.valide:hover { background: #28a745; border-color: #28a745; color: #fff; }
		.btn-dec.rejete.actif, .btn-dec.rejete:hover { background: #dc3545; border-color: #dc3545; color: #fff; }
		.btn-dec.inconnu.actif, .btn-dec.inconnu:hover { background: #e0a800; border-color: #e0a800; color: #fff; }
		.btn-dec:disabled { opacity: .5; cursor: wait; }
	</style>

	<section class="section-gap recensement validation" style="padding-top: 140px;">
		<div class="container-fluid" style="max-width: 1400px;">
			<div class="entete">
				<div>
					<h2>Validation du recensement</h2>
					<p style="margin: 0;"><i class="fa fa-user-circle"></i> <?php echo $monNiveau == 'CDS' ? 'Commissaire de District' : 'Commissaire Scout Régional' ?> — <strong><?php echo htmlspecialchars($perimetre) ?></strong></p>
				</div>
				<div>
					<a class="primary-btn" href="<?php echo lien('Validation','pdf').($requete ? '?'.$requete : '') ?>"><i class="fa fa-file-pdf-o"></i> Exporter en PDF</a>
					<a class="secondary-btn" style="display: inline-block;" href="<?php echo lien('Validation','deconnexion') ?>"><i class="fa fa-sign-out"></i> Déconnexion</a>
				</div>
			</div>

			<?php if($erreur != ''){ ?>
				<div class="alert alert-danger"><?php echo htmlspecialchars($erreur) ?></div>
			<?php } ?>
			<div class="alert alert-danger" id="erreurDecision" style="display: none;"></div>

			<p>
				<?php echo $compteurs['total'] ?> unité(s) recensée(s) dans votre <?php echo $monNiveau == 'CDS' ? 'district' : 'région' ?>,
				<?php echo $compteurs['filles'] + $compteurs['garcons'] ?> membres (<?php echo $compteurs['filles'] ?> filles, <?php echo $compteurs['garcons'] ?> garçons).
				Pour chaque unité, indiquez si vous la <strong>validez</strong>, la <strong>rejetez</strong> ou si elle vous est <strong>inconnue</strong>.
				<?php if($monNiveau == 'CSR'){ ?>L'avis du CDS est affiché à titre indicatif.<?php } ?>
			</p>

			<div class="compteurs">
				<?php
				$tuiles = array_merge(array('' => 'Toutes'), $statuts);
				foreach ($tuiles as $cle => $libelle) {
					$lienTuile = lien('Validation','index').'?'.http_build_query(array_filter(array('statut' => $cle, 'district' => $filtres['district'])));
				?>
				<a class="compteur <?php echo $filtres['statut'] == $cle ? 'actif' : '' ?>" href="<?php echo $lienTuile ?>">
					<strong data-compteur="<?php echo $cle == '' ? 'total' : $cle ?>"><?php echo $compteurs[$cle == '' ? 'total' : $cle] ?></strong>
					<?php echo $libelle ?>
				</a>
				<?php } ?>
			</div>

			<form class="filtres" method="get" action="<?php echo lien('Validation','index') ?>">
				<select name="statut">
					<option value="">Toutes les décisions <?php echo $monNiveau ?></option>
					<?php foreach ($statuts as $cle => $libelle) { ?>
						<option value="<?php echo $cle ?>" <?php echo $filtres['statut'] == $cle ? 'selected' : '' ?>><?php echo $libelle ?></option>
					<?php } ?>
				</select>
				<?php if($monNiveau == 'CSR'){ ?>
				<select name="district">
					<option value="">Tous les districts</option>
					<?php foreach ($districts as $d) { ?>
						<option value="<?php echo $d['idDistrict'] ?>" <?php echo $filtres['district'] == $d['idDistrict'] ? 'selected' : '' ?>><?php echo htmlspecialchars($d['nomDistrict']) ?></option>
					<?php } ?>
				</select>
				<?php } ?>
				<button type="submit" class="secondary-btn" style="line-height: 40px;"><i class="fa fa-filter"></i> Filtrer</button>
			</form>

			<div class="table-responsive">
				<table>
					<tr>
						<th>#</th>
						<th>Unité</th>
						<?php if($monNiveau == 'CSR'){ ?><th>District</th><?php } ?>
						<th>Localisation</th>
						<th>Effectif</th>
						<th>Encadrement</th>
						<?php foreach ($niveauxVisibles as $niveau) { ?><th><?php echo $niveau == $monNiveau ? 'Ma décision' : 'Avis '.$niveau ?></th><?php } ?>
					</tr>
					<?php if(sizeof($unites) == 0){ ?>
					<tr><td colspan="<?php echo 5 + sizeof($niveauxVisibles) + ($monNiveau == 'CSR' ? 1 : 0) ?>" style="text-align: center; padding: 30px;">Aucune unité ne correspond à cette sélection.</td></tr>
					<?php } ?>
					<?php $i = 0; foreach ($unites as $u) { $i++; $maDecision = $u['statut'.$monNiveau]; ?>
					<tr id="unite-<?php echo $u['idUnite'] ?>">
						<td><?php echo $i ?></td>
						<td>
							<strong><?php echo htmlspecialchars($u['nomUnite']) ?></strong><br>
							<small><?php echo htmlspecialchars($u['intituleBranche']) ?><?php echo $u['dateRecensement'] ? ' — recensée le '.$showDate($u['dateRecensement']) : '' ?></small>
						</td>
						<?php if($monNiveau == 'CSR'){ ?><td><?php echo htmlspecialchars(trim($u['nomDistrict'])) ?></td><?php } ?>
						<td>
							<?php echo htmlspecialchars($u['quartier']) ?><br>
							<small><?php echo htmlspecialchars($u['nomArrondissement'].', '.$u['nomCommune']) ?></small>
						</td>
						<td style="white-space: nowrap;">
							<?php echo $u['effectifFemme'] ?> F / <?php echo $u['effectifHomme'] ?> G<br>
							<small>Total : <?php echo $u['effectifFemme'] + $u['effectifHomme'] ?></small>
						</td>
						<td>
							<?php echo htmlspecialchars($u['chefUnite']) ?><br>
							<small>
								<?php echo htmlspecialchars($u['telephone']) ?><?php echo $u['email'] != '' ? ' — '.htmlspecialchars($u['email']) : '' ?>
								<?php
								$equipe = array_filter(array(trim($u['adjoint'].($u['telephoneAdjoint'] != '' ? ' ('.$u['telephoneAdjoint'].')' : '')), trim($u['assistant1']), trim($u['assistant2'])));
								if(sizeof($equipe)) echo '<br>Équipe : '.htmlspecialchars(implode(' / ', $equipe));
								?>
							</small>
						</td>
						<?php foreach ($niveauxVisibles as $niveau) { ?>
						<td <?php echo $niveau == $monNiveau ? 'class="ma-decision"' : '' ?> style="min-width: 170px;">
							<div class="decision"><?php echo $badge($u['statut'.$niveau], $u['commentaire'.$niveau], $u['date'.$niveau]) ?></div>
							<?php if($niveau == $monNiveau){ ?>
							<form class="boutons-decision" method="post" action="<?php echo lien('Validation','decision') ?>">
								<input type="hidden" name="jeton" value="<?php echo $jeton ?>">
								<input type="hidden" name="unite" value="<?php echo $u['idUnite'] ?>">
								<input type="hidden" name="commentaire" value="">
								<input type="hidden" name="filtre_statut" value="<?php echo $filtres['statut'] ?>">
								<input type="hidden" name="filtre_district" value="<?php echo $filtres['district'] ?>">
								<button type="submit" name="statut" value="valide" class="btn-dec valide <?php echo $maDecision == 'valide' ? 'actif' : '' ?>" title="Valider l'unité"><i class="fa fa-check"></i> Valider</button>
								<button type="submit" name="statut" value="rejete" class="btn-dec rejete <?php echo $maDecision == 'rejete' ? 'actif' : '' ?>" title="Rejeter l'unité"><i class="fa fa-times"></i> Rejeter</button>
								<button type="submit" name="statut" value="inconnu" class="btn-dec inconnu <?php echo $maDecision == 'inconnu' ? 'actif' : '' ?>" title="Unité inconnue"><i class="fa fa-question"></i> Inconnu</button>
							</form>
							<?php } ?>
						</td>
						<?php } ?>
					</tr>
					<?php } ?>
				</table>
			</div>
		</div>
	</section>

	<script type="text/javascript">
	// Décision sans rechargement de la page (le formulaire marche aussi sans JavaScript)
	$(function(){
		$('.boutons-decision').on('click', '.btn-dec', function(e){
			e.preventDefault();
			var bouton = $(this), form = bouton.closest('form'), statut = bouton.val(), commentaire = '';
			if(statut != 'valide'){
				commentaire = window.prompt(statut == 'rejete' ? "Motif du rejet (facultatif) :" : "Précision (facultatif) :", '');
				if(commentaire === null) return; // annulé
			}
			form.find('[name=commentaire]').val(commentaire);
			var donnees = form.serialize() + '&statut=' + encodeURIComponent(statut);
			form.find('.btn-dec').prop('disabled', true);
			$.ajax({ url: form.attr('action'), type: 'POST', data: donnees, dataType: 'json' })
			.done(function(r){
				if(r.statut != 'ok'){ $('#erreurDecision').text(r.message).show(); return; }
				$('#erreurDecision').hide();
				var cellule = form.closest('td'), ligne = form.closest('tr');
				var detail = $('<small class="detail-decision"></small>').text('le ' + r.date);
				if(r.commentaire != '') detail.append('<br>').append(document.createTextNode('« ' + r.commentaire + ' »'));
				cellule.find('.decision').empty()
					.append($('<span class="badge-statut"></span>').addClass('statut-' + r.decision).text(r.libelle))
					.append(detail);
				form.find('.btn-dec').removeClass('actif');
				bouton.addClass('actif');
				$.each(r.compteurs, function(cle, valeur){ $('[data-compteur=' + cle + ']').text(valeur); });
				ligne.addClass('maj');
				setTimeout(function(){ ligne.removeClass('maj'); }, 1500);
			})
			.fail(function(){ $('#erreurDecision').text("Erreur de connexion. Réessayez.").show(); })
			.always(function(){ form.find('.btn-dec').prop('disabled', false); });
		});
	});
	</script>

	<?php
	require __DIR__.'/../footer.php';
	?>
