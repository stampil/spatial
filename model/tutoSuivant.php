<?php
Page::exigerJeton();
Tuto::valider($Joueur);
Page::aller(Page::lien(Page::ACCUEIL_JOUEUR));
