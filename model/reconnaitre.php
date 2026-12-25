<?php
Page::exigerJeton();
$perso = Page::agentRecu($Joueur);
$erreur = $perso->reconnaitre();
Page::terminerAction($erreur, Page::perso($perso->id));
