<?php
Page::exigerJeton();
$planete = Page::planeteRecue();
$erreur = QuartierRebelle::deplacer($Joueur, $planete, Page::entierRecu('destination'));
Page::terminerAction($erreur, Page::planete($planete->id));
