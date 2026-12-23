<?php

// What rules a space battle: its places, the vital points of the ships, and what sets each camp apart.
class Bataille {

    const ARMES_PERDUES_POURCENT = 50;
    const ASTEROIDES_POURCENT = 5;
    const DEGATS_HYPERVITESSE = 800;
    const BROUILLEUR_POURCENT = 10;
    const BROUILLEUR_MAXIMUM_POURCENT = 50;
    const COQUE_MINIMUM = 1;
    // What sets each camp apart in space.
    const CHASSEURS_PAR_CAPITAL = 2;
    const PERCEE_POURCENT = 25;
    const MOTEURS = 'moteurs';
    const BOUCLIERS = 'boucliers';
    const ARMES = 'armes';
    const HANGAR = 'hangar';
    const POINTS = array(self::ARMES => 'armes', self::BOUCLIERS => 'boucliers', self::HANGAR => 'hangar', self::MOTEURS => 'moteurs');
    const ZONE_ASTEROIDES = 'asteroides';
    const ZONE_NEBULEUSE = 'nebuleuse';
    const ZONES = array(
        self::ZONE_ASTEROIDES => array('nom' => 'Champ d\'astéroïdes', 'effet' => 'Les gros vaisseaux y perdent '.self::ASTEROIDES_POURCENT.ESPACE_INSECABLE.'% de coque par tour.'),
        self::ZONE_NEBULEUSE => array('nom' => 'Nébuleuse', 'effet' => 'Boucliers et pouvoirs des vaisseaux coupés pendant les combats.'),
    );
    const TRACTABLES = array(Vaisseau::CORVETTE, Vaisseau::CROISEUR_LEGER, Vaisseau::FREGATE, Vaisseau::PORTE_CHASSEURS, Vaisseau::BOMBARDIER);
    const TRACTEURS = array(Vaisseau::CAPITAL, Vaisseau::CUIRASSE, Vaisseau::SUPERCUIRASSE);
    const BROUILLEURS = array(Vaisseau::CORVETTE, Vaisseau::RESTRICTOR);

    // The hull gives way in equal steps, each one costing a vital point, the one aimed at first.
    public static function pointsPerdus(array $unite, string $cible): array {
        $points = Vaisseau::POINTS_VITAUX[$unite['type']] ?? array();
        if(count($points) === 0){
            return array();
        }
        $attendus = min(count($points), (int) (($unite['maximum'] - $unite['vie']) * (count($points) + 1) / $unite['maximum']));
        $restants = array_values(array_diff($points, $unite['perdus']));
        if(in_array($cible, $restants, true)){
            $restants = array_merge(array($cible), array_values(array_diff($restants, array($cible))));
        }
        return array_slice($restants, 0, max(0, $attendus - count($unite['perdus'])));
    }

}
