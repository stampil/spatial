<?php
Page::exigerJeton();
$perso = Page::agentRecu($Joueur);
$erreur = $perso->soulever();
Page::terminerAction($erreur, Page::perso($perso->id));
