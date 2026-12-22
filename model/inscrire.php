<?php
$nom = Page::texteRecu('nom');
$motDePasse = Page::texteRecu('mdp');
$idCamp = Page::entierRecu('camp');

$erreur = '';
if($nom === '' || $motDePasse === ''){
    $erreur = 'Tous les champs sont obligatoires';
}
elseif(!Moderation::estAccepte($nom)){
    $erreur = Moderation::MESSAGE_REFUSE;
}
elseif(!Camp::estJouable($idCamp)){
    $erreur = 'Camp invalide';
}
else{
    $campBonus = Camp::moinsPeuple();
    $Joueur = Joueur::inscrire(array('nom' => $nom, 'mdp' => Tools::crypte($motDePasse), 'id_camp' => $idCamp));
    if($Joueur === null){
        $erreur = 'Nom déjà utilisé';
    }
    elseif($idCamp === $campBonus){
        $Joueur->crediter(Camp::BONUS_INSCRIPTION);
        Tools::addMessage('Bonus de bienvenue : +'.Camp::BONUS_INSCRIPTION.ESPACE_INSECABLE.'cr pour avoir rejoint le camp le moins peuplé.');
    }
}

if($erreur !== ''){
    header('Location: '.Page::lien(Page::INSCRIPTION, array('erreur' => urlencode($erreur))));
    exit();
}
$Joueur->ouvrirSession();
$jeton = $Joueur->creerJeton();
require 'inc/memoriser.php';
exit();
