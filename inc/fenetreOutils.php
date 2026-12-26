<?php
// The orders of the title bar of a planet window.
$proprietaire = $planete->gouverneur === $Joueur->id;
?>
<div class="actions-icones">
    <?php
    if($proprietaire){
        require 'inc/planeteRenommer.php';
    }
    echo Vue::lienIcone(Page::fichePlanete($planete->id), Icone::PLANETES, 'Fiche complète', false, Vue::BOUTON_TONAL);
    ?>
</div>
<?php require 'inc/planetePanneauNom.php'; ?>
