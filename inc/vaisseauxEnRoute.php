<section class="panneau">
    <h2 class="panneau__titre"><?= Icone::html(Icone::ROUTE) ?>En route<?= Vue::boutonRepli('en-route') ?></h2>
    <?php
    foreach($enRoute as $ligne){
        $infos = Vaisseau::CATALOGUE[$ligne->type];
        $destination = new Planete($ligne->id_destination);
        if($ligne->exploration){
            $itineraire = 'en expédition dans l\'inconnu depuis '.$destination->getNom().' (risque de ne pas revenir)';
        }
        else{
            $depart = new Planete($ligne->id_planete);
            $itineraire = 'de '.$depart->getNom().' vers '.$destination->nomPour($Joueur);
        }
    ?>
    <div class="ligne-jeu">
        <div>
            <strong><?= $infos['nom'] ?></strong> × <?= $ligne->nombre ?><br>
            <?= Vue::note($itineraire) ?>
            <?php if($ligne->exploration){ ?>
            <p class="recit" data-recit-exploration="<?= htmlspecialchars($ligne->issue_exploration) ?>" aria-hidden="true"></p>
            <?php } ?>
        </div>
        <?php if($ligne->depart !== null){ ?>
        <?= Vue::trajet('Trajet', $ligne->depart, $ligne->arrivee, $infos['icone']) ?>
        <?php } else { ?>
        <?= Vue::decompte($ligne->arrivee) ?>
        <?php } ?>
    </div>
    <?php } ?>
</section>
