<?php
Page::exigerJeton();
$perso = Page::persoRecu($Joueur);
$erreur = $perso->saboter(Page::texteRecu('batiment'));
Page::terminerAction($erreur, Page::perso($perso->id));
