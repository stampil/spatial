<?php

// The orders a player gives once, followed by all his fleets, in attack as in defence, even while he is away.
class Ordres {

    const EQUILIBREE = 'equilibree';
    const ASSAUT = 'assaut';
    const REMPART = 'rempart';
    const ESQUIVE = 'esquive';
    // What each posture adds to the damage dealt, to the shields and to the blows avoided, in percent.
    const POSTURES = array(
        self::EQUILIBREE => array('nom' => 'Équilibrée', 'icone' => Icone::DIPLOMATIE, 'gain' => 'Aucun changement', 'perte' => '', 'degats' => 0, 'boucliers' => 0, 'esquive' => 0),
        self::ASSAUT => array('nom' => 'Armes', 'icone' => Icone::CANON, 'gain' => 'Dégâts +20 %', 'perte' => 'Boucliers −50 %', 'degats' => 20, 'boucliers' => -50, 'esquive' => 0),
        self::REMPART => array('nom' => 'Boucliers', 'icone' => Icone::BOUCLIER, 'gain' => 'Boucliers +50 %', 'perte' => 'Dégâts −20 %', 'degats' => -20, 'boucliers' => 50, 'esquive' => 0),
        self::ESQUIVE => array('nom' => 'Moteurs', 'icone' => Icone::ELAN, 'gain' => 'Coups reçus −20 %', 'perte' => 'Dégâts −20 %', 'degats' => -20, 'boucliers' => 0, 'esquive' => 25),
    );
    const ENCERCLER = 'encercler';
    const A_DISTANCE = 'distance';
    const FORMATIONS = array(
        self::A_DISTANCE => array('nom' => 'À distance', 'effet' => 'chaque groupe choisit sa cible'),
        self::ENCERCLER => array('nom' => 'Encercler', 'effet' => 'tous sur une seule cible'),
    );
    const CIBLES = array(
        Bataille::ARMES => array('nom' => 'Armes', 'effet' => 'ses tirs perdent la moitié de leur force'),
        Bataille::BOUCLIERS => array('nom' => 'Boucliers', 'effet' => 'ils ne se rechargent plus'),
        Bataille::HANGAR => array('nom' => 'Hangar', 'effet' => 'ses chasseurs restent cloués'),
        Bataille::MOTEURS => array('nom' => 'Moteurs', 'effet' => 'il ne peut plus fuir'),
    );
    const RETRAITE_PAR_DEFAUT = 55;
    const JAMAIS = 100;
    const RETRAITES = array(25 => 'À 25 % de pertes', self::RETRAITE_PAR_DEFAUT => 'À 55 % de pertes', 75 => 'À 75 % de pertes', self::JAMAIS => 'Jamais');
    const CHARGE = 'charge';
    const COUVERT = 'couvert';
    // What each ground posture adds to the damage dealt and to the damage taken, in percent.
    const POSTURES_AU_SOL = array(
        self::EQUILIBREE => array('nom' => 'Équilibrée', 'icone' => Icone::DIPLOMATIE, 'gain' => 'Aucun changement', 'perte' => '', 'degats' => 0, 'subis' => 0),
        self::CHARGE => array('nom' => 'Charge', 'icone' => Icone::ELAN, 'gain' => 'Dégâts +20 %', 'perte' => 'Coups reçus +20 %', 'degats' => 20, 'subis' => 20),
        self::COUVERT => array('nom' => 'À couvert', 'icone' => Icone::COUVERT, 'gain' => 'Coups reçus −20 %', 'perte' => 'Dégâts −20 %', 'degats' => -20, 'subis' => -20),
    );
    const CHACUN_SA_CIBLE = 'chacun';
    const CIBLES_AU_SOL = array(
        self::CHACUN_SA_CIBLE => 'Chacun sa cible',
        Assaut::INFANTERIE => 'Infanterie d\'abord',
        Assaut::VEHICULES => 'Véhicules d\'abord',
        Assaut::STRUCTURES => 'Structures d\'abord',
    );

    public static function parDefaut(): array {
        return array('posture' => self::EQUILIBREE, 'formation' => self::A_DISTANCE, 'cible' => Bataille::ARMES, 'retraite' => self::RETRAITE_PAR_DEFAUT);
    }

    public static function du(Joueur $joueur): array {
        return array('posture' => $joueur->ordre_posture, 'formation' => $joueur->ordre_formation, 'cible' => $joueur->ordre_cible, 'retraite' => $joueur->ordre_retraite);
    }

    public static function parDefautAuSol(): array {
        return array('sol_posture' => self::EQUILIBREE, 'sol_cible' => self::CHACUN_SA_CIBLE, 'sol_repli' => self::JAMAIS);
    }

    public static function auSolDe(Joueur $joueur): array {
        return array('sol_posture' => $joueur->ordre_sol_posture, 'sol_cible' => $joueur->ordre_sol_cible, 'sol_repli' => $joueur->ordre_sol_repli);
    }

    public static function tousDe(Joueur $joueur): array {
        return array_merge(self::du($joueur), self::auSolDe($joueur));
    }

    // Every order of the form with the choices it accepts.
    public static function champs(): array {
        return array(
            'posture' => self::POSTURES,
            'formation' => self::FORMATIONS,
            'cible' => self::CIBLES,
            'retraite' => self::RETRAITES,
            'sol_posture' => self::POSTURES_AU_SOL,
            'sol_cible' => self::CIBLES_AU_SOL,
            'sol_repli' => self::RETRAITES,
        );
    }

    public static function donner(Joueur $joueur, array $ordres): ?string {
        foreach(self::champs() as $cle => $choix){
            if(!isset($choix[$ordres[$cle]])){
                return 'Ordre inconnu.';
            }
        }
        $query = "UPDATE joueur SET ordre_posture=?, ordre_formation=?, ordre_cible=?, ordre_retraite=?, ordre_sol_posture=?, ordre_sol_cible=?, ordre_sol_repli=? WHERE id=?";
        MyPDO::getInstance()->query($query,$ordres['posture'],$ordres['formation'],$ordres['cible'],$ordres['retraite'],$ordres['sol_posture'],$ordres['sol_cible'],$ordres['sol_repli'],$joueur->id);
        Mission::reussir($joueur, Mission::ORDRES);
        return null;
    }

}
