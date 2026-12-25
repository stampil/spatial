<?php
$rubriqueDuCamp = Camp::VISUELS[$idCamp];
$victoires = Victoire::nombre($idCamp);
$planetesDuCamp = $planetesParCamp[$idCamp];
$effectifs = quantite('planete', 'planetes', $planetesDuCamp).' · '.quantite('joueur', 'joueurs', count($joueursParCamp[$idCamp] ?? array()));
$fondDuCamp = '--accent:'.Camp::couleurDe($idCamp).';background-image:url('.Vue::fichierBanniereCamp($idCamp).')';
?>
<a class="camps__case" href="#rubrique-<?= $rubriqueDuCamp ?>" data-rubrique="<?= $rubriqueDuCamp ?>" style="<?= htmlspecialchars($fondDuCamp) ?>">
    <?= Vue::emblemeCamp($idCamp, Vue::EMBLEME_GRAND) ?>
    <strong class="camps__nom"><?= htmlspecialchars(Camp::nomDe($idCamp)) ?></strong>
    <span class="camps__part"><?= Vue::pourcent(intdiv($planetesDuCamp * Camp::PERCENT, $planetesDeLUnivers)) ?></span>
    <span class="camps__effectifs"><?= $effectifs ?></span>
    <?php if($victoires > 0){ ?>
    <span class="camps__victoires"><?= quantite('victoire', 'victoires', $victoires) ?></span>
    <?php } ?>
</a>
