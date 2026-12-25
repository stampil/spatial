<?php
// The officer of the bridge speaks: what to do now, and why.
$bulle = Tuto::bulle($Joueur, $pageAffichee);
$consigne = htmlspecialchars(elider($bulle['consigne']));
if($bulle['echeance'] !== null){
    $consigne .= ' : '.Vue::decompte($bulle['echeance']);
}
?>
<aside class="guide">
    <div class="guide__ecran onde-radio">
        <img class="guide__portrait" src="<?= Officier::portrait($Joueur->id_camp) ?>" alt="">
    </div>
    <div class="guide__bulle" role="note">
        <div class="guide__entete">
            <strong class="guide__nom"><?= Officier::NOMS[$Joueur->id_camp] ?></strong>
            <?= Vue::boutonAConfirmer(Page::QUITTER_TUTO, Tuto::QUITTER, Tuto::QUITTER_CONFIRMATION, 'guide__quitter') ?>
        </div>
        <div class="guide__consigne">
            <p class="guide__texte" data-consigne="<?= htmlspecialchars($bulle['consigne']) ?>"><?= $consigne ?></p>
            <?php if($bulle['bouton'] !== null){ ?>
            <?= Vue::formulaire(Page::TUTO_EXPLICATION_LUE, array(), 'guide__actions') ?>
                <button type="submit" class="md3-button <?= Vue::BOUTON_TONAL ?>"<?= Tuto::cible(Tuto::CLE_COMPRENDRE) ?>><?= $bulle['bouton'] ?></button>
            </form>
            <?php } ?>
        </div>
        <?php if(Tuto::iconesAMontrer($Joueur)){ ?>
        <?= Vue::formulaire(Page::MASQUER_AIDE_ICONES, array(), 'guide__icones', 'hidden') ?>
            <p class="guide__texte"></p>
            <div class="guide__actions">
                <button type="button" class="md3-button <?= Vue::BOUTON_TONAL ?>"></button>
            </div>
        </form>
        <?php } ?>
    </div>
</aside>
