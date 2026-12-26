<?php

// What rules a landing: who can fight on the ground, the terrain, and what the planet throws into its defence.
class Assaut {

    const TOURS_MAXIMUM = 8;
    const INFANTERIE = 'infanterie';
    const VEHICULES = 'vehicules';
    const STRUCTURES = 'structures';
    const TOUR = 'tour';
    const TOURELLE_INFANTERIE = 'tourelle_infanterie';
    const TOURELLE_CHAR = 'tourelle_char';
    const HABITANTS = 'habitants';
    // The barges land a few troops at a time, the defender already holds the ground.
    const PLACES_PAR_VAGUE = 10;
    const PLACES_DEFENSEUR = 40;
    const BOUCLIER_POURCENT = 40;
    const SABOTAGE_PAR_COMMANDO_POURCENT = 30;
    const SABOTAGE_MAXIMUM_POURCENT = 90;
    const DEGATS_PAR_RAID = 30;
    const RAIDS_ARRETES_PAR_ANTIAERIEN = 2;
    const DEGATS_TIR_ORBITAL = 60;
    const TIR_ORBITAL_TOUS_LES = 2;
    const SOIN_POURCENT = 20;
    const CAPTEUR_POURCENT = 25;
    const BLIZZARD_POURCENT = 50;
    const SOURCE_GARNISON = 'garnison';
    const SOURCE_ARMEE = 'armee';
    const SOURCE_PASSAGERE = 'passagere';
    const TERRAIN_BLIZZARD = 'blizzard';
    const TERRAIN_ETROIT = 'etroit';
    const TERRAIN_TEMPETE = 'tempete';
    const TERRAINS = array(
        self::TERRAIN_BLIZZARD => array('nom' => 'Blizzard', 'effet' => 'Première salve de l\'attaquant réduite de moitié.'),
        self::TERRAIN_ETROIT => array('nom' => 'Terrain étroit', 'effet' => 'Les véhicules ne peuvent pas y débarquer.'),
        self::TERRAIN_TEMPETE => array('nom' => 'Tempête de sable', 'effet' => 'Aucun raid de bombardiers possible.'),
    );
    const TERRAIN_PAR_MILIEU = array(
        DescriptionPlanete::MILIEU_GLACE => self::TERRAIN_BLIZZARD,
        DescriptionPlanete::MILIEU_TOUNDRA => self::TERRAIN_BLIZZARD,
        DescriptionPlanete::MILIEU_JUNGLE => self::TERRAIN_ETROIT,
        DescriptionPlanete::MILIEU_MARAIS => self::TERRAIN_ETROIT,
        DescriptionPlanete::MILIEU_DESERT => self::TERRAIN_TEMPETE,
    );
    // Family, room taken in the fight, and the share of its force that bites on each family.
    const UNITES = array(
        Vaisseau::TROUPE => array('famille' => self::INFANTERIE, 'places' => 1, self::INFANTERIE => 100, self::VEHICULES => 50, self::STRUCTURES => 50),
        Vaisseau::GARDE => array('famille' => self::INFANTERIE, 'places' => 1, self::INFANTERIE => 100, self::VEHICULES => 50, self::STRUCTURES => 50),
        Vaisseau::ANDROIDE => array('famille' => self::INFANTERIE, 'places' => 1, self::INFANTERIE => 100, self::VEHICULES => 50, self::STRUCTURES => 50),
        Vaisseau::ELITE => array('famille' => self::INFANTERIE, 'places' => 1, self::INFANTERIE => 100, self::VEHICULES => 50, self::STRUCTURES => 50),
        Vaisseau::ANTICHAR => array('famille' => self::INFANTERIE, 'places' => 1, self::INFANTERIE => 50, self::VEHICULES => 200, self::STRUCTURES => 100),
        Vaisseau::COMMANDO => array('famille' => self::INFANTERIE, 'places' => 1, self::INFANTERIE => 150, self::VEHICULES => 50, self::STRUCTURES => 200),
        Vaisseau::VEHICULE_LEGER => array('famille' => self::VEHICULES, 'places' => 2, self::INFANTERIE => 200, self::VEHICULES => 50, self::STRUCTURES => 50),
        Vaisseau::CHAR_LOURD => array('famille' => self::VEHICULES, 'places' => 3, self::INFANTERIE => 75, self::VEHICULES => 150, self::STRUCTURES => 150),
        Vaisseau::ARTILLERIE => array('famille' => self::VEHICULES, 'places' => 3, self::INFANTERIE => 100, self::VEHICULES => 75, self::STRUCTURES => 200),
        Vaisseau::ANTIAERIEN => array('famille' => self::VEHICULES, 'places' => 2, self::INFANTERIE => 75, self::VEHICULES => 50, self::STRUCTURES => 25),
        self::HABITANTS => array('famille' => self::INFANTERIE, 'places' => 0, self::INFANTERIE => 75, self::VEHICULES => 25, self::STRUCTURES => 25),
        self::TOUR => array('famille' => self::STRUCTURES, 'places' => 0, self::INFANTERIE => 75, self::VEHICULES => 150, self::STRUCTURES => 0),
        self::TOURELLE_INFANTERIE => array('famille' => self::STRUCTURES, 'places' => 0, self::INFANTERIE => 200, self::VEHICULES => 25, self::STRUCTURES => 0),
        self::TOURELLE_CHAR => array('famille' => self::STRUCTURES, 'places' => 0, self::INFANTERIE => 25, self::VEHICULES => 200, self::STRUCTURES => 0),
    );
    // Fighters that belong to the planet itself, the picture of each, and the building each structure stands for.
    const LOCAUX = array(
        self::HABITANTS => array('nom' => 'Habitants', 'dossier' => 'vaisseau', 'visuel' => self::HABITANTS, 'attaque' => 5, 'defense' => 5, 'batiment' => null),
        self::TOUR => array('nom' => 'Tour laser', 'dossier' => 'batiment', 'visuel' => Icone::TOUR_LASER, 'attaque' => 15, 'defense' => 15, 'batiment' => Batiment::TOUR_LASER),
        self::TOURELLE_INFANTERIE => array('nom' => 'Tourelle anti-infanterie', 'dossier' => 'batiment', 'visuel' => Icone::TOURELLE_INFANTERIE, 'attaque' => 9, 'defense' => 9, 'batiment' => Batiment::TOURELLE_INFANTERIE),
        self::TOURELLE_CHAR => array('nom' => 'Tourelle antichar', 'dossier' => 'batiment', 'visuel' => Icone::TOURELLE_CHAR, 'attaque' => 9, 'defense' => 9, 'batiment' => Batiment::TOURELLE_CHAR),
    );
    // What each military building throws into the defence of its planet, at every assault.
    const GARNISONS = array(
        Batiment::CASERNE => array(Vaisseau::ANTICHAR => 2),
        Batiment::USINE_VEHICULES => array(Vaisseau::VEHICULE_LEGER => 1),
        Batiment::USINE_CHARS => array(Vaisseau::CHAR_LOURD => 1),
    );

