<?php

// The advertisements of the welcome page: our own games, until a network fills the place.
class Reclame {

    const DOSSIER = 'reclame';
    const ADRESSE_CENTURION = 'https://centurion.gamer.free/';
    const ADRESSE_FRENCH_TOUCH = 'https://ww2.gamer.free/';

    public static function liste(): array {
        return array(
            array(
                'cle' => 'eckume-3046', 'nom' => MARQUE_NOM, 'accent' => UNIVERS_ANNEE_JEU,
                'accroche' => 'Trois camps. Une galaxie. Gratuit.',
                'adresse' => Page::lien(Page::INSCRIPTION), 'externe' => false,
            ),
            array(
                'cle' => 'eckume-2099', 'nom' => MARQUE_NOM, 'accent' => UNIVERS_ANNEE_2099,
                'accroche' => 'À vous d\'écrire l\'histoire.',
                'adresse' => UNIVERS_ADRESSE_2099, 'externe' => true,
            ),
            array(
                'cle' => 'centurion', 'nom' => '', 'accent' => 'Centurion',
                'accroche' => 'Quatre empereurs. Choisis le tien.',
                'adresse' => self::ADRESSE_CENTURION, 'externe' => true,
            ),
            array(
                'cle' => 'french-touch', 'nom' => 'French', 'accent' => 'Touch',
                'accroche' => 'Commande ton escadrille.',
                'adresse' => self::ADRESSE_FRENCH_TOUCH, 'externe' => true,
            ),
        );
    }

    public static function image(string $cle): string {
        return Vue::DOSSIER_IMAGES.'/'.self::DOSSIER.'/'.$cle.'.'.Vue::EXTENSION_OBJET;
    }

}
