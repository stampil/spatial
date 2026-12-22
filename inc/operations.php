<?php foreach(Operation::possibles($Joueur, $planete) as $operation){ ?>
<form method="POST" action="?p=combattre">
    <input type="hidden" name="planete" value="<?= $planete->id ?>" />
    <input type="hidden" name="action" value="<?= $operation['action'] ?>" />
    <?= csrfField() ?>
    <?= Vue::boutonTexte($operation['icone'], $operation['libelle'], '', ' data-tuto="'.$operation['cle'].'"') ?>
    <?php if($operation['action'] === ArmeUltime::ACTION_ATTAQUER){ ?>
    <span class="md3-secondary">réussite <?= ArmeUltime::chance($Joueur, $planete) ?>&nbsp;%</span>
    <?php } ?>
</form>
<?php } ?>
<?php $obstacle = Combat::obstacleAuDebarquement($Joueur, $planete); if($obstacle !== null){ ?>
<?= Vue::pastille($obstacle, 'alerte') ?>
<?php } ?>
