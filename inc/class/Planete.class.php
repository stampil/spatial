<?php

class Planete {

    private static array $planetesVuesParCamp = array();
    const INITIAL_REVOLTE_MAX = 25;
    const MAX_REVOLTE = 100;
    const SECONDS_PER_HOUR = 3600;
    // Slow on purpose: a player has other things to do than put out fires.
    const REVOLTE_SECONDES_PAR_POINT = 3 * self::SECONDS_PER_HOUR;
    const OPERATION_CONSTRUIRE = 'construire';
    const OPERATION_DEMOLIR = 'demolir';
    const MIN_PLANETES = 3;
    const MAX_PLANETES = 12;
    const IMPERIAL_REBELLES_MAX = 2;
    const IMPERIAL_PIRATES_MAX = 1;
    const SLOT_DEPART = 8;
    const BOUCLIER_PAR_SLOT = 2;
    const CANON_PAR_SLOT = 1;
    const BOUCLIER_PAR_STRUCTURE = 2;
    const CANON_PAR_STRUCTURE = 1;
    const STRUCTURES_IA_SLOT_MINIMUM = 6;
    const CANON_IONS_IA_SLOT_MINIMUM = 14;
    const CASERNE_IA_SLOT_MINIMUM = 10;
    const BASE_IA_SLOT_MINIMUM = 13;
    const HABITANTS_POURCENT = 40;
    const HABITANTS_MAXIMUM = 4;
    const GOUVERNEUR_POURCENT = 75;
    const GOUVERNEUR_NEUTRE_POURCENT = 50;
    const GOUVERNEUR_ETOILES_MAX = 3;
    const MALUS_OCCUPATION_POURCENT = 20;
    const TROUPES_DIVISEUR_SLOT = 2;
    const CAPTURE_REVOLTE = 50;
    const REVOLTE_TENUE = 40;
    const REVOLTE_ALERTE = self::REVOLTE_TENUE + 1;
    const REVOLTE_PIRATE = 75;
    const POINTS_DU_SOULEVEMENT = 10;
    const REVENU_DE_BASE = array(DescriptionPlanete::TAILLE_PETITE => 5, DescriptionPlanete::TAILLE_MOYENNE => 10, DescriptionPlanete::TAILLE_GRANDE => 15);
    // From this much revolt a planet earns nothing any more, and costs these credits every hour.
    const COUT_DE_REVOLTE = array(80 => 40, 60 => 20, self::REVOLTE_ALERTE => 10);
    const TEXTURES = 163;
    const ZONE_POURCENT = 33;
    const SITE_POURCENT = 30;
    const SITE_CANTINA = 'cantina';
    const SITE_PALAIS = 'palais';
    const SITES = array(self::SITE_CANTINA => 'Repaire de contrebandiers', self::SITE_PALAIS => 'Fief de chasseurs de primes');
    const NOM_LONGUEUR_MAX = 32;
    const DOSSIER_TEXTURES = 'img/texture';
    const DOSSIER_MINIATURES = self::DOSSIER_TEXTURES.'/mini';
    const MINIATURE_DETRUITE = self::DOSSIER_MINIATURES.'/detruite.webp';
    const ORBITE_RAYON_MINIMUM = 100;
    const ORBITE_PAS = 30;
    const ORBITE_ANGLE_RADIANS = 2.399963229728653;
    const DIAMETRE_ORBITES = 2 * (self::ORBITE_RAYON_MINIMUM + (self::MAX_PLANETES - 1) * self::ORBITE_PAS);
    const TRAJET_LOCAL_MINIMUM_SECONDES = 20;
    const TRAJET_LOCAL_MAXIMUM_SECONDES = 60;
    const ILLUSTRATION_REJOINT = 'evenement-rejoint';
    const ILLUSTRATION_REVOLTE = 'evenement-revolte';
    const ILLUSTRATION_CONQUISE = 'evenement-conquise';
    const ILLUSTRATION_BLOCUS = 'evenement-blocus';
    const ILLUSTRATION_BLOCUS_LEVE = 'evenement-blocus-leve';
    const ILLUSTRATION_ECHAPPE = 'evenement-echappe';
    const ILLUSTRATION_REPRISE = 'evenement-reprise';
    const BLOCUS_REVENU_POURCENT = 50;
    const REGENERATION_POURCENT_PAR_HEURE = 10;
    const REGENERATION_MINIMUM_PAR_HEURE = 1;
    const REPARATION_DEFENSE_CREDITS_PAR_POINT = 5;
    const REPARATION_DEFENSE_SECONDES_PAR_POINT = 60;
    const FLOTTE_EMPIRE_PAR_SLOT = 1;
    const REFUGES_CANDIDATS = 12;
    const FLOTTE_PIRATES_DIVISEUR_SLOT = 2;
    const FLOTTE_PIRATES_MINIMUM = 1;
    const TROUPES_PAR_HEURE = 1;
    const TROUPES_DE_BASE_MINIMUM = 1;
    const PERCENT = 100;
    const MESSAGE_DETRUITE = 'Cette planète a été détruite.';
    const TEXTURE_DETRUITE = self::DOSSIER_TEXTURES.'/detruite.jpg';
    const SOL_GLACE = 'glace';
    const SOL_DESERT = 'desert';
    const SOL_VOLCAN = 'volcan';
    const SOL_PRAIRIE = 'prairie';
    // The textures left out are the icy ones.
    const TEXTURES_PAR_SOL = array(
        self::SOL_VOLCAN => array(6, 28, 50, 56, 61, 93, 127, 128),
        self::SOL_PRAIRIE => array(15, 21, 23, 69, 75, 79, 91, 97, 107, 140, 154, 160),
        self::SOL_DESERT => array(3, 5, 9, 11, 12, 19, 20, 24, 31, 37, 44, 45, 47, 49, 51, 52, 54, 57, 60, 62, 63, 64, 70, 74, 76, 78, 80, 84, 87, 94, 98, 100, 102, 103, 105, 106, 108, 111, 117, 119, 120, 121, 122, 125, 131, 133, 135, 136, 137, 139, 142, 143, 144, 150, 152, 153, 155, 158, 159),
    );

    private MyPDO $bdd;
    public int $id;
    public string $nom;
    public int $slot;
    public int $perc_revolte;
    public int $x;
    public int $y;
    public ?string $nom_origine;
    public int $gouverneur;
    public int $id_systeme;
    public int $nb_usine_vaiss_leger;
    public int $nb_usine_ressource;
    public int $nb_academie;
    public ?string $revolte_maj;
    // Its garrison let it slip: it takes twice the troops to bring it back.
    public bool $soulevee;
    public ?string $frappe_maj;
    public ?int $id_camp;
    public int $bouclier;
    public int $canon;
    public int $troupes;
    // What its garrison has fired since it was last reloaded.
    public int $garnison_tirees;
    public ?string $bonus;
    public ?string $defense_maj;
    public int $flotte_ia;
    public int $nb_bouclier_planetaire;
    public int $nb_canon_orbital;
    public int $nb_canon_ions;
    public int $nb_canon_hypervitesse;
    public int $nb_caserne;
    public int $nb_usine_vehicules;
    public int $nb_usine_chars;
    public int $nb_generateur_energie;
    public int $nb_generateur_bouclier;
    public int $nb_tour_laser;
    public int $nb_tourelle_infanterie;
    public int $nb_tourelle_char;
    public int $nb_tourelle_air;
    public int $nb_station_soin;
    public int $nb_atelier;
    public int $nb_capteur;
    public int $nb_centre_recherche;
    public int $nb_avant_poste;
    public int $nb_poste_ecoute;
    public int $nb_cantina;
    public int $nb_palais;
    public ?string $site;
    public bool $detruite;
    public ?string $corruption;
    public ?int $corrupteur;
    public int $habitants;
    public ?int $habitants_camp;
    public ?string $zone;
    public int $station_niveau;
    public int $station_degats;
    public string $station_points;
    public bool $station_puits;
    public bool $station_scanner;
    public ?string $station_fin;
    public ?int $pnj_endurance;
    public bool $occupee;
    public ?int $camp_origine;
    public int $flotte_adverse;
    public ?int $camp_adverse;
    public ?int $blocus_source;
    private ?bool $dirigeantPresent = null;
    public ?string $blocus_debut;
    public ?string $reparation_defense_fin;
    public Systeme $systeme;
    const SLOT_MIN = 1;
    const SLOT_MAX = 16;
    
        
    public static function liste(?int $id_systeme=null): array{
        $query = "SELECT *
                FROM planete ";
        if($id_systeme){
            $query .= " WHERE id_systeme=?";
            return MyPDO::getInstance()->query($query,$id_systeme);
        }
        return MyPDO::getInstance()->query($query);
    }
    
    
    public static function listeGouvernees(int $joueurId): array{
        $query = "SELECT id FROM planete WHERE gouverneur=?";
        return MyPDO::getInstance()->query($query,$joueurId);
    }

