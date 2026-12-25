<?php
$nommesPlanete = $nommes[$planete->id] ?? array();
$creationPossible = count($nommesPlanete) >= Flotte::VAISSEAUX_MINIMUM;
$transports = $libres[Vaisseau::TRANSPORT_PERSO] ?? 0;
?>
<section class="panneau rubrique" id="<?= Page::ANCRE_PLANETE.$planete->id ?>" data-rubrique="<?= Page::ANCRE_PLANETE.$planete->id ?>" data-minimum="<?= Flotte::VAISSEAUX_MINIMUM ?>">
    <div class="panneau__tete">
        <h2 class="panneau__titre"><?= Icone::html(Icone::FLOTTE) ?><?= $planete->getNom() ?></h2>
        <div class="actions-icones hors-creation">
            <?php
            require 'inc/operations.php';
            require 'inc/reparation.php';
            ?>
        </div>
        <div class="panneau__outils">
            <?= Vue::lienVersLaCarte($planete->id_systeme) ?>
            <?php
            if($creationPossible){
                $attributsEnregistrer = ' form="creation-flotte-'.$planete->id.'" data-flotte-enregistrer'.Tuto::cible(Tuto::CLE_ENREGISTRER_FLOTTE).' disabled';
            ?>
            <?= Vue::commandeIcone(Icone::CREER_FLOTTE, 'Créer une flotte', Vue::BOUTON_TONAL, ' data-flotte-creer'.Tuto::cible(Tuto::CLE_CREER_FLOTTE)) ?>
            <?= Vue::boutonIcone(Icone::VALIDER, 'Enregistrer la flotte', false, '', $attributsEnregistrer) ?>
            <?= Vue::commandeIcone(Icone::FERMER, 'Annuler', Vue::BOUTON_TONAL, ' data-flotte-annuler') ?>
            <?= Vue::formulaire(Page::CREER_FLOTTE, array('planete' => $planete->id), '', 'id="creation-flotte-'.$planete->id.'" hidden') ?></form>
            <?php } ?>
        </div>
    </div>
    <?php
    if($transports > 0){
        $embarques = array();
        foreach(Perso::embarques($Joueur, $planete) as $ligneEmbarque){
            $perso = new Perso($ligneEmbarque->id);
            $embarques[] = $perso->getNom();
        }
        $occupation = count($embarques).'/'.$transports * Vaisseau::CAPACITE_TRANSPORT_PERSO;
        $noms = count($embarques) === 0 ? 'aucun' : implode(', ', $embarques);
    ?>
    <p class="md3-secondary hors-creation">Persos embarqués (<?= $occupation ?>) : <?= $noms ?>. Ils partent avec le transport.</p>
    <?php } ?>
    <div class="vaisseaux-nommes">
    <?php
    foreach($nommesPlanete as $vaisseau){
        $avecVoyage = true;
        $avecCase = $creationPossible;
        require 'inc/vaisseauNomme.php';
    }
    ?>
    </div>
    <?php
    foreach($libres as $type => $nombre){
        if(!Vaisseau::estNomme($type) && !in_array($type, Vaisseau::AU_SOL, true)){
            require 'inc/pileVaisseaux.php';
        }
    }
    foreach(Vaisseau::AU_SOL as $type){
        if(($libres[$type] ?? 0) > 0){
            $munitions = Vaisseau::munitionsDeLaPile($type, $libres[$type], $usureDesPiles[$planete->id][$type]);
    ?>
    <div class="hors-creation" data-bloc>
        <div class="ligne-jeu">
            <span class="ligne-jeu__info"><?= Icone::html(Vaisseau::CATALOGUE[$type]['icone']) ?><span><?= Vaisseau::CATALOGUE[$type]['nom'] ?> × <?= $libres[$type] ?><br><?= Vue::charge('Munitions', $munitions) ?></span></span>
            <?php if(!$Joueur->enTuto()){ ?>
            <div class="actions-icones"><?= Vue::basculeDemonter() ?></div>
            <?php } ?>
        </div>
        <?php
        if(!$Joueur->enTuto()){
            echo Vue::panneauDemonter(array('planete' => $planete->id, 'type' => $type), $libres[$type], Vaisseau::CATALOGUE[$type]['nom'], Demontage::remboursement($Joueur, $type));
        }
        ?>
    </div>
    <?php
        }
    }
    ?>
</section>
