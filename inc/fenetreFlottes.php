<?php
$horsFlotte = array_flip(array_merge(Insigne::HORS_FLOTTE, Vaisseau::AU_SOL));
$libres = array_diff_key(Vaisseau::stockLibre($planete->id, $Joueur->id), $horsFlotte);
foreach(Flotte::auReposParPlanete($Joueur->id)[$planete->id] ?? array() as $flotte){
    $lienDuVoyage = Page::lien(Page::CARTE, array('ordre' => $planete->id, 'flotte' => $flotte->id));
?>
<section class="fenetre__flotte">
    <h3><?= htmlspecialchars($flotte->nom) ?></h3>
    <?= Vue::composition($flotte->composition(), $Joueur->id_camp, Vaisseau::viesParType($flotte->vaisseaux())) ?>
    <div class="fenetre__actions">
        <?= Vue::lienTexte($lienDuVoyage, Icone::VOYAGER, 'Voyager', '', ' data-voyage="'.$flotte->id.'"') ?>
        <?= Vue::lienTexte(Page::lien(Page::FLOTTES).'#'.Flotte::ANCRE.$flotte->id, Icone::FLOTTE, 'Ouvrir', Vue::BOUTON_TONAL) ?>
    </div>
</section>
<?php
}
if(count($libres) > 0){
?>
<section class="fenetre__flotte">
    <h3>Sans flotte</h3>
    <?= Vue::composition($libres, $Joueur->id_camp) ?>
    <div class="fenetre__actions">
        <?= Vue::lienTexte(Page::flottesSur($planete->id), Icone::FLOTTE, 'Ouvrir', Vue::BOUTON_TONAL) ?>
    </div>
</section>
<?php
}
foreach((new Insigne($Joueur, array()))->flottesDesAutres($planete) as $insigne){
    echo Vue::ligneDeFenetre($lienDeLaPlanete, Insigne::dessin(Insigne::FORMES[$insigne['forme']], 'fenetre__insigne', ' style="--camp:'.$insigne['couleur'].'"'), $insigne['libelle'], 'En orbite');
}
if($analyse !== null){
    $orbite = array_filter(array_diff_key($analyse['flotte'], array_flip(Insigne::HORS_FLOTTE)));
    if(count($orbite) > 0){
?>
<section class="fenetre__flotte">
    <h3>Analyse du <?= Vue::instant($analyse['le']) ?></h3>
    <?= Vue::composition($orbite, $planete->campPour($Joueur)) ?>
    <div class="fenetre__actions">
        <?= Vue::lienTexte($lienDeLaPlanete, Icone::CANON, 'Opérations', Vue::BOUTON_TONAL) ?>
    </div>
</section>
<?php
    }
}
