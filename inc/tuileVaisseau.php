<?php
$infos = Vaisseau::CATALOGUE[$type];
$prixVaisseau = $planete->prixLocal($Joueur, $Joueur->prixVaisseau($type));
$maximum = Vaisseau::maximumProductible($Joueur, $planete, $type);
$obstacle = Vaisseau::obstacleALaProduction($Joueur, $planete, $type, 1);
$detail = Vue::prixEtDuree($prixVaisseau, Vaisseau::dureeDeProduction($Joueur, $planete, $type)).' · '.quantite('place', 'places', Effectif::places($type));
?>
<div class="rubrique catalogue__fiche" id="unite-<?= $type ?>" data-rubrique="unite-<?= $type ?>">
    <?= Vue::visuelVaisseau($type, $Joueur->id_camp) ?>
    <div class="catalogue__texte">
        <strong><?= $infos['nom'] ?></strong> × <?= $stock[$type] ?? 0 ?> en stock
        <?php if(isset(Vaisseau::ATOUTS[$type])){ ?>
        <p><?= Vaisseau::ATOUTS[$type] ?></p>
        <?php } ?>
        <?= Vue::note($detail) ?>
    </div>
    <div class="catalogue__ordres">
        <?php if($obstacle !== null){ ?>
        <?= Vue::pastille($obstacle, Vue::PASTILLE_ALERTE) ?>
        <?php } else { ?>
        <?= Vue::formulaire(Page::PRODUIRE, array('planete' => $planete->id, 'type' => $type)) ?>
            <?php if($maximum > 0){ ?>
            <?= Vue::curseurDeCommande($maximum, 'Nombre à produire : '.$infos['nom'], Tuto::CLE_PRODUIRE.$type) ?>
            <?php } ?>
            <?= Vue::boutonTexte(Icone::PRODUIRE, 'Produire', '', ($maximum === 0 ? ' disabled' : '').Tuto::cible(Tuto::CLE_PRODUIRE.$type)) ?>
        </form>
        <?php } ?>
    </div>
</div>
