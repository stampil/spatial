<?php

class Tuto {

    const ETAPE_BIENVENUE = 0;
    const ETAPE_DIPLOMATIE = 1;
    const ETAPE_USINE = 2;
    const ETAPE_RECONNAISSANCE = 3;
    const ETAPE_EXPLORATION = 4;
    const ETAPE_PREPARATION = 5;
    const ETAPE_FLOTTE = 6;
    const ETAPE_ENVOI = 7;
    const ETAPE_ASSAUT = 8;
    const ETAPE_ANALYSE = 9;
    const ETAPE_ORBITE = 10;
    const ETAPE_BOMBARDEMENT = 11;
    const ETAPE_REPARATION = 12;
    const ETAPE_ASSASSIN = 13;
    const ETAPE_SABOTAGE = 14;
    const ETAPE_CHASSEUR = 15;
    const ETAPE_HEROS = 16;
    const ETAPE_BONUS = 17;
    const ETAPE_DEMOLITION = 18;
    const ETAPE_MENACE_RETIREE = 19;
    const ETAPE_PALIER = 20;
    const ETAPE_RESTRICTOR = 21;
    const ETAPE_CONQUETE = 22;
    const ETAPE_NOMMER = 23;
    const ETAPE_FERMES = 24;
    const ETAPES_A_VALIDER = array(self::ETAPE_BONUS, self::ETAPE_DEMOLITION);
    const DIVISEUR_DUREES_DEMO = 5;
    const BATIMENTS_DE_DEMO = array(self::ETAPE_USINE => array(Batiment::USINE_LEGERE), self::ETAPE_PREPARATION => array(Batiment::ACADEMIE));
    // The level that a step wants for the station of the first planet.
    const NIVEAUX_DE_STATION = array(self::ETAPE_PREPARATION => 1, self::ETAPE_RESTRICTOR => 2);
    const PRIME_HEROS = 350;
    const PRIME_CREDITS = 800;
    const PRIME_ASSASSIN = 450;
    const PRIME_RESTRICTOR = 1000;
    const PRIME_MARGE_POURCENT = 20;
    const CLE_RENOMMER = 'renommer-planete';
    const CLE_RENOMMER_VALIDER = 'renommer-planete-valider';
    const FLOTTE_REDUITE = 2;
    const GOUVERNEUR_ETOILES = 1;
    const ORBITE_CHASSEURS = 1;
    const CHASSEURS_REQUIS = 1;
    const TROUPES_REQUISES = 3;
    const FREGATES_REQUISES = 1;
    const BARGES_REQUISES = 1;
    // Each specialist needs one more shuttle: the previous ones stay on the planet they reached.
    const TRANSPORTS_POUR_L_ASSASSIN = 1;
    const TRANSPORTS_POUR_LE_SABOTEUR = 2;
    const TRANSPORTS_POUR_L_INFILTRATEUR = 3;
    const CLE_CONSTRUIRE = 'construire-';
    const CLE_PRODUIRE = 'produire-';
    const CLE_RECRUTER = 'recruter-';
    const CLE_VOYAGER = 'voyager-';
    const CLE_VOYAGER_VALIDER = 'voyager-valider-';
    const CLE_PLANETE = 'planete-';
    const CLE_SYSTEME = 'systeme-';
    const CLE_GALAXIE = 'galaxie';
    const CLE_DEBARQUEMENT = 'debarquement';
    const CLE_VOYAGER_FLOTTE = 'voyager-flotte';
    const CLE_PERSO = 'perso-';
    const CLE_MONTER = 'monter-';
    const CLE_COMPRENDRE = 'comprendre';
    const CLE_EN_ROUTE = 'en-route';
    const CLE_CURSEUR = 'curseur-';
    const CLE_EMBARQUER = 'embarquer-';
    const CLE_EMBARQUER_VAISSEAU = 'embarquer-vaisseau-';
    const CLE_VOYAGER_VAISSEAU = 'voyager-vaisseau-';
    const CLE_CHERCHER = 'chercher';
    const CLE_NEGOCIER = 'negocier';
    const CLE_EMBARQUER_PERSO = Perso::ACTION_EMBARQUER;
    const CLE_EMBARQUER_VALIDER = 'embarquer-valider-';
    const CLE_ENREGISTRER_FLOTTE = 'enregistrer-flotte';
    const CLE_MODIFIER_FLOTTE = 'modifier-flotte-';
    const CLE_VALIDER_FLOTTE = 'valider-flotte-';
    const CLE_CASE_VAISSEAU = 'case-vaisseau-';
    const CLE_REPARER = 'reparer';
    const CLE_REPARER_DEFENSE = 'reparer-defense';
    const CLE_UN_PERSO = 'perso';
    const CLE_CREER_FLOTTE = 'creer-flotte';
    const CLE_CASE_FLOTTE = 'flotte-case';
    const CLE_UN_CHARGEMENT = 'embarquer-valider';
    const CLE_SABOTER_BOUCLIER = 'saboter-bouclier';
    const CLE_RENFLOUER = Flotte::ACTION_RENFLOUER;
    const CLE_ASSASSIN = 'assassin';
    const CLE_SABOTER = 'saboter';
    const CLE_ACHETER_PALIER = 'acheter-palier';
    const CLE_STATION = 'station-';
    const CLE_AMELIORER_STATION = self::CLE_STATION.Station::ACTION_AMELIORER;
    const CLE_VOLER = 'voler';
    const CLE_CAPTURER = 'capturer';
    // The actions that point at one single key, whatever their form holds.
    const CLES_DES_ACTIONS = array(
        Page::CREER_FLOTTE => self::CLE_ENREGISTRER_FLOTTE,
        Page::RENOMMER_PLANETE => self::CLE_RENOMMER_VALIDER,
        Page::REPARER => self::CLE_REPARER,
        Page::SABOTER => self::CLE_SABOTER,
        Page::ASSASSINER_GOUVERNEUR => self::CLE_ASSASSIN,
        Page::ACHETER_PALIER => self::CLE_ACHETER_PALIER,
        Page::VOLER => self::CLE_VOLER,
        Page::CAPTURER => self::CLE_CAPTURER,
    );
    const REFUS = 'Suivez d\'abord la consigne.';
    // Why the officer asks for it: the end of his sentence.
    const UTILITE_BATIMENT = array(
        Batiment::USINE_LEGERE => 'pour produire nos premiers vaisseaux',
        Batiment::ACADEMIE => 'pour former nos troupes',
    );
    const UTILITE_UNITE = array(
        Vaisseau::RECONNAISSANCE => 'pour chercher les systèmes voisins',
        Vaisseau::CHASSEUR => 'pour chasser les vaisseaux ennemis',
        Vaisseau::FREGATE => 'pour abattre les canons ennemis',
        Vaisseau::BARGE => 'pour débarquer nos troupes',
        Vaisseau::TROUPE => 'pour prendre les planètes',
        Vaisseau::BOMBARDIER => 'pour briser les boucliers ennemis',
        Vaisseau::TRANSPORT_PERSO => 'pour emmener notre agent',
        Vaisseau::RESTRICTOR => 'pour abattre les canons et porter des chasseurs',
    );
    const UTILITE_ROLE = array(
        Perso::ROLE_ASSASSIN => 'pour éliminer le gouverneur ennemi',
        Perso::ROLE_SABOTEUR => 'pour saboter le bouclier ennemi',
        Perso::ROLE_INFILTRATEUR => 'pour voler une technologie',
        Perso::ROLE_CHASSEUR => 'pour capturer l\'infiltrateur ennemi',
        Perso::ROLE_HEROS => 'pour renforcer notre flotte',
    );
    const PORTEURS = array(
        Vaisseau::BARGE => 'la barge',
        Vaisseau::FREGATE => 'la frégate',
        Vaisseau::RESTRICTOR => 'le Restrictor',
    );
    const VIDER_LE_CURSEUR = 'mettez le nombre à 0, puis validez.';
    const PARAMETRES_DE_FICHE = array(Page::PLANETE => 'id_planete', Page::PERSO => 'id');
    const ATTENTE = 'Patience, amiral';
    const ETAPE_REUSSIE = 'Tutoriel : étape réussie.';
    const MESSAGES_D_ENTREE = array(
        self::ETAPE_ANALYSE => 'Tutoriel : planète capturée ; la planète voisine vous attend.',
        self::ETAPE_ASSASSIN => 'Tutoriel : flotte remise en état.',
    );
    const SANS_PLANETE = 'Nous n\'avons plus de planète, amiral. Il faut en reprendre une.';
    const BOUTON_EXPLICATION = 'OK';
    const BOUTON_VALIDER = 'J\'ai compris';
    const PAGES_DES_BOUTONS = array(self::BOUTON_EXPLICATION => Page::TUTO_EXPLICATION_LUE, self::BOUTON_VALIDER => Page::TUTO_SUIVANT);
    const AIDE_CREDITS = 'credits';
    const AIDE_REVENU = 'revenu';
    const AIDE_PLANETES = 'planetes';
    const AIDE_EN_ROUTE = 'en-route';

    public static function avancer(Joueur $joueur): void {
        if($joueur->etape_tuto >= self::ETAPE_USINE && $joueur->enTuto() && $joueur->id_systeme_voisin === null){
            $idPlanete = Planete::premiereGouvernee($joueur->id);
            Univers::creerVoisin($joueur, $idPlanete === null ? null : (new Planete($idPlanete))->systeme);
        }
        if($joueur->etape_tuto === self::ETAPE_RESTRICTOR && $joueur->enTuto()){
            self::garnirPlaneteDeux($joueur);
        }
        if($joueur->etape_tuto === self::ETAPE_CONQUETE && $joueur->enTuto()){
            self::garderPresqueSansDefense($joueur);
            self::envoyerRenfort($joueur);
        }
        while($joueur->etape_tuto >= self::ETAPE_USINE && $joueur->enTuto() && self::objectifAtteint($joueur)){
            self::passerALEtapeSuivante($joueur);
        }
    }

