<?php
Page::exigerJeton();
$perso = Page::agentRecu($Joueur);
$erreur = $perso->sauver(new Perso(Page::entierRecu('cible')));
Page::terminerAction($erreur, Page::perso($perso->id));
