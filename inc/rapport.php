<?php
$illustration = $rapport['illustration'] ?? Combat::ILLUSTRATION_SPATIALE;
if(Vue::fichierFond($illustration) === null){
    $illustration = Combat::ILLUSTRATION_SPATIALE;
}
?>
<div class="rapport hologramme" role="dialog" aria-modal="true" aria-label="<?= htmlspecialchars($rapport['titre']) ?>" hidden>
    <div class="hologramme__gauche">
        <?= Vue::hologramme($illustration, null) ?>
        <?= isset($rapport['scene']) ? '' : Vue::rangDuRapport($rang, $nombreDeRapports) ?>
    </div>
    <div class="hologramme__droite">
        <div class="hologramme__recit">
            <?= Vue::enteteDuRapport(null, $rapport['creato']) ?>
            <h2><?= htmlspecialchars($rapport['titre']) ?></h2>
            <div class="rapport__barres"></div>
            <ol class="rapport__journal" aria-live="polite"></ol>
            <p class="rapport__bilan" hidden></p>
            <?php if(isset($rapport['id_camp'])){ ?>
            <p class="hologramme__camp rapport__camp" hidden><?= Vue::emblemeCamp($rapport['id_camp'], Vue::ICONE_VAISSEAU_TAILLE).htmlspecialchars(Camp::nomDe($rapport['id_camp'])) ?></p>
            <?php } ?>
        </div>
        <div class="hologramme__actions">
            <button type="button" class="lumiere rapport__resoudre">Résoudre</button>
            <button type="button" class="contour rapport__passer" hidden>Passer</button>
            <?= $Joueur->enTuto() ? '' : Vue::lienDuRapport($rapport) ?>
            <button type="button" class="contour rapport__fermer" hidden>Fermer</button>
        </div>
    </div>
    <script type="application/json" class="rapport__donnees"><?= Tools::jsonDePage($rapport) ?></script>
</div>