    public static function verifierDestination(Joueur $joueur, Planete $destination): ?string {
        if(!$joueur->enTuto() || $joueur->id_systeme_voisin === null || $destination->id_systeme !== $joueur->id_systeme_voisin){
            return null;
        }
        if($destination->id === self::planeteCible($joueur)->id){
            return null;
        }
        $deux = self::planeteDeux($joueur);
        if($joueur->etape_tuto >= self::ETAPE_ANALYSE && $deux !== null && $destination->id === $deux->id){
            return null;
        }
        $trois = self::planeteTrois($joueur);
        if($joueur->etape_tuto >= self::ETAPE_RESTRICTOR && $trois !== null && $destination->id === $trois->id){
            return null;
        }
        return 'Ce secteur est guidé par le tutoriel : terminez-le avant d\'explorer ses autres planètes.';
    }

    public static function valider(Joueur $joueur): void {
        if($joueur->enTuto() && in_array($joueur->etape_tuto, self::ETAPES_A_VALIDER, true)){
            self::passerALEtapeSuivante($joueur);
            self::avancer($joueur);
        }
    }

    private static function passerALEtapeSuivante(Joueur $joueur): void {
        $query = "UPDATE joueur SET etape_tuto=etape_tuto+1 WHERE id=? AND etape_tuto=?";
        MyPDO::getInstance()->query($query,$joueur->id,$joueur->etape_tuto);
        if(MyPDO::getInstance()->lastRowCount === 1){
            self::entrerDansEtape($joueur, $joueur->etape_tuto + 1);
        }
        $joueur->load($joueur->id);
    }

    public static function attributsFleche(Joueur $joueur, string $page): string {
        if(!$joueur->enTuto()){
            return '';
        }
        $route = self::route($joueur, $page);
        if(count($route) === 0){
            return '';
        }
        $attributs = isset(Page::MENU_JOUEUR[$route[0]['page']]) ? ' data-tuto-menu="'.$route[0]['page'].'"' : '';
        if($joueur->etape_tuto === self::ETAPE_EXPLORATION && self::explicationEnAttente($joueur)){
            $attributs .= ' data-tuto-montre="'.self::CLE_EN_ROUTE.'"';
        }
        foreach(array_reverse($route) as $niveau){
            if($niveau['page'] === $page && self::surLaBonneFiche($niveau)){
                // Standing where the tutorial waits leaves nothing to point at, not even the menu.
                if($niveau['cle'] === null){
                    return '';
                }
                $requis = $niveau['requis'] === null ? '' : ' data-tuto-requis="'.$niveau['requis'].'"';
                return $attributs.' data-tuto-cible="'.$niveau['cle'].'"'.$requis;
            }
        }
        return $attributs;
    }

    private static function surLaBonneFiche(array $niveau): bool {
        // Without an order in hand, a click on the map opens a planet instead of sending ships there.
        if($niveau['page'] === Page::CARTE && $niveau['cle'] !== null){
            return isset($_GET['ordre']);
        }
        if($niveau['fiche'] === null){
            return true;
        }
        $parametre = self::PARAMETRES_DE_FICHE[$niveau['page']];
        return isset($_GET[$parametre]) && (int) $_GET[$parametre] === $niveau['fiche'];
    }

    public static function refusAction(Joueur $joueur, string $page): ?string {
        if(!$joueur->enTuto() || !in_array($page, Page::ACTIONS, true)){
            return null;
        }
        $exigences = self::exigencesDe($page);
        if(count($exigences) === 0){
            return self::REFUS;
        }
        $autorisees = self::clesAutorisees($joueur);
        $nombre = self::nombreDemande($page);
        foreach($exigences as $alternatives){
            if(!self::unePermise($alternatives, $nombre, $autorisees)){
                return self::REFUS;
            }
        }
        return null;
    }

    private static function unePermise(array $alternatives, ?int $nombre, array $autorisees): bool {
        foreach($alternatives as $cle){
            if(isset($autorisees[$cle]) && ($nombre === null || $nombre <= $autorisees[$cle])){
                return true;
            }
        }
        return false;
    }

    public static function maximumPour(Joueur $joueur, string $cle): ?int {
        if(!$joueur->enTuto()){
            return null;
        }
        return self::clesAutorisees($joueur)[$cle] ?? 0;
    }

    // The tutorial never lets the player order more than the step asks for.
    public static function limiter(Joueur $joueur, string $cle, int $maximum): int {
        $maximumTuto = self::maximumPour($joueur, $cle);
        return $maximumTuto === null ? $maximum : min($maximum, $maximumTuto);
    }

    // The HTML attribute that lets the arrow find an element.
    public static function cible(string ...$cles): string {
        return ' data-tuto="'.implode(' ', $cles).'"';
    }

    private static function clesAutorisees(Joueur $joueur): array {
        $autorisees = array();
        foreach(self::route($joueur, '') as $niveau){
            if($niveau['cle'] === null){
                continue;
            }
            foreach(explode(' ', $niveau['cle']) as $cle){
                $autorisees[$cle] = $niveau['requis'] ?? 1;
            }
        }
        return $autorisees;
    }

    // What the received form asks for, as arrow keys: every requirement must be met by one of its alternatives.
    private static function exigencesDe(string $page): array {
        if(isset(self::CLES_DES_ACTIONS[$page])){
            return array(array(self::CLES_DES_ACTIONS[$page]));
        }
        $action = Page::texteRecu('action');
        switch($page){
            case Page::GERER_BATIMENT:
                if(Page::texteRecu('operation') !== Planete::OPERATION_CONSTRUIRE){
                    return array();
                }
                return array(array(self::CLE_CONSTRUIRE.Page::texteRecu('batiment')));
            case Page::GERER_STATION:
                return array(array(self::CLE_STATION.$action));
            case Page::PRODUIRE:
                return array(array(self::CLE_PRODUIRE.Page::texteRecu('type')));
            case Page::RECRUTER:
                return array(array(self::CLE_RECRUTER.Page::texteRecu('role')));
            case Page::DEPLACER:
                return self::exigencesDuVoyage();
            case Page::EMBARQUER:
                return array(array(self::CLE_EMBARQUER_VALIDER.self::typeDuVaisseau(self::premierHote())));
            case Page::EMBARQUER_PERSO:
                if($action === Perso::ACTION_MONTER_A_BORD){
                    return array(array(self::CLE_MONTER.self::typeDuVaisseau(Page::entierRecu('vaisseau'))));
                }
                return array(array($action));
            case Page::GERER_FLOTTE:
                return array(array($action));
            case Page::RECOMPOSER_FLOTTE:
                return array(array(self::CLE_VALIDER_FLOTTE.Page::entierRecu('flotte')));
            case Page::FAIRE_DIPLOMATIE:
                return (int) $action === Perso::ACTION_CONQUETE ? array(array(self::CLE_NEGOCIER)) : array();
            case Page::COMBATTRE:
                return array(array($action === Combat::ACTION_DEBARQUER ? self::CLE_DEBARQUEMENT : $action));
        }
        return array();
    }

    private static function nombreDemande(string $page): ?int {
        if($page === Page::GERER_BATIMENT || $page === Page::PRODUIRE){
            return Page::entierRecu('nombre');
        }
        return null;
    }

    private static function premierHote(): int {
        $hotes = Page::listeRecue('vaisseaux');
        return count($hotes) > 0 ? (int) reset($hotes) : Page::entierRecu('vaisseau');
    }

    private static function exigencesDuVoyage(): array {
        if(Page::texteRecu('destination') === Vaisseau::DESTINATION_EXPLORATION){
            return array(array(self::CLE_CHERCHER));
        }
        $exigences = array(array(self::CLE_PLANETE.Page::entierRecu('destination')));
        if(count(Page::listeRecue('flotte')) > 0){
            $exigences[] = array(self::CLE_VOYAGER_FLOTTE);
        }
        $vaisseau = Page::entierRecu('vaisseau');
        if($vaisseau > 0){
            $exigences[] = array(self::CLE_VOYAGER_VAISSEAU.$vaisseau, self::CLE_VOYAGER.self::typeDuVaisseau($vaisseau));
        }
        foreach(Page::listeRecue('nombre') as $type => $nombre){
            if((int) $nombre > 0){
                $exigences[] = array(self::CLE_VOYAGER_VALIDER.$type, self::CLE_VOYAGER.$type);
            }
        }
        return $exigences;
    }

    private static function typeDuVaisseau(int $vaisseauId): string {
        $lignes = MyPDO::getInstance()->query("SELECT type FROM vaisseau WHERE id=?",$vaisseauId);
        return count($lignes) === 0 ? '' : $lignes[0]->type;
    }

    public static function garantirCredits(Joueur $joueur): void {
        if(!$joueur->enTuto()){
            return;
        }
        $query = "SELECT COALESCE(SUM(cout), 0) AS total FROM production WHERE id_joueur=? AND id_vaisseau IS NULL";
        $besoin = (int) MyPDO::getInstance()->query($query,$joueur->id)[0]->total + self::coutDeLEtape($joueur);
        if($joueur->credits < $besoin){
            $joueur->crediter($besoin - $joueur->credits);
        }
    }

    private static function coutDeLEtape(Joueur $joueur): int {
        foreach(self::clesAutorisees($joueur) as $cle => $nombre){
            $batiment = self::suffixe($cle, self::CLE_CONSTRUIRE);
            if(isset(Batiment::CATALOGUE[$batiment])){
                return $nombre * Batiment::CATALOGUE[$batiment]['prix'];
            }
            $type = self::suffixe($cle, self::CLE_PRODUIRE);
            if(isset(Vaisseau::CATALOGUE[$type])){
                return $nombre * $joueur->prixVaisseau($type);
            }
            $role = self::suffixe($cle, self::CLE_RECRUTER);
            if(isset(Perso::ROLES[$role])){
                return Perso::ROLES[$role]['prix'];
            }
            if($cle === self::CLE_REPARER || $cle === self::CLE_RENFLOUER){
                return self::coutDeRemiseEnEtat($joueur);
            }
            if($cle === self::CLE_ACHETER_PALIER){
                return Technologie::prixDuSuivant($joueur);
            }
            if($cle === self::CLE_AMELIORER_STATION){
                return Station::PRIX[self::NIVEAUX_DE_STATION[$joueur->etape_tuto]];
            }
            if($cle === self::CLE_CAPTURER){
                return Perso::ROLES[Perso::ROLE_INFILTRATEUR]['prix'];
            }
        }
        return 0;
    }

    private static function suffixe(string $cle, string $prefixe): string {
        if(!str_starts_with($cle, $prefixe)){
            return '';
        }
        return substr($cle, strlen($prefixe));
    }

