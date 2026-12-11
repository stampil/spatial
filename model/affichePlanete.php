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
?>
<?php if(count($mesColonies) > 0){ ?>
<div class="colonies">
<nav class="panneau mes-colonies" aria-label="Mes colonies">
    <h2 class="panneau__titre">Mes colonies</h2>
    <?php foreach($mesColonies as $ligneColonie){ $colonie = new Planete($ligneColonie->id); $revenuColonie = $colonie->revenuNet(); ?>
    <a class="colonie<?= $colonie->id === $p->id ? ' colonie--active' : '' ?>" href="?p=affichePlanete&id_planete=<?= $colonie->id ?>"<?= $colonie->id === $p->id ? ' aria-current="page"' : '' ?>>
        <span class="avatar avatar--planete avatar--petit" style="background-image:url(<?= $colonie->cheminTexture() ?>)"></span>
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
        <div class="avatar avatar--planete avatar--planete-grand" style="background-image:url(<?= $p->cheminTexture() ?>)"></div>
        <div class="fiche-planete__infos">
            <div class="fiche-planete__titre">
                <h1 class="fiche__nom"><?= htmlspecialchars($p->nom) ?></h1>
                <p class="md3-secondary">Système <?= $p->systeme->getNom() ?></p>
            </div>
            <p class="md3-secondary fiche__description"><?= htmlspecialchars(DescriptionPlanete::texte($p)) ?></p>
            <div class="pastilles">
                <?= Vue::pastille($p->slot.' '.__('emplacement', 'emplacements', $p->slot)) ?>
                <?php if($p->gouverneur === $Joueur->id){ echo Vue::pastille('Votre colonie', 'ok'); } ?>
                <?php if($p->sousBlocus()){ echo Vue::pastille('Sous blocus', 'alerte'); } ?>
            </div>
            <p>Gouverneur : <?= $p->gouverneur === 0 || $p->estDeguiseePour($Joueur) ? 'voir la fiche de défense' : $p->getGouverneurNom() ?></p>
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
    <?php if($p->bonus !== null){ ?>
    <div class="ligne-jeu__info">
        <?= Vue::visuel('bonus', $p->bonus) ?>
        <p><strong>Bonus : <?= Bonus::libelle($p->bonus) ?>.</strong> <span class="md3-secondary"><?= htmlspecialchars(Bonus::description($p->bonus)) ?></span></p>
    </div>
    <?php } ?>
</section>

<?php
$proprietaire = $p->gouverneur === $Joueur->id;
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
    <a href="#batiments">Bâtiments</a>
    <?php if($p->nombre(Batiment::ACADEMIE) > 0){ ?><a href="#academie">Académie</a><?php } ?>
    <?php if($usineProduction !== null){ ?><a href="#usine-<?= $usineProduction ?>">Production</a><?php } ?>
</nav>
<?php
}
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
    <p class="md3-secondary"><?= $analyse['boucliers'] ?> <?= __('bouclier_planetaire', 'boucliers_planetaires', $analyse['boucliers']) ?> · <?= $analyse['canons'] ?> <?= __('canon_orbital', 'canons_orbitaux', $analyse['canons']) ?></p>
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
if($p->gouverneur !== $Joueur->id){
    $defenseActive = Combat::defenseActive($p);
    $troupes = Vaisseau::troupesEnBarge($p->id, $Joueur->id);
    $debarquement = $troupes > 0 && !$defenseActive;
    $bombardement = Combat::raisonPasDeBombardement($Joueur, $p) === null;
?>
<section class="panneau">
    <h2 class="panneau__titre"><?= Icone::html('canon') ?>Opérations</h2>
    <?php if(!$debarquement && !$bombardement){ ?>
    <p class="md3-secondary"><?= $defenseActive ? 'Le combat aérien se lance tout seul quand votre flotte arrive face à des vaisseaux ennemis. Une fois l\'orbite libre, bombardez la défense depuis ce panneau avec vos vaisseaux lourds et vos bombardiers, puis débarquez les troupes quand elle est tombée.' : 'Aucune opération possible : envoyez des vaisseaux sur cette planète depuis la carte.' ?></p>
    <?php } ?>
    <div class="md3-actions">
    <?php if($bombardement){ ?>
        <form class="action" method="POST" action="?p=combattre">
            <input type="hidden" name="planete" value="<?= $p->id ?>" />
            <input type="hidden" name="action" value="bombarder" />
            <?= csrfField() ?>
            <?= Vue::boutonIcone('bombardier', 'Bombarder', false, '', ' data-tuto="bombarder"') ?>
            <span class="md3-secondary">Frégate, capital et Restrictor frappent le canon, le Bombardier le bouclier. Le canon riposte à chaque frappe : <?= Combat::RIPOSTE_CANON_MULTIPLICATEUR ?> fois sa valeur en dégâts.</span>
        </form>
    <?php } ?>
    <?php if($debarquement){ ?>
        <form class="action" method="POST" action="?p=combattre">
            <input type="hidden" name="planete" value="<?= $p->id ?>" />
            <input type="hidden" name="action" value="debarquer" />
            <?= csrfField() ?>
            <?= Vue::boutonIcone('debarquement', 'Débarquer', false, '', ' data-tuto="'.Tuto::CLE_DEBARQUEMENT.'"') ?>
            <span class="md3-secondary"><?= $troupes ?> <?= __('troupe', 'troupes', $troupes) ?></span>
        </form>
    <?php } ?>
    </div>
</section>
<?php
}
else{
    $planete = $p;
    require 'inc/planeteGestion.php';
}
if(count($mesColonies) > 0){
?>
</div>
</div>
<?php
}
