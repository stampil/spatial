<?php
$recrutement = Commande::enCours($Joueur, Commande::PERSO, $role, $planete);
$prixRole = $planete->prixLocal($Joueur, $Joueur->prixRole($role));
$dureeRecrutement = Commande::duree($Joueur, $planete, Commande::PERSO);
?>
<div class="tuile">
    <div class="ligne-jeu__info">
        <?= Vue::visuel('role', $role, $infosRole['icone']) ?>
        <div>
            <strong><?= $infosRole['nom'] ?></strong><br>
            <?= Vue::note(Vue::prixEtDuree($prixRole, $dureeRecrutement)) ?>
            <?php if(isset($infosRole['effet'])){ ?>
            <br><?= Vue::note($infosRole['effet']) ?>
            <?php } ?>
        </div>
    </div>
    <?php if($recrutement !== null){ ?>
    <?= Commande::progression($recrutement) ?>
    <?php } else { ?>
    <?= Vue::formulaire(Page::RECRUTER, array('planete' => $planete->id, 'role' => $role)) ?>
        <?= Vue::boutonIcone(Icone::RECRUTER, 'Recruter : '.$infosRole['nom'], false, '', Tuto::cible(Tuto::CLE_RECRUTER.$role)) ?>
    </form>
    <?php } ?>
</div>
