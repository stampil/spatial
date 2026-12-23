<?php
$revenu = $Joueur->revenuNet();
$nombrePlanetes = count(Planete::listeGouvernees($Joueur->id));
$aides = array_map('htmlspecialchars', Tuto::aidesIcones());
?>
<div class="hud" role="status" aria-label="Ressources">
    <span class="hud__element" data-tuto-aide="<?= $aides[Tuto::AIDE_CREDITS] ?>"
        data-credits="<?= $Joueur->credits ?>"
        data-reste="<?= $Joueur->credits_reste ?>"
        data-revenu="<?= $revenu ?>"
        data-dans="<?= $Joueur->secondesAvantCredits() ?>">
        <span class="hud__nom">Crédits</span>
        <span class="hud__valeur"><?= Vue::nombre($Joueur->credits) ?></span>
    </span>
    <span class="hud__element" data-tuto-aide="<?= $aides[Tuto::AIDE_REVENU] ?>">
        <span class="hud__nom">Par heure</span>
        <span class="hud__valeur"><?= Vue::signe($revenu) ?></span>
    </span>
    <span class="hud__element">
        <span class="hud__nom">Places</span>
        <span class="hud__valeur"><?= Vue::fraction(Effectif::occupe($Joueur), Effectif::maximum($Joueur)) ?></span>
    </span>
</div>
<div class="compteurs">
    <span class="compteurs__element" data-tuto-aide="<?= $aides[Tuto::AIDE_PLANETES] ?>">
        <?= Icone::html(Icone::PLANETES) ?>
        <span class="hud__valeur"><?= $nombrePlanetes ?></span>
        <span class="compteurs__nom"><?= __('planete', 'planetes', $nombrePlanetes) ?></span>
    </span>
    <span class="compteurs__element"<?= Tuto::cible(Tuto::CLE_EN_ROUTE) ?> data-tuto-aide="<?= $aides[Tuto::AIDE_EN_ROUTE] ?>">
        <?= Icone::html(Icone::FUSEE) ?>
        <span class="hud__valeur"><?= Vaisseau::nombreDeplacements($Joueur->id) ?></span>
        <span class="compteurs__nom">en route</span>
    </span>
</div>
