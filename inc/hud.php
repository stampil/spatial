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
        data-dans="<?= $Joueur->secondesAvantCredits() ?>"
        data-un="<?= __('credit', 'credits', 1) ?>"
        data-plusieurs="<?= __('credit', 'credits', 2) ?>">
        <?= Icone::html(Icone::CREDITS) ?>
        <span class="hud__valeur"><?= Vue::nombre($Joueur->credits) ?></span>
        <span class="hud__nom"><?= __('credit', 'credits', $Joueur->credits) ?></span>
    </span>
    <span class="<?= $revenu < 0 ? 'hud__element hud__element--negatif' : 'hud__element' ?>" data-tuto-aide="<?= $aides[Tuto::AIDE_REVENU] ?>">
        <?= Icone::html(Icone::REVENU) ?>
        <span class="hud__valeur"><?= Vue::signe($revenu) ?></span>
        <span class="hud__nom">cr/h</span>
    </span>
    <span class="hud__element hud__element--bureau" data-tuto-aide="<?= $aides[Tuto::AIDE_PLANETES] ?>">
        <?= Icone::html(Icone::PLANETES) ?>
        <span class="hud__valeur"><?= $nombrePlanetes ?></span>
        <span class="hud__nom"><?= __('planete', 'planetes', $nombrePlanetes) ?></span>
    </span>
    <span class="hud__element"<?= Tuto::cible(Tuto::CLE_EN_ROUTE) ?> data-tuto-aide="<?= $aides[Tuto::AIDE_EN_ROUTE] ?>">
        <?= Icone::html(Icone::FUSEE) ?>
        <span class="hud__valeur"><?= Vaisseau::nombreDeplacements($Joueur->id) ?></span>
        <span class="hud__nom">en route</span>
    </span>
</div>