    private static function niveau(string $page, ?string $cle, ?string $consigne = null, ?int $requis = null, ?int $fiche = null): array {
        return array('page' => $page, 'cle' => $cle, 'consigne' => $consigne, 'requis' => $requis, 'fiche' => $fiche);
    }

    private static function routeVersPlanete(Planete $mere, string $cle, string $consigne, ?int $requis = null): array {
        return array(self::niveau(Page::COLONIES, self::CLE_PLANETE.$mere->id), self::niveau(Page::PLANETE, $cle, $consigne, $requis, $mere->id));
    }

    private static function consigneConstruire(Planete $planete, string $batiment): string {
        return 'Construisez 1 × '.Batiment::CATALOGUE[$batiment]['nom'].' sur '.$planete->nom.', '.self::UTILITE_BATIMENT[$batiment].'.';
    }

    private static function consigneDeStation(Planete $planete): string {
        if($planete->station_niveau === 0){
            return 'Construisez une station au-dessus de '.$planete->nom.' : les gros vaisseaux naissent en orbite.';
        }
        return 'Améliorez la station de '.$planete->nom.', pour produire un Restrictor.';
    }

    private static function consigneProduire(Planete $planete, string $type, int $nombre): string {
        return 'Produisez '.$nombre.' × '.Vaisseau::CATALOGUE[$type]['nom'].' sur '.$planete->nom.', '.self::UTILITE_UNITE[$type].'.';
    }

    private static function consigneEmbarquer(string $porteur, string $type, int $nombre): string {
        return 'Embarquez '.$nombre.' × '.Vaisseau::CATALOGUE[$type]['nom'].' dans '.self::PORTEURS[$porteur].', puis validez.';
    }

    // The slider gives the count wanted on board, then the single button applies it.
    private static function cleChargement(string $hote, string $type): string {
        return self::CLE_CURSEUR.self::CLE_EMBARQUER.$hote.'-'.$type.' '.self::CLE_EMBARQUER_VALIDER.$hote;
    }

    private static function cleChargementVaisseau(object $hote, string $type): string {
        return self::CLE_CURSEUR.self::CLE_EMBARQUER_VAISSEAU.$hote->id.'-'.$type.' '.self::CLE_EMBARQUER_VAISSEAU.$hote->id.' '.self::CLE_EMBARQUER_VALIDER.$hote->type;
    }

    private static function cleVoyager(string $type): string {
        return self::CLE_VOYAGER_VALIDER.$type.' '.self::CLE_VOYAGER.$type;
    }

    private static function explorationEnCours(Joueur $joueur): bool {
        $query = "SELECT COUNT(*) AS nombre FROM vaisseau WHERE id_joueur=? AND exploration=1 AND arrivee IS NOT NULL";
        return MyPDO::getInstance()->compter($query,$joueur->id) > 0;
    }

    private static function trajetVersLaCibleEnCours(Joueur $joueur): bool {
        return self::trajetEnCoursVers($joueur, self::planeteCible($joueur));
    }

    // While ships travel, the countdown waits on the map, where their move is drawn.
    private static function routeDuVoyage(): array {
        return array(self::niveau(Page::CARTE, null));
    }

    private static function trajetEnCoursVers(Joueur $joueur, Planete $destination): bool {
        $query = "SELECT COUNT(*) AS nombre FROM vaisseau WHERE id_joueur=? AND id_destination=? AND exploration=0 AND arrivee IS NOT NULL";
        return MyPDO::getInstance()->compter($query,$joueur->id,$destination->id) > 0;
    }

    private static function attendUneExplication(Joueur $joueur): bool {
        if($joueur->etape_tuto === self::ETAPE_EXPLORATION){
            return self::explorationEnCours($joueur);
        }
        return $joueur->etape_tuto === self::ETAPE_ENVOI && self::trajetVersLaCibleEnCours($joueur);
    }

    public static function explicationEnAttente(Joueur $joueur): bool {
        return $joueur->enTuto() && $joueur->tuto_explication_lue !== $joueur->etape_tuto && self::attendUneExplication($joueur);
    }

    private static function routeDeProduction(Planete $mere, string $type): array {
        if(self::nombreEnProduction($mere, $type) > 0){
            return array();
        }
        return self::routeVersPlanete($mere, self::CLE_PRODUIRE.$type, self::consigneProduire($mere, $type, 1));
    }

    private static function nombreEnProduction(Planete $planete, string $type): int {
        $nombre = 0;
        foreach(Vaisseau::enProduction($planete->id) as $ligne){
            if($ligne->type === $type){
                $nombre++;
            }
        }
        return $nombre;
    }

    private static function enProductionQuelconque(Planete $planete): bool {
        return count(Vaisseau::enProduction($planete->id)) > 0;
    }

    private static function nombreDeVaisseaux(Joueur $joueur, string $type, bool $embarques): int {
        $query = "SELECT COUNT(*) AS nombre FROM vaisseau WHERE id_joueur=? AND type=? AND id_hote IS " . ($embarques ? 'NOT ' : '') . "NULL";
        return MyPDO::getInstance()->compter($query,$joueur->id,$type);
    }

    private static function route(Joueur $joueur, string $page): array {
        if(self::explicationEnAttente($joueur)){
            return array(self::niveau($page, self::CLE_COMPRENDRE));
        }
        if($joueur->etape_tuto === self::ETAPE_BIENVENUE){
            return array(self::niveau(Page::PERSOS, null, 'Bienvenue à bord, amiral. Votre équipage vous attend.'));
        }
        if($joueur->etape_tuto === self::ETAPE_DIPLOMATIE){
            return self::routeDeDiplomatie($joueur);
        }
        $idPlanete = Planete::premiereGouvernee($joueur->id);
        if($idPlanete === null){
            return array();
        }
        $mere = new Planete($idPlanete);
        switch($joueur->etape_tuto){
            case self::ETAPE_USINE:
                return self::routeDeChantier($mere, Batiment::USINE_LEGERE);
            case self::ETAPE_RECONNAISSANCE:
                return self::routeDeProduction($mere, Vaisseau::RECONNAISSANCE);
            case self::ETAPE_EXPLORATION:
                return self::routeDExploration($joueur);
            case self::ETAPE_PREPARATION:
                return self::routeDePreparation($joueur, $mere);
            case self::ETAPE_FLOTTE:
                $cles = self::CLE_ENREGISTRER_FLOTTE.' '.self::CLE_CASE_FLOTTE.' '.self::CLE_CREER_FLOTTE;
                return array(self::niveau(Page::FLOTTES, $cles, 'Réunissez la frégate et la barge dans une flotte : elles voyageront ensemble.'));
            case self::ETAPE_ENVOI:
                return self::routeDEnvoi($joueur);
            case self::ETAPE_ASSAUT:
                return self::routeDeDebarquement(self::planeteCible($joueur));
            case self::ETAPE_ANALYSE:
                return self::routeDAnalyse($joueur);
            case self::ETAPE_ORBITE:
                return self::routeDOrbite($joueur);
            case self::ETAPE_BOMBARDEMENT:
                return self::routeDeBombardement($joueur, $mere);
            case self::ETAPE_REPARATION:
                return self::routeDeReparation($joueur, $mere);
            case self::ETAPE_ASSASSIN:
                return self::routeDEspion($joueur, $mere, Perso::ROLE_ASSASSIN, self::CLE_ASSASSIN, 'Notre assassin est sur place. Assassinez le gouverneur de '.self::planeteDeux($joueur)->nom.'.');
            case self::ETAPE_SABOTAGE:
                return self::routeDEspion($joueur, $mere, Perso::ROLE_SABOTEUR, self::CLE_SABOTER, 'Notre saboteur est sur place. Sabotez le bouclier planétaire de '.self::planeteDeux($joueur)->nom.'.');
            case self::ETAPE_CHASSEUR:
                return self::routeDeCapture($joueur, $mere);
            case self::ETAPE_HEROS:
                return self::routeDeRecrutement($joueur, $mere, Perso::ROLE_HEROS);
            case self::ETAPE_PALIER:
                return self::routeDePalier($joueur, $mere);
            case self::ETAPE_RESTRICTOR:
                return self::routeDeRestrictor($joueur, $mere);
            case self::ETAPE_CONQUETE:
                return self::routeDeConquete($joueur, $mere);
            case self::ETAPE_NOMMER:
                return self::routeDeNommage($joueur, $mere);
            case self::ETAPE_FERMES:
                return self::routeDesFermes($joueur);
        }
        return array(self::niveau($page, self::CLE_COMPRENDRE));
    }

    private static function routeDeDiplomatie(Joueur $joueur): array {
        if($joueur->giveMainPerso()->action_diplomatie !== null){
            return array();
        }
        return array(
            self::niveau(Page::PERSOS, self::CLE_UN_PERSO, 'Voici votre équipage. Ouvrez la fiche de votre perso : il va négocier pour nous.'),
            self::niveau(Page::PERSO, self::CLE_NEGOCIER, 'Lancez la diplomatie : une planète peut nous rejoindre sans combattre.'),
        );
    }

    private static function routeDeChantier(Planete $mere, string $batiment): array {
        if($mere->nombreEnConstruction($batiment) > 0){
            return array();
        }
        return self::routeVersPlanete($mere, self::CLE_CONSTRUIRE.$batiment, self::consigneConstruire($mere, $batiment));
    }

    private static function routeDExploration(Joueur $joueur): array {
        if(self::explorationEnCours($joueur)){
            return array();
        }
        return array(self::niveau(Page::FLOTTES, self::CLE_CHERCHER, 'Envoyez le vaisseau de reconnaissance chercher un système voisin.'));
    }

    private static function routeDePreparation(Joueur $joueur, Planete $mere): array {
        $action = self::actionDePreparation($joueur, $mere);
        if($action === null){
            return array();
        }
        return self::routeVersPlanete($mere, $action['cle'], $action['consigne'], $action['requis']);
    }

    private static function routeDEnvoi(Joueur $joueur): array {
        if(self::trajetVersLaCibleEnCours($joueur)){
            return self::routeDuVoyage();
        }
        $action = self::actionDEnvoi($joueur);
        $versLesFlottes = array(self::niveau(Page::FLOTTES, $action['cle'], $action['consigne'], $action['requis']));
        if($action['cle'] !== self::CLE_VOYAGER_FLOTTE){
            return $versLesFlottes;
        }
        return self::routeVersLaCarte($versLesFlottes, self::planeteCible($joueur));
    }

