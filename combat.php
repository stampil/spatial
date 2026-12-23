<?php
// What the battle screen and the call to battle ask the server between two pages of the game.
require_once 'inc/header.php';

const HTTP_NON_CONNECTE = 403;
const ACTION_COMMANDES = 'commandes';
const ACTION_AUTO = 'auto';
const ACTION_ORDRE = 'ordre';

header('Content-Type: application/json');
header('Cache-Control: no-store');
if(empty($_SESSION[SESSION_JOUEUR])){
    http_response_code(HTTP_NON_CONNECTE);
    exit();
}
$Joueur = new Joueur($_SESSION[SESSION_JOUEUR]);
Joueur::observer($Joueur);
// The battles of the tutorial are settled at once: nobody is called to them.
if(!$Joueur->enTuto()){
    Presence::signaler($Joueur);
}
Affrontement::avancerTout();

$id = (int) ($_GET['id'] ?? 0);
if($id === 0){
    echo json_encode(array('appel' => Affrontement::appel($Joueur)));
    // The machines live only while somebody plays, and never make the pages of that player wait.
    if(!$Joueur->enTuto()){
        session_write_close();
        CampIa::jouer();
    }
    exit();
}
$erreur = null;
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    Page::exigerJeton();
    $cible = Page::texteRecu('cible');
    $erreur = match(Page::texteRecu('action')){
        ACTION_COMMANDES => Affrontement::prendreLesCommandes($Joueur, $id),
        ACTION_AUTO => Affrontement::passerEnAuto($Joueur, $id),
        ACTION_ORDRE => Affrontement::donnerOrdre($Joueur, $id, Page::entierRecu('coup'), Page::texteRecu('ordre'), $cible === '' ? null : $cible),
        default => 'Action inconnue.',
    };
}
echo json_encode(array('erreur' => $erreur, 'ecran' => Affrontement::ecran($Joueur, $id, (int) ($_GET['depuis'] ?? 0))));
