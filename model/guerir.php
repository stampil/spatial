<?php
Page::exigerJeton();
$perso = Page::persoRecu($Joueur);
$erreur = $perso->guerir();
Page::terminerAction($erreur, Page::perso($perso->id));
