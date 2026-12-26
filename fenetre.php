<?php
// The window of a planet, with the same parts as its page and their orders, or the one of a system, with its planets.
require_once 'inc/reponseJson.php';

$Joueur->resolveEvents();
session_write_close();
if(isset($_GET['systeme'])){
    $systeme = new Systeme((int) $_GET['systeme']);
    $nom = ucfirst(Lieu::PREFIXE_SYSTEME).$systeme->nom;
    $reponse = array('nom' => $nom, 'titre' => htmlspecialchars($nom));
    $outils = 'inc/fenetreSystemeOutils.php';
    $contenu = 'inc/fenetreSysteme.php';
}
else{
    $planete = new Planete((int) $_GET['planete']);
    $systeme = $planete->systeme;
    $lienDuSysteme = Lieu::lien(Page::systemeSurLaCarte($systeme->id), $planete->nomDuSysteme());
    $reponse = array('nom' => $planete->nomComplet(), 'titre' => htmlspecialchars($planete->nom).' <small>('.$lienDuSysteme.')</small>');
    $outils = 'inc/fenetreOutils.php';
    $contenu = 'inc/fenetre.php';
}
if(!$systeme->estConnuDe($Joueur->id)){
    throw new UnexpectedValueException("Ce lieu est inconnu.");
}
ob_start();
require $outils;
$reponse['outils'] = ob_get_clean();
ob_start();
require $contenu;
$reponse['html'] = ob_get_clean();
echo json_encode($reponse);
