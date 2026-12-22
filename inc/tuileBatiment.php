<?php
$prixBatiment = $planete->prixLocal($Joueur, $infos['prix']);
$deDemo = Tuto::batimentsDeDemo($Joueur, $planete, $batiment) > 0;
$dureeBatiment = $planete->dureeDeConstruction($batiment, $deDemo);
$palierBatiment = Batiment::palierRequis($batiment);
$maximum = $planete->maximumConstructible($Joueur, $batiment);
$constructionVerrouillee = $maximum === 0 ? ' disabled' : '';
$demolitionVerrouillee = $planete->nombre($batiment) === 0 ? ' disabled' : '';
$detail = Vue::prixEtDuree($prixBatiment, $dureeBatiment).' · maintenance '.Vue::prix($infos['maintenance']).'/h';
if($palierBatiment > $Joueur->palier){
    $detail .= ' · palier '.$palierBatiment.' requis';
}
$popin = 'popin-'.$batiment;
$dessin = Icone::html($infos['icone'], Vue::ICONE_STRUCTURE_TAILLE);
?>
<div class="tuile" id="bat-<?= $batiment ?>">
    <div class="ligne-jeu__info">
        <button type="button" class="visuel-bouton" data-popin="<?= $popin ?>" aria-label="Détails : <?= $infos['nom'] ?>"><?= $dessin ?></button>
        <dialog class="popin" id="<?= $popin ?>">
            <div class="popin__image"><?= Vue::visuel('batiment', $infos['icone'], $infos['icone']) ?></div>
            <h3><?= $infos['nom'] ?></h3>
            <p><?= htmlspecialchars(Batiment::description($batiment, $Joueur->id_camp)) ?></p>
            <p class="md3-secondary"><?= Vue::prix($prixBatiment) ?> · maintenance <?= Vue::prix($infos['maintenance']) ?>/h</p>
            <form method="dialog"><?= Vue::boutonIcone(Icone::FERMER, 'Fermer', false, Vue::BOUTON_TONAL) ?></form>
        </dialog>
        <div>
            <strong><?= $infos['nom'] ?></strong> × <?= $planete->nombre($batiment) ?><br>
            <?= Vue::note($detail) ?>
        </div>
    </div>
    <div class="md3-actions">
        <?= Vue::formulaire(Page::GERER_BATIMENT, array('planete' => $planete->id, 'batiment' => $batiment, 'operation' => Planete::OPERATION_CONSTRUIRE)) ?>
            <?= Vue::curseurDeCommande($maximum, 'Nombre à construire : '.$infos['nom'], Tuto::CLE_CONSTRUIRE.$batiment) ?>
            <?= Vue::boutonIcone(Icone::CONSTRUIRE, 'Construire', false, '', $constructionVerrouillee.Tuto::cible(Tuto::CLE_CONSTRUIRE.$batiment)) ?>
        </form>
        <?= Vue::formulaire(Page::GERER_BATIMENT, array('planete' => $planete->id, 'batiment' => $batiment, 'operation' => Planete::OPERATION_DEMOLIR)) ?>
            <?= Vue::boutonIcone(Icone::DEMOLIR, 'Démolir', false, Vue::BOUTON_TONAL, $demolitionVerrouillee) ?>
            <span class="md3-secondary action__valeur">+<?= Vue::prix(Batiment::remboursement($batiment)) ?></span>
        </form>
    </div>
</div>
