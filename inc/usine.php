<?php
$idUsine = 'usine-'.$usine;
$enProduction = Vaisseau::nombreEnProduction($planete->id, $usine);
$titreUsine = $infosUsine['nom'].' × '.$planete->nombre($usine).' ('.$enProduction.' en production)';
?>
<section class="panneau" id="<?= $idUsine ?>">
    <h2 class="panneau__titre"><?= Icone::html($infosUsine['icone']).$titreUsine.Vue::boutonRepli($idUsine) ?></h2>
    <?php
    foreach($file as $ligne){
        if(Vaisseau::CATALOGUE[$ligne['type']]['usine'] !== $usine){
            continue;
        }
        $complement = '';
        if($ligne['en_pause']){
            $complement = $blocus ? ' · blocus' : ' · crédits insuffisants';
        }
    ?>
    <div class="file-production">
        <?= Vue::production($ligne, $complement) ?>
        <?php if(!$ligne['reparation']){ ?>
        <?= Vue::formulaire(Page::ANNULER_PRODUCTION, array('planete' => $planete->id, 'type' => $ligne['type']), '') ?>
            <?= Vue::boutonIcone(Icone::FERMER, 'Annuler', false, Vue::BOUTON_TONAL) ?>
        </form>
        <?php } ?>
    </div>
    <?php } ?>
    <div class="tuiles">
    <?php
    foreach($types as $type){
        require 'inc/tuileVaisseau.php';
    }
    ?>
    </div>
</section>
