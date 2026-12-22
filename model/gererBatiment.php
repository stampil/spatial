<?php
Page::exigerJeton();
$planete = new Planete(Page::entierRecu('planete'));
$batiment = Page::texteRecu('batiment');
$operation = Page::texteRecu('operation');
$succes = '';

if($operation === Planete::OPERATION_CONSTRUIRE){
    $nombre = Page::entierRecu('nombre');
    $erreur = $planete->construire($Joueur, $batiment, $nombre);
    if($erreur === null){
        $succes = 'Construction lancée : '.$nombre.' × '.Batiment::CATALOGUE[$batiment]['nom'].' sur '.$planete->nom.'.';
    }
}
elseif($operation === Planete::OPERATION_DEMOLIR){
    $erreur = $planete->demolir($Joueur, $batiment);
    if($erreur === null){
        $succes = Batiment::CATALOGUE[$batiment]['nom'].' démolie sur '.$planete->nom.'.';
    }
}
else{
    $erreur = 'Opération inconnue.';
}
Tools::addMessage($erreur ?? $succes);
Page::aller(Page::planete($planete->id));
