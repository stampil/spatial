<?php
$neutres = Classement::planetesNeutres();
$toutes = $planetesDesCamps + $neutres;
$parts = array();
foreach(Camp::liste() as $ligneCamp){
    $parts[] = array('nom' => $ligneCamp->nom, 'couleur' => $ligneCamp->couleur, 'planetes' => $planetesParCamp[$ligneCamp->id]);
}
$parts[] = array('nom' => Camp::SANS_CAMP_NOM, 'couleur' => Camp::SANS_CAMP_COULEUR, 'planetes' => $neutres);
if($toutes > 0){
?>
<section class="panneau">
    <h2 class="panneau__titre">Contrôle de la galaxie</h2>
    <div class="repartition" role="img" aria-label="Répartition des planètes entre les camps">
        <?php foreach($parts as $part){ ?>
        <span style="flex:<?= $part['planetes'] ?>;background:<?= htmlspecialchars($part['couleur']) ?>"></span>
        <?php } ?>
    </div>
    <p class="md3-secondary repartition__legende">
        <?php foreach($parts as $part){ ?>
        <span class="md3-camp-nom"><?= Camp::point($part['couleur']) ?> <?= htmlspecialchars($part['nom']) ?> <?= Vue::pourcent(intdiv($part['planetes'] * Camp::PERCENT, $toutes)) ?></span>
        <?php } ?>
    </p>
</section>
<?php } ?>
