<?php
Page::exigerJeton();
$perso = Page::persoRecu($Joueur);
$erreur = $perso->affecter();
Page::terminerAction($erreur, Page::perso($perso->id));
