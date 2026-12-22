<?php
if(!empty($_SESSION[SESSION_JOUEUR])){
    header('Location: '.Page::ENTREE_JEU);
    exit();
}
$ereCourante = null;
?>
<div class="ciel" aria-hidden="true">
    <div class="ciel__nebuleuse" data-vitesse="0.05"></div>
    <div class="ciel__couche ciel__couche--lointaine" data-vitesse="0.1"></div>
    <div class="ciel__couche ciel__couche--moyenne" data-vitesse="0.25"></div>
    <div class="ciel__couche ciel__couche--proche" data-vitesse="0.5"></div>
</div>
<div class="accueil">
    <?= Vue::fond('accueil') ?>
    <h1><?= APP_TITLE ?></h1>
    <p class="accueil__devise">E<strong>x</strong>ploration. E<strong>x</strong>pansion. E<strong>x</strong>ploitation. E<strong>x</strong>termination.</p>
</div>
<section class="frise" aria-label="Chronologie de l'univers">
    <div class="frise__progression" aria-hidden="true"></div>
    <?php
    foreach(Chronologie::ETAPES as $rang => $etape){
        if($etape['ere'] !== $ereCourante){
            $ereCourante = $etape['ere'];
    ?>
    <h2 class="frise__ere frise__ere--<?= $ereCourante ?>"><?= htmlspecialchars(Chronologie::ERES[$ereCourante]) ?></h2>
    <?php
        }
        require 'inc/etapeDeLaFrise.php';
    }
    ?>
</section>

