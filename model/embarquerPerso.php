<?php
Page::exigerJeton();
$perso = Page::persoRecu($Joueur);
$action = Page::texteRecu('action');
if($action === Perso::ACTION_EMBARQUER){
    $erreur = $perso->embarquer();
}
elseif($action === Perso::ACTION_MONTER_A_BORD){
    $erreur = $perso->monterABord(Page::entierRecu('vaisseau'));
}
elseif($action === Perso::ACTION_DESCENDRE){
    $erreur = $perso->descendre();
}
else{
    $erreur = 'Action inconnue.';
}
Page::terminerAction($erreur, Page::perso($perso->id));
