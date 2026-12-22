<?php
Page::exigerJeton();
$planete = new Planete(Page::entierRecu('planete'));
$erreur = Technologie::acheter($Joueur, $planete);
Page::terminerAction($erreur, Page::planete($planete->id));
