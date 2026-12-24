<?php
$usines = array();
foreach(array_keys(Batiment::CATALOGUE) as $usine){
    $types = Vaisseau::typesPour($usine, $Joueur->id_camp);
    if(count($types) > 0 && $planete->nombre($usine) > 0){
        $usines[$usine] = $types;
    }
}
?>
<div class="rubrique" id="rubrique-production" data-rubrique="production">
<section class="panneau" id="production">
    <?php
    foreach(Vaisseau::enFile($planete->id) as $ligne){
        $complement = '';
        if($ligne['en_pause']){
            $complement = $planete->sousBlocus() ? ' · blocus' : ' · crédits insuffisants';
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
    <div class="catalogue catalogue--large" data-rubriques="catalogue-unites">
        <nav class="catalogue__choix" aria-label="Unités">
            <?php foreach($usines as $usine => $types){ ?>
            <h2 class="catalogue__famille"><?= Batiment::CATALOGUE[$usine]['court'] ?> × <?= $planete->nombre($usine) ?></h2>
            <div class="catalogue__cases">
                <?php
                foreach($types as $type){
                    require 'inc/caseVaisseau.php';
                }
                ?>
            </div>
            <?php } ?>
        </nav>
        <?php
        foreach(array_merge(...array_values($usines)) as $type){
            require 'inc/tuileVaisseau.php';
        }
        ?>
    </div>
</section>
</div>
