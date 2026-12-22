<section class="panneau" id="recherche">
    <h2 class="panneau__titre"><?= Icone::html(Icone::CENTRE_RECHERCHE) ?>Centre de recherche<?= Vue::boutonRepli('recherche') ?></h2>
    <?php require 'inc/palier.php'; ?>
    <div class="tuiles">
    <?php
    foreach(Amelioration::CATALOGUE as $cleAmelioration => $infosAmelioration){
        $niveauActuel = Amelioration::niveau($Joueur, $cleAmelioration);
        $niveauSuivant = $niveauActuel + 1;
        $auMaximum = $niveauActuel === Amelioration::NIVEAU_MAX;
        $recherche = Commande::enCours($Joueur, Commande::AMELIORATION, $cleAmelioration);
        if(!$auMaximum){
            $prixAmelioration = $planete->prixLocal($Joueur, Amelioration::PRIX[$niveauSuivant]);
            $dureeAmelioration = Commande::duree($Joueur, $planete, Commande::AMELIORATION, $niveauSuivant);
            $palierAmelioration = Amelioration::PALIERS_REQUIS[$niveauSuivant];
            $palierInsuffisant = $palierAmelioration > $Joueur->palier;
            $detail = 'Niveau '.$niveauSuivant.' : '.Amelioration::effet($cleAmelioration, $niveauSuivant);
            $detail .= ' · '.Vue::prixEtDuree($prixAmelioration, $dureeAmelioration);
            if($palierInsuffisant){
                $detail .= ' · palier '.$palierAmelioration.' requis';
            }
        }
    ?>
    <div class="tuile">
        <div class="ligne-jeu__info">
            <?= Icone::html($infosAmelioration['icone'], Vue::ICONE_STRUCTURE_TAILLE) ?>
            <div>
                <strong><?= $infosAmelioration['nom'] ?></strong> · niveau <?= $niveauActuel ?><br>
                <?php if($niveauActuel > 0){ ?>
                <?= Vue::note(Amelioration::effet($cleAmelioration, $niveauActuel)) ?><br>
                <?php } ?>
                <?php if(!$auMaximum){ ?>
                <?= Vue::note($detail) ?>
                <?php } ?>
            </div>
        </div>
        <?php if($recherche !== null){ ?>
        <?= Commande::progression($recherche) ?>
        <?php } elseif(!$auMaximum){ ?>
        <?= Vue::formulaire(Page::RECHERCHER, array('planete' => $planete->id, 'amelioration' => $cleAmelioration)) ?>
            <?= Vue::boutonIcone(Icone::TECHNOLOGIE, 'Améliorer : '.$infosAmelioration['nom'], false, Vue::BOUTON_TONAL, $palierInsuffisant ? ' disabled' : '') ?>
        </form>
        <?php } ?>
    </div>
    <?php } ?>
    </div>
</section>
