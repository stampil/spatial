<?php if($proprietaire && $raisonRenommage === null){ ?>
<?= Vue::panneauRenommer(
    Page::RENOMMER_PLANETE,
    array('planete' => $planete->id),
    $planete->nom,
    Planete::NOM_LONGUEUR_MAX,
    'Nom de la planète',
    'Renommer la planète'
) ?>
<?php } ?>
