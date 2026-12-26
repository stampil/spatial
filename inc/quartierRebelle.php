<?php $abris = array_diff_key(QuartierRebelle::abris(), array($planete->id => true)); ?>
<section class="panneau" id="quartier">
    <h2 class="panneau__titre"><?= Icone::html(QuartierRebelle::ICONE) ?><?= QuartierRebelle::NOM ?></h2>
    <?php if(count($abris) > 0){ ?>
    <?= Vue::formulaire(Page::DEPLACER_QUARTIER, array('planete' => $planete->id)) ?>
        <select class="md3-text" name="destination" aria-label="Destination">
            <?php foreach($abris as $idAbri => $nomAbri){ ?>
            <option value="<?= $idAbri ?>"><?= htmlspecialchars($nomAbri) ?> · <?= Tools::dureeLisible(QuartierRebelle::dureeDuTrajet($Joueur, $planete, new Planete($idAbri))) ?></option>
            <?php } ?>
        </select>
        <?= Vue::boutonIcone(Icone::VOYAGER, 'Déplacer') ?>
    </form>
    <?php } else { ?>
    <p class="md3-secondary">Aucune autre planète de la Rébellion.</p>
    <?php } ?>
</section>
