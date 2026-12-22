<?php
$image = Vue::DOSSIER_IMAGES.'/'.$etape['image'].'.'.Vue::EXTENSION_FOND;
$epoqueDuJeu = $etape['date'] === UNIVERS_ANNEE_JEU;
$classes = 'frise__etape frise__etape--'.$etape['ere'];
// The events stand on the left and on the right in turn.
$aDroite = $rang % 2 === 1;
if($aDroite){
    $classes .= ' frise__etape--droite';
}
if($epoqueDuJeu){
    $classes .= ' frise__etape--jeu';
}
?>
<article class="<?= $classes ?>">
    <div class="frise__carte">
        <div class="frise__image"<?= is_file($image) ? ' style="background-image:url('.$image.')"' : '' ?>>
            <span class="frise__date"><?= htmlspecialchars($etape['date']) ?></span>
        </div>
        <div class="frise__corps">
            <h3 class="frise__titre"><?= htmlspecialchars($etape['titre']) ?></h3>
            <p class="frise__texte"><?= htmlspecialchars($etape['texte']) ?></p>
            <?php if($etape['date'] === UNIVERS_ANNEE_2099){ ?>
            <a class="md3-button <?= Vue::BOUTON_TONAL ?>" href="<?= UNIVERS_ADRESSE_2099 ?>" target="_blank" rel="noopener">Époque jouable ici</a>
            <?php } elseif($epoqueDuJeu){ ?>
            <a class="md3-button" href="<?= Page::lien(Page::INSCRIPTION) ?>">Époque jouable ici</a>
            <?php } ?>
        </div>
    </div>
</article>
