<?php
$onglets = array('defense' => 'Planète', 'station' => 'Station', 'batiments' => 'Bâtiments');
if($planete->nombre(Batiment::ACADEMIE) > 0){
    $onglets['academie'] = 'Académie';
}
elseif(Perso::recruteSur($planete)){
    $onglets['academie'] = 'Recrutement';
}
if($planete->nombre(Batiment::CENTRE_RECHERCHE) > 0){
    $onglets['recherche'] = 'Recherche';
}
if(count($planete->ateliers($Joueur->id_camp)) > 0){
    $onglets['production'] = 'Production';
}
echo Vue::onglets($onglets, 'Sections de la planète');
