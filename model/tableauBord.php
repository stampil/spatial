<h1 class="titre-vue"><?= Icone::html(Icone::QUARTIER) ?>Quartier général</h1>
<?php
if($Joueur->etape_tuto >= Tuto::ETAPE_USINE){
    $Camp = $Joueur->getCamp();
    $revenu = $Joueur->revenuDetaille();
    $herosSurPlanete = Perso::herosParPlanete($Joueur);
    $colonies = array();
    $systemes = array();
    foreach(Planete::listeGouvernees($Joueur->id) as $ligne){
        $colonie = new Planete($ligne->id);
        $colonies[] = $colonie;
        $systemes[$colonie->id_systeme] = true;
    }
    $force = 0;
    $vaisseaux = 0;
    $troupes = 0;
    foreach(Vaisseau::compositionDuJoueur($Joueur->id) as $type => $nombre){
        $force += $nombre * Vaisseau::CATALOGUE[$type]['force'];
        if($type === Vaisseau::TROUPE){
            $troupes += $nombre;
        }
        else{
            $vaisseaux += $nombre;
        }
    }
    $enRoute = Vaisseau::enRoute($Joueur->id);
    $flottesEnRoute = array();
    foreach(Flotte::liste($Joueur->id) as $ligne){
        $flotte = new Flotte($ligne->id);
        $trajet = $flotte->enRoute();
        if($trajet !== null && $trajet->depart !== null){
            $flottesEnRoute[] = array('flotte' => $flotte, 'trajet' => $trajet);
        }
    }
?>
<div class="chiffres-cles">
    <div class="panneau">
        <span class="chiffres-cles__titre">Revenu net</span>
        <span class="chiffres-cles__valeur<?= $revenu['net'] < 0 ? ' chiffres-cles__valeur--negatif' : ' chiffres-cles__valeur--positif' ?>"><?= sprintf('%+d', $revenu['net']) ?> cr/h</span>
        <span class="md3-secondary">Fermes <?= sprintf('%+d', $revenu['fermes']) ?> · base <?= sprintf('%+d', $revenu['base']) ?> · maintenance −<?= $revenu['maintenance'] ?><?= $revenu['blocus'] > 0 ? ' · blocus −'.$revenu['blocus'] : '' ?><?= $revenu['vol'] > 0 ? ' · contrebande et corruption ennemies −'.$revenu['vol'] : '' ?><?= $revenu['contrebande'] > 0 ? ' · contrebande '.sprintf('%+d', $revenu['contrebande']) : '' ?><?= $revenu['routes'] > 0 ? ' · routes commerciales '.sprintf('%+d', $revenu['routes']) : '' ?><?= $revenu['corruption'] > 0 ? ' · corruption '.sprintf('%+d', $revenu['corruption']) : '' ?><?= $revenu['bonus'] > 0 ? ' · bonus '.sprintf('%+d', $revenu['bonus']) : '' ?></span>
    </div>
    <div class="panneau">
        <span class="chiffres-cles__titre">Colonies</span>
        <span class="chiffres-cles__valeur"><?= count($colonies) ?></span>
        <span class="md3-secondary">dans <?= count($systemes) ?> <?= __('systeme', 'systemes', count($systemes)) ?></span>
    </div>
    <div class="panneau">
        <span class="chiffres-cles__titre">Force de frappe</span>
        <span class="chiffres-cles__valeur"><?= $force ?></span>
        <span class="md3-secondary"><?= $vaisseaux ?> <?= __('vaisseau', 'vaisseaux', $vaisseaux) ?> · <?= $troupes ?> <?= __('troupe', 'troupes', $troupes) ?></span>
    </div>
    <?php if(!$Joueur->enTuto()){ ?>
    <div class="panneau">
        <span class="chiffres-cles__titre">Unités</span>
        <span class="chiffres-cles__valeur"><?= Effectif::occupe($Joueur) ?>&nbsp;/&nbsp;<?= Effectif::maximum($Joueur) ?></span>
    </div>
    <?php } ?>
</div>
<?php require 'inc/mission.php'; ?>

<div class="rangee">
    <section class="panneau rangee__large">
        <h2 class="panneau__titre"><?= Icone::html(Icone::PLANETES) ?>Colonies</h2>
        <div class="defilant">
            <table class="tableau">
                <thead><tr><th>Planète</th><th>Revenu</th><th>Emplacements</th><th>Défense</th><th>En cours</th></tr></thead>
                <tbody>
                <?php foreach($colonies as $colonie){ ?>
                    <?php
                    $defenses = array();
                    foreach(array(Batiment::BOUCLIER_PLANETAIRE, Batiment::CANON_ORBITAL) as $structure){
                        if($colonie->nombre($structure) > 0){
                            $defenses[] = Batiment::CATALOGUE[$structure]['court'];
                        }
                    }
                    $productions = Vaisseau::enProduction($colonie->id);
                    $constructions = $colonie->constructionsEnCours();
                    $revenuColonie = $colonie->revenuNet();
                    ?>
                    <tr>
                        <td><a class="tableau__planete" href="<?= Page::planete($colonie->id) ?>"><?= Vue::avatarPlanete($colonie, isset($herosSurPlanete[$colonie->id]), Vue::AVATAR_PETIT) ?><?= htmlspecialchars($colonie->nom) ?></a></td>
                        <td class="<?= $revenuColonie < 0 ? 'chiffres-cles__valeur--negatif' : 'chiffres-cles__valeur--positif' ?>"><?= sprintf('%+d', $revenuColonie) ?></td>
                        <td><?= $colonie->batimentsTotal() ?> / <?= $colonie->slot ?></td>
                        <td><?= count($defenses) === 0 ? '—' : implode(' · ', $defenses) ?></td>
                        <td>
                        <?php if(count($productions) > 0){ ?>
                            <?= Vaisseau::CATALOGUE[$productions[0]->type]['nom'] ?> · <span data-countdown="<?= htmlspecialchars($productions[0]->fin) ?>"></span>
                        <?php } elseif(count($constructions) > 0){ ?>
                            <?= Batiment::CATALOGUE[$constructions[0]->batiment]['nom'] ?> · <span data-countdown="<?= htmlspecialchars($constructions[0]->fin) ?>"></span>
                        <?php } else { ?>
                            <span class="md3-secondary">Rien</span>
                        <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="panneau">
        <h2 class="panneau__titre"><?= Icone::html(Icone::FUSEE) ?>En route</h2>
        <?php if(count($enRoute) === 0 && count($flottesEnRoute) === 0){ ?>
        <p class="md3-secondary">Aucun vaisseau en route.</p>
        <?php } ?>
        <?php foreach($flottesEnRoute as $element){ $destination = new Planete($element['trajet']->id_destination); ?>
        <?= Vue::progression($element['flotte']->nom.' → '.($destination->systeme->estConnuDe($Joueur->id) ? $destination->nom : 'secteur inconnu'), strtotime($element['trajet']->arrivee) - time(), strtotime($element['trajet']->arrivee) - strtotime($element['trajet']->depart), 'flotte') ?>
        <?php } ?>
        <?php foreach($enRoute as $ligne){ if($ligne->depart === null){ continue; } $destination = new Planete($ligne->id_destination); ?>
        <?= Vue::progression($ligne->nombre.' × '.Vaisseau::CATALOGUE[$ligne->type]['nom'].' → '.($ligne->exploration ? 'exploration' : ($destination->systeme->estConnuDe($Joueur->id) ? $destination->nom : 'secteur inconnu')), strtotime($ligne->arrivee) - time(), strtotime($ligne->arrivee) - strtotime($ligne->depart), Vaisseau::CATALOGUE[$ligne->type]['icone']) ?>
        <?php } ?>
        <a href="<?= Page::lien(Page::FLOTTES) ?>">Toutes les flottes</a>
    </section>

    <?php $corrompues = Corruption::corrompues($Joueur); if(count($corrompues) > 0){ ?>
    <section class="panneau">
        <h2 class="panneau__titre"><?= Icone::html(Icone::CORROMPRE) ?>Corruption</h2>
        <?php foreach($corrompues as $ligne){ $corrompue = new Planete((int) $ligne->id); ?>
        <p><?= $corrompue->getNom() ?> · <?= Corruption::nom($corrompue->corruption) ?><?= Corruption::part($corrompue) > 0 ? ' · +'.Corruption::part($corrompue).ESPACE_INSECABLE.'cr/h' : '' ?></p>
        <?php } ?>
    </section>
    <?php } ?>

    <section class="panneau">
        <h2 class="panneau__titre"><?= Icone::html(Icone::JOURNAL) ?>Journal<?= Vue::boutonRepli('tableau-journal') ?></h2>
        <?php $evenements = Journal::depuisHier($Joueur->id); ?>
        <?php if(count($evenements) === 0){ ?>
        <p class="md3-secondary">Rien à signaler depuis hier.</p>
        <?php } ?>
        <ul class="journal">
            <?php foreach($evenements as $evenement){ ?>
            <li><span class="journal__date"><?= htmlspecialchars($evenement->creato) ?></span><?= htmlspecialchars($evenement->message) ?></li>
            <?php } ?>
        </ul>
        <a href="<?= Page::lien(Page::JOURNAL) ?>">Tout le journal</a>
    </section>

    <section class="panneau" style="--accent:<?= htmlspecialchars($Camp->couleur) ?>">
        <?= Vue::banniereCamp($Camp->id) ?>
        <div class="fiche__tete">
            <?= Vue::emblemeCamp($Camp->id, 48) ?>
            <h2 class="fiche__nom" style="--accent:<?= htmlspecialchars($Camp->couleur) ?>"><?= htmlspecialchars($Camp->nom) ?></h2>
        </div>
        <p class="md3-secondary"><?= htmlspecialchars($Camp->histoire) ?></p>
        <p><strong>Avantage :</strong> <?= htmlspecialchars($Camp->avantage()) ?></p>
        <a href="<?= Page::lien(Page::CAMPS) ?>">Voir les camps</a>
    </section>
</div>
<?php
}
else{
?>
<section class="panneau">
    <p>Prenez contact avec votre premier personnage pour commencer la partie.</p>
    <?= Vue::lienIcone('?p=listePerso', 'persos', 'Voir mes persos') ?>
</section>
<?php
}
