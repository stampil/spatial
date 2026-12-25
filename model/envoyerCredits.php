<?php
Page::exigerJeton();
$receveur = new Joueur(Page::entierRecu('receveur'));
$erreur = Don::envoyer($Joueur, $receveur, Page::entierRecu('montant'));
Page::terminerAction($erreur, Page::joueur($receveur->id));
