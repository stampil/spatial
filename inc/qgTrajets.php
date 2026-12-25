<?php
// Each trip as a progress bar: the fleets first, then the lone ships.
$barres = array();
foreach(Flotte::flottesDe($Joueur->id) as $flotte){
    $trajet = $flotte->enRoute();
    if($trajet !== null && $trajet->depart !== null){
        $destination = new Planete($trajet->id_destination);
        $nom = $flotte->nom.' → '.$destination->nomSimplePour($Joueur);
        $barres[] = Vue::trajet($nom, $trajet->depart, $trajet->arrivee, Icone::FLOTTE);
    }
}
$vaisseauxEnRoute = Vaisseau::enRoute($Joueur->id);
foreach($vaisseauxEnRoute as $ligne){
    if($ligne->depart === null){
        continue;
    }
    $infos = Vaisseau::CATALOGUE[$ligne->type];
    $but = $ligne->exploration ? 'exploration' : (new Planete($ligne->id_destination))->nomSimplePour($Joueur);
    $nom = $ligne->nombre.' × '.$infos['nom'].' → '.$but;
    $barres[] = Vue::trajet($nom, $ligne->depart, $ligne->arrivee, $infos['icone']);
}
?>
<section class="panneau">
    <h2 class="panneau__titre"><?= Icone::html(Icone::FUSEE) ?>En route<a class="panneau__lien" href="<?= Page::lien(Page::FLOTTES) ?>">Toutes les flottes</a></h2>
    <?php if(count($barres) === 0 && count($vaisseauxEnRoute) === 0){ ?>
    <p class="md3-secondary">Aucun vaisseau en route.</p>
    <?php } ?>
    <?= implode('', $barres) ?>
</section>
