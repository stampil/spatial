<?php
Page::exigerJeton();
$perso = Page::persoRecu($Joueur);
$erreur = $perso->voler();
Page::terminerAction($erreur, Page::perso($perso->id));
