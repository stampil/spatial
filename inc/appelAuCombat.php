<div class="appel" id="appel" data-adresse="combat.php" data-page="<?= Page::lien(Page::COMBAT) ?>"
    data-cle-jeton="<?= CSRF_KEY ?>" data-jeton="<?= htmlspecialchars($_SESSION[CSRF_KEY]) ?>" hidden>
    <section class="fenetre appel__fenetre" role="alertdialog" aria-labelledby="appel-titre">
        <h2 class="fenetre__titre" id="appel-titre">Combat</h2>
        <div class="fenetre__ecran">
            <p class="appel__lieu"></p>
            <p class="appel__minuteur" role="timer"></p>
            <button type="button" class="plaque plaque--forte appel__prendre">Prendre les commandes</button>
            <button type="button" class="plaque appel__auto">Résolution auto</button>
        </div>
    </section>
</div>
<a class="combat-en-cours" id="combat-en-cours" hidden>Combat en cours</a>
