<?php $herosSurPlanete = Perso::herosParPlanete($Joueur); ?>
<section class="panneau rangee__large">
    <h2 class="panneau__titre"><?= Icone::html(Icone::PLANETES) ?>Colonies</h2>
    <div class="defilant">
        <table class="tableau tableau--colonies">
            <thead><tr><th>Planète</th><th>Revenu</th><th>Emplacements</th><th>Défense</th><th>En cours</th></tr></thead>
            <tbody>
            <?php
            foreach($colonies as $colonie){
                require 'inc/qgColonie.php';
            }
            ?>
            </tbody>
        </table>
    </div>
</section>
