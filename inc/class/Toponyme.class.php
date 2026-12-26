<?php

// Makes up the names of systems and planets: words that can be said, never used twice in the galaxy.
class Toponyme {

    const DEBUTS = array(
        'Abr', 'Ald', 'Arn', 'Aur', 'Bel', 'Bor', 'Brann', 'Cald', 'Cer', 'Cindr', 'Dael', 'Dorn', 'Drav', 'Elv', 'Emb', 'Esk', 'Fal', 'Fenn', 'Frost',
        'Galv', 'Gor', 'Grim', 'Hald', 'Hel', 'Hyr', 'Ilm', 'Isk', 'Ivr', 'Jar', 'Jorv', 'Kald', 'Kest', 'Kyr', 'Lorn', 'Lum', 'Lys', 'Mald', 'Mer', 'Morv',
        'Nev', 'Norv', 'Nyx', 'Obr', 'Orl', 'Ost', 'Pall', 'Perr', 'Pyr', 'Quor', 'Quill', 'Rav', 'Rhen', 'Rusk', 'Selv', 'Sorr', 'Stell', 'Tern', 'Thal', 'Tyr',
        'Ulv', 'Umbr', 'Urs', 'Vall', 'Ver', 'Vorn', 'Wald', 'Wyr', 'Xel', 'Xer', 'Yld', 'Yss', 'Zar', 'Zeph',
    );
    const MILIEUX = array('ad', 'al', 'am', 'av', 'el', 'en', 'er', 'ess', 'im', 'od', 'or', 'ur');
    const FINS_DE_SYSTEME = array('ande', 'ane', 'aris', 'elle', 'esse', 'ie', 'onde', 'oria', 'une', 'yne');
    const FINS_DE_PLANETE = array('a', 'ace', 'an', 'ar', 'ath', 'en', 'eth', 'ia', 'ine', 'is', 'ode', 'on', 'or', 'os', 'um', 'us', 'yr');

    public static function deSysteme(): string {
        $pris = array_column(MyPDO::getInstance()->query("SELECT nom FROM systeme"), 'nom');
        do{
            $nom = self::tirer(self::DEBUTS).self::tirer(self::MILIEUX).self::tirer(self::FINS_DE_SYSTEME);
        }while(in_array($nom, $pris, true) || !Moderation::estAccepte($nom));
        return $nom;
    }

    // The planets of a same system never start with the same letter: they are told apart at a glance.
    public static function dePlanete(int $idSysteme): string {
        $pris = array();
        $initiales = array();
        foreach(MyPDO::getInstance()->query("SELECT nom, id_systeme FROM planete") as $planete){
            $pris[] = $planete->nom;
            if((int) $planete->id_systeme === $idSysteme){
                $initiales[] = mb_substr($planete->nom, 0, 1);
            }
        }
        do{
            $milieu = random_int(0, 1) === 1 ? self::tirer(self::MILIEUX) : '';
            $nom = self::tirer(self::DEBUTS).$milieu.self::tirer(self::FINS_DE_PLANETE);
        }while(in_array($nom, $pris, true) || in_array($nom[0], $initiales, true) || !Moderation::estAccepte($nom));
        return $nom;
    }

    private static function tirer(array $syllabes): string {
        return $syllabes[random_int(0, count($syllabes) - 1)];
    }

}
