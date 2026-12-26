<?php
$joueursDuCamp = $joueursParCamp[$camp->id] ?? array();
$rubriqueDuCamp = Camp::VISUELS[$camp->id];
?>
<section class="panneau rubrique fiche-camp" id="rubrique-<?= $rubriqueDuCamp ?>" data-rubrique="<?= $rubriqueDuCamp ?>" style="--accent:<?= htmlspecialchars($camp->couleur) ?>">
    <div class="fiche-camp__partie">
        <h2 class="panneau__titre"><?= Icone::html(Icone::QUARTIER) ?>Avantage</h2>
        <p><?= htmlspecialchars($camp->avantage()) ?></p>
        <p class="md3-secondary"><?= htmlspecialchars($camp->histoire) ?></p>
    </div>
    <div class="fiche-camp__partie">
        <h2 class="panneau__titre"><?= Icone::html(Icone::MISSION) ?>Objectifs</h2>
        <ul class="fiche-camp__liste">
            <?php foreach(Victoire::objectifsDe($camp->id) as $objectif){ ?>
            <li><?= htmlspecialchars($objectif['nom']) ?></li>
            <?php } ?>
        </ul>
        <h2 class="panneau__titre"><?= Icone::html(Icone::ATTAQUE) ?>Adversaires</h2>
        <p class="fiche-camp__adversaires">
            <?php foreach($camp->adversaires() as $adversaire){ ?>
            <span><?= Vue::emblemeCamp((int) $adversaire->id).htmlspecialchars($adversaire->nom) ?></span>
            <?php } ?>
        </p>
    </div>
    <div class="fiche-camp__partie">
        <h2 class="panneau__titre"><?= Icone::html(Icone::PERSOS) ?><?= ucfirst(__('joueur', 'joueurs', count($joueursDuCamp))) ?></h2>
        <?php
        foreach(array_slice($joueursDuCamp, 0, CAMP_TOP_JOUEURS) as $rang => $ligneJoueur){
            require 'inc/joueurDuCamp.php';
        }
        ?>
    </div>
</section>
