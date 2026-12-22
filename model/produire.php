<?php
Page::exigerJeton();
$planete = new Planete(Page::entierRecu('planete'));
$type = Page::texteRecu('type');
$nombre = Page::entierRecu('nombre');

$erreur = Vaisseau::produire($Joueur, $planete, $type, $nombre);
Tools::addMessage($erreur ?? 'Production lancée : '.$nombre.' × '.Vaisseau::CATALOGUE[$type]['nom'].' sur '.$planete->nom.'.');
Page::aller(Page::planete($planete->id));