    private static function routeDAnalyse(Joueur $joueur): array {
        $deux = self::planeteDeux($joueur);
        if(self::trajetEnCoursVers($joueur, $deux)){
            return self::routeDuVoyage();
        }
        return self::routeDEnvoiVers($deux, self::CLE_VOYAGER.Vaisseau::RECONNAISSANCE, 'Envoyez le vaisseau de reconnaissance sur '.$deux->nom.' : il nous dira qui la défend.');
    }

    private static function routeDOrbite(Joueur $joueur): array {
        if(self::nombreDeVaisseaux($joueur, Vaisseau::CHASSEUR, true) > 0){
            return array(self::niveau(Page::FLOTTES, self::cleChargement(Vaisseau::FREGATE, Vaisseau::CHASSEUR), 'Débarquez les chasseurs de la frégate pour les envoyer seuls : '.self::VIDER_LE_CURSEUR, 0));
        }
        $deux = self::planeteDeux($joueur);
        if(self::trajetEnCoursVers($joueur, $deux)){
            return self::routeDuVoyage();
        }
        return self::routeDEnvoiVers($deux, self::cleVoyager(Vaisseau::CHASSEUR), 'Envoyez les chasseurs sur '.$deux->nom.', pour en chasser les vaisseaux ennemis.');
    }

    private static function routeDePalier(Joueur $joueur, Planete $mere): array {
        if(Commande::enCours($joueur, Commande::PALIER) !== null){
            return self::routeDAttente($mere);
        }
        $palierSuivant = $joueur->palier + 1;
        if(Technologie::achete($joueur)){
            return self::routeVersPlanete($mere, self::CLE_ACHETER_PALIER, 'Achetez le palier '.$palierSuivant.', pour débloquer de nouvelles unités.');
        }
        return self::routeDEspion($joueur, $mere, Perso::ROLE_INFILTRATEUR, self::CLE_VOLER, 'Notre infiltrateur est sur '.self::planeteDeux($joueur)->nom.'. Volez le palier '.$palierSuivant.', pour débloquer de nouvelles unités.');
    }

    private static function routeDeNommage(Joueur $joueur, Planete $mere): array {
        $renommable = self::planeteRenommable($joueur, $mere);
        if($renommable === null){
            return array();
        }
        return self::routeVersPlanete($renommable, self::CLE_RENOMMER_VALIDER.' '.self::CLE_RENOMMER, 'La planète '.$renommable->nom.' est à nous. Donnez-lui un nom.');
    }

    private static function routeDesFermes(Joueur $joueur): array {
        $aGarnir = self::planeteAGarnir($joueur);
        if($aGarnir === null){
            return array();
        }
        $cle = self::CLE_CONSTRUIRE.Batiment::FERME;
        return self::routeVersPlanete($aGarnir, self::CLE_CURSEUR.$cle.' '.$cle, 'Construisez des fermes sur '.$aGarnir->nom.', pour gagner plus de crédits.', $aGarnir->emplacementsLibres());
    }

    // First the button on the fleets page, then the planet on the map.
    private static function routeDEnvoiVers(Planete $destination, string $cle, string $consigne): array {
        return self::routeVersLaCarte(array(self::niveau(Page::FLOTTES, $cle, $consigne)), $destination);
    }

    // The arrow leads to the fleets page, and the button of the planet page works as well.
    private static function routeDeDebarquement(Planete $cible): array {
        $consigne = 'Nos barges sont au-dessus de '.$cible->nom.'. Débarquez les troupes pour prendre la planète.';
        return array(
            self::niveau(Page::FLOTTES, self::CLE_DEBARQUEMENT, $consigne),
            self::niveau(Page::PLANETE, self::CLE_DEBARQUEMENT, $consigne, null, $cible->id),
        );
    }

    // The galaxy button comes last: the arrow falls back on it only when the player opened another system.
    private static function clesDeCarte(Planete $planete): string {
        return self::CLE_SYSTEME.$planete->id_systeme.' '.self::CLE_PLANETE.$planete->id.' '.self::CLE_GALAXIE;
    }

    private static function routeVersLaCarte(array $route, Planete $cible): array {
        $route[] = self::niveau(Page::CARTE, self::clesDeCarte($cible), 'Choisissez '.$cible->nom.' sur la carte.');
        return $route;
    }

    private static function actionDePreparation(Joueur $joueur, Planete $mere): ?array {
        $sansStation = self::stationDeDemo($joueur, $mere);
        if($sansStation && $mere->station_fin === null){
            return array('cle' => self::CLE_AMELIORER_STATION, 'consigne' => self::consigneDeStation($mere), 'requis' => null);
        }
        if($mere->nombre(Batiment::ACADEMIE) + $mere->nombreEnConstruction(Batiment::ACADEMIE) < 1){
            return array('cle' => self::CLE_CONSTRUIRE.Batiment::ACADEMIE, 'consigne' => self::consigneConstruire($mere, Batiment::ACADEMIE), 'requis' => null);
        }
        if($sansStation || $mere->nombre(Batiment::ACADEMIE) < 1){
            return null;
        }
        $stock = Vaisseau::stock($mere->id, $joueur->id);
        foreach(self::requis() as $type => $minimum){
            $manquants = $minimum - ($stock[$type] ?? 0) - self::nombreEnProduction($mere, $type);
            if($manquants > 0){
                $cle = self::CLE_CURSEUR.self::CLE_PRODUIRE.$type.' '.self::CLE_PRODUIRE.$type;
                return array('cle' => $cle, 'consigne' => self::consigneProduire($mere, $type, $manquants), 'requis' => $manquants);
            }
        }
        if(self::enProductionQuelconque($mere)){
            return null;
        }
        return array('cle' => self::CLE_PRODUIRE.Vaisseau::TROUPE, 'consigne' => self::consigneProduire($mere, Vaisseau::TROUPE, 1), 'requis' => null);
    }

    private static function routeDeRecrutement(Joueur $joueur, Planete $mere, string $role): array {
        $enCours = $role === Perso::ROLE_HEROS ? Commande::enCours($joueur, Commande::HEROS) : Commande::enCours($joueur, Commande::PERSO, $role);
        if($enCours !== null){
            return self::routeDAttente($mere);
        }
        return self::routeVersPlanete($mere, self::CLE_RECRUTER.$role, 'Recrutez 1 × '.Perso::ROLES[$role]['nom'].' sur '.$mere->nom.', '.self::UTILITE_ROLE[$role].'.');
    }

    // The countdown waits on the planet, where its bar fills.
    private static function routeDAttente(Planete $mere): array {
        return array(self::niveau(Page::COLONIES, self::CLE_PLANETE.$mere->id), self::niveau(Page::PLANETE, null, null, null, $mere->id));
    }

    private static function routeDEspion(Joueur $joueur, Planete $mere, string $role, string $cleAction, string $consigneAction): array {
        if(!self::possedePerso($joueur, $role)){
            return self::routeDeRecrutement($joueur, $mere, $role);
        }
        $query = "SELECT id, embarque, arrivee, sur_planete, action_diplomatie FROM perso WHERE id_joueur=? AND role=? AND fin_mort IS NULL ORDER BY id LIMIT 1";
        $espion = MyPDO::getInstance()->query($query,$joueur->id,$role)[0] ?? null;
        $versLaFiche = array(self::niveau(Page::PERSOS, self::CLE_PERSO.$role));
        if($espion === null){
            return $versLaFiche;
        }
        $deux = self::planeteDeux($joueur);
        if((int) $espion->embarque === 1){
            return self::routeDEnvoiVers($deux, self::cleVoyager(Vaisseau::TRANSPORT_PERSO), 'Notre agent est à bord. Envoyez le transport sur '.$deux->nom.'.');
        }
        if($espion->arrivee !== null){
            return array();
        }
        // A mission under way waits on the specialist's sheet, where its story scrolls.
        if($espion->action_diplomatie !== null){
            return array_merge($versLaFiche, array(self::niveau(Page::PERSO, null, null, null, (int) $espion->id)));
        }
        if($deux !== null && (int) $espion->sur_planete === $deux->id){
            return array_merge($versLaFiche, array(self::niveau(Page::PERSO, $cleAction, $consigneAction, null, (int) $espion->id)));
        }
        if((Vaisseau::stockLibre((int) $espion->sur_planete, $joueur->id)[Vaisseau::TRANSPORT_PERSO] ?? 0) < 1){
            return self::routeDeProduction($mere, Vaisseau::TRANSPORT_PERSO);
        }
        return array_merge($versLaFiche, array(self::niveau(Page::PERSO, self::CLE_EMBARQUER_PERSO, 'Embarquez le '.mb_strtolower(Perso::ROLES[$role]['nom']).' dans un transport : il doit aller sur place.', null, (int) $espion->id)));
    }

    private static function routeDeCapture(Joueur $joueur, Planete $mere): array {
        if($joueur->tuto_agent === null){
            return array();
        }
        if(!self::possedePerso($joueur, Perso::ROLE_CHASSEUR)){
            return self::routeDeRecrutement($joueur, $mere, Perso::ROLE_CHASSEUR);
        }
        $query = "SELECT id, action_diplomatie FROM perso WHERE id_joueur=? AND role=? AND sur_planete=? AND fin_mort IS NULL AND arrivee IS NULL AND embarque=0 ORDER BY id LIMIT 1";
        $chasseur = MyPDO::getInstance()->query($query,$joueur->id,Perso::ROLE_CHASSEUR,$joueur->tuto_agent)[0] ?? null;
        if($chasseur === null){
            return array();
        }
        $versLaFiche = array(self::niveau(Page::PERSOS, self::CLE_PERSO.Perso::ROLE_CHASSEUR));
        // The hunt under way waits on the hunter's sheet, where its story scrolls.
        if($chasseur->action_diplomatie !== null){
            return array_merge($versLaFiche, array(self::niveau(Page::PERSO, null, null, null, (int) $chasseur->id)));
        }
        return array_merge($versLaFiche, array(self::niveau(Page::PERSO, self::CLE_CAPTURER, 'Un infiltrateur ennemi se cache chez nous. Capturez-le.', null, (int) $chasseur->id)));
    }

    public static function volScripte(Joueur $joueur, Planete $planete): bool {
        return $joueur->enTuto() && $joueur->etape_tuto === self::ETAPE_PALIER && $planete->id === self::planeteDeux($joueur)->id;
    }

