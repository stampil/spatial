<?php
Page::exigerJeton();
$planete = Page::planeteRecue();
$type = Page::texteRecu('type');

$erreur = Vaisseau::annulerProduction($Joueur, $planete, $type);
Tools::addMessage($erreur ?? 'Production annulée : '.Vaisseau::CATALOGUE[$type]['nom'].' sur '.$planete->nomComplet().'.');
Page::aller(Page::planete($planete->id));
