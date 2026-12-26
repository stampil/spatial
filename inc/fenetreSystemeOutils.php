<?php $renommable = $systeme->peutEtreRenommePar($Joueur); ?>
<div class="actions-icones">
    <?php if($renommable){ ?>
    <?= Vue::basculeIcone(Vue::PANNEAU_RENOMMER, Icone::RENOMMER, 'Renommer le système', false, Vue::BOUTON_TONAL) ?>
    <?php } ?>
    <?= Vue::lienVersLaCarte($systeme->id) ?>
</div>
<?php if($renommable){ ?>
<?= Vue::panneauRenommer(Page::NOMMER_SYSTEME, array('systeme' => $systeme->id), $systeme->nom, Planete::NOM_LONGUEUR_MAX, 'Nom du système', 'Renommer le système') ?>
<?php } ?>
