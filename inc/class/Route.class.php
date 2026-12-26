<?php

// A trade route links two systems: holding a planet at both ends earns credits and shortens the trips along it.
class Route {

    const REVENU = 20;
    const REDUCTION_POURCENT = 25;

    private static ?array $reseau = null;
    private static array $precedents = array();

    // A new system is linked to each system it has no other star in between with: its nearest neighbour is always one of them.
    public static function relier(int $idSysteme): void {
        $query = "INSERT INTO route (id_systeme_a,id_systeme_b)
            SELECT autre.id, nouveau.id FROM systeme nouveau JOIN systeme autre ON autre.id<>nouveau.id
            WHERE nouveau.id=? AND NOT EXISTS (
                SELECT 1 FROM systeme entre WHERE entre.id NOT IN (autre.id, nouveau.id)
                AND GREATEST(POW(entre.x-nouveau.x,2)+POW(entre.y-nouveau.y,2), POW(entre.x-autre.x,2)+POW(entre.y-autre.y,2)) < POW(autre.x-nouveau.x,2)+POW(autre.y-nouveau.y,2)
            )";
        MyPDO::getInstance()->query($query,$idSysteme);
        self::oublier();
    }

    public static function ouvrir(int $idSysteme, int $idNouveauSysteme): void {
        MyPDO::getInstance()->query("INSERT IGNORE INTO route (id_systeme_a,id_systeme_b) VALUES (?,?)",$idSysteme,$idNouveauSysteme);
        self::oublier();
    }

    private static function oublier(): void {
        self::$reseau = null;
        self::$precedents = array();
    }

    // Every system with its place on the map, and the length of each route that leaves it.
    private static function reseau(): array {
        if(self::$reseau === null){
            $reseau = array();
            foreach(MyPDO::getInstance()->query("SELECT id, x, y FROM systeme") as $systeme){
                $reseau[(int) $systeme->id] = array('x' => (int) $systeme->x, 'y' => (int) $systeme->y, 'voisins' => array());
            }
            foreach(self::toutes() as $route){
                $de = (int) $route->id_systeme_a;
                $vers = (int) $route->id_systeme_b;
                $longueur = (int) round(hypot($reseau[$de]['x'] - $reseau[$vers]['x'], $reseau[$de]['y'] - $reseau[$vers]['y']));
                $reseau[$de]['voisins'][$vers] = $longueur;
                $reseau[$vers]['voisins'][$de] = $longueur;
            }
            self::$reseau = $reseau;
        }
        return self::$reseau;
    }

    // For each system, the star just before it on the shortest way from the departure (Dijkstra).
    private static function precedents(int $idDepart): array {
        if(!isset(self::$precedents[$idDepart])){
            $reseau = self::reseau();
            $precedents = array();
            $longueurs = array($idDepart => 0);
            $aVisiter = array($idDepart => 0);
            while(count($aVisiter) > 0){
                $plusProche = array_search(min($aVisiter), $aVisiter, true);
                unset($aVisiter[$plusProche]);
                foreach($reseau[$plusProche]['voisins'] as $voisin => $longueur){
                    $total = $longueurs[$plusProche] + $longueur;
                    if(!isset($longueurs[$voisin]) || $total < $longueurs[$voisin]){
                        $longueurs[$voisin] = $total;
                        $precedents[$voisin] = $plusProche;
                        $aVisiter[$voisin] = $total;
                    }
                }
            }
            self::$precedents[$idDepart] = $precedents;
        }
        return self::$precedents[$idDepart];
    }

    // The stars a trip goes through, from its departure to its destination.
    public static function chemin(int $idDepart, int $idDestination): array {
        $precedents = self::precedents($idDepart);
        $chemin = array($idDestination);
        while(isset($precedents[$chemin[0]])){
            array_unshift($chemin, $precedents[$chemin[0]]);
        }
        return $chemin;
    }

    public static function position(int $idSysteme): array {
        $systeme = self::reseau()[$idSysteme];
        return array('x' => $systeme['x'], 'y' => $systeme['y']);
    }

    // The routes between two systems, each with its two ends and its length.
    private static function troncons(int $idDepart, int $idDestination): array {
        $reseau = self::reseau();
        $chemin = self::chemin($idDepart, $idDestination);
        $troncons = array();
        for($i = 1; $i < count($chemin); $i++){
            $troncons[] = array('de' => $chemin[$i - 1], 'vers' => $chemin[$i], 'longueur' => $reseau[$chemin[$i - 1]]['voisins'][$chemin[$i]]);
        }
        return $troncons;
    }

    public static function longueur(int $idDepart, int $idDestination): int {
        return array_sum(array_column(self::troncons($idDepart, $idDestination), 'longueur'));
    }

    public static function toutes(): array {
        return MyPDO::getInstance()->query("SELECT id_systeme_a, id_systeme_b FROM route");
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

    // The neighbours that the player has discovered.
    public static function voisinsConnus(Joueur $joueur, int $idSysteme): array {
        $connus = array();
        foreach(self::voisins($idSysteme) as $idVoisin){
            $voisin = new Systeme($idVoisin);
            if($voisin->estConnuDe($joueur->id)){
                $connus[] = $voisin;
            }
        }
        return $connus;
    }

    public static function tenues(Joueur $joueur): array {
        $gouvernes = "(SELECT id_systeme FROM planete WHERE gouverneur=?)";
        $query = "SELECT id_systeme_a, id_systeme_b FROM route WHERE id_systeme_a IN $gouvernes AND id_systeme_b IN $gouvernes";
        return MyPDO::getInstance()->query($query,$joueur->id,$joueur->id);
    }

    public static function revenuDe(Joueur $joueur): int {
        return count(self::tenues($joueur)) * self::REVENU;
    }

    public static function estTenue(Joueur $joueur, int $idSysteme, int $idAutreSysteme): bool {
        return isset(self::tenuesParSysteme($joueur)[$idSysteme][$idAutreSysteme]);
    }

    private static function tenuesParSysteme(Joueur $joueur): array {
        $tenues = array();
        foreach(self::tenues($joueur) as $route){
            $tenues[(int) $route->id_systeme_a][(int) $route->id_systeme_b] = true;
            $tenues[(int) $route->id_systeme_b][(int) $route->id_systeme_a] = true;
        }
        return $tenues;
    }

    // Each route held shortens its own part of the trip, not the rest.
    public static function reductionDuTrajet(Joueur $joueur, int $idDepart, int $idDestination): int {
        $tenues = self::tenuesParSysteme($joueur);
        $longueurTenue = 0;
        foreach(self::troncons($idDepart, $idDestination) as $troncon){
            if(isset($tenues[$troncon['de']][$troncon['vers']])){
                $longueurTenue += $troncon['longueur'];
            }
        }
        return intdiv(self::REDUCTION_POURCENT * $longueurTenue, self::longueur($idDepart, $idDestination));
    }

}
