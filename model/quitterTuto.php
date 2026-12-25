<?php
Page::exigerJeton();
Tuto::quitter($Joueur);
Page::aller(Page::lien(Page::ACCUEIL_JOUEUR));
