<?php
Page::exigerJeton();
$perso = Page::agentRecu($Joueur);
$erreur = $perso->voler();
Page::terminerAction($erreur, Page::perso($perso->id));
