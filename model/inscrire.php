<?php

$nom = giveInputString($_POST, 'nom');
$mdp = giveInputString($_POST, 'mdp');
$id_camp = (int) giveInputString($_POST, 'camp');

$erreur = '';
if($nom === '' || $mdp === ''){
    $erreur = 'Tous les champs sont obligatoires';
}
elseif(!Moderation::estAccepte($nom)){
    $erreur = Moderation::MESSAGE_REFUSE;
}
elseif(!Camp::estJouable($id_camp)){
    $erreur = 'Camp invalide';
}
else{
    $campBonus = Camp::moinsPeuple();
    $Joueur = Joueur::inscrire(
        array(
            'nom' =>$nom,
            'mdp' =>Tools::crypte($mdp),
            'id_camp' =>$id_camp,
        )        
    );  
    if($Joueur === null){
        $erreur = 'Nom déjà utilisé';
    }
    elseif($id_camp === $campBonus){
        $Joueur->crediter(Camp::BONUS_INSCRIPTION);
        Tools::addMessage('Bonus de bienvenue : +'.Camp::BONUS_INSCRIPTION.ESPACE_INSECABLE.'cr pour avoir rejoint le camp le moins peuplé.');
    }
}

if($erreur !== ''){
    header('Location: ?p=inscription&erreur='.urlencode($erreur));
}
else{
    $Joueur->ouvrirSession();
    $jeton = $Joueur->creerJeton();
    require 'inc/memoriser.php';
}
exit();
?>