    public static function coloniesDe(int $joueurId): array {
        $colonies = array();
        foreach(self::listeGouvernees($joueurId) as $ligne){
            $colonies[] = new Planete($ligne->id);
        }
        return $colonies;
    }

    public static function premiereGouvernee(int $joueurId): ?int{
        $query = "SELECT id FROM planete WHERE gouverneur=? ORDER BY id LIMIT 1";
        $ret = MyPDO::getInstance()->query($query,$joueurId);
        if(empty($ret)){
            return null;
        }
        return $ret[0]->id;
    }

    public static function create(Systeme $Systeme, int $slot, ?int $id_camp, string $bonus, bool $avecGouverneur = false): int{
        $gouverneurIa = null;
        if($avecGouverneur && random_int(1, self::PERCENT) <= self::GOUVERNEUR_POURCENT){
            $gouverneurIa = random_int(1, self::GOUVERNEUR_ETOILES_MAX);
        }
        $valeurs = array(
            'nom' => Toponyme::dePlanete($Systeme->id),
            'perc_revolte' => rand(0, self::INITIAL_REVOLTE_MAX),
            'slot' => $slot,
            'gouverneur' => 0,
            'id_systeme' => $Systeme->id,
            'id_camp' => $id_camp,
            'camp_origine' => $id_camp,
            'pnj_endurance' => $gouverneurIa,
            'bonus' => $bonus,
            'zone' => self::tirerZone(),
            'site' => self::tirerSite(),
        );
        $valeurs += self::defensesDeDepart($slot, $id_camp);
        $colonnes = implode(',', array_keys($valeurs));
        $marques = MyPDO::marques($valeurs);
        $db = MyPDO::getInstance();
        $db->query("INSERT INTO planete ($colonnes,creato) VALUES ($marques,now())",...array_values($valeurs));
        $idPlanete = (int) $db->lastInsertId();
        self::fortifier($idPlanete, $id_camp === null ? 0 : $slot);
        self::placerSurSonOrbite($idPlanete, $Systeme->id);
        return $idPlanete;
    }

    // What a new planet is built with: nothing when it is free, a garrison and defences when a camp holds it.
    private static function defensesDeDepart(int $slot, ?int $idCamp): array {
        $defenses = array(
            Batiment::USINE_LEGERE => 0,
            Batiment::FERME => 0,
            Batiment::ACADEMIE => 0,
        );
        if($idCamp === null){
            return $defenses;
        }
        $structures = $slot >= self::STRUCTURES_IA_SLOT_MINIMUM ? 1 : 0;
        return $defenses + array(
            'bouclier' => self::bouclierDeBase($slot) + $structures * self::BOUCLIER_PAR_STRUCTURE,
            'canon' => self::canonDeBase($slot) + $structures * self::CANON_PAR_STRUCTURE,
            'troupes' => self::troupesDeBase($slot),
            'flotte_ia' => self::flotteIADeBase($slot, $idCamp),
            Batiment::BOUCLIER_PLANETAIRE => $structures,
            Batiment::CANON_ORBITAL => $structures,
            Batiment::CANON_IONS => $slot >= self::CANON_IONS_IA_SLOT_MINIMUM ? 1 : 0,
            'station_niveau' => Station::niveauPourIa($slot),
        );
    }

    // The planets of a system stand one behind the other, further and further from their star.
    private static function placerSurSonOrbite(int $idPlanete, int $idSysteme): void {
        $db = MyPDO::getInstance();
        $rang = $db->compter("SELECT COUNT(*) AS nombre FROM planete WHERE id_systeme=? AND id<?",$idSysteme,$idPlanete);
        $rayon = self::ORBITE_RAYON_MINIMUM + $rang * self::ORBITE_PAS;
        $angle = $rang * self::ORBITE_ANGLE_RADIANS + $idSysteme;
        $x = (int) round($rayon * cos($angle));
        $y = (int) round($rayon * sin($angle));
        $db->query("UPDATE planete SET x=?, y=? WHERE id=?",$x,$y,$idPlanete);
    }

    // The ground works of an AI planet grow with its size; its people may side with any faction.
    private static function fortifier(int $idPlanete, int $slot): void {
        $db = MyPDO::getInstance();
        if($slot >= self::CASERNE_IA_SLOT_MINIMUM){
            $db->query("UPDATE planete SET nb_caserne=1 WHERE id=?",$idPlanete);
        }
        if($slot >= self::BASE_IA_SLOT_MINIMUM){
            $db->query("UPDATE planete SET nb_generateur_energie=1, nb_generateur_bouclier=1, nb_tour_laser=1 WHERE id=?",$idPlanete);
        }
        if(random_int(1, self::PERCENT) <= self::HABITANTS_POURCENT){
            $camps = Ia::CAMPS;
            $query = "UPDATE planete SET habitants=?, habitants_camp=? WHERE id=?";
            $db->query($query,random_int(1, self::HABITANTS_MAXIMUM),$camps[random_int(0, count($camps) - 1)],$idPlanete);
        }
    }

    private static function tirerSite(): ?string {
        if(random_int(1, self::PERCENT) > self::SITE_POURCENT){
            return null;
        }
        $sites = array_keys(self::SITES);
        return $sites[random_int(0, count($sites) - 1)];
    }

    private static function tirerZone(): ?string {
        if(random_int(1, self::PERCENT) > self::ZONE_POURCENT){
            return null;
        }
        $zones = array_keys(Bataille::ZONES);
        return $zones[random_int(0, count($zones) - 1)];
    }

    public function bouclierMax(): int{
        $structures = $this->nb_bouclier_planetaire * self::BOUCLIER_PAR_STRUCTURE;
        if($this->gouverneur !== 0){
            return $structures;
        }
        return self::bouclierDeBase($this->slot) + $structures;
    }

    public function canonMax(): int{
        $structures = $this->nb_canon_orbital * self::CANON_PAR_STRUCTURE;
        if($this->gouverneur !== 0){
            return $structures;
        }
        return self::canonDeBase($this->slot) + $structures;
    }

    public static function bouclierDeBase(int $slot): int{
        return $slot * self::BOUCLIER_PAR_SLOT;
    }

    public static function canonDeBase(int $slot): int{
        return $slot * self::CANON_PAR_SLOT;
    }

    public static function troupesDeBase(int $slot): int{
        return intdiv($slot, self::TROUPES_DIVISEUR_SLOT) + self::TROUPES_DE_BASE_MINIMUM;
    }

    public function refugePour(Joueur $joueur): ?Planete{
        $query = "SELECT p.id FROM planete p JOIN systeme s ON s.id=p.id_systeme
            WHERE p.id<>? AND (p.gouverneur=? OR (p.gouverneur=0 AND p.id_camp IS NULL AND p.detruite=0))
            ORDER BY (s.x-?)*(s.x-?)+(s.y-?)*(s.y-?), p.id LIMIT " . self::REFUGES_CANDIDATS;
        $x = $this->systeme->x;
        $y = $this->systeme->y;
        foreach($this->bdd->query($query,$this->id,$joueur->id,$x,$x,$y,$y) as $ligne){
            $candidate = new Planete($ligne->id);
            if($joueur->peutCibler($candidate->systeme)){
                return $candidate;
            }
        }
        return null;
    }

    public function refugeIA(): ?Planete{
        $query = "SELECT p.id FROM planete p JOIN systeme s ON s.id=p.id_systeme
            WHERE p.id<>? AND p.gouverneur=0 AND p.id_camp=? AND p.id NOT IN (" . Affrontement::PLANETES_EN_COMBAT . ")
            ORDER BY (s.x-?)*(s.x-?)+(s.y-?)*(s.y-?), p.id LIMIT 1";
        $x = $this->systeme->x;
        $y = $this->systeme->y;
        $ligne = $this->bdd->query($query,$this->id,$this->id_camp,$x,$x,$y,$y)[0] ?? null;
        return $ligne === null ? null : new Planete($ligne->id);
    }

