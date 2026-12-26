<?php
Page::exigerJeton();
$planete = Page::planeteRecue();
$action = Page::texteRecu('action');
$cible = Page::texteRecu('cible');

if($action === Station::ACTION_AMELIORER){
    $erreur = Station::ameliorer($Joueur, $planete);
    if($erreur === null){
        Tools::addMessage('Construction lancée : '.Vaisseau::CATALOGUE[Vaisseau::STATION]['nom'].' sur '.$planete->nomComplet().'.');
    }
}
elseif($action === Station::ACTION_MODULE){
    $erreur = Station::monterModule($Joueur, $planete, $cible);
}
elseif($action === Station::ACTION_REPARER){
    $erreur = Station::reparer($Joueur, $planete, $cible);
}
else{
    $erreur = 'Action inconnue.';
}
Page::terminerAction($erreur, Page::planete($planete->id));
