<?php
$palierVaisseau = Technologie::palierRequis($type);
$niveauDeStation = Station::niveauRequis($Joueur, $type);
$mention = Vue::prix($planete->prixLocal($Joueur, $Joueur->prixVaisseau($type)));
if($niveauDeStation > $planete->station_niveau){
    $mention = 'Station '.$niveauDeStation;
}
if($palierVaisseau > $Joueur->palier){
    $mention = 'Palier '.$palierVaisseau;
}
$verrouille = Vaisseau::obstacleALaProduction($Joueur, $planete, $type, 1) !== null;
echo Vue::caseDeCatalogue('unite-'.$type, Vue::visuelVaisseau($type, $Joueur->id_camp), Vaisseau::CATALOGUE[$type]['nom'], $mention, $stock[$type] ?? 0, $verrouille);
