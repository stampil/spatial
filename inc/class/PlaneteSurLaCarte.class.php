<?php

// A planet as the map shows it to the player: its icons, its squares, its revolt, its corruption, and the filters it answers to.
class PlaneteSurLaCarte {

    const PRISE = 'prise';
    const CHANTIER = 'chantier';
    const LIBRE = 'libre';
    const FAMILLE_INCONNUE = 'inconnue';
    const NOM_INCONNU = 'Bâtiment';
    const NOM_TERRAIN = 'Défense au sol';
    const RUBRIQUE_BATIMENTS = 'rubrique-batiments';
    const RUBRIQUE_FLOTTES = 'rubrique-flottes';
    const RUBRIQUE_DEFENSE = 'rubrique-defense';
    const RUBRIQUE_PERSOS = 'rubrique-persos';
    const RUBRIQUE_STATION = 'rubrique-station';
    // The part of the window that each icon opens on a planet of the player; those of the others have no building to show.
    const RUBRIQUES = array(
        Insigne::USINES => self::RUBRIQUE_BATIMENTS,
        Insigne::FLOTTES => self::RUBRIQUE_FLOTTES,
        Insigne::DEFENSES => self::RUBRIQUE_DEFENSE,
        Insigne::HEROS => self::RUBRIQUE_PERSOS,
        Insigne::MISSIONS => self::RUBRIQUE_PERSOS,
    );

    // Around the globe, each kind of icon always keeps its corner.
    const COINS = array(
        'haut-gauche' => array(Insigne::USINES),
        'haut-droit' => array(Insigne::FLOTTES),
        'bas-gauche' => array(Insigne::DEFENSES),
        'bas-droit' => array(Insigne::HEROS, Insigne::MISSIONS),
    );
    // The smallest globe, as a share of the largest one.
    const PART_MINIMALE = 0.6;

    public readonly int $id;
    public readonly string $nom;
    public readonly int $x;
    public readonly int $y;
    public readonly int $slot;
    public readonly bool $detruite;
    public readonly ?int $camp;
    public readonly bool $moi;
    public readonly bool $exploree;
    public readonly string $statut;
    public readonly array $insignes;
    public readonly ?int $revolte;
    public readonly ?string $corruption;
    public readonly ?Planete $colonie;
    private readonly ?array $analyse;

    public function __construct(Joueur $joueur, object $ligne, ?array $analyse, Insigne $insigne){
        $this->id = (int) $ligne->id;
        $this->nom = $ligne->nom;
        $this->x = (int) $ligne->x;
        $this->y = (int) $ligne->y;
        $this->slot = (int) $ligne->slot;
        $this->detruite = (bool) $ligne->detruite;
        $this->camp = Planete::campApparent($joueur, $this->id, $ligne->id_camp);
        $this->moi = (int) $ligne->gouverneur === $joueur->id;
        $this->analyse = $analyse;
        $this->exploree = $this->moi || $analyse !== null;
        $this->colonie = $this->moi ? new Planete($this->id) : null;
        $this->statut = $this->statutDe($ligne);
        $this->insignes = $insigne->autourDe($ligne, $this->camp, $this->colonie);
        $this->revolte = in_array($this->statut, array(Carte::STATUT_MIEN, Carte::STATUT_OCCUPE), true) ? (int) $ligne->perc_revolte : null;
        $corruptionConnue = $this->moi || (int) $ligne->corrupteur === $joueur->id;
        $this->corruption = $corruptionConnue ? $ligne->corruption : null;
    }

    // A planet whose camp is hidden from the player looks free.
    private function statutDe(object $ligne): string {
        if($this->detruite){
            return Carte::STATUT_DETRUITE;
        }
        if($this->moi){
            return Carte::STATUT_MIEN;
        }
        $campCache = $ligne->id_camp !== null && $this->camp === null;
        if((int) $ligne->gouverneur !== 0 && !$campCache){
            return Carte::STATUT_OCCUPE;
        }
        return Carte::STATUT_LIBRE;
    }

    public function texture(): string {
        return Planete::cheminTextureDe($this->id, $this->detruite);
    }

    public function miniature(): string {
        return Planete::cheminMiniatureDe($this->id, $this->detruite);
    }

    public function partDuDiametre(): float {
        $rang = ($this->slot - Planete::SLOT_MIN) / (Planete::SLOT_MAX - Planete::SLOT_MIN);
        return round(self::PART_MINIMALE + $rang * (1 - self::PART_MINIMALE), 2);
    }

    public function insignesDe(string $place): array {
        return array_values(array_filter($this->insignes, fn(array $insigne): bool => $insigne['place'] === $place));
    }

    public function rubriqueDe(string $place): string {
        if($place === Insigne::USINES && !$this->moi){
            return self::RUBRIQUE_DEFENSE;
        }
        return self::RUBRIQUES[$place];
    }

    public function rubriquePrincipale(): string {
        return $this->moi ? self::RUBRIQUE_BATIMENTS : self::RUBRIQUE_DEFENSE;
    }

    // What is written under a planet of someone else, whose camp shows in the colour of its name.
    public function mention(): string {
        if(!$this->exploree && !$this->detruite){
            return 'Inexplorée';
        }
        return $this->statut === Carte::STATUT_OCCUPE ? Camp::nomDe($this->camp) : $this->statut;
    }

