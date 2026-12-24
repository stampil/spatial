<?php
$zone = $planete->zone === null ? null : Bataille::ZONES[$planete->zone];
$sembleLibre = $planete->sembleLibrePour($Joueur);
?>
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
            <?php if($planete->detruite){ ?>
            <div class="pastilles"><?= Vue::pastille(ArmeUltime::mentionDe($planete), Vue::PASTILLE_ALERTE) ?></div>
            <?php } else { ?>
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
            <?php } ?>
        </div>
    </div>
</section>
