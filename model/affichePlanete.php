<?php
if(!empty($_GET['id_planete'])){
    $id_planete = (int) $_GET['id_planete'];
}
else{
    exit('id_planete needed');
}

$p = new Planete($id_planete);
if(!$p->systeme->estConnuDe($Joueur->id)){
    throw new UnexpectedValueException("Cette planète est inconnue.");
}
$campApparent = $p->campPour($Joueur);
$couleur = $campApparent === null ? Camp::SANS_CAMP_COULEUR : (new Camp($campApparent))->couleur;
$mesColonies = $p->gouverneur === $Joueur->id ? Planete::listeGouvernees($Joueur->id) : array();
$herosSurPlanete = Perso::herosParPlanete($Joueur);
?>
<?php if(count($mesColonies) > 0){ ?>
<div class="colonies">
<nav class="panneau mes-colonies" aria-label="Mes colonies">
    <h2 class="panneau__titre">Mes colonies</h2>
    <?php foreach($mesColonies as $ligneColonie){ $colonie = new Planete($ligneColonie->id); $revenuColonie = $colonie->revenuNet(); ?>
    <a class="colonie<?= $colonie->id === $p->id ? ' colonie--active' : '' ?>" href="?p=affichePlanete&id_planete=<?= $colonie->id ?>"<?= $colonie->id === $p->id ? ' aria-current="page"' : '' ?>>
        <?= Vue::avatarPlanete($colonie, isset($herosSurPlanete[$colonie->id]), Vue::AVATAR_PETIT) ?>
        <span class="colonie__nom"><?= htmlspecialchars($colonie->nom) ?></span>
        <span class="<?= $revenuColonie < 0 ? 'chiffres-cles__valeur--negatif' : 'chiffres-cles__valeur--positif' ?>"><?= sprintf('%+d', $revenuColonie) ?></span>
    </a>
    <?php } ?>
</nav>
<div class="colonies__detail">
<?php } ?>
<?= Vue::filAriane(array(array(PAGES_TITRES['carte'], '?p=carte&systeme='.$p->id_systeme), array($p->systeme->nom, '?p=afficheSysteme&id_systeme='.$p->id_systeme), array($p->nom, null))) ?>
<section class="panneau fiche-planete" style="--accent:<?= htmlspecialchars($couleur) ?>">
    <div class="fiche-planete__entete">
        <?= Vue::avatarPlanete($p, isset($herosSurPlanete[$p->id]), Vue::AVATAR_GRAND) ?>
        <div class="fiche-planete__infos">
            <div class="fiche-planete__titre">
                <h1 class="fiche__nom"><?= htmlspecialchars($p->nom) ?></h1>
                <p class="md3-secondary">Système <?= $p->systeme->getNom() ?></p>
            </div>
            <?php if($p->detruite){ ?>
            <div class="pastilles"><?= Vue::pastille(Carte::STATUT_DETRUITE, 'alerte') ?></div>
            <?php } else { ?>
            <p class="md3-secondary fiche__description"><?= htmlspecialchars(DescriptionPlanete::texte($p)) ?></p>
            <div class="pastilles">
                <?= Vue::pastille($p->slot.' '.__('emplacement', 'emplacements', $p->slot)) ?>
                <?php if($p->gouverneur === $Joueur->id){ echo Vue::pastille('Votre colonie', 'ok'); } ?>
                <?php if($p->gouverneur !== 0 && !$p->estDeguiseePour($Joueur) && (new Joueur($p->gouverneur))->estProtege()){ echo Vue::pastille('Sous protection', 'ok'); } ?>
                <?php if($p->sousBlocus()){ echo Vue::pastille('Sous blocus', 'alerte'); } ?>
                <?php if($p->zone !== null){ echo Vue::pastille(Bataille::ZONES[$p->zone]['nom']); } ?>
                <?php if($p->site !== null){ echo Vue::pastille(Planete::SITES[$p->site]); } ?>
            </div>
            <p>Gouverneur : <?= $p->gouverneur === 0 || $p->estDeguiseePour($Joueur) ? 'voir la fiche de défense' : $p->getGouverneurNom() ?></p>
            <?php } ?>
            <?php if($p->gouverneur === $Joueur->id){ $raisonRenommage = $p->raisonNonRenommable($Joueur); ?>
            <?php if($raisonRenommage !== null){ ?>
            <div class="actions-icones">
                <span class="infobulle-porteur" data-infobulle="<?= htmlspecialchars($raisonRenommage) ?>"><?= Vue::commandeIcone('renommer', 'Renommer la planète', 'md3-button--tonal', ' disabled') ?></span>
            </div>
            <?php } else { ?>
            <div data-bloc>
                <div class="actions-icones">
                    <?= Vue::basculeIcone('renommer', 'renommer', 'Renommer la planète', false, 'md3-button--tonal', ' data-tuto="'.Tuto::CLE_RENOMMER.'"') ?>
                </div>
                <div class="panneau-action" data-panneau="renommer" hidden>
                    <form class="systeme-details__corps" method="POST" action="?p=renommerPlanete">
                        <input type="hidden" name="planete" value="<?= $p->id ?>" />
                        <?= csrfField() ?>
                        <div class="ligne-jeu">
                            <input type="text" class="md3-text" name="nom" maxlength="<?= Planete::NOM_LONGUEUR_MAX ?>" value="<?= htmlspecialchars($p->nom) ?>" required aria-label="Nom de la planète" />
                            <?= Vue::boutonIcone('valider', 'Renommer la planète', false, 'md3-button--tonal', ' data-tuto="'.Tuto::CLE_RENOMMER_VALIDER.'"') ?>
                        </div>
                    </form>
                </div>
            </div>
            <?php } ?>
            <?php } ?>
        </div>
    </div>
    <?php if($p->zone !== null){ ?>
    <p class="md3-secondary"><?= Bataille::ZONES[$p->zone]['nom'] ?> : <?= Bataille::ZONES[$p->zone]['effet'] ?></p>
    <?php } ?>
    <?php if($p->bonus !== null){ ?>
    <div class="ligne-jeu__info">
        <?= Vue::visuel('bonus', $p->bonus, Bonus::CATALOGUE[$p->bonus]['icone']) ?>
        <p><strong>Bonus : <?= Bonus::libelle($p->bonus) ?>.</strong> <span class="md3-secondary"><?= htmlspecialchars(Bonus::description($p->bonus)) ?></span></p>
    </div>
    <?php } ?>
