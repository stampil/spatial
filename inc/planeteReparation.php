<?php
$pointsManquants = $planete->pointsDefenseManquants();
if($planete->reparation_defense_fin !== null){
?>
<p class="md3-secondary">Réparation de la défense : <?= Vue::decompte($planete->reparation_defense_fin) ?></p>
<?php
}
elseif($pointsManquants > 0){
    $bouton = Vue::boutonIcone(Icone::REPARER, 'Réparer la défense', false, Vue::BOUTON_TONAL, Tuto::cible(Tuto::CLE_REPARER_DEFENSE));
    $detail = $pointsManquants.' points · '.Vue::prix($planete->prixReparationDefense()).' · '.Tools::chronoAvecHeures($planete->dureeReparationDefense());
    echo Vue::action(Page::REPARER_DEFENSE, array('planete' => $planete->id), $bouton, $detail);
}
?>
