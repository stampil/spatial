<?php
$palierSuivant = $Joueur->palier + 1;
$recherchePalier = Commande::enCours($Joueur, Commande::PALIER);
$palierAchetable = Technologie::achete($Joueur)
    && $Joueur->palier < Technologie::PALIER_MAX
    && Technologie::seRechercheSur($planete, $palierSuivant);
?>
<div class="ligne-jeu">
    <span class="ligne-jeu__info"><?= Icone::html(Icone::TECHNOLOGIE) ?>Palier <?= $Joueur->palier ?></span>
    <?php
    if($recherchePalier !== null){
        echo Commande::progression($recherchePalier);
    }
    elseif($palierAchetable){
        $bouton = Vue::boutonIcone(Icone::TECHNOLOGIE, 'Acheter le palier '.$palierSuivant, false, Vue::BOUTON_TONAL, Tuto::cible(Tuto::CLE_ACHETER_PALIER));
        $dureePalier = Commande::duree($Joueur, $planete, Commande::PALIER, $palierSuivant);
        $detail = Vue::prixEtDuree(Technologie::prixDuSuivant($Joueur), $dureePalier).' · '.Technologie::debloques($Joueur, $palierSuivant);
        echo Vue::action(Page::ACHETER_PALIER, array('planete' => $planete->id), $bouton, $detail);
    }
    ?>
</div>
