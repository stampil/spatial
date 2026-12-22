<?php
if(!empty($_GET['id'])){
    $id = (int) $_GET['id'];
}
else{
    exit('id needed');
}

$o = new Perso($id);
$couleur = (new Camp($o->joueur->id_camp))->couleur;
$etat = Perso::ETATS[$o->etat()];
?>

<section class="panneau" style="--accent:<?= htmlspecialchars($couleur) ?>">
    <div class="fiche__tete">
        <div class="avatar" style="--accent:<?= htmlspecialchars($couleur) ?>"><?= $o->visuel() ?></div>
        <div>
            <h1 class="fiche__nom"><?= htmlspecialchars($o->nom) ?></h1>
            <div class="pastilles">
                <?= Vue::pastille($o->getRole()) ?>
                <?= Vue::pastille($etat['libelle'], $etat['variante']) ?>
            </div>
        </div>
    </div>
    <?php if($o->polyvalent()){ ?>
    <?= Vue::etoiles('Force', $o->FO, Perso::MAX_STARS, 'force') ?>
    <?= Vue::etoiles('Endurance', $o->PV, Perso::MAX_STARS, 'endurance') ?>
    <?= Vue::etoiles('Diplomatie', $o->diplomatie, Perso::MAX_STARS, 'diplomatie') ?>
    <?php } ?>
    <?php if($o->heros !== null){ $infosHeros = Heros::infos($o->heros); ?>
    <p><?= $infosHeros['effet'] ?></p>
    <p><strong><?= $infosHeros['pouvoir'] ?></strong> : <?= $infosHeros['action'] ?></p>
    <?php } elseif(isset(Perso::ROLES[$o->role]['effet'])){ ?>
    <p><?= Perso::ROLES[$o->role]['effet'] ?></p>
    <?php } ?>
</section>

<section class="panneau">
    <h2 class="panneau__titre"><?= Icone::html('info') ?>Statut</h2>
<?php
if($o->fin_mort !== null){
?>
<p>Tué : réapparaît dans <span data-countdown="<?= htmlspecialchars($o->fin_mort) ?>"></span></p>
<?php
}
elseif($o->isImprisoned()){
?>
<p>Emprisonné : fin de peine dans <span data-countdown="<?= htmlspecialchars($o->fin_peine) ?>"></span> · évasion <?= $o->chanceEvasion() ?>&nbsp;% par heure</p>
<?php
}
elseif($o->arrivee !== null){
    $destination = new Planete($o->id_destination);
?>
<p>En voyage vers <?= $destination->systeme->estConnuDe($Joueur->id) ? $destination->getNom() : 'un secteur inconnu' ?> : arrivée dans <span data-countdown="<?= htmlspecialchars($o->arrivee) ?>"></span></p>
<?php
}
elseif($o->embarque && $o->id_vaisseau !== null){
?>
<p>À bord de <?= htmlspecialchars(Vaisseau::ligne($o->id_vaisseau)->nom) ?></p>
<?php
}
elseif($o->embarque){
?>
<p>Embarqué sur <?= $o->sur_planete->getNom() ?> : il partira avec le prochain transport personnel.</p>
<?php
}
elseif($o->action_diplomatie !== null){
?>
<p><?= Perso::LIBELLES_FIN_ACTION[$o->action_diplomatie] ?> : <span data-countdown="<?= htmlspecialchars($o->fin_diplomatie) ?>"></span></p>
<?php if(isset(Perso::RECITS_MISSION[$o->action_diplomatie])){ ?>
<p class="recit" data-recit-mission="<?= Perso::RECITS_MISSION[$o->action_diplomatie] ?>" data-recit-nom="<?= htmlspecialchars($o->nom) ?>"<?= $o->diplomatie_reussie ? ' data-recit-reussi' : '' ?> aria-hidden="true"></p>
<?php } else { ?>
<p class="recit" data-recit-diplomatie="<?= htmlspecialchars($o->nom) ?>"<?= $o->diplomatie_reussie ? ' data-recit-reussi' : '' ?> aria-hidden="true"></p>
<?php } ?>
<?php
}
else{
?>
<p>Libre<?= $o->sur_planete !== null ? ' sur '.$o->sur_planete->getNom() : '' ?></p>
<?php
}
?>
</section>

<section class="panneau" id="actions">
    <h2 class="panneau__titre"><?= Icone::html('actions') ?>Actions</h2>
