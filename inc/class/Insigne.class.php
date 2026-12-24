<?php

// The small icons around a planet on the map: its factories, its defences, the fleets above it and the player's hero.
class Insigne {

    const USINES = 'usines';
    const FLOTTES = 'flottes';
    const DEFENSES = 'defenses';
    const HEROS = 'heros';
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
    // Solid shapes, readable at 16 px, drawn at the same scale: a factory, a turret, a medal with a bust, and one ship per camp.
    const FORMES = array(
        self::USINES => array('largeur' => 24, 'hauteur' => 20, 'trace' => 'M1 20V10h2V2h4v8h2.5V4h4v6H16V6h4v4h3v10zM4 13v4h3v-4zM10.5 13v4h3v-4zM17 13v4h3v-4z'),
        self::DEFENSES => array('largeur' => 24, 'hauteur' => 20, 'trace' => 'M2 10V7c0-3.3 2.2-5.5 5.5-5.5H11l2 1.5h11v2.5H13V7h11v2.5H13l-1.5 1.5h-.5l1 5h2v4H1v-4h2l1-5z'),
        self::HEROS => array('largeur' => 24, 'hauteur' => 24, 'trace' => 'M12 1a11 11 0 1 0 0 22a11 11 0 1 0 0-22zM12 5.2c2.3 0 3.7 1.7 3.7 3.9 0 2.4-1.5 4.2-3.7 4.2s-3.7-1.8-3.7-4.2c0-2.2 1.4-3.9 3.7-3.9zM5.5 18.6c.5-2.7 2-4 4-4.5l2.5 1.9 2.5-1.9c2 .5 3.5 1.8 4 4.5a9 9 0 0 1-13 0z'),
        'flotte-neutre' => array('largeur' => 32, 'hauteur' => 13, 'trace' => 'M0 8.8l5.6-3.2h15.2V3.2h7.2v2.4h4v5.6H4z'),
        'flotte-pirates' => array('largeur' => 32, 'hauteur' => 13, 'trace' => 'M0 7.2l3.2-2.4h4.8V.8h1.6v4h4V2.4h8v2.4h4.8V3.2h4v2.4h1.6v4h-4.8v1.6h-5.6v-1.6h-7.2v2.8h-5.6V9.6H2.4z'),
        'flotte-empire' => array('largeur' => 32, 'hauteur' => 13, 'trace' => 'M0 10.4l16-4.8h2.4V3.2h4V.8h2v2.4H27.2v2.4l4.8 1.2V11.2H3.2z'),
        'flotte-rebellion' => array('largeur' => 32, 'hauteur' => 13, 'trace' => 'M0 8c1.6-2 4-2.8 7.2-2.8h.8V2.4h5.6v2.8h2.4V2.4h5.6v2.8h2.4L26.4 3.2h4v2.4h1.6v4.8h-1.6v1.6h-4l-2.4-1.6H7.2c-4 0-6.4-.8-7.2-2.4z'),
    );
    const LEGENDES = array(self::USINES => 'Usines', self::FLOTTES => 'Flottes', self::DEFENSES => 'Défenses', self::HEROS => 'Héros');
    const ECHELLE_LEGENDE = 0.75;
    // The station counts with the defences, and the ultimate weapon has its own mark on the map.
    const HORS_FLOTTE = array(Vaisseau::STATION, Vaisseau::ARME_ULTIME);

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
    public function autourDe(object $planete, ?int $idCamp): array {
        $insignes = $this->flottesConnues($planete);
        if(isset($this->heros[$planete->id])){
            $insignes[] = self::insigne(self::HEROS, $this->joueur->id_camp, self::VOTRE_HEROS);
        }
        if((bool) $planete->detruite){
            return $insignes;
        }
        if($planete->gouverneur === $this->joueur->id){
            $colonie = new Planete($planete->id);
            return array_merge($insignes, self::batiments($colonie->nombreDe(Batiment::USINES), $colonie->nombreDe(Batiment::DEFENSES), $colonie->station_niveau, $idCamp, ''));
        }
        if(isset($this->analyses[$planete->id])){
            return array_merge($insignes, self::duReleve($this->analyses[$planete->id], $idCamp));
        }
        return $insignes;
    }

