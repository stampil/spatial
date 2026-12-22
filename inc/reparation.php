<?php
$reparables = Vaisseau::reparables($Joueur, $planete);
if(count($reparables) > 0){
    $coutReparation = 0;
    foreach($reparables as $reparable){
        $coutReparation += Vaisseau::coutReparation($Joueur, $planete, $reparable);
    }
?>
<form method="POST" action="?p=reparer">
    <input type="hidden" name="planete" value="<?= $planete->id ?>" />
    <?= csrfField() ?>
    <?php $libelleReparation = 'Réparer '.count($reparables).' '.__('vaisseau', 'vaisseaux', count($reparables)).' ('.$coutReparation.ESPACE_INSECABLE.'cr)'; ?>
    <?= $reparationEnMenu ? Vue::entreeMenu('submit', 'reparer', $libelleReparation, ' data-tuto="reparer"') : Vue::boutonIcone('reparer', $libelleReparation, true, 'md3-button--tonal', ' data-tuto="reparer"') ?>
</form>
<?php } ?>
