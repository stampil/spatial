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
        echo Vue::pastillesDeLOrdre($planete);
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
