<div class="reclames">
    <?php foreach(Reclame::liste() as $rang => $reclame){ ?>
    <a class="reclame reclame--<?= $reclame['cle'] ?><?= $rang === 0 ? ' reclame--visible' : '' ?>" href="<?= $reclame['adresse'] ?>"<?= $reclame['externe'] ? ' target="_blank" rel="noopener"' : '' ?><?= Vue::imageDeFond(Reclame::image($reclame['cle'])) ?>>
        <span>
            <span class="reclame__nom"><?= $reclame['nom'] ?> <span class="reclame__accent"><?= $reclame['accent'] ?></span></span>
            <span class="reclame__accroche"><?= $reclame['accroche'] ?></span>
        </span>
        <span class="plaque plaque--forte reclame__bouton">Jouer</span>
    </a>
    <?php } ?>
</div>
