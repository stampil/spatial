<?php
Page::exigerJeton();
$nombres = Page::listeRecue('nombre');

if(isset($_POST['ordre'])){
    $envoi = Depart::lire($Joueur, $_POST);
    $message = $envoi === null ? Depart::DEJA_PARTI : $envoi->lancer(new Planete(Page::entierRecu('destination')));
}
elseif(Page::texteRecu('destination') === Vaisseau::DESTINATION_EXPLORATION){
    $nombre = (int) giveInputString($nombres, Vaisseau::RECONNAISSANCE);
    $retour = Tools::chrono(Vaisseau::dureeExpedition());
    $risque = Vaisseau::EXPLORATION_PERTE_POURCENT.ESPACE_INSECABLE.'%';
    $annonce = $nombre.' × '.Vaisseau::CATALOGUE[Vaisseau::RECONNAISSANCE]['nom'].' : départ vers l\'inconnu';
    $message = Vaisseau::explorer($Joueur, new Planete(Page::entierRecu('depart')), $nombre)
        ?? $annonce.', retour dans '.$retour.' (risque de ne pas revenir : '.$risque.').';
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
    $vaisseaux = array_map(intval(...), Page::listeRecue('vaisseau'));
    $depart = new Planete(Page::entierRecu('depart'));
    $message = Vaisseau::ordonner($Joueur, $depart, new Planete(Page::entierRecu('destination')), $choix, $flottes, $vaisseaux);
}
Page::terminerAction($message, Page::lien(Page::FLOTTES));
