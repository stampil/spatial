<?php
Page::exigerJeton();
$planete = new Planete(Page::entierRecu('planete'));
$erreur = Amelioration::acheter($Joueur, $planete, Page::texteRecu('amelioration'));
Page::terminerAction($erreur, Page::planete($planete->id));
