<?php
$reparables = Vaisseau::reparables($Joueur, $planete);
if(count($reparables) > 0){
    $coutReparation = 0;
    foreach($reparables as $reparable){
        $coutReparation += Vaisseau::coutReparation($Joueur, $planete, $reparable);
    }
?>
<?= Vue::formulaire(Page::REPARER, array('planete' => $planete->id), '') ?>
    <?php $libelleReparation = 'Réparer '.quantite('vaisseau', 'vaisseaux', count($reparables)).' ('.$coutReparation.ESPACE_INSECABLE.'cr)'; ?>
    <?= $reparationEnMenu ? Vue::entreeMenu('submit', Icone::REPARER, $libelleReparation, ' data-tuto="'.Tuto::CLE_REPARER.'"') : Vue::boutonIcone(Icone::REPARER, $libelleReparation, true, 'md3-button--tonal', ' data-tuto="'.Tuto::CLE_REPARER.'"') ?>
</form>
<?php } ?>
