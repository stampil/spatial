<?php
Page::exigerJeton();
$systeme = new Systeme(Page::entierRecu('systeme'));
if(Page::texteRecu('garder') !== ''){
    $systeme->renoncerAuNommage();
}
else{
    $erreur = $systeme->renommer($Joueur, Page::texteRecu('nom'));
    Tools::addMessage($erreur ?? 'Système renommé.');
}
Page::aller(Page::systeme($systeme->id));
