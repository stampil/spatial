<h1 class="titre-vue"><?= Icone::html(Icone::QUARTIER) ?>Quartier général</h1>
<?php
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