    public static function flotteIADeBase(int $slot, ?int $idCamp): int{
        if($idCamp === Camp::EMPIRE){
            return $slot * self::FLOTTE_EMPIRE_PAR_SLOT;
        }
        if($idCamp === Camp::PIRATES){
            return max(self::FLOTTE_PIRATES_MINIMUM, intdiv($slot, self::FLOTTE_PIRATES_DIVISEUR_SLOT));
        }
        return 0;
    }

    private static function expressionBouclierMax(): string{
        return "(slot*" . self::BOUCLIER_PAR_SLOT . " + nb_bouclier_planetaire*" . self::BOUCLIER_PAR_STRUCTURE . ")";
    }

    private static function expressionCanonMax(): string{
        return "(slot*" . self::CANON_PAR_SLOT . " + nb_canon_orbital*" . self::CANON_PAR_STRUCTURE . ")";
    }

    // The same rule as flotteIADeBase(), for the queries that update every planet at once.
    private static function expressionFlotteDeBase(): string{
        $empire = "slot * " . self::FLOTTE_EMPIRE_PAR_SLOT;
        $pirates = "GREATEST(" . self::FLOTTE_PIRATES_MINIMUM . ", slot DIV " . self::FLOTTE_PIRATES_DIVISEUR_SLOT . ")";
        return "IF(id_camp=" . Camp::EMPIRE . ", " . $empire . ", IF(id_camp=" . Camp::PIRATES . ", " . $pirates . ", 0))";
    }

    private static function expressionTroupesDeBase(): string{
        return "slot DIV " . self::TROUPES_DIVISEUR_SLOT . " + " . self::TROUPES_DE_BASE_MINIMUM;
    }

    public static function regenererDefenses(): void{
        $db = MyPDO::getInstance();
        $maintenant = Tools::now();
        $ilYAUneHeure = Tools::formatDate(time() - self::SECONDS_PER_HOUR);
        $tenueParLIa = "gouverneur=0 AND " . Corruption::sqlSans(Corruption::POT_DE_VIN);
        $flotte = self::valeurRegeneree('flotte_ia', self::expressionFlotteDeBase());
        $marques = MyPDO::marques(Combat::ESCADRE);
        $orbiteTenue = "id IN (SELECT id_planete FROM vaisseau WHERE arrivee IS NULL AND type IN ($marques))";
        $renforts = "troupes + TIMESTAMPDIFF(HOUR, defense_maj, ?) * " . self::TROUPES_PAR_HEURE;
        $troupes = "GREATEST(troupes, LEAST(" . self::expressionTroupesDeBase() . ", " . $renforts . "))";
        $query = "UPDATE planete SET "
            . self::expressionRegeneration('bouclier', self::expressionBouclierMax()) . ", "
            . self::expressionRegeneration('canon', self::expressionCanonMax()) . ", "
            . "flotte_ia = IF(" . $tenueParLIa . " AND NOT " . $orbiteTenue . ", " . $flotte . ", flotte_ia), "
            . "troupes = IF(" . $tenueParLIa . ", " . $troupes . ", troupes), "
            . "defense_maj = DATE_ADD(defense_maj, INTERVAL TIMESTAMPDIFF(HOUR, defense_maj, ?) HOUR) "
            . "WHERE defense_maj IS NOT NULL AND defense_maj <= ? "
            . "AND id NOT IN (SELECT id_cible FROM tir_ultime WHERE issue IS NULL) "
            . "AND id NOT IN (" . Affrontement::PLANETES_EN_COMBAT . ") "
            . "AND id_systeme NOT IN (SELECT id_systeme_voisin FROM joueur WHERE etape_tuto < ? AND id_systeme_voisin IS NOT NULL)";
        $db->query($query,$maintenant,$maintenant,...Combat::ESCADRE,...array($maintenant,$maintenant,$maintenant,$ilYAUneHeure,Joueur::TUTO_END_STEP));
        $query = "UPDATE planete SET defense_maj=NULL
            WHERE defense_maj IS NOT NULL
            AND bouclier>=" . self::expressionBouclierMax() . " AND canon>=" . self::expressionCanonMax() . "
            AND (gouverneur<>0 OR flotte_ia>=" . self::expressionFlotteDeBase() . ")
            AND (gouverneur<>0 OR troupes>=" . self::expressionTroupesDeBase() . ")";
        $db->query($query);
    }

    private static function expressionRegeneration(string $colonne, string $maximum): string{
        return $colonne . " = IF(gouverneur=0, " . self::valeurRegeneree($colonne, $maximum) . ", " . $colonne . ")";
    }

    public function pointsDefenseManquants(): int{
        return max(0, $this->bouclierMax() - $this->bouclier) + max(0, $this->canonMax() - $this->canon);
    }

    public function prixReparationDefense(): int {
        return $this->pointsDefenseManquants() * self::REPARATION_DEFENSE_CREDITS_PAR_POINT;
    }

    public function dureeReparationDefense(): int{
        return dureeDuJeu($this->pointsDefenseManquants() * self::REPARATION_DEFENSE_SECONDES_PAR_POINT);
    }

    public function reparerDefense(Joueur $joueur): ?string{
        if($this->gouverneur !== $joueur->id){
            return 'Vous ne gouvernez pas cette planète.';
        }
        if($this->reparation_defense_fin !== null){
            return 'La défense est déjà en réparation.';
        }
        $manquants = $this->pointsDefenseManquants();
        if($manquants === 0){
            return 'La défense est intacte.';
        }
        $cout = $this->prixReparationDefense();
        if(!$joueur->payer($cout)){
            return 'Crédits insuffisants : la réparation coûte '.$cout.ESPACE_INSECABLE.'cr.';
        }
        $query = "UPDATE planete SET reparation_defense_fin=? WHERE id=? AND reparation_defense_fin IS NULL";
        $this->bdd->query($query,Tools::nowPlus($this->dureeReparationDefense()),$this->id);
        Tools::addMessage('Réparation de la défense de '.$this->nomComplet().' lancée : '.$cout.ESPACE_INSECABLE.'cr.');
        return null;
    }

    public static function terminerReparationsDefense(Joueur $joueur): void{
        $db = MyPDO::getInstance();
        $query = "SELECT id FROM planete WHERE gouverneur=? AND reparation_defense_fin<=? AND id NOT IN (" . Affrontement::PLANETES_EN_COMBAT . ")";
        foreach($db->query($query,$joueur->id,Tools::now()) as $ligne){
            $planete = new Planete((int) $ligne->id);
            $query = "UPDATE planete SET bouclier=GREATEST(bouclier, ?), canon=GREATEST(canon, ?), reparation_defense_fin=NULL WHERE id=? AND reparation_defense_fin IS NOT NULL";
            $db->query($query,$planete->bouclierMax(),$planete->canonMax(),$planete->id);
            if($db->lastRowCount === 1){
                Tools::addMessage('Défense de '.$planete->nomComplet().' réparée.');
            }
        }
    }

    private static function valeurRegeneree(string $colonne, string $maximum): string{
        $parHeure = "GREATEST(" . self::REGENERATION_MINIMUM_PAR_HEURE . ", " . $maximum . "*" . self::REGENERATION_POURCENT_PAR_HEURE . " DIV " . self::PERCENT . ")";
        return "GREATEST(" . $colonne . ", LEAST(" . $maximum . ", " . $colonne . " + TIMESTAMPDIFF(HOUR, defense_maj, ?) * " . $parHeure . "))";
    }

    public static function fillSysteme(Perso $Perso,Systeme $Systeme): void{
        $nb_planetes = rand(self::MIN_PLANETES, self::MAX_PLANETES);
        $bonus = array_merge(array(Bonus::METROPOLE), Bonus::repartir($nb_planetes - 1, array(Bonus::METROPOLE)));
        
        for ($i=1; $i<=$nb_planetes; $i++){
            $slot = rand(self::SLOT_MIN,self::SLOT_MAX);
            if($i==1){//premiere planete créer : base du joueur
                $slot = self::SLOT_DEPART; //meme base de depart pour tout les joueurs et permettre une bonne expension
            }
            $id_planete = self::create($Systeme, $slot, null, $bonus[$i - 1]);
            if($i==1){
                $Planete = new Planete($id_planete);
                $Perso->goToPlanete($Planete);
            }
            
        }
    }

