<?php
$onglets = array('defense' => 'Défense');
if(!$Joueur->enTuto()){
    $onglets['station'] = 'Station';
}
$onglets['batiments'] = 'Bâtiments';
if($planete->nombre(Batiment::ACADEMIE) > 0){
    $onglets['academie'] = 'Académie';
}
elseif(Perso::recruteSur($planete)){
    $onglets['academie'] = 'Recrutement';
}
if($planete->nombre(Batiment::CENTRE_RECHERCHE) > 0){
    $onglets['recherche'] = 'Recherche';
}
if($planete->premiereUsine() !== null){
    $onglets['production'] = 'Production';
}
echo Vue::onglets($onglets, 'Sections de la planète');
