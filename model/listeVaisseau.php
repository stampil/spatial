<h1 class="titre-vue"><?= Icone::html(Icone::FUSEE) ?>Flottes</h1>
<?php
$posees = Vaisseau::posees($Joueur->id);
$degatsMaximaux = Vaisseau::degatsMaximaux($Joueur->id);
$herosABord = Perso::herosParVaisseau($Joueur);
$nommes = Vaisseau::nommesAuRepos($Joueur->id);
$enRoute = Vaisseau::enRoute($Joueur->id);
$flottes = Flotte::flottesDe($Joueur->id);
$productionsEnCours = array();
foreach(Planete::coloniesDe($Joueur->id) as $colonie){
    foreach(Vaisseau::enFile($colonie->id) as $production){
        $productionsEnCours[] = array('ligne' => $production, 'planete' => $colonie->nom);
    }
}

if(count($posees) === 0 && count($enRoute) === 0 && count($flottes) === 0){
?>
<p class="md3-secondary">Vous n'avez aucun vaisseau. Construisez une usine sur une planète que vous gouvernez pour en produire.</p>
<?php
}
if(!$Joueur->enTuto()){
    echo '<div data-rubriques="flottes">';
    echo Vue::onglets(array('flottes' => 'Flottes', 'ordres' => 'Ordres de bataille', 'escarmouche' => 'Entraînement'), 'Sections des flottes');
}
?>
<div class="rubrique" id="rubrique-flottes" data-rubrique="flottes">
<div class="rangee rangee--flottes">
<?php
foreach($flottes as $flotte){
    $auRepos = $flotte->planeteAuRepos();
    $trajet = $flotte->enRoute();
?>
<section class="panneau">
    <h2 class="panneau__titre"><?= Icone::html(Icone::FLOTTE) ?><?= htmlspecialchars($flotte->nom) ?><?= Vue::boutonRepli('flotte-'.$flotte->id) ?></h2>
    <?= Vue::vitre(array_keys($flotte->composition()), $Joueur->id_camp) ?>
    <?php
    if($auRepos !== null){
        require 'inc/flotteAuRepos.php';
    }
    else{
        echo Vue::composition($flotte->composition(), $Joueur->id_camp, Vaisseau::viesParType($flotte->vaisseaux()));
    }
    if($auRepos === null && $trajet !== null){
        $depart = new Planete($trajet->id_planete);
        $destination = new Planete($trajet->id_destination);
    ?>
    <p class="md3-secondary">De <?= $depart->getNom() ?> vers <?= $destination->nomPour($Joueur) ?></p>
    <?php if($trajet->depart !== null){ ?>
    <?= Vue::trajet('Trajet', $trajet->depart, $trajet->arrivee, Icone::FUSEE) ?>
    <?php } else { ?>
    <p>Arrivée dans <?= Vue::decompte($trajet->arrivee) ?></p>
    <?php } ?>
    <?php } ?>
</section>
<?php
}
foreach($posees as $idPlanete => $libres){
    $planete = new Planete($idPlanete);
    require 'inc/vaisseauxDePlanete.php';
}
if(count($enRoute) > 0){
    require 'inc/vaisseauxEnRoute.php';
}
if(count($productionsEnCours) > 0){
?>
<section class="panneau">
    <h2 class="panneau__titre"><?= Icone::html(Icone::USINE_LEGERE) ?>Production en cours<?= Vue::boutonRepli('production') ?></h2>
    <?php foreach($productionsEnCours as $production){ ?>
    <?= Vue::production($production['ligne'], ' · '.$production['planete']) ?>
    <?php } ?>
</section>
<?php } ?>
</div>
</div>
<?php if(!$Joueur->enTuto()){ ?>
<div class="rubrique" id="rubrique-ordres" data-rubrique="ordres">
<?php require 'inc/ordres.php'; ?>
</div>
<div class="rubrique" id="rubrique-escarmouche" data-rubrique="escarmouche">
<?php require 'inc/escarmouche.php'; ?>
</div>
</div>
<?php } ?>
