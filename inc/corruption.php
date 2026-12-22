<section class="panneau" id="corruption">
    <h2 class="panneau__titre"><?= Icone::html(Icone::CORROMPRE) ?>Corruption</h2>
    <p><strong><?= Corruption::nom($planete->corruption) ?></strong> <?= Vue::note(Corruption::CATALOGUE[$planete->corruption]['effet']) ?></p>
    <?php if(Corruption::part($planete) > 0){ ?>
    <p class="md3-secondary"><?= $planete->gouverneur === $Joueur->id ? '−' : '+' ?><?= Corruption::part($planete) ?>&nbsp;cr/h</p>
    <?php } ?>
    <?php if(MarcheNoir::tientUnMarche($Joueur, $planete)){ ?>
    <div class="tuiles">
    <?php
    foreach(MarcheNoir::EQUIPEMENTS as $cleEquipement => $infosEquipement){
        $livraison = Commande::enCours($Joueur, Commande::EQUIPEMENT, $cleEquipement);
        $possede = MarcheNoir::possede($Joueur, $cleEquipement);
        $prixEtDuree = $infosEquipement['prix'].ESPACE_INSECABLE.'cr · '.Tools::chrono(Commande::duree($Joueur, $planete, Commande::EQUIPEMENT));
    ?>
    <div class="tuile">
        <div class="ligne-jeu__info">
            <?= Icone::html($infosEquipement['icone'], Vue::ICONE_STRUCTURE_TAILLE) ?>
            <div>
                <strong><?= $infosEquipement['nom'] ?></strong><br>
                <?= Vue::note(MarcheNoir::effet($cleEquipement)) ?><br>
                <?= Vue::note($possede ? 'Acheté' : $prixEtDuree) ?>
            </div>
        </div>
        <?php if($livraison !== null){ ?>
        <?= Commande::progression($livraison) ?>
        <?php } elseif(!$possede){ ?>
        <?= Vue::formulaire(Page::ACHETER_EQUIPEMENT, array('planete' => $planete->id, 'equipement' => $cleEquipement)) ?>
            <?= Vue::boutonIcone(Icone::CREDITS, 'Acheter : '.$infosEquipement['nom'], false, Vue::BOUTON_TONAL) ?>
        </form>
        <?php } ?>
    </div>
    <?php } ?>
    </div>
    <?php } ?>
</section>
