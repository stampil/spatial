<?php
$stock = Vaisseau::stock($planete->id, $Joueur->id);
$file = Vaisseau::enFile($planete->id);
$libres = $planete->emplacementsLibres();
$constructions = $planete->constructionsEnCours();
$blocus = $planete->sousBlocus();
?>
<section class="panneau" id="batiments">
    <h2 class="panneau__titre"><?= Icone::html('emplacements') ?>Emplacements <?= $planete->batimentsTotal() ?>&nbsp;/&nbsp;<?= $planete->slot ?></h2>
    <div class="emplacements">
        <?php foreach(Batiment::CATALOGUE as $batiment => $infos){ for($i = 0; $i < $planete->nombre($batiment); $i++){ ?>
        <a class="emplacement" href="#bat-<?= $batiment ?>"><?= Icone::html($infos['icone']) ?><?= $infos['court'] ?></a>
        <?php } } ?>
        <?php foreach($constructions as $construction){ for($i = 0; $i < $construction->restants; $i++){ ?>
        <a class="emplacement" href="#bat-<?= $construction->batiment ?>"><?= Icone::html(Batiment::CATALOGUE[$construction->batiment]['icone']) ?><?= Batiment::CATALOGUE[$construction->batiment]['court'] ?> (chantier)</a>
        <?php } } ?>
        <?php for($i = 0; $i < $libres; $i++){ ?>
        <a class="emplacement emplacement--vide" href="#construire"><?= Icone::html('ajouter') ?>Libre</a>
        <?php } ?>
    </div>
    <?php foreach($constructions as $construction){ ?>
    <?= Vue::progression(Batiment::CATALOGUE[$construction->batiment]['nom'].' · '.$construction->restants.' '.__('restant', 'restants', $construction->restants), strtotime($construction->fin) - time(), (int) $construction->duree, Batiment::CATALOGUE[$construction->batiment]['icone']) ?>
    <?php } ?>
    <p class="md3-secondary">Revenu net de la planète : <?= sprintf('%+d', $planete->revenuNet()) ?>&nbsp;cr/h</p>
</section>

<section class="panneau" id="construire">
    <h2 class="panneau__titre"><?= Icone::html('construire') ?>Construire<?= Vue::boutonRepli('construire') ?></h2>
    <div class="tuiles">
    <?php foreach(Batiment::CATALOGUE as $batiment => $infos){ ?>
    <div class="tuile" id="bat-<?= $batiment ?>">
        <div class="ligne-jeu__info">
            <button type="button" class="visuel-bouton" data-popin="popin-<?= $batiment ?>" aria-label="Détails : <?= $infos['nom'] ?>"><?= Icone::html($infos['icone'], Vue::ICONE_STRUCTURE_TAILLE) ?></button>
            <dialog class="popin" id="popin-<?= $batiment ?>">
                <div class="popin__image"><?= Vue::visuel('batiment', $infos['icone'], $infos['icone']) ?></div>
                <h3><?= $infos['nom'] ?></h3>
                <p><?= htmlspecialchars(Batiment::description($batiment)) ?></p>
                <p class="md3-secondary"><?= $infos['prix'] ?>&nbsp;cr · maintenance <?= $infos['maintenance'] ?>&nbsp;cr/h</p>
                <form method="dialog"><?= Vue::boutonIcone('fermer', 'Fermer', false, 'md3-button--tonal') ?></form>
            </dialog>
            <div>
                <strong><?= $infos['nom'] ?></strong> × <?= $planete->nombre($batiment) ?><br>
                <span class="md3-secondary"><?= $planete->prixLocal($Joueur, $infos['prix']) ?>&nbsp;cr · <?= gmdate('i:s', Tuto::batimentsDeDemo($Joueur, $planete, $batiment) > 0 ? Tuto::accelerer($planete->dureeProduction($infos['duree'])) : $planete->dureeProduction($infos['duree'])) ?> · maintenance <?= $infos['maintenance'] ?>&nbsp;cr/h<?= ($infos['palier'] ?? 0) > $Joueur->palier ? ' · palier '.$infos['palier'].' requis' : '' ?></span>
            </div>
        </div>
        <div class="md3-actions">
            <form class="action" method="POST" action="?p=gererBatiment">
                <input type="hidden" name="planete" value="<?= $planete->id ?>" />
                <input type="hidden" name="batiment" value="<?= $batiment ?>" />
                <input type="hidden" name="operation" value="<?= Planete::OPERATION_CONSTRUIRE ?>" />
                <?= csrfField() ?>
                <?php $palierBatimentManquant = ($infos['palier'] ?? 0) > $Joueur->palier; $maximum = $palierBatimentManquant ? 0 : min($planete->placesPour($batiment), intdiv($Joueur->credits, $planete->prixLocal($Joueur, $infos['prix']))); $maximumTuto = Tuto::maximumPour($Joueur, Tuto::CLE_CONSTRUIRE.$batiment); if($maximumTuto !== null){ $maximum = min($maximum, $maximumTuto); } ?>
                <?= Vue::curseur('nombre', min(1, $maximum), $maximum, min(1, $maximum), 'Nombre à construire : '.$infos['nom'], ' data-tuto="'.Tuto::CLE_CURSEUR.Tuto::CLE_CONSTRUIRE.$batiment.'"') ?>
                <?= Vue::boutonIcone('construire', 'Construire', false, '', ($maximum === 0 ? ' disabled' : '').' data-tuto="'.Tuto::CLE_CONSTRUIRE.$batiment.'"') ?>
            </form>
            <form class="action" method="POST" action="?p=gererBatiment">
                <input type="hidden" name="planete" value="<?= $planete->id ?>" />
                <input type="hidden" name="batiment" value="<?= $batiment ?>" />
                <input type="hidden" name="operation" value="<?= Planete::OPERATION_DEMOLIR ?>" />
                <?= csrfField() ?>
                <?= Vue::boutonIcone('demolir', 'Démolir', false, 'md3-button--tonal', $planete->nombre($batiment) > 0 ? '' : ' disabled') ?>
                <span class="md3-secondary action__valeur">+<?= Batiment::remboursement($batiment) ?>&nbsp;cr</span>
            </form>
        </div>
    </div>
    <?php } ?>
    </div>
