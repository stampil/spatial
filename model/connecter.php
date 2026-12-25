<?php
$infos = Joueur::connecter(array('nom' => Page::texteRecu('nom'), 'mdp' => Page::texteRecu('mdp')));
if($infos === null){
    header('Location: index.php'.Page::lien(Page::CONNEXION).'&erreur=Identifiants non reconnus');
    exit();
}
$Joueur = new Joueur($infos->id);
$Joueur->ouvrirSession();
$jeton = $Joueur->creerJeton();
require 'inc/memoriser.php';
exit();
