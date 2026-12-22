<?php
Page::exigerJeton();
$planete = new Planete(Page::entierRecu('planete'));
$erreur = Vaisseau::reparer($Joueur, $planete);
Page::terminerAction($erreur, Page::lien(Page::FLOTTES));
