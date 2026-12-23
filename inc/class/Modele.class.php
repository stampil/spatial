<?php

// What every unit is worth in each camp: price, upkeep, hull, shield and fire per second of battle. Balanced as a whole, see SUIVI.md before touching one figure.
class Modele {

    const CREDITS_PAR_POINT = 4;
    const PAR_CAMP = array(
        Camp::EMPIRE => array(
            Vaisseau::CHASSEUR => array('prix' => 12, 'entretien' => 3, 'coque' => 96, 'bouclier' => 0, 'recharge' => 0, 'tir' => 2, 'tirEscadrons' => 12, 'torpilles' => 0, 'agilite' => 6, 'bombardement' => 0, 'chasseurs' => 0, 'troupes' => 0, 'hyperespace' => false),
            Vaisseau::INTERCEPTEUR => array('prix' => 12, 'entretien' => 3, 'coque' => 96, 'bouclier' => 0, 'recharge' => 0, 'tir' => 2, 'tirEscadrons' => 12, 'torpilles' => 0, 'agilite' => 9, 'bombardement' => 0, 'chasseurs' => 0, 'troupes' => 0, 'hyperespace' => false),
            Vaisseau::TORPILLEUR => array('prix' => 12, 'entretien' => 3, 'coque' => 96, 'bouclier' => 0, 'recharge' => 0, 'tir' => 5.8, 'tirEscadrons' => 7.5, 'torpilles' => 24, 'agilite' => 5, 'bombardement' => 2, 'chasseurs' => 0, 'troupes' => 0, 'hyperespace' => false),
            Vaisseau::CHASSEUR_LOURD => array('prix' => 20, 'entretien' => 7, 'coque' => 96, 'bouclier' => 5, 'recharge' => 0, 'tir' => 2, 'tirEscadrons' => 12, 'torpilles' => 24, 'agilite' => 7, 'bombardement' => 1, 'chasseurs' => 0, 'troupes' => 0, 'hyperespace' => true),
            Vaisseau::CORVETTE => array('prix' => 56, 'entretien' => 30, 'coque' => 500, 'bouclier' => 300, 'recharge' => 15, 'tir' => 1.7, 'tirEscadrons' => 10, 'torpilles' => 0, 'agilite' => 4, 'bombardement' => 0, 'chasseurs' => 0, 'troupes' => 0, 'hyperespace' => true),
            Vaisseau::CROISEUR_LEGER => array('prix' => 104, 'entretien' => 24, 'coque' => 1000, 'bouclier' => 200, 'recharge' => 10, 'tir' => 1, 'tirEscadrons' => 6, 'torpilles' => 0, 'agilite' => 3, 'bombardement' => 1, 'chasseurs' => 0, 'troupes' => 0, 'hyperespace' => true),
            Vaisseau::FREGATE => array('prix' => 176, 'entretien' => 33, 'coque' => 1200, 'bouclier' => 200, 'recharge' => 10, 'tir' => 7, 'tirEscadrons' => 3.5, 'torpilles' => 0, 'agilite' => 2, 'bombardement' => 1, 'chasseurs' => 1, 'troupes' => 10, 'hyperespace' => true),
            Vaisseau::PORTE_CHASSEURS => array('prix' => 136, 'entretien' => 30, 'coque' => 1000, 'bouclier' => 200, 'recharge' => 10, 'tir' => 0.7, 'tirEscadrons' => 4, 'torpilles' => 0, 'agilite' => 2, 'bombardement' => 0, 'chasseurs' => 6, 'troupes' => 0, 'hyperespace' => true),
            Vaisseau::BOMBARDIER => array('prix' => 272, 'entretien' => 44, 'coque' => 1800, 'bouclier' => 200, 'recharge' => 10, 'tir' => 12, 'tirEscadrons' => 6, 'torpilles' => 0, 'agilite' => 2, 'bombardement' => 4, 'chasseurs' => 2, 'troupes' => 10, 'hyperespace' => true),
            Vaisseau::CROISEUR_LOURD => array('prix' => 280, 'entretien' => 60, 'coque' => 1600, 'bouclier' => 600, 'recharge' => 30, 'tir' => 18, 'tirEscadrons' => 6, 'torpilles' => 0, 'agilite' => 3, 'bombardement' => 1, 'chasseurs' => 1, 'troupes' => 0, 'hyperespace' => true),
            Vaisseau::RESTRICTOR => array('prix' => 160, 'entretien' => 34, 'coque' => 1200, 'bouclier' => 600, 'recharge' => 15, 'tir' => 3.1, 'tirEscadrons' => 6.7, 'torpilles' => 0, 'agilite' => 2, 'bombardement' => 0, 'chasseurs' => 0, 'troupes' => 0, 'hyperespace' => true),
            Vaisseau::CAPITAL => array('prix' => 448, 'entretien' => 71, 'coque' => 2750, 'bouclier' => 300, 'recharge' => 15, 'tir' => 20, 'tirEscadrons' => 5, 'torpilles' => 0, 'agilite' => 2, 'bombardement' => 2, 'chasseurs' => 6, 'troupes' => 15, 'hyperespace' => true),
            Vaisseau::CUIRASSE => array('prix' => 632, 'entretien' => 99, 'coque' => 3000, 'bouclier' => 800, 'recharge' => 20, 'tir' => 40, 'tirEscadrons' => 10, 'torpilles' => 0, 'agilite' => 2, 'bombardement' => 2, 'chasseurs' => 6, 'troupes' => 15, 'hyperespace' => true),
            Vaisseau::SUPERCUIRASSE => array('prix' => 1128, 'entretien' => 170, 'coque' => 5000, 'bouclier' => 1200, 'recharge' => 60, 'tir' => 70, 'tirEscadrons' => 25, 'torpilles' => 0, 'agilite' => 2, 'bombardement' => 3, 'chasseurs' => 12, 'troupes' => 45, 'hyperespace' => true),
            Vaisseau::BARGE => array('prix' => 40, 'entretien' => 10, 'coque' => 300, 'bouclier' => 100, 'recharge' => 5, 'tir' => 0, 'tirEscadrons' => 0, 'torpilles' => 0, 'agilite' => 2, 'bombardement' => 0, 'chasseurs' => 0, 'troupes' => 10, 'hyperespace' => true),
            Vaisseau::TRANSPORT_LOURD => array('prix' => 60, 'entretien' => 20, 'coque' => 400, 'bouclier' => 200, 'recharge' => 10, 'tir' => 0.2, 'tirEscadrons' => 1, 'torpilles' => 0, 'agilite' => 2, 'bombardement' => 0, 'chasseurs' => 0, 'troupes' => 15, 'hyperespace' => true),
            Vaisseau::TROUPE => array('prix' => 36, 'entretien' => 6, 'attaque' => 6, 'defense' => 6, 'bombardement' => 5),
            Vaisseau::GARDE => array('prix' => 24, 'entretien' => 3, 'attaque' => 3, 'defense' => 5, 'bombardement' => 5),
            Vaisseau::ANDROIDE => array('prix' => 36, 'entretien' => 8, 'attaque' => 8, 'defense' => 2, 'bombardement' => 2),
            Vaisseau::ELITE => array('prix' => 48, 'entretien' => 8, 'attaque' => 8, 'defense' => 8, 'bombardement' => 6),
        ),
        Camp::REBELLION => array(
            Vaisseau::CHASSEUR => array('prix' => 20, 'entretien' => 4, 'coque' => 96, 'bouclier' => 5, 'recharge' => 0, 'tir' => 2, 'tirEscadrons' => 12, 'torpilles' => 12, 'agilite' => 6, 'bombardement' => 1, 'chasseurs' => 0, 'troupes' => 0, 'hyperespace' => true),
            Vaisseau::INTERCEPTEUR => array('prix' => 20, 'entretien' => 4, 'coque' => 96, 'bouclier' => 5, 'recharge' => 0, 'tir' => 2, 'tirEscadrons' => 12, 'torpilles' => 0, 'agilite' => 9, 'bombardement' => 0, 'chasseurs' => 0, 'troupes' => 0, 'hyperespace' => true),
            Vaisseau::TORPILLEUR => array('prix' => 20, 'entretien' => 4, 'coque' => 96, 'bouclier' => 5, 'recharge' => 0, 'tir' => 5.8, 'tirEscadrons' => 7.5, 'torpilles' => 24, 'agilite' => 5, 'bombardement' => 2, 'chasseurs' => 0, 'troupes' => 0, 'hyperespace' => true),
            Vaisseau::CHASSEUR_LOURD => array('prix' => 28, 'entretien' => 8, 'coque' => 96, 'bouclier' => 9, 'recharge' => 0, 'tir' => 6.3, 'tirEscadrons' => 6.9, 'torpilles' => 20.6, 'agilite' => 4, 'bombardement' => 2, 'chasseurs' => 0, 'troupes' => 0, 'hyperespace' => true),
            Vaisseau::CORVETTE => array('prix' => 56, 'entretien' => 23, 'coque' => 500, 'bouclier' => 200, 'recharge' => 10, 'tir' => 1.3, 'tirEscadrons' => 8, 'torpilles' => 0, 'agilite' => 4, 'bombardement' => 1, 'chasseurs' => 0, 'troupes' => 0, 'hyperespace' => true),
            Vaisseau::CROISEUR_LEGER => array('prix' => 136, 'entretien' => 35, 'coque' => 600, 'bouclier' => 300, 'recharge' => 15, 'tir' => 7.7, 'tirEscadrons' => 8.6, 'torpilles' => 0, 'agilite' => 3, 'bombardement' => 1, 'chasseurs' => 2, 'troupes' => 0, 'hyperespace' => true),
            Vaisseau::FREGATE => array('prix' => 176, 'entretien' => 33, 'coque' => 1200, 'bouclier' => 200, 'recharge' => 10, 'tir' => 7, 'tirEscadrons' => 3.5, 'torpilles' => 0, 'agilite' => 2, 'bombardement' => 1, 'chasseurs' => 1, 'troupes' => 10, 'hyperespace' => true),
            Vaisseau::PORTE_CHASSEURS => array('prix' => 128, 'entretien' => 29, 'coque' => 900, 'bouclier' => 200, 'recharge' => 10, 'tir' => 0.7, 'tirEscadrons' => 4, 'torpilles' => 0, 'agilite' => 2, 'bombardement' => 0, 'chasseurs' => 6, 'troupes' => 0, 'hyperespace' => true),
            Vaisseau::BOMBARDIER => array('prix' => 264, 'entretien' => 55, 'coque' => 1840, 'bouclier' => 600, 'recharge' => 30, 'tir' => 16, 'tirEscadrons' => 4, 'torpilles' => 0, 'agilite' => 3, 'bombardement' => 2, 'chasseurs' => 6, 'troupes' => 15, 'hyperespace' => true),
            Vaisseau::CROISEUR_LOURD => array('prix' => 240, 'entretien' => 60, 'coque' => 1400, 'bouclier' => 600, 'recharge' => 30, 'tir' => 16, 'tirEscadrons' => 6, 'torpilles' => 0, 'agilite' => 3, 'bombardement' => 2, 'chasseurs' => 0, 'troupes' => 0, 'hyperespace' => true),
            Vaisseau::RESTRICTOR => array('prix' => 168, 'entretien' => 37, 'coque' => 1400, 'bouclier' => 300, 'recharge' => 15, 'tir' => 2.5, 'tirEscadrons' => 7.3, 'torpilles' => 0, 'agilite' => 2, 'bombardement' => 1, 'chasseurs' => 0, 'troupes' => 0, 'hyperespace' => true),
            Vaisseau::CAPITAL => array('prix' => 368, 'entretien' => 70, 'coque' => 2400, 'bouclier' => 300, 'recharge' => 15, 'tir' => 18, 'tirEscadrons' => 6, 'torpilles' => 0, 'agilite' => 3, 'bombardement' => 2, 'chasseurs' => 3, 'troupes' => 5, 'hyperespace' => true),
            Vaisseau::CUIRASSE => array('prix' => 544, 'entretien' => 90, 'coque' => 2200, 'bouclier' => 800, 'recharge' => 20, 'tir' => 40, 'tirEscadrons' => 10, 'torpilles' => 0, 'agilite' => 2, 'bombardement' => 2, 'chasseurs' => 4, 'troupes' => 10, 'hyperespace' => true),
            Vaisseau::SUPERCUIRASSE => array('prix' => 992, 'entretien' => 175, 'coque' => 3000, 'bouclier' => 1100, 'recharge' => 60, 'tir' => 80, 'tirEscadrons' => 30, 'torpilles' => 0, 'agilite' => 3, 'bombardement' => 4, 'chasseurs' => 10, 'troupes' => 20, 'hyperespace' => true),
            Vaisseau::BARGE => array('prix' => 40, 'entretien' => 12, 'coque' => 360, 'bouclier' => 100, 'recharge' => 5, 'tir' => 0.3, 'tirEscadrons' => 2, 'torpilles' => 0, 'agilite' => 3, 'bombardement' => 0, 'chasseurs' => 0, 'troupes' => 10, 'hyperespace' => true),
            Vaisseau::TRANSPORT_LOURD => array('prix' => 96, 'entretien' => 22, 'coque' => 600, 'bouclier' => 200, 'recharge' => 10, 'tir' => 0, 'tirEscadrons' => 0, 'torpilles' => 0, 'agilite' => 2, 'bombardement' => 0, 'chasseurs' => 0, 'troupes' => 30, 'hyperespace' => true),
            Vaisseau::TROUPE => array('prix' => 32, 'entretien' => 6, 'attaque' => 6, 'defense' => 3, 'bombardement' => 5),
            Vaisseau::GARDE => array('prix' => 24, 'entretien' => 3, 'attaque' => 3, 'defense' => 5, 'bombardement' => 5),
            Vaisseau::ANDROIDE => array('prix' => 40, 'entretien' => 8, 'attaque' => 8, 'defense' => 4, 'bombardement' => 4),
            Vaisseau::ELITE => array('prix' => 24, 'entretien' => 4, 'attaque' => 2, 'defense' => 8, 'bombardement' => 9),
        ),
    );
    // The same for everyone.
    const COMMUNS = array(
        Vaisseau::ARME_ULTIME => array('prix' => 8000, 'entretien' => 600, 'coque' => 25000, 'bouclier' => 2000, 'recharge' => 100, 'tir' => 180, 'tirEscadrons' => 70, 'torpilles' => 0, 'agilite' => 1, 'bombardement' => 15, 'chasseurs' => 24, 'troupes' => 90, 'hyperespace' => true),
        Vaisseau::RECONNAISSANCE => array('prix' => 30, 'entretien' => 1, 'coque' => 10, 'bouclier' => 0, 'recharge' => 0, 'tir' => 0, 'tirEscadrons' => 0, 'torpilles' => 0, 'agilite' => 1, 'bombardement' => 0, 'chasseurs' => 0, 'troupes' => 0, 'hyperespace' => true),
        Vaisseau::TRANSPORT_PERSO => array('prix' => 50, 'entretien' => 1, 'coque' => 10, 'bouclier' => 0, 'recharge' => 0, 'tir' => 0, 'tirEscadrons' => 0, 'torpilles' => 0, 'agilite' => 1, 'bombardement' => 0, 'chasseurs' => 0, 'troupes' => 0, 'hyperespace' => true),
        Vaisseau::ANTICHAR => array('prix' => 40, 'entretien' => 7, 'attaque' => 6, 'defense' => 6, 'bombardement' => 5),
        Vaisseau::COMMANDO => array('prix' => 60, 'entretien' => 10, 'attaque' => 5, 'defense' => 5, 'bombardement' => 5),
        Vaisseau::VEHICULE_LEGER => array('prix' => 55, 'entretien' => 10, 'attaque' => 9, 'defense' => 9, 'bombardement' => 5),
        Vaisseau::ANTIAERIEN => array('prix' => 55, 'entretien' => 10, 'attaque' => 6, 'defense' => 6, 'bombardement' => 5),
        Vaisseau::CHAR_LOURD => array('prix' => 130, 'entretien' => 23, 'attaque' => 24, 'defense' => 24, 'bombardement' => 5),
        Vaisseau::ARTILLERIE => array('prix' => 110, 'entretien' => 19, 'attaque' => 18, 'defense' => 18, 'bombardement' => 5),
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
