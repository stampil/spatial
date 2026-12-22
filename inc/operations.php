<?php
$operations = array(
    array('action' => Combat::ACTION_ENGAGER, 'cle' => Combat::ACTION_ENGAGER, 'libelle' => Combat::LIBELLE_ENGAGER, 'icone' => 'attaque', 'refus' => Combat::raisonPasDEngager($Joueur, $planete)),
    array('action' => Combat::ACTION_BOMBARDER, 'cle' => Combat::ACTION_BOMBARDER, 'libelle' => 'Bombarder', 'icone' => 'bombardier', 'refus' => Combat::raisonPasDeBombardement($Joueur, $planete)),
    array('action' => Combat::ACTION_DEBARQUER, 'cle' => Tuto::CLE_DEBARQUEMENT, 'libelle' => Combat::LIBELLE_DEBARQUER, 'icone' => 'debarquement', 'refus' => Combat::raisonPasDeDebarquement($Joueur, $planete)),
    array('action' => Combat::ACTION_RAID, 'cle' => Combat::ACTION_RAID, 'libelle' => Combat::LIBELLE_RAID, 'icone' => 'furtif', 'refus' => Combat::raisonPasDeRaid($Joueur, $planete)),
);
foreach($operations as $operation){
    if($operation['refus'] !== null){
        continue;
    }
?>
<form method="POST" action="?p=combattre">
    <input type="hidden" name="planete" value="<?= $planete->id ?>" />
    <input type="hidden" name="action" value="<?= $operation['action'] ?>" />
    <?= csrfField() ?>
    <?= Vue::boutonTexte($operation['icone'], $operation['libelle'], '', ' data-tuto="'.$operation['cle'].'"') ?>
</form>
<?php } ?>
