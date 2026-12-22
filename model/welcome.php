<?php
if(!empty($_SESSION['Sid'])){
    header('Location: '.Page::ENTREE_JEU);
    exit();
}
$eres = array(
    'terre' => 'La Terre',
    'reflux' => 'Le Reflux',
    'etoiles' => 'Les étoiles',
);
$frise = array(
    array('ere' => 'terre', 'date' => '2081', 'titre' => 'Le Déclin', 'image' => 'univers/declin', 'texte' => 'Le climat s\'effondre, les famines frappent jusqu\'aux grandes puissances, les gouvernements tombent.'),
    array('ere' => 'terre', 'date' => '2091', 'titre' => 'La Fin nucléaire', 'image' => 'univers/fin-nucleaire', 'texte' => 'La dernière guerre mondiale éclate : onze ogives s\'envolent.'),
    array('ere' => 'terre', 'date' => '2091', 'titre' => 'La Nuit des Portails', 'image' => 'univers/portails', 'texte' => 'Une poignée d\'éveillés ouvre onze portails magiques qui avalent toutes les ogives. Après eux, la magie se répand sur le monde.'),
    array('ere' => 'terre', 'date' => '2097', 'titre' => 'Les dragons', 'image' => 'univers/dragons', 'texte' => 'Les portails menaient vers d\'autres mondes. Ce qui en sort, à commencer par les dragons, réduit la Terre en cendres.'),
    array('ere' => 'terre', 'date' => UNIVERS_ANNEE_2099, 'titre' => MARQUE_NOM, 'image' => 'univers/eckume', 'texte' => 'La dernière cité-forteresse tient bon, et les factions y naissent.'),
    array('ere' => 'reflux', 'date' => '2140', 'titre' => 'Le Reflux', 'image' => 'univers/reflux', 'texte' => 'La magie se retire de la Terre aussi vite qu\'elle était venue. Les éveillés perdent leurs dons un à un, et plus personne ne sait ouvrir un portail.'),
    array('ere' => 'reflux', 'date' => '2163', 'titre' => 'Le Cœur de saut', 'image' => 'page/connection', 'texte' => 'Les derniers éveillés d\'ECKUME et ses ingénieurs enferment ce qui reste de la magie dans des cœurs scellés. Ces cœurs n\'ouvrent plus de portails : ils plient l\'espace le temps d\'un saut. Le premier vaisseau qui en est équipé porte le nom de la cité, ECKUME.'),
    array('ere' => 'etoiles', 'date' => '2210 – 2600', 'titre' => 'La Dispersion', 'image' => 'evenement-decouverte', 'texte' => 'Les vaisseaux à cœur quittent une Terre épuisée. Des colonies naissent sur des milliers de mondes, reliées par de longues routes de convoyeurs. Les cœurs ne se fabriquent plus, ils se récupèrent : chaque épave devient un trésor.'),
    array('ere' => 'etoiles', 'date' => '2710', 'titre' => 'L\'Empire', 'image' => 'camp/empire', 'texte' => 'Issu des seigneurs féodaux des systèmes, l\'Empire est corrompu par Ostravane, qui s\'en proclame empereur. Ses bannières flottent sur chaque planète conquise.'),
    array('ere' => 'etoiles', 'date' => '2950', 'titre' => 'L\'effondrement des routes', 'image' => 'camp/pirates', 'texte' => 'Un sursaut de magie, venu d\'on ne sait où, gonfle une bulle dans l\'espace des sauts. Quand elle éclate, les cœurs des convoyeurs s\'éteignent en plein saut et les routes commerciales s\'effondrent. L\'Empire rassemble dans ses archives les cartes des routes encore sûres, et en garde seul l\'accès. Les héritiers des Skull\'s et de leurs alliés Sauvages s\'emparent des convois perdus : ce sont les Pirates.'),
    array('ere' => 'etoiles', 'date' => '3012', 'titre' => 'La Rébellion', 'image' => 'camp/rebellion', 'texte' => 'Des Survivalistes lassés de l\'ordre impérial s\'unissent dans l\'ombre à d\'anciens Fantômes, privés de leur pouvoir.'),
    array('ere' => 'etoiles', 'date' => '3020', 'titre' => 'Le Grand Effacement', 'image' => 'univers/effacement', 'texte' => 'Avec l\'aide d\'une super IA, la Rébellion propage dans les archives impériales un virus qui efface toutes les données des planètes et des systèmes, pour se couper de l\'Empire. Depuis, chaque système doit être redécouvert.'),
    array('ere' => 'etoiles', 'date' => UNIVERS_ANNEE_JEU, 'titre' => 'Aujourd\'hui', 'image' => 'combat', 'texte' => 'Les trois camps se disputent chaque planète.'),
);
$ereCourante = null;
?>
<div class="ciel" aria-hidden="true">
    <div class="ciel__nebuleuse" data-vitesse="0.05"></div>
    <div class="ciel__couche ciel__couche--lointaine" data-vitesse="0.1"></div>
    <div class="ciel__couche ciel__couche--moyenne" data-vitesse="0.25"></div>
    <div class="ciel__couche ciel__couche--proche" data-vitesse="0.5"></div>
</div>
<div class="accueil">
    <?= Vue::fond('accueil') ?>
    <h1><?= APP_TITLE ?></h1>
    <p class="accueil__devise">E<strong>x</strong>ploration. E<strong>x</strong>pansion. E<strong>x</strong>ploitation. E<strong>x</strong>termination.</p>
</div>
<section class="frise" aria-label="Chronologie de l'univers">
    <div class="frise__progression" aria-hidden="true"></div>
    <?php foreach($frise as $rang => $etape){ ?>
    <?php if($etape['ere'] !== $ereCourante){ $ereCourante = $etape['ere']; ?>
    <h2 class="frise__ere frise__ere--<?= $ereCourante ?>"><?= htmlspecialchars($eres[$ereCourante]) ?></h2>
    <?php } ?>
    <?php $image = Vue::DOSSIER_IMAGES.'/'.$etape['image'].'.'.Vue::EXTENSION_FOND; ?>
    <article class="frise__etape frise__etape--<?= $etape['ere'] ?><?= $rang % 2 === 1 ? ' frise__etape--droite' : '' ?><?= $etape['date'] === UNIVERS_ANNEE_JEU ? ' frise__etape--jeu' : '' ?>">
        <div class="frise__carte">
            <div class="frise__image"<?= is_file($image) ? ' style="background-image:url('.$image.')"' : '' ?>>
                <span class="frise__date"><?= htmlspecialchars($etape['date']) ?></span>
            </div>
            <div class="frise__corps">
                <h3 class="frise__titre"><?= htmlspecialchars($etape['titre']) ?></h3>
                <p class="frise__texte"><?= htmlspecialchars($etape['texte']) ?></p>
                <?php if($etape['date'] === UNIVERS_ANNEE_2099){ ?>
                <a class="md3-button md3-button--tonal" href="<?= UNIVERS_ADRESSE_2099 ?>" target="_blank" rel="noopener">Époque jouable ici</a>
                <?php } elseif($etape['date'] === UNIVERS_ANNEE_JEU){ ?>
                <a class="md3-button" href="?p=<?= Page::INSCRIPTION ?>">Époque jouable ici</a>
                <?php } ?>
            </div>
        </div>
    </article>
    <?php } ?>
</section>
