<?php $recrutement = Commande::enCours($Joueur, Commande::PERSO, $role, $planete); ?>
<div class="tuile">
    <div class="ligne-jeu__info">
        <?= Vue::visuel('role', $role, $infosRole['icone']) ?>
        <div>
            <strong><?= $infosRole['nom'] ?></strong><br>
            <span class="md3-secondary"><?= $planete->prixLocal($Joueur, $Joueur->prixRole($role)) ?>&nbsp;cr · <?= gmdate('i:s', Commande::duree($Joueur, $planete, Commande::PERSO)) ?></span>
            <?php if(isset($infosRole['effet'])){ ?><br><span class="md3-secondary"><?= $infosRole['effet'] ?></span><?php } ?>
        </div>
    </div>
    <?php if($recrutement !== null){ ?>
    <?= Commande::progression($recrutement) ?>
    <?php } else { ?>
    <form class="action" method="POST" action="?p=recruter">
        <input type="hidden" name="planete" value="<?= $planete->id ?>" />
        <input type="hidden" name="role" value="<?= $role ?>" />
        <?= csrfField() ?>
        <?= Vue::boutonIcone('recruter', 'Recruter : '.$infosRole['nom'], false, '', ' data-tuto="'.Tuto::CLE_RECRUTER.$role.'"') ?>
    </form>
    <?php } ?>
</div>
