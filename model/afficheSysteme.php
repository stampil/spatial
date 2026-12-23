<?php
if(empty($_GET['id_systeme'])){
    exit('id_systeme needed');
}
$systeme = new Systeme((int) $_GET['id_systeme']);
if(!$systeme->estConnuDe($Joueur->id)){
    throw new UnexpectedValueException("Ce système est inconnu.");
}
$idCamp = $systeme->getIdCampPour($Joueur);
$vaisseauxPoses = Vaisseau::posees($Joueur->id);
$flottesAuRepos = Flotte::auReposParPlanete($Joueur->id);
$herosSurPlanete = Perso::herosParPlanete($Joueur);
echo Vue::filAriane(array(
    array(Page::TITRES[Page::CARTE], Page::systemeSurLaCarte($systeme->id)),
    array($systeme->nom, null),
));
?>
<h1 class="titre-vue" style="--accent:<?= htmlspecialchars(Camp::couleurDe($idCamp)) ?>"><?= Vue::emblemeCamp($idCamp) ?><?= htmlspecialchars($systeme->nom) ?></h1>
<div class="entete-systeme" data-bloc>
    <div class="actions-icones">
        <?= Vue::lienVersLaCarte($systeme->id) ?>
        <?php if($systeme->gouverneTout($Joueur)){ ?>
        <?= Vue::basculeIcone(Vue::PANNEAU_RENOMMER, Icone::RENOMMER, 'Renommer le système', false, Vue::BOUTON_TONAL) ?>
        <?php } ?>
        <?= Vue::pastille(Camp::nomDe($idCamp)) ?>
        <?= Vue::pastille(quantite('planete', 'planetes', count($systeme->planetes))) ?>
    </div>
    <?php if($systeme->gouverneTout($Joueur)){ ?>
    <?= Vue::panneauRenommer(Page::NOMMER_SYSTEME, array('systeme' => $systeme->id), $systeme->nom, Planete::NOM_LONGUEUR_MAX, 'Nom du système', 'Renommer le système') ?>
    <?php } ?>
</div>
<?php
foreach(Route::voisins($systeme->id) as $idVoisin){
    $voisin = new Systeme($idVoisin);
    if($voisin->estConnuDe($Joueur->id)){
        require 'inc/routeCommerciale.php';
    }
}
?>
<div class="fiches">
<?php
foreach($systeme->planetes as $ligne){
    $planete = new Planete($ligne->id);
    require 'inc/planeteDuSysteme.php';
}
?>
</div>
