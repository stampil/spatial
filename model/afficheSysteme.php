<?php
if(empty($_GET['id_systeme'])){
    exit('id_systeme needed');
}
$systeme = new Systeme((int) $_GET['id_systeme']);
if(!$systeme->estConnuDe($Joueur->id)){
    throw new UnexpectedValueException("Ce système est inconnu.");
}
$idCamp = $systeme->getIdCampPour($Joueur);
$couleur = $idCamp === null ? Camp::SANS_CAMP_COULEUR : (new Camp($idCamp))->couleur;
$nomCamp = $idCamp === null ? Camp::SANS_CAMP_NOM : (new Camp($idCamp))->nom;
$posees = Vaisseau::posees($Joueur->id);
$herosSurPlanete = Perso::herosParPlanete($Joueur);
$flottesAuRepos = array();
foreach(Flotte::liste($Joueur->id) as $ligne){
    $flotte = new Flotte($ligne->id);
    $auRepos = $flotte->planeteAuRepos();
    if($auRepos !== null){
        $flottesAuRepos[$auRepos][] = $flotte;
    }
}
?>
<?= Vue::filAriane(array(array(PAGES_TITRES['carte'], '?p=carte&systeme='.$systeme->id), array($systeme->nom, null))) ?>
<h1 class="titre-vue" style="--accent:<?= htmlspecialchars($couleur) ?>"><?= Vue::emblemeCamp($idCamp, 32) ?><?= htmlspecialchars($systeme->nom) ?></h1>
<div class="pastilles">
    <?= Vue::pastille($nomCamp) ?>
    <?= Vue::pastille(count($systeme->planetes).' '.__('planete', 'planetes', count($systeme->planetes))) ?>
</div>
<?php foreach(Route::voisins($systeme->id) as $idVoisin){ $voisin = new Systeme($idVoisin); if(!$voisin->estConnuDe($Joueur->id)){ continue; } ?>
<p class="ligne-jeu__info"><?= Icone::html('route_commerciale') ?>Route commerciale : <a href="?p=afficheSysteme&id_systeme=<?= $voisin->id ?>"><?= htmlspecialchars($voisin->nom) ?></a><?php if(Route::estTenue($Joueur, $systeme->id, $voisin->id)){ echo Vue::pastille('+'.Route::REVENU.ESPACE_INSECABLE.'cr/h, trajets -'.Route::REDUCTION_POURCENT.ESPACE_INSECABLE.'%', 'ok'); } ?></p>
<?php } ?>
<?php if($systeme->gouverneTout($Joueur)){ ?>
<div data-bloc>
    <div class="actions-icones">
        <?= Vue::lienIcone('?p=carte&systeme='.$systeme->id, 'carte', 'Voir sur la carte', false, 'md3-button--tonal') ?>
        <?= Vue::basculeIcone('renommer', 'renommer', 'Renommer le système', false, 'md3-button--tonal') ?>
    </div>
    <div class="panneau-action" data-panneau="renommer" hidden>
        <form class="systeme-details__corps" method="POST" action="?p=nommerSysteme">
            <input type="hidden" name="systeme" value="<?= $systeme->id ?>" />
            <?= csrfField() ?>
            <div class="ligne-jeu">
                <input type="text" class="md3-text" name="nom" maxlength="<?= Planete::NOM_LONGUEUR_MAX ?>" value="<?= htmlspecialchars($systeme->nom) ?>" required aria-label="Nom du système" />
                <?= Vue::boutonIcone('valider', 'Renommer le système', false, 'md3-button--tonal') ?>
            </div>
        </form>
    </div>
</div>
<?php } else { ?>
<p><?= Vue::lienIcone('?p=carte&systeme='.$systeme->id, 'carte', 'Voir sur la carte', false, 'md3-button--tonal') ?></p>
<?php } ?>
<div class="fiches">
<?php
foreach($systeme->planetes as $ligne){
    $p = new Planete($ligne->id);
    $campPlanete = $p->campPour($Joueur);
    $couleurPlanete = $campPlanete === null ? Camp::SANS_CAMP_COULEUR : (new Camp($campPlanete))->couleur;
    $releve = Analyse::releve($Joueur, $p);
    $stock = $posees[$p->id] ?? array();
    $flottes = $flottesAuRepos[$p->id] ?? array();
?>
    <section class="panneau fiche--lien" style="--accent:<?= htmlspecialchars($couleurPlanete) ?>">
        <div class="fiche__tete">
            <?= Vue::avatarPlanete($p, isset($herosSurPlanete[$p->id])) ?>
            <div>
                <h2 class="fiche__nom"><a href="?p=affichePlanete&id_planete=<?= $p->id ?>" data-tuto="<?= Tuto::CLE_PLANETE.$p->id ?>"><?= htmlspecialchars($p->nom) ?></a></h2>
                <?php if(!$p->detruite){ ?>
                <p class="md3-secondary"><?= Camp::libelle($campPlanete) ?> · <?= $p->gouverneur === $Joueur->id ? 'Votre colonie' : ($p->gouverneur === 0 || $p->estDeguiseePour($Joueur) ? 'Libre' : $p->getGouverneurNom()) ?></p>
                <?php } ?>
            </div>
            <?= Vue::boutonRepli('systeme-planete-'.$p->id) ?>
        </div>
        <div class="pastilles">
            <?php if($p->detruite){ echo Vue::pastille(Carte::STATUT_DETRUITE, 'alerte'); } else { ?>
            <?= Vue::pastille($p->slot.' '.__('emplacement', 'emplacements', $p->slot)) ?>
            <?= Vue::pastille('Bouclier '.($releve['bouclier'] ?? '?')) ?>
            <?= Vue::pastille('Canon '.($releve['canon'] ?? '?')) ?>
            <?= Vue::pastille('Garnison '.($releve['troupes'] ?? '?')) ?>
            <?php if($p->bonus !== null){ echo Vue::pastille(Bonus::libelle($p->bonus), 'ok'); } ?>
            <?php } ?>
        </div>
        <?php if(count($stock) > 0 || count($flottes) > 0){ ?>
        <?php if(count($stock) > 0){ echo Vue::composition($stock, $Joueur->id_camp, Vaisseau::viesParType(Vaisseau::libres($p->id, $Joueur->id))); } ?>
        <?php foreach($flottes as $flotte){ ?>
        <p class="md3-secondary"><?= htmlspecialchars($flotte->nom) ?> : <?= array_sum($flotte->composition()) ?> <?= __('vaisseau', 'vaisseaux', array_sum($flotte->composition())) ?></p>
        <?php } ?>
        <div class="md3-actions fiche__actions">
            <?= Vue::lienIcone('?p=listeVaisseau#planete-'.$p->id, 'voyager', 'Donner des ordres', false, 'md3-button--tonal') ?>
        </div>
        <?php } ?>
    </section>
<?php } ?>
</div>
