<?php
$planete = new Planete($auRepos);
$libres = Vaisseau::stockLibre($planete->id, $Joueur->id);
$besoins = Vaisseau::besoinsRenflouement($Joueur, $flotte);
$lienDuVoyage = Page::lien(Page::CARTE, array('ordre' => $planete->id, 'flotte' => $flotte->id));
$membresParType = array();
foreach($flotte->vaisseaux() as $membre){
    $membresParType[$membre->type][] = $membre;
}
?>
<p>Au repos sur <?= $planete->getNom() ?></p>
<div data-bloc>
    <div class="actions-icones actions-icones--flotte">
        <?= Vue::lienTexte($lienDuVoyage, Icone::VOYAGER, 'Voyager', '', Tuto::cible(Tuto::CLE_VOYAGER_FLOTTE)) ?>
        <?php require 'inc/operations.php'; ?>
        <?php if(!$Joueur->enTuto()){ ?>
        <?= Vue::basculeTexte('transferer', Icone::EMBARQUER, 'Transférer') ?>
        <?php } ?>
        <details class="menu-plus">
            <summary class="md3-button md3-button--tonal"><?= Icone::html(Icone::MENU) ?><span>Plus</span></summary>
            <div class="menu-plus__liste" role="menu">
                <?php
                $reparationEnMenu = true;
                require 'inc/reparation.php';
                if(count($besoins) > 0){
                    $libelleRenflouement = 'Renflouer la flotte ('.Vaisseau::coutRenflouement($Joueur, $besoins).ESPACE_INSECABLE.'cr)';
                ?>
                <?= Vue::formulaire(Page::GERER_FLOTTE, array('flotte' => $flotte->id, 'action' => Flotte::ACTION_RENFLOUER), '') ?>
                    <?= Vue::entreeMenu('submit', Icone::RENFLOUER, $libelleRenflouement, Tuto::cible(Tuto::CLE_RENFLOUER)) ?>
                </form>
                <?php } ?>
                <?= Vue::lienMenu(Page::lien(Page::CARTE, array('systeme' => $planete->id_systeme)), Icone::CARTE, 'Voir sur la carte') ?>
                <?= Vue::entreeMenu('button', Icone::AJOUTER, 'Modifier la flotte', ' data-bascule="composer" aria-expanded="false"'.Tuto::cible(Tuto::CLE_MODIFIER_FLOTTE.$flotte->id)) ?>
                <?= Vue::entreeMenu('button', Icone::RENOMMER, 'Renommer la flotte', ' data-bascule="'.Vue::PANNEAU_RENOMMER.'" aria-expanded="false"') ?>
                <?= Vue::formulaire(Page::GERER_FLOTTE, array('flotte' => $flotte->id, 'action' => Flotte::ACTION_DISSOUDRE), '') ?>
                    <?= Vue::entreeMenu('submit', Icone::DISSOUDRE, 'Dissoudre la flotte') ?>
                </form>
            </div>
        </details>
    </div>
    <?php if(!$Joueur->enTuto()){ ?>
    <div class="panneau-action" data-panneau="transferer" hidden>
        <?php require 'inc/transfererFlotte.php'; ?>
    </div>
    <?php } ?>
    <div class="panneau-action" data-panneau="composer" hidden>
        <?php require 'inc/composerFlotte.php'; ?>
    </div>
    <?= Vue::panneauRenommer(Page::RENOMMER_FLOTTE, array('flotte' => $flotte->id), $flotte->nom, Flotte::NOM_LONGUEUR_MAX, 'Nom de la flotte', 'Renommer la flotte') ?>
</div>
<div data-rubriques="flotte">
<?php
$soute = $flotte->soute();
$passagers = Perso::aBordDeLaFlotte($flotte->id);
echo Vue::onglets(array(
    Flotte::RUBRIQUE_VAISSEAUX => 'Vaisseaux '.array_sum($flotte->composition()),
    Flotte::RUBRIQUE_CHASSEURS => 'Chasseurs '.array_sum($soute[Flotte::RUBRIQUE_CHASSEURS]),
    Flotte::RUBRIQUE_TROUPES => 'Troupes '.array_sum($soute[Flotte::RUBRIQUE_TROUPES]),
    Flotte::RUBRIQUE_PERSOS => 'Persos '.count($passagers),
), 'Unités de la flotte', 'onglets-fiche--panneau');
?>
<div class="rubrique" data-rubrique="<?= Flotte::RUBRIQUE_VAISSEAUX ?>">
<div class="vaisseaux-nommes">
<?php
foreach($membresParType as $type => $membres){
    if(count($membres) > 1){
        require 'inc/groupeVaisseaux.php';
        continue;
    }
    $vaisseau = $membres[0];
    $avecVoyage = false;
    $avecCase = false;
    require 'inc/vaisseauNomme.php';
}
?>
</div>
</div>
<?php foreach($soute as $rubrique => $nombres){ ?>
<div class="rubrique" data-rubrique="<?= $rubrique ?>">
    <?= Vue::composition($nombres, $Joueur->id_camp) ?>
</div>
<?php } ?>
<div class="rubrique" data-rubrique="<?= Flotte::RUBRIQUE_PERSOS ?>">
    <div class="composition">
        <?php foreach($passagers as $passager){ ?>
        <a class="composition__element" href="<?= Page::perso($passager->id) ?>"><?= $passager->visuel() ?><?= htmlspecialchars($passager->nom) ?></a>
        <?php } ?>
    </div>
</div>
</div>
