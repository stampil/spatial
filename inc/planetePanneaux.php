<?php
if(!$planete->detruite){
    require 'inc/planeteDefense.php';
}
require 'inc/armeUltime.php';
if($planete->corruption !== null && ($proprietaire || $planete->corrupteur === $Joueur->id)){
    require 'inc/corruption.php';
}
if($proprietaire && !$Joueur->enTuto() && QuartierRebelle::estSur($planete)){
    require 'inc/quartierRebelle.php';
}
if(!$planete->detruite || $planete->bonus !== null || $zone !== null){
    require 'inc/planeteRecit.php';
}
