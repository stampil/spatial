<?php

// The flat icons of the map: those around a planet (factories, defences, fleets, hero, missions) and those of the filters.
class Insigne {

    const USINES = 'usines';
    const FLOTTES = 'flottes';
    const DEFENSES = 'defenses';
    const HEROS = 'heros';
    const MISSIONS = 'missions';
    const MIENNES = 'miennes';
    const TROUPES = 'troupes';
    const FERMES = 'fermes';
    const LIBRES = 'libres';
    const STATION = 'station';
    const REVOLTE = 'revolte';
    const CORRUPTION = 'corruption';
    const VOTRE_HEROS = 'Votre héros';
    const NEUTRE = 0;
    // Brighter than the colours of the camps, too dark for a shape this small on the night of space.
    const COULEURS = array(self::NEUTRE => '#C3C9D2', Camp::PIRATES => '#FF5247', Camp::EMPIRE => '#4FA3FF', Camp::REBELLION => '#46D95C');
    const FORMES_DES_FLOTTES = array(
        self::NEUTRE => 'flotte-neutre',
        Camp::PIRATES => 'flotte-pirates',
        Camp::EMPIRE => 'flotte-empire',
        Camp::REBELLION => 'flotte-rebellion',
    );
    // A hero shows as the emblem of his camp.
    const FORMES_DES_HEROS = array(
        Camp::PIRATES => 'heros-pirates',
        Camp::EMPIRE => 'heros-empire',
        Camp::REBELLION => 'heros-rebellion',
    );
    // Solid shapes, readable at 16 px, drawn at the same scale.
    const FORMES = array(
        self::USINES => array('largeur' => 24, 'hauteur' => 20, 'trace' => 'M1 20V8l6.5 4.5V8l6.5 4.5V1h5l1 11.5h3V20z'),
        self::DEFENSES => array('largeur' => 24, 'hauteur' => 20, 'trace' => 'M12 0l9 2.8v6.4c0 5-3.6 8.8-9 10.8-5.4-2-9-5.8-9-10.8V2.8z'),
        'heros-pirates' => array('largeur' => 20, 'hauteur' => 20, 'trace' => 'M10 0a10 10 0 1 0 0 20 10 10 0 1 0 0-20zM10 2.2a7.8 7.8 0 1 1 0 15.6 7.8 7.8 0 1 1 0-15.6zM13.54 4.48l1.98 1.98L11.98 10l3.54 3.54-1.98 1.98L10 11.98l-3.54 3.54-1.98-1.98L8.02 10 4.48 6.46l1.98-1.98L10 8.02z'),
        'heros-empire' => array('largeur' => 20, 'hauteur' => 20, 'trace' => 'M10 0l8.7 5v10L10 20l-8.7-5V5zM10 2.5L3.5 6.25v7.5L10 17.5l6.5-3.75v-7.5zM10 5l4.3 7.6H5.7z'),
        'heros-rebellion' => array('largeur' => 20, 'hauteur' => 20, 'trace' => 'M10 0l10 10-10 10L0 10zM10 3.1L3.1 10l6.9 6.9 6.9-6.9zM10 6.6a3.4 3.4 0 1 0 0 6.8 3.4 3.4 0 1 0 0-6.8z'),
        self::MISSIONS => array('largeur' => 24, 'hauteur' => 20, 'trace' => 'M10.4 0h3.2v2.2a8 8 0 0 1 6.2 6.2H22v3.2h-2.2a8 8 0 0 1-6.2 6.2V20h-3.2v-2.2a8 8 0 0 1-6.2-6.2H2V8.4h2.2a8 8 0 0 1 6.2-6.2zM12 5.2a4.8 4.8 0 1 0 0 9.6a4.8 4.8 0 1 0 0-9.6zM12 7.6a2.4 2.4 0 1 1 0 4.8a2.4 2.4 0 1 1 0-4.8z'),
        self::MIENNES => array('largeur' => 24, 'hauteur' => 20, 'trace' => 'M5 0h2.6v20H5zM9 1.2h11l-3.2 4.2L20 9.6H9z'),
        self::TROUPES => array('largeur' => 24, 'hauteur' => 20, 'trace' => 'M12 1c5 0 8.5 3.6 8.5 8.6V13.5h-4.2l-1.5-3.5H9.2l-1.5 3.5H3.5V9.6C3.5 4.6 7 1 12 1zM8.6 15h6.8l-1.2 4H9.8z'),
        self::FERMES => array('largeur' => 24, 'hauteur' => 20, 'trace' => 'M10.7 20v-7.7C5.7 12 2.6 9 2.6 3.8c5 0 8.2 2.5 9.2 6.6C12.7 5.8 15.9 2.8 21.4 2.8c0 5.6-3 9-8 9.5V20z'),
        self::LIBRES => array('largeur' => 24, 'hauteur' => 20, 'trace' => 'M3 1h18v18H3zM10.6 5v3.6H7v2.8h3.6V15h2.8v-3.6H17V8.6h-3.6V5z'),
        self::STATION => array('largeur' => 24, 'hauteur' => 20, 'trace' => 'M12 0l2 3.2a7 7 0 0 1 4.8 4.8L22 10l-3.2 2a7 7 0 0 1-4.8 4.8L12 20l-2-3.2A7 7 0 0 1 5.2 12L2 10l3.2-2A7 7 0 0 1 10 3.2zM12 6.4a3.6 3.6 0 1 0 0 7.2 3.6 3.6 0 1 0 0-7.2z'),
        self::REVOLTE => array('largeur' => 24, 'hauteur' => 20, 'trace' => 'M12.5 0c.8 4.2 5.7 5.6 5.7 11.8A6.2 6.2 0 0 1 12 20a6.2 6.2 0 0 1-6.2-6.8c0-2.6 1.4-4 2.6-5.4.1 2 .9 3 2.1 3.4C10.2 7.4 10.5 3.4 12.5 0z'),
        self::CORRUPTION => array('largeur' => 24, 'hauteur' => 20, 'trace' => 'M8.4 0h7.2L14 3.6h-4zM9.5 5h5c3.5 2.4 5.7 5.8 5.7 9 0 4-2.9 6-8.2 6s-8.2-2-8.2-6c0-3.2 2.2-6.6 5.7-9z'),
        'flotte-neutre' => array('largeur' => 32, 'hauteur' => 13, 'trace' => 'M0 8.8l5.6-3.2h15.2V3.2h7.2v2.4h4v5.6H4z'),
        'flotte-pirates' => array('largeur' => 32, 'hauteur' => 13, 'trace' => 'M0 7.2l3.2-2.4h4.8V.8h1.6v4h4V2.4h8v2.4h4.8V3.2h4v2.4h1.6v4h-4.8v1.6h-5.6v-1.6h-7.2v2.8h-5.6V9.6H2.4z'),
        'flotte-empire' => array('largeur' => 32, 'hauteur' => 13, 'trace' => 'M0 10.4l16-4.8h2.4V3.2h4V.8h2v2.4H27.2v2.4l4.8 1.2V11.2H3.2z'),
        'flotte-rebellion' => array('largeur' => 32, 'hauteur' => 13, 'trace' => 'M0 8c1.6-2 4-2.8 7.2-2.8h.8V2.4h5.6v2.8h2.4V2.4h5.6v2.8h2.4L26.4 3.2h4v2.4h1.6v4.8h-1.6v1.6h-4l-2.4-1.6H7.2c-4 0-6.4-.8-7.2-2.4z'),
    );
    // The filters of the map, in their order.
    const FILTRES = array(
        self::MIENNES => 'Miennes',
        self::FLOTTES => 'Flottes',
        self::TROUPES => 'Troupes',
        self::USINES => 'Usines',
        self::FERMES => 'Fermes',
        self::LIBRES => 'À bâtir',
        self::STATION => 'Stations',
        self::DEFENSES => 'Défenses',
        self::HEROS => 'Héros',
        self::MISSIONS => 'Missions',
        self::REVOLTE => 'Révolte',
        self::CORRUPTION => 'Corruption',
    );
    // The station counts with the defences, and the ultimate weapon has its own mark on the map.
    const HORS_FLOTTE = array(Vaisseau::STATION, Vaisseau::ARME_ULTIME);

