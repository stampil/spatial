<?php
$campPlanete = $planete->campPour($Joueur);
$releve = Analyse::releve($Joueur, $planete);
$stock = $vaisseauxPoses[$planete->id] ?? array();
$flottes = $flottesAuRepos[$planete->id] ?? array();
?>
<section class="panneau fiche--lien" style="--accent:<?= htmlspecialchars(Camp::couleurDe($campPlanete)) ?>">
    <div class="fiche__tete">
        <?= Vue::avatarPlanete($planete, isset($herosSurPlanete[$planete->id])) ?>
        <div>
            <h2 class="fiche__nom"><a href="<?= Page::planete($planete->id) ?>"<?= Tuto::cible(Tuto::CLE_PLANETE.$planete->id) ?>><?= htmlspecialchars($planete->nom) ?></a></h2>
            <?php if(!$planete->detruite){ ?>
            <p class="md3-secondary"><?= Camp::libelle($campPlanete) ?> · <?= $planete->tenantPour($Joueur) ?></p>
            <?php } ?>
        </div>
        <?= Vue::boutonRepli('systeme-planete-'.$planete->id) ?>
    </div>
    <div class="pastilles">
        <?php
        if($planete->detruite){
            echo Vue::pastille(ArmeUltime::mentionDe($planete), Vue::PASTILLE_ALERTE);
        }
        else{
            echo Vue::pastille(quantite('emplacement', 'emplacements', $planete->slot));
            echo Vue::pastille('Bouclier '.($releve['bouclier'] ?? '?'));
            echo Vue::pastille('Canon '.($releve['canon'] ?? '?'));
            echo Vue::pastille('Garnison '.($releve['troupes'] ?? '?'));
            if($planete->bonus !== null){
                echo Vue::pastille(Bonus::libelle($planete->bonus), Vue::PASTILLE_OK);
            }
        }
        ?>
    </div>
    <?php
    if(count($stock) > 0){
        echo Vue::composition($stock, $Joueur->id_camp, Vaisseau::viesParType(Vaisseau::libres($planete->id, $Joueur->id)));
    }
    ?>
    <?php foreach($flottes as $flotte){ ?>
    <p class="md3-secondary"><?= htmlspecialchars($flotte->nom) ?> : <?= quantite('vaisseau', 'vaisseaux', array_sum($flotte->composition())) ?></p>
    <?php } ?>
    <?php if(count($stock) > 0 || count($flottes) > 0){ ?>
    <div class="md3-actions fiche__actions">
        <?= Vue::lienIcone(Page::flottesSur($planete->id), Icone::VOYAGER, 'Donner des ordres', false, Vue::BOUTON_TONAL) ?>
    </div>
    <?php } ?>
</section>
