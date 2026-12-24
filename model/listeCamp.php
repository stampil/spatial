<h1 class="titre-vue"><?= Icone::html(Icone::MISSION) ?>Camps</h1>
<?php
$planetesParCamp = array_column(Classement::camps(), 'planetes', 'id');
$planetesDesCamps = array_sum($planetesParCamp);
$joueursParCamp = Classement::joueursParCamp();
require 'inc/repartition.php';
require 'inc/palmares.php';
?>
<div data-rubriques="camps">
<?php
$campsDuSienAuxAutres = array_unique(array_merge(array($Joueur->id_camp), array_keys(Camp::VISUELS)));
$ongletsDesCamps = array();
foreach($campsDuSienAuxAutres as $idCamp){
    $ongletsDesCamps[Camp::VISUELS[$idCamp]] = Vue::emblemeCamp($idCamp).htmlspecialchars(Camp::nomDe($idCamp));
}
echo Vue::onglets($ongletsDesCamps, 'Camps');
foreach($campsDuSienAuxAutres as $idCamp){
    $camp = new Camp($idCamp);
    require 'inc/ficheCamp.php';
}
?>
</div>
