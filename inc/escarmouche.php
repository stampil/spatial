<section class="panneau" id="escarmouche">
    <h2 class="panneau__titre"><?= Icone::html('attaque') ?>Entraînement<?= Vue::boutonRepli('escarmouche') ?></h2>
    <form class="ordres" method="POST" action="?p=escarmoucher">
        <?= csrfField() ?>
        <label class="ordres__champ"><span class="md3-secondary">Unités</span>
            <select class="md3-text" name="armee">
                <?php foreach(Escarmouche::LIEUX as $lieu => $libelleLieu){ ?>
                <optgroup label="<?= $libelleLieu ?>">
                    <?php foreach(Escarmouche::armeesDe($lieu) as $cleArmee => $armee){ ?>
                    <option value="<?= $cleArmee ?>"><?= $armee['nom'] ?></option>
                    <?php } ?>
                </optgroup>
                <?php } ?>
            </select>
        </label>
        <label class="ordres__champ"><span class="md3-secondary">Adversaire</span>
            <select class="md3-text" name="adversaire">
                <?php foreach(Escarmouche::adversaires($Joueur) as $cleAdversaire => $adversaire){ ?>
                <option value="<?= $cleAdversaire ?>"><?= htmlspecialchars($adversaire['nom']) ?></option>
                <?php } ?>
            </select>
        </label>
        <?= Vue::boutonIcone('attaque', 'Combattre') ?>
    </form>
</section>
