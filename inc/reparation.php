<?php
$reparables = Vaisseau::reparables($Joueur, $planete);
if(count($reparables) > 0){
    $coutReparation = 0;
    foreach($reparables as $reparable){
        $coutReparation += Vaisseau::coutReparation($Joueur, $planete, $reparable);
    }
    $libelleReparation = 'Réparer '.quantite('vaisseau', 'vaisseaux', count($reparables)).' ('.$coutReparation.ESPACE_INSECABLE.'cr)';
    if($reparationEnMenu){
        $bouton = Vue::entreeMenu('submit', Icone::REPARER, $libelleReparation, Tuto::cible(Tuto::CLE_REPARER));
    }
    else{
        $bouton = Vue::boutonIcone(Icone::REPARER, $libelleReparation, true, Vue::BOUTON_TONAL, Tuto::cible(Tuto::CLE_REPARER));
    }
    echo Vue::formulaire(Page::REPARER, array('planete' => $planete->id), '').$bouton.'</form>';
}
