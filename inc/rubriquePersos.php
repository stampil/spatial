<div class="rubrique" id="<?= PlaneteSurLaCarte::RUBRIQUE_PERSOS ?>" data-rubrique="persos">
    <div class="catalogue" data-rubriques="persos-<?= $planete->id ?>">
        <nav class="catalogue__choix" data-pages="persos" aria-label="Persos sur la planète"<?= count($persosSurPlace) === 1 ? ' hidden' : '' ?>>
            <div class="catalogue__cases">
                <?php
                foreach($persosSurPlace as $perso){
                    $visuel = '<span class="avatar">'.$perso->visuel().'</span>';
                    echo Vue::caseDeCatalogue(Perso::ANCRE.$perso->id, $visuel, $perso->nom, Perso::ETATS[$perso->etat()]['libelle'], 0, false, $perso->poignee());
                }
                ?>
            </div>
        </nav>
        <?php foreach($persosSurPlace as $perso){ ?>
        <section class="panneau rubrique actions-perso" id="<?= Perso::ANCRE.$perso->id ?>" data-rubrique="<?= Perso::ANCRE.$perso->id ?>">
            <div class="fiche__tete">
                <a class="avatar" href="<?= Page::perso($perso->id) ?>" aria-label="Fiche de <?= htmlspecialchars($perso->nom) ?>"<?= $perso->poignee() ?>><?= $perso->visuel() ?></a>
                <div>
                    <h2 class="fiche__nom"><?= htmlspecialchars($perso->nom) ?></h2>
                    <div class="pastilles"><?= Vue::pastille($perso->getRole()) ?></div>
                    <?php require 'inc/statutPerso.php'; ?>
                </div>
            </div>
            <?php require 'inc/actionsPerso.php'; ?>
        </section>
        <?php } ?>
    </div>
</div>
