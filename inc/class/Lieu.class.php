<?php

// The places named in a message, always as « Planète (système X) »: each name becomes a link to its window.
class Lieu {

    const PREFIXE_SYSTEME = 'système ';
    const CLASSE = 'lieu';

    private static ?string $motif = null;
    private static array $idsParNom = array();
    private static array $connus = array();

    // Takes the raw text of a message, returns its HTML.
    public static function lier(string $texte): string {
        $joueur = Joueur::observateur();
        if($joueur === null || !str_contains($texte, self::PREFIXE_SYSTEME)){
            return htmlspecialchars($texte);
        }
        preg_match_all(self::motif(), $texte, $trouves, PREG_OFFSET_CAPTURE);
        $html = '';
        $position = 0;
        foreach($trouves[1] as $rang => list($nom, $debutDuNom)){
            list($mention, $debut) = $trouves[0][$rang];
            $avant = substr($texte, $position, $debut - $position);
            $systeme = self::connu(self::$idsParNom[$nom], $joueur);
            if($systeme === null){
                $html .= htmlspecialchars($avant.$mention);
            }
            else{
                $html .= self::lierLaPlanete($avant, $systeme).self::lien(Page::systemeSurLaCarte($systeme->id), $mention);
            }
            $position = $debutDuNom + strlen($nom);
        }
        return $html.htmlspecialchars(substr($texte, $position));
    }

    public static function lien(string $adresse, string $nom): string {
        return '<a class="'.self::CLASSE.'" href="'.$adresse.'">'.htmlspecialchars($nom).'</a>';
    }

    // The name of the planet, if any, stands right before the bracket of its system.
    private static function lierLaPlanete(string $avant, Systeme $systeme): string {
        foreach($systeme->planetes as $planete){
            $fin = $planete->nom.' (';
            if(str_ends_with($avant, $fin)){
                $debut = substr($avant, 0, -strlen($fin));
                return htmlspecialchars($debut).self::lien(Page::planete((int) $planete->id), $planete->nom).' (';
            }
        }
        return htmlspecialchars($avant);
    }

    // The longest names first: one may be the beginning of another.
    private static function motif(): string {
        if(self::$motif === null){
            foreach(MyPDO::getInstance()->query("SELECT id, nom FROM systeme ORDER BY CHAR_LENGTH(nom) DESC") as $ligne){
                self::$idsParNom[$ligne->nom] = (int) $ligne->id;
            }
            $noms = array_map(fn($nom) => preg_quote((string) $nom, '/'), array_keys(self::$idsParNom));
            self::$motif = '/'.self::PREFIXE_SYSTEME.'('.implode('|', $noms).')(?!\pL)/u';
        }
        return self::$motif;
    }

    // Null when the player has not discovered it: its window would not open.
    private static function connu(int $idSysteme, Joueur $joueur): ?Systeme {
        if(!array_key_exists($idSysteme, self::$connus)){
            $systeme = new Systeme($idSysteme);
            self::$connus[$idSysteme] = $systeme->estConnuDe($joueur->id) ? $systeme : null;
        }
        return self::$connus[$idSysteme];
    }

}
