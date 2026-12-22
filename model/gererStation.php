<?php
Page::exigerJeton();
$planete = Page::planeteRecue();
$action = Page::texteRecu('action');
$cible = Page::texteRecu('cible');

if($action === 'ameliorer'){
    $erreur = Station::ameliorer($Joueur, $planete);
    if($erreur === null){
        Tools::addMessage('Construction lancée : '.Vaisseau::CATALOGUE[Vaisseau::STATION]['nom'].' sur '.$planete->nom.'.');
    }
}
elseif($action === 'module'){
    $erreur = Station::monterModule($Joueur, $planete, $cible);
}
elseif($action === 'reparer'){
    $erreur = Station::reparer($Joueur, $planete, $cible);
}
else{
    $erreur = 'Action inconnue.';
}
Page::terminerAction($erreur, Page::planete($planete->id));
