<?php
$cases = $planete->cases($Joueur);
$casesAuSol = $planete->casesAuSol($Joueur);
$classes = array('astre');
if(!$planete->exploree){
    $classes[] = 'astre--inexploree';
}
if($planete->moi){
    $classes[] = 'astre--moi';
}
$details = array_merge(array($planete->nom, $planete->statut), array_column($planete->insignes, 'libelle'));
?>
<article class="<?= implode(' ', $classes) ?>" style="--camp:<?= Insigne::couleurDe($planete->camp) ?>" data-planete="<?= $planete->id ?>" data-nom="<?= htmlspecialchars($planete->nom.' ('.Lieu::PREFIXE_SYSTEME.$systeme->nom.')') ?>" data-statut="<?= $planete->statut ?>" data-filtres="<?= implode(' ', $planete->filtres()) ?>">
    <div class="astre__ciel">
        <button type="button" class="astre__globe" data-ouvre="<?= $planete->rubriquePrincipale() ?>" data-tuto="planete-<?= $planete->id ?>" style="--part:<?= $planete->partDuDiametre() ?>;background-image:url(<?= $planete->texture() ?>)" aria-label="<?= htmlspecialchars(implode(', ', $details)) ?>"></button>
        <?php foreach(PlaneteSurLaCarte::COINS as $coin => $places){ ?>
        <div class="astre__coin astre__coin--<?= $coin ?>">
            <?php
            foreach($places as $place){
                foreach($planete->insignesDe($place) as $insigne){
            ?>
            <button type="button" class="astre__insigne" data-ouvre="<?= $planete->rubriqueDe($place) ?>" data-infobulle="<?= htmlspecialchars($insigne['libelle']) ?>" aria-label="<?= htmlspecialchars($planete->nom.', '.$insigne['libelle']) ?>"<?= isset($insigne['mienne']) ? ' data-glisser="'.$planete->id.'"'.Tuto::cible(Tuto::CLE_FLOTTE.$planete->id) : '' ?>><?= Insigne::dessinDe($insigne, 'astre__dessin') ?><?php if($insigne['nombre'] > 1){ ?><span class="astre__nombre"><?= $insigne['nombre'] ?></span><?php } ?></button>
            <?php
                }
            }
            ?>
        </div>
        <?php } ?>
    </div>
    <?php if(count($cases) > 0){ ?>
    <div class="astre__cases">
        <?php foreach($cases as $case){ ?>
        <?= Vue::caseDePlanete($case) ?>
        <?php } ?>
    </div>
    <?php
    }
    if(count($casesAuSol) > 0){
    ?>
    <div class="astre__cases astre__cases--sol">
        <?php foreach($casesAuSol as $case){ ?>
        <?= Vue::caseDePlanete($case) ?>
        <?php } ?>
    </div>
    <?php
    }
    if($planete->revolte !== null){
    ?>
    <button type="button" class="astre__revolte<?= $planete->revolte >= Planete::REVOLTE_ALERTE ? ' astre__revolte--haute' : '' ?>" data-ouvre="<?= PlaneteSurLaCarte::RUBRIQUE_DEFENSE ?>" data-infobulle="Révolte <?= Vue::pourcent($planete->revolte) ?>" style="--revolte:<?= $planete->revolte ?>%" aria-label="<?= htmlspecialchars($planete->nom) ?>, révolte <?= $planete->revolte ?> %"><span class="astre__piste"></span><?= Vue::pourcent($planete->revolte) ?></button>
    <?php } ?>
    <button type="button" class="astre__nom" data-ouvre="<?= $planete->rubriquePrincipale() ?>" tabindex="-1"><?= htmlspecialchars($planete->nom) ?></button>
    <p class="astre__etat">
        <?php if($planete->colonie !== null){ ?>
        <span class="<?= Vue::classeDuRevenu($planete->colonie->revenuNet()) ?>"><?= Vue::signe($planete->colonie->revenuNet()) ?></span>
        <?php } else { ?>
        <span><?= $planete->mention() ?></span>
        <?php } ?>
        <?php if($planete->corruption !== null){ ?>
        <button type="button" class="astre__corruption" data-ouvre="<?= PlaneteSurLaCarte::RUBRIQUE_DEFENSE ?>"><?= Insigne::dessin(Insigne::FORMES[Insigne::CORRUPTION], 'astre__sac') ?><?= Corruption::nom($planete->corruption) ?></button>
        <?php } ?>
    </p>
</article>
