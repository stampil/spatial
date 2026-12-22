<h1 class="titre-vue"><?= Icone::html(Icone::QUARTIER) ?>Quartier général</h1>
<?php if($Joueur->etape_tuto < Tuto::ETAPE_USINE){ ?>
<section class="panneau">
    <p>Prenez contact avec votre premier personnage pour commencer la partie.</p>
    <?= Vue::lienIcone(Page::lien(Page::PERSOS), Icone::PERSOS, 'Voir mes persos') ?>
</section>
<?php
}
else{
    $colonies = Planete::coloniesDe($Joueur->id);
    require 'inc/qgChiffres.php';
    require 'inc/mission.php';
?>

<div class="rangee">
    <?php
    require 'inc/qgColonies.php';
    require 'inc/qgTrajets.php';
    require 'inc/qgCorruption.php';
    require 'inc/qgJournal.php';
    require 'inc/qgCamp.php';
    ?>
</div>
<?php } ?>
