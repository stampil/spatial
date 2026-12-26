<?php

class Perso {

    const MAX_STARS = 5;
    // Alive, free and off any ship; the last value is the time of the game.
    const A_TERRE = "embarque=0 AND arrivee IS NULL AND fin_mort IS NULL AND (fin_prison IS NULL OR fin_prison<=?)";
    const DEMIS_PAR_ETOILE = 2;
    const NB_CARACTERISTIQUES = 3;
    const POINTS_REPARTIS = 10;
    const DIPLOMATIE_SECONDS = 120;
    const ACTION_CONQUETE = 1;
    const ACTION_APAISER = 2;
    const ACTION_SABOTAGE_BOUCLIER = 3;
    const ACTION_ASSASSINAT = 4;
    const ACTION_ASSASSINAT_GOUVERNEUR = 5;
    const ACTION_SABOTAGE = 6;
    const ACTION_CAPTURE = 7;
    const ACTION_CORRUPTION = 9;
    const ACTION_GUERISON = 10;
    const ACTION_VOL = 11;
    const ACTION_RECONNAISSANCE = 12;
    const ACTION_SAUVETAGE = 13;
    const ACTION_SOULEVEMENT = 14;
    const ACTION_DIVERSION = 15;
    const ACTION_EMBARQUER = 'embarquer';
    const ACTION_MONTER_A_BORD = 'monter';
    const ACTION_DESCENDRE = 'descendre';
    const MISSION_SECONDS = self::DIPLOMATIE_SECONDS;
    // A perso with no star in the skill still finishes, as slowly as a single half-star allows.
    const DEMI_ETOILES_MINIMUM = 1;
    const RECIT_ASSASSINAT = 'assassinat';
    const RECIT_SABOTAGE = 'sabotage';
    const RECIT_TRAQUE = 'traque';
    const RECIT_CORRUPTION = 'corruption';
    const RECIT_ENQUETE = 'enquete';
    const RECIT_INFILTRATION = 'infiltration';
    const RECIT_SAUVETAGE = 'sauvetage';
    const RECIT_SOULEVEMENT = 'soulevement';
    const RECIT_DIVERSION = 'diversion';
    const RECITS_MISSION = array(
        self::ACTION_CORRUPTION => self::RECIT_CORRUPTION,
        self::ACTION_GUERISON => self::RECIT_ENQUETE,
        self::ACTION_ASSASSINAT => self::RECIT_ASSASSINAT,
        self::ACTION_ASSASSINAT_GOUVERNEUR => self::RECIT_ASSASSINAT,
        self::ACTION_SABOTAGE => self::RECIT_SABOTAGE,
        self::ACTION_SABOTAGE_BOUCLIER => self::RECIT_SABOTAGE,
        self::ACTION_CAPTURE => self::RECIT_TRAQUE,
        self::ACTION_VOL => self::RECIT_INFILTRATION,
        self::ACTION_RECONNAISSANCE => self::RECIT_INFILTRATION,
        self::ACTION_SAUVETAGE => self::RECIT_SAUVETAGE,
        self::ACTION_SOULEVEMENT => self::RECIT_SOULEVEMENT,
        self::ACTION_DIVERSION => self::RECIT_DIVERSION,
    );
    const LIBELLES_FIN_ACTION = array(
        self::ACTION_CORRUPTION => 'Fin de la corruption',
        self::ACTION_GUERISON => 'Fin de l\'enquête',
        self::ACTION_CONQUETE => 'Fin de la diplomatie',
        self::ACTION_APAISER => 'Fin de la diplomatie',
        self::ACTION_SABOTAGE_BOUCLIER => 'Fin du sabotage du bouclier',
        self::ACTION_ASSASSINAT => 'Fin de l\'assassinat',
        self::ACTION_ASSASSINAT_GOUVERNEUR => 'Fin de l\'assassinat',
        self::ACTION_SABOTAGE => 'Fin du sabotage',
        self::ACTION_CAPTURE => 'Fin de la traque',
        self::ACTION_VOL => 'Fin du vol',
        self::ACTION_RECONNAISSANCE => 'Fin de la reconnaissance',
        self::ACTION_SAUVETAGE => 'Fin du sauvetage',
        self::ACTION_SOULEVEMENT => 'Fin de l\'agitation',
        self::ACTION_DIVERSION => 'Fin de la diversion',
    );
    const SABOTAGE_BOUCLIER_SECONDS = 3600;
    const SABOTAGE_BOUCLIER_MALUS_POURCENT = 30;
    const SABOTAGE_BOUCLIER_PART_POURCENT = 10;
    const SABOTAGE_BOUCLIER_MINIMUM = 1;
    const MAX_PERCENT = 100;
    const PRISON_SHARE_PERCENT = 75;
    const LOYAUTE_MAX = 100;
    const LOYAUTE_MIN_D_UNE_RECRUE = 90;
    const LOYAUTE_PERDUE_EN_PRISON = 10;
    const ILLUSTRATION_TRAHISON = self::ILLUSTRATION_CAPTURE;
    const PRISON_SECONDS = 24 * 3600;
    const EVASION_ESSAI_SECONDES = 3600;
    const EVASION_BASE_POURCENT = 1;
    const EVASION_POURCENT_PAR_ETOILE = 1;
    const RESPAWN_SECONDS = 1800;
    const APAISEMENT_MAX = 20;
    const SOULEVEMENT_SECONDS = 3600;
    // Among a free people, half listens to the other side.
    const OPPOSITION_D_UN_PEUPLE_LIBRE = 50;
    const SCORE_PAR_DEMI_ETOILE = 10;
    const ROLE_DIPLOMATE = 'diplomate';
    const ROLE_GOUVERNEUR = 'gouverneur';
    const ANCRE = 'perso-';
    const ANCRE_ROLE = 'role-';
    const ROLE_HEROS = 'heros';
    const ROLE_ASSASSIN = 'assassin';
    const ROLE_SABOTEUR = 'saboteur';
    const ROLE_INFILTRATEUR = 'infiltrateur';
    const ROLE_CHASSEUR = 'chasseur_primes';
    const ROLE_CONTREBANDIER = 'contrebandier';
    const ROLE_CORRUPTEUR = 'corrupteur';
    const ROLE_COMMANDANT_FLOTTE = 'commandant_flotte';
    const ROLE_COMMANDANT_TERRAIN = 'commandant_terrain';
    const ROLES_A_BORD = array(self::ROLE_HEROS, self::ROLE_COMMANDANT_FLOTTE, self::ROLE_COMMANDANT_TERRAIN);
    const COMMANDANT_VIE_POURCENT = 25;
    const CAMPS_CHASSEURS = array(Camp::EMPIRE, Camp::PIRATES);
    const ILLUSTRATION_CAPTURE = 'evenement-capture';
    const ROLE_JOUEUR = 'joueur';
    const JOUEUR = array('nom' => 'Joueur', 'icone' => Icone::HEROS, 'visuel' => self::ROLE_DIPLOMATE, 'titre' => 'Amiral de flotte');
    const POLYVALENTS = array(self::ROLE_JOUEUR, self::ROLE_HEROS);
    // Trained to move unseen, whatever their stars.
    const AGENTS = array(self::ROLE_ASSASSIN, self::ROLE_SABOTEUR, self::ROLE_INFILTRATEUR, self::ROLE_CHASSEUR, self::ROLE_CORRUPTEUR);
    const ILLUSTRATION_SABOTAGE = 'evenement-sabotage';
    const ILLUSTRATION_SABOTAGE_CANON = 'evenement-sabotage-canon';
    const ROLES = array(
        self::ROLE_DIPLOMATE => array('nom' => 'Diplomate', 'icone' => Icone::DIPLOMATIE, 'prix' => 100),
        self::ROLE_GOUVERNEUR => array('nom' => 'Gouverneur', 'icone' => Icone::PLANETES, 'prix' => 100, 'effet' => 'Permet de renommer la planète où il est affecté'),
        self::ROLE_HEROS => array('nom' => 'Héros', 'icone' => Icone::HEROS, 'prix' => 300),
        self::ROLE_ASSASSIN => array('nom' => 'Assassin', 'icone' => Icone::ASSASSIN, 'prix' => 200),
        self::ROLE_SABOTEUR => array('nom' => 'Saboteur', 'icone' => Icone::SABOTER, 'prix' => 150),
        self::ROLE_INFILTRATEUR => array('nom' => 'Infiltrateur', 'icone' => Icone::VOLER, 'prix' => 150, 'camps' => Technologie::CAMPS_VOLEURS),
        self::ROLE_CHASSEUR => array('nom' => 'Chasseur de primes', 'icone' => Icone::CAPTURER, 'prix' => 200, 'camps' => self::CAMPS_CHASSEURS, 'lieu' => Batiment::PALAIS),
        self::ROLE_CONTREBANDIER => array('nom' => 'Contrebandier', 'icone' => Icone::CONTREBANDIER, 'prix' => 200, 'camps' => array(), 'lieu' => Batiment::CANTINA, 'effet' => Heros::ARCHETYPES[Heros::CONTREBANDIER]['effet']),
        self::ROLE_CORRUPTEUR => array('nom' => 'Corrupteur', 'icone' => Icone::CORROMPRE, 'prix' => 200, 'camps' => array(Camp::PIRATES)),
        self::ROLE_COMMANDANT_FLOTTE => array('nom' => 'Commandant de flotte', 'icone' => Icone::FLOTTE, 'prix' => 250, 'effet' => '+'.self::COMMANDANT_VIE_POURCENT.ESPACE_INSECABLE.'% de vie aux vaisseaux qu\'il accompagne'),
        self::ROLE_COMMANDANT_TERRAIN => array('nom' => 'Commandant de terrain', 'icone' => Icone::TROUPE, 'prix' => 250, 'effet' => '+'.self::COMMANDANT_VIE_POURCENT.ESPACE_INSECABLE.'% de vie aux troupes qu\'il accompagne'),
    );
    const PRENOMS = array('Aldric', 'Maëlle', 'Soren', 'Ysolde', 'Corentin', 'Naëlle', 'Matthias', 'Liora', 'Evander', 'Thaïs', 'Kaelen', 'Ondine',
        'Raphaël', 'Isaure', 'Dorian', 'Mirelle', 'Tancrède', 'Séléné', 'Lazare', 'Anouk', 'Baptiste', 'Cassia', 'Gaspard', 'Elowen',
        'Ivar', 'Marguerite', 'Octave', 'Nolwenn', 'Valentin', 'Zoé', 'Hector', 'Calista', 'Orlan', 'Perrine', 'Silas', 'Tiphaine');
    const NOMS = array('Valcourt', 'Marenne', 'Dorsay', 'Kestrel', 'Blanchefort', 'Orsini', 'Vasseur', 'Delorme', 'Thorne', 'Quenet', 'Ravel', 'Montclar',
        'Sauvageot', 'Lemaire', 'Ashgrove', 'Varga', 'Beaulieu', 'Okafor', 'Reyes', 'Lindqvist', 'Petrov', 'Haddad', 'Castellane', 'Morvan',
        'Aubrac', 'Delacroix-Ney', 'Faucheux', 'Grimaldi', 'Hallewyn', 'Ibarra', 'Jourdan', 'Kovacs', 'Lacombe', 'Maillard', 'Nerval', 'Tavernier');
    const ETAT_MORT = 'mort';
    const ETAT_PRISON = 'prison';
    const ETAT_VOYAGE = 'voyage';
    const ETAT_EMBARQUE = 'embarque';
    const ETAT_MISSION = 'mission';
    const ETAT_POSTE = 'poste';
    const ETAT_LIBRE = 'libre';
    const ETATS = array(
        self::ETAT_MORT => array('libelle' => 'Tué', 'variante' => Vue::PASTILLE_ALERTE),
        self::ETAT_PRISON => array('libelle' => 'Emprisonné', 'variante' => Vue::PASTILLE_ALERTE),
        self::ETAT_VOYAGE => array('libelle' => 'En voyage', 'variante' => ''),
        self::ETAT_EMBARQUE => array('libelle' => 'Embarqué', 'variante' => ''),
        self::ETAT_MISSION => array('libelle' => 'En mission', 'variante' => ''),
        self::ETAT_POSTE => array('libelle' => 'En poste', 'variante' => ''),
        self::ETAT_LIBRE => array('libelle' => 'Libre', 'variante' => Vue::PASTILLE_OK),
    );
    const CARACTERISTIQUE_FORCE = 'FO';
    const CARACTERISTIQUE_DIPLOMATIE = 'diplomatie';
    const HEROS_SUCCESS_PER_STAR_PERCENT = 5;

