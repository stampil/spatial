<?php
$niveau = $planete->station_niveau;
$niveauSuivant = $niveau + 1;
$vieStation = Station::vieMax($niveau);
$pointsPerdus = Station::pointsPerdus($planete);
$coutReparation = Vue::prixEtDuree(
    $planete->prixLocal($Joueur, Station::prixReparation($planete)),
    Commande::duree($Joueur, $planete, Commande::REPARATION)
);
$reparationCoque = Commande::enCours($Joueur, Commande::REPARATION, Station::COQUE, $planete);
?>
<section class="panneau" id="station">
    <h2 class="panneau__titre"><?= Icone::html(Icone::STATION) ?>Station spatiale<?= Vue::boutonRepli('station') ?></h2>
    <?php if($niveau > 0){ ?>
    <div class="pastilles">
        <?= Vue::pastille('Niveau '.$niveau, Vue::PASTILLE_OK) ?>
        <?php
        foreach(Station::MODULES as $module => $infosModule){
            if($planete->$module){
                echo Vue::pastille($infosModule['nom']);
            }
        }
        ?>
    </div>
    <?= Vue::jauge('Coque', $vieStation - $planete->station_degats, $vieStation, Icone::STATION, 'bouclier') ?>
    <?php
    foreach(array_intersect(Vaisseau::POINTS_VITAUX[Vaisseau::STATION], $pointsPerdus) as $point){
        $reparation = Commande::enCours($Joueur, Commande::REPARATION, $point, $planete);
        if($reparation !== null){
            echo Commande::progression($reparation, 'Réparation : '.Station::nomDePartie($point));
            continue;
        }
        $champs = array('planete' => $planete->id, 'action' => Station::ACTION_REPARER, 'cible' => $point);
        $bouton = Vue::boutonTexte(Icone::REPARER, 'Réparer', Vue::BOUTON_TONAL);
        echo Vue::action(Page::GERER_STATION, $champs, $bouton, ucfirst(Bataille::POINTS[$point]).' hors service · '.$coutReparation);
    }
    if($reparationCoque !== null){
        echo Commande::progression($reparationCoque, 'Réparation : '.Station::nomDePartie(Station::COQUE));
    }
    elseif(count($pointsPerdus) === 0 && $planete->station_degats > 0){
        $champs = array('planete' => $planete->id, 'action' => Station::ACTION_REPARER);
        $bouton = Vue::boutonTexte(Icone::REPARER, 'Réparer', Vue::BOUTON_TONAL);
        echo Vue::action(Page::GERER_STATION, $champs, $bouton, 'Coque · '.$coutReparation);
    }
    ?>
    <?php } ?>
    <?php if($planete->station_fin !== null){ ?>
    <p>Niveau <?= $niveauSuivant ?> : <?= Vue::decompte($planete->station_fin) ?></p>
    <?php
    }
    elseif($niveau < Station::NIVEAU_MAX){
        $detail = 'Niveau '.$niveauSuivant.' · '.Vue::prix($planete->prixLocal($Joueur, Station::PRIX[$niveauSuivant]));
        $detail .= ' · '.Tools::chronoAvecHeures(Station::duree($Joueur, $planete));
        $detail .= $niveau === 0 ? ' · recharge les munitions' : ' · '.$niveauSuivant.' vaisseaux à la fois';
        $debloques = Station::debloquesAu($niveauSuivant, $Joueur->id_camp);
        if(count($debloques) > 0){
            $detail .= ' · débloque : '.implode(', ', $debloques);
        }
        $champs = array('planete' => $planete->id, 'action' => Station::ACTION_AMELIORER);
        $bouton = Vue::boutonTexte(Icone::CONSTRUIRE, $niveau === 0 ? 'Construire' : 'Améliorer', '', Tuto::cible(Tuto::CLE_AMELIORER_STATION));
        echo Vue::action(Page::GERER_STATION, $champs, $bouton, $detail);
    }
    foreach(Station::MODULES as $module => $infosModule){
        if($planete->$module || $niveau < $infosModule['niveau']){
            continue;
        }
        $installation = Commande::enCours($Joueur, Commande::MODULE, $module, $planete);
        if($installation !== null){
            echo Commande::progression($installation, $infosModule['nom']);
            continue;
        }
        $prixModule = $planete->prixLocal($Joueur, $infosModule['prix']);
        $dureeModule = Commande::duree($Joueur, $planete, Commande::MODULE);
        $detail = $infosModule['nom'].' · '.Vue::prixEtDuree($prixModule, $dureeModule).' · '.$infosModule['effet'];
        $champs = array('planete' => $planete->id, 'action' => Station::ACTION_MODULE, 'cible' => $module);
        $bouton = Vue::boutonTexte($infosModule['icone'], 'Installer', Vue::BOUTON_TONAL);
        echo Vue::action(Page::GERER_STATION, $champs, $bouton, $detail);
    }
    ?>
</section>
