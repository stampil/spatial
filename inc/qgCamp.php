<?php $camp = $Joueur->getCamp(); ?>
<section class="panneau qg__camp" style="--accent:<?= htmlspecialchars($camp->couleur) ?>">
    <div class="fiche__tete">
        <?= Vue::emblemeCamp($camp->id) ?>
        <h2 class="fiche__nom" style="--accent:<?= htmlspecialchars($camp->couleur) ?>"><?= htmlspecialchars($camp->nom) ?></h2>
        <a class="panneau__lien" href="<?= Page::lien(Page::CAMPS) ?>">Voir les camps</a>
    </div>
    <p><strong>Avantage :</strong> <?= htmlspecialchars($camp->avantage()) ?></p>
    <?php
    $quartier = QuartierRebelle::connuDe($Joueur) ? QuartierRebelle::planete() : null;
    if($quartier !== null){
        $arriveeDuQuartier = QuartierRebelle::arrivee();
    ?>
    <p><strong><?= QuartierRebelle::NOM ?> :</strong> <?= $quartier->getNom() ?><?= $arriveeDuQuartier === null ? '' : ', arrivée dans '.Vue::decompte($arriveeDuQuartier) ?></p>
    <?php } ?>
</section>
