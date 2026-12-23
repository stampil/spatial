<h1 class="titre-vue"><?= Icone::html(Icone::PERSOS) ?>Persos</h1>
<div class="fiches">
<?php
foreach(Perso::liste($Joueur) as $ligne){
    $perso = new Perso($ligne->id);
    $etat = Perso::ETATS[$perso->etat()];
    $lieu = $perso->sur_planete === null ? '' : ' · sur '.$perso->sur_planete->getNom();
    $classePortrait = $etat['variante'] === Vue::PASTILLE_ALERTE ? 'portrait portrait--grise' : 'portrait';
?>
    <section class="panneau fiche--lien perso-carte" style="--accent:<?= htmlspecialchars(Camp::couleurDe($perso->joueur->id_camp)) ?>">
        <div class="<?= $classePortrait ?>">
            <?= $perso->visuel() ?>
            <span class="portrait__etat"><?= Vue::pastille($etat['libelle'], $etat['variante']) ?></span>
        </div>
        <div class="perso-carte__corps">
            <h2 class="fiche__nom"><a href="<?= Page::perso($perso->id) ?>"<?= Tuto::cible(Tuto::CLE_UN_PERSO, Tuto::CLE_PERSO.$perso->role) ?>><?= htmlspecialchars($perso->nom) ?></a><?php require 'inc/titrePerso.php'; ?></h2>
            <p class="md3-secondary"><?= htmlspecialchars($perso->getRole()).$lieu ?></p>
            <?php
            if($perso->polyvalent()){
                echo Vue::caracteristiques($perso);
            }
            ?>
        </div>
    </section>
<?php } ?>
</div>
