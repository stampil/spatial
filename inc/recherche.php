<div class="tuiles">
    <?php
    foreach(Amelioration::CATALOGUE as $cleAmelioration => $infosAmelioration){
        $niveauActuel = Amelioration::niveau($Joueur, $cleAmelioration);
        $niveauSuivant = $niveauActuel + 1;
        $auMaximum = $niveauActuel === Amelioration::NIVEAU_MAX;
        $recherche = Commande::enCours($Joueur, Commande::AMELIORATION, $cleAmelioration);
        if(!$auMaximum){
            $prixAmelioration = $planete->prixLocal($Joueur, Amelioration::PRIX[$niveauSuivant]);
            $dureeAmelioration = Commande::duree($planete, Commande::AMELIORATION, $niveauSuivant);
            $palierAmelioration = Amelioration::PALIERS_REQUIS[$niveauSuivant];
            $palierInsuffisant = $palierAmelioration > $Joueur->palier;
            $detail = 'Niveau '.$niveauSuivant.' : '.Amelioration::effet($cleAmelioration, $niveauSuivant);
            $detail .= ' · '.Vue::prixEtDuree($prixAmelioration, $dureeAmelioration);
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
        <?php } elseif(!$auMaximum && $palierInsuffisant){ ?>
        <div class="tuile__refus"><?= Vue::pastille('Palier '.$palierAmelioration.' requis.', Vue::PASTILLE_ALERTE) ?></div>
        <?php } elseif(!$auMaximum){ ?>
        <?= Vue::formulaire(Page::RECHERCHER, array('planete' => $planete->id, 'amelioration' => $cleAmelioration)) ?>
            <?= Vue::boutonTexte(Icone::TECHNOLOGIE, 'Améliorer', Vue::BOUTON_TONAL, Tuto::cible(Batiment::ANCRE_ATELIER.$lieu)) ?>
        </form>
        <?php } ?>
    </div>
    <?php } ?>
</div>
