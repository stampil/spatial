<?php
$erreur = giveInputString($_GET, 'erreur');
if($erreur !== ''){
    echo Vue::erreur($erreur);
}
