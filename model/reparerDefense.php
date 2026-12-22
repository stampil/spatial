<?php
Page::exigerJeton();
$planete = new Planete(Page::entierRecu('planete'));
$erreur = $planete->reparerDefense($Joueur);
Page::terminerAction($erreur, Page::planete($planete->id));
