<?php
$raisonRenommage = $planete->raisonNonRenommable($Joueur);
if($raisonRenommage !== null){
?>
<div class="actions-icones">
    <span class="infobulle-porteur" data-infobulle="<?= htmlspecialchars($raisonRenommage) ?>"><?= Vue::commandeIcone(Icone::RENOMMER, 'Renommer la planète', Vue::BOUTON_TONAL, ' disabled') ?></span>
</div>
<?php } else { ?>
<div data-bloc>
    <div class="actions-icones">
        <?= Vue::basculeIcone(Vue::PANNEAU_RENOMMER, Icone::RENOMMER, 'Renommer la planète', false, Vue::BOUTON_TONAL, Tuto::cible(Tuto::CLE_RENOMMER)) ?>
    </div>
    <?= Vue::panneauRenommer(
        Page::RENOMMER_PLANETE,
        array('planete' => $planete->id),
        $planete->nom,
        Planete::NOM_LONGUEUR_MAX,
        'Nom de la planète',
        'Renommer la planète',
        Tuto::cible(Tuto::CLE_RENOMMER_VALIDER)
    ) ?>
</div>
<?php } ?>