    private Joueur $joueur;
    private array $analyses;
    private array $orbites;
    private array $heros;
    private array $missions;

    public function __construct(Joueur $joueur, array $analyses){
        $this->joueur = $joueur;
        $this->analyses = $analyses;
        $this->orbites = Vaisseau::enOrbitePour($joueur);
        $this->heros = Perso::herosSurLaCarte($joueur);
        $this->missions = Perso::missionsParPlanete($joueur);
    }

    // The player knows all of his own planets, and what the last report told him of the others.
    public function autourDe(object $planete, ?int $idCamp, ?Planete $colonie): array {
        $insignes = $this->flottesConnues($planete);
        if(isset($this->heros[$planete->id])){
            $insignes[] = self::insigne(self::HEROS, $this->joueur->id_camp, self::VOTRE_HEROS, 1);
        }
        if(isset($this->missions[$planete->id])){
            $missions = $this->missions[$planete->id];
            $insignes[] = self::insigne(self::MISSIONS, $this->joueur->id_camp, quantite('mission', 'missions', $missions), $missions);
        }
        if((bool) $planete->detruite){
            return $insignes;
        }
        if($colonie !== null){
            return array_merge($insignes, self::batiments($colonie->nombreDe(Batiment::USINES), $colonie->garnison(), $colonie->nombreDe(Batiment::DEFENSES), $colonie->station_niveau, $idCamp, ''));
        }
        if(isset($this->analyses[$planete->id])){
            return array_merge($insignes, self::duReleve($this->analyses[$planete->id], $idCamp));
        }
        return $insignes;
    }

