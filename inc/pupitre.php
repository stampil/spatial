<footer class="pupitre">
    <?php require 'inc/indicateurSante.php'; ?>
    <?php if($pageAffichee === Page::ACCUEIL){ ?>
    <div class="pupitre__ecran"><?php require 'inc/reclames.php'; ?></div>
    <?php }else{ ?>
    <p class="devise pupitre__ecran"><span><?php require 'inc/devise.php'; ?></span></p>
    <?php } ?>
    <div class="tasse" aria-hidden="true">
        <span class="tasse__ombre"></span>
        <span class="tasse__objet"></span>
        <span class="tasse__vapeur"></span>
        <span class="tasse__vapeur"></span>
        <span class="tasse__vapeur"></span>
    </div>
</footer>
