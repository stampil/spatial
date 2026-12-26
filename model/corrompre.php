<?php
Page::exigerJeton();
$perso = Page::agentRecu($Joueur);
$erreur = $perso->corrompre(Page::texteRecu('genre'));
Page::terminerAction($erreur, Page::perso($perso->id));
