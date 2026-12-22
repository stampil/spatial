<?php
// The members of the fleet, ticked, then the lone ships of the planet that could join it.
$candidats = array();
foreach($flotte->vaisseaux() as $membre){
    $candidats[] = array('vaisseau' => $membre, 'membre' => true);
}
foreach($nommes[$planete->id] ?? array() as $isole){
    if(in_array($isole->type, Vaisseau::typesDeFlotte(), true)){
        $candidats[] = array('vaisseau' => $isole, 'membre' => false);
    }
}
?>
<?= Vue::formulaire(Page::RECOMPOSER_FLOTTE, array('flotte' => $flotte->id), 'systeme-details__corps') ?>
    <?php
    foreach($candidats as $candidat){
        $vaisseau = $candidat['vaisseau'];
    ?>
    <label class="ligne-jeu">
        <span class="ligne-jeu__info"><?= Vue::visuelVaisseau($vaisseau->type, $Joueur->id_camp, Vaisseau::sante($vaisseau)) ?><?= htmlspecialchars($vaisseau->nom) ?></span>
        <input type="checkbox" name="vaisseau[]" value="<?= $vaisseau->id ?>"<?= Tuto::cible(Tuto::CLE_CASE_VAISSEAU.$vaisseau->id) ?><?= $candidat['membre'] ? ' checked data-tuto-decocher' : '' ?> />
    </label>
    <?php } ?>
    <div class="ligne-jeu">
        <?= Vue::boutonIcone(Icone::VALIDER, 'Valider la flotte', false, Vue::BOUTON_TONAL, Tuto::cible(Tuto::CLE_VALIDER_FLOTTE.$flotte->id)) ?>
    </div>
</form>
