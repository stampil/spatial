<?php

// A trade route links two systems: holding a planet at both ends earns credits and shortens the trips along it.
class Route {

    const REVENU = 20;
    const REDUCTION_POURCENT = 25;

    // Every new system is linked to its nearest neighbour.
    public static function relier(int $idSysteme, int $x, int $y): void {
        $query = "INSERT INTO " . MyPDO::DB_FLAG . "route (id_systeme_a,id_systeme_b) SELECT id, ? FROM " . MyPDO::DB_FLAG . "systeme WHERE id<>? ORDER BY (x-?)*(x-?)+(y-?)*(y-?), id LIMIT 1";
        MyPDO::getInstance()->query($query,$idSysteme,$idSysteme,$x,$x,$y,$y);
    }

    public static function toutes(): array {
        return MyPDO::getInstance()->query("SELECT id_systeme_a, id_systeme_b FROM " . MyPDO::DB_FLAG . "route");
    }

    public static function voisins(int $idSysteme): array {
        $voisins = array();
        foreach(self::toutes() as $route){
            if((int) $route->id_systeme_a === $idSysteme){
                $voisins[] = (int) $route->id_systeme_b;
            }
            elseif((int) $route->id_systeme_b === $idSysteme){
                $voisins[] = (int) $route->id_systeme_a;
            }
        }
        return $voisins;
    }

    public static function tenues(Joueur $joueur): array {
        $gouvernes = "(SELECT id_systeme FROM " . MyPDO::DB_FLAG . "planete WHERE gouverneur=?)";
        $query = "SELECT id_systeme_a, id_systeme_b FROM " . MyPDO::DB_FLAG . "route WHERE id_systeme_a IN $gouvernes AND id_systeme_b IN $gouvernes";
        return MyPDO::getInstance()->query($query,$joueur->id,$joueur->id);
    }

    public static function revenuDe(Joueur $joueur): int {
        return count(self::tenues($joueur)) * self::REVENU;
    }

    public static function estTenue(Joueur $joueur, int $idSysteme, int $idAutreSysteme): bool {
        foreach(self::tenues($joueur) as $route){
            $bouts = array((int) $route->id_systeme_a, (int) $route->id_systeme_b);
            if($idSysteme !== $idAutreSysteme && in_array($idSysteme, $bouts, true) && in_array($idAutreSysteme, $bouts, true)){
                return true;
            }
        }
        return false;
    }

}
