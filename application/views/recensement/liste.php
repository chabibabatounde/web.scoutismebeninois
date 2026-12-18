<?php
require __DIR__.'/../admin_header.php';
$totalUnites = 0; $totalFilles = 0; $totalGarcons = 0;
foreach ($statistiques as $s) { $totalUnites += $s['unites']; $totalFilles += $s['filles']; $totalGarcons += $s['garcons']; }
?>
<style>
	.rec-table { width: 100%; border-collapse: collapse; font-size: 13px; margin-top: 15px; }
	.rec-table th, .rec-table td { border: 1px solid #ddd; padding: 6px; text-align: left; vertical-align: top; }
	.rec-table th { background: #2c5f2d; color: #fff; }
	.rec-table tr:nth-child(even) td { background: #f7f7f7; }
	.rec-filtres a { margin-right: 10px; }
	.rec-filtres a.actif { font-weight: bold; text-decoration: underline; }
</style>
<div style="padding: 20px;">
	<h2>Recensement des unités</h2>
	<p>
		<strong><?php echo $totalUnites ?></strong> unités recensées —
		<strong><?php echo $totalFilles + $totalGarcons ?></strong> membres
		(<?php echo $totalFilles ?> filles, <?php echo $totalGarcons ?> garçons)
		&nbsp;|&nbsp; <a href="<?php echo lien('Recensement','export/'.$region) ?>">Télécharger en CSV (Excel)</a>
		&nbsp;|&nbsp; <a target="_blank" href="<?php echo lien('Recensement','index') ?>">Ouvrir le formulaire</a>
	</p>

	<table class="rec-table" style="width:auto;">
		<tr><th>Région</th><th>Unités</th><th>Filles</th><th>Garçons</th><th>Total</th></tr>
		<?php foreach ($statistiques as $s) { ?>
		<tr>
			<td><?php echo htmlspecialchars($s['nomRegion']) ?></td>
			<td><?php echo $s['unites'] ?></td>
			<td><?php echo $s['filles'] ?></td>
			<td><?php echo $s['garcons'] ?></td>
			<td><?php echo $s['filles'] + $s['garcons'] ?></td>
		</tr>
		<?php } ?>
	</table>

	<p class="rec-filtres" style="margin-top: 20px;">
		Filtrer :
		<a class="<?php echo $region==0 ? 'actif' : '' ?>" href="<?php echo lien('Recensement','liste') ?>">Toutes</a>
		<?php foreach ($regions as $r) { ?>
			<a class="<?php echo $region==$r['idRegion'] ? 'actif' : '' ?>" href="<?php echo lien('Recensement','liste/'.$r['idRegion']) ?>"><?php echo htmlspecialchars($r['nomRegion']) ?></a>
		<?php } ?>
	</p>

	<table class="rec-table">
		<tr>
			<th>#</th><th>Unité</th><th>Branche</th><th>Région / District</th><th>Localisation</th>
			<th>F</th><th>G</th><th>Chef d'unité</th><th>Contact</th><th>Adjoint / Assistants</th><th>Date</th>
		</tr>
		<?php $i = 0; foreach ($unites as $u) { $i++; ?>
		<tr>
			<td><?php echo $i ?></td>
			<td><?php echo htmlspecialchars($u['nomUnite']) ?></td>
			<td><?php echo htmlspecialchars($u['intituleBranche']) ?></td>
			<td><?php echo htmlspecialchars($u['nomRegion']) ?><br><small><?php echo htmlspecialchars($u['nomDistrict']) ?></small></td>
			<td><?php echo htmlspecialchars($u['quartier']) ?><br><small><?php echo htmlspecialchars($u['nomArrondissement'].', '.$u['nomCommune']) ?></small></td>
			<td><?php echo $u['effectifFemme'] ?></td>
			<td><?php echo $u['effectifHomme'] ?></td>
			<td><?php echo htmlspecialchars($u['chefUnite']) ?></td>
			<td><?php echo htmlspecialchars($u['telephone']) ?><br><small><?php echo htmlspecialchars($u['email']) ?></small></td>
			<td><small><?php echo htmlspecialchars(implode(' / ', array_filter(array(trim($u['adjoint'].($u['telephoneAdjoint']!='' ? ' ('.$u['telephoneAdjoint'].')' : '')), $u['assistant1'], $u['assistant2'])))) ?></small></td>
			<td><small><?php echo $u['dateRecensement'] ? $showDate($u['dateRecensement']) : '' ?></small></td>
		</tr>
		<?php } ?>
	</table>
</div>
