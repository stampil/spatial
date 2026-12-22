<section class="panneau" id="ordres">
    <h2 class="panneau__titre"><?= Icone::html('attaque') ?>Ordres de bataille<?= Vue::boutonRepli('ordres') ?></h2>
    <form class="ordres" method="POST" action="?p=donnerOrdres">
        <?= csrfField() ?>
        <label class="ordres__champ"><span class="md3-secondary">Énergie</span>
            <select class="md3-text" name="posture">
                <?php foreach(Ordres::POSTURES as $posture => $infosPosture){ ?>
                <option value="<?= $posture ?>"<?= $posture === $Joueur->ordre_posture ? ' selected' : '' ?>><?= $infosPosture['nom'] ?> · <?= $infosPosture['effet'] ?></option>
                <?php } ?>
            </select>
        </label>
        <label class="ordres__champ"><span class="md3-secondary">Cible</span>
            <select class="md3-text" name="cible">
                <?php foreach(Ordres::CIBLES as $cible => $libelleCible){ ?>
                <option value="<?= $cible ?>"<?= $cible === $Joueur->ordre_cible ? ' selected' : '' ?>><?= $libelleCible ?></option>
                <?php } ?>
            </select>
        </label>
        <label class="ordres__champ"><span class="md3-secondary">Retraite</span>
            <select class="md3-text" name="retraite">
                <?php foreach(Ordres::RETRAITES as $seuil => $libelleRetraite){ ?>
                <option value="<?= $seuil ?>"<?= $seuil === $Joueur->ordre_retraite ? ' selected' : '' ?>><?= $libelleRetraite ?></option>
                <?php } ?>
            </select>
        </label>
        <?= Vue::boutonIcone('valider', 'Donner ces ordres') ?>
    </form>
</section>
