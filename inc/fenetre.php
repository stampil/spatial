<?php
$proprietaire = $planete->gouverneur === $Joueur->id;
$campApparent = $planete->campPour($Joueur);
$couleur = Camp::couleurDe($campApparent);
$zone = $planete->zone === null ? null : Bataille::ZONES[$planete->zone];
$sembleLibre = $planete->sembleLibrePour($Joueur);
$flottesSurPlace = Flotte::auReposParPlanete($Joueur->id)[$planete->id] ?? array();
$libresSurPlace = Vaisseau::posees($Joueur->id)[$planete->id] ?? array();
$autresFlottes = (new Insigne($Joueur, array()))->flottesDesAutres($planete);
$persosSurPlace = Perso::surPlace($Joueur, $planete);

$onglets = array();
if($proprietaire){
    $onglets['batiments'] = array(Insigne::USINES, 'Bâtiments');
}
if($proprietaire || count($flottesSurPlace) + count($libresSurPlace) + count($autresFlottes) > 0){
    $onglets['flottes'] = array(Insigne::FLOTTES, 'Flottes');
}
$onglets['defense'] = array(Insigne::DEFENSES, $proprietaire ? 'Défense' : 'Planète');
if($proprietaire){
    $onglets['station'] = array(Insigne::STATION, 'Station');
}
if(count($persosSurPlace) > 0){
    $onglets['persos'] = array(Insigne::HEROS, 'Persos');
}
$libelles = array();
foreach($onglets as $rubrique => list($dessin, $libelle)){
    $libelles[$rubrique] = Insigne::duFiltre($dessin, $Joueur->id_camp).'<span>'.$libelle.'</span>';
}
?>
<div class="fenetre-planete" data-rubriques="fenetre-<?= $planete->id ?>">
    <div class="fenetre-planete__tete" data-bloc>
        <div class="fenetre-planete__etat">
            <?php require 'inc/planetePastilles.php'; ?>
            <div class="actions-icones">
                <?php
                if($proprietaire){
                    require 'inc/planeteRenommer.php';
                }
                echo Vue::lienIcone(Page::fichePlanete($planete->id), Icone::PLANETES, 'Fiche complète', false, Vue::BOUTON_TONAL);
                ?>
            </div>
        </div>
        <?php require 'inc/planetePanneauNom.php'; ?>
    </div>
    <?php
    echo Vue::onglets($libelles, 'Sections de la planète', 'onglets-fiche--dessins');
    if($proprietaire){
        require 'inc/planeteGestion.php';
        require 'inc/rubriqueStation.php';
    }
    require 'inc/rubriqueDefense.php';
    if(isset($onglets['flottes'])){
        require 'inc/rubriqueFlottes.php';
    }
    if(isset($onglets['persos'])){
        require 'inc/rubriquePersos.php';
    }
    ?>
</div>