    public static function fillSystemeIA(Systeme $Systeme, array $id_camps, ?int $id_camp_premiere = null, array $bonusExclus = array()): void{
        $nb_planetes = rand(self::MIN_PLANETES, self::MAX_PLANETES);
        $bonus = Bonus::repartir($nb_planetes, $bonusExclus);

        for ($i=1; $i<=$nb_planetes; $i++){
            $id_camp = $id_camps[rand(0,count($id_camps)-1)];
            if($i==1 && $id_camp_premiere !== null){
                $id_camp = $id_camp_premiere;
            }
            self::create($Systeme, rand(self::SLOT_MIN,self::SLOT_MAX), $id_camp, $bonus[$i - 1], true);
        }
    }

    public static function fillSystemeImperial(Systeme $Systeme): void{
        $nb_planetes = rand(self::MIN_PLANETES, self::MAX_PLANETES);
        $bonus = Bonus::repartir($nb_planetes, array());
        $infiltres = array_merge(
            array_fill(0, rand(0, self::IMPERIAL_REBELLES_MAX), Camp::REBELLION),
            array_fill(0, rand(0, self::IMPERIAL_PIRATES_MAX), Camp::PIRATES)
        );
        $id_camps = array_pad(array_slice($infiltres, 0, $nb_planetes - 1), $nb_planetes, Camp::EMPIRE);
        shuffle($id_camps);
        foreach($id_camps as $i => $id_camp){
            self::create($Systeme, rand(self::SLOT_MIN,self::SLOT_MAX), $id_camp, $bonus[$i], true);
        }
    }

    /**
     * __construct
     * @param int $id
     * @throws UnexpectedValueException
     */
    public function __construct(int $id) {
        $this->bdd = MyPDO::getInstance();
        $this->load($id);
    }

    private function load(int $id): static {
        $lignes = $this->bdd->query("SELECT * FROM planete WHERE id=?",$id);
        if(empty($lignes)){
            throw new UnexpectedValueException("Cette planète n'existe pas");
        }
        $ligne = $lignes[0];
        $this->id = $ligne->id;
        $this->nom = $ligne->nom;
        $this->nom_origine = $ligne->nom_origine;
        $this->slot = $ligne->slot;
        $this->x = (int) $ligne->x;
        $this->y = (int) $ligne->y;
        $this->bonus = $ligne->bonus;
        $this->zone = $ligne->zone;
        $this->site = $ligne->site;
        $this->detruite = (bool) $ligne->detruite;
        foreach(array_keys(Batiment::CATALOGUE) as $batiment){
            $this->$batiment = (int) $ligne->$batiment;
        }
        $this->chargerLeGouvernement($ligne);
        $this->chargerLaDefense($ligne);
        $this->chargerLaStation($ligne);
        $this->id_systeme = $ligne->id_systeme;
        $this->systeme = new Systeme($this->id_systeme);
        return $this;
    }

    private function chargerLeGouvernement(object $ligne): void {
        $this->gouverneur = $ligne->gouverneur;
        $this->id_camp = $ligne->id_camp;
        $this->camp_origine = $ligne->camp_origine;
        $this->pnj_endurance = $ligne->pnj_endurance;
        $this->perc_revolte = $ligne->perc_revolte;
        $this->revolte_maj = $ligne->revolte_maj;
        $this->soulevee = (bool) $ligne->soulevee;
        $this->frappe_maj = $ligne->frappe_maj;
        $this->occupee = (bool) $ligne->occupee;
        $this->corruption = $ligne->corruption;
        $this->corrupteur = $ligne->corrupteur;
    }

    private function chargerLaDefense(object $ligne): void {
        $this->bouclier = $ligne->bouclier;
        $this->canon = $ligne->canon;
        $this->troupes = $ligne->troupes;
        $this->garnison_tirees = (int) $ligne->garnison_tirees;
        $this->flotte_ia = $ligne->flotte_ia;
        $this->defense_maj = $ligne->defense_maj;
        $this->reparation_defense_fin = $ligne->reparation_defense_fin;
        $this->habitants = (int) $ligne->habitants;
        $this->habitants_camp = $ligne->habitants_camp;
        $this->flotte_adverse = (int) $ligne->flotte_adverse;
        $this->camp_adverse = $ligne->camp_adverse;
        $this->blocus_source = $ligne->blocus_source;
        $this->blocus_debut = $ligne->blocus_debut;
    }

    private function chargerLaStation(object $ligne): void {
        $this->station_niveau = (int) $ligne->station_niveau;
        $this->station_degats = (int) $ligne->station_degats;
        $this->station_points = $ligne->station_points;
        $this->station_puits = (bool) $ligne->station_puits;
        $this->station_scanner = (bool) $ligne->station_scanner;
        $this->station_fin = $ligne->station_fin;
    }
    
    public function save(): void {     
        $query ="UPDATE planete 
            set
            nom = ?,
            perc_revolte = ?,
            slot = ?,
            gouverneur = ?,
            id_systeme = ?
            WHERE id =?";
        $ret = $this->bdd->query($query,          
                $this->nom,
                $this->perc_revolte,
                $this->slot,
                $this->gouverneur,
                $this->id_systeme,
                $this->id
                );
    }

    // Pirates who intimidate a planet cut its bonus.
    public function profiteDe(string $bonus): bool {
        return $this->bonus === $bonus && $this->corruption !== Corruption::INTIMIDATION;
    }

    public function reductionTrajet(Joueur $joueur, int $idSystemeDestination): int {
        $reduction = Amelioration::pourcent($joueur, Amelioration::REACTEURS);
        if($this->profiteDe(Bonus::RELAIS) && $this->gouverneur === $joueur->id){
            $reduction += Bonus::valeur(Bonus::RELAIS);
        }
        if($idSystemeDestination !== $this->id_systeme){
            $reduction += Route::reductionDuTrajet($joueur, $this->id_systeme, $idSystemeDestination);
        }
        return $reduction;
    }

    // A discreet camp's planet (pirate, rebel) passes for neutral to another camp until one of its players has been there (an analysis exists).
    public static function campApparent(Joueur $observateur, int $idPlanete, ?int $idCamp): ?int {
        if(!in_array($idCamp, Camp::DISCRETS, true) || $observateur->id_camp === $idCamp){
            return $idCamp;
        }
        if(!isset(self::$planetesVuesParCamp[$observateur->id_camp])){
            $vues = array();
            $query = "SELECT DISTINCT a.id_planete FROM analyse_planete a JOIN joueur j ON j.id=a.id_joueur WHERE j.id_camp=?";
            foreach(MyPDO::getInstance()->query($query,$observateur->id_camp) as $ligne){
                $vues[(int) $ligne->id_planete] = true;
            }
            self::$planetesVuesParCamp[$observateur->id_camp] = $vues;
        }
        if(isset(self::$planetesVuesParCamp[$observateur->id_camp][$idPlanete])){
            return $idCamp;
        }
        return null;
    }

    public function campPour(Joueur $observateur): ?int {
        return self::campApparent($observateur, $this->id, $this->id_camp);
    }

    public function estDeguiseePour(Joueur $observateur): bool {
        return $this->id_camp !== null && $this->campPour($observateur) === null;
    }

    // A planet whose camp is hidden from the player looks free.
    public function sembleLibrePour(Joueur $observateur): bool {
        return $this->gouverneur === 0 || $this->estDeguiseePour($observateur);
    }

    public function tenantPour(Joueur $observateur): string {
        if($this->gouverneur === $observateur->id){
            return Carte::STATUT_MIEN;
        }
        if($this->sembleLibrePour($observateur)){
            return Carte::STATUT_LIBRE;
        }
        return $this->getGouverneurNom();
    }

    // The buildings where the player gives orders.
    public function lieuxDOrdres(int $idCamp): array {
        $lieux = array();
        foreach(array_keys(Batiment::CATALOGUE) as $batiment){
            if(Batiment::recoitDesOrdres($batiment, $idCamp) && $this->travailleA($batiment)){
                $lieux[] = $batiment;
            }
        }
        return $lieux;
    }

