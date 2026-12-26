<div class="combat-commandes">
    <button type="button" class="combat-commandes__retraite" disabled>Retraite</button>
    <button type="button" class="combat-commandes__auto" aria-pressed="false">Auto</button>
    <button type="button" class="combat-commandes__passer">Résoudre</button>
</div>
<span class="onglet onglet--tableauBord"><span class="onglet__ecran onde-radio"><img class="onglet__portrait" src="<?= Officier::portrait($Joueur->id_camp) ?>" alt=""></span></span>
<section class="combat-recit">
    <strong class="officier__nom"><?= Officier::NOMS[$Joueur->id_camp] ?></strong>
    <?php if($Joueur->enTuto() && isset(Tuto::ORDRES_AU_COMBAT[$Joueur->etape_tuto])){ ?>
    <span><?= Tuto::ORDRES_AU_COMBAT[$Joueur->etape_tuto] ?></span>
    <?php } ?>
    <span class="combat-recit__avis"></span>
    <ol class="combat-recit__lignes"></ol>
</section>
<div class="combat-ordres" role="group" aria-label="Ordres"></div>
<div class="combat-equipe"></div>
