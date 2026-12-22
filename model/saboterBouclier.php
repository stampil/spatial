<?php
Page::exigerJeton();
$perso = new Perso(Page::entierRecu('perso'));
if($Joueur->id !== $perso->joueur->id){
    exit("Ce perso ne vous appartient pas");
}
$erreur = $perso->commencerSabotageBouclier();
Page::terminerAction($erreur, Page::perso($perso->id));
