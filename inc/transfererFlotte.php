<?php
$destinations = array();
foreach($flottes as $autre){
    if($autre->id !== $flotte->id && $autre->planeteAuRepos() === $planete->id){
        $destinations[$autre->id] = $autre->nom;
    }
}
$destinations[Flotte::NOUVELLE] = 'Nouvelle flotte';
?>
<?= Vue::formulaire(Page::GERER_FLOTTE, array('flotte' => $flotte->id, 'action' => Flotte::ACTION_TRANSFERER), 'transfert') ?>
    <div data-pages="transferer">
    <div class="transfert__unites">
        <?php foreach($flotte->vaisseaux() as $membre){ ?>
        <label class="transfert__unite">
            <input type="checkbox" name="vaisseau[]" value="<?= $membre->id ?>" />
            <?= Vue::visuelVaisseau($membre->type, $Joueur->id_camp, Vaisseau::sante($membre), 1, isset($herosABord[(int) $membre->id])) ?>
            <span><?= htmlspecialchars($membre->nom) ?></span>
        </label>
        <?php } ?>
    </div>
    </div>
    <div class="transfert__vers">
        <div class="transfert__flottes" role="radiogroup" aria-label="Flotte de destination">
            <?php foreach($destinations as $idDestination => $nomDestination){ ?>
            <label class="choix">
                <input type="radio" class="choix__case" name="destination" value="<?= $idDestination ?>"<?= $idDestination === array_key_first($destinations) ? ' checked' : '' ?> />
                <span class="touche touche--nom"><?= htmlspecialchars($nomDestination) ?></span>
            </label>
            <?php } ?>
        </div>
        <?= Vue::boutonTexte(Icone::EMBARQUER, 'Transférer') ?>
    </div>
</form>
