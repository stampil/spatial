<?php
Page::exigerJeton();
$planete = Page::planeteRecue();
$vaisseaux = Page::listeRecue('vaisseau');

$erreur = Flotte::creer($Joueur, $planete, $vaisseaux);
Tools::addMessage($erreur ?? 'Flotte créée sur '.$planete->nomComplet().'.');
Page::aller(Page::lien(Page::FLOTTES));
