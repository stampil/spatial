<?php
Page::exigerJeton();
$planete = new Planete(Page::entierRecu('planete'));
$vaisseaux = is_array($_POST['vaisseau'] ?? null) ? $_POST['vaisseau'] : array();

$erreur = Flotte::creer($Joueur, $planete, $vaisseaux);
Tools::addMessage($erreur ?? 'Flotte créée sur '.$planete->nom.'.');
Page::aller(Page::lien(Page::FLOTTES));
