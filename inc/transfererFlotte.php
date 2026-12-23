<?php
$autresFlottes = array();
foreach($flottes as $autre){
    if($autre->id !== $flotte->id && $autre->planeteAuRepos() === $planete->id){
        $autresFlottes[$autre->id] = $autre->nom;
    }
}
?>
<?= Vue::formulaire(Page::GERER_FLOTTE, array('flotte' => $flotte->id, 'action' => Flotte::ACTION_TRANSFERER), 'transfert') ?>
    <div class="transfert__unites">
        <?php foreach($flotte->vaisseaux() as $membre){ ?>
        <label class="transfert__unite">
            <input type="checkbox" name="vaisseau[]" value="<?= $membre->id ?>" />
            <?= Vue::visuelVaisseau($membre->type, $Joueur->id_camp, Vaisseau::sante($membre), 1, isset($herosABord[(int) $membre->id])) ?>
            <span><?= htmlspecialchars($membre->nom) ?></span>
        </label>
        <?php } ?>
    </div>
    <div class="transfert__vers">
        <select class="md3-text" name="destination" aria-label="Flotte de destination">
            <?php foreach($autresFlottes as $idAutre => $nomAutre){ ?>
            <option value="<?= $idAutre ?>"><?= htmlspecialchars($nomAutre) ?></option>
            <?php } ?>
            <option value="<?= Flotte::NOUVELLE ?>">Nouvelle flotte</option>
        </select>
        <?= Vue::boutonTexte(Icone::EMBARQUER, 'Transférer') ?>
    </div>
</form>
