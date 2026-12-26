<?php
$parametresDuJeu = $_GET;
unset($parametresDuJeu[CADRE_PARAMETRE]);
$adresseDuJeu = '?'.http_build_query($parametresDuJeu);
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" href="favicon.ico" sizes="any">
        <link rel="apple-touch-icon" href="img/favicon-180.png">
        <link rel="stylesheet" href="<?= Vue::ressource('css/md3.css') ?>" type="text/css">
        <script src="<?= Vue::ressource('js/cadre-jeu.js') ?>" data-jeu="<?= htmlspecialchars($adresseDuJeu) ?>" data-parametre="<?= CADRE_PARAMETRE ?>" data-actif="<?= CADRE_ACTIF ?>" defer></script>
        <title><?= htmlspecialchars(APP_TITLE) ?></title>
    </head>
    <body>
        <audio class="musique__piste" src="<?= MUSIQUE_FICHIER ?>" loop preload="auto"></audio>
    </body>
</html>
