<?php
$stock = Vaisseau::stock($planete->id, $Joueur->id);
$file = Vaisseau::enFile($planete->id);
$constructions = $planete->constructionsEnCours();
$blocus = $planete->sousBlocus();
?>
<div class="rubrique" id="rubrique-batiments" data-rubrique="batiments">
<section class="panneau" id="batiments">
    <h2 class="panneau__titre"><?= Icone::html(Icone::EMPLACEMENTS) ?>Emplacements <?= $planete->batimentsTotal() ?>&nbsp;/&nbsp;<?= $planete->slot ?></h2>
    <div class="emplacements">
        <?php
        foreach(Batiment::surLeTerrain(false) as $batiment){
            $infos = Batiment::CATALOGUE[$batiment];
            for($i = 0; $i < $planete->nombre($batiment); $i++){
        ?>
        <a class="emplacement" href="#bat-<?= $batiment ?>"><?= Icone::html($infos['icone']) ?><?= $infos['court'] ?></a>
        <?php
            }
        }
        foreach($constructions as $construction){
            if(Batiment::estSurLeTerrain($construction->batiment)){
                continue;
            }
            $infos = Batiment::CATALOGUE[$construction->batiment];
            for($i = 0; $i < $construction->restants; $i++){
        ?>
        <a class="emplacement" href="#bat-<?= $construction->batiment ?>"><?= Icone::html($infos['icone']) ?><?= $infos['court'] ?> (chantier)</a>
        <?php
            }
        }
        for($i = 0; $i < $planete->emplacementsLibres(); $i++){
        ?>
        <a class="emplacement emplacement--vide" href="#construire"><?= Icone::html(Icone::AJOUTER) ?>Libre</a>
        <?php } ?>
    </div>
    <?php
    foreach($constructions as $construction){
        $infos = Batiment::CATALOGUE[$construction->batiment];
        $nomDuChantier = $infos['nom'].' · '.quantite('restant', 'restants', $construction->restants);
    ?>
    <?= Vue::progression($nomDuChantier, strtotime($construction->fin) - time(), (int) $construction->duree, $infos['icone']) ?>
    <?php } ?>
    <p class="md3-secondary">Revenu net de la planète : <?= sprintf('%+d', $planete->revenuNet()) ?>&nbsp;cr/h</p>
</section>

<section class="panneau" id="construire">
    <h2 class="panneau__titre"><?= Icone::html(Icone::CONSTRUIRE) ?>Construire<?= Vue::boutonRepli('construire') ?></h2>
    <div class="tuiles">
    <?php
    foreach(Batiment::surLeTerrain(false) as $batiment){
        if($planete->accueille($batiment)){
            $infos = Batiment::CATALOGUE[$batiment];
            require 'inc/tuileBatiment.php';
        }
    }
    ?>
    </div>
</section>

<?php if(!$Joueur->enTuto()){ ?>
<section class="panneau" id="terrain">
    <?php $emplacements = Vue::fraction($planete->batimentsTotal(true), Batiment::EMPLACEMENTS_TERRAIN) ?>
    <h2 class="panneau__titre"><?= Icone::html(Icone::TOUR_LASER) ?>Défense au sol <?= $emplacements.Vue::boutonRepli('terrain') ?></h2>
    <div class="tuiles">
    <?php
    foreach(Batiment::surLeTerrain(true) as $batiment){
        $infos = Batiment::CATALOGUE[$batiment];
        require 'inc/tuileBatiment.php';
    }
    ?>
    </div>
</section>
<?php } ?>

</div>

<?php if(Perso::recruteSur($planete)){ ?>
<div class="rubrique" id="rubrique-academie" data-rubrique="academie">
<?php } ?>
<?php if($planete->nombre(Batiment::ACADEMIE) > 0){ ?>
<section class="panneau" id="academie">
    <h2 class="panneau__titre"><?= Icone::html(Icone::ACADEMIE) ?>Académie<?= Vue::boutonRepli('academie') ?></h2>
    <?php
    if($planete->nombre(Batiment::CENTRE_RECHERCHE) === 0){
        require 'inc/palier.php';
    }
    ?>
    <div class="tuiles">
    <?php
    foreach(Heros::aRecruter($Joueur) as $cleHeros){
        require 'inc/tuileHeros.php';
    }
    foreach(Perso::ROLES as $role => $infosRole){
        if($role !== Perso::ROLE_HEROS && Perso::recrutable($role, $Joueur->id_camp)){
            require 'inc/tuileRole.php';
        }
    }
    ?>
    </div>
</section>
<?php } ?>

<?php
foreach(Perso::ROLES as $role => $infosRole){
    $lieu = $infosRole['lieu'] ?? null;
    if($lieu === null || $planete->nombre($lieu) === 0){
        continue;
    }
?>
<section class="panneau" id="lieu-<?= $lieu ?>">
    <h2 class="panneau__titre"><?= Icone::html(Batiment::CATALOGUE[$lieu]['icone']) ?><?= Batiment::CATALOGUE[$lieu]['nom'] ?><?= Vue::boutonRepli('lieu-'.$lieu) ?></h2>
    <div class="tuiles">
    <?php require 'inc/tuileRole.php'; ?>
    </div>
</section>
<?php } ?>
<?php if(Perso::recruteSur($planete)){ ?>
</div>
<?php } ?>

<?php if($planete->nombre(Batiment::CENTRE_RECHERCHE) > 0){ ?>
<div class="rubrique" id="rubrique-recherche" data-rubrique="recherche">
<?php require 'inc/recherche.php'; ?>
</div>
<?php } ?>

<?php if($planete->premiereUsine() !== null){ ?>
<div class="rubrique" id="rubrique-production" data-rubrique="production">
<?php
foreach(Batiment::CATALOGUE as $usine => $infosUsine){
    $types = Vaisseau::typesPour($usine, $Joueur->id_camp);
    if(count($types) > 0 && $planete->nombre($usine) > 0){
        require 'inc/usine.php';
    }
}
?>
</div>
<?php } ?>