    // A lost factory or station still ends what it had started.
    public function travailleA(string $lieu): bool {
        return $this->nombre($lieu) > 0 || count($this->fileDe($lieu)) > 0;
    }

    // The next level is bought at the research centre, or at the academy as long as there is none.
    public function lieuDuPalier(): string {
        return $this->nombre(Batiment::CENTRE_RECHERCHE) > 0 ? Batiment::CENTRE_RECHERCHE : Batiment::ACADEMIE;
    }

    // What a building or the station has in its queue, as given by Vaisseau::enFile().
    public function fileDe(string $lieu): array {
        $lignes = array();
        foreach(Vaisseau::enFile($this->id) as $ligne){
            if(Vaisseau::CATALOGUE[$ligne['type']]['usine'] === $lieu){
                $lignes[] = $ligne;
            }
        }
        return $lignes;
    }

    // When the first thing a building works on will be ready, or null when nothing moves there.
    public function prochaineSortie(Joueur $joueur, string $batiment): ?string {
        $fins = array();
        foreach($this->fileDe($batiment) as $ligne){
            if(!$ligne['en_pause']){
                $fins[] = $ligne['fin'];
            }
        }
        $genres = array();
        if($batiment === Batiment::ACADEMIE){
            $genres[] = Commande::HEROS;
        }
        if($batiment === Batiment::CENTRE_RECHERCHE){
            $genres[] = Commande::AMELIORATION;
        }
        if($batiment === $this->lieuDuPalier()){
            $genres[] = Commande::PALIER;
        }
        $commandes = array();
        foreach($genres as $genre){
            $commandes[] = Commande::enCours($joueur, $genre, null, $this);
        }
        foreach(Perso::rolesARecruter($this, $batiment, $joueur->id_camp) as $role){
            $commandes[] = Commande::enCours($joueur, Commande::PERSO, $role, $this);
        }
        foreach(array_filter($commandes) as $commande){
            $fins[] = $commande->fin;
        }
        return count($fins) > 0 ? min($fins) : null;
    }

    public function getGouverneurNom(): string {
        if($this->gouverneur === 0){
            return 'Aucun';
        }
        return (new Joueur($this->gouverneur))->getNom();
    }

    public function nombre(string $batiment): int {
        return $this->$batiment;
    }

    public function nombreDe(array $batiments): int {
        $total = 0;
        foreach($batiments as $batiment){
            $total += $this->nombre($batiment);
        }
        return $total;
    }

    public function batimentsTotal(bool $terrain = false): int {
        return $this->nombreDe(Batiment::surLeTerrain($terrain));
    }

    public function revenuNet(): int {
        $brut = $this->revenuBrut();
        return $brut - $this->revenuBloque($brut) - $this->perteDeRevolte() - $this->revenuDetourne();
    }

    // Held by the player or by an ally: nothing hostile can be done there.
    public function estAmieDe(Joueur $joueur): bool {
        return $this->gouverneur !== 0 && ($this->gouverneur === $joueur->id || Camp::sontAllies($this->id_camp, $joueur->id_camp));
    }

    // Planets without a governor are open to all, whoever attacks them.
    public function raisonInattaquable(Joueur $joueur): ?string {
        if($this->gouverneur === 0){
            return null;
        }
        if($this->estAmieDe($joueur)){
            return Combat::PLANETE_ALLIEE;
        }
        return $joueur->raisonDEpargner(new Joueur($this->gouverneur));
    }

    public function sousBlocus(): bool {
        if($this->gouverneur === 0){
            return false;
        }
        if($this->flotte_adverse > 0){
            return true;
        }
        return count($this->assiegeants()) > 0;
    }

    // The players whose warships hold the orbit of a planet they are free to attack.
    public function assiegeants(): array {
        $assiegeants = array();
        foreach(Vaisseau::joueursArmes($this->id, $this->gouverneur) as $idJoueur){
            if($this->raisonInattaquable(new Joueur($idJoueur)) === null){
                $assiegeants[] = $idJoueur;
            }
        }
        return $assiegeants;
    }

    public function revenuBloque(int $brut): int {
        if(!$this->sousBlocus()){
            return 0;
        }
        return intdiv($brut * self::BLOCUS_REVENU_POURCENT, self::PERCENT);
    }

    public function revenuDesFermes(): int {
        $revenu = $this->nombre(Batiment::FERME) * Batiment::FERME_INCOME;
        if($this->profiteDe(Bonus::FERTILE)){
            $revenu += intdiv($revenu * Bonus::valeur(Bonus::FERTILE), self::PERCENT);
        }
        return $revenu;
    }

    public function revenuDeBase(): int {
        $revenu = self::REVENU_DE_BASE[DescriptionPlanete::taille($this->slot)];
        if($this->profiteDe(Bonus::MINES)){
            $revenu += Bonus::valeur(Bonus::MINES);
        }
        return $revenu;
    }

    // What the governor would earn here if no blockade, smuggler or pirate took a share.
    public function revenuBrut(): int {
        return $this->revenuDeBase() + $this->revenuDesFermes();
    }

    public function partContrebandier(): int {
        return intdiv($this->revenuBrut() * Heros::CONTREBANDE_POURCENT, self::PERCENT);
    }

    // All the blockade lets through, and the cost of keeping order.
    public function perteDeRevolte(): int {
        $brut = $this->revenuBrut();
        foreach(self::COUT_DE_REVOLTE as $revolte => $cout){
            if($this->perc_revolte >= $revolte){
                return $brut - $this->revenuBloque($brut) + $cout;
            }
        }
        return 0;
    }

    public function revenuDetourne(): int {
        if($this->gouverneur === 0){
            return 0;
        }
        $brut = $this->revenuBrut();
        $reste = max(0, $brut - $this->revenuBloque($brut) - $this->perteDeRevolte());
        return min($reste, Perso::contrebandiersEnnemis($this) * $this->partContrebandier() + Corruption::part($this));
    }

    // A faction leader gets everything cheaper on the planet where he stands.
    public function prixLocal(Joueur $joueur, int $prix): int {
        if($this->dirigeantPresent === null){
            $this->dirigeantPresent = Heros::archetypeSurPlanete($joueur, $this, Heros::DIRIGEANT);
        }
        if(!$this->dirigeantPresent){
            return $prix;
        }
        return intdiv($prix * (self::PERCENT - Heros::REMISE_DIRIGEANT_POURCENT), self::PERCENT);
    }

    public function nombreEnConstruction(?string $batiment = null): int {
        $query = "SELECT COUNT(*) AS nombre FROM construction WHERE id_planete=?";
        $parametres = array($this->id);
        if($batiment !== null){
            $query .= " AND batiment=?";
            array_push($parametres, $batiment);
        }
        return $this->bdd->compter($query,...$parametres);
    }

    public function constructionsEnCours(): array {
        $query = "SELECT batiment, COUNT(*) AS restants, MAX(fin) AS fin, MAX(duree) AS duree FROM construction WHERE id_planete=? GROUP BY batiment ORDER BY MAX(fin)";
        return $this->bdd->query($query,$this->id);
    }

    public function emplacementsLibres(): int {
        return $this->emplacementsPour(false);
    }

    public function emplacementsPour(bool $terrain): int {
        $enCours = 0;
        foreach(Batiment::surLeTerrain($terrain) as $batiment){
            $enCours += $this->nombreEnConstruction($batiment);
        }
        return ($terrain ? Batiment::EMPLACEMENTS_TERRAIN : $this->slot) - $this->batimentsTotal($terrain) - $enCours;
    }

    // Some buildings only stand on the planets made for them.
    public function accueille(string $batiment): bool {
        $site = Batiment::CATALOGUE[$batiment]['site'] ?? null;
        return $site === null || $site === $this->site;
    }

    // Some buildings are limited to one per planet, whatever room is left.
    public function placesPour(string $batiment): int {
        $libres = $this->emplacementsPour(Batiment::estSurLeTerrain($batiment));
        $maximum = Batiment::CATALOGUE[$batiment]['maximum'] ?? null;
        return $maximum === null ? $libres : min($libres, $maximum - $this->nombre($batiment) - $this->nombreEnConstruction($batiment));
    }

