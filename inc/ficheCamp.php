<?php
$victoires = Victoire::nombre($camp->id);
$objectifs = array_column(Victoire::objectifsDe($camp->id), 'nom');
$adversaires = array_column($camp->adversaires(), 'nom');
$joueursDuCamp = $joueursParCamp[$camp->id] ?? array();
$rubriqueDuCamp = Camp::VISUELS[$camp->id];
?>
<section class="panneau rubrique fiche-camp" id="rubrique-<?= $rubriqueDuCamp ?>" data-rubrique="<?= $rubriqueDuCamp ?>" style="--accent:<?= htmlspecialchars($camp->couleur) ?>">
    <div>
        <?= Vue::banniereCamp($camp->id) ?>
        <p class="md3-secondary"><?= htmlspecialchars($camp->histoire) ?></p>
    </div>
    <div>
        <?php if($victoires > 0){ ?>
        <div class="pastilles"><?= Vue::pastille(quantite('victoire', 'victoires', $victoires), Vue::PASTILLE_OK) ?></div>
        <?php } ?>
        <p><strong>Avantage :</strong> <?= htmlspecialchars($camp->avantage()) ?></p>
        <p><strong>Objectifs :</strong> <?= htmlspecialchars(implode(' · ', $objectifs)) ?></p>
        <p><strong>Adversaires :</strong> <?= htmlspecialchars(implode(', ', $adversaires)) ?></p>
        <?= Vue::jauge('Planètes', $planetesParCamp[$camp->id], $planetesDesCamps, Icone::PLANETES) ?>
        <p><strong><?= quantite('joueur', 'joueurs', count($joueursDuCamp)) ?></strong></p>
        <div class="joueurs-camp">
            <?php
            foreach(array_slice($joueursDuCamp, 0, CAMP_TOP_JOUEURS) as $rang => $ligneJoueur){
                require 'inc/joueurDuCamp.php';
            }
            ?>
        </div>
    </div>
</section>
