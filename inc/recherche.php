<section class="panneau" id="recherche">
    <h2 class="panneau__titre"><?= Icone::html('centre_recherche') ?>Centre de recherche<?= Vue::boutonRepli('recherche') ?></h2>
    <?php require 'inc/palier.php'; ?>
    <div class="tuiles">
    <?php foreach(Amelioration::CATALOGUE as $cleAmelioration => $infosAmelioration){ $niveauAmelioration = Amelioration::niveau($Joueur, $cleAmelioration); ?>
    <div class="tuile">
        <div class="ligne-jeu__info">
            <?= Icone::html($infosAmelioration['icone'], Vue::ICONE_STRUCTURE_TAILLE) ?>
            <div>
                <strong><?= $infosAmelioration['nom'] ?></strong> · niveau <?= $niveauAmelioration ?><br>
                <?php if($niveauAmelioration > 0){ ?><span class="md3-secondary"><?= Amelioration::effet($cleAmelioration, $niveauAmelioration) ?></span><br><?php } ?>
                <?php if($niveauAmelioration < Amelioration::NIVEAU_MAX){ ?>
                <span class="md3-secondary">Niveau <?= $niveauAmelioration + 1 ?> : <?= Amelioration::effet($cleAmelioration, $niveauAmelioration + 1) ?> · <?= $planete->prixLocal($Joueur, Amelioration::PRIX[$niveauAmelioration + 1]) ?>&nbsp;cr<?= Amelioration::PALIERS_REQUIS[$niveauAmelioration + 1] > $Joueur->palier ? ' · palier '.Amelioration::PALIERS_REQUIS[$niveauAmelioration + 1].' requis' : '' ?></span>
                <?php } ?>
            </div>
        </div>
        <?php if($niveauAmelioration < Amelioration::NIVEAU_MAX){ ?>
        <form class="action" method="POST" action="?p=rechercher">
            <input type="hidden" name="planete" value="<?= $planete->id ?>" />
            <input type="hidden" name="amelioration" value="<?= $cleAmelioration ?>" />
            <?= csrfField() ?>
            <?= Vue::boutonIcone('technologie', 'Améliorer : '.$infosAmelioration['nom'], false, 'md3-button--tonal', Amelioration::PALIERS_REQUIS[$niveauAmelioration + 1] > $Joueur->palier ? ' disabled' : '') ?>
        </form>
        <?php } ?>
    </div>
    <?php } ?>
    </div>
</section>
