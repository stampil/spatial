<?php
if($proprietaire){
    foreach($planete->lieuxDOrdres($Joueur->id_camp) as $lieu){
        $infosLieu = Batiment::CATALOGUE[$lieu];
        $file = $planete->fileDe($lieu);
        $sortie = $planete->prochaineSortie($Joueur, $lieu);
        $etat = count($file) > 0 ? Vue::EN_PAUSE : 'Libre';
        if($sortie !== null){
            $etat = Vue::decompteDeFenetre($sortie);
        }
        if(count($file) > 0){
            $etat = $file[0]['restants'].' × '.Vaisseau::CATALOGUE[$file[0]['type']]['nom'].' · '.$etat;
        }
        $visuel = Vue::visuel('batiment', $infosLieu['icone'], $infosLieu['icone']);
        echo Vue::ligneDeFenetre($lienDeLaPlanete.'#atelier-'.$lieu, $visuel, $infosLieu['court'].' × '.$planete->nombre($lieu), $etat);
    }
    $chantiers = $planete->constructionsEnCours();
    $etatDuChantier = Vue::fraction($planete->slot - $planete->emplacementsLibres(), $planete->slot);
    if(count($chantiers) > 0){
        $etatDuChantier = Vue::decompteDeFenetre($chantiers[0]->fin);
    }
    echo Vue::ligneDeFenetre($lienDeLaPlanete.'#chantier', Vue::visuel('batiment', Icone::CONSTRUIRE, Icone::CONSTRUIRE), 'Construire', $etatDuChantier);
}
elseif($analyse !== null){
    $visuel = Vue::visuel('batiment', Icone::USINE_LEGERE, Icone::USINE_LEGERE);
    echo Vue::ligneDeFenetre($lienDeLaPlanete, $visuel, quantite('usine', 'usines', $analyse['usines'] ?? 0), 'Analyse du '.Vue::instant($analyse['le']));
}