    public function construire(Joueur $joueur, string $batiment, int $nombre): ?string {
        $raison = $this->raisonPasDeConstruction($joueur, $batiment, $nombre);
        if($raison !== null){
            return $raison;
        }
        $cout = $nombre * $this->prixLocal($joueur, Batiment::CATALOGUE[$batiment]['prix']);
        if(!$joueur->payer($cout)){
            return 'Crédits insuffisants.';
        }
        if(!$this->ouvrirChantiers($joueur, $batiment, $nombre)){
            $joueur->crediter($cout);
            return "Il n'y a plus d'emplacement libre sur cette planète.";
        }
        return null;
    }

    // What keeps the player from ordering even one of them.
    public function obstacleALaConstruction(Joueur $joueur, string $batiment): ?string {
        $raison = $this->raisonPasDeConstruction($joueur, $batiment, 1);
        if($raison === null && $joueur->credits < $this->prixLocal($joueur, Batiment::CATALOGUE[$batiment]['prix'])){
            return 'Crédits insuffisants.';
        }
        return $raison;
    }

    private function raisonPasDeConstruction(Joueur $joueur, string $batiment, int $nombre): ?string {
        if(!isset(Batiment::CATALOGUE[$batiment])){
            return 'Bâtiment inconnu.';
        }
        if($this->gouverneur !== $joueur->id){
            return 'Vous ne gouvernez pas cette planète.';
        }
        if($nombre < 1){
            return 'Choisissez au moins un bâtiment.';
        }
        $palierRequis = Batiment::palierRequis($batiment);
        if($palierRequis > $joueur->palier){
            return 'Palier '.$palierRequis.' requis.';
        }
        if(!$this->accueille($batiment)){
            return 'Ce bâtiment n\'a pas sa place sur cette planète.';
        }
        if($nombre > $this->emplacementsPour(Batiment::estSurLeTerrain($batiment))){
            return "Il n'y a pas assez d'emplacements libres sur cette planète.";
        }
        if($nombre > $this->placesPour($batiment)){
            return 'Un seul exemplaire possible par planète.';
        }
        return null;
    }

    // The room is checked again by each insert: another order may have taken the last slot meanwhile.
    private function ouvrirChantiers(Joueur $joueur, string $batiment, int $nombre): bool {
        $terrain = Batiment::estSurLeTerrain($batiment);
        $voisins = Batiment::surLeTerrain($terrain);
        $limite = $terrain ? Batiment::EMPLACEMENTS_TERRAIN : $this->slot;
        $dejaBatis = implode('+', $voisins);
        $enChantier = "SELECT COUNT(*) FROM construction WHERE id_planete=? AND batiment IN (" . MyPDO::marques($voisins) . ")";
        $query = "INSERT INTO construction (id_joueur,id_planete,batiment,fin,duree) SELECT ?,id,?,?,? FROM planete WHERE id=? AND gouverneur=? AND ($dejaBatis)+($enChantier)<?";
        $duree = $this->dureeDeConstruction($batiment);
        $chantiers = array();
        for($i = 0; $i < $nombre; $i++){
            $this->bdd->query($query,$joueur->id,$batiment,Tools::nowPlus($duree),$duree,$this->id,$joueur->id,$this->id,...array_merge($voisins, array($limite)));
            if($this->bdd->lastRowCount !== 1){
                $this->annulerChantiers($chantiers);
                return false;
            }
            $chantiers[] = (int) $this->bdd->lastInsertId();
        }
        return true;
    }

    private function annulerChantiers(array $chantiers): void {
        if(count($chantiers) > 0){
            $this->bdd->query("DELETE FROM construction WHERE id IN (" . MyPDO::marques($chantiers) . ")",...$chantiers);
        }
    }

    public function dureeDeConstruction(string $batiment): int {
        return $this->dureeProduction(Batiment::CATALOGUE[$batiment]['duree']);
    }

    // How many of this building the player can order right now, for the slider.
    public function maximumConstructible(Joueur $joueur, string $batiment): int {
        if($joueur->enTuto() || Batiment::palierRequis($batiment) > $joueur->palier){
            return 0;
        }
        $payables = intdiv($joueur->credits, $this->prixLocal($joueur, Batiment::CATALOGUE[$batiment]['prix']));
        return min($this->placesPour($batiment), $payables);
    }

    public static function resoudreConstructions(Joueur $joueur): void {
        $db = MyPDO::getInstance();
        $terminees = array();
        foreach($db->query("SELECT * FROM construction WHERE id_joueur=? AND fin<=?",$joueur->id,Tools::now()) as $ligne){
            $db->query("DELETE FROM construction WHERE id=?",$ligne->id);
            if($db->lastRowCount !== 1){
                continue;
            }
            $db->query("UPDATE planete SET $ligne->batiment=$ligne->batiment+1 WHERE id=? AND gouverneur=?",$ligne->id_planete,$joueur->id);
            $terminees[$ligne->id_planete][$ligne->batiment] = ($terminees[$ligne->id_planete][$ligne->batiment] ?? 0) + 1;
        }
        foreach($terminees as $planeteId => $batiments){
            $planete = new Planete($planeteId);
            foreach($batiments as $batiment => $nombre){
                Tools::addMessage($nombre.' × '.Batiment::CATALOGUE[$batiment]['nom'].' : construction terminée sur '.$planete->nomComplet().'.');
            }
        }
    }

    public function demolir(Joueur $joueur, string $batiment): ?string {
        if(!isset(Batiment::CATALOGUE[$batiment])){
            return 'Bâtiment inconnu.';
        }
        if($this->gouverneur !== $joueur->id){
            return 'Vous ne gouvernez pas cette planète.';
        }
        $enProduction = Vaisseau::nombreEnProduction($this->id, $batiment);
        if($enProduction > 0 && $enProduction >= $this->nombre($batiment)){
            return 'Une production est en cours dans cette usine.';
        }
        $query = "UPDATE planete SET $batiment=$batiment-1 WHERE id=? AND gouverneur=? AND $batiment>0";
        $this->bdd->query($query,$this->id,$joueur->id);
        if($this->bdd->lastRowCount !== 1){
            return 'Aucun bâtiment de ce type à démolir.';
        }
        $joueur->crediter(Batiment::remboursement($batiment));
        return null;
    }

    // Returns false when none of them was left.
    public function perdreUnBatiment(string $batiment): bool {
        $this->bdd->query("UPDATE planete SET $batiment=$batiment-1 WHERE id=? AND $batiment>0",$this->id);
        return $this->bdd->lastRowCount === 1;
    }

    // An academy trains the roles of the camp, some places offer theirs to any camp.
    private function recrute(string $role, int $idCamp): bool {
        $lieu = Perso::ROLES[$role]['lieu'] ?? null;
        if($lieu !== null && $this->nombre($lieu) > 0){
            return true;
        }
        return $this->nombre(Batiment::ACADEMIE) > 0 && Perso::recrutable($role, $idCamp);
    }

    public function recruter(Joueur $joueur, string $role, string $heros): ?string {
        if(!isset(Perso::ROLES[$role])){
            return 'Rôle inconnu.';
        }
        if($this->gouverneur !== $joueur->id){
            return 'Vous ne gouvernez pas cette planète.';
        }
        if(!$this->recrute($role, $joueur->id_camp)){
            return 'Ce rôle ne se recrute pas sur cette planète.';
        }
        if($role === Perso::ROLE_HEROS && !in_array($heros, Heros::aRecruter($joueur), true)){
            return 'Ce héros n\'est pas disponible.';
        }
        $enCours = $role === Perso::ROLE_HEROS ? Commande::enCours($joueur, Commande::HEROS, $heros) : Commande::enCours($joueur, Commande::PERSO, $role, $this);
        if($enCours !== null){
            return Commande::DEJA_EN_COURS;
        }
        if(!$joueur->payer($this->prixLocal($joueur, $joueur->prixRole($role)))){
            return 'Crédits insuffisants.';
        }
        if($role === Perso::ROLE_HEROS){
            Commande::lancer($joueur, $this, Commande::HEROS, $heros, Heros::CATALOGUE[$heros]['nom']);
            return null;
        }
        Commande::lancer($joueur, $this, Commande::PERSO, $role, Perso::ROLES[$role]['nom']);
        return null;
    }

