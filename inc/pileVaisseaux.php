<?php
// Ships without a name, piled up by type: they travel by number.
$infos = Vaisseau::CATALOGUE[$type];
$vieMaximale = Vaisseau::vieMax($type, $Joueur->id_camp);
$usure = $usureDesPiles[$planete->id][$type];
$santeDeLaPile = array('vie' => $vieMaximale - (int) $usure->degats, 'maximum' => $vieMaximale);
$chargeComplete = $nombre * Vaisseau::munitionsMax($type);
$munitions = Vue::munitions(array('reste' => $chargeComplete - (int) $usure->munitions_tirees, 'maximum' => $chargeComplete));
$nomDeLaPile = $infos['nom'].($munitions === '' ? '' : '<br>'.$munitions);
$demontable = !$Joueur->enTuto();
$visuelPile = Vue::visuelVaisseau($type, $Joueur->id_camp, $santeDeLaPile, $nombre);
?>
<div class="hors-creation" data-bloc>
<?php
if($type === Vaisseau::RECONNAISSANCE){
    $champsDeLExpedition = array(
        'depart' => $planete->id,
        'destination' => Vaisseau::DESTINATION_EXPLORATION,
        'nombre['.Vaisseau::RECONNAISSANCE.']' => 1,
    );
    $lienDeLaReconnaissance = Page::lien(Page::CARTE, array('ordre' => $planete->id, 'type' => $type));
?>
<div class="ligne-jeu">
    <span class="ligne-jeu__info"><?= $visuelPile ?><?= $infos['nom'] ?></span>
    <div class="actions-icones">
        <?php if($demontable){ ?>
        <?= Vue::basculeDemonter() ?>
        <?php } ?>
        <?= Vue::formulaire(Page::DEPLACER, $champsDeLExpedition, '') ?>
            <?= Vue::boutonIcone(Icone::CHERCHER, 'Chercher', false, Vue::BOUTON_TONAL, Tuto::cible(Tuto::CLE_CHERCHER)) ?>
        </form>
        <?= Vue::lienIcone($lienDeLaReconnaissance, Icone::RECONNAITRE, 'Reconnaître', false, '', Tuto::cible(Tuto::CLE_VOYAGER.$type)) ?>
    </div>
</div>
<?php
}
else{
    $minimumVoyage = min($nombre, Tuto::voyageImpose($Joueur, $type) ?? 1);
    // Fighters sent one at a time would each fight alone on arrival.
    $nombrePropose = in_array($type, Combat::LEGERS, true) ? $nombre : $minimumVoyage;
?>
<form class="ligne-jeu" method="GET" action="index.php">
    <input type="hidden" name="p" value="<?= Page::CARTE ?>" />
    <input type="hidden" name="ordre" value="<?= $planete->id ?>" />
    <input type="hidden" name="type" value="<?= $type ?>" />
    <span class="ligne-jeu__info"><?= $visuelPile ?><span><?= $nomDeLaPile ?></span></span>
    <?php if($minimumVoyage < $nombre){ ?>
    <?= Vue::curseur('nombre', $minimumVoyage, $nombre, $nombrePropose, 'Nombre à faire voyager : '.$infos['nom']) ?>
    <?php } else { ?>
    <input type="hidden" name="nombre" value="<?= $nombre ?>" />
    <?php } ?>
    <div class="actions-icones">
        <?php if($demontable){ ?>
        <?= Vue::basculeDemonter() ?>
        <?php } ?>
        <?= Vue::boutonIcone(Icone::VOYAGER, 'Voyager', false, '', Tuto::cible(Tuto::CLE_VOYAGER_VALIDER.$type, Tuto::CLE_VOYAGER.$type)) ?>
    </div>
</form>
<?php
}
if($demontable){
    echo Vue::panneauDemonter(array('planete' => $planete->id, 'type' => $type), $nombre, $infos['nom'], Demontage::remboursement($Joueur, $type));
}
?>
</div>