    public static function terrain(Planete $planete): ?string {
        return self::TERRAIN_PAR_MILIEU[DescriptionPlanete::milieu($planete)] ?? null;
    }

    // Its attack is what it deals, its defence is what it can take.
    public static function unite(string $type, ?int $idCamp, ?int $id, string $source): array {
        $valeurs = self::LOCAUX[$type] ?? Modele::de($type, $idCamp);
        $vie = $valeurs['defense'] * Vaisseau::VIE_PAR_POINT;
        return array('id' => $id, 'type' => $type, 'force' => $valeurs['attaque'], 'vie' => $vie, 'maximum' => $vie, 'munitions' => self::munitionsMax($type), 'source' => $source);
    }

    // A unit of the army fights with what it has left to fire.
    public static function uniteDArmee(object $ligne, int $idCamp): array {
        $unite = self::unite($ligne->type, $idCamp, (int) $ligne->id, self::SOURCE_ARMEE);
        $unite['munitions'] -= (int) $ligne->munitions_tirees;
        return $unite;
    }

    // The garrison is only a number: what it has fired is taken from one troop after the other.
    public static function garnison(Planete $planete): array {
        $unites = self::unites(Vaisseau::TROUPE, $planete->id_camp, $planete->troupes, self::SOURCE_GARNISON);
        $tirees = $planete->garnison_tirees;
        foreach($unites as $rang => $unite){
            $part = min($tirees, $unite['munitions']);
            $unites[$rang]['munitions'] -= $part;
            $tirees -= $part;
        }
        return $unites;
    }

