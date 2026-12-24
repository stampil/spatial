<?php
$stock = Vaisseau::stock($planete->id, $Joueur->id);
$constructions = $planete->constructionsEnCours();
$enChantier = array_column($constructions, 'batiment');
$familles = array();
foreach(Batiment::FAMILLES as $famille => $titre){
    if($famille === Batiment::AU_SOL && $Joueur->enTuto()){
        continue;
    }
    foreach(Batiment::deLaFamille($famille) as $batiment){
        if($planete->accueille($batiment)){
            $familles[$titre][] = $batiment;
        }
    }
}
?>
<div class="rubrique" id="rubrique-batiments" data-rubrique="batiments">
<section class="panneau" id="batiments">
    <div class="jauges-cote-a-cote">
        <?= Vue::jauge('Bâtiments', $planete->slot - $planete->emplacementsLibres(), $planete->slot, Icone::EMPLACEMENTS) ?>
        <?php if(!$Joueur->enTuto()){ ?>
        <?= Vue::jauge('Au sol', Batiment::EMPLACEMENTS_TERRAIN - $planete->emplacementsPour(true), Batiment::EMPLACEMENTS_TERRAIN, Icone::TOUR_LASER) ?>
        <?php } ?>
    </div>
    <?php
    foreach($constructions as $construction){
        $infos = Batiment::CATALOGUE[$construction->batiment];
        $nomDuChantier = $infos['nom'].' · '.quantite('restant', 'restants', $construction->restants);
        echo Vue::progression($nomDuChantier, strtotime($construction->fin) - time(), (int) $construction->duree, $infos['icone']);
    }
    ?>
    <div class="catalogue" data-rubriques="catalogue-batiments">
        <nav class="catalogue__choix" aria-label="Bâtiments">
            <?php foreach($familles as $titre => $batiments){ ?>
            <h2 class="catalogue__famille"><?= $titre ?></h2>
            <div class="catalogue__cases">
                <?php
                foreach($batiments as $batiment){
                    require 'inc/caseBatiment.php';
                }
                ?>
            </div>
            <?php } ?>
        </nav>
        <?php
        foreach(array_merge(...array_values($familles)) as $batiment){
            require 'inc/tuileBatiment.php';
        }
        ?>
    </div>
</section>
</div>

<?php
if(Perso::recruteSur($planete)){
    require 'inc/recrutement.php';
}
?>

<?php if($planete->nombre(Batiment::CENTRE_RECHERCHE) > 0){ ?>
<div class="rubrique" id="rubrique-recherche" data-rubrique="recherche">
<?php require 'inc/recherche.php'; ?>
</div>
<?php } ?>

<?php
if(count($planete->ateliers($Joueur->id_camp)) > 0){
    require 'inc/production.php';
}
