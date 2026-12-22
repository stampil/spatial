<?php
if(!Tools::isValidCsrfToken($_POST[CSRF_KEY] ?? null)){
    exit('Jeton invalide');
}
$ordres = array();
foreach(Ordres::champs() as $champs){
    foreach(array_keys($champs) as $cle){
        $ordres[$cle] = giveInputString($_POST, $cle);
    }
}
$erreur = Ordres::donner($Joueur, $ordres);
Tools::addMessage($erreur ?? 'Ordres transmis à vos flottes et à vos troupes.');
?>

<script>
    location.href='?p=listeVaisseau';
</script>
