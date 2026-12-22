<?php
Page::exigerJeton();
$planete = new Planete(Page::entierRecu('planete'));
$erreur = MarcheNoir::acheter($Joueur, $planete, Page::texteRecu('equipement'));
Page::terminerAction($erreur, Page::planete($planete->id));
