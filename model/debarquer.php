<?php
if(!Tools::isValidCsrfToken($_POST[CSRF_KEY] ?? null)){
    exit('Jeton invalide');
}
$nombres = array();
foreach(array_keys(Vaisseau::CAPACITES_EMBARQUABLES) as $type){
    $nombres[$type] = (int) ($_POST['nombre'][$type] ?? 0);
}
if(is_array($_POST['vaisseaux'] ?? null)){
    $erreur = Vaisseau::debarquerGroupe($Joueur, array_map('intval', $_POST['vaisseaux']), $nombres);
}
else{
    $erreur = Vaisseau::debarquer($Joueur, (int) ($_POST['vaisseau'] ?? 0), $nombres);
}
Tools::addMessage($erreur ?? 'Débarquement : '.Vaisseau::resume($nombres).'.');

?>

<script>
    location.href='?p=listeVaisseau';
</script>
