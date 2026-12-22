<?php
$bulle = Tuto::bulle($Joueur, $pageAffichee);
if($bulle !== null){
    $consigne = htmlspecialchars(elider($bulle['consigne']));
    if($bulle['echeance'] !== null){
        $consigne .= ' : '.Vue::decompte($bulle['echeance']);
    }
?>
<div class="tuto-bulle" role="note">
    <p class="tuto-bulle__consigne"><?= $consigne ?></p>
    <?php if($bulle['bouton'] === Tuto::BOUTON_EXPLICATION){ ?>
    <?= Vue::formulaire(Page::TUTO_EXPLICATION_LUE, array(), 'tuto-bulle__actions') ?>
        <button type="submit" class="md3-button <?= Vue::BOUTON_TONAL ?>"><?= Tuto::BOUTON_EXPLICATION ?></button>
    </form>
    <?php } elseif($bulle['bouton'] === Tuto::BOUTON_VALIDER){ ?>
    <?= Vue::formulaire(Page::TUTO_SUIVANT, array(), 'tuto-bulle__actions') ?>
        <button type="submit" class="md3-button <?= Vue::BOUTON_TONAL ?>"<?= Tuto::cible(Tuto::CLE_COMPRENDRE) ?>><?= Tuto::BOUTON_VALIDER ?></button>
    </form>
    <?php } ?>
</div>
<?php
}
if(Tuto::iconesAMontrer($Joueur)){
?>
<?= Vue::formulaire(Page::MASQUER_AIDE_ICONES, array(), 'tuto-icones', 'hidden') ?>
</form>
<?php } ?>
