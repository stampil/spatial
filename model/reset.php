<?php
if(!Tools::isValidCsrfToken($_POST[CSRF_KEY] ?? null)){
    exit('Jeton invalide');
}
if(!$Joueur->peutReinitialiser()){
    exit(RESET_REFUSE);
}
Installation::reinitialiser();
session_destroy();
require 'inc/oublier.php';
exit();
?>
