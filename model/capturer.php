<?php
Page::exigerJeton();
$perso = Page::persoRecu($Joueur);
if(Page::texteRecu('cible') === Perso::CIBLE_AGENT){
    $erreur = $perso->capturerAgent();
}
else{
    $erreur = $perso->capturer(new Perso(Page::entierRecu('cible')));
}
Page::terminerAction($erreur, Page::perso($perso->id));
