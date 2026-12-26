<?php
$infos = Batiment::CATALOGUE[$batiment];
$palierBatiment = Batiment::palierRequis($batiment);
$mention = Vue::prix($planete->prixLocal($Joueur, $infos['prix']));
if($palierBatiment > $Joueur->palier){
    $mention = 'Palier '.$palierBatiment;
}
if(in_array($batiment, $enChantier, true)){
    $mention = 'Chantier';
}
$visuel = Vue::visuel('batiment', $infos['icone'], $infos['icone']);
$verrouille = $planete->obstacleALaConstruction($Joueur, $batiment) !== null;
echo Vue::caseDeCatalogue(Batiment::ANCRE.$batiment, $visuel, $infos['court'], $mention, $planete->nombre($batiment), $verrouille);
