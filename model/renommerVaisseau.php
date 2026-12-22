<?php
Page::exigerJeton();
$erreur = Vaisseau::renommer($Joueur, Page::entierRecu('vaisseau'), Page::texteRecu('nom'));
Tools::addMessage($erreur ?? 'Vaisseau renommé.');
Page::aller(Page::lien(Page::FLOTTES));
