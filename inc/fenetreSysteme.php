<?php
$planetes = Carte::planetesDe($Joueur, array($systeme))[$systeme->id];
$idCamp = $systeme->getIdCampPour($Joueur);
$voisins = Route::voisinsConnus($Joueur, $systeme->id);
?>
<div class="fenetre-planete">
    <div class="pastilles">
        <?= Vue::emblemeCamp($idCamp, Vue::EMBLEME_SECTEUR) ?>
        <?= Vue::pastille(quantite('planete', 'planetes', count($planetes))) ?>
    </div>
    <div data-pages="planetes">
    <?php foreach($planetes as $planete){ ?>
    <a class="ligne-planete" href="<?= Page::planete($planete->id) ?>" data-planete="<?= $planete->id ?>" data-nom="<?= htmlspecialchars($planete->nom) ?>" style="--camp:<?= Insigne::couleurDe($planete->camp) ?>">
        <span class="ligne-planete__globe"<?= Vue::imageDeFond($planete->miniature()) ?>></span>
        <span class="ligne-planete__nom"><?= htmlspecialchars($planete->nom) ?>
            <?php if($planete->colonie !== null){ ?>
            <small class="<?= Vue::classeDuRevenu($planete->colonie->revenuNet()) ?>"><?= Vue::signe($planete->colonie->revenuNet()) ?></small>
            <?php } else { ?>
            <small><?= $planete->mention() ?></small>
            <?php } ?>
        </span>
        <?php foreach($planete->insignes as $insigne){ ?>
        <span class="ligne-planete__insigne" data-infobulle="<?= htmlspecialchars($insigne['libelle']) ?>"><?= Insigne::dessinDe($insigne, 'ligne-planete__dessin') ?><?php if($insigne['nombre'] > 1){ echo $insigne['nombre']; } ?></span>
        <?php } ?>
    </a>
    <?php } ?>
    </div>
    <?php if(count($voisins) > 0){ ?>
    <nav class="fenetre-planete__voisins" aria-label="Routes commerciales">
        <?= Icone::html(Icone::ROUTE_COMMERCIALE) ?>
        <?php foreach($voisins as $voisin){ ?>
        <?= Lieu::lien(Page::systemeSurLaCarte($voisin->id), $voisin->nom) ?>
        <?php } ?>
    </nav>
    <?php } ?>
</div>
