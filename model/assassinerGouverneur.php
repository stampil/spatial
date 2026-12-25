<?php
Page::exigerJeton();
$perso = Page::agentRecu($Joueur);
$erreur = $perso->assassinerGouverneur();
Page::terminerAction($erreur, Page::perso($perso->id));
