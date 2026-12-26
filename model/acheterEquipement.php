<?php
Page::exigerJeton();
$planete = Page::planeteRecue();
$erreur = MarcheNoir::acheter($Joueur, $planete, Page::texteRecu('equipement'));
Page::terminerAction($erreur, Page::planete($planete->id));
