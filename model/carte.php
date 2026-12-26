<?php
$donnees = Carte::donnees($Joueur);
$donnees['focus'] = Carte::focus($Joueur, $_GET);
$donnees['ordre'] = Carte::ordreDeLaRequete($Joueur, $_GET);
?>
<div class="carte" id="carte" data-jeton="<?= htmlspecialchars($_SESSION[CSRF_KEY]) ?>">
    <?= Vue::fond('carte') ?>
    <svg class="carte__svg" role="group" aria-label="<?= CARTE_TITRE ?>"></svg>
    <div class="secteur" id="carte-secteur" hidden></div>
    <svg class="carte__vols"></svg>
    <div class="carte__legende" aria-hidden="true">
        <?php foreach(Camp::liste() as $campLegende){ ?>
        <span><?= Camp::point($campLegende->couleur).htmlspecialchars($campLegende->nom) ?><?= (int) $campLegende->id === $Joueur->id_camp ? CARTE_LEGENDE_VOUS : '' ?></span>
        <?php } ?>
        <span><?= Camp::point(Camp::SANS_CAMP_COULEUR).Camp::SANS_CAMP_NOM ?></span>
        <span><span class="carte__legende-trajet"></span><?= CARTE_LEGENDE_TRAJET ?></span>
        <span><span class="carte__legende-trajet carte__legende-trajet--commerce"></span><?= CARTE_LEGENDE_ROUTE ?></span>
        <?php if(count($donnees['armes']) > 0){ ?>
        <span><span class="carte__legende-arme"></span><?= CARTE_LEGENDE_ARME ?></span>
        <?php } ?>
    </div>
    <div class="carte__commandes">
        <button type="button" class="carte__trajets" id="carte-trajets" hidden></button>
        <div class="carte__molette">
            <button type="button" class="carte__commande" id="carte-retour"<?= Tuto::cible(Tuto::CLE_GALAXIE) ?> hidden>Galaxie</button>
            <button type="button" class="carte__commande" id="carte-zoom-avant" aria-label="Zoom avant">+</button>
            <button type="button" class="carte__commande" id="carte-zoom-arriere" aria-label="Zoom arrière">&minus;</button>
            <button type="button" class="carte__commande" id="carte-base">Base</button>
        </div>
    </div>
    <div class="filtres" id="carte-filtres" role="group" aria-label="Filtres">
        <?php foreach(Insigne::FILTRES as $filtre => $libelle){ ?>
        <button type="button" class="filtre" data-filtre="<?= $filtre ?>" data-infobulle="<?= $libelle ?>" aria-label="<?= $libelle ?>" aria-pressed="false"><?= Insigne::duFiltre($filtre, $Joueur->id_camp) ?><span class="filtre__nom"><?= $libelle ?></span><span class="filtre__nombre"></span></button>
        <?php } ?>
    </div>
    <div class="carte__bandeau" id="carte-bandeau" hidden role="status">
        <span class="carte__bandeau-texte" id="carte-bandeau-texte"></span>
        <span class="carte__bandeau-suite" id="carte-bandeau-suite">· destination ?</span>
        <?= Vue::commandeIcone(Icone::FERMER, 'Annuler', Vue::BOUTON_TONAL, ' id="carte-annuler"') ?>
    </div>
    <aside class="carte__feuille" id="carte-feuille" hidden role="dialog" tabindex="-1" aria-labelledby="carte-feuille-titre">
        <header class="carte__feuille-tete">
            <h2 id="carte-feuille-titre"></h2>
            <button type="button" class="carte__fermer" id="carte-fermer" aria-label="Fermer">&times;</button>
        </header>
        <div class="carte__feuille-corps" id="carte-feuille-corps"></div>
    </aside>
</div>
<script type="application/json" id="carte-donnees"><?= Tools::jsonDePage($donnees) ?></script>
