<?php
$adversaires = Escarmouche::adversaires($Joueur);
$armeeChoisie = array_key_first(Escarmouche::ARMEES);
$adversaireChoisi = array_key_first($adversaires);
?>
<section class="panneau panneau--ordres" id="escarmouche">
    <h2 class="panneau__titre"><?= Icone::html(Icone::ATTAQUE) ?>Entraînement<?= Vue::boutonRepli('escarmouche') ?></h2>
    <?= Vue::formulaire(Page::ESCARMOUCHER, array(), 'bataille bataille--entrainement') ?>
        <div class="theatre">
            <h3 class="theatre__nom">Vos unités</h3>
            <div class="theatre__moities">
                <?php foreach(Escarmouche::LIEUX as $lieu => $libelleLieu){ ?>
                <fieldset class="ordre">
                    <legend class="ordre__nom"><?= $libelleLieu ?></legend>
                    <div class="terrain terrain--armees terrain--<?= $lieu ?>">
                        <?php foreach(Escarmouche::armeesDe($lieu) as $cleArmee => $armee){ ?>
                        <label class="choix">
                            <input type="radio" class="choix__case" name="armee" value="<?= $cleArmee ?>"<?= $cleArmee === $armeeChoisie ? ' checked' : '' ?> />
                            <span class="proie proie--armee">
                                <?php foreach($armee['unites'] as $type => $nombre){ ?>
                                <span class="proie__unites" title="<?= $nombre.' × '.Vaisseau::CATALOGUE[$type]['nom'] ?>"><?= Vue::visuelVaisseau($type, $Joueur->id_camp) ?>×<?= $nombre ?></span>
                                <?php } ?>
                            </span>
                            <span class="touche touche--nom"><?= $armee['nom'] ?></span>
                        </label>
                        <?php } ?>
                    </div>
                </fieldset>
                <?php } ?>
            </div>
        </div>
        <div class="theatre">
            <h3 class="theatre__nom">Adversaire</h3>
            <fieldset class="ordre">
                <legend class="ordre__nom">Simulation</legend>
                <div class="terrain terrain--adversaires">
                    <?php foreach($adversaires as $cleAdversaire => $adversaire){ ?>
                    <label class="choix">
                        <input type="radio" class="choix__case" name="adversaire" value="<?= $cleAdversaire ?>"<?= $cleAdversaire === $adversaireChoisi ? ' checked' : '' ?> />
                        <span class="proie proie--adversaire simule">
                            <span class="visuel"<?= Vue::imageDeFond(Officier::portrait($adversaire['id_camp'])) ?>></span>
                        </span>
                        <span class="touche touche--nom"><?= htmlspecialchars($adversaire['nom']) ?></span>
                    </label>
                    <?php } ?>
                </div>
            </fieldset>
        </div>
        <button type="submit" class="plaque plaque--forte bataille__donner"<?= Tuto::cible(Mission::ESCARMOUCHE) ?>>Combattre</button>
    </form>
</section>
