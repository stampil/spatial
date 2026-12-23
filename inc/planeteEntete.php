<?php
$zone = $planete->zone === null ? null : Bataille::ZONES[$planete->zone];
$sembleLibre = $planete->sembleLibrePour($Joueur);
?>
<section class="panneau fiche-planete" style="--accent:<?= htmlspecialchars($couleur) ?>">
    <div class="fiche-planete__entete">
        <?= Vue::avatarPlanete($planete, isset($herosSurPlanete[$planete->id]), Vue::AVATAR_GRAND) ?>
        <div class="fiche-planete__infos">
            <div class="fiche-planete__titre" data-bloc>
                <div class="fiche-planete__nom">
                    <h1 class="fiche__nom"><?= htmlspecialchars($planete->nom) ?></h1>
                    <?php
                    if($proprietaire){
                        require 'inc/planeteRenommer.php';
                    }
                    ?>
                </div>
                <?php if($proprietaire && $raisonRenommage === null){ ?>
                <?= Vue::panneauRenommer(
                    Page::RENOMMER_PLANETE,
                    array('planete' => $planete->id),
                    $planete->nom,
                    Planete::NOM_LONGUEUR_MAX,
                    'Nom de la planète',
                    'Renommer la planète',
                    Tuto::cible(Tuto::CLE_RENOMMER_VALIDER)
                ) ?>
                <?php } ?>
                <p class="md3-secondary">Système <?= $planete->systeme->getNom() ?></p>
            </div>
            <?php if($planete->detruite){ ?>
            <div class="pastilles"><?= Vue::pastille(ArmeUltime::mentionDe($planete), Vue::PASTILLE_ALERTE) ?></div>
            <?php } else { ?>
            <p class="md3-secondary fiche__description"><?= htmlspecialchars(DescriptionPlanete::texte($planete)) ?></p>
            <div class="pastilles">
                <?php
                echo Vue::pastille(quantite('emplacement', 'emplacements', $planete->slot));
                if($proprietaire){
                    echo Vue::pastille(Carte::STATUT_MIEN, Vue::PASTILLE_OK);
                }
                if(!$sembleLibre && (new Joueur($planete->gouverneur))->estProtege()){
                    echo Vue::pastille('Sous protection', Vue::PASTILLE_OK);
                }
                if($proprietaire && !$Joueur->enTuto()){
                    echo Vue::pastilleDeGarnison($planete);
                }
                if(QuartierRebelle::connuDe($Joueur) && QuartierRebelle::estSur($planete)){
                    echo Vue::pastille(QuartierRebelle::NOM, Vue::PASTILLE_OK);
                }
                if(Affrontement::enCoursSur($planete->id)){
                    echo Vue::pastille('Combat en cours', Vue::PASTILLE_ALERTE);
                }
                if($planete->sousBlocus()){
                    echo Vue::pastille('Sous blocus', Vue::PASTILLE_ALERTE);
                }
                if($zone !== null){
                    echo Vue::pastille($zone['nom']);
                }
                if($planete->site !== null){
                    echo Vue::pastille(Planete::SITES[$planete->site]);
                }
                ?>
            </div>
            <p>Gouverneur : <?= $sembleLibre ? 'voir la fiche de défense' : $planete->getGouverneurNom() ?></p>
            <?php } ?>
        </div>
    </div>
    <?php if($zone !== null){ ?>
    <p class="md3-secondary"><?= $zone['nom'] ?> : <?= $zone['effet'] ?></p>
    <?php } ?>
    <?php if($planete->bonus !== null){ ?>
    <div class="ligne-jeu__info">
        <?= Vue::visuel('bonus', $planete->bonus, Bonus::CATALOGUE[$planete->bonus]['icone']) ?>
        <p><strong>Bonus : <?= Bonus::libelle($planete->bonus) ?>.</strong> <?= Vue::note(htmlspecialchars(Bonus::description($planete->bonus))) ?></p>
    </div>
    <?php } ?>
</section>
