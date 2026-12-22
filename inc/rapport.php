<?php
$illustration = $rapport['illustration'] ?? Combat::ILLUSTRATION_SPATIALE;
if(Vue::fichierFond($illustration) === null){
    $illustration = Combat::ILLUSTRATION_SPATIALE;
}
?>
<div class="md3-dialog" role="dialog" aria-modal="true" aria-label="<?= htmlspecialchars($rapport['titre']) ?>" hidden>
    <div class="md3-dialog__fenetre">
        <?= Vue::bandeau($illustration) ?>
        <h2><?= htmlspecialchars($rapport['titre']) ?></h2>
        <div class="rapport__barres"></div>
        <ol class="rapport__journal" aria-live="polite"></ol>
        <p class="rapport__bilan" hidden></p>
        <?php if(isset($rapport['id_camp'])){ ?>
        <p class="rapport__camp" hidden><?= Vue::emblemeCamp($rapport['id_camp'], Vue::ICONE_VAISSEAU_TAILLE).htmlspecialchars(Camp::nomDe($rapport['id_camp'])) ?></p>
        <?php } ?>
        <div class="md3-actions">
            <?= Vue::commandeIcone(Icone::RESOUDRE, 'Résoudre', 'rapport__resoudre') ?>
            <?= Vue::commandeIcone(Icone::PASSER, 'Passer', Vue::BOUTON_TONAL.' rapport__passer', ' hidden') ?>
            <?= Vue::commandeIcone(Icone::FERMER, 'Fermer', 'rapport__fermer', ' hidden') ?>
        </div>
    </div>
    <script type="application/json" class="rapport__donnees"><?= Tools::jsonDePage($rapport) ?></script>
</div>
