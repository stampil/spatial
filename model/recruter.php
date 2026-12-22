<?php
if(!Tools::isValidCsrfToken($_POST[CSRF_KEY] ?? null)){
    exit('Jeton invalide');
}
$planete = new Planete((int) ($_POST['planete'] ?? 0));

$role = giveInputString($_POST, 'role');

$heros = giveInputString($_POST, 'heros');

$erreur = $planete->recruter($Joueur, $role, $heros);
Tools::addMessage($erreur ?? ($role === Perso::ROLE_HEROS ? Heros::CATALOGUE[$heros]['nom'].' vous rejoint sur ' : Perso::ROLES[$role]['nom'].' recruté sur ').$planete->nom.'.');

?>

<script>
    location.href='?p=affichePlanete&id_planete=<?= $planete->id ?>';
</script>
