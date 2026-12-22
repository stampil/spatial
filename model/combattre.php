<?php
if(!Tools::isValidCsrfToken($_POST[CSRF_KEY] ?? null)){
    exit('Jeton invalide');
}
$planete = new Planete((int) ($_POST['planete'] ?? 0));
$action = giveInputString($_POST, 'action');

if($action === Combat::ACTION_DEBARQUER){
    $erreur = Combat::debarquer($Joueur, $planete);
}
elseif($action === Combat::ACTION_RAID){
    $erreur = Combat::mener($Joueur, $planete);
}
elseif($action === Combat::ACTION_BOMBARDER){
    $erreur = Combat::bombarder($Joueur, $planete);
}
elseif($action === Combat::ACTION_ENGAGER){
    $erreur = Combat::engager($Joueur, $planete);
}
elseif($action === ArmeUltime::ACTION_TIRER){
    $erreur = ArmeUltime::tirer($Joueur, $planete);
}
elseif($action === ArmeUltime::ACTION_ATTAQUER){
    $erreur = ArmeUltime::attaquer($Joueur, $planete);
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
