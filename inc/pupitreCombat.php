<div class="combat-commandes">
    <button type="button" class="combat-commandes__retraite" disabled>Retraite</button>
    <button type="button" class="combat-commandes__auto" aria-pressed="false">Auto</button>
    <button type="button" class="combat-commandes__passer">Passer</button>
</div>
<span class="onglet onglet--tableauBord"<?= Vue::imageDeFond(Officier::portrait($Joueur->id_camp)) ?>></span>
<section class="combat-recit">
    <strong class="officier__nom"><?= Officier::NOMS[$Joueur->id_camp] ?></strong>
    <span class="combat-recit__avis"></span>
    <ol class="combat-recit__lignes"></ol>
</section>
<div class="combat-ordres" role="group" aria-label="Ordres"></div>
<div class="combat-equipe"></div>
