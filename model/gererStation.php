<?php
if(!Tools::isValidCsrfToken($_POST[CSRF_KEY] ?? null)){
    exit('Jeton invalide');
}
$planete = new Planete((int) ($_POST['planete'] ?? 0));
$action = giveInputString($_POST, 'action');
$cible = giveInputString($_POST, 'cible');

if($action === 'ameliorer'){
    $erreur = Station::ameliorer($Joueur, $planete);
    if($erreur === null){
        Tools::addMessage('Construction lancée : '.Vaisseau::CATALOGUE[Vaisseau::STATION]['nom'].' sur '.$planete->nom.'.');
    }
}
elseif($action === 'module'){
    $erreur = Station::monterModule($Joueur, $planete, $cible);
}
elseif($action === 'reparer'){
    $erreur = Station::reparer($Joueur, $planete, $cible);
}
else{
    $erreur = 'Action inconnue.';
}
if($erreur !== null){
    Tools::addMessage($erreur);
}
?>

<script>
    location.href='?p=affichePlanete&id_planete=<?= $planete->id ?>';
</script>
