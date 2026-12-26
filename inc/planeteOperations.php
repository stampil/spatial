<?php if(count(Operation::possibles($Joueur, $planete)) > 0 || Combat::obstacleAuDebarquement($Joueur, $planete) !== null){ ?>
<section class="panneau operations">
    <h2 class="panneau__titre"><?= Icone::html(Icone::CANON) ?>Opérations</h2>
    <div class="md3-actions">
        <?php require 'inc/operations.php'; ?>
    </div>
</section>
<?php } ?>
