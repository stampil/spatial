<?php
$victoires = Victoire::nombre($camp->id);
$objectifs = array_column(Victoire::objectifsDe($camp->id), 'nom');
$adversaires = array_column($camp->adversaires(), 'nom');
?>
<section class="panneau" style="--accent:<?= htmlspecialchars($camp->couleur) ?>">
    <?= Vue::banniereCamp($camp->id) ?>
    <div class="fiche__tete">
        <?= Vue::emblemeCamp($camp->id, Vue::EMBLEME_GRAND) ?>
        <div>
            <h2 class="fiche__nom"><?= htmlspecialchars($camp->nom) ?></h2>
            <?php
            echo $camp->jouable ? Vue::pastille('Jouable', Vue::PASTILLE_OK) : Vue::pastille('Piloté par l\'IA');
            if($victoires > 0){
                echo Vue::pastille(quantite('victoire', 'victoires', $victoires), Vue::PASTILLE_OK);
            }
            ?>
        </div>
        <?= Vue::boutonRepli('camp-'.$camp->id) ?>
    </div>
    <p class="md3-secondary"><?= htmlspecialchars($camp->histoire) ?></p>
    <p><strong>Avantage :</strong> <?= htmlspecialchars($camp->avantage()) ?></p>
    <p><strong>Objectifs :</strong> <?= htmlspecialchars(implode(' · ', $objectifs)) ?></p>
    <?php
    echo Vue::jauge('Planètes', $planetesParCamp[$camp->id], $planetesDesCamps, Icone::PLANETES);
    if($camp->jouable){
        $joueursDuCamp = $joueursParCamp[$camp->id] ?? array();
    ?>
    <p><strong><?= quantite('joueur', 'joueurs', count($joueursDuCamp)) ?></strong></p>
    <div class="joueurs-camp">
        <?php
        foreach(array_slice($joueursDuCamp, 0, CAMP_TOP_JOUEURS) as $rang => $ligneJoueur){
            require 'inc/joueurDuCamp.php';
        }
        ?>
    </div>
    <?php } ?>
    <p class="md3-secondary">Adversaires : <?= htmlspecialchars(implode(', ', $adversaires)) ?></p>
</section>