</section>

<?php
$proprietaire = $p->gouverneur === $Joueur->id;
$corruptionConnue = $p->corruption !== null && ($proprietaire || $p->corrupteur === $Joueur->id);
$analyse = $proprietaire ? null : Analyse::derniere($Joueur->id, $p->id);
if($proprietaire){
    $usineProduction = null;
    foreach(Batiment::CATALOGUE as $usine => $infosUsine){
        if($usineProduction === null && count(Vaisseau::typesDeLUsine($usine)) > 0 && $p->nombre($usine) > 0){
            $usineProduction = $usine;
        }
    }
?>
<nav class="onglets-fiche" aria-label="Sections de la planète">
    <a href="#defense">Défense</a>
    <?php if(!$Joueur->enTuto()){ ?><a href="#station">Station</a><?php } ?>
    <a href="#batiments">Bâtiments</a>
    <?php if($p->nombre(Batiment::ACADEMIE) > 0){ ?><a href="#academie">Académie</a><?php } ?>
    <?php if($p->nombre(Batiment::CENTRE_RECHERCHE) > 0){ ?><a href="#recherche">Recherche</a><?php } ?>
    <?php if($usineProduction !== null){ ?><a href="#usine-<?= $usineProduction ?>">Production</a><?php } ?>
</nav>
<?php
}
if(!$p->detruite){
?>
<section class="panneau" id="defense" style="--accent:<?= htmlspecialchars($couleur) ?>">
    <h2 class="panneau__titre"><?= Icone::html('bouclier') ?>Défense</h2>
    <?php if($proprietaire || $analyse !== null){ ?>
    <?php
    $bouclier = $proprietaire ? $p->bouclier : $analyse['bouclier'];
    $canon = $proprietaire ? $p->canon : $analyse['canon'];
    $troupes = $proprietaire ? $p->troupes : $analyse['troupes'];
    $flotteStationnee = $proprietaire ? array() : array_filter($analyse['flotte']);
    ?>
    <?= Vue::jauge('Bouclier', $bouclier, max($p->bouclierMax(), $bouclier), 'bouclier', 'bouclier') ?>
    <?= Vue::jauge('Canon', $canon, max($p->canonMax(), $canon), 'canon', 'canon') ?>
    <?= Vue::jauge('Garnison', $troupes, max(Planete::troupesDeBase($p->slot), $troupes), 'persos', 'troupes') ?>
    <?php if(!$proprietaire){ ?>
    <p class="md3-secondary"><?= $analyse['boucliers'] ?> <?= __('bouclier_planetaire', 'boucliers_planetaires', $analyse['boucliers']) ?> · <?= $analyse['canons'] ?> <?= __('canon_orbital', 'canons_orbitaux', $analyse['canons']) ?><?= ($analyse['station'] ?? 0) > 0 ? ' · station de niveau '.$analyse['station'] : '' ?></p>
    <?php } ?>
    <?php if(count($flotteStationnee) > 0){ ?>
    <p class="md3-secondary">Flotte en orbite :</p>
    <?= Vue::composition($flotteStationnee, $campApparent, $p->gouverneur === 0 ? Vaisseau::viesPleines($flotteStationnee) : array()) ?>
    <?php } ?>
    <?php if(!$proprietaire){ ?>
    <p class="md3-secondary"><?= $analyse['batiments'] ?> <?= __('batiment', 'batiments', $analyse['batiments']) ?> · gouverneur : <?= $analyse['gouverneur'] === null ? 'aucun' : 'en place ('.$analyse['gouverneur'].' '.__('etoile', 'etoiles', $analyse['gouverneur']).')' ?> · analysée le <?= htmlspecialchars($analyse['le']) ?></p>
    <?php } ?>
    <?php } else { ?>
    <p class="md3-secondary">Bouclier, canon, garnison, flotte en orbite, bâtiments et gouverneur : inconnus. Envoyez-y un vaisseau de reconnaissance pour relever la fiche complète.</p>
    <?php } ?>
    <?php
    $defenseAuSol = $proprietaire ? Assaut::compter(Combat::bataillonDefenseur($p)['unites']) : ($analyse['sol'] ?? array());
    $terrain = Assaut::terrain($p);
    ?>
    <?php if(count($defenseAuSol) > 0){ $forcesAuSol = array(); foreach($defenseAuSol as $typeAuSol => $nombreAuSol){ $forcesAuSol[] = $nombreAuSol.' × '.Assaut::nomDe($typeAuSol); } ?>
    <p class="md3-secondary">Au sol : <?= implode(', ', $forcesAuSol) ?></p>
    <?php } ?>
    <?php if($terrain !== null){ ?>
    <p class="md3-secondary"><?= Assaut::TERRAINS[$terrain]['nom'] ?> : <?= Assaut::TERRAINS[$terrain]['effet'] ?></p>
    <?php } ?>
    <?php
    if($analyse !== null && !$Joueur->enTuto() && $p->raisonInattaquable($Joueur) === null){
        $forces = Analyse::forces($analyse);
        require 'inc/forces.php';
    }
    ?>
    <?php if($p->habitants_camp !== null){ ?>
    <p class="md3-secondary">Habitants : <?= $p->habitants ?> × combattants pour <?= Camp::libelle($p->habitants_camp) ?></p>
    <?php } ?>
    <?php if($p->gouverneur !== 0){ ?>
    <?= Vue::jauge('Révolte', $p->perc_revolte, Planete::MAX_REVOLTE, 'revolte', 'revolte') ?>
    <?php } ?>
    <?php if($p->defense_maj !== null && $p->gouverneur === 0){ ?>
    <p class="md3-secondary">La défense se reconstitue : +<?= Planete::REGENERATION_POURCENT_PAR_HEURE ?>&nbsp;% par heure.</p>
    <?php } ?>
    <?php if($proprietaire && $p->reparation_defense_fin !== null){ ?>
    <p class="md3-secondary">Réparation de la défense : <span data-countdown="<?= htmlspecialchars($p->reparation_defense_fin) ?>"></span></p>
    <?php } elseif($proprietaire && $p->pointsDefenseManquants() > 0){ ?>
    <form class="action" method="POST" action="?p=reparerDefense">
        <input type="hidden" name="planete" value="<?= $p->id ?>" />
        <?= csrfField() ?>
        <?= Vue::boutonIcone('reparer', 'Réparer la défense', false, 'md3-button--tonal', ' data-tuto="reparer-defense"') ?>
        <span class="md3-secondary"><?= $p->pointsDefenseManquants() ?> points · <?= $p->pointsDefenseManquants() * Planete::REPARATION_DEFENSE_CREDITS_PAR_POINT ?>&nbsp;cr · <?= gmdate('H:i:s', $p->dureeReparationDefense()) ?></span>
    </form>
    <?php } ?>
</section>
<?php
}
$planete = $p;
require 'inc/armeUltime.php';
if(count(Operation::possibles($Joueur, $p)) > 0 || Combat::obstacleAuDebarquement($Joueur, $p) !== null){
?>
<section class="panneau">
    <h2 class="panneau__titre"><?= Icone::html('canon') ?>Opérations</h2>
    <div class="md3-actions">
        <?php require 'inc/operations.php'; ?>
    </div>
</section>
<?php
}
if($corruptionConnue){
    require 'inc/corruption.php';
}
if($proprietaire){
    if(!$Joueur->enTuto()){
        require 'inc/station.php';
    }
    require 'inc/planeteGestion.php';
}
if(count($mesColonies) > 0){
?>
</div>
</div>
<?php
}
