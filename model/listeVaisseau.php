<h1 class="titre-vue"><?= Icone::html('fusee') ?>Flottes</h1>
<?php
$posees = Vaisseau::posees($Joueur->id);
$degatsMaximaux = Vaisseau::degatsMaximaux($Joueur->id);
$herosABord = Perso::herosParVaisseau($Joueur);
$enRoute = Vaisseau::enRoute($Joueur->id);
$flottes = Flotte::liste($Joueur->id);
$gouvernees = Planete::listeGouvernees($Joueur->id);

if(count($posees) === 0 && count($enRoute) === 0 && count($flottes) === 0){
?>
<p class="md3-secondary">Vous n'avez aucun vaisseau. Construisez une usine sur une planète que vous gouvernez pour en produire.</p>
<?php
}
?>
<div class="rangee rangee--flottes">
<?php
$nommes = Vaisseau::nommesAuRepos($Joueur->id);
foreach($flottes as $ligne){
    $flotte = new Flotte($ligne->id);
    $auRepos = $flotte->planeteAuRepos();
    $trajet = $flotte->enRoute();
?>
<section class="panneau">
    <h2 class="panneau__titre"><?= Icone::html('flotte') ?><?= htmlspecialchars($flotte->nom) ?><?= Vue::boutonRepli('flotte-'.$flotte->id) ?></h2>
    <?php if($auRepos === null){ echo Vue::composition($flotte->composition(), $Joueur->id_camp, Vaisseau::viesParType($flotte->vaisseaux())); } ?>
    <?php if($auRepos !== null){ $planete = new Planete($auRepos); $libres = Vaisseau::stockLibre($planete->id, $Joueur->id); ?>
    <p>Au repos sur <?= $planete->getNom() ?></p>
    <div data-bloc>
        <div class="actions-icones actions-icones--flotte">
            <?= Vue::lienTexte('?p=carte&ordre='.$planete->id.'&flotte='.$flotte->id, 'voyager', 'Voyager', '', ' data-tuto="voyager-flotte"') ?>
            <?php if(Combat::raisonPasDeBombardement($Joueur, $planete) === null){ ?>
            <form method="POST" action="?p=combattre">
                <input type="hidden" name="planete" value="<?= $planete->id ?>" />
                <input type="hidden" name="action" value="<?= Combat::ACTION_BOMBARDER ?>" />
                <?= csrfField() ?>
                <?= Vue::boutonTexte('bombardier', 'Bombarder', '', ' data-tuto="'.Combat::ACTION_BOMBARDER.'"') ?>
            </form>
            <?php } ?>
            <?php if(Combat::debarquementPossible($Joueur, $planete)){ ?>
            <form method="POST" action="?p=combattre">
                <input type="hidden" name="planete" value="<?= $planete->id ?>" />
                <input type="hidden" name="action" value="<?= Combat::ACTION_DEBARQUER ?>" />
                <?= csrfField() ?>
                <?= Vue::boutonTexte('debarquement', Combat::LIBELLE_DEBARQUER, '', ' data-tuto="'.Tuto::CLE_DEBARQUEMENT.'"') ?>
            </form>
            <?php } ?>
            <details class="menu-plus">
                <summary class="md3-button md3-button--tonal"><?= Icone::html('menu') ?><span>Plus</span></summary>
                <div class="menu-plus__liste" role="menu">
                    <?php $reparationEnMenu = true; require 'inc/reparation.php'; ?>
                    <?php $besoins = Vaisseau::besoinsRenflouement($Joueur, $flotte); if(count($besoins) > 0){ ?>
                    <form method="POST" action="?p=gererFlotte">
                        <input type="hidden" name="flotte" value="<?= $flotte->id ?>" />
                        <input type="hidden" name="action" value="renflouer" />
                        <?= csrfField() ?>
                        <?= Vue::entreeMenu('submit', 'renflouer', 'Renflouer la flotte ('.Vaisseau::coutRenflouement($Joueur, $besoins).ESPACE_INSECABLE.'cr)', ' data-tuto="renflouer"') ?>
                    </form>
                    <?php } ?>
                    <?= Vue::lienMenu('?p=carte&systeme='.$planete->id_systeme, 'carte', 'Voir sur la carte') ?>
                    <?= Vue::entreeMenu('button', 'ajouter', 'Modifier la flotte', ' data-bascule="composer" aria-expanded="false" data-tuto="'.Tuto::CLE_MODIFIER_FLOTTE.$flotte->id.'"') ?>
                    <?= Vue::entreeMenu('button', 'renommer', 'Renommer la flotte', ' data-bascule="renommer" aria-expanded="false"') ?>
                    <form method="POST" action="?p=gererFlotte">
                        <input type="hidden" name="flotte" value="<?= $flotte->id ?>" />
                        <input type="hidden" name="action" value="dissoudre" />
                        <?= csrfField() ?>
                        <?= Vue::entreeMenu('submit', 'dissoudre', 'Dissoudre la flotte') ?>
                    </form>
                </div>
            </details>
        </div>
        <div class="panneau-action" data-panneau="composer" hidden>
            <form class="systeme-details__corps" method="POST" action="?p=recomposerFlotte">
                <input type="hidden" name="flotte" value="<?= $flotte->id ?>" />
                <?= csrfField() ?>
                <?php
                $candidats = array();
                foreach($flotte->vaisseaux() as $membre){
                    array_push($candidats, array('vaisseau' => $membre, 'membre' => true));
                }
                foreach($nommes[$planete->id] ?? array() as $isole){
                    if(in_array($isole->type, Vaisseau::typesDeFlotte(), true)){
                        array_push($candidats, array('vaisseau' => $isole, 'membre' => false));
                    }
                }
                foreach($candidats as $candidat){
                ?>
                <label class="ligne-jeu">
                    <span class="ligne-jeu__info"><?= Vue::visuelVaisseau($candidat['vaisseau']->type, $Joueur->id_camp, array('vie' => Vaisseau::vie($candidat['vaisseau']), 'maximum' => Vaisseau::vieMax($candidat['vaisseau']->type))) ?><?= htmlspecialchars($candidat['vaisseau']->nom) ?></span>
                    <input type="checkbox" name="vaisseau[]" value="<?= $candidat['vaisseau']->id ?>" data-tuto="<?= Tuto::CLE_CASE_VAISSEAU.$candidat['vaisseau']->id ?>"<?= $candidat['membre'] ? ' checked data-tuto-decocher' : '' ?> />
                </label>
                <?php } ?>
                <div class="ligne-jeu">
                    <?= Vue::boutonIcone('valider', 'Valider la flotte', false, 'md3-button--tonal', ' data-tuto="'.Tuto::CLE_VALIDER_FLOTTE.$flotte->id.'"') ?>
                </div>
            </form>
        </div>
        <div class="panneau-action" data-panneau="renommer" hidden>
            <form class="systeme-details__corps" method="POST" action="?p=renommerFlotte">
                <input type="hidden" name="flotte" value="<?= $flotte->id ?>" />
                <?= csrfField() ?>
                <div class="ligne-jeu">
                    <input type="text" class="md3-text" name="nom" maxlength="<?= Flotte::NOM_LONGUEUR_MAX ?>" value="<?= htmlspecialchars($flotte->nom) ?>" required aria-label="Nom de la flotte" />
                    <?= Vue::boutonIcone('valider', 'Renommer la flotte', false, 'md3-button--tonal') ?>
                </div>
            </form>
        </div>
    </div>
    <?php
    $groupes = array();
    foreach($flotte->vaisseaux() as $ligneVaisseau){
        $groupes[$ligneVaisseau->type][] = $ligneVaisseau;
    }
    ?>
    <div class="vaisseaux-nommes">
    <?php foreach($groupes as $type => $membres){ ?>
    <?php if(count($membres) === 1){ $vaisseau = $membres[0]; $avecVoyage = false; $avecCase = false; require 'inc/vaisseauNomme.php'; } else { require 'inc/groupeVaisseaux.php'; } ?>
    <?php } ?>
    </div>
    <?php } elseif($trajet !== null){ ?>
    <?php $destination = new Planete($trajet->id_destination); ?>
    <p class="md3-secondary">De <?= (new Planete($trajet->id_planete))->getNom() ?> vers <?= $destination->systeme->estConnuDe($Joueur->id) ? $destination->getNom() : 'un secteur inconnu' ?></p>
    <?php if($trajet->depart !== null){ ?>
    <?= Vue::progression('Trajet', strtotime($trajet->arrivee) - time(), strtotime($trajet->arrivee) - strtotime($trajet->depart), 'fusee') ?>
    <?php } else { ?>
    <p>Arrivée dans <span data-countdown="<?= htmlspecialchars($trajet->arrivee) ?>"></span></p>
    <?php } ?>
    <?php } ?>
</section>
<?php } ?>

