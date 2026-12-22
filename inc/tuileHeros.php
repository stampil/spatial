<?php
$nomHeros = Heros::CATALOGUE[$cleHeros]['nom'];
$infosHeros = Heros::infos($cleHeros);
$recrutement = Commande::enCours($Joueur, Commande::HEROS, $cleHeros);
$prixHeros = $planete->prixLocal($Joueur, $Joueur->prixRole(Perso::ROLE_HEROS));
$dureeRecrutement = Commande::duree($Joueur, $planete, Commande::HEROS);
?>
<div class="tuile">
    <div class="ligne-jeu__info">
        <?= Heros::portrait($cleHeros) ?>
        <div>
            <strong><?= $nomHeros ?></strong> · <?= $infosHeros['nom'] ?><br>
            <?= Vue::note(Vue::prixEtDuree($prixHeros, $dureeRecrutement)) ?><br>
            <?= Vue::note($infosHeros['effet']) ?><br>
            <?= Vue::note($infosHeros['pouvoir'].' : '.$infosHeros['action']) ?>
        </div>
    </div>
    <?php if($recrutement !== null){ ?>
    <?= Commande::progression($recrutement) ?>
    <?php } else { ?>
    <?= Vue::formulaire(Page::RECRUTER, array('planete' => $planete->id, 'role' => Perso::ROLE_HEROS, 'heros' => $cleHeros)) ?>
        <?= Vue::boutonIcone(Icone::RECRUTER, 'Recruter : '.$nomHeros, false, '', Tuto::cible(Tuto::CLE_RECRUTER.Perso::ROLE_HEROS)) ?>
    </form>
    <?php } ?>
</div>
