<?php $palierSuivant = $Joueur->palier + 1; ?>
<div class="ligne-jeu">
    <span class="ligne-jeu__info"><?= Icone::html('technologie') ?>Palier <?= $Joueur->palier ?></span>
    <?php if(Technologie::achete($Joueur) && $Joueur->palier < Technologie::PALIER_MAX && Technologie::seRechercheSur($planete, $palierSuivant)){ ?>
    <form class="action" method="POST" action="?p=acheterPalier">
        <input type="hidden" name="planete" value="<?= $planete->id ?>" />
        <?= csrfField() ?>
        <?= Vue::boutonIcone('technologie', 'Acheter le palier '.$palierSuivant, false, 'md3-button--tonal', ' data-tuto="'.Tuto::CLE_ACHETER_PALIER.'"') ?>
        <span class="md3-secondary"><?= Technologie::prixDuSuivant($Joueur) ?>&nbsp;cr · <?= Technologie::debloques($Joueur, $palierSuivant) ?></span>
    </form>
    <?php } ?>
</div>
