<?php
if(!Tools::isValidCsrfToken($_POST[CSRF_KEY] ?? null)){
    exit('Jeton invalide');
}
$systeme = new Systeme((int) ($_POST['systeme'] ?? 0));
if(giveInputString($_POST, 'garder') !== ''){
    $systeme->renoncerAuNommage();
}
else{
    $erreur = $systeme->renommer($Joueur, giveInputString($_POST, 'nom'));
    Tools::addMessage($erreur ?? 'Système renommé.');
}

?>

<script>
    location.href='?p=afficheSysteme&id_systeme=<?= $systeme->id ?>';
</script>