<?php
foreach(array_keys($posees) as $planeteId){
    $planete = new Planete($planeteId);
    $types = $posees[$planeteId];
    $libres = $types;
    $nommesPlanete = $nommes[$planete->id] ?? array();
    $creationPossible = count($nommesPlanete) >= Flotte::VAISSEAUX_MINIMUM;
?>
<section class="panneau" id="planete-<?= $planete->id ?>" data-minimum="<?= Flotte::VAISSEAUX_MINIMUM ?>">
    <div class="panneau__tete">
        <h2 class="panneau__titre"><?= Icone::html('flotte') ?><?= $planete->getNom() ?><?= Vue::boutonRepli('stock-'.$planete->id) ?></h2>
        <?php if($creationPossible){ ?>
        <div class="panneau__outils">
            <?= Vue::commandeIcone('creer_flotte', 'Créer une flotte', 'md3-button--tonal', ' data-flotte-creer data-tuto="creer-flotte"') ?>
            <?= Vue::boutonIcone('valider', 'Enregistrer la flotte', false, '', ' form="creation-flotte-'.$planete->id.'" data-flotte-enregistrer data-tuto="enregistrer-flotte" disabled') ?>
            <?= Vue::commandeIcone('fermer', 'Annuler', 'md3-button--tonal', ' data-flotte-annuler') ?>
        </div>
        <form id="creation-flotte-<?= $planete->id ?>" method="POST" action="?p=creerFlotte" hidden>
            <input type="hidden" name="planete" value="<?= $planete->id ?>" />
            <?= csrfField() ?>
        </form>
        <?php } ?>
    </div>
    <div class="actions-icones hors-creation">
        <?php $reparationEnMenu = false; require 'inc/reparation.php'; ?>
        <?php if(Combat::debarquementPossible($Joueur, $planete)){ ?>
        <form method="POST" action="?p=combattre">
            <input type="hidden" name="planete" value="<?= $planete->id ?>" />
            <input type="hidden" name="action" value="<?= Combat::ACTION_DEBARQUER ?>" />
            <?= csrfField() ?>
            <?= Vue::boutonTexte('debarquement', Combat::LIBELLE_DEBARQUER, '', ' data-tuto="'.Tuto::CLE_DEBARQUEMENT.'"') ?>
        </form>
        <?php } ?>
    </div>
    <?php if(($types[Vaisseau::TRANSPORT_PERSO] ?? 0) > 0){ ?>
    <?php
    $embarques = array();
    foreach(Perso::embarques($Joueur, $planete) as $ligneEmbarque){
        array_push($embarques, (new Perso($ligneEmbarque->id))->getNom());
    }
    ?>
    <p class="md3-secondary hors-creation">Persos embarqués (<?= count($embarques) ?>/<?= $types[Vaisseau::TRANSPORT_PERSO] * Vaisseau::CAPACITE_TRANSPORT_PERSO ?>) : <?= count($embarques) > 0 ? implode(', ', $embarques) : 'aucun' ?>. Ils partent avec le transport.</p>
    <?php } ?>
    <p class="hors-creation"><?= Vue::lienIcone('?p=carte&systeme='.$planete->id_systeme, 'carte', 'Voir sur la carte', false, 'md3-button--tonal') ?></p>
    <div class="vaisseaux-nommes">
    <?php foreach($nommesPlanete as $vaisseau){ $avecVoyage = true; $avecCase = $creationPossible; require 'inc/vaisseauNomme.php'; } ?>
    </div>
    <?php foreach($types as $type => $nombre){ if(Vaisseau::estNomme($type) || $type === Vaisseau::TROUPE){ continue; } ?>
    <?php $visuelPile = Vue::visuelVaisseau($type, $Joueur->id_camp, array('vie' => Vaisseau::vieMax($type) - $degatsMaximaux[$planete->id][$type], 'maximum' => Vaisseau::vieMax($type)), $nombre); ?>
    <div class="hors-creation" data-bloc>
    <?php if($type === Vaisseau::RECONNAISSANCE){ ?>
    <div class="ligne-jeu">
        <span class="ligne-jeu__info"><?= $visuelPile ?><?= Vaisseau::CATALOGUE[$type]['nom'] ?></span>
        <div class="actions-icones">
            <form method="POST" action="?p=deplacer">
                <input type="hidden" name="depart" value="<?= $planete->id ?>" />
                <input type="hidden" name="destination" value="<?= Vaisseau::DESTINATION_EXPLORATION ?>" />
                <input type="hidden" name="nombre[<?= Vaisseau::RECONNAISSANCE ?>]" value="1" />
                <?= csrfField() ?>
                <?= Vue::boutonIcone('chercher', 'Chercher', false, 'md3-button--tonal', ' data-tuto="chercher"') ?>
            </form>
            <?= Vue::lienIcone('?p=carte&ordre='.$planete->id.'&type='.$type, 'reconnaitre', 'Reconnaître', false, '', ' data-tuto="'.Tuto::CLE_VOYAGER.$type.'"') ?>
        </div>
    </div>
    <?php } else { $minimumVoyage = min($nombre, Tuto::voyageImpose($Joueur, $type) ?? 1); ?>
    <form class="ligne-jeu" method="GET" action="index.php">
        <input type="hidden" name="p" value="carte" />
        <input type="hidden" name="ordre" value="<?= $planete->id ?>" />
        <input type="hidden" name="type" value="<?= $type ?>" />
        <span class="ligne-jeu__info"><?= $visuelPile ?><?= Vaisseau::CATALOGUE[$type]['nom'] ?></span>
        <?php if($minimumVoyage < $nombre){ ?>
        <?= Vue::curseur('nombre', $minimumVoyage, $nombre, $minimumVoyage, 'Nombre à faire voyager : '.Vaisseau::CATALOGUE[$type]['nom']) ?>
        <?php } else { ?>
        <input type="hidden" name="nombre" value="<?= $nombre ?>" />
        <?php } ?>
        <div class="actions-icones">
            <?= Vue::boutonIcone('voyager', 'Voyager', false, '', ' data-tuto="'.Tuto::CLE_VOYAGER_VALIDER.$type.' '.Tuto::CLE_VOYAGER.$type.'"') ?>
        </div>
    </form>
    <?php } ?>
    </div>
    <?php } ?>
    <?php if(($types[Vaisseau::TROUPE] ?? 0) > 0){ ?>
    <p class="md3-secondary hors-creation"><?= Icone::html(Vaisseau::CATALOGUE[Vaisseau::TROUPE]['icone']) ?><?= Vaisseau::CATALOGUE[Vaisseau::TROUPE]['nom'] ?> × <?= $types[Vaisseau::TROUPE] ?></p>
    <?php } ?>
</section>
<?php } ?>

