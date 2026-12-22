<?php
Page::exigerJeton();
$perso = Page::persoRecu($Joueur);
$erreur = $perso->assassinerGouverneur();
Page::terminerAction($erreur, Page::perso($perso->id));
