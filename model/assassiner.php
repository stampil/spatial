<?php
Page::exigerJeton();
$assassin = new Perso(Page::entierRecu('perso'));
$cible = new Perso(Page::entierRecu('cible'));

if($Joueur->id !== $assassin->joueur->id){
    exit("Ce perso ne vous appartient pas");
}
$erreur = $assassin->assassiner($cible);
Page::terminerAction($erreur, Page::perso($assassin->id));
