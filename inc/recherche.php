<section class="panneau" id="recherche">
    <h2 class="panneau__titre"><?= Icone::html(Icone::CENTRE_RECHERCHE) ?>Centre de recherche<?= Vue::boutonRepli('recherche') ?></h2>
    <?php require 'inc/palier.php'; ?>
    <div class="tuiles">
    <?php foreach(Amelioration::CATALOGUE as $cleAmelioration => $infosAmelioration){ $niveauAmelioration = Amelioration::niveau($Joueur, $cleAmelioration); $recherche = Commande::enCours($Joueur, Commande::AMELIORATION, $cleAmelioration); ?>
    <div class="tuile">
        <div class="ligne-jeu__info">
            <?= Icone::html($infosAmelioration['icone'], Vue::ICONE_STRUCTURE_TAILLE) ?>
            <div>
                <strong><?= $infosAmelioration['nom'] ?></strong> · niveau <?= $niveauAmelioration ?><br>
                <?php if($niveauAmelioration > 0){ ?><span class="md3-secondary"><?= Amelioration::effet($cleAmelioration, $niveauAmelioration) ?></span><br><?php } ?>
                <?php if($niveauAmelioration < Amelioration::NIVEAU_MAX){ ?>
                <span class="md3-secondary">Niveau <?= $niveauAmelioration + 1 ?> : <?= Amelioration::effet($cleAmelioration, $niveauAmelioration + 1) ?> · <?= $planete->prixLocal($Joueur, Amelioration::PRIX[$niveauAmelioration + 1]) ?>&nbsp;cr · <?= gmdate('i:s', Commande::duree($Joueur, $planete, Commande::AMELIORATION, $niveauAmelioration + 1)) ?><?= Amelioration::PALIERS_REQUIS[$niveauAmelioration + 1] > $Joueur->palier ? ' · palier '.Amelioration::PALIERS_REQUIS[$niveauAmelioration + 1].' requis' : '' ?></span>
                <?php } ?>
            </div>
        </div>
        <?php if($recherche !== null){ ?>
        <?= Commande::progression($recherche) ?>
        <?php } elseif($niveauAmelioration < Amelioration::NIVEAU_MAX){ ?>
        <?= Vue::formulaire(Page::RECHERCHER, array('planete' => $planete->id, 'amelioration' => $cleAmelioration)) ?>
            <?= Vue::boutonIcone(Icone::TECHNOLOGIE, 'Améliorer : '.$infosAmelioration['nom'], false, 'md3-button--tonal', Amelioration::PALIERS_REQUIS[$niveauAmelioration + 1] > $Joueur->palier ? ' disabled' : '') ?>
        </form>
        <?php } ?>
    </div>
    <?php } ?>
    </div>
</section>
