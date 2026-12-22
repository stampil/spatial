<?php
$usine = $planete->premiereUsine();
$onglets = array('defense' => 'Défense');
if(!$Joueur->enTuto()){
    $onglets['station'] = 'Station';
}
$onglets['batiments'] = 'Bâtiments';
if($planete->nombre(Batiment::ACADEMIE) > 0){
    $onglets['academie'] = 'Académie';
}
if($planete->nombre(Batiment::CENTRE_RECHERCHE) > 0){
    $onglets['recherche'] = 'Recherche';
}
if($usine !== null){
    $onglets['usine-'.$usine] = 'Production';
}
?>
<nav class="onglets-fiche" aria-label="Sections de la planète">
    <?php foreach($onglets as $ancre => $libelle){ ?>
    <a href="#<?= $ancre ?>"><?= $libelle ?></a>
    <?php } ?>
</nav>
