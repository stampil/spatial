<?php
if(!Tools::isValidCsrfToken($_POST[CSRF_KEY] ?? null)){
    exit('Jeton invalide');
}
$planete = new Planete((int) ($_POST['planete'] ?? 0));
$erreur = Amelioration::acheter($Joueur, $planete, giveInputString($_POST, 'amelioration'));
if($erreur !== null){
    Tools::addMessage($erreur);
}
?>

<script>
    location.href='?p=affichePlanete&id_planete=<?= $planete->id ?>';
</script>
