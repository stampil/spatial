<?php
$infosRole = Perso::ROLES[$role];
$recrutement = Commande::enCours($Joueur, Commande::PERSO, $role, $planete);
$prixRole = $planete->prixLocal($Joueur, $Joueur->prixRole($role));
$dureeRecrutement = Commande::duree($planete, Commande::PERSO);
?>
<div class="rubrique catalogue__fiche" id="<?= Perso::ANCRE_ROLE.$role ?>" data-rubrique="<?= Perso::ANCRE_ROLE.$role ?>">
    <?= Vue::visuel('role', $role, $infosRole['icone']) ?>
    <div class="catalogue__texte">
        <strong><?= $infosRole['nom'] ?></strong>
        <?php if(isset($infosRole['effet'])){ ?>
        <p><?= $infosRole['effet'] ?></p>
        <?php } ?>
        <?= Vue::note(Vue::prixEtDuree($prixRole, $dureeRecrutement)) ?>
    </div>
    <div class="catalogue__ordres">
        <?php if($recrutement !== null){ ?>
        <?= Commande::progression($recrutement) ?>
        <?php } else { ?>
        <?= Vue::formulaire(Page::RECRUTER, array('planete' => $planete->id, 'role' => $role)) ?>
            <?= Vue::boutonTexte(Icone::RECRUTER, 'Recruter', '', Tuto::cible(Perso::ANCRE_ROLE.$role)) ?>
        </form>
        <?php } ?>
    </div>
</div>
