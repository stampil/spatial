<?php
Page::exigerJeton();
$cibles = array();
foreach(array_keys(Vaisseau::CAPACITES_EMBARQUABLES) as $type){
    $cibles[$type] = (int) ($_POST['nombre'][$type] ?? 0);
}
if(is_array($_POST['vaisseaux'] ?? null)){
    $erreur = Vaisseau::chargerGroupe($Joueur, array_map('intval', $_POST['vaisseaux']), $cibles);
}
else{
    $erreur = Vaisseau::charger($Joueur, Page::entierRecu('vaisseau'), $cibles);
}
Page::terminerAction($erreur, Page::lien(Page::FLOTTES));
