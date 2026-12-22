<?php
Page::exigerJeton();
$planete = new Planete(Page::entierRecu('planete'));
$type = Page::texteRecu('type');

$erreur = Vaisseau::annulerProduction($Joueur, $planete, $type);
Tools::addMessage($erreur ?? 'Production annulée : '.Vaisseau::CATALOGUE[$type]['nom'].' sur '.$planete->nom.'.');
Page::aller(Page::planete($planete->id));
