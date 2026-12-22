<?php

// The orders a player gives once, followed by all his fleets, in attack as in defence, even while he is away.
class Ordres {

    const EQUILIBREE = 'equilibree';
    const ASSAUT = 'assaut';
    const REMPART = 'rempart';
    const ESQUIVE = 'esquive';
    // What each posture adds to the damage dealt, to the shields and to the blows avoided, in percent.
    const POSTURES = array(
        self::EQUILIBREE => array('nom' => 'Équilibrée', 'effet' => 'Aucun changement', 'degats' => 0, 'boucliers' => 0, 'esquive' => 0),
        self::ASSAUT => array('nom' => 'Toute puissance aux armes', 'effet' => 'Dégâts +20 %, boucliers −50 %', 'degats' => 20, 'boucliers' => -50, 'esquive' => 0),
        self::REMPART => array('nom' => 'Toute puissance aux boucliers', 'effet' => 'Boucliers +50 %, dégâts −20 %', 'degats' => -20, 'boucliers' => 50, 'esquive' => 0),
        self::ESQUIVE => array('nom' => 'Toute puissance aux moteurs', 'effet' => 'Coups reçus −20 %, dégâts −20 %', 'degats' => -20, 'boucliers' => 0, 'esquive' => 25),
    );
    const CIBLES = array(
        Bataille::ARMES => 'Armes : ses tirs perdent la moitié de leur force',
        Bataille::BOUCLIERS => 'Boucliers : ils ne se rechargent plus',
        Bataille::HANGAR => 'Hangar : ses chasseurs restent cloués',
        Bataille::MOTEURS => 'Moteurs : il ne peut plus fuir',
    );
    const RETRAITE_PAR_DEFAUT = 55;
    const RETRAITES = array(25 => 'À 25 % de pertes', self::RETRAITE_PAR_DEFAUT => 'À 55 % de pertes', 75 => 'À 75 % de pertes', 100 => 'Jamais');

    public static function parDefaut(): array {
        return array('posture' => self::EQUILIBREE, 'cible' => Bataille::ARMES, 'retraite' => self::RETRAITE_PAR_DEFAUT);
    }

    public static function du(Joueur $joueur): array {
        return array('posture' => $joueur->ordre_posture, 'cible' => $joueur->ordre_cible, 'retraite' => $joueur->ordre_retraite);
    }

    public static function donner(Joueur $joueur, string $posture, string $cible, int $retraite): ?string {
        if(!isset(self::POSTURES[$posture]) || !isset(self::CIBLES[$cible]) || !isset(self::RETRAITES[$retraite])){
            return 'Ordre inconnu.';
        }
        MyPDO::getInstance()->query("UPDATE " . MyPDO::DB_FLAG . "joueur SET ordre_posture=?, ordre_cible=?, ordre_retraite=? WHERE id=?",$posture,$cible,$retraite,$joueur->id);
        Mission::reussir($joueur, Mission::ORDRES);
        return null;
    }

}
