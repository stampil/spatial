<?php
Page::exigerJeton();
$depart = new Planete(Page::entierRecu('depart'));
$nombres = Page::listeRecue('nombre');

if(Page::texteRecu('destination') === Vaisseau::DESTINATION_EXPLORATION){
    $nombre = (int) giveInputString($nombres, Vaisseau::RECONNAISSANCE);
    $demo = Tuto::expeditionDeDemo($Joueur);
    $retour = Tools::chrono(Vaisseau::dureeExpedition($demo));
    if($demo && $nombre > 1){
        $retour .= ' pour le premier, '.Tools::chrono(Vaisseau::dureeExpedition(false)).' pour les autres';
    }
    $risque = Vaisseau::EXPLORATION_PERTE_POURCENT.ESPACE_INSECABLE.'%';
    $annonce = $nombre.' × '.Vaisseau::CATALOGUE[Vaisseau::RECONNAISSANCE]['nom'].' : départ vers l\'inconnu';
    $erreur = Vaisseau::explorer($Joueur, $depart, $nombre);
    Tools::addMessage($erreur ?? $annonce.', retour dans '.$retour.' (risque de ne pas revenir : '.$risque.').');
}
else{
    $choix = array();
    foreach(array_keys(Vaisseau::CATALOGUE) as $type){
        $choix[$type] = (int) giveInputString($nombres, $type);
    }
    $flottes = array();
    foreach(Page::listeRecue('flotte') as $flotteId){
        array_push($flottes, new Flotte((int) $flotteId));
    }
    $vaisseaux = array();
    if(!empty($_POST['vaisseau'])){
        array_push($vaisseaux, (int) $_POST['vaisseau']);
    }
    $erreur = Vaisseau::ordonner($Joueur, $depart, new Planete(Page::entierRecu('destination')), $choix, $flottes, $vaisseaux);
    if($erreur !== null){
        Tools::addMessage($erreur);
    }
}
Page::aller(Page::lien(Page::FLOTTES));
