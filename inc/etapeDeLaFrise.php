<?php
$image = Vue::DOSSIER_IMAGES.'/'.$etape['image'].'.'.Vue::EXTENSION_FOND;
?>
<article class="frise__etape">
    <div class="frise__image"<?= Vue::imageDeFond($image) ?>></div>
    <div class="frise__corps">
        <span class="frise__ere"><?= htmlspecialchars(Chronologie::ERES[$etape['ere']]) ?></span>
        <h2 class="frise__titre"><span class="frise__date"><?= htmlspecialchars($etape['date']) ?></span> <?= htmlspecialchars($etape['titre']) ?></h2>
        <p class="frise__texte"><?= htmlspecialchars($etape['texte']) ?></p>
        <?php if($etape['date'] === UNIVERS_ANNEE_2099){ ?>
        <a class="frise__porte" href="<?= UNIVERS_ADRESSE_2099 ?>" target="_blank" rel="noopener">Époque jouable ici</a>
        <?php } elseif($etape['date'] === UNIVERS_ANNEE_JEU){ ?>
        <a class="frise__porte" href="<?= Page::lien(Page::INSCRIPTION) ?>">Époque jouable ici</a>
        <?php } ?>
    </div>
</article>
