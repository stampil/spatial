<?php
$aBord = Vaisseau::embarques((int) $vaisseau->id);
$embarquables = Vaisseau::embarquablesSur($vaisseau->type, $Joueur->id_camp, $aBord, $libres);
$capacites = array();
$chargeables = array();
foreach($embarquables as $typeEmbarque => $capacite){
    $capacites[$typeEmbarque] = Vaisseau::capacite($vaisseau->type, $capacite, $Joueur->id_camp);
    $ajoutables = min(Vaisseau::placeLibre($vaisseau->type, $capacite, $Joueur->id_camp, $aBord), $libres[$typeEmbarque] ?? 0);
    $chargeables[$typeEmbarque] = ($aBord[$typeEmbarque] ?? 0) + $ajoutables;
}
$chargeables = array_filter($chargeables);
$aUnHeros = isset($herosABord[(int) $vaisseau->id]);
$porteurs = array($vaisseau);
$balise = $avecCase ? 'label' : 'div';
$demontable = $avecVoyage && !$aUnHeros && count($aBord) === 0 && !$Joueur->enTuto();
$lienDuVoyage = Page::lien(Page::CARTE, array('ordre' => $vaisseau->id_planete, 'vaisseau' => $vaisseau->id));
$cibleDuVoyage = Tuto::cible(Tuto::CLE_VOYAGER.$vaisseau->type, Tuto::CLE_VOYAGER_VAISSEAU.$vaisseau->id);
$cibleDuChargement = Tuto::cible(Tuto::CLE_UN_CHARGEMENT, Tuto::CLE_EMBARQUER_VALIDER.$vaisseau->type, Tuto::CLE_EMBARQUER_VAISSEAU.$vaisseau->id);
?>
<div class="vaisseau-nomme" data-bloc>
    <div class="ligne-jeu">
        <<?= $balise ?> class="ligne-jeu__info">
            <?php if($avecCase){ ?>
            <span class="case-flotte">
                <input type="checkbox" form="creation-flotte-<?= $vaisseau->id_planete ?>" name="vaisseau[]" value="<?= $vaisseau->id ?>"
                    aria-label="Choisir <?= htmlspecialchars($vaisseau->nom) ?> pour la flotte"<?= Tuto::cible(Tuto::CLE_CASE_FLOTTE) ?> />
            </span>
            <?php } ?>
            <?= Vue::visuelVaisseau($vaisseau->type, $Joueur->id_camp, Vaisseau::sante($vaisseau), 1, $aUnHeros) ?>
            <span>
                <strong><?= htmlspecialchars($vaisseau->nom) ?></strong>
                <?php require 'inc/embarques.php'; ?>
            </span>
        </<?= $balise ?>>
        <div class="actions-icones hors-creation">
            <?php if($demontable){ ?>
            <?= Vue::basculeDemonter() ?>
            <?php } ?>
            <?php if($avecVoyage){ ?>
            <?= Vue::lienIcone($lienDuVoyage, Icone::VOYAGER, 'Voyager', false, '', $cibleDuVoyage) ?>
            <?php } ?>
            <?= Vue::basculeIcone(Vue::PANNEAU_RENOMMER, Icone::RENOMMER, 'Renommer', false, Vue::BOUTON_TONAL) ?>
        </div>
    </div>
    <?php if(count($chargeables) > 0){ ?>
    <?= Vue::formulaire(Page::EMBARQUER, array('vaisseau' => $vaisseau->id), 'chargement hors-creation', 'data-curseurs-modifies') ?>
        <div class="chargement__lignes">
            <?php
            foreach($chargeables as $typeEmbarque => $chargeMaximale){
                $infosEmbarque = Vaisseau::CATALOGUE[$typeEmbarque];
                $dejaABord = $aBord[$typeEmbarque] ?? 0;
                $cibleDuCurseur = Tuto::cible(
                    Tuto::CLE_CURSEUR.Tuto::CLE_EMBARQUER.$vaisseau->type.'-'.$typeEmbarque,
                    Tuto::CLE_CURSEUR.Tuto::CLE_EMBARQUER_VAISSEAU.$vaisseau->id.'-'.$typeEmbarque
                );
            ?>
            <div class="ligne-jeu">
                <span class="ligne-jeu__info"><?= Icone::html($infosEmbarque['icone']) ?><?= $infosEmbarque['nom'] ?></span>
                <?= Vue::curseur('nombre['.$typeEmbarque.']', 0, $chargeMaximale, $dejaABord, 'À bord de '.$vaisseau->nom.' : '.$infosEmbarque['nom'], $cibleDuCurseur) ?>
            </div>
            <?php } ?>
        </div>
        <?= Vue::boutonIcone(Icone::VALIDER, 'Valider', false, Vue::BOUTON_TONAL, ' disabled'.$cibleDuChargement) ?>
    </form>
    <?php } ?>
    <div class="panneau-action hors-creation" data-panneau="<?= Vue::PANNEAU_RENOMMER ?>" hidden>
        <?= Vue::formulaireRenommer(Page::RENOMMER_VAISSEAU, array('vaisseau' => $vaisseau->id), $vaisseau->nom, Vaisseau::NOM_LONGUEUR_MAX, 'Nom du vaisseau', 'Renommer') ?>
    </div>
    <?php
    if($demontable){
        echo Vue::panneauDemonter(array('vaisseau' => $vaisseau->id), 1, $vaisseau->nom, Demontage::remboursement($Joueur, $vaisseau->type));
    }
    ?>
</div>
