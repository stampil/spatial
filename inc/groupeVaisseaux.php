<?php
$infos = Vaisseau::CATALOGUE[$type];
$capacites = Vaisseau::CAPACITES_EMBARQUABLES;
$identifiants = array();
$capaciteTotale = array();
$embarquesTotal = array();
$vieMinimum = Vaisseau::vieMax($type);
foreach($membres as $membre){
    array_push($identifiants, (int) $membre->id);
    $vieMinimum = min($vieMinimum, Vaisseau::vie($membre));
    $embarquesMembre = Vaisseau::embarques((int) $membre->id);
    foreach($capacites as $typeEmbarque => $cle){
        $capaciteTotale[$typeEmbarque] = ($capaciteTotale[$typeEmbarque] ?? 0) + $infos[$cle];
        $embarquesTotal[$typeEmbarque] = ($embarquesTotal[$typeEmbarque] ?? 0) + ($embarquesMembre[$typeEmbarque] ?? 0);
    }
}
$libresGroupe = Vaisseau::stockLibre($planete->id, $Joueur->id);
$peutEmbarquer = $infos[Vaisseau::CAPACITE_TROUPES] > 0 || $infos[Vaisseau::CAPACITE_CHASSEURS] > 0;
?>
<div class="vaisseau-nomme" data-bloc>
    <div class="ligne-jeu">
        <div class="ligne-jeu__info">
            <span class="groupe-vaisseau"><?= Vue::visuelVaisseau($type, $Joueur->id_camp, array('vie' => $vieMinimum, 'maximum' => Vaisseau::vieMax($type))) ?><span class="groupe-vaisseau__nombre">×<?= count($membres) ?></span></span>
            <span>
                <strong><?= $infos['nom'] ?></strong>
                <?php foreach($capacites as $typeEmbarque => $cle){ if($infos[$cle] === 0){ continue; } ?>
                <br><span class="md3-secondary"><?= Vaisseau::CATALOGUE[$typeEmbarque]['nom'] ?> <?= $embarquesTotal[$typeEmbarque] ?>/<?= $capaciteTotale[$typeEmbarque] ?></span>
                <?php } ?>
            </span>
        </div>
        <div class="actions-icones">
            <?php if($peutEmbarquer){ ?>
            <?= Vue::basculeIcone('embarquer', 'embarquer', 'Embarquer', false, 'md3-button--tonal md3-button--plus') ?>
            <?php } ?>
            <?php if(array_sum($embarquesTotal) > 0){ ?>
            <?= Vue::basculeIcone('debarquer', 'decharger', 'Débarquer', false, 'md3-button--tonal md3-button--moins') ?>
            <?php } ?>
            <?= Vue::basculeIcone('liste', 'chercher', 'Voir les '.count($membres).' vaisseaux', false, 'md3-button--tonal') ?>
        </div>
    </div>
    <?php if($peutEmbarquer){ ?>
    <div class="panneau-action" data-panneau="embarquer" hidden>
        <form class="systeme-details__corps" method="POST" action="?p=embarquer" data-curseurs-non-nuls>
            <?php foreach($identifiants as $identifiant){ ?>
            <input type="hidden" name="vaisseaux[]" value="<?= $identifiant ?>" />
            <?php } ?>
            <?= csrfField() ?>
            <?php foreach($capacites as $typeEmbarque => $cle){ if($infos[$cle] === 0){ continue; } $place = max(0, min($capaciteTotale[$typeEmbarque] - $embarquesTotal[$typeEmbarque], $libresGroupe[$typeEmbarque] ?? 0)); ?>
            <div class="ligne-jeu">
                <span class="ligne-jeu__info"><?= Icone::html(Vaisseau::CATALOGUE[$typeEmbarque]['icone']) ?><?= Vaisseau::CATALOGUE[$typeEmbarque]['nom'] ?></span>
                <?= Vue::curseur('nombre['.$typeEmbarque.']', 0, $place, 0, 'Nombre à embarquer sur le groupe : '.Vaisseau::CATALOGUE[$typeEmbarque]['nom']) ?>
            </div>
            <?php } ?>
            <div class="ligne-jeu">
                <?= Vue::boutonIcone('embarquer', 'Embarquer', false, 'md3-button--tonal md3-button--plus', ' disabled') ?>
            </div>
        </form>
    </div>
    <?php } ?>
    <?php if(array_sum($embarquesTotal) > 0){ ?>
    <div class="panneau-action" data-panneau="debarquer" hidden>
        <form class="systeme-details__corps" method="POST" action="?p=debarquer" data-curseurs-non-nuls>
            <?php foreach($identifiants as $identifiant){ ?>
            <input type="hidden" name="vaisseaux[]" value="<?= $identifiant ?>" />
            <?php } ?>
            <?= csrfField() ?>
            <?php foreach($capacites as $typeEmbarque => $cle){ if($infos[$cle] === 0){ continue; } ?>
            <div class="ligne-jeu">
                <span class="ligne-jeu__info"><?= Icone::html(Vaisseau::CATALOGUE[$typeEmbarque]['icone']) ?><?= Vaisseau::CATALOGUE[$typeEmbarque]['nom'] ?></span>
                <?= Vue::curseur('nombre['.$typeEmbarque.']', 0, $embarquesTotal[$typeEmbarque], 0, 'Nombre à débarquer du groupe : '.Vaisseau::CATALOGUE[$typeEmbarque]['nom']) ?>
            </div>
            <?php } ?>
            <div class="ligne-jeu">
                <?= Vue::boutonIcone('decharger', 'Débarquer', false, 'md3-button--tonal md3-button--moins', ' disabled') ?>
            </div>
        </form>
    </div>
    <?php } ?>
    <div class="panneau-action groupe-vaisseau__liste" data-panneau="liste" hidden>
        <?php foreach($membres as $vaisseau){ $avecVoyage = false; $avecCase = false; require 'inc/vaisseauNomme.php'; } ?>
    </div>
</div>