    private static function actionDEnvoi(Joueur $joueur): array {
        $troupes = self::TROUPES_REQUISES - self::nombreDeVaisseaux($joueur, Vaisseau::TROUPE, true);
        if($troupes > 0){
            return self::actionDeChargement($joueur, Vaisseau::BARGE, Vaisseau::TROUPE, $troupes);
        }
        $chasseurs = self::CHASSEURS_REQUIS - self::nombreDeVaisseaux($joueur, Vaisseau::CHASSEUR, true);
        if($chasseurs > 0){
            return self::actionDeChargement($joueur, Vaisseau::FREGATE, Vaisseau::CHASSEUR, $chasseurs);
        }
        return array('cle' => self::CLE_VOYAGER_FLOTTE, 'consigne' => 'Envoyez la flotte sur '.self::planeteCible($joueur)->nom.', pour prendre la planète.', 'requis' => null);
    }

    private static function actionDeChargement(Joueur $joueur, string $porteur, string $type, int $manquants): array {
        return array(
            'cle' => self::cleChargement($porteur, $type),
            'consigne' => self::consigneEmbarquer($porteur, $type, $manquants),
            'requis' => self::embarquesSur($joueur, $type, $porteur) + $manquants,
        );
    }

    private static function routeDeBombardement(Joueur $joueur, Planete $mere): array {
        $deux = self::planeteDeux($joueur);
        if(self::trajetEnCoursVers($joueur, $deux)){
            return self::routeDuVoyage();
        }
        $bombardementPret = Combat::raisonPasDeBombardement($joueur, $deux) === null;
        if($deux->canon > 0){
            if($bombardementPret){
                return self::routeVersLeBombardement('Bombardez le canon de '.$deux->nom.' : tant qu\'il tient, nos troupes ne débarquent pas.');
            }
            return self::routeDEnvoiVers($deux, self::CLE_VOYAGER_FLOTTE, 'Envoyez la flotte sur '.$deux->nom.', pour détruire son canon.');
        }
        if(self::nombreDeVaisseaux($joueur, Vaisseau::BOMBARDIER, false) < 1){
            return self::routeDeProduction($mere, Vaisseau::BOMBARDIER);
        }
        if($bombardementPret){
            return self::routeVersLeBombardement('Bombardez le bouclier de '.$deux->nom.' : tant qu\'il tient, nos troupes ne débarquent pas.');
        }
        return self::routeDEnvoiVers($deux, self::cleVoyager(Vaisseau::BOMBARDIER), 'Envoyez le Bombardier sur '.$deux->nom.', pour briser son bouclier.');
    }

    private static function routeVersLeBombardement(string $consigne): array {
        return array(self::niveau(Page::FLOTTES, Combat::ACTION_BOMBARDER, $consigne));
    }

    private static function flotteDuTuto(Joueur $joueur): ?Flotte {
        $lignes = Flotte::liste($joueur->id);
        return count($lignes) === 0 ? null : new Flotte($lignes[0]->id);
    }

    private static function routeDeReparation(Joueur $joueur, Planete $mere): array {
        $flotte = self::flotteDuTuto($joueur);
        if($flotte === null || $flotte->planeteAuRepos() === null){
            return array();
        }
        if($flotte->planeteAuRepos() !== $mere->id){
            return self::routeDEnvoiVers($mere, self::CLE_VOYAGER_FLOTTE, 'La flotte est abîmée. Ramenez-la sur '.$mere->nom.'.');
        }
        if(count(Vaisseau::reparables($joueur, $mere)) > 0){
            return array(self::niveau(Page::FLOTTES, self::CLE_REPARER, 'Réparez la flotte avant le prochain combat.'));
        }
        if(count(Vaisseau::besoinsRenflouement($joueur, $flotte)) > 0){
            return array(self::niveau(Page::FLOTTES, self::CLE_RENFLOUER, 'Renflouez la flotte, pour remplacer les unités perdues.'));
        }
        return array();
    }

    private static function flotteReparee(Joueur $joueur): bool {
        $flotte = self::flotteDuTuto($joueur);
        if($flotte === null){
            return true;
        }
        foreach($flotte->vaisseaux() as $vaisseau){
            if((int) $vaisseau->degats > 0){
                return false;
            }
        }
        $query = "SELECT COUNT(*) AS nombre FROM production p JOIN vaisseau v ON v.id=p.id_hote WHERE v.id_flotte=?";
        if(MyPDO::getInstance()->compter($query,$flotte->id) > 0){
            return false;
        }
        return $flotte->planeteAuRepos() !== null && count(Vaisseau::besoinsRenflouement($joueur, $flotte)) === 0;
    }

    private static function coutDeRemiseEnEtat(Joueur $joueur): int {
        $flotte = self::flotteDuTuto($joueur);
        if($flotte === null){
            return 0;
        }
        $cout = 0;
        foreach($flotte->vaisseaux() as $vaisseau){
            $cout += Vaisseau::coutReparation($joueur, new Planete((int) $vaisseau->id_planete), $vaisseau);
            $embarques = Vaisseau::embarques((int) $vaisseau->id);
            foreach(Vaisseau::RENFLOUABLES as $type){
                $cout += Vaisseau::placeLibre($vaisseau->type, Vaisseau::CAPACITES_EMBARQUABLES[$type], $joueur->id_camp, $embarques) * $joueur->prixVaisseau($type);
            }
        }
        return $cout;
    }

    private static function routeDeStation(Planete $mere): array {
        if($mere->station_fin !== null){
            return array();
        }
        return self::routeVersPlanete($mere, self::CLE_AMELIORER_STATION, self::consigneDeStation($mere));
    }

    private static function routeDeRestrictor(Joueur $joueur, Planete $mere): array {
        if(self::stationDeDemo($joueur, $mere)){
            return self::routeDeStation($mere);
        }
        if(self::nombreDeVaisseaux($joueur, Vaisseau::RESTRICTOR, false) < 1){
            return self::routeDeProduction($mere, Vaisseau::RESTRICTOR);
        }
        $heros = self::herosAEmbarquer($joueur);
        if($heros !== null){
            return self::routeDuHerosABord($heros);
        }
        $deux = self::planeteDeux($joueur);
        $trois = self::planeteTrois($joueur);
        if(self::trajetEnCoursVers($joueur, $deux) || self::trajetEnCoursVers($joueur, $trois)){
            return self::routeDuVoyage();
        }
        if(!self::restrictorSur($joueur, $deux)){
            return self::routeDEnvoiVers($deux, self::cleVoyager(Vaisseau::RESTRICTOR), 'Envoyez le Restrictor sur '.$deux->nom.'.');
        }
        $capacite = Vaisseau::capacite(Vaisseau::RESTRICTOR, Vaisseau::CAPACITE_CHASSEURS, $joueur->id_camp);
        $chasseurs = $capacite - self::embarquesSur($joueur, Vaisseau::CHASSEUR, Vaisseau::RESTRICTOR);
        if($chasseurs > 0){
            return array(self::niveau(Page::FLOTTES, self::cleChargement(Vaisseau::RESTRICTOR, Vaisseau::CHASSEUR), self::consigneEmbarquer(Vaisseau::RESTRICTOR, Vaisseau::CHASSEUR, $chasseurs), $capacite));
        }
        return self::routeDEnvoiVers($trois, self::cleVoyager(Vaisseau::RESTRICTOR), 'Ses chasseurs sont à bord. Envoyez le Restrictor sur '.$trois->nom.'.');
    }

    private static function routeDuHerosABord(object $heros): array {
        $force = (int) $heros->FO;
        $bonus = Perso::bonusDeHeros($force, Combat::HEROS_BONUS_PAR_ETOILE_POURCENT) + Heros::bonusDeFlotte(array(Heros::fiche($heros->heros, $force)));
        $consigne = 'Embarquez '.$heros->nom.' dans le Restrictor : +'.$bonus.ESPACE_INSECABLE.'% de puissance au combat.';
        return array(
            self::niveau(Page::PERSOS, self::CLE_PERSO.Perso::ROLE_HEROS),
            self::niveau(Page::PERSO, self::CLE_MONTER.Vaisseau::RESTRICTOR, $consigne, null, (int) $heros->id),
        );
    }

    // Only a free hero in orbit with a resting Restrictor boards, and only while no hero is aboard one yet.
    private static function herosAEmbarquer(Joueur $joueur): ?object {
        $db = MyPDO::getInstance();
        $query = "SELECT COUNT(*) AS nombre FROM perso p JOIN vaisseau v ON v.id=p.id_vaisseau WHERE p.id_joueur=? AND p.role=? AND v.type=?";
        $aBord = $db->compter($query,$joueur->id,Perso::ROLE_HEROS,Vaisseau::RESTRICTOR);
        if($aBord > 0){
            return null;
        }
        $query = "SELECT p.id, p.nom, p.FO, p.heros
            FROM perso p
            JOIN vaisseau v ON v.id_planete=p.sur_planete AND v.id_joueur=p.id_joueur
            WHERE p.id_joueur=? AND p.role=? AND p.embarque=0 AND p.arrivee IS NULL AND p.action_diplomatie IS NULL AND p.fin_mort IS NULL
            AND (p.fin_prison IS NULL OR p.fin_prison<=?) AND v.type=? AND v.arrivee IS NULL
            ORDER BY p.id LIMIT 1";
        return $db->query($query,$joueur->id,Perso::ROLE_HEROS,Tools::now(),Vaisseau::RESTRICTOR)[0] ?? null;
    }

    private static function phraseRevenuParMinute(Joueur $joueur): string {
        $revenu = $joueur->revenuNet();
        $parMinute = intdiv($revenu, Joueur::MINUTES_PAR_HEURE);
        return 'Revenu : '.sprintf('%+d', $revenu).ESPACE_INSECABLE.'cr/h, versé chaque minute (environ '.$parMinute.ESPACE_INSECABLE.'cr).';
    }

    private static function primeDe(int $cout): int {
        return intdiv($cout * (Planete::PERCENT + self::PRIME_MARGE_POURCENT) + Planete::PERCENT - 1, Planete::PERCENT);
    }

    private static function planetesDuSecteur(Joueur $joueur): array {
        $planetes = array();
        foreach(array(self::planeteCible($joueur), self::planeteDeux($joueur), self::planeteTrois($joueur)) as $planete){
            if($planete !== null){
                $planetes[$planete->id] = $planete;
            }
        }
        return array_values($planetes);
    }

