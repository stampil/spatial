<?php
if(!Tools::isValidCsrfToken($_POST[CSRF_KEY] ?? null)){
    exit('Jeton invalide');
}
Installation::reinitialiser();
session_destroy();
require 'inc/oublier.php';
exit();
?>
