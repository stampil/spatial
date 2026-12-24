<?php
$infosHeros = Heros::infos($cleHeros);
$recrutement = Commande::enCours($Joueur, Commande::HEROS, $cleHeros);
$dureeRecrutement = Commande::duree($Joueur, $planete, Commande::HEROS);
?>
<div class="rubrique catalogue__fiche" id="heros-<?= $cleHeros ?>" data-rubrique="heros-<?= $cleHeros ?>">
    <?= Heros::portrait($cleHeros) ?>
    <div class="catalogue__texte">
        <strong><?= Heros::CATALOGUE[$cleHeros]['nom'] ?></strong> · <?= $infosHeros['nom'] ?>
        <p><?= $infosHeros['effet'] ?><br><?= $infosHeros['pouvoir'] ?> : <?= $infosHeros['action'] ?></p>
        <?= Vue::note(Vue::prixEtDuree($prixHeros, $dureeRecrutement)) ?>
    </div>
    <div class="catalogue__ordres">
        <?php if($recrutement !== null){ ?>
        <?= Commande::progression($recrutement) ?>
        <?php } else { ?>
        <?= Vue::formulaire(Page::RECRUTER, array('planete' => $planete->id, 'role' => Perso::ROLE_HEROS, 'heros' => $cleHeros)) ?>
            <?= Vue::boutonTexte(Icone::RECRUTER, 'Recruter', '', Tuto::cible(Tuto::CLE_RECRUTER.Perso::ROLE_HEROS)) ?>
        </form>
        <?php } ?>
    </div>
</div>
