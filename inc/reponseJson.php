<?php
// What the scripts of a page ask the server: an answer in JSON, for a signed-in player only.
require_once 'inc/header.php';

const HTTP_NON_CONNECTE = 403;

header('Content-Type: application/json');
header('Cache-Control: no-store');
if(empty($_SESSION[SESSION_JOUEUR])){
    http_response_code(HTTP_NON_CONNECTE);
    exit();
}
$Joueur = new Joueur($_SESSION[SESSION_JOUEUR]);
Joueur::observer($Joueur);
