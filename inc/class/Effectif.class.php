<?php

// The room a player has for his units: each one takes its places, planets, farms and outposts bring more.
class Effectif {

    const PAR_PLANETE = 20;
    const PAR_FERME = 20;
    const PAR_AVANT_POSTE = 40;
    const COMPLET = 'Places insuffisantes : construisez des fermes.';

    public static function places(string $type): int {
        return Vaisseau::CATALOGUE[$type]['places'];
    }

    // Every unit of the player by type, built or on the way.
    private static function compter(Joueur $joueur): array {
        $nombres = Vaisseau::compositionDuJoueur($joueur->id);
        $query = "SELECT type, COUNT(*) AS nombre FROM production WHERE id_joueur=? AND id_vaisseau IS NULL GROUP BY type";
        foreach(MyPDO::getInstance()->query($query,$joueur->id) as $ligne){
            $nombres[$ligne->type] = ($nombres[$ligne->type] ?? 0) + (int) $ligne->nombre;
        }
        return $nombres;
    }

    private static function additionner(array $nombres): int {
        $total = 0;
        foreach($nombres as $type => $nombre){
            $total += $nombre * self::places($type);
        }
        return $total;
    }

    public static function occupe(Joueur $joueur): int {
        return self::additionner(self::compter($joueur));
    }

    // Whether a unit can leave the factory: a planet lost since the order takes its places away.
    public static function accueille(Joueur $joueur, string $type): bool {
        if($joueur->enTuto()){
            return true;
        }
        $enService = self::additionner(Vaisseau::compositionDuJoueur($joueur->id));
        return $enService + self::places($type) <= self::maximum($joueur);
    }

    public static function maximum(Joueur $joueur): int {
        $query = "SELECT COUNT(*) AS planetes, COALESCE(SUM(" . Batiment::FERME . "),0) AS fermes,
            COALESCE(SUM(" . Batiment::AVANT_POSTE . "),0) AS postes,
            COALESCE(SUM(bonus=? AND " . Corruption::sqlSans(Corruption::INTIMIDATION) . "),0) AS metropoles
            FROM planete
            WHERE gouverneur=?";
        $ligne = MyPDO::getInstance()->query($query,Bonus::METROPOLE,$joueur->id)[0];
        return (int) $ligne->planetes * self::PAR_PLANETE
            + (int) $ligne->fermes * self::PAR_FERME
            + (int) $ligne->postes * self::PAR_AVANT_POSTE
            + (int) $ligne->metropoles * Bonus::valeur(Bonus::METROPOLE);
    }

    // The tutorial never blocks a production it asks for.
    public static function libre(Joueur $joueur): int {
        return $joueur->enTuto() ? PHP_INT_MAX : max(0, self::maximum($joueur) - self::occupe($joueur));
    }

    public static function limiter(Joueur $joueur, string $type, int $nombre): int {
        return min($nombre, intdiv(self::libre($joueur), self::places($type)), self::restants($joueur, $type));
    }

    // Some ships are limited to a few per player, whatever room is left.
    private static function restants(Joueur $joueur, string $type): int {
        $maximum = Vaisseau::CATALOGUE[$type]['maximum'] ?? PHP_INT_MAX;
        return max(0, $maximum - (self::compter($joueur)[$type] ?? 0));
    }

}
