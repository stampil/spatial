<?php
Page::exigerJeton();
$vaisseauId = Page::entierRecu('vaisseau');
if($vaisseauId > 0){
    $erreur = Demontage::demonterNomme($Joueur, $vaisseauId);
}
else{
    $erreur = Demontage::demonterPile($Joueur, Page::planeteRecue(), Page::texteRecu('type'), Page::entierRecu('nombre'));
}
Page::terminerAction($erreur, Page::lien(Page::FLOTTES));
