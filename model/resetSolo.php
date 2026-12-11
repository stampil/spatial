<?php
if(!Tools::isValidCsrfToken($_POST[CSRF_KEY] ?? null)){
    exit('Jeton invalide');
}
if(!$Joueur->peutReinitialiser()){
    exit(RESET_REFUSE);
}
Tools::addMessage($Joueur->repartirSeul());
?>

<script>
    location.href='?p=<?= HOME_PAGE ?>';
</script>
