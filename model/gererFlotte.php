<?php
Page::exigerJeton();
$flotte = new Flotte(Page::entierRecu('flotte'));
$action = Page::texteRecu('action');

if($flotte->id_joueur !== $Joueur->id){
    Tools::addMessage('Cette flotte ne vous appartient pas.');
}
elseif($action === Flotte::ACTION_DISSOUDRE){
    $flotte->dissoudre();
    Tools::addMessage($flotte->nom.' dissoute : ses vaisseaux redeviennent isolés.');
}
elseif($action === Flotte::ACTION_RENFLOUER){
    $erreur = Vaisseau::renflouer($Joueur, $flotte);
    if($erreur !== null){
        Tools::addMessage($erreur);
    }
}
else{
    Tools::addMessage('Action inconnue.');
}
Page::aller(Page::lien(Page::FLOTTES));
