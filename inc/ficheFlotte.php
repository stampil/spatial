<?php
$auRepos = $flotte->planeteAuRepos();
$trajet = $flotte->enRoute();
$ancreFlotte = Flotte::ANCRE.$flotte->id;
$viesDeLaFlotte = Vaisseau::viesParType($flotte->vaisseaux());
?>
<section class="panneau rubrique fiche-flotte" id="<?= $ancreFlotte ?>" data-rubrique="<?= $ancreFlotte ?>">
    <?= Vue::vitre(array_keys($flotte->composition()), $Joueur->id_camp, $viesDeLaFlotte, $auRepos === null ? '' : Vue::poignee(array('ordre' => $auRepos, 'flotte' => $flotte->id))) ?>
    <div class="fiche-flotte__tete">
        <h2 class="panneau__titre"><?= Icone::html(Icone::FLOTTE) ?><?= htmlspecialchars($flotte->nom) ?></h2>
        <?= Vue::munitions($flotte->armement()) ?>
    </div>
    <?php
    if($auRepos !== null){
        require 'inc/flotteAuRepos.php';
    }
    else{
        echo Vue::composition($flotte->composition(), $Joueur->id_camp, $viesDeLaFlotte);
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
