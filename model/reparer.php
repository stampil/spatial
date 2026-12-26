<?php
Page::exigerJeton();
$planete = Page::planeteRecue();
$erreur = Vaisseau::reparer($Joueur, $planete);
Page::terminerAction($erreur, Page::lien(Page::FLOTTES));
