<?php
// The open system of the map: every planet with what the player knows of it.
require_once 'inc/reponseJson.php';

$Joueur->resolveEvents();
session_write_close();
$systeme = new Systeme((int) $_GET['systeme']);
if(!$systeme->estConnuDe($Joueur->id)){
    throw new UnexpectedValueException("Ce système est inconnu.");
}
$planetes = Carte::planetesDe($Joueur, array($systeme))[$systeme->id];
ob_start();
require 'inc/secteur.php';
echo json_encode(array('html' => ob_get_clean()));
