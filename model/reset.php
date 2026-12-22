<?php
Page::exigerJeton();
if(!$Joueur->peutReinitialiser()){
    exit(RESET_REFUSE);
}
Installation::reinitialiser();
session_destroy();
require 'inc/oublier.php';
exit();
?>
