<?php
Page::exigerJeton();
$perso = Page::persoRecu($Joueur);
$action = Page::texteRecu('action');
if($action === Perso::ACTION_EMBARQUER){
    $erreur = $perso->embarquer();
    Tools::addMessage($erreur ?? $perso->nom.' est monté dans un transport : il partira avec lui.');
}
elseif($action === Perso::ACTION_MONTER_A_BORD){
    $vaisseauId = Page::entierRecu('vaisseau');
    $erreur = $perso->monterABord($vaisseauId);
    Tools::addMessage($erreur ?? $perso->nom.' est à bord de '.Vaisseau::ligne($vaisseauId)->nom.'.');
}
elseif($action === Perso::ACTION_DESCENDRE){
    $erreur = $perso->descendre();
    Tools::addMessage($erreur ?? $perso->nom.' est descendu.');
}
else{
    Tools::addMessage('Action inconnue.');
}
Page::aller(Page::perso($perso->id));
