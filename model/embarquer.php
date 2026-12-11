<?php
if(!Tools::isValidCsrfToken($_POST[CSRF_KEY] ?? null)){
    exit('Jeton invalide');
}
$cibles = array();
foreach(array_keys(Vaisseau::CAPACITES_EMBARQUABLES) as $type){
    $cibles[$type] = (int) ($_POST['nombre'][$type] ?? 0);
}
if(is_array($_POST['vaisseaux'] ?? null)){
    $erreur = Vaisseau::chargerGroupe($Joueur, array_map('intval', $_POST['vaisseaux']), $cibles);
}
else{
    $erreur = Vaisseau::charger($Joueur, (int) ($_POST['vaisseau'] ?? 0), $cibles);
}
if($erreur !== null){
    Tools::addMessage($erreur);
}

?>

<script>
    location.href='?p=listeVaisseau';
</script>