    public static function munitionsTirees(array $unites): int {
        $tirees = 0;
        foreach($unites as $unite){
            $tirees += self::munitionsMax($unite['type']) - $unite['munitions'];
        }
        return $tirees;
    }

    public static function munitionsMax(string $type): int {
        if($type === self::HABITANTS){
            return 0;
        }
        return self::UNITES[$type]['famille'] === self::STRUCTURES ? self::MUNITIONS_STRUCTURE : self::MUNITIONS_UNITE;
    }

    public static function unites(string $type, ?int $idCamp, int $nombre, string $source): array {
        $unites = array();
        for($i = 0; $i < $nombre; $i++){
            $unites[] = self::unite($type, $idCamp, null, $source);
        }
        return $unites;
    }

    public static function compter(array $unites): array {
        $nombres = array();
        foreach($unites as $unite){
            $nombres[$unite['type']] = ($nombres[$unite['type']] ?? 0) + 1;
        }
        return $nombres;
    }

    public static function nomDe(string $type): string {
        return isset(self::LOCAUX[$type]) ? self::LOCAUX[$type]['nom'] : Vaisseau::CATALOGUE[$type]['nom'];
    }

    // One side of a landing: its units and those who lead them, who share the fate of the assault.
    public static function bataillon(string $nom, ?int $idCamp, array $unites, array $heros, int $vie, array $meneurs): array {
        return array(
            'nom' => $nom,
            'id_camp' => $idCamp,
            'unites' => Heros::encadrer($unites, $heros),
            'heros' => $heros,
            'bonus' => $vie,
            'ameliorations' => array(self::INFANTERIE => 0, self::VEHICULES => 0, self::STRUCTURES => 0),
            'meneurs' => $meneurs,
            'ordres' => Ordres::parDefautAuSol(),
        );
    }

    const MUNITIONS_UNITE = 2;
    const MUNITIONS_STRUCTURE = 1;
    const SANS_BASE = array('energie' => false, 'bouclier' => false, 'soin' => false, 'atelier' => false, 'capteur' => false, 'antiaeriens' => 0, 'batiments' => array());
    // The building behind each help of the base.
    const AIDES = array(
        'energie' => Batiment::GENERATEUR_ENERGIE,
        'bouclier' => Batiment::GENERATEUR_BOUCLIER,
        'soin' => Batiment::STATION_SOIN,
        'atelier' => Batiment::ATELIER,
        'capteur' => Batiment::CAPTEUR,
    );

    // What the planet opposes to a landing on top of its troops.
    public static function base(Planete $planete): array {
        $base = array('antiaeriens' => $planete->nombre(Batiment::TOURELLE_AIR), 'batiments' => self::batimentsExposes($planete));
        foreach(self::AIDES as $aide => $batiment){
            $base[$aide] = $planete->nombre($batiment) > 0;
        }
        return $base;
    }

    // Every building of the planet, but the towers that fight.
    private static function batimentsExposes(Planete $planete): array {
        $exposes = array();
        foreach(array_diff(array_keys(Batiment::CATALOGUE), array_column(self::LOCAUX, 'batiment')) as $type){
            for($i = 0; $i < $planete->nombre($type); $i++){
                $exposes[] = array('type' => $type, 'touches' => 0);
            }
        }
        return $exposes;
    }

}
