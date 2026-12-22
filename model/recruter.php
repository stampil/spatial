<?php
Page::exigerJeton();
$planete = new Planete(Page::entierRecu('planete'));

$role = Page::texteRecu('role');

$heros = Page::texteRecu('heros');

$erreur = $planete->recruter($Joueur, $role, $heros);
Page::terminerAction($erreur, Page::planete($planete->id));
