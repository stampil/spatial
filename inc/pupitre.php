<footer class="pupitre">
    <?php require 'inc/indicateurSante.php'; ?>
    <?php if($pageAffichee === Page::ACCUEIL){ ?>
    <div class="pupitre__ecran"><?php require 'inc/reclames.php'; ?></div>
    <?php }else{ ?>
    <p class="devise pupitre__ecran"><span><?php require 'inc/devise.php'; ?></span></p>
    <?php } ?>
</footer>
