<h1 class="titre-vue"><?= Icone::html(Icone::MISSION) ?>Camps</h1>
<?php
$planetesParCamp = array_column(Classement::camps(), 'planetes', 'id');
$planetesDesCamps = array_sum($planetesParCamp);
$joueursParCamp = Classement::joueursParCamp();
require 'inc/repartition.php';
require 'inc/palmares.php';
?>
<div class="fiches fiches--remplies">
<?php
foreach(Camp::liste() as $ligne){
    $camp = new Camp($ligne->id);
    require 'inc/ficheCamp.php';
}
?>
</div>
