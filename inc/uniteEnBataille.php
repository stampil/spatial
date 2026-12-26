<span class="unite-engagee<?= $unite['reste'] === 0 ? ' unite-engagee--absente' : '' ?>" data-infobulle="<?= htmlspecialchars($unite['nom']) ?>">
    <?php if($unite['bouclier'] !== null){ ?>
    <span class="vie vie--bouclier"><span class="vie__remplissage" style="width:<?= $unite['bouclier'] ?>%"></span></span>
    <?php } ?>
    <?php if($unite['reste'] > 0){ ?>
    <span class="vie"><span class="vie__remplissage" style="width:<?= $unite['vie'] ?>%"></span></span>
    <?php } ?>
    <?= $unite['visuel'] ?>
    <span class="unite-engagee__nombre"><?= $unite['reste'] ?><?php if($unite['perdues'] > 0){ ?><span class="unite-engagee__pertes">−<?= $unite['perdues'] ?></span><?php } ?></span>
</span>
