<?php
Page::exigerJeton();
$planete = new Planete(Page::entierRecu('planete'));
$erreur = $planete->renommer($Joueur, Page::texteRecu('nom'));
Tools::addMessage($erreur ?? 'Planète renommée.');
Page::aller(Page::planete($planete->id));
