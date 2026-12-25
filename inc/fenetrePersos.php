<?php
if($place === Insigne::HEROS){
    $presents = Perso::presents($Joueur, $planete, Perso::ROLE_HEROS);
    $persos = array_map(fn(object $ligne): Perso => new Perso((int) $ligne->id), $presents);
}
else{
    $persos = array_filter(Perso::aTerreSur($Joueur, $planete), fn(Perso $perso): bool => $perso->etat() === Perso::ETAT_MISSION);
}
require 'inc/lignesDePersos.php';
