<?php
Page::exigerJeton();
$assassin = Page::persoRecu($Joueur);
$cible = new Perso(Page::entierRecu('cible'));
$erreur = $assassin->assassiner($cible);
Page::terminerAction($erreur, Page::perso($assassin->id));
