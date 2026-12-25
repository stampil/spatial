<?php
if(!empty($_SESSION[SESSION_JOUEUR])){
    header('Location: '.Page::ENTREE_JEU);
    exit();
}
$etapes = Chronologie::ETAPES;
$aujourdhui = array_pop($etapes);
$ereCourante = null;
?>
<div class="decor" aria-hidden="true">
    <div class="decor__image"></div>
    <div class="decor__image"></div>
    <div class="decor__etincelles decor__etincelles--loin" data-vitesse="0.08"></div>
    <div class="decor__etincelles decor__etincelles--pres" data-vitesse="0.3"></div>
</div>
<section class="affiche" id="affiche">
    <div class="affiche__centre">
        <h1 class="affiche__titre"><?php require 'inc/nomDuJeu.php'; ?></h1>
        <p class="devise"><?php require 'inc/devise.php'; ?></p>
        <?php require 'inc/portesDuJeu.php'; ?>
    </div>
    <a class="affiche__suite" href="#frise">L'histoire</a>
    <?php require 'inc/pupitre.php'; ?>
</section>
<section class="frise" id="frise" aria-label="Chronologie de l'univers">
    <div class="frise__barre">
        <a href="#affiche"><?php require 'inc/nomDuJeu.php'; ?></a>
        <?php require 'inc/portesDuJeu.php'; ?>
    </div>
    <div class="frise__fil" data-fin="<?= UNIVERS_ANNEE_JEU ?>">
        <div class="frise__tete" aria-hidden="true"><span class="frise__annee"></span></div>
        <div class="frise__progression" aria-hidden="true"></div>
        <?php
        foreach($etapes as $rang => $etape){
            if($etape['ere'] !== $ereCourante){
                $ereCourante = $etape['ere'];
        ?>
        <h2 class="frise__ere" data-ere="<?= $ereCourante ?>"><?= htmlspecialchars(Chronologie::ERES[$ereCourante]) ?></h2>
        <?php
            }
            require 'inc/etapeDeLaFrise.php';
        }
        ?>
    </div>
    <article class="frise__fin frise__etape" data-ere="<?= $aujourdhui['ere'] ?>" data-annee="<?= $aujourdhui['date'] ?>">
        <img class="frise__image" src="<?= Chronologie::image($aujourdhui) ?>" alt="" loading="lazy">
        <div class="frise__corps">
            <span class="frise__date"><?= $aujourdhui['date'] ?></span>
            <h2 class="frise__titre"><?= htmlspecialchars($aujourdhui['titre']) ?></h2>
            <p class="frise__texte"><?= htmlspecialchars($aujourdhui['texte']) ?></p>
            <a class="plaque plaque--forte" href="<?= Page::lien(Page::INSCRIPTION) ?>">Époque jouable ici</a>
        </div>
    </article>
</section>
