<?php
Page::exigerJeton();
$perso = Page::persoRecu($Joueur);
Page::terminerAction($perso->capturer(new Perso(Page::entierRecu('cible'))), Page::perso($perso->id));
