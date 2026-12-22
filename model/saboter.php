<?php
Page::exigerJeton();
$perso = new Perso(Page::entierRecu('perso'));
if($Joueur->id !== $perso->joueur->id){
    exit("Ce perso ne vous appartient pas");
}
$erreur = $perso->saboter(Page::texteRecu('batiment'));
Page::terminerAction($erreur, Page::perso($perso->id));
