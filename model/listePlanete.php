<h1 class="titre-vue"><?= Icone::html(Icone::PLANETES) ?>Colonies</h1>
<?php
$colonies = Planete::coloniesDe($Joueur->id);
$herosSurPlanete = Perso::herosParPlanete($Joueur);
if(count($colonies) === 0){
?>
<p class="md3-secondary">Vous ne gouvernez aucune planète pour l'instant.</p>
<?php } ?>
<div class="fiches">
<?php
foreach($colonies as $planete){
    require 'inc/colonie.php';
}
?>
</div>
