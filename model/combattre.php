<?php
Page::exigerJeton();
$planete = Page::planeteRecue();
$action = Page::texteRecu('action');

if($action === Combat::ACTION_DEBARQUER){
    $erreur = Combat::debarquer($Joueur, $planete);
}
elseif($action === Combat::ACTION_RAID){
    $erreur = Combat::mener($Joueur, $planete);
}
elseif($action === Combat::ACTION_BOMBARDER){
    $erreur = Combat::bombarder($Joueur, $planete);
}
elseif(isset(Frappe::LIBELLES[$action])){
    $erreur = Frappe::lancer($Joueur, $planete, $action);
}
elseif($action === Combat::ACTION_ENGAGER){
    $erreur = Combat::engager($Joueur, $planete);
}
elseif($action === ArmeUltime::ACTION_TIRER){
    $erreur = ArmeUltime::tirer($Joueur, $planete);
}
elseif($action === ArmeUltime::ACTION_ATTAQUER){
    $erreur = ArmeUltime::attaquer($Joueur, $planete);
}
else{
    $erreur = 'Action inconnue.';
}
Page::terminerAction($erreur, Page::planete($planete->id));
