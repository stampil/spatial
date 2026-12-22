<?php
Page::exigerJeton();
$planete = Page::planeteRecue();
$erreur = $planete->reparerDefense($Joueur);
Page::terminerAction($erreur, Page::planete($planete->id));