    // In the colour and with the ship of the player's camp.
    public static function duFiltre(string $filtre, int $idCamp): string {
        return self::dessin(self::FORMES[self::formeDe($filtre, $idCamp)], 'filtre__dessin');
    }

    public static function emblemeDuHeros(int $idCamp): array {
        return array('forme' => self::FORMES[self::formeDe(self::HEROS, $idCamp)], 'couleur' => self::couleurDe($idCamp));
    }

    public static function dessinDe(array $insigne, string $classe): string {
        return self::dessin(self::FORMES[$insigne['forme']], $classe, ' style="--camp:'.$insigne['couleur'].'"');
    }

    public static function dessin(array $forme, string $classe, string $attributs = ''): string {
        $cadre = '0 0 '.$forme['largeur'].' '.$forme['hauteur'];
        return '<svg class="'.$classe.'" viewBox="'.$cadre.'"'.$attributs.' aria-hidden="true"><path fill-rule="evenodd" d="'.$forme['trace'].'"/></svg>';
    }

    public static function couleurDe(?int $idCamp): string {
        return self::COULEURS[$idCamp ?? self::NEUTRE];
    }

    public static function formeDe(string $place, ?int $idCamp): string {
        if($place === self::FLOTTES){
            return self::FORMES_DES_FLOTTES[$idCamp ?? self::NEUTRE];
        }
        return $place === self::HEROS ? self::FORMES_DES_HEROS[$idCamp] : $place;
    }

    // Under a blockade, the ships without guns wait on the ground.
    private function flottesConnues(object $planete): array {
        $insignes = array();
        $autres = $this->flottesDesAutres($planete);
        foreach($this->orbites[$planete->id] ?? array() as $flotte){
            if($flotte->id_joueur === $this->joueur->id && ((int) $flotte->armes > 0 || count($autres) === 0)){
                $insignes[] = self::flotte($flotte->nombre, $flotte->id_camp, ' à vous') + array('mienne' => true);
            }
        }
        return array_merge($insignes, $autres);
    }

    // What the player sees above his own colonies: the warships of the others.
    public function flottesDesAutres(object $planete): array {
        $insignes = array();
        foreach($this->orbites[$planete->id] ?? array() as $flotte){
            if($flotte->id_joueur !== $this->joueur->id){
                $insignes[] = self::flotte($flotte->nombre, $flotte->id_camp, ' de '.$flotte->nom);
            }
        }
        if($planete->gouverneur === $this->joueur->id && $planete->flotte_adverse > 0){
            $insignes[] = self::flotte($planete->flotte_adverse, $planete->camp_adverse, ' de '.Camp::nomDe($planete->camp_adverse));
        }
        return $insignes;
    }

    // An old report counts the shields and the guns, and knows nothing of the factories.
    private static function duReleve(array $analyse, ?int $idCamp): array {
        $age = ', analyse du '.Vue::instant($analyse['le']);
        $vaisseaux = array_sum(array_diff_key($analyse['flotte'], array_flip(self::HORS_FLOTTE)));
        $defenses = $analyse['defenses'] ?? $analyse['boucliers'] + $analyse['canons'];
        $insignes = self::batiments($analyse['usines'] ?? 0, $analyse['troupes'], $defenses, $analyse['station'] ?? 0, $idCamp, $age);
        if($vaisseaux > 0){
            $insignes[] = self::flotte($vaisseaux, $idCamp, $age);
        }
        return $insignes;
    }

    private static function batiments(int $usines, int $troupes, int $defenses, int $station, ?int $idCamp, string $age): array {
        $insignes = array();
        if($usines > 0){
            $insignes[] = self::insigne(self::USINES, $idCamp, quantite('usine', 'usines', $usines).$age, $usines);
        }
        $protections = array();
        if($troupes > 0){
            $protections[] = quantite('troupe', 'troupes', $troupes);
        }
        if($defenses > 0){
            $protections[] = quantite('defense', 'defenses', $defenses);
        }
        if($station > 0){
            $protections[] = 'station de niveau '.$station;
        }
        if(count($protections) > 0){
            $insignes[] = self::insigne(self::DEFENSES, $idCamp, implode(', ', $protections).$age, $troupes + $defenses);
        }
        return $insignes;
    }

    private static function flotte(int $nombre, ?int $idCamp, string $precision): array {
        return self::insigne(self::FLOTTES, $idCamp, elider(quantite('vaisseau', 'vaisseaux', $nombre).$precision), $nombre);
    }

    private static function insigne(string $place, ?int $idCamp, string $libelle, int $nombre): array {
        return array('place' => $place, 'forme' => self::formeDe($place, $idCamp), 'couleur' => self::couleurDe($idCamp), 'libelle' => $libelle, 'nombre' => $nombre);
    }

}
