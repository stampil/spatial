<?php
if(!Tools::isValidCsrfToken($_POST[CSRF_KEY] ?? null)){
    exit('Jeton invalide');
}
$receveur = new Joueur((int) giveInputString($_POST, 'receveur'));
$erreur = Don::envoyer($Joueur, $receveur, (int) giveInputString($_POST, 'montant'));
if($erreur !== null){
    Tools::addMessage($erreur);
}
?>

<script>
    location.href='?p=afficheJoueur&id_joueur=<?= $receveur->id ?>';
</script>
