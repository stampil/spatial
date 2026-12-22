<section class="panneau" id="usine-<?= $usine ?>">
    <h2 class="panneau__titre"><?= Icone::html($infosUsine['icone']) ?><?= $infosUsine['nom'] ?> × <?= $planete->nombre($usine) ?> (<?= Vaisseau::nombreEnProduction($planete->id, $usine) ?> en production)<?= Vue::boutonRepli('usine-'.$usine) ?></h2>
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
