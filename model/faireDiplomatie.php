<?php
Page::exigerJeton();
$perso = Page::persoRecu($Joueur);
$erreur = $perso->startDiplomatie(Page::entierRecu('action'));
Page::terminerAction($erreur, Page::perso($perso->id));