    // In the colour and with the ship of the player's camp.
    public static function legende(string $place, int $idCamp): string {
        $forme = self::FORMES[self::formeDe($place, $idCamp)];
        $taille = ' width="'.$forme['largeur'] * self::ECHELLE_LEGENDE.'" height="'.$forme['hauteur'] * self::ECHELLE_LEGENDE.'"';
        $couleur = ' style="--camp:'.self::couleurDe($idCamp).'"';
        return self::dessin($forme, 'carte__legende-insigne', $taille.$couleur).self::LEGENDES[$place];
    }

    public static function dessin(array $forme, string $classe, string $attributs = ''): string {
        $cadre = '0 0 '.$forme['largeur'].' '.$forme['hauteur'];
        return '<svg class="'.$classe.'" viewBox="'.$cadre.'"'.$attributs.' aria-hidden="true"><path fill-rule="evenodd" d="'.$forme['trace'].'"/></svg>';
    }

    public static function couleurDe(?int $idCamp): string {
        return self::COULEURS[$idCamp ?? self::NEUTRE];
    }

    private static function formeDe(string $place, ?int $idCamp): string {
        return $place === self::FLOTTES ? self::FORMES_DES_FLOTTES[$idCamp ?? self::NEUTRE] : $place;
    }

    private function flottesConnues(object $planete): array {
        $insignes = array();
        foreach($this->orbites[$planete->id] ?? array() as $flotte){
            $proprietaire = $flotte->id_joueur === $this->joueur->id ? ' à vous' : ' de '.$flotte->nom;
            $insignes[] = self::flotte($flotte->nombre, $flotte->id_camp, $proprietaire);
        }
        if($planete->gouverneur === $this->joueur->id && $planete->flotte_adverse > 0){
            $insignes[] = self::flotte($planete->flotte_adverse, $planete->camp_adverse, ' de '.Camp::nomDe($planete->camp_adverse));
        }
        return $insignes;
    }

    // An old report counts the shields and the guns, and knows nothing of the factories.
    private static function duReleve(array $analyse, ?int $idCamp): array {
        $age = ', analyse du '.$analyse['le'];
        $vaisseaux = array_sum(array_diff_key($analyse['flotte'], array_flip(self::HORS_FLOTTE)));
        $defenses = $analyse['defenses'] ?? $analyse['boucliers'] + $analyse['canons'];
        $insignes = self::batiments($analyse['usines'] ?? 0, $defenses, $analyse['station'] ?? 0, $idCamp, $age);
        if($vaisseaux > 0){
            $insignes[] = self::flotte($vaisseaux, $idCamp, $age);
        }
        return $insignes;
    }

    private static function batiments(int $usines, int $defenses, int $station, ?int $idCamp, string $age): array {
        $insignes = array();
        if($usines > 0){
            $insignes[] = self::insigne(self::USINES, $idCamp, quantite('usine', 'usines', $usines).$age);
        }
        $protections = array();
        if($defenses > 0){
            $protections[] = quantite('defense', 'defenses', $defenses);
        }
        if($station > 0){
            $protections[] = 'station de niveau '.$station;
        }
        if(count($protections) > 0){
            $insignes[] = self::insigne(self::DEFENSES, $idCamp, implode(', ', $protections).$age);
        }
        return $insignes;
    }

    private static function flotte(int $nombre, ?int $idCamp, string $precision): array {
        return self::insigne(self::FLOTTES, $idCamp, elider(quantite('vaisseau', 'vaisseaux', $nombre).$precision));
    }

    private static function insigne(string $place, ?int $idCamp, string $libelle): array {
        return array('place' => $place, 'forme' => self::formeDe($place, $idCamp), 'couleur' => self::couleurDe($idCamp), 'libelle' => $libelle);
    }

}
