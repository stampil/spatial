<div class="rubrique" id="rubrique-defense" data-rubrique="defense">
<?php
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
if($proprietaire && !$Joueur->enTuto() && QuartierRebelle::estSur($planete)){
    require 'inc/quartierRebelle.php';
}
if(!$planete->detruite || $planete->bonus !== null || $zone !== null){
    require 'inc/planeteRecit.php';
}
?>
</div>
