<?php

// How many units a player can keep: heavier ones weigh more, planets and outposts raise the limit.
class Effectif {

    const DE_BASE = 40;
    const PAR_PLANETE = 20;
    const PAR_AVANT_POSTE = 20;
    const POIDS_SANS_COMBAT = 1;

    public static function poids(string $type): int {
        return Vaisseau::COMBAT[$type]['places'] ?? Assaut::UNITES[$type]['places'] ?? self::POIDS_SANS_COMBAT;
    }

    public static function occupe(Joueur $joueur): int {
        $db = MyPDO::getInstance();
        $lignes = array_merge(
            $db->query("SELECT type, COUNT(*) AS nombre FROM " . MyPDO::DB_FLAG . "vaisseau WHERE id_joueur=? GROUP BY type",$joueur->id),
            $db->query("SELECT type, COUNT(*) AS nombre FROM " . MyPDO::DB_FLAG . "production WHERE id_joueur=? AND id_vaisseau IS NULL GROUP BY type",$joueur->id)
        );
        $total = 0;
        foreach($lignes as $ligne){
            $total += (int) $ligne->nombre * self::poids($ligne->type);
        }
        return $total;
    }

    public static function maximum(Joueur $joueur): int {
        $query = "SELECT COUNT(*) AS planetes, COALESCE(SUM(" . Batiment::AVANT_POSTE . "),0) AS postes, COALESCE(SUM(bonus=? AND " . Corruption::sqlSans(Corruption::INTIMIDATION) . "),0) AS metropoles FROM " . MyPDO::DB_FLAG . "planete WHERE gouverneur=?";
        $ligne = MyPDO::getInstance()->query($query,Bonus::METROPOLE,$joueur->id)[0];
        return self::DE_BASE + (int) $ligne->planetes * self::PAR_PLANETE + (int) $ligne->postes * self::PAR_AVANT_POSTE + (int) $ligne->metropoles * Bonus::valeur(Bonus::METROPOLE);
    }

    // The tutorial never blocks a production it asks for.
    public static function libre(Joueur $joueur): int {
        return $joueur->enTuto() ? PHP_INT_MAX : max(0, self::maximum($joueur) - self::occupe($joueur));
    }

    public static function limiter(Joueur $joueur, string $type, int $nombre): int {
        return min($nombre, intdiv(self::libre($joueur), self::poids($type)));
    }

}
