<h1 class="titre-vue"><?= Icone::html(Icone::MISSION) ?>Camps</h1>
<?php
$planetesParCamp = array_column(Classement::camps(), 'planetes', 'id');
$neutres = Classement::planetesNeutres();
$planetesDeLUnivers = array_sum($planetesParCamp) + $neutres;
$joueursParCamp = Classement::joueursParCamp();
$campsDuSienAuxAutres = array_unique(array_merge(array($Joueur->id_camp), array_keys(Camp::VISUELS)));
?>
<div class="camps" data-rubriques="camps">
    <nav class="camps__choix" aria-label="Camps">
        <?php
        foreach($campsDuSienAuxAutres as $idCamp){
            require 'inc/caseCamp.php';
        }
        ?>
    </nav>
    <?php require 'inc/repartition.php'; ?>
    <div class="camps__corps">
        <?php
        foreach($campsDuSienAuxAutres as $idCamp){
            $camp = new Camp($idCamp);
            require 'inc/ficheCamp.php';
        }
        require 'inc/palmares.php';
        ?>
    </div>
</div>
