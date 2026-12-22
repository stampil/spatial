<?php
Page::exigerJeton();
$perso = new Perso(Page::entierRecu('perso'));
$action = Page::texteRecu('action');

if($Joueur->id !== $perso->joueur->id){
    exit("Ce perso ne vous appartient pas");
}
if($action === 'embarquer'){
    $erreur = $perso->embarquer();
    Tools::addMessage($erreur ?? $perso->nom.' est monté dans un transport : il partira avec lui.');
}
elseif($action === Perso::ACTION_MONTER_A_BORD){
    $vaisseauId = Page::entierRecu('vaisseau');
    $erreur = $perso->monterABord($vaisseauId);
    Tools::addMessage($erreur ?? $perso->nom.' est à bord de '.Vaisseau::ligne($vaisseauId)->nom.'.');
}
elseif($action === 'descendre'){
    $erreur = $perso->descendre();
    Tools::addMessage($erreur ?? $perso->nom.' est descendu.');
}
else{
    Tools::addMessage('Action inconnue.');
}
Page::aller(Page::perso($perso->id));
