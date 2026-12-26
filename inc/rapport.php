<?php $bataille = EcranDeBataille::apres($rapport); ?>
<div class="voile-de-bataille rapport" role="dialog" aria-modal="true" aria-label="<?= htmlspecialchars($rapport['titre']) ?>" hidden>
    <?php require 'inc/bataille.php'; ?>
    <?= Vue::rangDuRapport($rang, $nombreDeRapports) ?>
    <?php if(isset($rapport['scene'])){ ?>
    <button type="button" class="plaque rapport__passer">Passer</button>
    <script type="application/json" class="rapport__scene"><?= Tools::jsonDePage($rapport) ?></script>
    <?php } ?>
</div>
