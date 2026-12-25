<?php
$defense = Analyse::releve($Joueur, $planete);
if($defense !== null){
    require 'inc/jaugesDeDefense.php';
}
if($proprietaire){
    foreach(Batiment::DEFENSES as $batiment){
        if($planete->nombre($batiment) > 0){
            $infosLieu = Batiment::CATALOGUE[$batiment];
            $visuel = Vue::visuel('batiment', $infosLieu['icone'], $infosLieu['icone']);
            echo Vue::ligneDeFenetre($lienDeLaPlanete.'#defense', $visuel, $infosLieu['court'], '× '.$planete->nombre($batiment));
        }
    }
    if($planete->station_niveau > 0){
        $visuel = Vue::imageVaisseau(Vaisseau::STATION, $Joueur->id_camp);
        echo Vue::ligneDeFenetre($lienDeLaPlanete.'#rubrique-station', $visuel, 'Station spatiale', 'Niveau '.$planete->station_niveau);
    }
    $auSol = array_intersect_key(Vaisseau::stockLibre($planete->id, $Joueur->id), array_flip(Vaisseau::AU_SOL));
    foreach($auSol as $type => $nombre){
        echo Vue::ligneDeFenetre(Page::flottesSur($planete->id), Vue::imageVaisseau($type, $Joueur->id_camp), Vaisseau::CATALOGUE[$type]['nom'], '× '.$nombre);
    }
    $persos = Perso::aTerreSur($Joueur, $planete);
    require 'inc/lignesDePersos.php';
}
elseif($analyse !== null){
    $campApparent = $planete->campPour($Joueur);
    require 'inc/planeteAnalyse.php';
?>
<div class="fenetre__actions"><?= Vue::lienTexte($lienDeLaPlanete, Icone::CANON, 'Opérations', Vue::BOUTON_TONAL) ?></div>
<?php
}