    private MyPDO $bdd;   
    
    public string $creato;  
    public int $id;
    public string $nom;
    public ?Planete $sur_planete = null; 
    public ?Systeme $sur_systeme = null;
    // The planet he governs, as long as he stands there.
    public ?int $poste;
    public Joueur $joueur;
    public int $PV;
    public int $FO;
    public int $diplomatie;
    public ?string $fin_diplomatie;
    public ?string $fin_prison;
    public ?string $fin_peine;
    public ?string $fin_mort;
    public ?int $action_diplomatie;
    public bool $diplomatie_reussie;
    public bool $repere;
    public bool $trahison;
    public int $loyaute;
    public ?Perso $leurre = null;
    public ?int $mission_cible;
    public ?string $mission_objet;
    public string $role;
    public ?string $heros;
    public bool $embarque;
    public ?int $id_vaisseau;
    public ?int $id_destination;
    public ?string $arrivee;

    

    

    
    public static function demiEtoilesAleatoires(): array {
        $demisParCaracteristique = self::MAX_STARS * self::DEMIS_PAR_ETOILE;
        $places = range(0, self::NB_CARACTERISTIQUES * $demisParCaracteristique - 1);
        shuffle($places);
        $demiEtoiles = array_fill(0, self::NB_CARACTERISTIQUES, 0);
        foreach(array_slice($places, 0, self::POINTS_REPARTIS * self::DEMIS_PAR_ETOILE) as $place){
            $demiEtoiles[intdiv($place, $demisParCaracteristique)]++;
        }
        return $demiEtoiles;
    }

    public static function etoilesTexte(int $demiEtoiles): string {
        return $demiEtoiles % self::DEMIS_PAR_ETOILE === 0 ? (string) intdiv($demiEtoiles, self::DEMIS_PAR_ETOILE) : number_format($demiEtoiles / self::DEMIS_PAR_ETOILE, 1, ',', '');
    }

    public static function create(Joueur $Joueur): int {
        $query = "INSERT INTO perso (id_joueur,nom,role,PV,FO,diplomatie,sur_planete,creato) VALUES(?,?,?,?,?,?,?,now()) ";
        MyPDO::getInstance()->query($query,...array_merge(array($Joueur->id,$Joueur->nom,self::ROLE_JOUEUR),self::demiEtoilesAleatoires(),array(0)));

        $id_perso =  MyPDO::getInstance()->lastInsertId();
        
        return $id_perso;
    }
    
   
    

        
    public static function recruter(Joueur $Joueur, Planete $Planete, string $role): int {
        return self::engager($Joueur, $Planete, $role, null, self::nomAleatoire($Joueur), self::demiEtoilesAleatoires());
    }

    public static function recruterHeros(Joueur $Joueur, Planete $Planete, string $heros): int {
        return self::engager($Joueur, $Planete, self::ROLE_HEROS, $heros, Heros::CATALOGUE[$heros]['nom'], array_values(Heros::infos($heros)['etoiles']));
    }

    private static function engager(Joueur $Joueur, Planete $Planete, string $role, ?string $heros, string $nom, array $demiEtoiles): int {
        $loyaute = $heros === null ? self::loyauteAleatoire() : self::LOYAUTE_MAX;
        $query = "INSERT INTO perso (id_joueur,nom,role,heros,PV,FO,diplomatie,sur_planete,loyaute,creato) VALUES(?,?,?,?,?,?,?,?,?,now()) ";
        MyPDO::getInstance()->query($query,...array_merge(array($Joueur->id,$nom,$role,$heros),$demiEtoiles,array($Planete->id,$loyaute)));
        return MyPDO::getInstance()->lastInsertId();
    }

    private static function nomAleatoire(Joueur $Joueur): string {
        $pris = array($Joueur->nom);
        foreach(self::liste($Joueur) as $ligne){
            array_push($pris, $ligne->nom);
        }
        do{
            $nom = self::PRENOMS[random_int(0, count(self::PRENOMS) - 1)].' '.self::NOMS[random_int(0, count(self::NOMS) - 1)];
        }while(in_array($nom, $pris, true));
        return $nom;
    }

