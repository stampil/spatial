<section class="panneau fiche-planete" style="--accent:<?= htmlspecialchars($couleur) ?>">
    <div class="fiche-planete__entete">
        <?= Vue::avatarPlanete($planete, isset($herosSurPlanete[$planete->id]), Vue::AVATAR_GRAND) ?>
        <div class="fiche-planete__infos" data-bloc>
            <div class="fiche-planete__nom">
                <?= Vue::filAriane(array(
                    array(Page::TITRES[Page::CARTE], Page::systemeSurLaCarte($planete->id_systeme)),
                    array($planete->systeme->nom, Page::systeme($planete->id_systeme)),
                    array($planete->nom, null),
                )) ?>
                <?php
                if($proprietaire){
                    require 'inc/planeteRenommer.php';
                }
                ?>
            </div>
            <?php require 'inc/planetePanneauNom.php'; ?>
            <?php require 'inc/planetePastilles.php'; ?>
            <?php if(!$planete->detruite){ ?>
            <p class="md3-secondary fiche__description"><?= htmlspecialchars(DescriptionPlanete::texte($planete)) ?></p>
            <?php } ?>
        </div>
    </div>
</section>
