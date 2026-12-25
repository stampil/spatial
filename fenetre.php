<?php
// What stands behind an icon of the map: the window the player opens on it.
require_once 'inc/reponseJson.php';

const FENETRES = array(
    Insigne::USINES => 'fenetreUsines',
    Insigne::FLOTTES => 'fenetreFlottes',
    Insigne::DEFENSES => 'fenetreDefenses',
    Insigne::HEROS => 'fenetrePersos',
    Insigne::MISSIONS => 'fenetrePersos',
);

$Joueur->resolveEvents();
session_write_close();
$planete = new Planete((int) $_GET['planete']);
if(!$planete->systeme->estConnuDe($Joueur->id)){
    throw new UnexpectedValueException("Cette planète est inconnue.");
}
$place = $_GET['place'];
$fenetre = FENETRES[$place];
$lienDeLaPlanete = Page::planete($planete->id);
$proprietaire = $planete->gouverneur === $Joueur->id;
$analyse = $proprietaire ? null : Analyse::derniere($Joueur->id, $planete->id);
ob_start();
require 'inc/'.$fenetre.'.php';
echo json_encode(array('html' => ob_get_clean()));
