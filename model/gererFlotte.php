<?php
Page::exigerJeton();
$flotte = new Flotte(Page::entierRecu('flotte'));
$action = Page::texteRecu('action');

if($flotte->id_joueur !== $Joueur->id){
    Tools::addMessage('Cette flotte ne vous appartient pas.');
}
elseif($action === Flotte::ACTION_DISSOUDRE){
    $flotte->dissoudre();
    Tools::addMessage($flotte->nom.' dissoute : ses vaisseaux redeviennent isolés.');
}
elseif($action === Flotte::ACTION_RENFLOUER){
    $erreur = Vaisseau::renflouer($Joueur, $flotte);
    if($erreur !== null){
        Tools::addMessage($erreur);
    }
}
elseif($action === Flotte::ACTION_TRANSFERER){
    $vaisseaux = array_values(array_unique(array_map('intval', Page::listeRecue('vaisseau'))));
    $idDestination = Page::entierRecu('destination');
    $destination = $idDestination === Flotte::NOUVELLE ? null : new Flotte($idDestination);
    $erreur = $flotte->transferer($Joueur, $vaisseaux, $destination);
    Tools::addMessage($erreur ?? 'Transfert fait : '.quantite('vaisseau', 'vaisseaux', count($vaisseaux)).'.');
}
else{
    Tools::addMessage('Action inconnue.');
}
Page::aller(Page::lien(Page::FLOTTES));
