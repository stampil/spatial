<?php
$reparables = Vaisseau::reparables($Joueur, $planete);
if(count($reparables) > 0){
    $coutReparation = 0;
    foreach($reparables as $reparable){
        $coutReparation += Vaisseau::coutReparation($Joueur, $reparable);
    }
?>
<form method="POST" action="?p=reparer">
    <input type="hidden" name="planete" value="<?= $planete->id ?>" />
    <?= csrfField() ?>
    <?= Vue::boutonIcone('reparer', 'Réparer '.count($reparables).' '.__('vaisseau', 'vaisseaux', count($reparables)).' ('.$coutReparation.ESPACE_INSECABLE.'cr)', true, 'md3-button--tonal', ' data-tuto="reparer"') ?>
</form>
<?php } ?>