    // Ungoverned planets rebuild their defenses every hour, which would hide the landing the mission promises.
    private static function garderPresqueSansDefense(Joueur $joueur): void {
        $aPrendre = array();
        foreach(array(self::planeteDeux($joueur), self::planeteTrois($joueur)) as $planete){
            if($planete->gouverneur !== $joueur->id){
                $aPrendre[] = $planete;
            }
        }
        self::reduireALaGarnison($aPrendre);
    }

    // Without a single defender, the landing would be over before its first turn.
    private static function reduireALaGarnison(array $planetes): void {
        foreach($planetes as $planete){
            $query = "UPDATE planete
                SET id_camp=?, camp_origine=id_camp, gouverneur=0, pnj_endurance=NULL, flotte_ia=0, " . Batiment::sqlRases() . ", bouclier=0, canon=0, troupes=?, defense_maj=?
                WHERE id=?";
            MyPDO::getInstance()->query($query,Camp::PIRATES,Univers::TUTO_TROUPES,Tools::now(),$planete->id);
        }
    }

    private static function bargeSur(Joueur $joueur, Planete $planete): ?object {
        $query = "SELECT id FROM vaisseau WHERE id_joueur=? AND type=? AND id_planete=? AND arrivee IS NULL AND id_flotte IS NULL ORDER BY id LIMIT 1";
        return MyPDO::getInstance()->query($query,$joueur->id,Vaisseau::BARGE,$planete->id)[0] ?? null;
    }

    private static function barges(Joueur $joueur): array {
        $query = "SELECT b.id, b.type, b.id_planete, b.id_flotte, b.arrivee, (SELECT COUNT(*) FROM vaisseau t WHERE t.id_hote=b.id AND t.type=?) AS troupes
            FROM vaisseau b
            WHERE b.id_joueur=? AND b.type=?
            ORDER BY b.id";
        return MyPDO::getInstance()->query($query,Vaisseau::TROUPE,$joueur->id,Vaisseau::BARGE);
    }

    // Among the barges at rest: a loaded one first, else one already on the planet of departure.
    private static function bargeAPrendre(array $barges, Planete $depart): ?object {
        $choisie = null;
        foreach($barges as $barge){
            if($barge->arrivee !== null){
                continue;
            }
            if((int) $barge->troupes > 0){
                return $barge;
            }
            $auDepart = (int) $barge->id_planete === $depart->id;
            if($choisie === null || ($auDepart && (int) $choisie->id_planete !== $depart->id)){
                $choisie = $barge;
            }
        }
        return $choisie;
    }

    private static function porteurDeTroupes(Joueur $joueur, Planete $planete): ?object {
        $query = "SELECT h.id, h.nom, h.type
            FROM vaisseau h
            WHERE h.id_joueur=? AND h.id_planete=? AND h.arrivee IS NULL AND h.type<>? AND EXISTS (SELECT 1 FROM vaisseau e WHERE e.id_hote=h.id AND e.type=?)
            ORDER BY h.id LIMIT 1";
        return MyPDO::getInstance()->query($query,$joueur->id,$planete->id,Vaisseau::BARGE,Vaisseau::TROUPE)[0] ?? null;
    }

    private static function routeDeConquete(Joueur $joueur, Planete $mere): array {
        $cible = self::planeteDeux($joueur);
        $depart = $mere;
        if($cible->gouverneur === $joueur->id){
            $depart = $cible;
            $cible = self::planeteTrois($joueur);
        }
        if(Vaisseau::troupesEnBarge($cible->id, $joueur->id) > 0){
            return self::routeDeDebarquement($cible);
        }
        if(self::trajetEnCoursVers($joueur, $cible)){
            return self::routeDuVoyage();
        }
        $barges = self::barges($joueur);
        if(count($barges) === 0){
            return self::routeDeProduction($mere, Vaisseau::BARGE);
        }
        $barge = self::bargeAPrendre($barges, $depart);
        if($barge === null){
            return array();
        }
        if($barge->id_flotte !== null){
            $cles = self::CLE_CASE_VAISSEAU.$barge->id.' '.self::CLE_VALIDER_FLOTTE.$barge->id_flotte.' '.self::CLE_MODIFIER_FLOTTE.$barge->id_flotte;
            return array(self::niveau(Page::FLOTTES, $cles, 'Sortez la barge de la flotte, pour l\'envoyer seule.'));
        }
        if((int) $barge->troupes > 0){
            return self::routeDEnvoiVers($cible, self::CLE_VOYAGER_VAISSEAU.$barge->id, 'Envoyez la barge sur '.$cible->nom.' : ses troupes prendront la planète.');
        }
        return self::routePourChargerLaBarge($joueur, $barge, $mere);
    }

    // An empty barge takes the troops at hand, else those of a neighbour ship, else goes home to get new ones.
    private static function routePourChargerLaBarge(Joueur $joueur, object $barge, Planete $mere): array {
        $planete = new Planete((int) $barge->id_planete);
        if((Vaisseau::stockLibre($planete->id, $joueur->id)[Vaisseau::TROUPE] ?? 0) > 0){
            return array(self::niveau(Page::FLOTTES, self::cleChargementVaisseau($barge, Vaisseau::TROUPE), self::consigneEmbarquer(Vaisseau::BARGE, Vaisseau::TROUPE, 1), 1));
        }
        $porteur = self::porteurDeTroupes($joueur, $planete);
        if($porteur !== null){
            return array(self::niveau(Page::FLOTTES, self::cleChargementVaisseau($porteur, Vaisseau::TROUPE), 'Débarquez les troupes de '.$porteur->nom.' pour les passer dans la barge : '.self::VIDER_LE_CURSEUR, 0));
        }
        if($planete->id === $mere->id){
            return self::routeDeProduction($mere, Vaisseau::TROUPE);
        }
        return self::routeDEnvoiVers($mere, self::CLE_VOYAGER_VAISSEAU.$barge->id, 'Ramenez la barge sur '.$mere->nom.', pour y embarquer des troupes.');
    }

    private static function envoyerRenfort(Joueur $joueur): void {
        $deux = self::planeteDeux($joueur);
        if($deux->gouverneur !== $joueur->id || self::planeteTrois($joueur)->gouverneur === $joueur->id || self::bargeSur($joueur, $deux) === null){
            return;
        }
        if(Vaisseau::troupesEnBarge($deux->id, $joueur->id) + (Vaisseau::stockLibre($deux->id, $joueur->id)[Vaisseau::TROUPE] ?? 0) > 0){
            return;
        }
        MyPDO::getInstance()->query("INSERT INTO vaisseau (id_joueur,id_planete,type,creato) VALUES (?,?,?,?)",$joueur->id,$deux->id,Vaisseau::TROUPE,Tools::now());
        Tools::addMessage('Tutoriel : un renfort de troupes vous attend sur '.$deux->nom.'.');
    }

    private static function planeteRenommable(Joueur $joueur, Planete $mere): ?Planete {
        foreach(array_merge(array(self::planeteDeux($joueur), self::planeteTrois($joueur), self::planeteCible($joueur)), array($mere)) as $planete){
            if($planete !== null && $planete->peutEtreRenommee($joueur)){
                return $planete;
            }
        }
        return null;
    }

    private static function fermesManquantes(Joueur $joueur): int {
        $manquantes = 0;
        foreach(self::planetesDuSecteur($joueur) as $planete){
            $manquantes += $planete->slot - $planete->nombre(Batiment::FERME);
        }
        return $manquantes;
    }

    private static function planeteAGarnir(Joueur $joueur): ?Planete {
        foreach(self::planetesDuSecteur($joueur) as $planete){
            if($planete->gouverneur !== $joueur->id || $planete->emplacementsLibres() > 0){
                return $planete;
            }
        }
        return null;
    }

    private static function planeteSansFermes(Joueur $joueur): ?Planete {
        foreach(self::planetesDuSecteur($joueur) as $planete){
            if($planete->gouverneur !== $joueur->id || $planete->nombre(Batiment::FERME) < $planete->slot){
                return $planete;
            }
        }
        return null;
    }

    private static function remplacerParDesFermes(Joueur $joueur): void {
        foreach(self::planetesDuSecteur($joueur) as $planete){
            foreach(array_keys(Batiment::CATALOGUE) as $batiment){
                if($batiment === Batiment::FERME || $planete->nombre($batiment) < 1){
                    continue;
                }
                $joueur->crediter($planete->nombre($batiment) * Batiment::remboursement($batiment));
                MyPDO::getInstance()->query("UPDATE planete SET $batiment=0 WHERE id=?",$planete->id);
            }
        }
    }

    private static function restrictorSur(Joueur $joueur, ?Planete $planete): bool {
        if($planete === null){
            return false;
        }
        $query = "SELECT COUNT(*) AS nombre FROM vaisseau WHERE id_joueur=? AND type=? AND id_planete=? AND arrivee IS NULL";
        return MyPDO::getInstance()->compter($query,$joueur->id,Vaisseau::RESTRICTOR,$planete->id) > 0;
    }

    private static function embarquesSur(Joueur $joueur, string $type, string $hote): int {
        $query = "SELECT COUNT(*) AS nombre FROM vaisseau embarque JOIN vaisseau hote ON hote.id=embarque.id_hote WHERE embarque.id_joueur=? AND embarque.type=? AND hote.type=?";
        return MyPDO::getInstance()->compter($query,$joueur->id,$type,$hote);
    }

    private static function garnirPlaneteDeux(Joueur $joueur): void {
        $deux = self::planeteDeux($joueur);
        if(!self::restrictorSur($joueur, $deux)){
            return;
        }
        $presents = (Vaisseau::stockLibre($deux->id, $joueur->id)[Vaisseau::CHASSEUR] ?? 0) + self::embarquesSur($joueur, Vaisseau::CHASSEUR, Vaisseau::RESTRICTOR);
        for($i = $presents; $i < Vaisseau::capacite(Vaisseau::RESTRICTOR, Vaisseau::CAPACITE_CHASSEURS, $joueur->id_camp); $i++){
            MyPDO::getInstance()->query("INSERT INTO vaisseau (id_joueur,id_planete,type,creato) VALUES (?,?,?,?)",$joueur->id,$deux->id,Vaisseau::CHASSEUR,Tools::now());
        }
    }

