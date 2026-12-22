<h1 class="titre-vue"><?= Icone::html('mission') ?>Camps</h1>
<?php
$comptes = array();
foreach(Classement::camps() as $ligne){
    $comptes[$ligne['id']] = $ligne['planetes'];
}
$total = array_sum($comptes);
$neutres = Classement::planetesNeutres();
$toutes = $total + $neutres;
$parts = array();
foreach(Camp::liste() as $ligneCamp){
    $parts[] = array('nom' => $ligneCamp->nom, 'couleur' => $ligneCamp->couleur, 'planetes' => $comptes[$ligneCamp->id] ?? 0);
}
$parts[] = array('nom' => Camp::SANS_CAMP_NOM, 'couleur' => Camp::SANS_CAMP_COULEUR, 'planetes' => $neutres);
?>
<?php if($toutes > 0){ ?>
<section class="panneau">
    <h2 class="panneau__titre">Contrôle de la galaxie</h2>
    <div class="repartition" role="img" aria-label="Répartition des planètes entre les camps">
        <?php foreach($parts as $part){ ?>
        <span style="width:<?= intdiv($part['planetes'] * Camp::PERCENT, $toutes) ?>%;background:<?= htmlspecialchars($part['couleur']) ?>"></span>
        <?php } ?>
    </div>
    <p class="md3-secondary repartition__legende">
        <?php foreach($parts as $part){ ?>
        <span><?= htmlspecialchars($part['nom']) ?> <?= intdiv($part['planetes'] * Camp::PERCENT, $toutes) ?>&nbsp;%</span>
        <?php } ?>
    </p>
</section>
<?php } ?>
<?php $palmares = Victoire::palmares(); if(count($palmares) > 0){ ?>
<section class="panneau">
    <h2 class="panneau__titre"><?= Icone::html('mission') ?>Palmarès<?= Vue::boutonRepli('palmares') ?></h2>
    <ul class="journal">
        <?php foreach($palmares as $victoire){ ?>
        <li><span class="journal__date"><?= htmlspecialchars($victoire->creato) ?></span><span><?= Camp::libelle((int) $victoire->id_camp) ?> · <?= htmlspecialchars(Victoire::resume($victoire)) ?></span></li>
        <?php } ?>
    </ul>
</section>
<?php } ?>
<div class="fiches fiches--remplies">
<?php
$campDuJoueur = array();
foreach(Joueur::liste() as $ligne){
    $campDuJoueur[(int) $ligne->id] = (int) $ligne->id_camp;
}
$classementParCamp = array();
foreach(Classement::joueurs() as $ligne){
    $classementParCamp[$campDuJoueur[$ligne['id']]][] = $ligne;
}
foreach(Camp::liste() as $ligne){
    $camp = new Camp($ligne->id);
    $adversaires = array();
    foreach($camp->adversaires() as $adversaire){
        array_push($adversaires, htmlspecialchars($adversaire->nom));
    }
?>
<section class="panneau" style="--accent:<?= htmlspecialchars($camp->couleur) ?>">
    <?= Vue::banniereCamp($camp->id) ?>
    <div class="fiche__tete">
        <?= Vue::emblemeCamp($camp->id, 48) ?>
        <div>
            <h2 class="fiche__nom"><?= htmlspecialchars($camp->nom) ?></h2>
            <?= Vue::pastille($camp->jouable ? 'Jouable' : 'Piloté par l\'IA', $camp->jouable ? 'ok' : '') ?>
            <?php $victoires = Victoire::nombre($camp->id); if($victoires > 0){ echo Vue::pastille($victoires.' '.__('victoire', 'victoires', $victoires), 'ok'); } ?>
        </div>
        <?= Vue::boutonRepli('camp-'.$camp->id) ?>
    </div>
    <p class="md3-secondary"><?= htmlspecialchars($camp->histoire) ?></p>
    <p><strong>Avantage :</strong> <?= htmlspecialchars($camp->avantage()) ?></p>
    <p><strong>Objectifs :</strong> <?= htmlspecialchars(implode(' · ', array_column(Victoire::objectifsDe($camp->id), 'nom'))) ?></p>
    <?= Vue::jauge('Planètes', $comptes[$camp->id], $total, 'planetes') ?>
    <?php if($camp->jouable){ $classes = $classementParCamp[$camp->id] ?? array(); ?>
    <p><strong><?= count($classes) ?> <?= __('joueur', 'joueurs', count($classes)) ?></strong></p>
    <div class="joueurs-camp">
        <?php foreach(array_slice($classes, 0, CAMP_TOP_JOUEURS) as $rang => $ligne){ $classe = new Joueur($ligne['id']); $persoPrincipal = $classe->giveMainPerso(); ?>
        <div class="joueur-camp">
            <div class="avatar" style="--accent:<?= htmlspecialchars($camp->couleur) ?>"><?= $persoPrincipal->visuel() ?></div>
            <div>
                <h3 class="fiche__nom"><a href="?p=afficheJoueur&id_joueur=<?= $classe->id ?>"><?= htmlspecialchars($classe->nom) ?></a></h3>
                <div class="pastilles">
                    <?= Vue::pastille($rang === 0 ? '1er' : ($rang + 1).'e') ?>
                    <?= Vue::pastille($ligne['planetes'].' '.__('planete', 'planetes', $ligne['planetes'])) ?>
                </div>
                <p class="md3-secondary">Flotte <?= $ligne['force'] ?></p>
            </div>
        </div>
        <?php } ?>
    </div>
    <?php } ?>
    <p class="md3-secondary">Adversaires : <?= implode(', ', $adversaires) ?></p>
</section>
<?php } ?>
</div>
