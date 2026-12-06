<?php

class Moderation {

    const MESSAGE_REFUSE = 'Ce nom n\'est pas accepté.';
    const ACCENTS = array(
        'à' => 'a', 'â' => 'a', 'ä' => 'a', 'á' => 'a', 'ã' => 'a', 'å' => 'a', 'ç' => 'c',
        'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e', 'î' => 'i', 'ï' => 'i', 'í' => 'i', 'ì' => 'i',
        'ô' => 'o', 'ö' => 'o', 'ó' => 'o', 'ò' => 'o', 'õ' => 'o', 'ù' => 'u', 'û' => 'u', 'ü' => 'u', 'ú' => 'u',
        'ÿ' => 'y', 'ñ' => 'n', 'œ' => 'oe', 'æ' => 'ae',
    );
    const CHIFFRES_ET_SYMBOLES = array('0' => 'o', '1' => 'i', '3' => 'e', '4' => 'a', '5' => 's', '7' => 't', '@' => 'a', '$' => 's', '!' => 'i', '€' => 'e');
    // Refused only as a whole word: short words that hide inside harmless ones (Conseil, Scunthorpe, cockpit).
    const MOTS_ENTIERS = array(
        'con', 'cons', 'cul', 'pute', 'putes', 'bite', 'bites', 'chatte', 'pede', 'pedes', 'pd', 'fdp', 'ntm', 'tg',
        'nique', 'niquer', 'chier', 'idiot', 'viol', 'pedo', 'negro', 'bicot', 'reich', 'heil', 'aryen', 'aryan',
        'cunt', 'twat', 'dick', 'cock', 'fag', 'faggot', 'slut', 'cum', 'sex', 'anal', 'crap', 'fuk', 'rape', 'rapist', 'tits',
    );
    // Refused anywhere in the name, even glued to other letters or split by dots and spaces.
    const RACINES = array(
        'connard', 'conard', 'connasse', 'conasse', 'salop', 'salaud', 'encul', 'putain', 'pouffiasse', 'batard', 'merd', 'couille',
        'nichon', 'branleur', 'branlette', 'enfoire', 'abruti', 'cretin', 'debile', 'imbecile', 'bougnoul',
        'negre', 'youpin', 'bamboula', 'chinetoque', 'fuck', 'shit', 'bitch', 'bastard', 'asshole', 'bullshit',
        'whore', 'pussy', 'penis', 'vagin', 'porn', 'jizz', 'wanker', 'nigger', 'nigga', 'hitler', 'nazi', 'fuhrer',
        'daesh', 'jihad', 'terroris', 'genocid', 'pedophil', 'zoophil', 'violeur',
    );

    public static function estAccepte(string $nom): bool {
        $texte = strtr(strtr(mb_strtolower($nom), self::ACCENTS), self::CHIFFRES_ET_SYMBOLES);
        $mots = self::mots($texte);
        $motsSansDoublons = array_map(array(self::class, 'sansDoublons'), $mots);
        $colle = implode('', $mots);
        $colleSansDoublons = self::sansDoublons($colle);
        foreach(self::MOTS_ENTIERS as $mot){
            $cherches = self::aDesDoublons($mot) ? $mots : $motsSansDoublons;
            if(in_array($mot, $cherches, true)){
                return false;
            }
        }
        foreach(self::RACINES as $racine){
            $cherche = self::aDesDoublons($racine) ? $colle : $colleSansDoublons;
            if(str_contains($cherche, $racine)){
                return false;
            }
        }
        return true;
    }

    private static function mots(string $texte): array {
        $morceaux = preg_split('/[^a-z]+/', $texte, -1, PREG_SPLIT_NO_EMPTY);
        $mots = array();
        $lettresIsolees = '';
        foreach($morceaux as $morceau){
            if(strlen($morceau) === 1){
                $lettresIsolees .= $morceau;
                continue;
            }
            if($lettresIsolees !== ''){
                array_push($mots, $lettresIsolees);
                $lettresIsolees = '';
            }
            array_push($mots, self::deuxAuPlus($morceau));
        }
        if($lettresIsolees !== ''){
            array_push($mots, self::deuxAuPlus($lettresIsolees));
        }
        return $mots;
    }

    private static function deuxAuPlus(string $mot): string {
        return preg_replace('/(.)\1{2,}/', '$1$1', $mot);
    }

    private static function sansDoublons(string $mot): string {
        return preg_replace('/(.)\1+/', '$1', $mot);
    }

    private static function aDesDoublons(string $mot): bool {
        return preg_match('/(.)\1/', $mot) === 1;
    }

}
