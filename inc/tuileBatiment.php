<?php $palierBatimentManquant = ($infos['palier'] ?? 0) > $Joueur->palier; $prixBatiment = $planete->prixLocal($Joueur, $infos['prix']); ?>
<div class="tuile" id="bat-<?= $batiment ?>">
    <div class="ligne-jeu__info">
        <button type="button" class="visuel-bouton" data-popin="popin-<?= $batiment ?>" aria-label="Détails : <?= $infos['nom'] ?>"><?= Icone::html($infos['icone'], Vue::ICONE_STRUCTURE_TAILLE) ?></button>
        <dialog class="popin" id="popin-<?= $batiment ?>">
            <div class="popin__image"><?= Vue::visuel('batiment', $infos['icone'], $infos['icone']) ?></div>
            <h3><?= $infos['nom'] ?></h3>
            <p><?= htmlspecialchars(Batiment::description($batiment, $Joueur->id_camp)) ?></p>
            <p class="md3-secondary"><?= $prixBatiment ?>&nbsp;cr · maintenance <?= $infos['maintenance'] ?>&nbsp;cr/h</p>
            <form method="dialog"><?= Vue::boutonIcone(Icone::FERMER, 'Fermer', false, 'md3-button--tonal') ?></form>
        </dialog>
        <div>
            <strong><?= $infos['nom'] ?></strong> × <?= $planete->nombre($batiment) ?><br>
            <span class="md3-secondary"><?= $prixBatiment ?>&nbsp;cr · <?= gmdate('i:s', Tuto::batimentsDeDemo($Joueur, $planete, $batiment) > 0 ? Tuto::accelerer($planete->dureeProduction($infos['duree'])) : $planete->dureeProduction($infos['duree'])) ?> · maintenance <?= $infos['maintenance'] ?>&nbsp;cr/h<?= $palierBatimentManquant ? ' · palier '.$infos['palier'].' requis' : '' ?></span>
        </div>
    </div>
    <div class="md3-actions">
        <?= Vue::formulaire(Page::GERER_BATIMENT, array('planete' => $planete->id, 'batiment' => $batiment, 'operation' => Planete::OPERATION_CONSTRUIRE)) ?>
            <?php $maximum = $palierBatimentManquant ? 0 : min($planete->placesPour($batiment), intdiv($Joueur->credits, $prixBatiment)); $maximumTuto = Tuto::maximumPour($Joueur, Tuto::CLE_CONSTRUIRE.$batiment); if($maximumTuto !== null){ $maximum = min($maximum, $maximumTuto); } ?>
            <?= Vue::curseur('nombre', min(1, $maximum), $maximum, min(1, $maximum), 'Nombre à construire : '.$infos['nom'], ' data-tuto="'.Tuto::CLE_CURSEUR.Tuto::CLE_CONSTRUIRE.$batiment.'"') ?>
            <?= Vue::boutonIcone(Icone::CONSTRUIRE, 'Construire', false, '', ($maximum === 0 ? ' disabled' : '').' data-tuto="'.Tuto::CLE_CONSTRUIRE.$batiment.'"') ?>
        </form>
        <?= Vue::formulaire(Page::GERER_BATIMENT, array('planete' => $planete->id, 'batiment' => $batiment, 'operation' => Planete::OPERATION_DEMOLIR)) ?>
            <?= Vue::boutonIcone(Icone::DEMOLIR, 'Démolir', false, 'md3-button--tonal', $planete->nombre($batiment) > 0 ? '' : ' disabled') ?>
            <span class="md3-secondary action__valeur">+<?= Batiment::remboursement($batiment) ?>&nbsp;cr</span>
        </form>
    </div>
</div>
