<?php
Page::exigerJeton();
$erreur = Escarmouche::livrer($Joueur, Page::texteRecu('armee'), Page::texteRecu('adversaire'));
Page::terminerAction($erreur, Page::lien(Page::FLOTTES));
