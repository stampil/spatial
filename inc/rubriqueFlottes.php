<?php
$usureDesPiles = Vaisseau::usureDesPiles($Joueur->id);
$herosABord = Perso::herosParVaisseau($Joueur);
$nommes = Vaisseau::nommesAuRepos($Joueur->id);
$flottes = $flottesSurPlace;
$posees = count($libresSurPlace) === 0 ? array() : array($planete->id => $libresSurPlace);
?>
<div class="rubrique" id="<?= PlaneteSurLaCarte::RUBRIQUE_FLOTTES ?>" data-rubrique="flottes">
    <?php if(count($autresFlottes) > 0){ ?>
    <section class="panneau">
        <h2 class="panneau__titre">En orbite</h2>
        <?php foreach($autresFlottes as $insigne){ ?>
        <p class="en-orbite"><?= Insigne::dessinDe($insigne, 'en-orbite__dessin') ?><?= htmlspecialchars($insigne['libelle']) ?></p>
        <?php } ?>
    </section>
    <?php } ?>
    <?php if(count($flottes) + count($posees) > 0){ ?>
    <div class="catalogue" data-rubriques="flottes-<?= $planete->id ?>">
        <?php
        require 'inc/choixFlotte.php';
        foreach($flottes as $flotte){
            require 'inc/ficheFlotte.php';
        }
        if(count($posees) > 0){
            $libres = $libresSurPlace;
            require 'inc/vaisseauxDePlanete.php';
        }
        ?>
    </div>
    <?php } elseif(count($autresFlottes) === 0){ ?>
    <p class="md3-secondary">Aucun vaisseau en orbite.</p>
    <?php } ?>
</div>
