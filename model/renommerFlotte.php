<?php
Page::exigerJeton();
$erreur = Flotte::renommer($Joueur, Page::entierRecu('flotte'), Page::texteRecu('nom'));
Tools::addMessage($erreur ?? 'Flotte renommée.');
Page::aller(Page::lien(Page::FLOTTES));
