<?php
$infos = Batiment::CATALOGUE[$batiment];
$prixBatiment = $planete->prixLocal($Joueur, $infos['prix']);
$deDemo = Tuto::batimentsDeDemo($Joueur, $planete, $batiment) > 0;
$dureeBatiment = $planete->dureeDeConstruction($batiment, $deDemo);
$maximum = $planete->maximumConstructible($Joueur, $batiment);
$obstacle = $planete->obstacleALaConstruction($Joueur, $batiment);
$popin = 'popin-'.$batiment;
$visuel = Vue::visuel('batiment', $infos['icone'], $infos['icone']);
?>
<div class="rubrique catalogue__fiche" id="bat-<?= $batiment ?>" data-rubrique="bat-<?= $batiment ?>">
    <button type="button" class="visuel-bouton" data-popin="<?= $popin ?>" aria-label="Agrandir : <?= $infos['nom'] ?>"><?= $visuel ?></button>
    <dialog class="popin" id="<?= $popin ?>">
        <div class="popin__image"><?= $visuel ?></div>
        <h3><?= $infos['nom'] ?></h3>
        <form method="dialog"><?= Vue::boutonIcone(Icone::FERMER, 'Fermer', false, Vue::BOUTON_TONAL) ?></form>
    </dialog>
    <div class="catalogue__texte">
        <strong><?= $infos['nom'] ?></strong> × <?= $planete->nombre($batiment) ?>
        <p><?= htmlspecialchars(Batiment::description($batiment, $Joueur->id_camp)) ?></p>
        <?= Vue::note(Vue::prixEtDuree($prixBatiment, $dureeBatiment)) ?>
    </div>
    <div class="catalogue__ordres">
        <?php if($obstacle !== null){ ?>
        <?= Vue::pastille($obstacle, Vue::PASTILLE_ALERTE) ?>
        <?php } else { ?>
        <?= Vue::formulaire(Page::GERER_BATIMENT, array('planete' => $planete->id, 'batiment' => $batiment, 'operation' => Planete::OPERATION_CONSTRUIRE)) ?>
            <?php if($maximum > 0){ ?>
            <?= Vue::curseurDeCommande($maximum, 'Nombre à construire : '.$infos['nom'], Tuto::CLE_CONSTRUIRE.$batiment) ?>
            <?php } ?>
            <?= Vue::boutonTexte(Icone::CONSTRUIRE, 'Construire', '', ($maximum === 0 ? ' disabled' : '').Tuto::cible(Tuto::CLE_CONSTRUIRE.$batiment)) ?>
        </form>
        <?php } ?>
        <?php if($planete->nombre($batiment) > 0){ ?>
        <?= Vue::formulaire(Page::GERER_BATIMENT, array('planete' => $planete->id, 'batiment' => $batiment, 'operation' => Planete::OPERATION_DEMOLIR)) ?>
            <?= Vue::boutonTexte(Icone::DEMOLIR, 'Démolir +'.Batiment::remboursement($batiment).ESPACE_INSECABLE.'cr', Vue::BOUTON_TONAL) ?>
        </form>
        <?php } ?>
    </div>
</div>
