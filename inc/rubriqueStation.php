<?php $stock = Vaisseau::stock($planete->id, $Joueur->id); ?>
<div class="rubrique" id="rubrique-station" data-rubrique="station">
<?php
require 'inc/station.php';
if($planete->travailleA(Station::NIVEAU)){
    $lieu = Station::NIVEAU;
?>
<section class="panneau">
    <?php require 'inc/atelier.php'; ?>
</section>
<?php } ?>
</div>
