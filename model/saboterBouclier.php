<?php
Page::exigerJeton();
$perso = Page::agentRecu($Joueur);
$erreur = $perso->commencerSabotageBouclier();
Page::terminerAction($erreur, Page::perso($perso->id));
