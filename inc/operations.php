<?php foreach(Operation::possibles($Joueur, $planete) as $operation){ ?>
<?= Vue::formulaire(Page::COMBATTRE, array('planete' => $planete->id, 'action' => $operation['action']), '') ?>
    <?= Vue::boutonTexte($operation['icone'], $operation['libelle'], '', ' data-tuto="'.$operation['cle'].'"') ?>
    <?php if($operation['action'] === ArmeUltime::ACTION_ATTAQUER){ ?>
    <span class="md3-secondary">réussite <?= ArmeUltime::chance($Joueur, $planete) ?>&nbsp;%</span>
    <?php } ?>
</form>
<?php } ?>
<?php $obstacle = Combat::obstacleAuDebarquement($Joueur, $planete); if($obstacle !== null){ ?>
<?= Vue::pastille($obstacle, 'alerte') ?>
<?php } ?>
