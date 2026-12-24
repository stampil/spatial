<section class="panneau">
    <?php if($planete->bonus !== null){ ?>
    <div class="ligne-jeu__info">
        <?= Vue::visuel('bonus', $planete->bonus, Bonus::CATALOGUE[$planete->bonus]['icone']) ?>
        <p><strong>Bonus : <?= Bonus::libelle($planete->bonus) ?>.</strong> <?= Vue::note(htmlspecialchars(Bonus::description($planete->bonus))) ?></p>
    </div>
    <?php } ?>
    <?php if($zone !== null){ ?>
    <p class="md3-secondary"><?= $zone['nom'] ?> : <?= $zone['effet'] ?></p>
    <?php } ?>
    <?php if(!$planete->detruite){ ?>
    <p>Gouverneur : <?= $sembleLibre ? 'voir la fiche de défense' : $planete->getGouverneurNom() ?></p>
    <p class="md3-secondary fiche__description"><?= htmlspecialchars(DescriptionPlanete::texte($planete)) ?></p>
    <?php } ?>
</section>