    public static function liste(Joueur $Joueur): array {
        $query = "SELECT *
                FROM perso where id_joueur=? ";
        $ret = MyPDO::getInstance()->query($query,$Joueur->id);
        return $ret;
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

    public function load(int $id): void {
        $lignes = $this->bdd->query("SELECT * FROM perso WHERE id=?",$id);
        if(empty($lignes)){
            throw new UnexpectedValueException("Ce perso n'existe pas");
        }
        $ligne = $lignes[0];
        if($ligne->sur_planete){
            $this->sur_planete = new Planete($ligne->sur_planete);
            $this->sur_systeme = new Systeme($this->sur_planete->id_systeme);
        }
        $this->joueur = new Joueur($ligne->id_joueur);
        $this->id = $ligne->id;
        $this->nom = $ligne->nom;
        $this->role = $ligne->role;
        $this->heros = $ligne->heros;
        $this->PV = $ligne->PV;
        $this->FO = $ligne->FO;
        $this->diplomatie = $ligne->diplomatie;
        $this->creato = $ligne->creato;
        $this->fin_prison = $ligne->fin_prison;
        $this->fin_peine = $ligne->fin_peine;
        $this->fin_mort = $ligne->fin_mort;
        $this->loyaute = $ligne->loyaute;
        $this->poste = $ligne->poste;
        $this->chargerSaMission($ligne);
        $this->chargerSonVoyage($ligne);
    }

    private function chargerSaMission(object $ligne): void {
        $this->action_diplomatie = $ligne->action_diplomatie;
        $this->fin_diplomatie = $ligne->fin_diplomatie;
        $this->diplomatie_reussie = (bool) $ligne->diplomatie_reussie;
        $this->repere = (bool) $ligne->repere;
        $this->trahison = (bool) $ligne->trahison;
        $this->mission_cible = $ligne->mission_cible;
        $this->mission_objet = $ligne->mission_objet;
    }

    private function chargerSonVoyage(object $ligne): void {
        $this->embarque = (bool) $ligne->embarque;
        $this->id_vaisseau = $ligne->id_vaisseau;
        $this->id_destination = $ligne->id_destination;
        $this->arrivee = $ligne->arrivee;
    }
    
    public function goToPlanete(Planete $planete): void {
        $query = "UPDATE perso set sur_planete=? WHERE id=?";
        $this->bdd->query($query,$planete->id,$this->id);
    }
    
    public function getRole(): string {
        if($this->heros !== null){
            return Heros::infos($this->heros)['nom'];
        }
        return $this->infosRole()['nom'];
    }

    public function infosRole(): array {
        if($this->role === self::ROLE_JOUEUR){
            return self::JOUEUR;
        }
        return self::ROLES[$this->role];
    }

    public function visuel(): string {
        if($this->heros !== null){
            return Heros::portrait($this->heros);
        }
        return Vue::visuel(Heros::DOSSIER_PORTRAITS, $this->cleDuPortrait(), $this->infosRole()['icone']);
    }

    private function cleDuPortrait(): string {
        if($this->heros !== null){
            return $this->heros;
        }
        return $this->role === self::ROLE_JOUEUR ? self::JOUEUR['visuel'] : $this->role;
    }

    public function portrait(): string {
        return Vue::cheminVisuel(Heros::DOSSIER_PORTRAITS, $this->cleDuPortrait());
    }

    // What he says goes to the journal under his name, and to the box of the officer.
    private function rendreCompte(string $texte): void {
        Tools::addMessage($texte, $this->id);
    }

    public function polyvalent(): bool {
        return in_array($this->role, self::POLYVALENTS, true);
    }

    public static function recrutable(string $role, int $idCamp): bool {
        return !isset(self::ROLES[$role]['camps']) || in_array($idCamp, self::ROLES[$role]['camps'], true);
    }

    // The roles a building trains. A place that has a role of its own keeps it, the academy trains all the others.
    public static function rolesARecruter(Planete $planete, string $batiment, int $idCamp): array {
        $roles = array();
        foreach(self::ROLES as $role => $infos){
            $lieu = $infos['lieu'] ?? null;
            $dansSonLieu = $lieu !== null && $planete->nombre($lieu) > 0;
            $parLAcademie = $batiment === Batiment::ACADEMIE && !$dansSonLieu && $role !== self::ROLE_HEROS && self::recrutable($role, $idCamp);
            if($parLAcademie || ($dansSonLieu && $lieu === $batiment)){
                $roles[] = $role;
            }
        }
        return $roles;
    }

    public function peut(string $role): bool {
        return $this->role === $role || $this->polyvalent();
    }

    private function etoiles(string $caracteristique, string $specialite): int {
        if($this->role === $specialite){
            return self::MAX_STARS * self::DEMIS_PAR_ETOILE;
        }
        return $this->$caracteristique;
    }

    public function scoreDeForce(): int {
        $demiEtoiles = $this->FO;
        if(in_array($this->role, self::AGENTS, true)){
            $demiEtoiles = self::MAX_STARS * self::DEMIS_PAR_ETOILE;
        }
        return $demiEtoiles * self::SCORE_PAR_DEMI_ETOILE;
    }

    private function scoreDeDiplomatie(): int {
        return $this->etoiles(self::CARACTERISTIQUE_DIPLOMATIE, self::ROLE_DIPLOMATE) * self::SCORE_PAR_DEMI_ETOILE;
    }

    // Fit for action on the ground of the planet or aboard one of the player's ships in its orbit; porteur is that ship's type.
    public static function presents(Joueur $joueur, Planete $planete, string $role): array {
        $query = "SELECT p.id, p.FO, p.diplomatie, p.heros, v.type AS porteur
            FROM perso p
            LEFT JOIN vaisseau v ON v.id=p.id_vaisseau
            WHERE p.id_joueur=? AND p.role=? AND p.fin_mort IS NULL AND p.arrivee IS NULL AND (p.fin_prison IS NULL OR p.fin_prison<=?)
            AND ((p.sur_planete=? AND p.embarque=0) OR (v.id_planete=? AND v.arrivee IS NULL))
            ORDER BY p.id";
        return MyPDO::getInstance()->query($query,$joueur->id,$role,Tools::now(),$planete->id,$planete->id);
    }

    // Those on the ground, and the heroes aboard a ship in orbit.
    public static function surPlace(Joueur $joueur, Planete $planete): array {
        $persos = self::aTerreSur($joueur, $planete);
        foreach(self::presents($joueur, $planete, self::ROLE_HEROS) as $heros){
            if($heros->porteur !== null){
                $persos[] = new Perso((int) $heros->id);
            }
        }
        return $persos;
    }

    public static function surLaPlanete(Joueur $joueur, Planete $planete, string $role): array {
        return array_values(array_filter(self::presents($joueur, $planete, $role), fn($ligne) => $ligne->porteur === null));
    }

    private static function contrebandiers(string $condition, array $valeurs): array {
        $contrebandiers = array();
        foreach(Heros::CATALOGUE as $cle => $infos){
            if($infos['archetype'] === Heros::CONTREBANDIER){
                $contrebandiers[] = $cle;
            }
        }
        $marques = MyPDO::marques($contrebandiers);
        $query = "SELECT p.id_joueur, p.sur_planete
            FROM perso p
            JOIN joueur j ON j.id=p.id_joueur
            WHERE (p.role=? OR p.heros IN ($marques)) AND p.embarque=0 AND p.arrivee IS NULL
            AND p.fin_mort IS NULL AND (p.fin_prison IS NULL OR p.fin_prison<=?) AND " . $condition;
        $parametres = array_merge(array(self::ROLE_CONTREBANDIER), $contrebandiers, array(Tools::now()), $valeurs);
        return MyPDO::getInstance()->query($query,...$parametres);
    }

    public static function contrebandiersEnnemis(Planete $planete): int {
        $presents = self::contrebandiers("p.sur_planete=? AND p.id_joueur<>? AND (j.id_camp<>? OR j.id_camp=?)", array($planete->id, $planete->gouverneur, $planete->id_camp, Camp::PIRATES));
        return count(array_filter($presents, fn($ligne) => $planete->raisonInattaquable(new Joueur((int) $ligne->id_joueur)) === null));
    }

    // Only planets held by another faction can be robbed, its own governors keep their income.
    public static function contrebandeDe(Joueur $joueur): int {
        $gain = 0;
        foreach(self::contrebandiers("p.id_joueur=?", array($joueur->id)) as $ligne){
            $planete = new Planete((int) $ligne->sur_planete);
            if($planete->id_camp !== null && $planete->raisonInattaquable($joueur) === null && !Camp::sontAllies($planete->id_camp, $joueur->id_camp)){
                $gain += $planete->partContrebandier();
            }
        }
        return $gain;
    }

    // Those who fight a landing: already on the planet, or waiting in a landing barge.
    public static function auSol(Joueur $joueur, Planete $planete, string $role): array {
        return array_values(array_filter(self::presents($joueur, $planete, $role), fn($ligne) => $ligne->porteur === null || in_array($ligne->porteur, Vaisseau::TRANSPORTS, true)));
    }

    // A fleet commander only leads the fleet he travels with.
    public static function commandeLaFlotte(Joueur $joueur, Planete $planete): bool {
        foreach(self::presents($joueur, $planete, self::ROLE_COMMANDANT_FLOTTE) as $ligne){
            if($ligne->porteur !== null){
                return true;
            }
        }
        return false;
    }

    public static function commandeLesTroupes(Joueur $joueur, Planete $planete): bool {
        return count(self::auSol($joueur, $planete, self::ROLE_COMMANDANT_TERRAIN)) > 0;
    }

    public static function vieDeFlotte(Joueur $joueur, Planete $planete): int {
        return self::commandeLaFlotte($joueur, $planete) ? self::COMMANDANT_VIE_POURCENT : 0;
    }

    public static function vieDesTroupes(Joueur $joueur, Planete $planete): int {
        return self::commandeLesTroupes($joueur, $planete) ? self::COMMANDANT_VIE_POURCENT : 0;
    }

    public static function boostHeros(Joueur $joueur, Planete $planete, string $caracteristique, int $pourcentParEtoile): int {
        $boost = 0;
        foreach(self::presents($joueur, $planete, self::ROLE_HEROS) as $ligne){
            $boost = max($boost, (int) $ligne->$caracteristique);
        }
        return self::bonusDeHeros($boost, $pourcentParEtoile);
    }

    public static function bonusDeHeros(int $demiEtoiles, int $pourcentParEtoile): int {
        return intdiv($demiEtoiles * $pourcentParEtoile, self::DEMIS_PAR_ETOILE);
    }

    public static function ennemis(Joueur $joueur, Planete $planete): array {
        $query = "SELECT p.id, p.id_joueur
            FROM perso p
            JOIN joueur j ON j.id=p.id_joueur
            WHERE p.sur_planete=? AND p.id_joueur<>? AND (j.id_camp<>? OR j.id_camp=?) AND p.fin_mort IS NULL AND p.arrivee IS NULL
            ORDER BY p.id";
        $presents = MyPDO::getInstance()->query($query,$planete->id,$joueur->id,$joueur->id_camp,Camp::PIRATES);
        return array_values(array_filter($presents, fn($ligne) => $joueur->raisonDEpargner(new Joueur((int) $ligne->id_joueur)) === null));
    }

    private function raisonDeLEpargner(Perso $cible): ?string {
        if($cible->joueur->id === $this->joueur->id || Camp::sontAllies($cible->joueur->id_camp, $this->joueur->id_camp)){
            return 'Impossible de viser un perso de votre camp.';
        }
        return $this->joueur->raisonDEpargner($cible->joueur);
    }

    // The player's other characters free to act beside him: any of them can draw the guards away.
    public function leurresPossibles(): array {
        $query = "SELECT id FROM perso
            WHERE id_joueur=? AND id<>? AND sur_planete=? AND embarque=0 AND arrivee IS NULL AND action_diplomatie IS NULL
            AND fin_mort IS NULL AND (fin_prison IS NULL OR fin_prison<=?)
            ORDER BY id";
        $leurres = array();
        foreach($this->bdd->query($query,$this->joueur->id,$this->id,$this->sur_planete->id,Tools::now()) as $ligne){
            $leurres[(int) $ligne->id] = new Perso((int) $ligne->id);
        }
        return $leurres;
    }

    // No decoy when the one asked for cannot come.
    public function prendrePourLeurre(int $idPerso): void {
        $this->leurre = $this->leurresPossibles()[$idPerso] ?? null;
    }

    public function infiltration(): Infiltration {
        return new Infiltration($this, $this->leurre, $this->sur_planete);
    }

    private function tirer(int $chance): Issue {
        return $this->infiltration()->tirer($chance);
    }

    public function chanceAssassinat(Perso $cible): int {
        return Chance::pourcent(Chance::ASSASSINAT, $this->scoreDeForce() - $cible->PV * self::SCORE_PAR_DEMI_ETOILE);
    }

    public function assassiner(Perso $cible): ?string {
        $erreur = $this->verifierEspion(self::ROLE_ASSASSIN) ?? $this->raisonDeLEpargner($cible);
        if($erreur !== null){
            return $erreur;
        }
        if($cible->sur_planete->id !== $this->sur_planete->id || $cible->arrivee !== null){
            return "La cible n'est pas sur cette planète.";
        }
        if($cible->fin_mort !== null){
            return 'La cible est déjà morte.';
        }
        $issue = $this->tirer($this->chanceAssassinat($cible));
        return $this->lancerMission(self::ACTION_ASSASSINAT, self::ROLE_ASSASSIN, $issue, $cible->id, null, 'part assassiner '.$cible->nom);
    }

    private function terminerAssassinat(): void {
        if(!$this->diplomatie_reussie){
            $this->fail();
            return;
        }
        $cible = new Perso($this->mission_cible);
        if($cible->sur_planete->id !== $this->sur_planete->id || $cible->arrivee !== null){
            $this->rendreCompte($cible->nom.' a quitté '.$this->sur_planete->nomComplet().' : l\'assassinat est annulé.');
            return;
        }
        if(!self::tuer($cible->id)){
            $this->rendreCompte($cible->nom.' a été tué entre-temps.');
            return;
        }
        $this->rendreCompte($this->nom.' a assassiné '.$cible->nom.' de '.$cible->joueur->nom.'.');
        Victoire::siDirigeantTombe($cible, $this->joueur->id_camp);
    }

    public static function tuer(int $id): bool {
        $db = MyPDO::getInstance();
        $query = "UPDATE perso SET fin_mort=?, action_diplomatie=NULL, fin_diplomatie=NULL, embarque=0, id_vaisseau=NULL WHERE id=? AND fin_mort IS NULL";
        $db->query($query,Tools::nowPlus(self::dureeRetour()),$id);
        return $db->lastRowCount === 1;
    }

    // Those caught on a destroyed planet, dead or alive, will come back on the nearest one their player can use.
    public static function perirSur(Planete $planete): void {
        $db = MyPDO::getInstance();
        foreach($db->query("SELECT id, id_joueur, nom FROM perso WHERE sur_planete=? AND embarque=0 AND arrivee IS NULL",$planete->id) as $ligne){
            $refuge = $planete->refugePour(new Joueur((int) $ligne->id_joueur));
            if($refuge !== null){
                $db->query("UPDATE perso SET sur_planete=? WHERE id=?",$refuge->id,$ligne->id);
            }
            if(self::tuer((int) $ligne->id)){
                Journal::ajouter((int) $ligne->id_joueur, $ligne->nom.' est mort dans la destruction de '.$planete->nomComplet().'.');
            }
        }
    }

    public static function mettrePiedATerre(int $id): void {
        MyPDO::getInstance()->query("UPDATE perso SET embarque=0, id_vaisseau=NULL WHERE id=?",$id);
    }

    public function chanceAssassinatGouverneur(Planete $planete): int {
        $endurance = $planete->pnj_endurance * self::DEMIS_PAR_ETOILE;
        return Chance::pourcent(Chance::ASSASSINAT, $this->scoreDeForce() - $endurance * self::SCORE_PAR_DEMI_ETOILE);
    }

    public function assassinerGouverneur(): ?string {
        $erreur = $this->verifierEspion(self::ROLE_ASSASSIN);
        if($erreur !== null){
            return $erreur;
        }
        $planete = new Planete($this->sur_planete->id);
        if($planete->pnj_endurance === null){
            return "Cette planète n'a pas de gouverneur.";
        }
        $issue = $this->tirer($this->chanceAssassinatGouverneur($planete));
        $depart = 'part assassiner le gouverneur de '.$planete->nomComplet();
        return $this->lancerMission(self::ACTION_ASSASSINAT_GOUVERNEUR, self::ROLE_ASSASSIN, $issue, null, null, $depart);
    }

    private function terminerAssassinatGouverneur(): void {
        if(!$this->diplomatie_reussie){
            $this->fail();
            return;
        }
        $planete = $this->sur_planete;
        $this->bdd->query("UPDATE planete SET pnj_endurance=NULL WHERE id=? AND pnj_endurance IS NOT NULL",$planete->id);
        if($this->bdd->lastRowCount !== 1){
            $this->rendreCompte('Le gouverneur de '.$planete->nomComplet().' a été éliminé entre-temps.');
            return;
        }
        $this->rendreCompte($this->nom.' a assassiné le gouverneur de '.$planete->nomComplet().' : la planète n\'a plus de gouverneur.');
    }

    private function lancerMission(int $action, string $specialite, Issue $issue, ?int $cible, ?string $objet, string $depart): ?string {
        $duree = $this->dureeSelonEtoiles(self::MISSION_SECONDS, self::CARACTERISTIQUE_FORCE, $specialite);
        return $this->partir($action, $duree, $issue, $cible, $objet, $depart);
    }

    // The decoy leaves with the agent and comes back with him.
    private function partir(int $action, int $duree, Issue $issue, ?int $cible, ?string $objet, string $depart): ?string {
        $fin = Tools::nowPlus($duree);
        if(!$this->occuper($action, $fin, $issue, $cible, $objet)){
            return 'Ce perso est déjà occupé.';
        }
        if($this->leurre !== null){
            $this->leurre->occuper(self::ACTION_DIVERSION, $fin, Issue::duLeurre($issue->leurreRepere), null, null);
            $depart .= ', '.$this->leurre->nom.' en leurre';
        }
        $this->rendreCompte($this->nom.' '.$depart.' : '.Tools::dureeLisible($duree).'.');
        return null;
    }

    private function occuper(int $action, string $fin, Issue $issue, ?int $cible, ?string $objet): bool {
        $query = "UPDATE perso SET action_diplomatie=?, fin_diplomatie=?, diplomatie_reussie=?, repere=?, trahison=?, mission_cible=?, mission_objet=? WHERE id=? AND action_diplomatie IS NULL";
        $this->bdd->query($query,$action,$fin,(int) $issue->reussie,(int) $issue->repere,(int) $issue->trahison,$cible,$objet,$this->id);
        return $this->bdd->lastRowCount === 1;
    }

    private function terminerDiversion(): void {
        if($this->repere){
            $this->fail();
            return;
        }
        $this->rendreCompte($this->nom.' a détourné la garde sur '.$this->sur_planete->nomComplet().'.');
    }

    private function dureeSelonEtoiles(int $secondes, string $caracteristique, string $specialite): int {
        return dureeDuJeu(intdiv($secondes * self::DEMIS_PAR_ETOILE, max(self::DEMI_ETOILES_MINIMUM, $this->etoiles($caracteristique, $specialite))));
    }

    public function chanceInfiltration(): int {
        return Chance::pourcent(Chance::INFILTRATION, $this->scoreDeForce());
    }

    public function volPossible(Planete $planete): bool {
        return $planete->raisonInattaquable($this->joueur) === null && Technologie::palierDe($planete) > $this->joueur->palier;
    }

    private function raisonPasDeVol(Planete $planete): ?string {
        if(!Technologie::vole($this->joueur)){
            return 'Votre camp achète ses paliers à l\'académie.';
        }
        if($this->joueur->palier >= Technologie::PALIER_MAX){
            return 'Vous avez déjà le dernier palier.';
        }
        if(!$this->volPossible($planete)){
            return 'Aucun plan du palier '.($this->joueur->palier + 1).' sur '.$planete->nomComplet().'.';
        }
        return null;
    }

    public function voler(): ?string {
        $planete = $this->sur_planete;
        $erreur = $this->verifierEspion(self::ROLE_INFILTRATEUR) ?? $this->raisonPasDeVol($planete);
        if($erreur !== null){
            return $erreur;
        }
        $depart = 'part voler les plans du palier '.($this->joueur->palier + 1).' sur '.$planete->nomComplet();
        return $this->lancerMission(self::ACTION_VOL, self::ROLE_INFILTRATEUR, $this->tirer($this->chanceInfiltration()), null, null, $depart);
    }

    private function terminerVol(): void {
        if(!$this->diplomatie_reussie){
            $this->fail();
            return;
        }
        $planete = $this->sur_planete;
        $raison = $this->raisonPasDeVol($planete);
        if($raison !== null){
            $this->rendreCompte('Le vol de '.$this->nom.' est annulé. '.$raison);
            return;
        }
        Technologie::monter($this->joueur);
        $debloques = Technologie::debloques($this->joueur, $this->joueur->palier);
        $texte = $this->nom.' a volé les plans du palier '.$this->joueur->palier.' sur '.$planete->nomComplet().' : '.$debloques.'.';
        Tools::addInfo('Vol de technologie', $texte, Technologie::ILLUSTRATION_VOL, $this->joueur->id_camp, idPerso: $this->id);
    }

    public function peutReconnaitre(Planete $planete): bool {
        return !$this->joueur->enTuto() && !$planete->detruite && $planete->gouverneur !== $this->joueur->id;
    }

    // Seeing is enough: only the guards can spoil it.
    public function reconnaitre(): ?string {
        if(!$this->canAct()){
            return 'Ce perso ne peut pas agir maintenant.';
        }
        $planete = $this->sur_planete;
        if(!$this->peutReconnaitre($planete)){
            return 'Rien à reconnaître sur '.$planete->nomComplet().'.';
        }
        return $this->lancerMission(self::ACTION_RECONNAISSANCE, self::ROLE_INFILTRATEUR, $this->tirer(Chance::MAX), null, null, 'part en reconnaissance sur '.$planete->nomComplet());
    }

    private function terminerReconnaissance(): void {
        if(!$this->diplomatie_reussie){
            $this->fail();
            return;
        }
        $planete = $this->sur_planete;
        Analyse::enregistrer($this->joueur, $planete);
        $this->rendreCompte($this->nom.' a reconnu '.$planete->nomComplet().'.');
        QuartierRebelle::chercher($this->joueur, $planete);
    }

    // Those of his side held where he stands, his own and his allies'.
    public static function prisonniers(Joueur $joueur, Planete $planete): array {
        $query = "SELECT p.id
            FROM perso p
            JOIN joueur j ON j.id=p.id_joueur
            WHERE p.sur_planete=? AND p.fin_mort IS NULL AND p.fin_prison>? AND (p.id_joueur=? OR (j.id_camp=? AND j.id_camp<>?))
            ORDER BY p.id";
        $prisonniers = array();
        foreach(MyPDO::getInstance()->query($query,$planete->id,Tools::now(),$joueur->id,$joueur->id_camp,Camp::PIRATES) as $ligne){
            $prisonniers[] = new Perso((int) $ligne->id);
        }
        return $prisonniers;
    }

    public function sauver(Perso $cible): ?string {
        $erreur = $this->verifierEspion(self::ROLE_SABOTEUR);
        if($erreur !== null){
            return $erreur;
        }
        $detenus = array_map(fn($prisonnier) => $prisonnier->id, self::prisonniers($this->joueur, $this->sur_planete));
        if(!in_array($cible->id, $detenus, true)){
            return $cible->nom.' n\'est pas prisonnier ici.';
        }
        $issue = $this->tirer($this->chanceInfiltration());
        return $this->lancerMission(self::ACTION_SAUVETAGE, self::ROLE_SABOTEUR, $issue, $cible->id, null, 'part libérer '.$cible->nom);
    }

    private function terminerSauvetage(): void {
        if(!$this->diplomatie_reussie){
            $this->fail();
            return;
        }
        $cible = new Perso($this->mission_cible);
        $this->bdd->query("UPDATE perso SET fin_prison=NULL, fin_peine=NULL WHERE id=? AND fin_prison>?",$cible->id,Tools::now());
        if($this->bdd->lastRowCount !== 1){
            $this->rendreCompte($cible->nom.' n\'est plus en prison.');
            return;
        }
        $texte = $this->nom.' a libéré '.$cible->nom.' sur '.$this->sur_planete->nomComplet().'.';
        $this->rendreCompte($texte);
        if($cible->joueur->id !== $this->joueur->id){
            Tools::addMessagePour($cible->joueur->id, $texte);
        }
    }

    public function peutSoulever(Planete $planete): bool {
        return !$this->joueur->enTuto() && $planete->gouverneur !== 0 && $planete->raisonInattaquable($this->joueur) === null && !$planete->profiteDe(Bonus::LOYAUTE);
    }

    // Those who do not revolt support the governor, and his troops keep watch.
    public function chanceSoulevement(Planete $planete): int {
        $soutien = Planete::MAX_REVOLTE - $planete->perc_revolte;
        return Chance::pourcent(Chance::REVOLTE, $this->scoreDeDiplomatie() - $soutien - $planete->garnison());
    }

    public static function dureeSoulevement(): int {
        return dureeDuJeu(self::SOULEVEMENT_SECONDS);
    }

    public function soulever(): ?string {
        $erreur = $this->verifierEspion(self::ROLE_DIPLOMATE);
        if($erreur !== null){
            return $erreur;
        }
        $planete = $this->sur_planete;
        if(!$this->peutSoulever($planete)){
            return 'Impossible de soulever '.$planete->nomComplet().'.';
        }
        $issue = $this->tirer($this->chanceSoulevement($planete));
        return $this->partir(self::ACTION_SOULEVEMENT, self::dureeSoulevement(), $issue, null, null, 'part soulever '.$planete->nomComplet());
    }

    private function terminerSoulevement(): void {
        if(!$this->diplomatie_reussie){
            $this->fail();
            return;
        }
        $planete = $this->sur_planete;
        if(!$this->peutSoulever($planete)){
            $this->rendreCompte($planete->nomComplet().' n\'est plus à soulever : la mission de '.$this->nom.' est annulée.');
            return;
        }
        $planete->attiser(Planete::POINTS_DU_SOULEVEMENT);
        $revolte = 'révolte +'.Planete::POINTS_DU_SOULEVEMENT.ESPACE_INSECABLE.'%';
        $this->rendreCompte($this->nom.' a soulevé '.$planete->nomComplet().' : '.$revolte.'.');
        Tools::addMessagePour($planete->gouverneur, 'Des agitateurs ont soulevé '.$planete->nomComplet().' : '.$revolte.'.');
    }

    // Before a player starts over, whoever was after his persos is called back, the hunters with their bounty.
    public static function abandonnerLesTraques(Joueur $joueur): void {
        foreach(MyPDO::getInstance()->query("SELECT id FROM perso WHERE id_joueur=?",$joueur->id) as $ligne){
            self::abandonnerLaTraque((int) $ligne->id);
        }
    }

    private static function abandonnerLaTraque(int $idCible): void {
        $db = MyPDO::getInstance();
        $query = "SELECT id, nom, id_joueur, action_diplomatie, mission_cible FROM perso WHERE mission_cible=? AND action_diplomatie IN (?,?,?)";
        foreach($db->query($query,$idCible,self::ACTION_ASSASSINAT,self::ACTION_CAPTURE,self::ACTION_SAUVETAGE) as $ligne){
            $db->query("UPDATE perso SET action_diplomatie=NULL, fin_diplomatie=NULL, mission_cible=NULL WHERE id=? AND action_diplomatie IS NOT NULL",$ligne->id);
            if($db->lastRowCount !== 1){
                continue;
            }
            if((int) $ligne->action_diplomatie === self::ACTION_CAPTURE){
                (new Joueur((int) $ligne->id_joueur))->crediter(self::primeDe(new Perso((int) $ligne->mission_cible)));
            }
            Tools::addMessagePour((int) $ligne->id_joueur, $ligne->nom.' : la cible a disparu, mission annulée.', (int) $ligne->id);
        }
    }

    public static function primeDe(Perso $cible): int {
        $role = $cible->role === self::ROLE_JOUEUR ? self::ROLE_HEROS : $cible->role;
        return self::ROLES[$role]['prix'];
    }

    public function capturer(Perso $cible): ?string {
        $erreur = $this->verifierChasseur() ?? $this->raisonDeLEpargner($cible);
        if($erreur !== null){
            return $erreur;
        }
        if($cible->sur_planete->id !== $this->sur_planete->id || $cible->arrivee !== null){
            return "La cible n'est pas sur cette planète.";
        }
        if($cible->fin_mort !== null || $cible->isImprisoned()){
            return 'La cible est déjà hors de combat.';
        }
        return $this->lancerMissionPayee(self::primeDe($cible), self::ACTION_CAPTURE, self::ROLE_CHASSEUR, Issue::sure(), $cible->id, null, 'part capturer '.$cible->nom);
    }

    private function terminerCapture(): void {
        $cible = new Perso($this->mission_cible);
        $prime = self::primeDe($cible);
        if($cible->sur_planete->id !== $this->sur_planete->id || $cible->arrivee !== null){
            $this->joueur->crediter($prime);
            $this->rendreCompte($cible->nom.' a quitté '.$this->sur_planete->nomComplet().' : capture annulée, prime remboursée.');
            return;
        }
        $query = "UPDATE perso
            SET fin_prison=?, fin_peine=?, action_diplomatie=NULL, fin_diplomatie=NULL, embarque=0, id_vaisseau=NULL
            WHERE id=? AND fin_mort IS NULL AND (fin_prison IS NULL OR fin_prison<=?)";
        $this->bdd->query($query,Tools::nowPlus($cible->secondesAvantSortie()),Tools::nowPlus(self::PRISON_SECONDS),$cible->id,Tools::now());
        if($this->bdd->lastRowCount !== 1){
            $this->joueur->crediter($prime);
            $this->rendreCompte($cible->nom.' est déjà hors de combat : capture annulée, prime remboursée.');
            return;
        }
        $duree = Tools::dureeLisible(self::PRISON_SECONDS);
        $annonce = $this->nom.' a capturé '.$cible->nom.' de '.$cible->joueur->nom.' : prison '.$duree.'.';
        Tools::addInfo('Capture', $annonce, self::ILLUSTRATION_CAPTURE, $this->joueur->id_camp, idPerso: $this->id);
        $avis = $cible->nom.' a été capturé par un chasseur de primes sur '.$this->sur_planete->nomComplet().' : prison '.$duree.'.';
        Tools::addInfoPour($cible->joueur->id, 'Perso capturé', $avis, self::ILLUSTRATION_CAPTURE, $this->joueur->id_camp);
    }

    // Paid up front, and given back when the mission cannot start. A bounty hunter always brings the target back.
    private function lancerMissionPayee(int $prix, int $action, string $specialite, Issue $issue, ?int $cible, ?string $objet, string $depart): ?string {
        if(!$this->joueur->payer($prix)){
            return 'Crédits insuffisants : il faut '.$prix.ESPACE_INSECABLE.'cr.';
        }
        $erreur = $this->lancerMission($action, $specialite, $issue, $cible, $objet, $depart);
        if($erreur !== null){
            $this->joueur->crediter($prix);
        }
        return $erreur;
    }

    public function corrompre(string $genre): ?string {
        $erreur = $this->verifierEspion(self::ROLE_CORRUPTEUR);
        if($erreur !== null){
            return $erreur;
        }
        $planete = new Planete($this->sur_planete->id);
        if(!in_array($genre, Corruption::possibles($this->joueur, $planete), true)){
            return 'Cette corruption n\'est pas possible ici.';
        }
        if(!Corruption::estOuverte($this->joueur, $genre)){
            return 'Il faut d\'abord : '.Corruption::nom(Corruption::CATALOGUE[$genre]['requiert']).'.';
        }
        $prix = Corruption::CATALOGUE[$genre]['prix'];
        $issue = $this->tirer($this->chanceInfiltration());
        $depart = 'part corrompre '.$planete->nomComplet().' ('.Corruption::nom($genre).')';
        return $this->lancerMissionPayee($prix, self::ACTION_CORRUPTION, self::ROLE_CORRUPTEUR, $issue, null, $genre, $depart);
    }

    private function terminerCorruption(): void {
        if(!$this->diplomatie_reussie){
            $this->fail();
            return;
        }
        $planete = $this->sur_planete;
        $genre = $this->mission_objet;
        if(!in_array($genre, Corruption::possibles($this->joueur, $planete), true)){
            $this->rendreCompte($planete->nomComplet().' n\'est plus à corrompre : la mission de '.$this->nom.' est annulée.');
            return;
        }
        Corruption::installer($planete, $this->joueur->id, $genre);
        $texte = $this->nom.' a corrompu '.$planete->nomComplet().' : '.Corruption::nom($genre).'.';
        if($genre === Corruption::ENLEVEMENT){
            $rancon = $planete->slot * Corruption::RANCON_PAR_SLOT;
            $this->joueur->crediter($rancon);
            $texte .= ' Rançon : '.$rancon.ESPACE_INSECABLE.'cr.';
        }
        Tools::addInfo('Corruption', $texte, Corruption::ILLUSTRATION, $this->joueur->id_camp, idPerso: $this->id);
    }

    // Only a hero can drive the corruption out of a planet of his side.
    public function peutGuerir(Planete $planete): bool {
        return $this->polyvalent() && $planete->gouverneur === $this->joueur->id && $planete->corruption !== null;
    }

    public function guerir(): ?string {
        if(!$this->canAct()){
            return 'Ce perso ne peut pas agir maintenant.';
        }
        $planete = new Planete($this->sur_planete->id);
        if(!$this->peutGuerir($planete)){
            return 'Aucune corruption à chasser ici.';
        }
        return $this->lancerMissionPayee(Corruption::PRIX_GUERISON, self::ACTION_GUERISON, self::ROLE_HEROS, Issue::sure(), null, null, 'chasse la corruption de '.$planete->nomComplet());
    }

    private function terminerGuerison(): void {
        $planete = $this->sur_planete;
        if(!$this->peutGuerir($planete)){
            $this->rendreCompte('La corruption de '.$planete->nomComplet().' a déjà disparu.');
            return;
        }
        Corruption::lever($planete);
        $this->rendreCompte($this->nom.' a chassé la corruption de '.$planete->nomComplet().'.');
    }

    public function peutChasser(): bool {
        return $this->role === self::ROLE_CHASSEUR || ($this->polyvalent() && in_array($this->joueur->id_camp, self::CAMPS_CHASSEURS, true));
    }

    private function verifierChasseur(): ?string {
        $erreur = $this->verifierEspion(self::ROLE_CHASSEUR);
        if($erreur !== null){
            return $erreur;
        }
        if(!$this->peutChasser()){
            return 'Votre camp n\'engage pas de chasseur de primes.';
        }
        return null;
    }

    public function chanceSabotageBouclier(): int {
        return max(0, $this->chanceInfiltration() - self::SABOTAGE_BOUCLIER_MALUS_POURCENT);
    }

    public function commencerSabotageBouclier(): ?string {
        $erreur = $this->verifierEspion(self::ROLE_SABOTEUR);
        if($erreur !== null){
            return $erreur;
        }
        $planete = new Planete($this->sur_planete->id);
        if($planete->gouverneur === $this->joueur->id){
            return 'Impossible de saboter votre propre bouclier.';
        }
        $raison = $planete->raisonInattaquable($this->joueur);
        if($raison !== null){
            return $raison;
        }
        if($planete->bouclier === 0){
            return "Cette planète n'a plus de bouclier.";
        }
        $issue = $this->tirer($this->chanceSabotageBouclier());
        $depart = 'part saboter le bouclier de '.$planete->nomComplet();
        return $this->partir(self::ACTION_SABOTAGE_BOUCLIER, self::dureeSabotageBouclier(), $issue, null, null, $depart);
    }

    private function terminerSabotageBouclier(): void {
        $planete = new Planete($this->sur_planete->id);
        if(!$this->diplomatie_reussie){
            $this->fail();
            return;
        }
        $retrait = max(self::SABOTAGE_BOUCLIER_MINIMUM, intdiv($planete->bouclierMax() * self::SABOTAGE_BOUCLIER_PART_POURCENT, self::MAX_PERCENT));
        $query = "UPDATE planete SET bouclier=GREATEST(0, bouclier-?), defense_maj=COALESCE(defense_maj, ?) WHERE id=?";
        $this->bdd->query($query,$retrait,Tools::now(),$planete->id);
        Tools::addInfo('Sabotage réussi', $this->nom.' a saboté le bouclier de '.$planete->nomComplet().' : −'.$retrait.' points.', self::ILLUSTRATION_SABOTAGE, $this->joueur->id_camp, idPlanete: $planete->id, idPerso: $this->id);
    }

    public function saboter(string $batiment): ?string {
        $erreur = $this->verifierEspion(self::ROLE_SABOTEUR);
        if($erreur !== null){
            return $erreur;
        }
        if(!isset(Batiment::CATALOGUE[$batiment])){
            return 'Bâtiment inconnu.';
        }
        $planete = new Planete($this->sur_planete->id);
        if($planete->gouverneur === $this->joueur->id){
            return 'Impossible de saboter vos propres bâtiments.';
        }
        $raison = $planete->raisonInattaquable($this->joueur);
        if($raison !== null){
            return $raison;
        }
        if($planete->nombre($batiment) < 1){
            return "Ce bâtiment n'existe pas sur cette planète.";
        }
        $issue = $this->tirer($this->chanceInfiltration());
        $depart = 'part saboter : '.Batiment::CATALOGUE[$batiment]['nom'];
        return $this->lancerMission(self::ACTION_SABOTAGE, self::ROLE_SABOTEUR, $issue, null, $batiment, $depart);
    }

    private function terminerSabotage(): void {
        if(!$this->diplomatie_reussie){
            $this->fail();
            return;
        }
        $planete = $this->sur_planete;
        $batiment = $this->mission_objet;
        if(!$planete->perdreUnBatiment($batiment)){
            $this->rendreCompte(Batiment::CATALOGUE[$batiment]['nom'].' a été détruit entre-temps sur '.$planete->nomComplet().'.');
            return;
        }
        $illustration = $batiment === Batiment::CANON_ORBITAL ? self::ILLUSTRATION_SABOTAGE_CANON : self::ILLUSTRATION_SABOTAGE;
        Tools::addInfo('Sabotage réussi', $this->nom.' a saboté : '.Batiment::CATALOGUE[$batiment]['nom'].' détruit sur '.$planete->nomComplet().'.', $illustration, $this->joueur->id_camp, idPlanete: $planete->id, idPerso: $this->id);
    }

    private function verifierEspion(string $role): ?string {
        if(!$this->peut($role)){
            return 'Seul un '.mb_strtolower(self::ROLES[$role]['nom']).', un héros ou le joueur peut mener cette action.';
        }
        if(!$this->canAct()){
            return 'Ce perso ne peut pas agir maintenant.';
        }
        return null;
    }

    public function getNom(): string {
        return Vue::nomAvecCamp(Page::perso($this->id), 'nomPerso', $this->nom, $this->joueur->id_camp);
    }

    public function etat(): string {
        if($this->fin_mort !== null){
            return self::ETAT_MORT;
        }
        if($this->isImprisoned()){
            return self::ETAT_PRISON;
        }
        if($this->arrivee !== null){
            return self::ETAT_VOYAGE;
        }
        if($this->embarque){
            return self::ETAT_EMBARQUE;
        }
        if($this->action_diplomatie !== null){
            return self::ETAT_MISSION;
        }
        if($this->poste === $this->sur_planete->id && $this->sur_planete->gouverneur === $this->joueur->id){
            return self::ETAT_POSTE;
        }
        return self::ETAT_LIBRE;
    }

    public static function gouverneurDe(Joueur $joueur, Planete $planete): ?Perso {
        $query = "SELECT id FROM perso WHERE id_joueur=? AND sur_planete=? AND poste=sur_planete AND " . self::A_TERRE;
        $lignes = MyPDO::getInstance()->query($query,$joueur->id,$planete->id,Tools::now());
        return count($lignes) === 0 ? null : new Perso((int) $lignes[0]->id);
    }

    public function peutEtreAffecte(): bool {
        return $this->role === self::ROLE_GOUVERNEUR && $this->canAct() && $this->sur_planete->gouverneur === $this->joueur->id && $this->etat() !== self::ETAT_POSTE;
    }

    // One governor per planet: the new one takes the place of the other.
    public function affecter(): ?string {
        if(!$this->peutEtreAffecte()){
            return 'Ce perso ne peut pas être affecté à cette planète.';
        }
        $this->bdd->query("UPDATE perso SET poste=NULL WHERE id_joueur=? AND poste=?",$this->joueur->id,$this->sur_planete->id);
        $this->bdd->query("UPDATE perso SET poste=sur_planete WHERE id=?",$this->id);
        return null;
    }

    // The player and his heroes never do.
    public function peutTrahir(): bool {
        return !$this->polyvalent();
    }

    public function risqueDeTrahir(): int {
        return $this->peutTrahir() ? self::LOYAUTE_MAX - $this->loyaute : 0;
    }

    private static function loyauteAleatoire(): int {
        return random_int(self::LOYAUTE_MIN_D_UNE_RECRUE, self::LOYAUTE_MAX);
    }

    public function isImprisoned(): bool {
        return !Tools::isFinCompteRebours($this->fin_prison);
    }

    // Aboard a ship at rest, or waiting for the next personal transport.
    public function peutDescendre(): bool {
        if(!$this->embarque){
            return false;
        }
        if($this->id_vaisseau !== null && Vaisseau::ligne($this->id_vaisseau)->arrivee !== null){
            return false;
        }
        return !Affrontement::enCoursSur($this->sur_planete->id);
    }

    // The map with what carries this perso ready to leave.
    public function lienDuVoyage(): string {
        return Page::lien(Page::CARTE, $this->ordreDuVoyage());
    }

    // The ship that carries this perso, its whole fleet when it has one.
    public function ordreDuVoyage(): array {
        $parametres = array('ordre' => $this->sur_planete->id);
        if($this->id_vaisseau === null){
            // The first on board leave first: enough transports for this one to be among them.
            $rang = array_search($this->id, array_column(self::embarques($this->joueur, $this->sur_planete), 'id'));
            $transports = intdiv($rang, Vaisseau::CAPACITE_TRANSPORT_PERSO) + 1;
            return $parametres + array('type' => Vaisseau::TRANSPORT_PERSO, 'nombre' => $transports);
        }
        $vaisseau = Vaisseau::ligne($this->id_vaisseau);
        if($vaisseau->id_flotte !== null){
            return $parametres + array('flotte' => $vaisseau->id_flotte);
        }
        return $parametres + array('vaisseau' => $vaisseau->id);
    }

    public function canAct(): bool {
        if($this->fin_mort !== null || $this->isImprisoned() || $this->action_diplomatie !== null || $this->embarque || $this->arrivee !== null){
            return false;
        }
        return !Affrontement::enCoursSur($this->sur_planete->id);
    }

    public static function placesLibres(Joueur $joueur, Planete $planete): int {
        $transports = Vaisseau::stock($planete->id, $joueur->id)[Vaisseau::TRANSPORT_PERSO] ?? 0;
        $query = "SELECT COUNT(*) AS nombre FROM perso WHERE id_joueur=? AND sur_planete=? AND embarque=1 AND id_vaisseau IS NULL";
        return $transports * Vaisseau::CAPACITE_TRANSPORT_PERSO - MyPDO::getInstance()->compter($query,$joueur->id,$planete->id);
    }

    public static function embarques(Joueur $joueur, Planete $planete): array {
        $query = "SELECT id FROM perso WHERE id_joueur=? AND sur_planete=? AND embarque=1 AND id_vaisseau IS NULL ORDER BY id";
        return MyPDO::getInstance()->query($query,$joueur->id,$planete->id);
    }

    public static function emmener(Joueur $joueur, Planete $depart, Planete $destination, int $places, string $arrivee): int {
        $query = "UPDATE perso SET id_destination=?, arrivee=?, embarque=0 WHERE id_joueur=? AND sur_planete=? AND embarque=1 AND id_vaisseau IS NULL AND arrivee IS NULL ORDER BY id LIMIT " . $places;
        $db = MyPDO::getInstance();
        $db->query($query,$destination->id,$arrivee,$joueur->id,$depart->id);
        return $db->lastRowCount;
    }

    // He can be dragged to another planet as long as he is free to leave.
    public function poignee(): string {
        if(!$this->canAct() && !$this->peutDescendre()){
            return '';
        }
        return Vue::poignee(array('ordre' => $this->sur_planete->id, 'perso' => $this->id));
    }

    public function refusDEmbarquer(): ?string {
        if(!$this->canAct()){
            return 'Ce perso ne peut pas embarquer maintenant.';
        }
        if(self::placesLibres($this->joueur, $this->sur_planete) < 1){
            return 'Aucune place libre dans un transport personnel sur cette planète.';
        }
        return null;
    }

    public function embarquer(): ?string {
        $refus = $this->refusDEmbarquer();
        if($refus !== null){
            return $refus;
        }
        $query = "UPDATE perso SET embarque=1 WHERE id=? AND embarque=0 AND arrivee IS NULL AND action_diplomatie IS NULL";
        $this->bdd->query($query,$this->id);
        if($this->bdd->lastRowCount !== 1){
            return 'Ce perso ne peut pas embarquer maintenant.';
        }
        $this->rendreCompte($this->nom.' est monté dans un transport : il partira avec lui.');
        return null;
    }

    public function descendre(): ?string {
        if(!$this->peutDescendre()){
            return "Ce perso ne peut pas descendre maintenant.";
        }
        $query = "UPDATE perso SET embarque=0, id_vaisseau=NULL WHERE id=? AND embarque=1 AND (id_vaisseau IS NULL OR id_vaisseau IN (SELECT id FROM vaisseau WHERE arrivee IS NULL))";
        $this->bdd->query($query,$this->id);
        if($this->bdd->lastRowCount !== 1){
            return "Ce perso ne peut pas descendre maintenant.";
        }
        $this->revelerLeSysteme($this->sur_planete);
        $this->rendreCompte($this->nom.' est descendu.');
        return null;
    }

    public function monterABord(int $vaisseauId): ?string {
        if(!in_array($this->role, self::ROLES_A_BORD, true) || !$this->canAct()){
            return 'Ce perso ne peut pas monter à bord maintenant.';
        }
        if(!isset(Vaisseau::porteursDePersos($this->sur_planete->id, $this->joueur->id)[$vaisseauId])){
            return "Ce vaisseau n'est pas en orbite de ".$this->sur_planete->nomComplet().'.';
        }
        $query = "UPDATE perso SET embarque=1, id_vaisseau=? WHERE id=? AND embarque=0 AND arrivee IS NULL AND action_diplomatie IS NULL";
        $this->bdd->query($query,$vaisseauId,$this->id);
        if($this->bdd->lastRowCount !== 1){
            return 'Ce perso ne peut pas monter à bord maintenant.';
        }
        $this->rendreCompte($this->nom.' est à bord de '.Vaisseau::ligne($vaisseauId)->nom.'.');
        return null;
    }

    // A hero aboard stands where the warship stands, so the planet follows the ship at each arrival.
    public static function suivreLeurVaisseau(Joueur $joueur): void {
        $query = "UPDATE perso p JOIN vaisseau v ON v.id=p.id_vaisseau SET p.sur_planete=v.id_planete WHERE p.id_joueur=? AND v.arrivee IS NULL";
        MyPDO::getInstance()->query($query,$joueur->id);
    }

    public static function aBordDeLaFlotte(int $flotteId): array {
        $query = "SELECT p.id FROM perso p JOIN vaisseau v ON v.id=p.id_vaisseau WHERE v.id_flotte=? ORDER BY p.id";
        return array_map(fn(object $ligne): Perso => new Perso((int) $ligne->id), MyPDO::getInstance()->query($query,$flotteId));
    }

    public static function herosParVaisseau(Joueur $joueur): array {
        $porteurs = array();
        $query = "SELECT DISTINCT id_vaisseau FROM perso WHERE id_joueur=? AND role=? AND id_vaisseau IS NOT NULL";
        foreach(MyPDO::getInstance()->query($query,$joueur->id,self::ROLE_HEROS) as $ligne){
            $porteurs[(int) $ligne->id_vaisseau] = true;
        }
        return $porteurs;
    }

    public static function herosParPlanete(Joueur $joueur): array {
        $planetes = array();
        $query = "SELECT DISTINCT sur_planete FROM perso WHERE id_joueur=? AND role=? AND " . self::A_TERRE;
        foreach(MyPDO::getInstance()->query($query,$joueur->id,self::ROLE_HEROS,Tools::now()) as $ligne){
            $planetes[(int) $ligne->sur_planete] = true;
        }
        return $planetes;
    }

    public static function missionsParPlanete(Joueur $joueur): array {
        $missions = array();
        $query = "SELECT sur_planete, COUNT(*) AS nombre FROM perso WHERE id_joueur=? AND action_diplomatie IS NOT NULL AND " . self::A_TERRE . " GROUP BY sur_planete";
        foreach(MyPDO::getInstance()->query($query,$joueur->id,Tools::now()) as $ligne){
            $missions[(int) $ligne->sur_planete] = (int) $ligne->nombre;
        }
        return $missions;
    }

    // All of the player's people on the ground of a planet, whatever their role.
    public static function aTerreSur(Joueur $joueur, Planete $planete): array {
        $query = "SELECT id FROM perso WHERE id_joueur=? AND sur_planete=? AND " . self::A_TERRE . " ORDER BY id";
        $lignes = MyPDO::getInstance()->query($query,$joueur->id,$planete->id,Tools::now());
        return array_map(fn(object $ligne): Perso => new Perso((int) $ligne->id), $lignes);
    }

    // The fleet commander goes down with his ship, everyone else lands on the planet below.
    public static function debarquerDesEpaves(array $vaisseaux): void {
        $db = MyPDO::getInstance();
        foreach($vaisseaux as $id){
            foreach($db->query("SELECT id FROM perso WHERE id_vaisseau=? AND role=?",$id,self::ROLE_COMMANDANT_FLOTTE) as $ligne){
                self::tuer((int) $ligne->id);
            }
            $db->query("UPDATE perso SET embarque=0, id_vaisseau=NULL WHERE id_vaisseau=?",$id);
        }
    }

    // Planets where the player has a hero, on the ground or in orbit.
    public static function herosSurLaCarte(Joueur $joueur): array {
        $planetes = self::herosParPlanete($joueur);
        $query = "SELECT DISTINCT v.id_planete FROM perso p JOIN vaisseau v ON v.id=p.id_vaisseau WHERE p.id_joueur=? AND p.role=? AND v.arrivee IS NULL";
        foreach(MyPDO::getInstance()->query($query,$joueur->id,self::ROLE_HEROS) as $ligne){
            $planetes[(int) $ligne->id_planete] = true;
        }
        return $planetes;
    }

    // Keyed like the trips of the map: origin, destination and arrival tell a trip apart.
    public static function herosEnRoute(Joueur $joueur): array {
        $trajets = array();
        $query = "SELECT DISTINCT v.id_planete, v.id_destination, v.arrivee FROM perso p JOIN vaisseau v ON v.id=p.id_vaisseau WHERE p.id_joueur=? AND p.role=? AND v.arrivee IS NOT NULL";
        foreach(MyPDO::getInstance()->query($query,$joueur->id,self::ROLE_HEROS) as $ligne){
            $trajets[Carte::cleDeTrajet($ligne)] = true;
        }
        return $trajets;
    }

    public function dureeDiplomatie(): int {
        return $this->dureeSelonEtoiles(self::DIPLOMATIE_SECONDS, self::CARACTERISTIQUE_DIPLOMATIE, self::ROLE_DIPLOMATE);
    }

    public static function dureeRetour(): int {
        return dureeDuJeu(self::RESPAWN_SECONDS);
    }

    public static function dureeSabotageBouclier(): int {
        return dureeDuJeu(self::SABOTAGE_BOUCLIER_SECONDS);
    }

    public function chanceDiplomatie(int $action): int {
        $planete = $this->sur_planete;
        if($action === self::ACTION_APAISER){
            return Chance::pourcent(Chance::REVOLTE, $this->scoreDeDiplomatie() - $planete->perc_revolte + $planete->garnison());
        }
        $chance = Chance::pourcent(Chance::DIPLOMATIE, $this->scoreDeDiplomatie() - self::OPPOSITION_D_UN_PEUPLE_LIBRE);
        $chance += self::boostHeros($this->joueur, $planete, self::CARACTERISTIQUE_DIPLOMATIE, self::HEROS_SUCCESS_PER_STAR_PERCENT);
        return min($chance, Chance::MAX);
    }

    public function startDiplomatie(int $action): ?string {
        $raison = $this->raisonPasDeDiplomatie($action);
        if($raison !== null){
            return $raison;
        }
        $issue = $this->tirer($this->chanceDiplomatie($action));
        $duree = $this->dureeDiplomatie();
        if(!$this->occuper($action, Tools::nowPlus($duree), $issue, null, null)){
            return 'Une diplomatie est déjà en cours.';
        }
        $depart = $action === self::ACTION_APAISER ? 'part apaiser ' : 'part rallier ';
        $this->rendreCompte($this->nom.' '.$depart.$this->sur_planete->nomComplet().' : '.Tools::dureeLisible($duree).'.');
        return null;
    }

    private function raisonPasDeDiplomatie(int $action): ?string {
        if($action !== self::ACTION_CONQUETE && $action !== self::ACTION_APAISER){
            return 'Action de diplomatie inconnue.';
        }
        if(!$this->peut(self::ROLE_DIPLOMATE)){
            return 'Seul un diplomate, un héros ou le joueur mène une diplomatie.';
        }
        if($this->fin_mort !== null){
            return 'Ce perso est mort.';
        }
        if($this->isImprisoned()){
            return 'Ce perso est emprisonné.';
        }
        if($this->embarque || $this->arrivee !== null){
            return 'Ce perso est embarqué ou en voyage.';
        }
        if($this->sur_planete->detruite){
            return Planete::MESSAGE_DETRUITE;
        }
        if(Affrontement::enCoursSur($this->sur_planete->id)){
            return Affrontement::MESSAGE_EN_COURS;
        }
        if($action === self::ACTION_CONQUETE){
            return $this->raisonPasDeConquete();
        }
        return $this->raisonPasDApaisement();
    }

    private function raisonPasDeConquete(): ?string {
        $planete = $this->sur_planete;
        if($planete->gouverneur !== 0){
            return 'Cette planète a déjà un gouverneur.';
        }
        if($planete->pnj_endurance !== null){
            return 'Un gouverneur est en place : un assassin doit d\'abord l\'éliminer.';
        }
        if($planete->id_camp !== null){
            return 'Cette planète est tenue par '.(new Camp($planete->id_camp))->nom.'.';
        }
        return null;
    }

    private function raisonPasDApaisement(): ?string {
        $planete = $this->sur_planete;
        if($planete->gouverneur !== $this->joueur->id || $planete->perc_revolte === 0){
            return "Cette planète n'a pas besoin d'être apaisée.";
        }
        return null;
    }

    public function resolve(Joueur $joueur): void {
        if($this->fin_mort !== null && Tools::isFinCompteRebours($this->fin_mort)){
            $this->respawn();
        }
        elseif($this->fin_mort === null && $this->fin_prison !== null && Tools::isFinCompteRebours($this->fin_prison)){
            $this->sortirDePrison();
        }
        elseif($this->arrivee !== null && Tools::isFinCompteRebours($this->arrivee)){
            $this->arriver();
        }
        elseif($this->action_diplomatie !== null && Tools::isFinCompteRebours($this->fin_diplomatie) && !Affrontement::enCoursSur($this->sur_planete->id)){
            $this->finishDiplomatie($joueur);
        }
    }

    public function chanceEvasion(): int {
        return self::EVASION_BASE_POURCENT + intdiv((int) $this->FO + (int) $this->PV, self::DEMIS_PAR_ETOILE) * self::EVASION_POURCENT_PAR_ETOILE;
    }

    // The escape hour is drawn at sentencing, one roll per hour of the sentence, so the release time is fixed upfront.
    private function secondesAvantSortie(): int {
        $essais = intdiv(self::PRISON_SECONDS, self::EVASION_ESSAI_SECONDES);
        for($essai = 1; $essai < $essais; $essai++){
            if(Chance::tirer($this->chanceEvasion())){
                return $essai * self::EVASION_ESSAI_SECONDES;
            }
        }
        return self::PRISON_SECONDS;
    }

    private function sortirDePrison(): void {
        $evade = strtotime($this->fin_prison) < strtotime($this->fin_peine);
        $planete = new Planete(Planete::premiereGouvernee($this->joueur->id) ?? $this->sur_planete->id);
        $perte = $this->peutTrahir() ? self::LOYAUTE_PERDUE_EN_PRISON : 0;
        $query = "UPDATE perso SET fin_prison=NULL, fin_peine=NULL, sur_planete=?, loyaute=? WHERE id=? AND fin_prison IS NOT NULL";
        $this->bdd->query($query,$planete->id,max(0, $this->loyaute - $perte),$this->id);
        if($this->bdd->lastRowCount !== 1){
            return;
        }
        if($evade){
            $this->rendreCompte($this->nom.' s\'est évadé et rejoint '.$planete->nomComplet().'.');
            return;
        }
        $this->rendreCompte($this->nom.' sort de prison et rejoint '.$planete->nomComplet().'.');
    }

    private function arriver(): void {
        $query = "UPDATE perso SET sur_planete=id_destination, id_destination=NULL, arrivee=NULL WHERE id=? AND arrivee IS NOT NULL";
        $this->bdd->query($query,$this->id);
        if($this->bdd->lastRowCount === 1){
            $planete = new Planete($this->id_destination);
            $this->rendreCompte($this->nom.' est arrivé sur '.$planete->nomComplet().'.');
            $this->revelerLeSysteme($planete);
        }
    }

    public function revelerLeSysteme(Planete $planete): void {
        if($this->heros === null || Heros::CATALOGUE[$this->heros]['archetype'] !== Heros::VOYANT){
            return;
        }
        foreach(Planete::liste($planete->id_systeme) as $ligne){
            Analyse::decouvrir($this->joueur, new Planete($ligne->id), $this->nom);
        }
    }

    private function finishDiplomatie(Joueur $joueur): void {
        $action = $this->action_diplomatie;
        $query = "UPDATE perso SET action_diplomatie=NULL, fin_diplomatie=NULL, mission_cible=NULL, mission_objet=NULL WHERE id=? AND action_diplomatie IS NOT NULL";
        $this->bdd->query($query,$this->id);
        if($this->bdd->lastRowCount !== 1){
            return;
        }
        switch($action){
            case self::ACTION_SABOTAGE_BOUCLIER:
                $this->terminerSabotageBouclier();
                break;
            case self::ACTION_ASSASSINAT:
                $this->terminerAssassinat();
                break;
            case self::ACTION_ASSASSINAT_GOUVERNEUR:
                $this->terminerAssassinatGouverneur();
                break;
            case self::ACTION_SABOTAGE:
                $this->terminerSabotage();
                break;
            case self::ACTION_CAPTURE:
                $this->terminerCapture();
                break;
            case self::ACTION_CORRUPTION:
                $this->terminerCorruption();
                break;
            case self::ACTION_GUERISON:
                $this->terminerGuerison();
                break;
            case self::ACTION_APAISER:
                $this->terminerApaisement();
                break;
            case self::ACTION_VOL:
                $this->terminerVol();
                break;
            case self::ACTION_RECONNAISSANCE:
                $this->terminerReconnaissance();
                break;
            case self::ACTION_SAUVETAGE:
                $this->terminerSauvetage();
                break;
            case self::ACTION_SOULEVEMENT:
                $this->terminerSoulevement();
                break;
            case self::ACTION_DIVERSION:
                $this->terminerDiversion();
                break;
            default:
                $this->terminerConquete($joueur);
        }
    }

    private function terminerApaisement(): void {
        if(!$this->diplomatie_reussie){
            $this->fail();
            return;
        }
        $points = random_int(1, self::APAISEMENT_MAX);
        $this->sur_planete->apaiser($points);
        $this->rendreCompte($this->nom.' a apaisé '.$this->sur_planete->nomComplet().' : révolte −'.$points.ESPACE_INSECABLE.'%.');
    }

    private function terminerConquete(Joueur $joueur): void {
        if(!$this->diplomatie_reussie){
            $this->fail();
            return;
        }
        $planete = $this->sur_planete;
        if(!$planete->gouverner($joueur)){
            $this->rendreCompte($planete->nomComplet().' a déjà un gouverneur : la diplomatie de '.$this->nom.' est annulée.');
            return;
        }
        Tools::addInfo('Une planète rejoint votre cause', $planete->nomComplet().' rejoint votre camp : vous la gouvernez maintenant.', Planete::ILLUSTRATION_REJOINT, $joueur->id_camp, idPlanete: $planete->id, idPerso: $this->id);
    }

    // Unseen, the agent only wasted his time. Seen, he runs, or the guards take him.
    private function fail(): void {
        if($this->trahison){
            $this->passerALEnnemi();
            return;
        }
        if(!$this->repere){
            $this->rendreCompte($this->nom.' a échoué, sans être repéré.');
            return;
        }
        if(Chance::tirer($this->infiltration()->chanceDeFuir())){
            $this->rendreCompte($this->nom.' a été repéré et s\'est enfui.');
            return;
        }
        if(Chance::tirer(self::PRISON_SHARE_PERCENT)){
            $query = "UPDATE perso SET fin_prison=?, fin_peine=? WHERE id=?";
            $this->bdd->query($query,Tools::nowPlus($this->secondesAvantSortie()),Tools::nowPlus(self::PRISON_SECONDS),$this->id);
            $this->rendreCompte($this->nom.' a été repéré et emprisonné pour '.Tools::dureeLisible(self::PRISON_SECONDS).'.');
            return;
        }
        $query = "UPDATE perso SET fin_mort=? WHERE id=?";
        $this->bdd->query($query,Tools::nowPlus(self::dureeRetour()),$this->id);
        $this->rendreCompte($this->nom.' a été repéré et tué. Un nouveau perso arrivera dans '.Tools::dureeLisible(self::dureeRetour()).'.');
    }

    // The governor he betrayed for takes him in; with nobody to do so, he only disappears.
    private function passerALEnnemi(): void {
        $planete = $this->sur_planete;
        Tools::addInfo('Trahison', $this->nom.' vous a trahi et passe à l\'ennemi sur '.$planete->nomComplet().'.', self::ILLUSTRATION_TRAHISON, $this->joueur->id_camp, idPlanete: $planete->id, idPerso: $this->id);
        if($planete->gouverneur === 0 || $planete->estAmieDe($this->joueur) || (new Joueur($planete->gouverneur))->enTuto()){
            self::tuer($this->id);
            return;
        }
        self::abandonnerLaTraque($this->id);
        $this->bdd->query("UPDATE perso SET id_joueur=?, trahison=0, loyaute=?, poste=NULL WHERE id=?",$planete->gouverneur,self::LOYAUTE_MAX,$this->id);
        $texte = $this->nom.' trahit '.$this->joueur->nom.' et vous rejoint sur '.$planete->nomComplet().'.';
        Tools::addInfoPour($planete->gouverneur, 'Trahison', $texte, self::ILLUSTRATION_TRAHISON, $planete->id_camp, idPlanete: $planete->id);
    }

    private function respawn(): void {
        $planeteId = Planete::premiereGouvernee($this->joueur->id) ?? $this->sur_planete->id;
        $demiEtoiles = $this->heros === null ? self::demiEtoilesAleatoires() : array($this->PV, $this->FO, $this->diplomatie);
        $query = "UPDATE perso SET fin_mort=NULL, fin_prison=NULL, fin_peine=NULL, embarque=0, id_vaisseau=NULL, trahison=0, PV=?, FO=?, diplomatie=?, sur_planete=?, loyaute=? WHERE id=? AND fin_mort IS NOT NULL";
        $loyaute = $this->peutTrahir() ? self::loyauteAleatoire() : self::LOYAUTE_MAX;
        $this->bdd->query($query,...array_merge($demiEtoiles,array($planeteId,$loyaute,$this->id)));
        if($this->bdd->lastRowCount === 1){
            $this->rendreCompte($this->heros === null ? 'Un nouveau perso, '.$this->nom.', est arrivé.' : $this->nom.' est de retour.');
        }
    }

}
