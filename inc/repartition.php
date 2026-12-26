<?php
$partNeutre = Camp::SANS_CAMP_NOM.' '.Vue::pourcent(intdiv($neutres * Camp::PERCENT, $planetesDeLUnivers));
?>
<div class="repartition" role="img" aria-label="Contrôle de la galaxie. <?= $partNeutre ?>">
    <?php foreach($campsDuSienAuxAutres as $idCamp){ ?>
    <span style="flex:<?= $planetesParCamp[$idCamp] ?>;background:<?= htmlspecialchars(Camp::couleurDe($idCamp)) ?>"></span>
    <?php } ?>
    <span class="repartition__neutre" style="flex:<?= $neutres ?>"><?= $partNeutre ?></span>
</div>
