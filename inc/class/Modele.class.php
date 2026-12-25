<?php

// What every unit is worth in each camp: price, hull, shield and fire per second of battle.
// Balanced as a whole: run tools/mesurer-equilibre.php before and after touching one figure.
class Modele {

    const CREDITS_PAR_POINT = 5;
    const PAR_CAMP = array(
        Camp::EMPIRE => array(
            Vaisseau::CHASSEUR => array('prix' => 20, 'coque' => 102, 'bouclier' => 0, 'recharge' => 0, 'tir' => 2.4, 'tirEscadrons' => 12.5, 'torpilles' => 0, 'agilite' => 11, 'bombardement' => 0, 'chasseurs' => 0, 'troupes' => 0, 'hyperespace' => false),
            Vaisseau::INTERCEPTEUR => array('prix' => 30, 'coque' => 92, 'bouclier' => 0, 'recharge' => 0, 'tir' => 1.8, 'tirEscadrons' => 14, 'torpilles' => 0, 'agilite' => 17, 'bombardement' => 0, 'chasseurs' => 0, 'troupes' => 0, 'hyperespace' => false),
            Vaisseau::TORPILLEUR => array('prix' => 25, 'coque' => 114, 'bouclier' => 0, 'recharge' => 0, 'tir' => 6.2, 'tirEscadrons' => 8, 'torpilles' => 31, 'agilite' => 9, 'bombardement' => 2, 'chasseurs' => 0, 'troupes' => 0, 'hyperespace' => false),
            Vaisseau::CHASSEUR_LOURD => array('prix' => 30, 'coque' => 110, 'bouclier' => 8, 'recharge' => 0, 'tir' => 2.8, 'tirEscadrons' => 12, 'torpilles' => 18, 'agilite' => 12, 'bombardement' => 1, 'chasseurs' => 0, 'troupes' => 0, 'hyperespace' => true),
            Vaisseau::CORVETTE => array('prix' => 55, 'coque' => 570, 'bouclier' => 260, 'recharge' => 13, 'tir' => 1.5, 'tirEscadrons' => 9, 'torpilles' => 0, 'agilite' => 8, 'bombardement' => 0, 'chasseurs' => 0, 'troupes' => 0, 'hyperespace' => true),
            Vaisseau::CROISEUR_LEGER => array('prix' => 120, 'coque' => 1400, 'bouclier' => 260, 'recharge' => 13, 'tir' => 5, 'tirEscadrons' => 13, 'torpilles' => 0, 'agilite' => 6, 'bombardement' => 1, 'chasseurs' => 0, 'troupes' => 0, 'hyperespace' => true),
            Vaisseau::FREGATE => array('prix' => 150, 'coque' => 1600, 'bouclier' => 260, 'recharge' => 13, 'tir' => 10, 'tirEscadrons' => 4, 'torpilles' => 0, 'agilite' => 4, 'bombardement' => 1, 'chasseurs' => 3, 'troupes' => 5, 'hyperespace' => true),
            Vaisseau::PORTE_CHASSEURS => array('prix' => 130, 'coque' => 880, 'bouclier' => 180, 'recharge' => 9, 'tir' => 1.2, 'tirEscadrons' => 5, 'torpilles' => 0, 'agilite' => 4, 'bombardement' => 0, 'chasseurs' => 9, 'troupes' => 0, 'hyperespace' => true),
            Vaisseau::BOMBARDIER => array('prix' => 245, 'coque' => 2580, 'bouclier' => 340, 'recharge' => 17, 'tir' => 17, 'tirEscadrons' => 5, 'torpilles' => 0, 'agilite' => 4, 'bombardement' => 4, 'chasseurs' => 2, 'troupes' => 8, 'hyperespace' => true),
            Vaisseau::CROISEUR_LOURD => array('prix' => 270, 'coque' => 2150, 'bouclier' => 520, 'recharge' => 26, 'tir' => 19, 'tirEscadrons' => 7, 'torpilles' => 0, 'agilite' => 5, 'bombardement' => 1, 'chasseurs' => 3, 'troupes' => 0, 'hyperespace' => true),
            Vaisseau::RESTRICTOR => array('prix' => 150, 'coque' => 1300, 'bouclier' => 440, 'recharge' => 18, 'tir' => 3.6, 'tirEscadrons' => 6, 'torpilles' => 0, 'agilite' => 4, 'bombardement' => 0, 'chasseurs' => 0, 'troupes' => 0, 'hyperespace' => true),
            Vaisseau::CAPITAL => array('prix' => 410, 'coque' => 2600, 'bouclier' => 380, 'recharge' => 19, 'tir' => 21, 'tirEscadrons' => 6, 'torpilles' => 0, 'agilite' => 4, 'bombardement' => 2, 'chasseurs' => 7, 'troupes' => 12, 'hyperespace' => true),
            Vaisseau::CUIRASSE => array('prix' => 520, 'coque' => 4200, 'bouclier' => 700, 'recharge' => 34, 'tir' => 38, 'tirEscadrons' => 11, 'torpilles' => 0, 'agilite' => 3, 'bombardement' => 3, 'chasseurs' => 9, 'troupes' => 18, 'hyperespace' => true),
            Vaisseau::SUPERCUIRASSE => array('prix' => 980, 'coque' => 7200, 'bouclier' => 1050, 'recharge' => 56, 'tir' => 66, 'tirEscadrons' => 22, 'torpilles' => 0, 'agilite' => 3, 'bombardement' => 4, 'chasseurs' => 16, 'troupes' => 40, 'hyperespace' => true),
            Vaisseau::ARME_ULTIME => array('prix' => 8000, 'coque' => 22000, 'bouclier' => 3000, 'recharge' => 120, 'tir' => 170, 'tirEscadrons' => 60, 'torpilles' => 0, 'agilite' => 2, 'bombardement' => 18, 'chasseurs' => 31, 'troupes' => 100, 'hyperespace' => true),
            Vaisseau::BARGE => array('prix' => 45, 'coque' => 330, 'bouclier' => 80, 'recharge' => 4, 'tir' => 0, 'tirEscadrons' => 0, 'torpilles' => 0, 'agilite' => 4, 'bombardement' => 0, 'chasseurs' => 0, 'troupes' => 12, 'hyperespace' => true),
            Vaisseau::TRANSPORT_LOURD => array('prix' => 65, 'coque' => 440, 'bouclier' => 170, 'recharge' => 9, 'tir' => 0.4, 'tirEscadrons' => 2, 'torpilles' => 0, 'agilite' => 3, 'bombardement' => 0, 'chasseurs' => 0, 'troupes' => 18, 'hyperespace' => true),
            Vaisseau::GARDE => array('prix' => 25, 'attaque' => 3, 'defense' => 6, 'bombardement' => 6),
            Vaisseau::ANDROIDE => array('prix' => 40, 'attaque' => 9, 'defense' => 3, 'bombardement' => 3),
            Vaisseau::ELITE => array('prix' => 50, 'attaque' => 9, 'defense' => 10, 'bombardement' => 7),
        ),
        Camp::REBELLION => array(
            Vaisseau::CHASSEUR => array('prix' => 20, 'coque' => 84, 'bouclier' => 14, 'recharge' => 0, 'tir' => 2.6, 'tirEscadrons' => 13, 'torpilles' => 10, 'agilite' => 11, 'bombardement' => 1, 'chasseurs' => 0, 'troupes' => 0, 'hyperespace' => true),
            Vaisseau::INTERCEPTEUR => array('prix' => 30, 'coque' => 76, 'bouclier' => 14, 'recharge' => 0, 'tir' => 1.8, 'tirEscadrons' => 14.5, 'torpilles' => 0, 'agilite' => 17, 'bombardement' => 0, 'chasseurs' => 0, 'troupes' => 0, 'hyperespace' => true),
            Vaisseau::TORPILLEUR => array('prix' => 25, 'coque' => 98, 'bouclier' => 16, 'recharge' => 0, 'tir' => 5, 'tirEscadrons' => 8, 'torpilles' => 28, 'agilite' => 9, 'bombardement' => 2, 'chasseurs' => 0, 'troupes' => 0, 'hyperespace' => true),
            Vaisseau::CHASSEUR_LOURD => array('prix' => 30, 'coque' => 115, 'bouclier' => 24, 'recharge' => 0, 'tir' => 6, 'tirEscadrons' => 8, 'torpilles' => 17, 'agilite' => 8, 'bombardement' => 2, 'chasseurs' => 0, 'troupes' => 0, 'hyperespace' => true),
            Vaisseau::CORVETTE => array('prix' => 55, 'coque' => 420, 'bouclier' => 230, 'recharge' => 12, 'tir' => 1.5, 'tirEscadrons' => 8.5, 'torpilles' => 0, 'agilite' => 9, 'bombardement' => 0, 'chasseurs' => 0, 'troupes' => 0, 'hyperespace' => true),
            Vaisseau::CROISEUR_LEGER => array('prix' => 120, 'coque' => 640, 'bouclier' => 340, 'recharge' => 17, 'tir' => 7, 'tirEscadrons' => 9, 'torpilles' => 0, 'agilite' => 7, 'bombardement' => 1, 'chasseurs' => 2, 'troupes' => 0, 'hyperespace' => true),
            Vaisseau::FREGATE => array('prix' => 150, 'coque' => 1040, 'bouclier' => 340, 'recharge' => 17, 'tir' => 10.5, 'tirEscadrons' => 4.5, 'torpilles' => 0, 'agilite' => 5, 'bombardement' => 1, 'chasseurs' => 2, 'troupes' => 5, 'hyperespace' => true),
            Vaisseau::PORTE_CHASSEURS => array('prix' => 125, 'coque' => 820, 'bouclier' => 240, 'recharge' => 12, 'tir' => 1, 'tirEscadrons' => 5, 'torpilles' => 0, 'agilite' => 5, 'bombardement' => 0, 'chasseurs' => 8, 'troupes' => 0, 'hyperespace' => true),
            Vaisseau::BOMBARDIER => array('prix' => 245, 'coque' => 1700, 'bouclier' => 560, 'recharge' => 28, 'tir' => 17, 'tirEscadrons' => 5, 'torpilles' => 0, 'agilite' => 5, 'bombardement' => 3, 'chasseurs' => 4, 'troupes' => 10, 'hyperespace' => true),
            Vaisseau::CROISEUR_LOURD => array('prix' => 270, 'coque' => 1400, 'bouclier' => 640, 'recharge' => 32, 'tir' => 16.5, 'tirEscadrons' => 6.5, 'torpilles' => 0, 'agilite' => 6, 'bombardement' => 2, 'chasseurs' => 1, 'troupes' => 0, 'hyperespace' => true),
            Vaisseau::RESTRICTOR => array('prix' => 160, 'coque' => 1250, 'bouclier' => 360, 'recharge' => 18, 'tir' => 3, 'tirEscadrons' => 7, 'torpilles' => 0, 'agilite' => 5, 'bombardement' => 1, 'chasseurs' => 0, 'troupes' => 0, 'hyperespace' => true),
            Vaisseau::CAPITAL => array('prix' => 410, 'coque' => 3500, 'bouclier' => 460, 'recharge' => 23, 'tir' => 17, 'tirEscadrons' => 7, 'torpilles' => 0, 'agilite' => 5, 'bombardement' => 2, 'chasseurs' => 4, 'troupes' => 6, 'hyperespace' => true),
            Vaisseau::CUIRASSE => array('prix' => 520, 'coque' => 2500, 'bouclier' => 850, 'recharge' => 30, 'tir' => 35, 'tirEscadrons' => 11, 'torpilles' => 0, 'agilite' => 4, 'bombardement' => 3, 'chasseurs' => 5, 'troupes' => 10, 'hyperespace' => true),
            Vaisseau::SUPERCUIRASSE => array('prix' => 980, 'coque' => 3500, 'bouclier' => 1250, 'recharge' => 56, 'tir' => 72, 'tirEscadrons' => 28, 'torpilles' => 0, 'agilite' => 5, 'bombardement' => 4, 'chasseurs' => 9, 'troupes' => 24, 'hyperespace' => true),
            Vaisseau::ARME_ULTIME => array('prix' => 8000, 'coque' => 22000, 'bouclier' => 3000, 'recharge' => 120, 'tir' => 170, 'tirEscadrons' => 60, 'torpilles' => 0, 'agilite' => 2, 'bombardement' => 18, 'chasseurs' => 30, 'troupes' => 100, 'hyperespace' => true),
            Vaisseau::BARGE => array('prix' => 45, 'coque' => 380, 'bouclier' => 110, 'recharge' => 6, 'tir' => 0.5, 'tirEscadrons' => 2.5, 'torpilles' => 0, 'agilite' => 6, 'bombardement' => 0, 'chasseurs' => 0, 'troupes' => 12, 'hyperespace' => true),
            Vaisseau::TRANSPORT_LOURD => array('prix' => 95, 'coque' => 560, 'bouclier' => 230, 'recharge' => 12, 'tir' => 0, 'tirEscadrons' => 0, 'torpilles' => 0, 'agilite' => 3, 'bombardement' => 0, 'chasseurs' => 0, 'troupes' => 32, 'hyperespace' => true),
            Vaisseau::GARDE => array('prix' => 25, 'attaque' => 3, 'defense' => 7, 'bombardement' => 6),
            Vaisseau::ANDROIDE => array('prix' => 40, 'attaque' => 8, 'defense' => 5, 'bombardement' => 4),
            Vaisseau::ELITE => array('prix' => 40, 'attaque' => 3, 'defense' => 10, 'bombardement' => 8),
        ),
    );
    // The same for everyone.
    const COMMUNS = array(
        Vaisseau::RECONNAISSANCE => array('prix' => 30, 'coque' => 12, 'bouclier' => 0, 'recharge' => 0, 'tir' => 0, 'tirEscadrons' => 0, 'torpilles' => 0, 'agilite' => 2, 'bombardement' => 0, 'chasseurs' => 0, 'troupes' => 0, 'hyperespace' => true),
        Vaisseau::TRANSPORT_PERSO => array('prix' => 50, 'coque' => 20, 'bouclier' => 0, 'recharge' => 0, 'tir' => 0, 'tirEscadrons' => 0, 'torpilles' => 0, 'agilite' => 2, 'bombardement' => 0, 'chasseurs' => 0, 'troupes' => 0, 'hyperespace' => true),
        Vaisseau::TROUPE => array('prix' => 35, 'attaque' => 7, 'defense' => 6, 'bombardement' => 5),
        Vaisseau::ANTICHAR => array('prix' => 40, 'attaque' => 5, 'defense' => 7, 'bombardement' => 4),
        Vaisseau::COMMANDO => array('prix' => 60, 'attaque' => 6, 'defense' => 6, 'bombardement' => 6),
        Vaisseau::VEHICULE_LEGER => array('prix' => 55, 'attaque' => 10, 'defense' => 8, 'bombardement' => 5),
        Vaisseau::ANTIAERIEN => array('prix' => 55, 'attaque' => 6, 'defense' => 7, 'bombardement' => 7),
        Vaisseau::CHAR_LOURD => array('prix' => 130, 'attaque' => 26, 'defense' => 22, 'bombardement' => 7),
        Vaisseau::ARTILLERIE => array('prix' => 110, 'attaque' => 21, 'defense' => 16, 'bombardement' => 4),
    );

    // Pirates and independents fight with what the rebels build.
    public static function de(string $type, ?int $idCamp): array {
        if(isset(self::COMMUNS[$type])){
            return self::COMMUNS[$type];
        }
        $camp = $idCamp === Camp::EMPIRE ? Camp::EMPIRE : Camp::REBELLION;
        return self::PAR_CAMP[$camp][$type];
    }

    // The ships that only change system aboard another one.
    public static function sansHyperespace(int $idCamp): array {
        $types = array();
        foreach(Combat::LEGERS as $type){
            if(!self::de($type, $idCamp)['hyperespace']){
                $types[] = $type;
            }
        }
        return $types;
    }

    // What a unit weighs in the strength of a side: its attack on the ground, its cost in space, nothing when it does not fight.
    public static function force(string $type, ?int $idCamp): int {
        $modele = self::de($type, $idCamp);
        if(isset($modele['attaque'])){
            return $modele['attaque'];
        }
        return in_array($type, Combat::ESCADRE, true) ? intdiv($modele['prix'], self::CREDITS_PAR_POINT) : 0;
    }

}
