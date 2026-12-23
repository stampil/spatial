<?php
if(!empty($_SESSION[SESSION_JOUEUR])){
    header('Location: '.Page::ENTREE_JEU);
    exit();
}
?>
<div class="affiche">
    <h1 class="affiche__titre"><?php require 'inc/nomDuJeu.php'; ?></h1>
    <p class="devise affiche__devise"><?php require 'inc/devise.php'; ?></p>
    <div class="affiche__portes">
        <a class="plaque plaque--forte" href="<?= Page::lien(Page::INSCRIPTION) ?>">S'inscrire</a>
        <a class="plaque" href="<?= Page::lien(Page::CONNEXION) ?>">Se connecter</a>
    </div>
</div>
<section class="frise" aria-label="Chronologie de l'univers">
    <button type="button" class="frise__fleche frise__fleche--avant" aria-label="Époques précédentes" hidden>‹</button>
    <div class="frise__defile" tabindex="0">
        <?php
        foreach(Chronologie::ETAPES as $etape){
            require 'inc/etapeDeLaFrise.php';
        }
        ?>
    </div>
    <button type="button" class="frise__fleche frise__fleche--apres" aria-label="Époques suivantes" hidden>›</button>
</section>
