<?php
if(!Tools::isValidCsrfToken($_POST[CSRF_KEY] ?? null)){
    exit('Jeton invalide');
}
$erreur = Escarmouche::livrer($Joueur, giveInputString($_POST, 'armee'), giveInputString($_POST, 'adversaire'));
if($erreur !== null){
    Tools::addMessage($erreur);
}
?>

<script>
    location.href='?p=listeVaisseau';
</script>