</section>
<?php if($planete->nombre(Batiment::ACADEMIE) > 0){ ?>
<section class="panneau" id="academie">
    <h2 class="panneau__titre"><?= Icone::html('academie') ?>Académie<?= Vue::boutonRepli('academie') ?></h2>
    <div class="ligne-jeu">
        <span class="ligne-jeu__info"><?= Icone::html('technologie') ?>Palier <?= $Joueur->palier ?></span>
        <?php if(Technologie::achete($Joueur) && $Joueur->palier < Technologie::PALIER_MAX){ ?>
        <form class="action" method="POST" action="?p=acheterPalier">
            <input type="hidden" name="planete" value="<?= $planete->id ?>" />
            <?= csrfField() ?>
            <?= Vue::boutonIcone('technologie', 'Acheter le palier '.($Joueur->palier + 1), false, 'md3-button--tonal', ' data-tuto="'.Tuto::CLE_ACHETER_PALIER.'"') ?>
            <span class="md3-secondary"><?= Technologie::prixDuSuivant($Joueur) ?>&nbsp;cr · <?= Technologie::debloques($Joueur->palier + 1) ?></span>
        </form>
        <?php } ?>
    </div>
    <div class="tuiles">
    <?php foreach(Heros::aRecruter($Joueur) as $cleHeros){ $infosHeros = Heros::infos($cleHeros); ?>
    <div class="tuile">
        <div class="ligne-jeu__info">
            <?= Heros::portrait($cleHeros) ?>
            <div>
                <strong><?= Heros::CATALOGUE[$cleHeros]['nom'] ?></strong> · <?= $infosHeros['nom'] ?><br>
                <span class="md3-secondary"><?= $planete->prixLocal($Joueur, $Joueur->prixUnite(Perso::ROLES[Perso::ROLE_HEROS]['prix'])) ?>&nbsp;cr</span><br>
                <span class="md3-secondary"><?= $infosHeros['effet'] ?></span><br>
                <span class="md3-secondary"><?= $infosHeros['pouvoir'] ?> : <?= $infosHeros['action'] ?></span>
            </div>
        </div>
        <form class="action" method="POST" action="?p=recruter">
            <input type="hidden" name="planete" value="<?= $planete->id ?>" />
            <input type="hidden" name="role" value="<?= Perso::ROLE_HEROS ?>" />
            <input type="hidden" name="heros" value="<?= $cleHeros ?>" />
            <?= csrfField() ?>
            <?= Vue::boutonIcone('recruter', 'Recruter : '.Heros::CATALOGUE[$cleHeros]['nom'], false, '', ' data-tuto="'.Tuto::CLE_RECRUTER.Perso::ROLE_HEROS.'"') ?>
        </form>
    </div>
    <?php } ?>
    <?php foreach(Perso::ROLES as $role => $infosRole){ if($role === Perso::ROLE_HEROS || !Perso::recrutable($role, $Joueur->id_camp)){ continue; } ?>
    <div class="tuile">
        <div class="ligne-jeu__info">
            <?= Vue::visuel('role', $role, $infosRole['icone']) ?>
            <div>
                <strong><?= $infosRole['nom'] ?></strong><br>
                <span class="md3-secondary"><?= $planete->prixLocal($Joueur, $Joueur->prixUnite($infosRole['prix'])) ?>&nbsp;cr</span>
                <?php if(isset($infosRole['effet'])){ ?><br><span class="md3-secondary"><?= $infosRole['effet'] ?></span><?php } ?>
            </div>
        </div>
        <form class="action" method="POST" action="?p=recruter">
            <input type="hidden" name="planete" value="<?= $planete->id ?>" />
            <input type="hidden" name="role" value="<?= $role ?>" />
            <?= csrfField() ?>
            <?= Vue::boutonIcone('recruter', 'Recruter : '.$infosRole['nom'], false, '', ' data-tuto="'.Tuto::CLE_RECRUTER.$role.'"') ?>
        </form>
    </div>
    <?php } ?>
    </div>
</section>
<?php } ?>
<?php
foreach(Batiment::CATALOGUE as $usine => $infosUsine){
    $types = Vaisseau::typesDeLUsine($usine);
    if(count($types) === 0 || $planete->nombre($usine) < 1){
        continue;
    }
?>
<section class="panneau" id="usine-<?= $usine ?>">
    <h2 class="panneau__titre"><?= Icone::html($infosUsine['icone']) ?><?= $infosUsine['nom'] ?> × <?= $planete->nombre($usine) ?> (<?= Vaisseau::nombreEnProduction($planete->id, $usine) ?> en production)<?= Vue::boutonRepli('usine-'.$usine) ?></h2>
    <?php foreach($file as $ligne){ if(Vaisseau::CATALOGUE[$ligne['type']]['usine'] !== $usine){ continue; } ?>
    <div class="file-production">
        <?= Vue::progression(Vaisseau::CATALOGUE[$ligne['type']]['nom'].' · '.$ligne['restants'].' '.__('restant', 'restants', $ligne['restants']).($ligne['en_pause'] ? ($blocus ? ' · blocus' : ' · crédits insuffisants') : ''), strtotime($ligne['fin']) - time(), $ligne['duree'], Vaisseau::CATALOGUE[$ligne['type']]['icone'], $ligne['en_pause']) ?>
        <?php if(!$ligne['reparation']){ ?>
        <form method="POST" action="?p=annulerProduction">
            <input type="hidden" name="planete" value="<?= $planete->id ?>" />
            <input type="hidden" name="type" value="<?= $ligne['type'] ?>" />
            <?= csrfField() ?>
            <?= Vue::boutonIcone('fermer', 'Annuler', false, 'md3-button--tonal') ?>
        </form>
        <?php } ?>
    </div>
    <?php } ?>
    <div class="tuiles">
    <?php foreach($types as $type){ $infos = Vaisseau::CATALOGUE[$type]; ?>
    <div class="tuile">
        <div class="ligne-jeu__info">
            <?= Vue::visuelVaisseau($type, $Joueur->id_camp) ?>
            <div>
                <strong><?= $infos['nom'] ?></strong> × <?= $stock[$type] ?? 0 ?> en stock<br>
                <?php if(Technologie::palierRequis($type) > $Joueur->palier){ ?><span class="md3-secondary">Palier <?= Technologie::palierRequis($type) ?> requis</span><br><?php } ?>
                <?php if(Station::niveauRequis($Joueur, $type) > $planete->station_niveau){ ?><span class="md3-secondary">Station de niveau <?= Station::niveauRequis($Joueur, $type) ?> requise</span><br><?php } ?>
                <?php if(isset(Vaisseau::ATOUTS[$type])){ ?><span class="md3-secondary"><?= Vaisseau::ATOUTS[$type] ?></span><br><?php } ?>
                <span class="md3-secondary"><?= $planete->prixLocal($Joueur, $Joueur->prixVaisseau($type)) ?>&nbsp;cr · <?= gmdate('i:s', Tuto::vaisseauxDeDemo($Joueur, $type) > 0 ? Tuto::accelerer($planete->dureeProduction($infos['duree'])) : $planete->dureeProduction($infos['duree'])) ?></span>
            </div>
        </div>
        <form class="action" method="POST" action="?p=produire">
            <input type="hidden" name="planete" value="<?= $planete->id ?>" />
            <input type="hidden" name="type" value="<?= $type ?>" />
            <?= csrfField() ?>
            <?php $palierManquant = Technologie::palierRequis($type) > $Joueur->palier || Station::niveauRequis($Joueur, $type) > $planete->station_niveau; $maximum = $blocus || $palierManquant ? 0 : intdiv($Joueur->credits, $planete->prixLocal($Joueur, $Joueur->prixVaisseau($type))); $maximumTuto = Tuto::maximumPour($Joueur, Tuto::CLE_PRODUIRE.$type); if($maximumTuto !== null){ $maximum = min($maximum, $maximumTuto); } ?>
            <?= Vue::curseur('nombre', min(1, $maximum), $maximum, min(1, $maximum), 'Nombre à produire : '.$infos['nom'], ' data-tuto="'.Tuto::CLE_CURSEUR.Tuto::CLE_PRODUIRE.$type.'"') ?>
            <?= Vue::boutonIcone('produire', 'Produire', false, 'md3-button--tonal', ($maximum === 0 ? ' disabled' : '').' data-tuto="'.Tuto::CLE_PRODUIRE.$type.'"') ?>
        </form>
    </div>
    <?php } ?>
    </div>
</section>
<?php } ?>
