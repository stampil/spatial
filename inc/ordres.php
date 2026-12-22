<?php $ordresDonnes = array_merge(Ordres::du($Joueur), Ordres::auSolDe($Joueur)); ?>
<section class="panneau" id="ordres">
    <h2 class="panneau__titre"><?= Icone::html('attaque') ?>Ordres de bataille<?= Vue::boutonRepli('ordres') ?></h2>
    <form class="ordres" method="POST" action="?p=donnerOrdres">
        <?= csrfField() ?>
        <?php foreach(Ordres::champs() as $theatre => $champs){ ?>
        <fieldset class="ordres__theatre">
            <legend class="md3-secondary"><?= $theatre ?></legend>
            <?php foreach($champs as $cle => $champ){ ?>
            <label class="ordres__champ"><span class="md3-secondary"><?= $champ['nom'] ?></span>
                <select class="md3-text" name="<?= $cle ?>">
                    <?php foreach($champ['choix'] as $valeur => $libelle){ ?>
                    <option value="<?= $valeur ?>"<?= $valeur === $ordresDonnes[$cle] ? ' selected' : '' ?>><?= $libelle ?></option>
                    <?php } ?>
                </select>
            </label>
            <?php } ?>
        </fieldset>
        <?php } ?>
        <?= Vue::boutonIcone('valider', 'Donner ces ordres') ?>
    </form>
</section>
