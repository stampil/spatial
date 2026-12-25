<?php

class Classement {

    public static function joueurs(): array {
        $planetes = array();
        $query = "SELECT gouverneur, COUNT(*) AS nombre FROM planete WHERE gouverneur<>0 GROUP BY gouverneur";
        foreach(MyPDO::getInstance()->query($query) as $ligne){
            $planetes[$ligne->gouverneur] = (int) $ligne->nombre;
        }
        $forces = array();
        $query = "SELECT id_joueur, type, COUNT(*) AS nombre FROM vaisseau GROUP BY id_joueur, type";
        foreach(MyPDO::getInstance()->query($query) as $ligne){
            $forces[$ligne->id_joueur] = ($forces[$ligne->id_joueur] ?? 0) + $ligne->nombre * Modele::force($ligne->type, Joueur::campDe((int) $ligne->id_joueur));
        }
        $classement = array();
        foreach(Joueur::liste() as $ligne){
            array_push($classement, array('id' => (int) $ligne->id, 'planetes' => $planetes[$ligne->id] ?? 0, 'force' => $forces[$ligne->id] ?? 0));
        }
        usort($classement, function (array $premier, array $second): int {
            return array($second['planetes'], $second['force'], $premier['id']) <=> array($premier['planetes'], $premier['force'], $second['id']);
        });
        return $classement;
    }

    // The same ranking, cut by camp.
    public static function joueursParCamp(): array {
        $campDuJoueur = array_column(Joueur::liste(), 'id_camp', 'id');
        $classement = array();
        foreach(self::joueurs() as $ligne){
            $classement[$campDuJoueur[$ligne['id']]][] = $ligne;
        }
        return $classement;
    }

    // Where the player stands: the position, the planets and the strength.
    public static function du(int $idJoueur): array {
        $classement = self::joueurs();
        $rang = array_search($idJoueur, array_column($classement, 'id'), true);
        return array('position' => $rang + 1) + $classement[$rang];
    }

    public static function planetesNeutres(): int {
        $query = "SELECT COUNT(*) AS nombre FROM planete WHERE id_camp IS NULL AND detruite=0";
        return MyPDO::getInstance()->compter($query);
    }

    public static function camps(): array {
        $planetes = array();
        $query = "SELECT id_camp, COUNT(*) AS nombre FROM planete WHERE id_camp IS NOT NULL GROUP BY id_camp";
        foreach(MyPDO::getInstance()->query($query) as $ligne){
            $planetes[$ligne->id_camp] = (int) $ligne->nombre;
        }
        $classement = array();
        foreach(Camp::liste() as $ligne){
            array_push($classement, array('id' => (int) $ligne->id, 'planetes' => $planetes[$ligne->id] ?? 0));
        }
        usort($classement, function (array $premier, array $second): int {
            return array($second['planetes'], $premier['id']) <=> array($premier['planetes'], $second['id']);
        });
        return $classement;
    }

}
