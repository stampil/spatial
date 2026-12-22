<?php
Page::exigerJeton();
$perso = Page::persoRecu($Joueur);
$erreur = $perso->corrompre(Page::texteRecu('genre'));
Page::terminerAction($erreur, Page::perso($perso->id));
