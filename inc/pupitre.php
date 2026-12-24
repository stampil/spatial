<footer class="pupitre">
    <?php require 'inc/indicateurSante.php'; ?>
    <?php if($pageAffichee === Page::ACCUEIL){ ?>
    <div class="pupitre__ecran"><?php require 'inc/reclames.php'; ?></div>
    <a class="pupitre__credit" href="<?= SONS_ADRESSE ?>" target="_blank" rel="noopener">Sons : Kenney</a>
    <?php }else{ ?>
    <p class="devise pupitre__ecran"><span><?php require 'inc/devise.php'; ?></span></p>
    <?php } ?>
</footer>
