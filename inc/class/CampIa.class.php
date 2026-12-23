<?php

// One account per camp, played by the machine with the rules and the means of a player.
class CampIa {

    const SUFFIXE = ' (IA)';
    const TOUR_SECONDES = 240;

    // At most one turn per call, and one rhythm for the whole universe, however many players are there.
    public static function jouer(): void {
        foreach(Camp::liste() as $ligne){
            $idCamp = (int) $ligne->id;
            $ia = self::du($idCamp) ?? Joueur::inscrireIa($ligne->nom.self::SUFFIXE, $idCamp);
            if($ia !== null && self::reserverLeTour($ia)){
                self::jouerLeTour($ia);
                return;
            }
        }
    }

    public static function estReserve(string $nom): bool {
        return str_ends_with(mb_strtolower(trim($nom)), mb_strtolower(trim(self::SUFFIXE)));
    }

    private static function du(int $idCamp): ?Joueur {
        $lignes = MyPDO::getInstance()->query("SELECT id FROM joueur WHERE ia=1 AND id_camp=?",$idCamp);
        return count($lignes) === 0 ? null : new Joueur((int) $lignes[0]->id);
    }

    private static function reserverLeTour(Joueur $ia): bool {
        $db = MyPDO::getInstance();
        $limite = Tools::formatDate(time() - dureeDuJeu(self::TOUR_SECONDES));
        $db->query("UPDATE joueur SET ia_tour=? WHERE id=? AND (ia_tour IS NULL OR ia_tour<=?)",Tools::now(),$ia->id,$limite);
        return $db->lastRowCount === 1;
    }

    // The session is already written and closed: what the machine reads and is told never reaches the player.
    private static function jouerLeTour(Joueur $ia): void {
        $_SESSION = array(SESSION_JOUEUR => $ia->id);
        Joueur::observer($ia);
        $ia->resolveEvents();
        if(count(Planete::coloniesDe($ia->id)) === 0){
            $ia->repartirSeul();
        }
        (new StrategieIa($ia))->jouer();
        MyPDO::getInstance()->query("DELETE FROM journal WHERE id_joueur=?",$ia->id);
    }

}
