<h1 class="titre-vue"><?= Icone::html('persos') ?>Persos</h1>
<?php if($Joueur->etape_tuto==1){ ?>
<details class="mission" open>
    <summary><?= Icone::html('mission') ?>Mission : découvrir votre perso</summary>
    <p class="mission__texte">Voici la liste de tous les persos disponibles. Pour l'instant il n'y a que vous, mais vous pourrez recruter par la suite des espions, diplomates et autres. Touchez votre perso ci-dessous pour ouvrir sa fiche : c'est là que vous lancerez la diplomatie.</p>
</details>
<?php } ?>
<div class="fiches">
<?php
foreach(Perso::liste($Joueur) as $ligne){
    $perso = new Perso($ligne->id);
    $couleur = (new Camp($perso->joueur->id_camp))->couleur;
    $etat = Perso::ETATS[$perso->etat()];
?>
    <section class="panneau fiche--lien perso-carte" style="--accent:<?= htmlspecialchars($couleur) ?>">
        <div class="portrait<?= $etat['variante'] === 'alerte' ? ' portrait--grise' : '' ?>">
            <?= Vue::visuel('role', $perso->role, Perso::ROLES[$perso->role]['icone']) ?>
            <span class="portrait__etat"><?= Vue::pastille($etat['libelle'], $etat['variante']) ?></span>
        </div>
        <div class="perso-carte__corps">
            <h2 class="fiche__nom"><a href="?p=affichePerso&id=<?= $perso->id ?>" data-tuto="perso <?= Tuto::CLE_PERSO.$perso->role ?>"><?= htmlspecialchars($perso->nom) ?></a></h2>
            <p class="md3-secondary"><?= htmlspecialchars($perso->getRole()) ?><?php if($perso->sur_planete !== null){ ?> · sur <?= $perso->sur_planete->getNom() ?><?php } ?></p>
            <?= Vue::etoiles('Force', $perso->FO, Perso::MAX_STARS, 'force') ?>
            <?= Vue::etoiles('Endurance', $perso->PV, Perso::MAX_STARS, 'endurance') ?>
            <?= Vue::etoiles('Diplomatie', $perso->diplomatie, Perso::MAX_STARS, 'diplomatie') ?>
        </div>
    </section>
<?php } ?>
</div>
