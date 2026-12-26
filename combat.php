<?php
// What the battle screen and the call to battle ask the server between two pages of the game.
require_once 'inc/reponseJson.php';

const ACTION_COMMANDES = 'commandes';
const ACTION_AUTO = 'auto';
const ACTION_RESOUDRE = 'resoudre';
const ACTION_ORDRE = 'ordre';

Presence::signaler($Joueur);
Affrontement::avancerTout();

$id = (int) ($_GET['id'] ?? 0);
if($id === 0){
    $appel = Affrontement::appel($Joueur);
    if($appel !== null && $appel['attend']){
        $bataille = Affrontement::presenter($Joueur, $appel['id']);
        ob_start();
        require 'inc/bataille.php';
        $appel['html'] = ob_get_clean();
    }
    echo json_encode(array('appel' => $appel));
    // The machines live only while somebody plays, and never make the pages of that player wait.
    session_write_close();
    CampIa::jouer();
    exit();
}
$erreur = null;
if(Page::estUnOrdre()){
    Page::exigerJeton();
    $cible = Page::texteRecu('cible');
    $erreur = match(Page::texteRecu('action')){
        ACTION_COMMANDES => Affrontement::prendreLesCommandes($Joueur, $id),
        ACTION_AUTO => Affrontement::passerEnAuto($Joueur, $id),
        ACTION_RESOUDRE => Affrontement::resoudre($Joueur, $id),
        ACTION_ORDRE => Affrontement::donnerOrdre($Joueur, $id, Page::entierRecu('coup'), Page::texteRecu('ordre'), $cible === '' ? null : $cible),
        default => 'Action inconnue.',
    };
}
echo json_encode(array('erreur' => $erreur, 'ecran' => Affrontement::ecran($Joueur, $id, (int) ($_GET['depuis'] ?? 0))));
