<?php
$frise = array(
    array('2081', 'Le Déclin', 'Le climat s\'effondre, les famines frappent jusqu\'aux grandes puissances, les gouvernements tombent.'),
    array('2091', 'La Fin nucléaire', 'La dernière guerre mondiale éclate : onze ogives s\'envolent.'),
    array('2091', 'La Nuit des Portails', 'Une poignée d\'éveillés ouvre onze portails magiques qui avalent toutes les ogives. Après eux, la magie se répand sur le monde.'),
    array('2097', 'Les dragons', 'Les portails menaient vers d\'autres mondes. Ce qui en sort, à commencer par les dragons, réduit la Terre en cendres.'),
    array('2099', 'Eckume', 'La dernière cité-forteresse tient bon, et les factions y naissent.'),
    array('2140', 'Le Reflux', 'La magie se retire de la Terre aussi vite qu\'elle était venue. Les éveillés perdent leurs dons un à un, et plus personne ne sait ouvrir un portail.'),
    array('2163', 'Le Cœur de saut', 'Les derniers éveillés d\'Eckume et ses ingénieurs enferment ce qui reste de la magie dans des cœurs scellés. Ces cœurs n\'ouvrent plus de portails : ils plient l\'espace le temps d\'un saut. Le premier vaisseau qui en est équipé porte le nom de la cité, Eckume.'),
    array('2210 – 2600', 'La Dispersion', 'Les vaisseaux à cœur quittent une Terre épuisée. Des colonies naissent sur des milliers de mondes, reliées par de longues routes de convoyeurs. Les cœurs ne se fabriquent plus, ils se récupèrent : chaque épave devient un trésor.'),
    array('2710', 'L\'Empire', 'Un ordre né des chantiers navals unifie les systèmes par la force de ses flottes. Ses bannières flottent sur chaque planète conquise.'),
    array('2950', 'L\'effondrement des routes', 'Trop de saisies et trop de taxes : les routes commerciales s\'écroulent. Convoyeurs, mercenaires et déserteurs sans employeur deviennent les Pirates.'),
    array('3012', 'La Rébellion', 'Des planètes lassées de l\'ordre impérial s\'unissent dans l\'ombre, avec des mutins et des ingénieurs libres.'),
    array('3046', 'Aujourd\'hui', 'Les trois camps se disputent chaque planète.'),
);
?>
<h1 class="titre-vue"><?= Icone::html('planetes') ?>L'univers</h1>
<section class="panneau univers">
    <p class="univers__intro">Mille ans après la chute de la Terre, l'humanité vit dispersée entre les étoiles. Elle a perdu la magie qui l'avait sauvée, mais elle en a gardé une étincelle : celle qui fait battre le cœur de chaque moteur de saut. Les planètes se prennent et se perdent au gré des flottes. Trois camps se les disputent, et aucun ne compte s'arrêter.</p>
    <ol class="frise">
        <?php foreach($frise as list($date, $titre, $texte)){ ?>
        <li class="frise__etape<?= $date === UNIVERS_ANNEE_JEU ? ' frise__etape--jeu' : '' ?>">
            <span class="frise__date"><?= htmlspecialchars($date) ?></span>
            <strong class="frise__titre"><?= htmlspecialchars($titre) ?></strong>
            <p class="frise__texte"><?= htmlspecialchars($texte) ?></p>
            <?php if($date === UNIVERS_ANNEE_2099){ ?>
            <a class="md3-button md3-button--tonal" href="<?= UNIVERS_ADRESSE_2099 ?>" target="_blank" rel="noopener">Époque jouable ici</a>
            <?php } elseif($date === UNIVERS_ANNEE_JEU){ ?>
            <a class="md3-button" href="?p=<?= isset($Joueur) ? HOME_PAGE : 'inscription' ?>">Époque jouable ici</a>
            <?php } ?>
        </li>
        <?php } ?>
    </ol>
    <p class="univers__fin">Certains disent qu'à chaque saut, le cœur entrouvre un instant les mêmes passages que la Nuit des Portails. Personne n'a encore vu ce qui attend de l'autre côté.</p>
</section>
