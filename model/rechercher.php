<?php
Page::exigerJeton();
$planete = Page::planeteRecue();
$erreur = Amelioration::acheter($Joueur, $planete, Page::texteRecu('amelioration'));
Page::terminerAction($erreur, Page::planete($planete->id));
