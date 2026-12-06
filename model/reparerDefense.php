<?php
if(!Tools::isValidCsrfToken($_POST[CSRF_KEY] ?? null)){
    exit('Jeton invalide');
}
$planete = new Planete((int) giveInputString($_POST, 'planete'));
$erreur = $planete->reparerDefense($Joueur);
if($erreur !== null){
    Tools::addMessage($erreur);
}
?>

<script>
    location.href='?p=affichePlanete&id_planete=<?= $planete->id ?>';
</script>
