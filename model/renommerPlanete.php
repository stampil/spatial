<?php
Page::exigerJeton();
$planete = Page::planeteRecue();
$erreur = $planete->renommer($Joueur, Page::texteRecu('nom'));
Tools::addMessage($erreur ?? 'Planète renommée.');
Page::aller(Page::planete($planete->id));
