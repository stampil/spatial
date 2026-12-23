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
$herosSurPlanete = Perso::herosParPlanete($Joueur);
if($proprietaire){
?>
<div class="colonies">
<?php require 'inc/mesColonies.php'; ?>
<div class="colonies__detail">
<?php
}
echo Vue::filAriane(array(
    array(Page::TITRES[Page::CARTE], Page::systemeSurLaCarte($planete->id_systeme)),
    array($planete->systeme->nom, Page::systeme($planete->id_systeme)),
    array($planete->nom, null),
));
require 'inc/planeteEntete.php';
if($proprietaire){
    require 'inc/planeteOnglets.php';
}
if(!$planete->detruite){
    require 'inc/planeteDefense.php';
}
require 'inc/armeUltime.php';
if(count(Operation::possibles($Joueur, $planete)) > 0 || Combat::obstacleAuDebarquement($Joueur, $planete) !== null){
?>
<section class="panneau">
    <h2 class="panneau__titre"><?= Icone::html(Icone::CANON) ?>Opérations</h2>
    <div class="md3-actions">
        <?php require 'inc/operations.php'; ?>
    </div>
</section>
<?php
}
if($planete->corruption !== null && ($proprietaire || $planete->corrupteur === $Joueur->id)){
    require 'inc/corruption.php';
}
if($proprietaire){
    if(!$Joueur->enTuto() && QuartierRebelle::estSur($planete)){
        require 'inc/quartierRebelle.php';
    }
    if(!$Joueur->enTuto()){
        require 'inc/station.php';
    }
    require 'inc/planeteGestion.php';
?>
</div>
</div>
<?php } ?>