    public function gouverner(Joueur $joueur): bool {
        $query = "UPDATE planete SET gouverneur=?, id_camp=?, revolte_maj=?, defense_maj=? WHERE id=? AND gouverneur=0 AND id_camp IS NULL AND pnj_endurance IS NULL AND detruite=0";
        $this->bdd->query($query,$joueur->id,$joueur->id_camp,Tools::now(),Tools::now(),$this->id);
        if($this->bdd->lastRowCount !== 1){
            return false;
        }
        $this->chasserLeCorrupteur($joueur);
        return true;
    }

    // Nobody corrupts a planet he governs himself.
    private function chasserLeCorrupteur(Joueur $nouveauGouverneur): void {
        if($this->corrupteur === $nouveauGouverneur->id){
            Corruption::lever($this);
        }
    }

    // A stealth raid takes the ground while the former owner still holds the orbit: his fleet becomes a blockade.
    public function capturer(Joueur $joueur, int $troupes, int $tirees, bool $raid): bool {
        $blocus = array(0, null, null);
        if($raid && $this->flotte_ia > 0){
            $blocus = array($this->flotte_ia, $this->id_camp, Tools::now());
        }
        $orbiteLibre = $raid ? "" : " AND bouclier=0 AND canon=0 AND flotte_ia=0";
        $query = "UPDATE planete
            SET nom=COALESCE(nom_origine, nom), nom_origine=NULL, gouverneur=?, id_camp=?, troupes=?, garnison_tirees=?, bouclier=0, canon=0, perc_revolte=?, revolte_maj=?,
            defense_maj=?, flotte_adverse=?, camp_adverse=?, blocus_source=NULL, blocus_debut=?, " . Batiment::sqlRases() . ", flotte_ia=0, occupee=1, soulevee=0
            WHERE id=? AND gouverneur=?" . $orbiteLibre . " AND pnj_endurance IS NULL AND nb_bouclier_planetaire=0";
        $occupation = array($joueur->id, $joueur->id_camp, $troupes, $tirees, $this->revolteALaCapture(), Tools::now(), Tools::now());
        $this->bdd->query($query,...$occupation,...$blocus,...array($this->id, $this->gouverneur));
        if($this->bdd->lastRowCount !== 1){
            return false;
        }
        $this->chasserLeCorrupteur($joueur);
        $this->abandonnerLesChantiers();
        Victoire::siCampChasse($this->id_camp, $joueur->id_camp);
        QuartierRebelle::tomberAvec($this, $joueur->id_camp);
        return true;
    }

    // Civilians bombed before the landing remember it.
    public function revolteALaCapture(): int {
        return $this->gouverneur === 0 ? max(self::CAPTURE_REVOLTE, $this->perc_revolte) : self::CAPTURE_REVOLTE;
    }

    // One salvo per hour: only the page that dates it fires.
    public function noterUneFrappe(): bool {
        $query = "UPDATE planete SET frappe_maj=? WHERE id=? AND frappe_maj <=> ?";
        $this->bdd->query($query,Tools::now(),$this->id,$this->frappe_maj);
        return $this->bdd->lastRowCount === 1;
    }

    public function subirUneFrappe(array $batiments, int $troupes, int $revolte): void {
        foreach($batiments as $batiment => $nombre){
            $this->bdd->query("UPDATE planete SET $batiment=GREATEST($batiment-?, 0) WHERE id=?",$nombre,$this->id);
        }
        $query = "UPDATE planete SET troupes=GREATEST(troupes-?, 0), perc_revolte=LEAST(perc_revolte+?, ?), defense_maj=COALESCE(defense_maj, ?) WHERE id=?";
        $this->bdd->query($query,$troupes,$revolte,self::MAX_REVOLTE,Tools::now(),$this->id);
    }

    public function attiser(int $points): void {
        $this->bdd->query("UPDATE planete SET perc_revolte=LEAST(perc_revolte+?, ?) WHERE id=?",$points,self::MAX_REVOLTE,$this->id);
    }

    public function apaiser(int $points): void {
        $query = "UPDATE planete SET perc_revolte=GREATEST(perc_revolte-?,0) WHERE id=?";
        $this->bdd->query($query,$points,$this->id);
        $this->bdd->query("UPDATE planete SET occupee=0 WHERE id=? AND occupee=1 AND perc_revolte=0",$this->id);
        if($this->bdd->lastRowCount === 1){
            Tools::addMessage($this->nomComplet().' est désormais pleinement acquise.');
        }
    }

    public function secondesVers(Planete $autre): int {
        return self::secondesEntre($this->x, $this->y, $autre->x, $autre->y);
    }

    public static function secondesEntre(int $x, int $y, int $autreX, int $autreY): int {
        $distance = min(self::DIAMETRE_ORBITES, hypot($x - $autreX, $y - $autreY));
        return self::TRAJET_LOCAL_MINIMUM_SECONDES + (int) round($distance * (self::TRAJET_LOCAL_MAXIMUM_SECONDES - self::TRAJET_LOCAL_MINIMUM_SECONDES) / self::DIAMETRE_ORBITES);
    }

    public function peutEtreRenommee(Joueur $joueur): bool {
        return $this->raisonNonRenommable($joueur) === null;
    }

    public function raisonNonRenommable(Joueur $joueur): ?string {
        if($this->gouverneur !== $joueur->id){
            return 'Il faut gouverner la planète pour la renommer.';
        }
        if($this->occupee){
            return 'La planète doit être pleinement acquise : apaisez sa révolte jusqu\'à 0'.ESPACE_INSECABLE.'% avec un diplomate.';
        }
        if($this->perc_revolte > 0){
            return 'La révolte doit être à 0'.ESPACE_INSECABLE.'% pour renommer la planète.';
        }
        if(Perso::gouverneurDe($joueur, $this) === null){
            return 'Il faut affecter un gouverneur à la planète pour la renommer.';
        }
        return null;
    }

    public function renommer(Joueur $joueur, string $nom): ?string {
        $nom = trim($nom);
        if($nom === '' || mb_strlen($nom) > self::NOM_LONGUEUR_MAX){
            return 'Le nom de la planète doit faire entre 1 et '.self::NOM_LONGUEUR_MAX.' caractères.';
        }
        if(!Moderation::estAccepte($nom)){
            return Moderation::MESSAGE_REFUSE;
        }
        $raison = $this->raisonNonRenommable($joueur);
        if($raison !== null){
            return $raison;
        }
        $this->bdd->query("UPDATE planete SET nom_origine=COALESCE(nom_origine, nom), nom=? WHERE id=? AND gouverneur=?",$nom,$this->id,$joueur->id);
        return null;
    }

    public static function numeroTextureDe(int $id): int {
        return $id % self::TEXTURES + 1;
    }

    public static function cheminTextureDe(int $id, bool $detruite): string {
        if($detruite){
            return self::TEXTURE_DETRUITE;
        }
        return self::DOSSIER_TEXTURES.'/'.self::numeroTextureDe($id).'.jpg';
    }

    // The small globe of the galaxy, made from the same texture by tools/generer-mini-planetes.py.
    public static function cheminMiniatureDe(int $id, bool $detruite): string {
        if($detruite){
            return self::MINIATURE_DETRUITE;
        }
        return self::DOSSIER_MINIATURES.'/'.self::numeroTextureDe($id).'.webp';
    }

    // What the ground of the planet looks like, from the colours of its picture.
    public function sol(): string {
        $texture = self::numeroTextureDe($this->id);
        foreach(self::TEXTURES_PAR_SOL as $sol => $textures){
            if(in_array($texture, $textures, true)){
                return $sol;
            }
        }
        return self::SOL_GLACE;
    }

    public function cheminTexture(): string {
        return self::cheminTextureDe($this->id, $this->detruite);
    }

    // The troops that hold the planet for its governor.
    public function garnison(): int {
        $marques = MyPDO::marques(Vaisseau::AU_SOL);
        $query = "SELECT COUNT(*) AS nombre FROM vaisseau WHERE id_joueur=? AND id_planete=? AND arrivee IS NULL AND type IN ($marques)";
        return $this->troupes + $this->bdd->compter($query,$this->gouverneur,$this->id,...Vaisseau::AU_SOL);
    }

    // A loyal people, or a diplomat of the governor on the ground.
    public function revolteFigee(): bool {
        if($this->profiteDe(Bonus::LOYAUTE)){
            return true;
        }
        return count(Perso::surLaPlanete(new Joueur($this->gouverneur), $this, Perso::ROLE_DIPLOMATE)) > 0;
    }

