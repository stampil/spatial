<?php
Page::exigerJeton();
$planete = Page::planeteRecue();
$erreur = Technologie::acheter($Joueur, $planete);
Page::terminerAction($erreur, Page::planete($planete->id));
