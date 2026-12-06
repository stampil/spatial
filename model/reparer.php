<?php
if(!Tools::isValidCsrfToken($_POST[CSRF_KEY] ?? null)){
    exit('Jeton invalide');
}
$planete = new Planete((int) giveInputString($_POST, 'planete'));
$erreur = Vaisseau::reparer($Joueur, $planete);
if($erreur !== null){
    Tools::addMessage($erreur);
}
?>

<script>
    location.href='?p=listeVaisseau';
</script>
