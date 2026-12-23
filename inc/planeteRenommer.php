<?php
$raisonRenommage = $planete->raisonNonRenommable($Joueur);
if($raisonRenommage !== null){
?>
<span class="infobulle-porteur" data-infobulle="<?= htmlspecialchars($raisonRenommage) ?>"><?= Vue::commandeIcone(Icone::RENOMMER, 'Renommer la planète', Vue::BOUTON_TONAL, ' disabled') ?></span>
<?php } else { ?>
<?= Vue::basculeIcone(Vue::PANNEAU_RENOMMER, Icone::RENOMMER, 'Renommer la planète', false, Vue::BOUTON_TONAL, Tuto::cible(Tuto::CLE_RENOMMER)) ?>
<?php } ?>