    private static function planeteDeux(Joueur $joueur): ?Planete {
        $query = "SELECT id FROM planete WHERE id_systeme=? AND id<>? ORDER BY id LIMIT 1";
        $ligne = MyPDO::getInstance()->query($query,$joueur->id_systeme_voisin,self::planeteCible($joueur)->id)[0] ?? null;
        if($ligne === null){
            $idPlanete = Planete::premiereGouvernee($joueur->id);
            $ligne = $idPlanete === null ? null : Ia::sourceLaPlusProche($joueur, new Planete($idPlanete), array(Camp::PIRATES));
        }
        return $ligne === null ? null : new Planete($ligne->id);
    }

    private static function planeteTrois(Joueur $joueur): ?Planete {
        $deux = self::planeteDeux($joueur);
        $query = "SELECT id FROM planete WHERE id_systeme=? AND id<>? AND id<>? ORDER BY id LIMIT 1";
        $ligne = MyPDO::getInstance()->query($query,$joueur->id_systeme_voisin,self::planeteCible($joueur)->id,$deux === null ? 0 : $deux->id)[0] ?? null;
        return $ligne === null ? $deux : new Planete($ligne->id);
    }

    private static function preparerPlaneteDeux(Joueur $joueur): void {
        $cible = self::planeteDeux($joueur);
        if($cible === null){
            return;
        }
        $query = "UPDATE planete
            SET id_camp=?, camp_origine=id_camp, gouverneur=0, pnj_endurance=?, flotte_ia=?,
            " . Batiment::sqlRases(array(Batiment::BOUCLIER_PLANETAIRE)) . ", nb_bouclier_planetaire=1, bouclier=?, canon=?, troupes=?, defense_maj=NULL
            WHERE id=?";
        $bouclier = Planete::bouclierDeBase($cible->slot) + Planete::BOUCLIER_PAR_STRUCTURE;
        $canon = Planete::canonDeBase($cible->slot);
        $troupes = Planete::troupesDeBase($cible->slot);
        MyPDO::getInstance()->query($query,Camp::PIRATES,self::GOUVERNEUR_ETOILES,self::ORBITE_CHASSEURS,$bouclier,$canon,$troupes,$cible->id);
        Decouverte::ajouter($joueur->id, $cible->id_systeme);
    }

    private static function lancerFlotteReduite(Joueur $joueur): void {
        $cible = self::planeteTrois($joueur);
        if($cible === null){
            return;
        }
        $query = "UPDATE planete
            SET id_camp=?, camp_origine=id_camp, gouverneur=0, pnj_endurance=NULL, flotte_ia=?, " . Batiment::sqlRases() . ", bouclier=0, canon=0,
            troupes=0, defense_maj=COALESCE(defense_maj, ?)
            WHERE id=?";
        MyPDO::getInstance()->query($query,Camp::PIRATES,self::FLOTTE_REDUITE,Tools::now(),$cible->id);
        Decouverte::ajouter($joueur->id, $cible->id_systeme);
    }

    private static function entrerDansEtape(Joueur $joueur, int $etape): void {
        if($etape === Joueur::TUTO_END_STEP){
            self::terminer($joueur);
            return;
        }
        $sansChasseur = $etape === self::ETAPE_CHASSEUR && !in_array($joueur->id_camp, Perso::CAMPS_CHASSEURS, true);
        if($sansChasseur || $etape === self::ETAPE_MENACE_RETIREE){
            return;
        }
        self::preparerEtape($joueur, $etape);
        $joueur->crediter(self::primeDEntree($joueur, $etape));
        Tools::addMessage(self::MESSAGES_D_ENTREE[$etape] ?? self::ETAPE_REUSSIE);
        if($etape === self::ETAPE_CHASSEUR){
            self::annoncerInfiltrateur($joueur);
        }
    }

    private static function preparerEtape(Joueur $joueur, int $etape): void {
        switch($etape){
            case self::ETAPE_ANALYSE:
                self::preparerPlaneteDeux($joueur);
                break;
            case self::ETAPE_RESTRICTOR:
                Technologie::fixer($joueur, Technologie::palierRequis(Vaisseau::RESTRICTOR));
                self::lancerFlotteReduite($joueur);
                break;
            case self::ETAPE_CONQUETE:
                self::reduireALaGarnison(array(self::planeteDeux($joueur), self::planeteTrois($joueur)));
                break;
            case self::ETAPE_FERMES:
                self::remplacerParDesFermes($joueur);
                break;
        }
    }

    // Enough credits for what the step asks, so that nobody gets stuck waiting for money.
    private static function primeDEntree(Joueur $joueur, int $etape): int {
        switch($etape){
            case self::ETAPE_PREPARATION:
                return self::PRIME_CREDITS;
            case self::ETAPE_BOMBARDEMENT:
                return self::primeDe($joueur->prixVaisseau(Vaisseau::BOMBARDIER));
            case self::ETAPE_REPARATION:
                return self::primeDe(self::coutDeRemiseEnEtat($joueur));
            case self::ETAPE_ASSASSIN:
                return self::PRIME_ASSASSIN;
            case self::ETAPE_HEROS:
                return self::PRIME_HEROS;
            case self::ETAPE_RESTRICTOR:
                return self::PRIME_RESTRICTOR;
            case self::ETAPE_CONQUETE:
                return self::primeDe($joueur->prixVaisseau(Vaisseau::BARGE) + $joueur->prixVaisseau(Vaisseau::TROUPE));
            case self::ETAPE_FERMES:
                return self::primeDe(self::fermesManquantes($joueur) * Batiment::CATALOGUE[Batiment::FERME]['prix']);
        }
        return 0;
    }

    private static function annoncerInfiltrateur(Joueur $joueur): void {
        $mere = new Planete(Planete::premiereGouvernee($joueur->id));
        MyPDO::getInstance()->query("UPDATE joueur SET tuto_agent=? WHERE id=?",$mere->id,$joueur->id);
        $joueur->load($joueur->id);
        Tools::addMessage('Tutoriel : un infiltrateur ennemi est repéré sur '.$mere->nom.'.');
    }

    private static function terminer(Joueur $joueur): void {
        $db = MyPDO::getInstance();
        $db->query("UPDATE joueur SET fin_tuto=? WHERE id=?",Tools::now(),$joueur->id);
        $db->query("UPDATE planete SET revolte_maj=? WHERE gouverneur=?",Tools::now(),$joueur->id);
        if($joueur->palier > Technologie::PALIER_DEPART){
            Technologie::fixer($joueur, Technologie::PALIER_DEPART);
            Tools::addInfo('Sabotage', 'Des saboteurs ont détruit vos plans : retour au palier '.Technologie::PALIER_DEPART.'.', Technologie::ILLUSTRATION_SABOTAGE);
        }
        Tools::addMessage('Tutoriel terminé : vous avez appris toutes les mécaniques du jeu. '.self::phraseRevenuParMinute($joueur));
    }

    private static function objectifAtteint(Joueur $joueur): bool {
        $db = MyPDO::getInstance();
        switch($joueur->etape_tuto){
            case self::ETAPE_USINE:
                $query = "SELECT COUNT(*) AS nombre FROM planete WHERE gouverneur=? AND " . Batiment::USINE_LEGERE . ">=1";
                return $db->compter($query,$joueur->id) > 0;
            case self::ETAPE_RECONNAISSANCE:
                $query = "SELECT COUNT(*) AS nombre FROM vaisseau WHERE id_joueur=? AND type=?";
                return $db->compter($query,$joueur->id,Vaisseau::RECONNAISSANCE) > 0;
            case self::ETAPE_EXPLORATION:
                return Decouverte::existe($joueur->id, $joueur->id_systeme_voisin);
            case self::ETAPE_FLOTTE:
                $query = "SELECT COUNT(*) AS nombre FROM flotte WHERE id_joueur=?";
                return $db->compter($query,$joueur->id) > 0;
            case self::ETAPE_ANALYSE:
                return Analyse::derniere($joueur->id, self::planeteDeux($joueur)->id) !== null;
            case self::ETAPE_ORBITE:
                return array_sum(Combat::defenseurs(self::planeteDeux($joueur))) === 0;
            case self::ETAPE_BOMBARDEMENT:
                $deux = self::planeteDeux($joueur);
                return $deux->bouclier + $deux->canon === 0;
            case self::ETAPE_REPARATION:
                return self::flotteReparee($joueur);
            case self::ETAPE_ASSASSIN:
                return self::planeteDeux($joueur)->pnj_endurance === null;
            case self::ETAPE_SABOTAGE:
                return self::planeteDeux($joueur)->nb_bouclier_planetaire === 0;
            case self::ETAPE_CHASSEUR:
                return $joueur->tuto_agent === null;
            case self::ETAPE_HEROS:
                return self::possedePerso($joueur, Perso::ROLE_HEROS);
            case self::ETAPE_PALIER:
                return $joueur->palier > Technologie::PALIER_DEPART;
            case self::ETAPE_MENACE_RETIREE:
                return true;
            case self::ETAPE_CONQUETE:
                return self::planeteDeux($joueur)->gouverneur === $joueur->id && self::planeteTrois($joueur)->gouverneur === $joueur->id;
            case self::ETAPE_NOMMER:
                return $db->compter("SELECT COUNT(*) AS nombre FROM planete WHERE gouverneur=? AND nom_origine IS NOT NULL",$joueur->id) > 0;
            case self::ETAPE_FERMES:
                return self::planeteSansFermes($joueur) === null;
            case self::ETAPE_RESTRICTOR:
                return (int) $db->query("SELECT tuto_aneantie FROM joueur WHERE id=?",$joueur->id)[0]->tuto_aneantie === 1;
            case self::ETAPE_PREPARATION:
                $query = "SELECT type, COUNT(*) AS nombre FROM vaisseau WHERE id_joueur=? GROUP BY type";
                return self::atteint($db->query($query,$joueur->id), self::requis());
            case self::ETAPE_ENVOI:
                $cible = self::planeteCible($joueur);
                $query = "SELECT type, COUNT(*) AS nombre FROM vaisseau WHERE id_joueur=? AND id_planete=? AND arrivee IS NULL GROUP BY type";
                return Vaisseau::troupesEnBarge($cible->id, $joueur->id) > 0 && self::atteint($db->query($query,$joueur->id,$cible->id), array(Vaisseau::CHASSEUR => 1));
            case self::ETAPE_ASSAUT:
                return self::planeteCible($joueur)->gouverneur === $joueur->id;
        }
        return false;
    }

