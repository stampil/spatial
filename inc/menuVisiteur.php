<?php if($pageAffichee !== Page::ACCUEIL){ ?>
<header class="enseigne">
    <a href="<?= Page::lien(Page::ACCUEIL) ?>"><?php require 'inc/nomDuJeu.php'; ?></a>
</header>
<?php } ?>
