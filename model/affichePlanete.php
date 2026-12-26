<?php
if(empty($_GET['id_planete'])){
    exit('id_planete needed');
}
$planete = new Planete((int) $_GET['id_planete']);
if(!$planete->systeme->estConnuDe($Joueur->id)){
    throw new UnexpectedValueException("Cette planète est inconnue.");
}
$proprietaire = $planete->gouverneur === $Joueur->id;
$campApparent = $planete->campPour($Joueur);
$couleur = Camp::couleurDe($campApparent);
$zone = $planete->zone === null ? null : Bataille::ZONES[$planete->zone];
$sembleLibre = $planete->sembleLibrePour($Joueur);
$herosSurPlanete = Perso::herosParPlanete($Joueur);
?>
<h1 class="titre-vue"><span class="titre-vue__nom"><?= htmlspecialchars($planete->nom) ?></span></h1>
<div class="hublot"><?= Vue::avatarPlanete($planete, isset($herosSurPlanete[$planete->id]), Vue::AVATAR_GRAND) ?></div>
<?php
if($proprietaire){
?>
<?php require 'inc/mesColonies.php'; ?>
<div data-rubriques="planete">
<?php
}
require 'inc/planeteEntete.php';
if($proprietaire){
    require 'inc/planeteOnglets.php';
}
?>
<div class="rubrique" id="rubrique-defense" data-rubrique="defense">
    <?php
    require 'inc/planeteOperations.php';
    require 'inc/planetePanneaux.php';
    ?>
</div>
<?php
if($proprietaire){
    require 'inc/rubriqueStation.php';
    require 'inc/planeteGestion.php';
?>
</div>
<?php } ?>