<?php
if($o->canAct()){
    $planete = $o->sur_planete;
    $lieu = new Planete($planete->id);
    $actions = 0;
    if($o->peut(Perso::ROLE_ASSASSIN)){
        if($lieu->pnj_endurance !== null){
            $actions++;
?>
<form class="action" method="POST" action="?p=assassinerGouverneur">
    <input type="hidden" name="perso" value="<?= $o->id ?>" />
    <?= csrfField() ?>
    <?= Vue::boutonIcone('assassin', 'Assassiner', false, '', ' data-tuto="assassin"') ?>
    <span class="md3-secondary">Gouverneur de <?= htmlspecialchars($lieu->nom) ?> (<?= $lieu->pnj_endurance ?> <?= __('etoile', 'etoiles', $lieu->pnj_endurance) ?>) · réussite <?= $o->chanceAssassinatGouverneur($lieu) ?>&nbsp;%, orbite gardée : −<?= $lieu->penaliteOrbite() ?>&nbsp;%</span>
</form>
<?php
        }
        foreach(Perso::ennemis($Joueur, $planete) as $ligneCible){
            $cible = new Perso($ligneCible->id);
            $actions++;
?>
<form class="action" method="POST" action="?p=assassiner">
    <input type="hidden" name="perso" value="<?= $o->id ?>" />
    <input type="hidden" name="cible" value="<?= $cible->id ?>" />
    <?= csrfField() ?>
    <?= Vue::boutonIcone('assassin', 'Assassiner') ?>
    <span class="md3-secondary"><?= $cible->getNom() ?> de <?= htmlspecialchars($cible->joueur->nom) ?> (chance de réussite <?= $o->chanceAssassinat($cible) ?>&nbsp;%, en cas d'échec : prison ou mort)</span>
</form>
<?php
        }
    }
    if($o->peut(Perso::ROLE_SABOTEUR) && $lieu->raisonInattaquable($Joueur) === null){
        if($lieu->bouclier > 0){
            $actions++;
?>
<form class="action" method="POST" action="?p=saboterBouclier">
    <input type="hidden" name="perso" value="<?= $o->id ?>" />
    <?= csrfField() ?>
    <?= Vue::boutonIcone('bouclier', 'Saboter le bouclier', false, '', ' data-tuto="saboter-bouclier"') ?>
    <span class="md3-secondary">Bouclier <?= $lieu->bouclier ?> · <?= Tools::dureeLisible(Perso::dureeSabotageBouclier()) ?> · réussite <?= $o->chanceSabotageBouclier($lieu) ?>&nbsp;%, échec : capture</span>
</form>
<?php
        }
        foreach(Batiment::CATALOGUE as $batiment => $infosBatiment){
            if($lieu->nombre($batiment) === 0){
                continue;
            }
            $actions++;
?>
<form class="action" method="POST" action="?p=saboter">
    <input type="hidden" name="perso" value="<?= $o->id ?>" />
    <input type="hidden" name="batiment" value="<?= $batiment ?>" />
    <?= csrfField() ?>
    <?= Vue::boutonIcone('saboter', 'Saboter', false, '', ' data-tuto="saboter"') ?>
    <span class="md3-secondary"><?= htmlspecialchars($infosBatiment['nom'].' × '.$lieu->nombre($batiment)) ?> · réussite <?= $o->chanceSabotage($lieu) ?>&nbsp;%</span>
</form>
<?php
        }
    }
    if($o->peut(Perso::ROLE_INFILTRATEUR) && Technologie::vole($Joueur) && $Joueur->palier < Technologie::PALIER_MAX && $o->volPossible($lieu)){
        $actions++;
?>
<form class="action" method="POST" action="?p=voler">
    <input type="hidden" name="perso" value="<?= $o->id ?>" />
    <?= csrfField() ?>
    <?= Vue::boutonIcone('voler', 'Voler le palier '.($Joueur->palier + 1), false, '', ' data-tuto="'.Tuto::CLE_VOLER.'"') ?>
    <span class="md3-secondary">Palier <?= $Joueur->palier + 1 ?> · réussite <?= $o->chanceVol($lieu) ?>&nbsp;%, échec : prison ou mort</span>
</form>
<?php
    }
    if($o->peutChasser()){
        if($Joueur->tuto_agent === $lieu->id){
            $actions++;
?>
<form class="action" method="POST" action="?p=capturer">
    <input type="hidden" name="perso" value="<?= $o->id ?>" />
    <input type="hidden" name="cible" value="<?= Perso::CIBLE_AGENT ?>" />
    <?= csrfField() ?>
    <?= Vue::boutonIcone('capturer', 'Capturer', false, '', ' data-tuto="'.Tuto::CLE_CAPTURER.'"') ?>
    <span class="md3-secondary">Infiltrateur ennemi · prime <?= Perso::ROLES[Perso::ROLE_INFILTRATEUR]['prix'] ?>&nbsp;cr</span>
</form>
<?php
        }
        foreach(Perso::ennemis($Joueur, $planete) as $ligneCible){
            $cible = new Perso($ligneCible->id);
            if($cible->isImprisoned()){
                continue;
            }
            $actions++;
?>
<form class="action" method="POST" action="?p=capturer">
    <input type="hidden" name="perso" value="<?= $o->id ?>" />
    <input type="hidden" name="cible" value="<?= $cible->id ?>" />
    <?= csrfField() ?>
    <?= Vue::boutonIcone('capturer', 'Capturer') ?>
    <span class="md3-secondary"><?= $cible->getNom() ?> de <?= htmlspecialchars($cible->joueur->nom) ?> · prime <?= Perso::primeDe($cible) ?>&nbsp;cr, capture sûre</span>
</form>
<?php
        }
    }
    if($o->peut(Perso::ROLE_CORRUPTEUR)){
        foreach(Corruption::possibles($Joueur, $lieu) as $genre){
            $infosGenre = Corruption::CATALOGUE[$genre];
            $ouverte = Corruption::estOuverte($Joueur, $genre);
            $actions++;
?>
<form class="action" method="POST" action="?p=corrompre">
    <input type="hidden" name="perso" value="<?= $o->id ?>" />
    <input type="hidden" name="genre" value="<?= $genre ?>" />
    <?= csrfField() ?>
    <?= Vue::boutonIcone('corrompre', $infosGenre['nom'], false, '', $ouverte ? '' : ' disabled') ?>
    <span class="md3-secondary"><?= $infosGenre['nom'] ?> · <?= $infosGenre['effet'] ?> <?= $infosGenre['prix'] ?>&nbsp;cr · <?= $ouverte ? 'réussite '.$o->chanceCorruption($lieu).ESPACE_INSECABLE.'%' : 'requiert : '.Corruption::nom($infosGenre['requiert']) ?></span>
</form>
<?php
        }
    }
    if($o->peutGuerir($lieu)){
        $actions++;
?>
<form class="action" method="POST" action="?p=guerir">
    <input type="hidden" name="perso" value="<?= $o->id ?>" />
    <?= csrfField() ?>
    <?= Vue::boutonIcone('guerir', 'Chasser la corruption') ?>
    <span class="md3-secondary"><?= Corruption::nom($lieu->corruption) ?> · <?= Corruption::PRIX_GUERISON ?>&nbsp;cr</span>
</form>
<?php
    }
    if($o->peut(Perso::ROLE_DIPLOMATE) && $planete->gouverneur === 0 && !$planete->detruite){
        $actions++;
?>
<form class="action" method="POST" action="?p=faireDiplomatie">
    <input type="hidden" name="perso" value="<?= $o->id ?>" />
    <input type="hidden" name="action" value="<?= Perso::ACTION_CONQUETE ?>" />
    <?= csrfField() ?>
    <?= Vue::boutonIcone('negocier', 'Faire de la diplomatie', false, '', ' data-tuto="negocier"') ?>
    <span class="md3-secondary">sur <?= $planete->getNom() ?></span>
</form>
<?php
    }
    elseif($o->peut(Perso::ROLE_DIPLOMATE) && $planete->gouverneur === $Joueur->id && $planete->perc_revolte > 0){
        $actions++;
?>
<form class="action" method="POST" action="?p=faireDiplomatie">
    <input type="hidden" name="perso" value="<?= $o->id ?>" />
    <input type="hidden" name="action" value="<?= Perso::ACTION_APAISER ?>" />
    <?= csrfField() ?>
    <?= Vue::boutonIcone('apaiser', 'Apaiser la révolte', false, 'md3-button--tonal') ?>
    <span class="md3-secondary">sur <?= $planete->getNom() ?></span>
</form>
<?php
    }
    if($actions === 0){
?>
Aucune action possible sur <?= $planete->getNom() ?>.
<?php
    }
    if(Perso::placesLibres($Joueur, $planete) > 0){
?>
<form class="action" method="POST" action="?p=embarquerPerso">
    <input type="hidden" name="perso" value="<?= $o->id ?>" />
    <input type="hidden" name="action" value="embarquer" />
    <?= csrfField() ?>
    <?= Vue::boutonIcone('embarquer', 'Monter dans un transport', false, 'md3-button--tonal md3-button--plus', ' data-tuto="embarquer"') ?>
    <span class="md3-secondary">sur <?= $planete->getNom() ?></span>
</form>
<?php
    }
    if(in_array($o->role, Perso::ROLES_A_BORD, true)){
        foreach(Vaisseau::porteursDePersos($planete->id, $Joueur->id) as $porteur){
?>
<form class="action" method="POST" action="?p=embarquerPerso">
    <input type="hidden" name="perso" value="<?= $o->id ?>" />
    <input type="hidden" name="action" value="<?= Perso::ACTION_MONTER_A_BORD ?>" />
    <input type="hidden" name="vaisseau" value="<?= $porteur->id ?>" />
    <?= csrfField() ?>
    <?= Vue::boutonIcone('embarquer', 'Monter à bord', false, 'md3-button--tonal md3-button--plus', ' data-tuto="'.Tuto::CLE_MONTER.$porteur->type.'"') ?>
    <span class="md3-secondary"><?= htmlspecialchars($porteur->nom) ?></span>
</form>
<?php
        }
    }
}
elseif($o->embarque && ($o->id_vaisseau === null || Vaisseau::ligne($o->id_vaisseau)->arrivee === null)){
?>
<form method="POST" action="?p=embarquerPerso">
    <input type="hidden" name="perso" value="<?= $o->id ?>" />
    <input type="hidden" name="action" value="descendre" />
    <?= csrfField() ?>
    <?= Vue::boutonIcone('decharger', $o->id_vaisseau === null ? 'Descendre du transport' : 'Descendre du vaisseau', false, 'md3-button--tonal md3-button--moins') ?>
</form>
<?php
}
else{
?>
<p class="md3-secondary">Aucune action possible pour l'instant.</p>
<?php
}
?>
</section>
