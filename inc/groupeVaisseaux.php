<?php
// Several ships of the same type in a fleet: one line for all, their list on demand.
$infos = Vaisseau::CATALOGUE[$type];
$vieMaximale = Vaisseau::vieMax($type, $Joueur->id_camp);
$vieMinimum = $vieMaximale;
$aUnHeros = false;
$places = array();
$capacites = array();
$aBord = array();
foreach($membres as $membre){
    $aUnHeros = $aUnHeros || isset($herosABord[(int) $membre->id]);
    $vieMinimum = min($vieMinimum, Vaisseau::vie($membre));
    $embarquesDuMembre = Vaisseau::embarques((int) $membre->id);
    foreach(array_unique(Vaisseau::CAPACITES_EMBARQUABLES) as $capacite){
        $places[$capacite] = ($places[$capacite] ?? 0) + Vaisseau::placeLibre($type, $capacite, $Joueur->id_camp, $embarquesDuMembre);
    }
    foreach(Vaisseau::CAPACITES_EMBARQUABLES as $typeEmbarque => $capacite){
        $capacites[$typeEmbarque] = ($capacites[$typeEmbarque] ?? 0) + Vaisseau::capacite($type, $capacite, $Joueur->id_camp);
        $aBord[$typeEmbarque] = ($aBord[$typeEmbarque] ?? 0) + ($embarquesDuMembre[$typeEmbarque] ?? 0);
    }
}
$embarquables = Vaisseau::embarquablesSur($type, $Joueur->id_camp, $aBord, $libres);
$chargeables = array();
foreach($embarquables as $typeEmbarque => $capacite){
    $chargeables[$typeEmbarque] = $aBord[$typeEmbarque] + min($places[$capacite], $libres[$typeEmbarque] ?? 0);
}
$chargeables = array_filter($chargeables);
$porteurs = $membres;
$santeDuGroupe = array('vie' => $vieMinimum, 'maximum' => $vieMaximale);
?>
<div class="vaisseau-nomme" data-bloc>
    <div class="ligne-jeu">
        <div class="ligne-jeu__info">
            <span class="groupe-vaisseau"><?= Vue::visuelVaisseau($type, $Joueur->id_camp, $santeDuGroupe, 1, $aUnHeros) ?><span class="groupe-vaisseau__nombre">×<?= count($membres) ?></span></span>
            <span>
                <strong><?= $infos['nom'] ?></strong>
                <?php require 'inc/embarques.php'; ?>
            </span>
        </div>
        <div class="actions-icones">
            <?= Vue::basculeIcone('liste', Icone::CHERCHER, 'Voir les '.count($membres).' vaisseaux', false, Vue::BOUTON_TONAL) ?>
        </div>
    </div>
    <?php if(count($chargeables) > 0){ ?>
    <?= Vue::formulaire(Page::EMBARQUER, array(), 'chargement', 'data-curseurs-modifies') ?>
        <?php foreach($membres as $membre){ ?>
        <input type="hidden" name="vaisseaux[]" value="<?= $membre->id ?>" />
        <?php } ?>
        <div class="chargement__lignes">
            <?php
            foreach($chargeables as $typeEmbarque => $chargeMaximale){
                $infosEmbarque = Vaisseau::CATALOGUE[$typeEmbarque];
            ?>
            <div class="ligne-jeu">
                <span class="ligne-jeu__info"><?= Icone::html($infosEmbarque['icone']) ?><?= $infosEmbarque['nom'] ?></span>
                <?= Vue::curseur('nombre['.$typeEmbarque.']', 0, $chargeMaximale, $aBord[$typeEmbarque], 'À bord du groupe : '.$infosEmbarque['nom']) ?>
            </div>
            <?php } ?>
        </div>
        <?= Vue::boutonIcone(Icone::VALIDER, 'Valider', false, Vue::BOUTON_TONAL, ' disabled') ?>
    </form>
    <?php } ?>
    <div class="panneau-action groupe-vaisseau__liste" data-panneau="liste" hidden>
        <?php
        foreach($membres as $vaisseau){
            $avecVoyage = false;
            $avecCase = false;
            require 'inc/vaisseauNomme.php';
        }
        ?>
    </div>
</div>
