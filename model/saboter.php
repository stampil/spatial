<?php
Page::exigerJeton();
$perso = Page::agentRecu($Joueur);
$erreur = $perso->saboter(Page::texteRecu('batiment'));
Page::terminerAction($erreur, Page::perso($perso->id));