    // One square per building slot: what stands on it, what is being built, then what is left.
    public function cases(Joueur $joueur): array {
        if($this->colonie !== null){
            return $this->casesDeLaColonie($joueur, false);
        }
        if($this->analyse === null || $this->detruite){
            return array();
        }
        $cases = array();
        foreach($this->analyse['familles'] ?? array() as $famille => $nombre){
            $cases = array_merge($cases, array_fill(0, $nombre, self::caseAnalysee($famille, Batiment::FAMILLES[$famille])));
        }
        $inconnus = $this->analyse['batiments'] - count($cases);
        $cases = array_merge($cases, array_fill(0, $inconnus, self::caseAnalysee(self::FAMILLE_INCONNUE, self::NOM_INCONNU)));
        return array_merge($cases, self::casesLibres($this->slot - count($cases), self::RUBRIQUE_DEFENSE));
    }

    // The sites of the ground defences, apart from the others.
    public function casesAuSol(Joueur $joueur): array {
        if($joueur->enTuto()){
            return array();
        }
        if($this->colonie !== null){
            return $this->casesDeLaColonie($joueur, true);
        }
        if($this->analyse === null || $this->detruite){
            return array();
        }
        $prises = $this->analyse['terrain'] ?? 0;
        return array_merge(
            array_fill(0, $prises, self::caseAnalysee(Batiment::AU_SOL, self::NOM_TERRAIN)),
            self::casesLibres(Batiment::EMPLACEMENTS_TERRAIN - $prises, self::RUBRIQUE_DEFENSE)
        );
    }

    private function casesDeLaColonie(Joueur $joueur, bool $terrain): array {
        $enChantier = array_column($this->colonie->constructionsEnCours(), 'restants', 'batiment');
        $prises = array();
        $chantiers = array();
        foreach(array_keys(Batiment::FAMILLES) as $famille){
            foreach(Batiment::deLaFamille($famille) as $batiment){
                if(Batiment::estSurLeTerrain($batiment) !== $terrain){
                    continue;
                }
                $prises = array_merge($prises, array_fill(0, $this->colonie->nombre($batiment), self::caseDe($batiment, self::PRISE, $joueur)));
                $chantiers = array_merge($chantiers, array_fill(0, (int) ($enChantier[$batiment] ?? 0), self::caseDe($batiment, self::CHANTIER, $joueur)));
            }
        }
        return array_merge($prises, $chantiers, self::casesLibres($this->colonie->emplacementsPour($terrain), 'chantier'));
    }

    // A building that takes orders opens on them, any other on its sheet.
    private static function caseDe(string $batiment, string $etat, Joueur $joueur): array {
        $infos = Batiment::CATALOGUE[$batiment];
        $donneDesOrdres = $etat === self::PRISE && Batiment::recoitDesOrdres($batiment, $joueur->id_camp);
        return array(
            'etat' => $etat,
            'famille' => $infos['famille'],
            'icone' => $infos['icone'],
            'libelle' => $etat === self::CHANTIER ? $infos['nom'].' : en construction' : $infos['nom'],
            'ouvre' => ($donneDesOrdres ? Batiment::ANCRE_ATELIER : Batiment::ANCRE).$batiment,
        );
    }

    private static function caseAnalysee(string $famille, string $libelle): array {
        return array('etat' => self::PRISE, 'famille' => $famille, 'icone' => null, 'libelle' => $libelle, 'ouvre' => self::RUBRIQUE_DEFENSE);
    }

    private static function casesLibres(int $nombre, string $ouvre): array {
        $case = array('etat' => self::LIBRE, 'famille' => '', 'icone' => null, 'libelle' => 'Emplacement libre', 'ouvre' => $ouvre);
        return array_fill(0, max(0, $nombre), $case);
    }

    public function filtres(): array {
        $places = array_column($this->insignes, 'place');
        $reponses = array(
            Insigne::MIENNES => $this->moi,
            Insigne::FLOTTES => in_array(Insigne::FLOTTES, $places, true),
            Insigne::USINES => in_array(Insigne::USINES, $places, true),
            Insigne::HEROS => in_array(Insigne::HEROS, $places, true),
            Insigne::MISSIONS => in_array(Insigne::MISSIONS, $places, true),
            Insigne::REVOLTE => $this->revolte !== null && $this->revolte >= Planete::REVOLTE_ALERTE,
            Insigne::CORRUPTION => $this->corruption !== null,
        );
        if($this->colonie !== null){
            $reponses[Insigne::TROUPES] = $this->colonie->garnison() > 0;
            $reponses[Insigne::FERMES] = $this->colonie->nombre(Batiment::FERME) > 0;
            $reponses[Insigne::LIBRES] = $this->colonie->emplacementsLibres() > 0;
            $reponses[Insigne::STATION] = $this->colonie->station_niveau > 0;
            $reponses[Insigne::DEFENSES] = $this->colonie->nombreDe(Batiment::DEFENSES) > 0;
        }
        elseif($this->analyse !== null && !$this->detruite){
            $reponses[Insigne::TROUPES] = $this->analyse['troupes'] > 0;
            $reponses[Insigne::FERMES] = ($this->analyse['fermes'] ?? 0) > 0;
            $reponses[Insigne::STATION] = ($this->analyse['station'] ?? 0) > 0;
            $reponses[Insigne::DEFENSES] = ($this->analyse['defenses'] ?? 0) > 0;
        }
        return array_keys(array_filter($reponses));
    }

}
