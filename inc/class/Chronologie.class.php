<?php

// The history of the universe, told on the welcome page from the oldest event to the present day.
class Chronologie {

    const TERRE = 'terre';
    const REFLUX = 'reflux';
    const ETOILES = 'etoiles';
    const ERES = array(
        self::TERRE => 'La Terre',
        self::REFLUX => 'Le Reflux',
        self::ETOILES => 'Les étoiles',
    );
    const ETAPES = array(
        array(
            'ere' => self::TERRE, 'date' => '2081',
            'titre' => 'Le Déclin',
            'image' => 'univers/declin',
            'texte' => 'Le climat s\'effondre, les famines frappent jusqu\'aux grandes puissances, les gouvernements tombent.',
        ),
        array(
            'ere' => self::TERRE, 'date' => '2091',
            'titre' => 'La Fin nucléaire',
            'image' => 'univers/fin-nucleaire',
            'texte' => 'La dernière guerre mondiale éclate'.ESPACE_INSECABLE.': onze ogives s\'envolent.',
        ),
        array(
            'ere' => self::TERRE, 'date' => '2091',
            'titre' => 'La Nuit des Portails',
            'image' => 'univers/portails',
            'texte' => 'Une poignée d\'éveillés ouvre onze portails magiques qui avalent toutes les ogives. Après eux, la magie se répand sur le monde.',
        ),
        array(
            'ere' => self::TERRE, 'date' => '2097',
            'titre' => 'Les dragons',
            'image' => 'univers/dragons',
            'texte' => 'Les portails menaient vers d\'autres mondes. Ce qui en sort, à commencer par les dragons, réduit la Terre en cendres.',
        ),
        array(
            'ere' => self::TERRE, 'date' => UNIVERS_ANNEE_2099,
            'titre' => MARQUE_NOM,
            'image' => 'univers/eckume',
            'texte' => 'La dernière cité-forteresse tient bon, et les factions y naissent.',
        ),
        array(
            'ere' => self::REFLUX, 'date' => '2140',
            'titre' => 'Le Reflux',
            'image' => 'univers/reflux',
            'texte' => 'La magie se retire de la Terre aussi vite qu\'elle était venue. Les éveillés perdent leurs dons un à un, et plus personne ne sait ouvrir un portail.',
        ),
        array(
            'ere' => self::REFLUX, 'date' => '2163',
            'titre' => 'Le Cœur de saut',
            'image' => 'page/connection',
            'texte' => 'Les derniers éveillés d\'ECKUME et ses ingénieurs enferment ce qui reste de la magie dans des cœurs scellés. Ces cœurs n\'ouvrent plus de portails'.ESPACE_INSECABLE.': ils plient l\'espace le temps d\'un saut. Le premier vaisseau qui en est équipé porte le nom de la cité, ECKUME.',
        ),
        array(
            'ere' => self::ETOILES, 'date' => '2210 – 2600',
            'titre' => 'La Dispersion',
            'image' => 'evenement-decouverte',
            'texte' => 'Les vaisseaux à cœur quittent une Terre épuisée. Des colonies naissent sur des milliers de mondes, reliées par de longues routes de convoyeurs. Les cœurs ne se fabriquent plus, ils se récupèrent'.ESPACE_INSECABLE.': chaque épave devient un trésor.',
        ),
        array(
            'ere' => self::ETOILES, 'date' => '2710',
            'titre' => 'L\'Empire',
            'image' => 'camp/empire',
            'texte' => 'Issu des seigneurs féodaux des systèmes, l\'Empire est corrompu par Ostravane, qui s\'en proclame empereur. Ses bannières flottent sur chaque planète conquise.',
        ),
        array(
            'ere' => self::ETOILES, 'date' => '2950',
            'titre' => 'L\'effondrement des routes',
            'image' => 'camp/pirates',
            'texte' => 'Un sursaut de magie, venu d\'on ne sait où, gonfle une bulle dans l\'espace des sauts. Quand elle éclate, les cœurs des convoyeurs s\'éteignent en plein saut et les routes commerciales s\'effondrent. L\'Empire rassemble dans ses archives les cartes des routes encore sûres, et en garde seul l\'accès. Les héritiers des Skull\'s et de leurs alliés Sauvages s\'emparent des convois perdus'.ESPACE_INSECABLE.': ce sont les Pirates.',
        ),
        array(
            'ere' => self::ETOILES, 'date' => '3012',
            'titre' => 'La Rébellion',
            'image' => 'camp/rebellion',
            'texte' => 'Des Survivalistes lassés de l\'ordre impérial s\'unissent dans l\'ombre à d\'anciens Fantômes, privés de leur pouvoir.',
        ),
        array(
            'ere' => self::ETOILES, 'date' => '3020',
            'titre' => 'Le Grand Effacement',
            'image' => 'univers/effacement',
            'texte' => 'Avec l\'aide d\'une super IA, la Rébellion propage dans les archives impériales un virus qui efface toutes les données des planètes et des systèmes, pour se couper de l\'Empire. Depuis, chaque système doit être redécouvert.',
        ),
        array(
            'ere' => self::ETOILES, 'date' => UNIVERS_ANNEE_JEU,
            'titre' => 'Aujourd\'hui',
            'image' => 'combat',
            'texte' => 'Les trois camps se disputent chaque planète.',
        ),
    );

    public static function image(array $etape): string {
        return Vue::DOSSIER_IMAGES.'/'.$etape['image'].'.'.Vue::EXTENSION_FOND;
    }

    // An event that lasts, such as '2210 – 2600', stands at its first year.
    public static function annee(array $etape): int {
        return (int) $etape['date'];
    }

}
