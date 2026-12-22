<?php
if(!Tools::isValidCsrfToken($_POST[CSRF_KEY] ?? null)){
    exit('Jeton invalide');
}
$erreur = Ordres::donner($Joueur, giveInputString($_POST, 'posture'), giveInputString($_POST, 'cible'), (int) giveInputString($_POST, 'retraite'));
Tools::addMessage($erreur ?? 'Ordres transmis à vos flottes.');
?>

<script>
    location.href='?p=listeVaisseau';
</script>
