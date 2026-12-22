<h1 class="titre-vue"><?= Icone::html(Icone::PERSOS) ?>Persos</h1>
<div class="fiches">
<?php
foreach(Perso::liste($Joueur) as $ligne){
    $perso = new Perso($ligne->id);
    $couleur = (new Camp($perso->joueur->id_camp))->couleur;
    $etat = Perso::ETATS[$perso->etat()];
?>
    <section class="panneau fiche--lien perso-carte" style="--accent:<?= htmlspecialchars($couleur) ?>">
        <div class="portrait<?= $etat['variante'] === 'alerte' ? ' portrait--grise' : '' ?>">
            <?= $perso->visuel() ?>
            <span class="portrait__etat"><?= Vue::pastille($etat['libelle'], $etat['variante']) ?></span>
        </div>
        <div class="perso-carte__corps">
            <h2 class="fiche__nom"><a href="<?= Page::perso($perso->id) ?>" data-tuto="<?= Tuto::CLE_UN_PERSO.' '.Tuto::CLE_PERSO.$perso->role ?>"><?= htmlspecialchars($perso->nom) ?></a></h2>
            <p class="md3-secondary"><?= htmlspecialchars($perso->getRole()) ?><?php if($perso->sur_planete !== null){ ?> · sur <?= $perso->sur_planete->getNom() ?><?php } ?></p>
            <?php if($perso->polyvalent()){ ?>
            <?= Vue::etoiles('Force', $perso->FO, Perso::MAX_STARS, 'force') ?>
            <?= Vue::etoiles('Endurance', $perso->PV, Perso::MAX_STARS, 'endurance') ?>
            <?= Vue::etoiles('Diplomatie', $perso->diplomatie, Perso::MAX_STARS, 'diplomatie') ?>
            <?php } ?>
        </div>
    </section>
<?php } ?>
</div>
