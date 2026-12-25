<?php
// The real defence of a colony, or what the last survey told of someone else's planet.
$analyse = null;
if($proprietaire){
    $defense = array('bouclier' => $planete->bouclier, 'canon' => $planete->canon, 'troupes' => $planete->troupes);
    $defenseAuSol = Assaut::compter(Combat::bataillonDefenseur($planete)['unites']);
    $garnison = Assaut::garnison($planete);
    $resteALaGarnison = array_sum(array_column($garnison, 'munitions'));
    $munitions = array('reste' => $resteALaGarnison, 'maximum' => $resteALaGarnison + Assaut::munitionsTirees($garnison));
}
else{
    $analyse = Analyse::derniere($Joueur->id, $planete->id);
    $defense = $analyse;
    $defenseAuSol = $analyse['sol'] ?? array();
}
$forcesAuSol = array();
foreach($defenseAuSol as $type => $nombre){
    $forcesAuSol[] = $nombre.' × '.Assaut::nomDe($type);
}
$terrain = Assaut::terrain($planete);
?>
<section class="panneau" id="defense" style="--accent:<?= htmlspecialchars($couleur) ?>">
    <h2 class="panneau__titre"><?= Icone::html(Icone::BOUCLIER) ?>Défense</h2>
    <?php if($defense === null){ ?>
    <p class="md3-secondary">Bouclier, canon, garnison, flotte en orbite, bâtiments et gouverneur : inconnus. Envoyez-y un vaisseau de reconnaissance pour relever la fiche complète.</p>
    <?php } else { ?>
    <?= Vue::jauge('Bouclier', $defense['bouclier'], max($planete->bouclierMax(), $defense['bouclier']), Icone::BOUCLIER, 'bouclier') ?>
    <?= Vue::jauge('Canon', $defense['canon'], max($planete->canonMax(), $defense['canon']), Icone::CANON, 'canon') ?>
    <?= Vue::jauge('Garnison', $defense['troupes'], max(Planete::troupesDeBase($planete->slot), $defense['troupes']), Icone::PERSOS, 'troupes') ?>
    <?php
    }
    if($proprietaire && $planete->troupes > 0){
    ?>
    <p><?= Vue::charge('Munitions de la garnison', $munitions) ?></p>
    <?php
    }
    if($analyse !== null){
        require 'inc/planeteAnalyse.php';
    }
    ?>
    <?php if(count($forcesAuSol) > 0){ ?>
    <p class="md3-secondary">Au sol : <?= implode(', ', $forcesAuSol) ?></p>
    <?php } ?>
    <?php if($terrain !== null){ ?>
    <p class="md3-secondary"><?= Assaut::TERRAINS[$terrain]['nom'] ?> : <?= Assaut::TERRAINS[$terrain]['effet'] ?></p>
    <?php } ?>
    <?php
    if($analyse !== null && !$Joueur->enTuto() && $planete->raisonInattaquable($Joueur) === null){
        $forces = Analyse::forces($analyse, $planete->id_camp);
        require 'inc/forces.php';
    }
    ?>
    <?php if($planete->habitants_camp !== null){ ?>
    <p class="md3-secondary">Habitants : <?= $planete->habitants ?> × combattants pour <?= Camp::libelle($planete->habitants_camp) ?></p>
    <?php } ?>
    <?php if($planete->gouverneur !== 0){ ?>
    <?= Vue::jaugeDeRevolte($planete) ?>
    <?php } elseif($planete->defense_maj !== null){ ?>
    <p class="md3-secondary">La défense se reconstitue : +<?= Vue::pourcent(Planete::REGENERATION_POURCENT_PAR_HEURE) ?> par heure.</p>
    <?php } ?>
    <?php
    if($proprietaire){
        require 'inc/planeteReparation.php';
    }
    ?>
</section>
