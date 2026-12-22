<?php
$infos = Vaisseau::CATALOGUE[$vaisseau->type];
$embarques = Vaisseau::embarques((int) $vaisseau->id);
$capacites = Vaisseau::CAPACITES_EMBARQUABLES;
$peutEmbarquer = $infos[Vaisseau::CAPACITE_TROUPES] + $infos[Vaisseau::CAPACITE_VEHICULES] + $infos[Vaisseau::CAPACITE_CHASSEURS] > 0;
?>
<div class="vaisseau-nomme" data-bloc>
    <div class="ligne-jeu">
        <<?= $avecCase ? 'label' : 'div' ?> class="ligne-jeu__info">
            <?php if($avecCase){ ?>
            <span class="case-flotte"><input type="checkbox" form="creation-flotte-<?= $vaisseau->id_planete ?>" name="vaisseau[]" value="<?= $vaisseau->id ?>" data-tuto="flotte-case" aria-label="Choisir <?= htmlspecialchars($vaisseau->nom) ?> pour la flotte" /></span>
            <?php } ?>
            <?= Vue::visuelVaisseau($vaisseau->type, $Joueur->id_camp, array('vie' => Vaisseau::vie($vaisseau), 'maximum' => Vaisseau::vieMax($vaisseau->type)), 1, isset($herosABord[(int) $vaisseau->id])) ?>
            <span>
                <strong><?= htmlspecialchars($vaisseau->nom) ?></strong>
                <?php foreach($capacites as $typeEmbarque => $cle){ if($infos[$cle] === 0 || !Vaisseau::aProposerABord($typeEmbarque, $embarques, $libres)){ continue; } ?>
                <br><span class="md3-secondary"><?= Vaisseau::CATALOGUE[$typeEmbarque]['nom'] ?> <?= $embarques[$typeEmbarque] ?? 0 ?>/<?= $infos[$cle] ?></span>
                <?php } ?>
            </span>
        </<?= $avecCase ? 'label' : 'div' ?>>
        <div class="actions-icones hors-creation">
            <?php if($avecVoyage){ ?>
            <?= Vue::lienIcone('?p=carte&ordre='.$vaisseau->id_planete.'&vaisseau='.$vaisseau->id, 'voyager', 'Voyager', false, '', ' data-tuto="'.Tuto::CLE_VOYAGER.$vaisseau->type.' '.Tuto::CLE_VOYAGER_VAISSEAU.$vaisseau->id.'"') ?>
            <?php } ?>
            <?= Vue::basculeIcone('renommer', 'renommer', 'Renommer', false, 'md3-button--tonal') ?>
        </div>
    </div>
    <?php if($peutEmbarquer){ ?>
    <form class="chargement hors-creation" method="POST" action="?p=embarquer" data-curseurs-modifies>
        <input type="hidden" name="vaisseau" value="<?= $vaisseau->id ?>" />
        <?= csrfField() ?>
        <div class="chargement__lignes">
            <?php foreach($capacites as $typeEmbarque => $cle){ if($infos[$cle] === 0 || !Vaisseau::aProposerABord($typeEmbarque, $embarques, $libres)){ continue; } $aBord = $embarques[$typeEmbarque] ?? 0; ?>
            <div class="ligne-jeu">
                <span class="ligne-jeu__info"><?= Icone::html(Vaisseau::CATALOGUE[$typeEmbarque]['icone']) ?><?= Vaisseau::CATALOGUE[$typeEmbarque]['nom'] ?></span>
                <?= Vue::curseur('nombre['.$typeEmbarque.']', 0, $aBord + min(Vaisseau::placeLibre($vaisseau->type, $cle, $embarques), $libres[$typeEmbarque] ?? 0), $aBord, 'À bord de '.$vaisseau->nom.' : '.Vaisseau::CATALOGUE[$typeEmbarque]['nom'], ' data-tuto="'.Tuto::CLE_CURSEUR.Tuto::CLE_EMBARQUER.$vaisseau->type.'-'.$typeEmbarque.' '.Tuto::CLE_CURSEUR.Tuto::CLE_EMBARQUER_VAISSEAU.$vaisseau->id.'-'.$typeEmbarque.'"') ?>
            </div>
            <?php } ?>
        </div>
        <?= Vue::boutonIcone('valider', 'Valider', false, 'md3-button--tonal', ' disabled data-tuto="embarquer-valider '.Tuto::CLE_EMBARQUER_VALIDER.$vaisseau->type.' '.Tuto::CLE_EMBARQUER_VAISSEAU.$vaisseau->id.'"') ?>
    </form>
    <?php } ?>
    <div class="panneau-action hors-creation" data-panneau="renommer" hidden>
        <form class="systeme-details__corps" method="POST" action="?p=renommerVaisseau">
            <input type="hidden" name="vaisseau" value="<?= $vaisseau->id ?>" />
            <?= csrfField() ?>
            <div class="ligne-jeu">
                <input type="text" class="md3-text" name="nom" maxlength="<?= Vaisseau::NOM_LONGUEUR_MAX ?>" value="<?= htmlspecialchars($vaisseau->nom) ?>" required aria-label="Nom du vaisseau" />
                <?= Vue::boutonIcone('valider', 'Renommer', false, 'md3-button--tonal') ?>
            </div>
        </form>
    </div>
</div>
