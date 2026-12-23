<?php

// The small icons around a planet on the map: its factories, its defences, the fleets above it and the player's hero.
class Insigne {

    const USINES = 'usines';
    const FLOTTES = 'flottes';
    const DEFENSES = 'defenses';
    const HEROS = 'heros';
    const VOTRE_HEROS = 'Votre héros';
    const VUE = 24;
    // Solid shapes, readable at 16 px: a factory with two chimneys, a ship and a gun on its base.
    const FORMES = array(
        self::USINES => 'M2 21V11l6 4v-4l6 4V3h3v8h2V3h3v18z',
        self::FLOTTES => 'M2 9l3 1.5h4L7 3h3l6 7.5 6 1.5-6 1.5L10 21H7l2-7.5H5L2 15l1-3z',
        self::DEFENSES => 'M3 21v-4h3a6 6 0 0 1 5-6.6L18.5 3l3 3-6.5 6.5A6 6 0 0 1 18 17h3v4z',
    );
    const LEGENDES = array(self::USINES => 'Usines', self::FLOTTES => 'Flottes', self::DEFENSES => 'Défenses');

    private Joueur $joueur;
    private array $analyses;
    private array $orbites;
    private array $heros;

    public function __construct(Joueur $joueur, array $analyses){
        $this->joueur = $joueur;
        $this->analyses = $analyses;
        $this->orbites = Vaisseau::enOrbitePour($joueur);
        $this->heros = Perso::herosSurLaCarte($joueur);
    }

    // The player knows all of his own planets, and what the last report told him of the others.
    public function autourDe(object $planete, string $couleur): array {
        $insignes = $this->flottesConnues($planete);
        if(isset($this->heros[$planete->id])){
            $insignes[] = self::insigne(self::HEROS, $couleur, self::VOTRE_HEROS);
        }
        if((bool) $planete->detruite){
            return $insignes;
        }
        if($planete->gouverneur === $this->joueur->id){
            $colonie = new Planete($planete->id);
            return array_merge($insignes, self::batiments($colonie->nombreDe(Batiment::USINES), $colonie->nombreDe(Batiment::DEFENSES), $colonie->station_niveau, $couleur, ''));
        }
        if(isset($this->analyses[$planete->id])){
            return array_merge($insignes, self::duReleve($this->analyses[$planete->id], $couleur));
        }
        return $insignes;
    }

    public static function legende(string $place): string {
        $cadre = '0 0 '.self::VUE.' '.self::VUE;
        return '<svg class="carte__legende-insigne" viewBox="'.$cadre.'"><path d="'.self::FORMES[$place].'"/></svg>'.self::LEGENDES[$place];
    }

    private function flottesConnues(object $planete): array {
        $insignes = array();
        foreach($this->orbites[$planete->id] ?? array() as $flotte){
            $proprietaire = $flotte->id_joueur === $this->joueur->id ? ' à vous' : ' de '.$flotte->nom;
            $insignes[] = self::flotte($flotte->nombre, Camp::couleurDe($flotte->id_camp), $proprietaire);
        }
        if($planete->gouverneur === $this->joueur->id && $planete->flotte_adverse > 0){
            $insignes[] = self::flotte($planete->flotte_adverse, Camp::couleurDe($planete->camp_adverse), ' de '.Camp::nomDe($planete->camp_adverse));
        }
        return $insignes;
    }

    // An old report counts the shields and the guns, and knows nothing of the factories.
    private static function duReleve(array $analyse, string $couleur): array {
        $age = ', analyse du '.$analyse['le'];
        $vaisseaux = array_sum($analyse['flotte']) - ($analyse['flotte'][Vaisseau::STATION] ?? 0);
        $defenses = $analyse['defenses'] ?? $analyse['boucliers'] + $analyse['canons'];
        $insignes = self::batiments($analyse['usines'] ?? 0, $defenses, $analyse['station'] ?? 0, $couleur, $age);
        if($vaisseaux > 0){
            $insignes[] = self::flotte($vaisseaux, $couleur, $age);
        }
        return $insignes;
    }

    private static function batiments(int $usines, int $defenses, int $station, string $couleur, string $age): array {
        $insignes = array();
        if($usines > 0){
            $insignes[] = self::insigne(self::USINES, $couleur, quantite('usine', 'usines', $usines).$age);
        }
        $protections = array();
        if($defenses > 0){
            $protections[] = quantite('defense', 'defenses', $defenses);
        }
        if($station > 0){
            $protections[] = 'station de niveau '.$station;
        }
        if(count($protections) > 0){
            $insignes[] = self::insigne(self::DEFENSES, $couleur, implode(', ', $protections).$age);
        }
        return $insignes;
    }

    private static function flotte(int $nombre, string $couleur, string $precision): array {
        return self::insigne(self::FLOTTES, $couleur, elider(quantite('vaisseau', 'vaisseaux', $nombre).$precision));
    }

    private static function insigne(string $place, string $couleur, string $libelle): array {
        return array('place' => $place, 'couleur' => $couleur, 'libelle' => $libelle);
    }

}
