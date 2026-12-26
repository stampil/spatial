<?php
Page::exigerJeton();
if(!$Joueur->peutReinitialiser()){
    exit(RESET_REFUSE);
}
Tools::addMessage($Joueur->repartirSeul());
Page::aller(Page::lien(Page::ACCUEIL_JOUEUR));