    public function estTenue(): bool {
        return $this->garnison() > 0 || $this->revolteFigee();
    }

    // Troops keep the revolt from going too far, and slowly bring back what went over.
    private function revolteApres(int $points): int {
        if($this->revolteFigee()){
            return $this->perc_revolte;
        }
        if($this->garnison() === 0){
            return min($this->perc_revolte + $points, self::MAX_REVOLTE);
        }
        if($this->perc_revolte > self::REVOLTE_TENUE){
            return max($this->perc_revolte - $points, self::REVOLTE_TENUE);
        }
        return min($this->perc_revolte + $points, self::REVOLTE_TENUE);
    }

    public function redevenirNeutre(): void {
        $query = "UPDATE planete
            SET nom=COALESCE(nom_origine, nom), nom_origine=NULL, gouverneur=0, id_camp=NULL, perc_revolte=?, revolte_maj=NULL, soulevee=0, bouclier=0, canon=0,
            troupes=0, garnison_tirees=0, flotte_ia=0, occupee=0, defense_maj=?, flotte_adverse=0, camp_adverse=NULL, blocus_source=NULL, blocus_debut=NULL,
            " . Batiment::sqlRases() . ", pnj_endurance=?
            WHERE id=?";
        $pnj = null;
        if(random_int(1, self::PERCENT) <= self::GOUVERNEUR_NEUTRE_POURCENT){
            $pnj = random_int(1, self::GOUVERNEUR_ETOILES_MAX);
        }
        $this->bdd->query($query,rand(0,self::INITIAL_REVOLTE_MAX),Tools::now(),$pnj,$this->id);
        $this->oublierLeGouverneur();
    }

    public function reprendreParIa(int $idCamp, int $troupes, int $chasseurs): void {
        $query = "UPDATE planete
            SET nom=COALESCE(nom_origine, nom), nom_origine=NULL, gouverneur=0, id_camp=?, perc_revolte=0, revolte_maj=NULL, soulevee=0, bouclier=0, canon=0,
            troupes=?, garnison_tirees=0, flotte_ia=?, occupee=0, defense_maj=?, flotte_adverse=0, camp_adverse=NULL, blocus_source=NULL, blocus_debut=NULL,
            " . Batiment::sqlRases() . "
            WHERE id=?";
        $this->bdd->query($query,$idCamp,$troupes,$chasseurs,Tools::now(),$this->id);
        $this->oublierLeGouverneur();
        Victoire::siCampChasse($this->id_camp, $idCamp);
        QuartierRebelle::tomberAvec($this, $idCamp);
    }

    private function abandonnerLesChantiers(): void {
        $this->bdd->query("DELETE FROM production WHERE id_planete=?",$this->id);
        $this->bdd->query("DELETE FROM construction WHERE id_planete=?",$this->id);
        Commande::perdreCellesDe($this);
    }

    private function oublierLeGouverneur(): void {
        if($this->corruption !== null){
            Corruption::lever($this);
        }
        $this->abandonnerLesChantiers();
    }

    // Nothing is left but rocks: no owner, no works, nobody.
    public function detruire(): void {
        $query = "UPDATE planete
            SET detruite=1, gouverneur=0, id_camp=NULL, camp_origine=NULL, perc_revolte=0, revolte_maj=NULL, soulevee=0, bouclier=0, canon=0, troupes=0, flotte_ia=0,
            occupee=0, defense_maj=NULL, reparation_defense_fin=NULL, flotte_adverse=0, camp_adverse=NULL, blocus_source=NULL, blocus_debut=NULL,
            pnj_endurance=NULL, habitants=0, habitants_camp=NULL, bonus=NULL, site=NULL, zone=?, " . Batiment::sqlRases() . "
            WHERE id=?";
        $this->bdd->query($query,Bataille::ZONE_ASTEROIDES,$this->id);
        $this->oublierLeGouverneur();
    }

    public function annoncerBlocus(string $par, int $idCamp): void {
        $texte = $this->nomComplet().' est sous blocus de '.$par.' : plus aucune unité produite, revenu à '.(self::PERCENT - self::BLOCUS_REVENU_POURCENT).ESPACE_INSECABLE.'%.';
        Tools::addInfoPour($this->gouverneur, 'Planète sous blocus', $texte, self::ILLUSTRATION_BLOCUS, $idCamp, idPlanete: $this->id);
    }

    public function dureeProduction(int $duree): int {
        $duree = dureeDuJeu($duree);
        if($this->profiteDe(Bonus::CADENCE)){
            $duree = Bonus::reduire(Bonus::CADENCE, $duree);
        }
        if($this->occupee){
            return intdiv($duree * (self::PERCENT + self::MALUS_OCCUPATION_POURCENT), self::PERCENT);
        }
        return $duree;
    }

    // Nothing changes on a planet at war before the outcome of the battle.
    public function updateRevolte(): void {
        if($this->gouverneur === 0 || Affrontement::enCoursSur($this->id)){
            return;
        }
        if($this->revolte_maj === null){
            $query = "UPDATE planete SET revolte_maj=? WHERE id=? AND revolte_maj IS NULL";
            $this->bdd->query($query,Tools::now(),$this->id);
            return;
        }
        $depuis = strtotime($this->revolte_maj);
        $points = intdiv(time() - $depuis, self::REVOLTE_SECONDES_PAR_POINT);
        if($points < 1){
            return;
        }
        $tenue = $this->estTenue();
        $revolte = $this->revolteApres($points);
        $soulevee = !$tenue && $revolte > self::REVOLTE_TENUE;
        $nouvelleMaj = Tools::formatDate($depuis + $points * self::REVOLTE_SECONDES_PAR_POINT);
        $query = "UPDATE planete SET perc_revolte=?, soulevee=?, revolte_maj=? WHERE id=? AND revolte_maj=?";
        $this->bdd->query($query,$revolte,(int) $soulevee,$nouvelleMaj,$this->id,$this->revolte_maj);
        if($this->bdd->lastRowCount !== 1 || $tenue){
            return;
        }
        $derniere = count(self::coloniesDe($this->gouverneur)) === 1;
        if($revolte < self::REVOLTE_PIRATE || $derniere){
            $this->annoncerSoulevement($soulevee);
            return;
        }
        $this->passerAuxPirates();
    }

    private function passerAuxPirates(): void {
        $texte = $this->nomComplet().' passe aux Pirates : '.self::REVOLTE_PIRATE.ESPACE_INSECABLE.'% de révolte, ni troupes ni diplomate.';
        Tools::addInfo('Une planète vous échappe', $texte, self::ILLUSTRATION_ECHAPPE, $this->id_camp, idPlanete: $this->id);
        $this->reprendreParIa(Camp::PIRATES, self::troupesDeBase($this->slot), 0);
    }

    private function annoncerSoulevement(bool $soulevee): void {
        if(!$soulevee || $this->soulevee){
            return;
        }
        $texte = $this->nomComplet().' se soulève : ni troupes ni diplomate sur place.';
        Tools::addInfo('Soulèvement', $texte, self::ILLUSTRATION_REVOLTE, $this->id_camp, idPlanete: $this->id);
    }

    // Same as nomPour(), without the link nor the camp.
    public function nomSimplePour(Joueur $joueur): string {
        return $this->systeme->estConnuDe($joueur->id) ? $this->nomComplet() : 'secteur inconnu';
    }

    // The destination of a trip stays unknown as long as its system is not discovered.
    public function nomPour(Joueur $joueur): string {
        return $this->systeme->estConnuDe($joueur->id) ? $this->getNom() : 'un secteur inconnu';
    }

    public function getNom(): string {
        $observateur = Joueur::observateur();
        $camp = $observateur === null ? $this->id_camp : $this->campPour($observateur);
        return Vue::nomAvecCamp(Page::planete($this->id), 'nomPlanete', $this->nom, $camp).' ('.Lieu::lien(Page::systemeSurLaCarte($this->id_systeme), $this->nomDuSysteme()).')';
    }

    public function nomComplet(): string {
        return $this->nom.' ('.$this->nomDuSysteme().')';
    }

    public function nomDuSysteme(): string {
        return Lieu::PREFIXE_SYSTEME.$this->systeme->nom;
    }

}
