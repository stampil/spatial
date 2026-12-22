<?php
Page::exigerJeton();
$planete = Page::planeteRecue();

$role = Page::texteRecu('role');

$heros = Page::texteRecu('heros');

$erreur = $planete->recruter($Joueur, $role, $heros);
Page::terminerAction($erreur, Page::planete($planete->id));
