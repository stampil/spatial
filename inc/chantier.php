<?php
// What can be built on the planet, and what is being built.
$enChantier = array_column($constructions, 'batiment');
$familles = array();
foreach(Batiment::FAMILLES as $famille => $titre){
    if($famille === Batiment::AU_SOL){
        if($Joueur->enTuto()){
            continue;
        }
        $defensesAuSol = Batiment::EMPLACEMENTS_TERRAIN - $planete->emplacementsPour(true);
        $titre .= ' · '.Vue::fraction($defensesAuSol, Batiment::EMPLACEMENTS_TERRAIN);
    }
    foreach(Batiment::deLaFamille($famille) as $batiment){
        if($planete->accueille($batiment)){
            $familles[$titre][] = $batiment;
        }
    }
}
?>
<div class="files">
<?php
foreach($constructions as $construction){
    $infos = Batiment::CATALOGUE[$construction->batiment];
    $nomDuChantier = $infos['nom'].' · '.quantite('restant', 'restants', $construction->restants);
    echo Vue::progression($nomDuChantier, strtotime($construction->fin) - time(), (int) $construction->duree, $infos['icone']);
}
?>
</div>
<div class="catalogue" data-rubriques="catalogue-batiments">
    <nav class="catalogue__choix" data-pages="catalogue-batiments" aria-label="Bâtiments">
        <?php foreach($familles as $titre => $batiments){ ?>
        <h2 class="catalogue__famille"><?= $titre ?></h2>
        <div class="catalogue__cases">
            <?php
            foreach($batiments as $batiment){
                require 'inc/caseBatiment.php';
            }
            ?>
        </div>
        <?php } ?>
    </nav>
    <?php
    foreach(array_merge(...array_values($familles)) as $batiment){
        require 'inc/tuileBatiment.php';
    }
    ?>
</div>
