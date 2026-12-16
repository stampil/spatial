<h1 class="titre-vue"><?= Icone::html('planetes') ?>Colonies</h1>
<?php
$gouvernees = Planete::listeGouvernees($Joueur->id);
$herosSurPlanete = Perso::herosParPlanete($Joueur);
if(count($gouvernees) === 0){
?>
<p class="md3-secondary">Vous ne gouvernez aucune planète pour l'instant.</p>
<?php
}
?>
<div class="fiches">
<?php
foreach($gouvernees as $ligne){
    $p = new Planete($ligne->id);
    $couleur = $p->id_camp === null ? Camp::SANS_CAMP_COULEUR : (new Camp($p->id_camp))->couleur;
    $file = Vaisseau::enFile($p->id);
    $stock = Vaisseau::stock($p->id, $Joueur->id);
?>
    <section class="panneau" style="--accent:<?= htmlspecialchars($couleur) ?>">
        <div class="fiche__tete">
            <?= Vue::avatarPlanete($p, isset($herosSurPlanete[$p->id])) ?>
            <div>
                <h2 class="fiche__nom"><a href="?p=affichePlanete&id_planete=<?= $p->id ?>" data-tuto="<?= Tuto::CLE_PLANETE.$p->id ?>"><?= htmlspecialchars($p->nom) ?></a></h2>
                <p class="md3-secondary">Système <?= $p->systeme->getNom() ?></p>
            </div>
            <?= Vue::boutonRepli('colonie-'.$p->id) ?>
        </div>
        <div class="pastilles">
            <?= Vue::pastille(sprintf('%+d', $p->revenuNet()).ESPACE_INSECABLE.'cr/h') ?>
            <?= Vue::pastille($p->batimentsTotal().ESPACE_INSECABLE.'/'.ESPACE_INSECABLE.$p->slot.' '.__('emplacement', 'emplacements', $p->slot)) ?>
            <?php if($p->bonus !== null){ echo Vue::pastille(Bonus::libelle($p->bonus), 'ok'); } ?>
            <?php if($p->perc_revolte >= Planete::REVOLTE_ALERTE){ echo Vue::pastille('Révolte élevée', 'alerte'); } ?>
        </div>
        <?= Vue::jauge('Révolte', $p->perc_revolte, Planete::MAX_REVOLTE, 'revolte', 'revolte') ?>
        <?php foreach($file as $ligneFile){ ?>
        <?php if($ligneFile['reparation']){ ?>
        <?= Vue::progression('Réparation : '.Vaisseau::CATALOGUE[$ligneFile['type']]['nom'].' · '.$ligneFile['restants'].' '.__('restant', 'restants', $ligneFile['restants']), strtotime($ligneFile['fin']) - time(), $ligneFile['duree'], 'reparer') ?>
        <?php } else { ?>
        <?= Vue::progression(Vaisseau::CATALOGUE[$ligneFile['type']]['nom'].' · '.$ligneFile['restants'].' '.__('restant', 'restants', $ligneFile['restants']), strtotime($ligneFile['fin']) - time(), $ligneFile['duree'], Vaisseau::CATALOGUE[$ligneFile['type']]['icone']) ?>
        <?php } ?>
        <?php } ?>
        <?php if(count($stock) > 0){ echo Vue::composition($stock, $Joueur->id_camp, Vaisseau::viesParType(Vaisseau::duStock($p->id, $Joueur->id))); } ?>
    </section>
<?php } ?>
</div>
