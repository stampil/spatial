<?php
$idAffrontement = (int) ($_GET['id'] ?? 0);
$decor = Affrontement::decor($idAffrontement);
$planete = $decor['planete'];
$sortie = $planete === null ? Page::lien(Page::FLOTTES) : Page::planete($planete->id);
$classes = 'combat combat--'.$decor['lieu'];
if($decor['lieu'] === Affrontement::SOL){
    $classes .= ' combat--'.($planete === null ? Planete::SOL_DESERT : $planete->sol());
}
if($decor['zone'] !== null){
    $classes .= ' combat--'.$decor['zone'];
}
if($decor['entrainement']){
    $classes .= ' combat--entrainement';
}
$nombreDeBatiments = count($decor['batiments']);
?>
<div class="<?= $classes ?>" id="combat" data-adresse="combat.php" data-id="<?= $idAffrontement ?>" data-sortie="<?= $sortie ?>"
    data-cle-jeton="<?= CSRF_KEY ?>" data-jeton="<?= htmlspecialchars($_SESSION[CSRF_KEY]) ?>">
    <?php if($planete !== null && $decor['lieu'] === Affrontement::ESPACE){ ?>
    <div class="combat__monde"<?= Vue::imageDeFond($planete->cheminTexture()) ?>></div>
    <?php } ?>
    <?php if($nombreDeBatiments > 0){ ?>
    <div class="combat__batiments" style="--nombre:<?= $nombreDeBatiments ?>" aria-hidden="true">
        <?php foreach($decor['batiments'] as $rang => $type){
            $icone = Batiment::CATALOGUE[$type]['icone'];
        ?>
        <span class="batiment" style="--rang:<?= $rang ?>" data-touches="0">
            <?= Vue::visuel('batiment', $icone, $icone) ?>
            <?= Vue::visuel('batiment/'.Vue::DOSSIER_ABIME, $icone, $icone) ?>
            <?= Vue::visuel('batiment/'.Vue::DOSSIER_RUINE, $icone, $icone) ?>
            <span class="fumee"></span>
        </span>
        <?php } ?>
    </div>
    <?php } ?>
    <div class="combat__scene"></div>
    <div class="combat__effets" aria-hidden="true"></div>
    <div class="combat__file" role="img" aria-label="Ordre des tours"></div>
    <div class="combat__vague combat__vague--moi" role="img" hidden></div>
    <div class="combat__vague combat__vague--adverse" role="img" hidden></div>
    <p class="annonce combat__annonce" role="status" aria-live="polite" hidden></p>
    <div class="combat__viseur" hidden>
        <strong>Choisir la cible</strong>
        <button type="button" class="plaque combat__annuler">Annuler</button>
    </div>
    <section class="combat__fin fenetre" aria-label="Fin du combat" hidden>
        <h2 class="fenetre__titre"></h2>
        <div class="fenetre__ecran">
            <dl class="combat__bilan"></dl>
            <a class="plaque plaque--forte" href="<?= $sortie.'&'.Affrontement::PARAMETRE_VU.'='.$idAffrontement ?>">Rapport</a>
        </div>
    </section>
</div>
