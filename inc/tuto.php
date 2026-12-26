<?php
// The officer of the bridge speaks: what to do now, and why.
$bulle = Tuto::bulle($Joueur, $pageAffichee);
$objectifs = Tuto::objectifs($Joueur);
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
            <span class="guide__rang"><?= count(array_filter($objectifs)) + 1 ?> / <?= count($objectifs) ?></span>
            <?= Vue::boutonAConfirmer(Page::QUITTER_TUTO, Tuto::QUITTER, Tuto::QUITTER_CONFIRMATION, 'guide__quitter') ?>
        </div>
        <div class="guide__consigne">
            <p class="guide__texte" data-consigne="<?= htmlspecialchars($bulle['consigne']) ?>"><?= $consigne ?></p>
        </div>
    </div>
</aside>
