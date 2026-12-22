<section class="panneau" id="corruption">
    <h2 class="panneau__titre"><?= Icone::html('corrompre') ?>Corruption</h2>
    <p><strong><?= Corruption::nom($planete->corruption) ?></strong> <span class="md3-secondary"><?= Corruption::CATALOGUE[$planete->corruption]['effet'] ?></span></p>
    <?php if(Corruption::part($planete) > 0){ ?>
    <p class="md3-secondary"><?= $planete->gouverneur === $Joueur->id ? '−' : '+' ?><?= Corruption::part($planete) ?>&nbsp;cr/h</p>
    <?php } ?>
    <?php if(MarcheNoir::tientUnMarche($Joueur, $planete)){ ?>
    <div class="tuiles">
    <?php foreach(MarcheNoir::EQUIPEMENTS as $cleEquipement => $infosEquipement){ $livraison = Commande::enCours($Joueur, Commande::EQUIPEMENT, $cleEquipement); ?>
    <div class="tuile">
        <div class="ligne-jeu__info">
            <?= Icone::html($infosEquipement['icone'], Vue::ICONE_STRUCTURE_TAILLE) ?>
            <div>
                <strong><?= $infosEquipement['nom'] ?></strong><br>
                <span class="md3-secondary"><?= MarcheNoir::effet($cleEquipement) ?></span><br>
                <span class="md3-secondary"><?= MarcheNoir::possede($Joueur, $cleEquipement) ? 'Acheté' : $infosEquipement['prix'].ESPACE_INSECABLE.'cr · '.gmdate('i:s', Commande::duree($Joueur, $planete, Commande::EQUIPEMENT)) ?></span>
            </div>
        </div>
        <?php if($livraison !== null){ ?>
        <?= Commande::progression($livraison) ?>
        <?php } elseif(!MarcheNoir::possede($Joueur, $cleEquipement)){ ?>
        <form class="action" method="POST" action="?p=acheterEquipement">
            <input type="hidden" name="planete" value="<?= $planete->id ?>" />
            <input type="hidden" name="equipement" value="<?= $cleEquipement ?>" />
            <?= csrfField() ?>
            <?= Vue::boutonIcone('credits', 'Acheter : '.$infosEquipement['nom'], false, 'md3-button--tonal') ?>
        </form>
        <?php } ?>
    </div>
    <?php } ?>
    </div>
    <?php } ?>
</section>
