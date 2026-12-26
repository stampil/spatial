<?php
$panneauOrdres = new PanneauOrdres($Joueur);
$attributsOrdres = Mission::estReussie($Joueur, Mission::ORDRES) ? 'data-donnes' : '';
?>
<section class="panneau panneau--ordres" id="ordres">
    <h2 class="panneau__titre"><?= Icone::html(Icone::ATTAQUE) ?>Ordres de bataille<?= Vue::boutonRepli('ordres') ?></h2>
    <?= Vue::formulaire(Page::DONNER_ORDRES, array(), 'bataille', $attributsOrdres) ?>
        <div class="theatre">
            <h3 class="theatre__nom">Espace</h3>
            <fieldset class="ordre">
                <legend class="ordre__nom">Énergie</legend>
                <div class="ordre__touches ordre__touches--quatre"><?= $panneauOrdres->postures('posture', Ordres::POSTURES) ?></div>
            </fieldset>
            <fieldset class="ordre">
                <legend class="ordre__nom">Cible</legend>
                <div class="vise">
                    <div class="vise__espace"><?= $panneauOrdres->vaisseau() ?></div>
                    <div class="vise__touches"><?= $panneauOrdres->cibles() ?></div>
                </div>
            </fieldset>
            <div class="theatre__paire">
                <fieldset class="ordre">
                    <legend class="ordre__nom">Formation</legend>
                    <div class="ordre__touches ordre__touches--deux"><?= $panneauOrdres->formations() ?></div>
                </fieldset>
                <fieldset class="ordre">
                    <legend class="ordre__nom">Retraite</legend>
                    <div class="ordre__crans"><?= $panneauOrdres->crans('retraite') ?></div>
                </fieldset>
            </div>
        </div>
        <div class="theatre">
            <h3 class="theatre__nom">Sol</h3>
            <fieldset class="ordre">
                <legend class="ordre__nom">Posture</legend>
                <div class="ordre__touches ordre__touches--trois"><?= $panneauOrdres->postures('sol_posture', Ordres::POSTURES_AU_SOL) ?></div>
            </fieldset>
            <fieldset class="ordre">
                <legend class="ordre__nom">Cible</legend>
                <div class="terrain"><?= $panneauOrdres->ciblesAuSol() ?></div>
            </fieldset>
            <fieldset class="ordre">
                <legend class="ordre__nom">Repli vers les barges</legend>
                <div class="ordre__crans"><?= $panneauOrdres->crans('sol_repli') ?></div>
            </fieldset>
        </div>
        <button type="submit" class="plaque plaque--forte bataille__donner"<?= Tuto::cible(Mission::ORDRES) ?>>Donner ces ordres</button>
    </form>
</section>
