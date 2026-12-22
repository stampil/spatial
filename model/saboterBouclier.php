<?php
Page::exigerJeton();
$perso = Page::persoRecu($Joueur);
$erreur = $perso->commencerSabotageBouclier();
Page::terminerAction($erreur, Page::perso($perso->id));
