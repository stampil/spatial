<?php
$stock = Vaisseau::stock($planete->id, $Joueur->id);
$occupation = $planete->batimentsTotal().ESPACE_INSECABLE.'/'.ESPACE_INSECABLE.quantite('emplacement', 'emplacements', $planete->slot);
?>
<section class="panneau" style="--accent:<?= htmlspecialchars(Camp::couleurDe($planete->id_camp)) ?>">
    <div class="fiche__tete">
        <?= Vue::avatarPlanete($planete, isset($herosSurPlanete[$planete->id])) ?>
        <div>
            <h2 class="fiche__nom"><a href="<?= Page::planete($planete->id) ?>"><?= htmlspecialchars($planete->nom) ?></a></h2>
            <p class="md3-secondary">Système <?= $planete->systeme->getNom() ?></p>
        </div>
        <?= Vue::boutonRepli('colonie-'.$planete->id) ?>
    </div>
    <div class="pastilles">
        <?php
        $revenuColonie = $planete->revenuNet();
        echo Vue::pastille(Vue::signe($revenuColonie).ESPACE_INSECABLE.'cr/h', $revenuColonie < 0 ? Vue::PASTILLE_ALERTE : '');
        echo Vue::pastille($occupation);
        if($planete->bonus !== null){
            echo Vue::pastille(Bonus::libelle($planete->bonus), Vue::PASTILLE_OK);
        }
        if(!$Joueur->enTuto()){
            echo Vue::pastilleDeGarnison($planete);
        }
        if($planete->perc_revolte >= Planete::REVOLTE_ALERTE){
            echo Vue::pastille($planete->soulevee ? 'Soulèvement' : 'Révolte élevée', Vue::PASTILLE_ALERTE);
        }
        ?>
    </div>
    <?php
    echo Vue::jaugeDeRevolte($planete);
    foreach(Vaisseau::enFile($planete->id) as $ligneDeFile){
        echo $ligneDeFile['reparation'] ? Vue::reparation($ligneDeFile) : Vue::production($ligneDeFile);
    }
    if(count($stock) > 0){
        echo Vue::composition($stock, $Joueur->id_camp, Vaisseau::viesParType(Vaisseau::duStock($planete->id, $Joueur->id)));
    }
    ?>
</section>
