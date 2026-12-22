<?php

$nom = Page::texteRecu('nom');
$mdp = Page::texteRecu('mdp');

if($nom !== '' && $mdp !== ''){
    $info = Joueur::connecter(
        array(
            'mdp' =>$mdp,
            'nom' =>$nom,
        )        
    );  
    
    if($info){
        $Joueur = new Joueur($info->id);
        $Joueur->ouvrirSession();
        $jeton = $Joueur->creerJeton();
        require 'inc/memoriser.php';
        exit();
    }
    else{
        header('Location: index.php?p=connection&erreur=Identifiants non reconnus');
        exit();
    }
}

?>