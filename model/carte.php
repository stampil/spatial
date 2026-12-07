<h1 class="titre-carte"><?= CARTE_TITRE ?></h1>
<div class="carte" id="carte" data-jeton="<?= htmlspecialchars($_SESSION[CSRF_KEY]) ?>">
    <?= Vue::fond('carte') ?>
    <svg class="carte__svg" role="group" aria-label="<?= CARTE_TITRE ?>"></svg>
    <div class="carte__legende" aria-hidden="true">
        <?php foreach(Camp::liste() as $campLegende){ ?>
        <span><span class="md3-camp-dot" style="background:<?= htmlspecialchars($campLegende->couleur) ?>"></span><?= htmlspecialchars($campLegende->nom) ?><?= (int) $campLegende->id === $Joueur->id_camp ? CARTE_LEGENDE_VOUS : '' ?></span>
        <?php } ?>
        <span><span class="md3-camp-dot" style="background:<?= Camp::SANS_CAMP_COULEUR ?>"></span><?= Camp::SANS_CAMP_NOM ?></span>
        <span><span class="carte__legende-trajet"></span><?= CARTE_LEGENDE_TRAJET ?></span>
    </div>
    <div class="carte__commandes">
        <button type="button" class="carte__commande" id="carte-retour" hidden>Galaxie</button>
        <button type="button" class="carte__commande" id="carte-zoom-avant" aria-label="Zoom avant">+</button>
        <button type="button" class="carte__commande" id="carte-zoom-arriere" aria-label="Zoom arrière">&minus;</button>
        <button type="button" class="carte__commande" id="carte-base">Base</button>
    </div>
    <button type="button" class="carte__trajets" id="carte-trajets" hidden></button>
    <div class="carte__bandeau" id="carte-bandeau" hidden role="status">
        <span class="carte__bandeau-texte" id="carte-bandeau-texte"></span>
        <span class="carte__bandeau-suite" id="carte-bandeau-suite">: choisir la destination</span>
        <span aria-hidden="true">·</span>
        <?= Vue::commandeIcone('fermer', 'Annuler', 'md3-button--tonal', ' id="carte-annuler"') ?>
    </div>
    <aside class="carte__feuille" id="carte-feuille" hidden role="dialog" aria-labelledby="carte-feuille-titre">
        <div class="carte__poignee" aria-hidden="true"></div>
        <header class="carte__feuille-tete">
            <div>
                <h2 id="carte-feuille-titre"></h2>
                <p class="md3-secondary" id="carte-feuille-sous-titre"></p>
            </div>
            <button type="button" class="carte__fermer" id="carte-fermer" aria-label="Fermer">&times;</button>
        </header>
        <div class="carte__feuille-corps" id="carte-feuille-corps"></div>
    </aside>
    <template id="carte-modele-fiche"><?= Vue::lienIcone('#', 'info', 'Fiche de la planète', false, '', ' data-tuto="planete-fiche"') ?></template>
    <template id="carte-modele-debarquement"><form method="POST" action="?p=combattre"><input type="hidden" name="planete" value="" /><input type="hidden" name="action" value="debarquer" /><?= csrfField() ?><?= Vue::boutonIcone('debarquement', 'Débarquer', false, '', ' data-tuto="'.Tuto::CLE_DEBARQUEMENT.'"') ?></form></template>
</div>
<?php $recents = array_slice(Journal::page($Joueur->id, 1)['evenements'], 0, CARTE_JOURNAL_LIGNES); ?>
<?php if(count($recents) > 0){ ?>
<section class="panneau journal-court">
    <h2 class="panneau__titre"><?= Icone::html('journal') ?><?= MENU_PLAYER['journal'] ?></h2>
    <?php foreach($recents as $evenement){ ?>
    <span><b><?= date('H:i', strtotime($evenement->creato)) ?></b> · <?= htmlspecialchars($evenement->message) ?></span>
    <?php } ?>
    <a class="journal-court__tout" href="?p=journal"><?= CARTE_JOURNAL_TOUT ?></a>
</section>
<?php } ?>
<?php
$donnees = Carte::donnees($Joueur);
$donnees['focus'] = isset($_GET['systeme']) ? (int) $_GET['systeme'] : null;
$donnees['ordre'] = Carte::ordreDeLaRequete($Joueur, $_GET);
?>
<script type="application/json" id="carte-donnees"><?= json_encode($donnees, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?></script>