    public static function accelerer(int $secondes): int {
        return intdiv($secondes, self::DIVISEUR_DUREES_DEMO);
    }

    public static function batimentsDeDemo(Joueur $joueur, Planete $planete, string $batiment): int {
        if(!$joueur->enTuto()){
            return 0;
        }
        if(in_array($batiment, self::BATIMENTS_DE_DEMO[$joueur->etape_tuto] ?? array(), true)){
            return max(0, 1 - $planete->nombre($batiment) - $planete->nombreEnConstruction($batiment));
        }
        if($joueur->etape_tuto === self::ETAPE_FERMES && $batiment === Batiment::FERME && self::estDuSecteur($joueur, $planete)){
            return max(0, $planete->slot - $planete->nombre($batiment) - $planete->nombreEnConstruction($batiment));
        }
        return 0;
    }

    // The station still lacks the level that the step asks for.
    public static function stationDeDemo(Joueur $joueur, Planete $planete): bool {
        return $joueur->enTuto() && $planete->station_niveau < (self::NIVEAUX_DE_STATION[$joueur->etape_tuto] ?? 0);
    }

    public static function vaisseauxDeDemo(Joueur $joueur, string $type): int {
        if(!$joueur->enTuto()){
            return 0;
        }
        $demandes = self::vaisseauxDemandes($joueur->etape_tuto);
        if(!isset($demandes[$type])){
            return 0;
        }
        $db = MyPDO::getInstance();
        $possedes = $db->compter("SELECT COUNT(*) AS nombre FROM vaisseau WHERE id_joueur=? AND type=?",$joueur->id,$type);
        $query = "SELECT COUNT(*) AS nombre FROM production WHERE id_joueur=? AND type=? AND id_vaisseau IS NULL AND id_hote IS NULL";
        $enProduction = $db->compter($query,$joueur->id,$type);
        return max(0, $demandes[$type] - $possedes - $enProduction);
    }

    public static function reparationDeDemo(Joueur $joueur): bool {
        return $joueur->enTuto() && $joueur->etape_tuto === self::ETAPE_REPARATION;
    }

    public static function trajetDeDemo(Joueur $joueur, int $idSysteme): bool {
        if(!$joueur->enTuto()){
            return false;
        }
        if($idSysteme === $joueur->id_systeme_voisin){
            return true;
        }
        if(!self::reparationDeDemo($joueur)){
            return false;
        }
        foreach(Planete::liste($idSysteme) as $ligne){
            if((int) $ligne->gouverneur === $joueur->id){
                return true;
            }
        }
        return false;
    }

    public static function voyageImpose(Joueur $joueur, string $type): ?int {
        if($joueur->enTuto() && $joueur->etape_tuto === self::ETAPE_ORBITE && $type === Vaisseau::CHASSEUR){
            return self::CHASSEURS_REQUIS;
        }
        return null;
    }

    public static function renommageDeDemo(Joueur $joueur, Planete $planete): bool {
        return $joueur->enTuto() && $joueur->etape_tuto === self::ETAPE_NOMMER && self::estDuSecteur($joueur, $planete);
    }

    public static function expeditionDeDemo(Joueur $joueur): bool {
        if(!$joueur->enTuto() || $joueur->etape_tuto !== self::ETAPE_EXPLORATION || $joueur->id_systeme_voisin === null || Decouverte::existe($joueur->id, $joueur->id_systeme_voisin)){
            return false;
        }
        $query = "SELECT COUNT(*) AS nombre FROM vaisseau WHERE id_joueur=? AND exploration=1";
        return MyPDO::getInstance()->compter($query,$joueur->id) === 0;
    }

    private static function vaisseauxDemandes(int $etape): array {
        switch($etape){
            case self::ETAPE_RECONNAISSANCE:
                return array(Vaisseau::RECONNAISSANCE => 1);
            case self::ETAPE_PREPARATION:
                return self::requis();
            case self::ETAPE_BOMBARDEMENT:
                return array(Vaisseau::BOMBARDIER => 1);
            case self::ETAPE_ASSASSIN:
                return array(Vaisseau::TRANSPORT_PERSO => self::TRANSPORTS_POUR_L_ASSASSIN);
            case self::ETAPE_SABOTAGE:
                return array(Vaisseau::TRANSPORT_PERSO => self::TRANSPORTS_POUR_LE_SABOTEUR);
            case self::ETAPE_PALIER:
                return array(Vaisseau::TRANSPORT_PERSO => self::TRANSPORTS_POUR_L_INFILTRATEUR);
            case self::ETAPE_RESTRICTOR:
                return array(Vaisseau::RESTRICTOR => 1);
        }
        return array();
    }

    private static function estDuSecteur(Joueur $joueur, Planete $planete): bool {
        foreach(self::planetesDuSecteur($joueur) as $planeteDuSecteur){
            if($planeteDuSecteur->id === $planete->id){
                return true;
            }
        }
        return false;
    }

    private static function possedePerso(Joueur $joueur, string $role): bool {
        $query = "SELECT COUNT(*) AS nombre FROM perso WHERE id_joueur=? AND role=?";
        return MyPDO::getInstance()->compter($query,$joueur->id,$role) > 0;
    }

    private static function requis(): array {
        return array(
            Vaisseau::CHASSEUR => self::CHASSEURS_REQUIS,
            Vaisseau::TROUPE => self::TROUPES_REQUISES,
            Vaisseau::FREGATE => self::FREGATES_REQUISES,
            Vaisseau::BARGE => self::BARGES_REQUISES,
        );
    }

    private static function atteint(array $lignes, array $requis): bool {
        $possedes = array();
        foreach($lignes as $ligne){
            $possedes[$ligne->type] = (int) $ligne->nombre;
        }
        foreach($requis as $type => $minimum){
            if(($possedes[$type] ?? 0) < $minimum){
                return false;
            }
        }
        return true;
    }

    private static function planeteCible(Joueur $joueur): Planete {
        $query = "SELECT id FROM planete WHERE id_systeme=? ORDER BY id LIMIT 1";
        return new Planete(MyPDO::getInstance()->query($query,$joueur->id_systeme_voisin)[0]->id);
    }

    public static function bulle(Joueur $joueur, string $page): array {
        if(self::explicationEnAttente($joueur)){
            return array('consigne' => self::texteExplication($joueur), 'bouton' => self::BOUTON_EXPLICATION, 'echeance' => null);
        }
        if(in_array($joueur->etape_tuto, self::ETAPES_A_VALIDER, true)){
            return array('consigne' => self::texteAValider($joueur), 'bouton' => self::BOUTON_VALIDER, 'echeance' => null);
        }
        if($joueur->etape_tuto >= self::ETAPE_USINE && Planete::premiereGouvernee($joueur->id) === null){
            return array('consigne' => self::SANS_PLANETE, 'bouton' => null, 'echeance' => null);
        }
        $consigne = self::consigneDeLaPage(self::route($joueur, $page), $page);
        if($consigne === null){
            return array('consigne' => self::ATTENTE, 'bouton' => null, 'echeance' => self::prochaineEcheance($joueur));
        }
        return array('consigne' => $consigne, 'bouton' => null, 'echeance' => null);
    }

    // The order of the page the player stands on; elsewhere, the first order of the step and the page to open.
    private static function consigneDeLaPage(array $route, string $page): ?string {
        $premiere = null;
        $surPlace = false;
        $consigneDIci = null;
        foreach($route as $niveau){
            if($premiere === null){
                $premiere = $niveau['consigne'];
            }
            if($niveau['page'] === $page && self::surLaBonneFiche($niveau)){
                $surPlace = true;
                $consigneDIci = $niveau['consigne'];
            }
        }
        if($consigneDIci !== null){
            return $consigneDIci;
        }
        if($premiere === null || $surPlace){
            return $premiere;
        }
        return $premiere.' Ouvrez «'.ESPACE_INSECABLE.Page::MENU_JOUEUR[$route[0]['page']].ESPACE_INSECABLE.'».';
    }

    // Whatever page the player waits on, the bubble counts down to the next thing that ends, then refreshes the page.
    private static function prochaineEcheance(Joueur $joueur): ?string {
        $sources = array('production' => 'fin', 'construction' => 'fin', 'commande' => 'fin', 'vaisseau' => 'arrivee', 'perso' => 'fin_diplomatie');
        $requetes = array();
        foreach($sources as $table => $colonne){
            $requetes[] = "SELECT MIN($colonne) AS fin FROM $table WHERE id_joueur=?";
        }
        $requetes[] = "SELECT MIN(station_fin) AS fin FROM planete WHERE gouverneur=?";
        $query = "SELECT MIN(fin) AS fin FROM (" . implode(' UNION ALL ', $requetes) . ") AS echeances";
        return MyPDO::getInstance()->query($query,...array_fill(0, count($requetes), $joueur->id))[0]->fin;
    }

    private static function texteExplication(Joueur $joueur): string {
        if($joueur->etape_tuto === self::ETAPE_EXPLORATION){
            return 'Votre vaisseau explore. Ce compteur suit vos trajets.';
        }
        return 'Votre flotte est en route. Suivez-la sur la Carte.';
    }

    private static function texteAValider(Joueur $joueur): string {
        if($joueur->etape_tuto === self::ETAPE_BONUS){
            return 'Certaines planètes ont un bonus. Il profite au gouverneur.';
        }
        return 'Démolir libère l\'emplacement. Remboursé à '.Batiment::REFUND_PERCENT.ESPACE_INSECABLE.'%.';
    }

    public static function aidesIcones(): array {
        return array(
            self::AIDE_CREDITS => 'Crédits : votre monnaie.',
            self::AIDE_REVENU => 'Revenu par heure. Planète +'.Batiment::BASE_INCOME.', ferme +'.Batiment::FERME_INCOME.'.',
            self::AIDE_PLANETES => 'Vos planètes.',
            self::AIDE_EN_ROUTE => 'Vos trajets en cours.',
        );
    }

    public static function iconesAMontrer(Joueur $joueur): bool {
        return $joueur->enTuto() && $joueur->etape_tuto >= self::ETAPE_USINE && !$joueur->aide_icones_masquee;
    }

}
