<?php
$stock = Vaisseau::stock($planete->id, $Joueur->id);
$lieu = Station::NIVEAU;
?>
<div class="rubrique" id="rubrique-station" data-rubrique="station">
<?php if($planete->travailleA($lieu)){ ?>
    <div class="station" data-rubriques="station">
        <?= Vue::onglets(array(Station::RUBRIQUE_CHANTIER => 'Vaisseaux', Station::RUBRIQUE_ETAT => 'Station'), 'La station et ses vaisseaux', 'onglets-fiche--panneau') ?>
        <div class="rubrique" id="rubrique-<?= Station::RUBRIQUE_CHANTIER ?>" data-rubrique="<?= Station::RUBRIQUE_CHANTIER ?>">
            <?php require 'inc/atelier.php'; ?>
        </div>
        <div class="rubrique" id="rubrique-<?= Station::RUBRIQUE_ETAT ?>" data-rubrique="<?= Station::RUBRIQUE_ETAT ?>">
            <?php require 'inc/station.php'; ?>
        </div>
    </div>
<?php
}
else{
    require 'inc/station.php';
}
?>
</div>
