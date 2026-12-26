<?php
Page::exigerJeton();
$planete = Page::planeteRecue();
$type = Page::texteRecu('type');
$nombre = Page::entierRecu('nombre');

$erreur = Vaisseau::produire($Joueur, $planete, $type, $nombre);
Tools::addMessage($erreur ?? 'Production lancée : '.$nombre.' × '.Vaisseau::CATALOGUE[$type]['nom'].' sur '.$planete->nomComplet().'.');
Page::aller(Page::planete($planete->id));
