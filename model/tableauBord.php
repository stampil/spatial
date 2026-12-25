<h1 class="titre-vue"><?= Icone::html(Icone::QUARTIER) ?>Quartier général</h1>
<?php
$colonies = Planete::coloniesDe($Joueur->id);
require 'inc/qgChiffres.php';
?>
<div class="qg">
    <?php require 'inc/qgColonies.php'; ?>
    <div class="qg__colonne">
        <?php
        require 'inc/mission.php';
        require 'inc/qgTrajets.php';
        require 'inc/qgCorruption.php';
        require 'inc/qgCamp.php';
        ?>
    </div>
    <?php require 'inc/qgJournal.php'; ?>
</div>