<?php if(count($enRoute) > 0){ ?>
<section class="panneau">
    <h2 class="panneau__titre"><?= Icone::html('route') ?>En route<?= Vue::boutonRepli('en-route') ?></h2>
    <?php foreach($enRoute as $ligne){ $destination = new Planete($ligne->id_destination); ?>
    <div class="ligne-jeu">
        <div>
            <strong><?= Vaisseau::CATALOGUE[$ligne->type]['nom'] ?></strong> × <?= $ligne->nombre ?><br>
            <span class="md3-secondary"><?= $ligne->exploration ? 'en expédition dans l\'inconnu depuis '.$destination->getNom().' (risque de ne pas revenir)' : 'de '.(new Planete($ligne->id_planete))->getNom().' vers '.($destination->systeme->estConnuDe($Joueur->id) ? $destination->getNom() : 'un secteur inconnu') ?></span>
            <?php if($ligne->exploration){ ?>
            <p class="recit" data-recit-exploration="<?= htmlspecialchars($ligne->issue_exploration) ?>" aria-hidden="true"></p>
            <?php } ?>
        </div>
        <?php if($ligne->depart !== null){ ?>
        <?= Vue::progression('Trajet', strtotime($ligne->arrivee) - time(), strtotime($ligne->arrivee) - strtotime($ligne->depart), Vaisseau::CATALOGUE[$ligne->type]['icone']) ?>
        <?php } else { ?>
        <span data-countdown="<?= htmlspecialchars($ligne->arrivee) ?>"></span>
        <?php } ?>
    </div>
    <?php } ?>
</section>
<?php } ?>

<?php
$productionsEnCours = array();
foreach($gouvernees as $ligne){
    foreach(Vaisseau::enFile($ligne->id) as $production){
        $production['planete'] = $ligne->nom;
        array_push($productionsEnCours, $production);
    }
}
if(count($productionsEnCours) > 0){
?>
<section class="panneau">
    <h2 class="panneau__titre"><?= Icone::html('usine_legere') ?>Production en cours<?= Vue::boutonRepli('production') ?></h2>
    <?php foreach($productionsEnCours as $production){ ?>
    <?= Vue::progression(Vaisseau::CATALOGUE[$production['type']]['nom'].' · '.$production['restants'].' '.__('restant', 'restants', $production['restants']).' · '.$production['planete'], strtotime($production['fin']) - time(), $production['duree'], Vaisseau::CATALOGUE[$production['type']]['icone']) ?>
    <?php } ?>
</section>
<?php } ?>
</div>
