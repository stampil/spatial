<?php if(isset($Joueur)){ ?>
<h1 class="titre-vue">Page introuvable</h1>
<?php } else { ?>
<section class="fenetre guichet">
    <h1 class="fenetre__titre">Page introuvable</h1>
    <div class="fenetre__ecran guichet__portes">
        <a class="plaque plaque--forte" href="<?= Page::lien(Page::ACCUEIL) ?>">Accueil</a>
    </div>
</section>
<?php } ?>
