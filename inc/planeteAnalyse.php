<?php
$structures = array(
    quantite('bouclier_planetaire', 'boucliers_planetaires', $analyse['boucliers']),
    quantite('canon_orbital', 'canons_orbitaux', $analyse['canons']),
);
if(($analyse['station'] ?? 0) > 0){
    $structures[] = 'station de niveau '.$analyse['station'];
}
$orbite = array_filter($analyse['flotte']);
// Already told with the structures.
unset($orbite[Vaisseau::STATION]);
$vies = $planete->gouverneur === 0 ? Vaisseau::viesPleines($orbite, $planete->id_camp) : array();
$gouverneur = 'aucun';
if($analyse['gouverneur'] !== null){
    $gouverneur = 'en place ('.quantite('etoile', 'etoiles', $analyse['gouverneur']).')';
}
?>
<p class="md3-secondary"><?= implode(' · ', $structures) ?></p>
<?php if(count($orbite) > 0){ ?>
<p class="md3-secondary">Flotte en orbite :</p>
<?= Vue::composition($orbite, $campApparent, $vies) ?>
<?php } ?>
<p class="md3-secondary"><?= quantite('batiment', 'batiments', $analyse['batiments']) ?> · gouverneur : <?= $gouverneur ?> · analysée le <?= Vue::instant($analyse['le']) ?></p>
