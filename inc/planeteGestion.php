<?php
$constructions = $planete->constructionsEnCours();
$lieuxDOrdres = $planete->lieuxDOrdres($Joueur->id_camp);
$etatDuChantier = Vue::fraction($planete->slot - $planete->emplacementsLibres(), $planete->slot);
if(count($constructions) > 0){
    $etatDuChantier = Vue::decompte($constructions[0]->fin);
}
?>
<div class="rubrique" id="rubrique-batiments" data-rubrique="batiments">
<section class="panneau base" id="batiments" data-rubriques="base">
    <nav class="base__plan" aria-label="Bâtiments construits">
        <?php
        foreach($lieuxDOrdres as $lieu){
            $infosLieu = Batiment::CATALOGUE[$lieu];
            $sortie = $planete->prochaineSortie($Joueur, $lieu);
            $etat = count($planete->fileDe($lieu)) > 0 ? Vue::EN_PAUSE : 'Libre';
            if($sortie !== null){
                $etat = Vue::decompte($sortie);
            }
            echo Vue::caseDeCatalogue(Batiment::ANCRE_ATELIER.$lieu, Vue::visuel('batiment', $infosLieu['icone'], $infosLieu['icone']), $infosLieu['court'], $etat, $planete->nombre($lieu), false);
        }
        echo Vue::caseDeCatalogue('chantier', Vue::visuel('batiment', Icone::CONSTRUIRE, Icone::CONSTRUIRE), 'Construire', $etatDuChantier, 0, false);
        ?>
    </nav>
    <?php foreach($lieuxDOrdres as $lieu){ ?>
    <div class="rubrique atelier" id="<?= Batiment::ANCRE_ATELIER.$lieu ?>" data-rubrique="<?= Batiment::ANCRE_ATELIER.$lieu ?>" role="region" aria-label="<?= Batiment::CATALOGUE[$lieu]['nom'] ?>">
        <?php require 'inc/atelier.php'; ?>
    </div>
    <?php } ?>
    <div class="rubrique atelier" id="chantier" data-rubrique="chantier">
        <?php require 'inc/chantier.php'; ?>
    </div>
</section>
</div>
