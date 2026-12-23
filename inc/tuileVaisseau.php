<?php
$infos = Vaisseau::CATALOGUE[$type];
$palierVaisseau = Technologie::palierRequis($type);
$niveauDeStation = Station::niveauRequis($Joueur, $type);
$prixVaisseau = $planete->prixLocal($Joueur, $Joueur->prixVaisseau($type));
$maximum = Vaisseau::maximumProductible($Joueur, $planete, $type);
$productionVerrouillee = $maximum === 0 ? ' disabled' : '';
?>
<div class="tuile">
    <div class="ligne-jeu__info">
        <?= Vue::visuelVaisseau($type, $Joueur->id_camp) ?>
        <div>
            <strong><?= $infos['nom'] ?></strong> × <?= $stock[$type] ?? 0 ?> en stock<br>
            <?php if($palierVaisseau > $Joueur->palier){ ?>
            <?= Vue::note('Palier '.$palierVaisseau.' requis') ?><br>
            <?php } ?>
            <?php if($niveauDeStation > $planete->station_niveau){ ?>
            <?= Vue::note('Station de niveau '.$niveauDeStation.' requise') ?><br>
            <?php } ?>
            <?php if(isset(Vaisseau::ATOUTS[$type])){ ?>
            <?= Vue::note(Vaisseau::ATOUTS[$type]) ?><br>
            <?php } ?>
            <?= Vue::note(Vue::prixEtDuree($prixVaisseau, Vaisseau::dureeDeProduction($Joueur, $planete, $type)).' · '.quantite('place', 'places', Effectif::places($type))) ?>
        </div>
    </div>
    <?= Vue::formulaire(Page::PRODUIRE, array('planete' => $planete->id, 'type' => $type)) ?>
        <?= Vue::curseurDeCommande($maximum, 'Nombre à produire : '.$infos['nom'], Tuto::CLE_PRODUIRE.$type) ?>
        <?= Vue::boutonIcone(Icone::PRODUIRE, 'Produire', false, Vue::BOUTON_TONAL, $productionVerrouillee.Tuto::cible(Tuto::CLE_PRODUIRE.$type)) ?>
    </form>
</div>
