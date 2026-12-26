<?php
// The window of a planet on the map: the same parts as its page, with their orders.
require_once 'inc/reponseJson.php';

$Joueur->resolveEvents();
session_write_close();
$planete = new Planete((int) $_GET['planete']);
if(!$planete->systeme->estConnuDe($Joueur->id)){
    throw new UnexpectedValueException("Cette planète est inconnue.");
}
ob_start();
require 'inc/fenetre.php';
echo json_encode(array('titre' => $planete->nomComplet(), 'html' => ob_get_clean()));
