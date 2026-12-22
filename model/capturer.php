<?php
Page::exigerJeton();
$perso = new Perso(Page::entierRecu('perso'));
if($Joueur->id !== $perso->joueur->id){
    exit("Ce perso ne vous appartient pas");
}
if(Page::texteRecu('cible') === Perso::CIBLE_AGENT){
    $erreur = $perso->capturerAgent();
}
else{
    $erreur = $perso->capturer(new Perso(Page::entierRecu('cible')));
}
Page::terminerAction($erreur, Page::perso($perso->id));
