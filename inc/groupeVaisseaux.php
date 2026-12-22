<?php
$infos = Vaisseau::CATALOGUE[$type];
$capacites = Vaisseau::CAPACITES_EMBARQUABLES;
$identifiants = array();
$capaciteTotale = array();
$embarquesTotal = array();
$placeDuGroupe = array();
$vieMinimum = Vaisseau::vieMax($type);
$herosDansLeGroupe = false;
foreach($membres as $membre){
    array_push($identifiants, (int) $membre->id);
    if(isset($herosABord[(int) $membre->id])){
        $herosDansLeGroupe = true;
    }
    $vieMinimum = min($vieMinimum, Vaisseau::vie($membre));
    $embarquesMembre = Vaisseau::embarques((int) $membre->id);
    foreach(array_unique($capacites) as $cle){
        $placeDuGroupe[$cle] = ($placeDuGroupe[$cle] ?? 0) + Vaisseau::placeLibre($type, $cle, $embarquesMembre);
    }
    foreach($capacites as $typeEmbarque => $cle){
        $capaciteTotale[$typeEmbarque] = ($capaciteTotale[$typeEmbarque] ?? 0) + $infos[$cle];
        $embarquesTotal[$typeEmbarque] = ($embarquesTotal[$typeEmbarque] ?? 0) + ($embarquesMembre[$typeEmbarque] ?? 0);
    }
}
$libresGroupe = Vaisseau::stockLibre($planete->id, $Joueur->id);
$peutEmbarquer = $infos[Vaisseau::CAPACITE_TROUPES] + $infos[Vaisseau::CAPACITE_VEHICULES] + $infos[Vaisseau::CAPACITE_CHASSEURS] > 0;
?>
<div class="vaisseau-nomme" data-bloc>
    <div class="ligne-jeu">
        <div class="ligne-jeu__info">
            <span class="groupe-vaisseau"><?= Vue::visuelVaisseau($type, $Joueur->id_camp, array('vie' => $vieMinimum, 'maximum' => Vaisseau::vieMax($type)), 1, $herosDansLeGroupe) ?><span class="groupe-vaisseau__nombre">×<?= count($membres) ?></span></span>
            <span>
                <strong><?= $infos['nom'] ?></strong>
                <?php foreach($capacites as $typeEmbarque => $cle){ if($infos[$cle] === 0 || !Vaisseau::aProposerABord($typeEmbarque, $embarquesTotal, $libresGroupe)){ continue; } ?>
                <br><span class="md3-secondary"><?= Vaisseau::CATALOGUE[$typeEmbarque]['nom'] ?> <?= $embarquesTotal[$typeEmbarque] ?>/<?= $capaciteTotale[$typeEmbarque] ?></span>
                <?php } ?>
            </span>
        </div>
        <div class="actions-icones">
            <?= Vue::basculeIcone('liste', 'chercher', 'Voir les '.count($membres).' vaisseaux', false, 'md3-button--tonal') ?>
        </div>
    </div>
    <?php if($peutEmbarquer){ ?>
    <form class="chargement" method="POST" action="?p=embarquer" data-curseurs-modifies>
        <?php foreach($identifiants as $identifiant){ ?>
        <input type="hidden" name="vaisseaux[]" value="<?= $identifiant ?>" />
        <?php } ?>
        <?= csrfField() ?>
        <div class="chargement__lignes">
            <?php foreach($capacites as $typeEmbarque => $cle){ if($infos[$cle] === 0 || !Vaisseau::aProposerABord($typeEmbarque, $embarquesTotal, $libresGroupe)){ continue; } ?>
            <div class="ligne-jeu">
                <span class="ligne-jeu__info"><?= Icone::html(Vaisseau::CATALOGUE[$typeEmbarque]['icone']) ?><?= Vaisseau::CATALOGUE[$typeEmbarque]['nom'] ?></span>
                <?= Vue::curseur('nombre['.$typeEmbarque.']', 0, $embarquesTotal[$typeEmbarque] + min($placeDuGroupe[$cle], $libresGroupe[$typeEmbarque] ?? 0), $embarquesTotal[$typeEmbarque], 'À bord du groupe : '.Vaisseau::CATALOGUE[$typeEmbarque]['nom']) ?>
            </div>
            <?php } ?>
        </div>
        <?= Vue::boutonIcone(Icone::VALIDER, 'Valider', false, 'md3-button--tonal', ' disabled') ?>
    </form>
    <?php } ?>
    <div class="panneau-action groupe-vaisseau__liste" data-panneau="liste" hidden>
        <?php foreach($membres as $vaisseau){ $avecVoyage = false; $avecCase = false; require 'inc/vaisseauNomme.php'; } ?>
    </div>
</div>
