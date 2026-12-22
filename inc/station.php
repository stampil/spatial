<?php
$niveau = $planete->station_niveau;
$vieStation = Station::vieMax($niveau);
$pointsPerdus = Station::pointsPerdus($planete);
$prixReparation = $planete->prixLocal($Joueur, Station::prixReparation($planete));
$dureeReparation = gmdate('i:s', Commande::duree($Joueur, $planete, Commande::REPARATION));
$reparationCoque = Commande::enCours($Joueur, Commande::REPARATION, Station::COQUE, $planete);
?>
<section class="panneau" id="station">
    <h2 class="panneau__titre"><?= Icone::html('station') ?>Station spatiale<?= Vue::boutonRepli('station') ?></h2>
    <?php if($niveau > 0){ ?>
    <div class="pastilles">
        <?= Vue::pastille('Niveau '.$niveau, 'ok') ?>
        <?php foreach(Station::MODULES as $module => $infosModule){ if($planete->$module){ echo Vue::pastille($infosModule['nom']); } } ?>
    </div>
    <?= Vue::jauge('Coque', $vieStation - $planete->station_degats, $vieStation, 'station', 'bouclier') ?>
    <?php foreach(Vaisseau::COMBAT[Vaisseau::STATION]['points'] as $point){ $perdu = in_array($point, $pointsPerdus, true); if(!$perdu){ continue; } $reparation = Commande::enCours($Joueur, Commande::REPARATION, $point, $planete); ?>
    <?php if($reparation !== null){ ?>
    <?= Commande::progression($reparation, 'Réparation : '.Station::nomDePartie($point)) ?>
    <?php continue; } ?>
    <form class="action" method="POST" action="?p=gererStation">
        <input type="hidden" name="planete" value="<?= $planete->id ?>" />
        <input type="hidden" name="action" value="reparer" />
        <input type="hidden" name="cible" value="<?= $point ?>" />
        <?= csrfField() ?>
        <?= Vue::boutonIcone('reparer', 'Réparer : '.Bataille::POINTS[$point], false, 'md3-button--tonal') ?>
        <span class="md3-secondary"><?= ucfirst(Bataille::POINTS[$point]) ?> hors service · <?= $prixReparation ?>&nbsp;cr · <?= $dureeReparation ?></span>
    </form>
    <?php } ?>
    <?php if($reparationCoque !== null){ ?>
    <?= Commande::progression($reparationCoque, 'Réparation : '.Station::nomDePartie(Station::COQUE)) ?>
    <?php } elseif(count($pointsPerdus) === 0 && $planete->station_degats > 0){ ?>
    <form class="action" method="POST" action="?p=gererStation">
        <input type="hidden" name="planete" value="<?= $planete->id ?>" />
        <input type="hidden" name="action" value="reparer" />
        <?= csrfField() ?>
        <?= Vue::boutonIcone('reparer', 'Réparer la coque', false, 'md3-button--tonal') ?>
        <span class="md3-secondary">Coque · <?= $prixReparation ?>&nbsp;cr · <?= $dureeReparation ?></span>
    </form>
    <?php } ?>
    <?php } ?>
    <?php if($planete->station_fin !== null){ ?>
    <p>Niveau <?= $niveau + 1 ?> : <span data-countdown="<?= htmlspecialchars($planete->station_fin) ?>"></span></p>
    <?php } elseif($niveau < Station::NIVEAU_MAX){ ?>
    <form class="action" method="POST" action="?p=gererStation">
        <input type="hidden" name="planete" value="<?= $planete->id ?>" />
        <input type="hidden" name="action" value="ameliorer" />
        <?= csrfField() ?>
        <?= Vue::boutonIcone('construire', $niveau === 0 ? 'Construire la station' : 'Passer au niveau '.($niveau + 1)) ?>
        <?php
        $debloques = array();
        foreach(Station::NIVEAUX_REQUIS as $type => $requis){
            if($requis === $niveau + 1 && Vaisseau::estPermis($type, $Joueur->id_camp)){
                $debloques[] = Vaisseau::CATALOGUE[$type]['nom'];
            }
        }
        ?>
        <span class="md3-secondary">Niveau <?= $niveau + 1 ?> · <?= $planete->prixLocal($Joueur, Station::PRIX[$niveau + 1]) ?>&nbsp;cr · <?= gmdate('H:i:s', Station::duree($planete)) ?><?= count($debloques) > 0 ? ' · débloque : '.implode(', ', $debloques) : '' ?></span>
    </form>
    <?php } ?>
    <?php foreach(Station::MODULES as $module => $infosModule){ if($planete->$module || $niveau < $infosModule['niveau']){ continue; } $installation = Commande::enCours($Joueur, Commande::MODULE, $module, $planete); ?>
    <?php if($installation !== null){ ?>
    <?= Commande::progression($installation, $infosModule['nom']) ?>
    <?php continue; } ?>
    <form class="action" method="POST" action="?p=gererStation">
        <input type="hidden" name="planete" value="<?= $planete->id ?>" />
        <input type="hidden" name="action" value="module" />
        <input type="hidden" name="cible" value="<?= $module ?>" />
        <?= csrfField() ?>
        <?= Vue::boutonIcone($infosModule['icone'], 'Installer : '.$infosModule['nom'], false, 'md3-button--tonal') ?>
        <span class="md3-secondary"><?= $infosModule['nom'] ?> · <?= $planete->prixLocal($Joueur, $infosModule['prix']) ?>&nbsp;cr · <?= gmdate('i:s', Commande::duree($Joueur, $planete, Commande::MODULE)) ?> · <?= $infosModule['effet'] ?></span>
    </form>
    <?php } ?>
</section>
