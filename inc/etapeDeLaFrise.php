<?php
// The events stand on the left and on the right in turn.
$aDroite = $rang % 2 === 1;
?>
<article class="frise__etape<?= $aDroite ? ' frise__etape--droite' : '' ?>" data-ere="<?= $etape['ere'] ?>" data-annee="<?= Chronologie::annee($etape) ?>">
    <span class="frise__noeud" aria-hidden="true"></span>
    <div class="frise__carte">
        <div class="frise__vue">
            <img class="frise__image" src="<?= Chronologie::image($etape) ?>" alt="" loading="lazy">
            <span class="frise__date"><?= htmlspecialchars($etape['date']) ?></span>
        </div>
        <div class="frise__corps">
            <h3 class="frise__titre"><?= htmlspecialchars($etape['titre']) ?></h3>
            <p class="frise__texte"><?= htmlspecialchars($etape['texte']) ?></p>
            <?php if($etape['date'] === UNIVERS_ANNEE_2099){ ?>
            <a class="plaque" href="<?= UNIVERS_ADRESSE_2099 ?>" target="_blank" rel="noopener">Époque jouable ici</a>
            <?php } ?>
        </div>
    </div>
</article>
