<?php
$idCamp = $systeme->getIdCampPour($Joueur);
$renommable = $systeme->peutEtreRenommePar($Joueur);
$voisins = array();
foreach(Route::voisins($systeme->id) as $idVoisin){
    $voisin = new Systeme($idVoisin);
    if($voisin->estConnuDe($Joueur->id)){
        $voisins[] = $voisin;
    }
}
// From the top of the system to its bottom, then from left to right, as they stand around their star.
usort($planetes, fn(PlaneteSurLaCarte $premiere, PlaneteSurLaCarte $seconde): int => array($premiere->y, $premiere->x) <=> array($seconde->y, $seconde->x));
?>
<header class="secteur__tete" data-bloc>
    <div class="secteur__plaque">
        <img class="secteur__etoile" src="<?= Vue::cheminSoleil($systeme->etoile()) ?>" alt="">
        <?= Vue::emblemeCamp($idCamp, Vue::EMBLEME_SECTEUR) ?>
        <h1 class="secteur__nom"><?= htmlspecialchars($systeme->nom) ?></h1>
        <?php if($renommable){ ?>
        <?= Vue::basculeIcone(Vue::PANNEAU_RENOMMER, Icone::RENOMMER, 'Renommer le système', false, Vue::BOUTON_TONAL) ?>
        <?php } ?>
        <?php if(count($voisins) > 0){ ?>
        <nav class="secteur__voisins" aria-label="Routes commerciales">
            <?php foreach($voisins as $voisin){ ?>
            <button type="button" class="secteur__voisin<?= Route::estTenue($Joueur, $systeme->id, $voisin->id) ? ' secteur__voisin--tenu' : '' ?>" data-vers="<?= $voisin->id ?>" data-infobulle="Route commerciale"><?= Icone::html(Icone::ROUTE_COMMERCIALE, Vue::ICONE_CASE) ?><?= htmlspecialchars($voisin->nom) ?></button>
            <?php } ?>
        </nav>
        <?php } ?>
    </div>
    <?php if($renommable){ ?>
    <?= Vue::panneauRenommer(Page::NOMMER_SYSTEME, array('systeme' => $systeme->id), $systeme->nom, Planete::NOM_LONGUEUR_MAX, 'Nom du système', 'Renommer le système') ?>
    <?php } ?>
</header>
<div class="secteur__grille">
    <?php
    foreach($planetes as $planete){
        require 'inc/planeteDuSecteur.php';
    }
    ?>
</div>
