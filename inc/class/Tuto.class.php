<?php

class Tuto {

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
    const BATIMENTS_DE_DEMO = array(self::ETAPE_USINE => array(Batiment::USINE_LEGERE), self::ETAPE_PREPARATION => array(Batiment::USINE_MOYENNE, Batiment::ACADEMIE), self::ETAPE_RESTRICTOR => array(Batiment::USINE_LOURDE));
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
    const CHASSEURS_REQUIS = 3;
    const TROUPES_REQUISES = 3;
    const FREGATES_REQUISES = 1;
    const BARGES_REQUISES = 1;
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
    const CLE_EMBARQUER_PERSO = 'embarquer';
    const CLE_EMBARQUER_VALIDER = 'embarquer-valider-';
    const CLE_ENREGISTRER_FLOTTE = 'enregistrer-flotte';
    const CLE_MODIFIER_FLOTTE = 'modifier-flotte-';
    const CLE_VALIDER_FLOTTE = 'valider-flotte-';
    const CLE_CASE_VAISSEAU = 'case-vaisseau-';
    const CLE_REPARER = 'reparer';
    const CLE_RENFLOUER = 'renflouer';
    const CLE_ASSASSIN = 'assassin';
    const CLE_SABOTER = 'saboter';
    const CLE_ACHETER_PALIER = 'acheter-palier';
    const CLE_VOLER = 'voler';
    const CLE_CAPTURER = 'capturer';
    const REFUS = 'Suivez d\'abord la flèche.';
    const PARAMETRES_DE_FICHE = array('affichePlanete' => 'id_planete', 'affichePerso' => 'id');
    const PAGES_D_ACTION = array('acheterPalier', 'annulerProduction', 'assassiner', 'capturer', 'assassinerGouverneur', 'acheterEquipement', 'combattre', 'corrompre', 'creerFlotte', 'guerir', 'deplacer', 'embarquer', 'embarquerPerso', 'envoyerCredits', 'escarmoucher', 'faireDiplomatie', 'gererBatiment', 'gererFlotte', 'gererStation', 'produire', 'recomposerFlotte', 'recruter', 'renommerFlotte', 'renommerPlanete', 'renommerVaisseau', 'rechercher', 'reparer', 'reparerDefense', 'saboter', 'saboterBouclier', 'voler');
    const ATTENTE = 'Patientez';
    const ETAPE_REUSSIE = 'Tutoriel : étape réussie.';
    const SANS_PLANETE = 'Plus de planète : reprenez-en une.';
    const BOUTON_EXPLICATION = 'OK';
    const BOUTON_VALIDER = 'J\'ai compris';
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
            self::garderSansDefense($joueur);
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
        $query = "UPDATE " . MyPDO::DB_FLAG . "joueur SET etape_tuto=etape_tuto+1 WHERE id=? AND etape_tuto=?";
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
        $icones = self::iconesAMontrer($joueur) ? ' data-tuto-icones' : '';
        $route = self::route($joueur, $page);
        if(count($route) === 0){
            return $icones;
        }
        $attributs = $icones.(isset(MENU_PLAYER[$route[0]['page']]) ? ' data-tuto-menu="'.$route[0]['page'].'"' : '');
        foreach(array_reverse($route) as $niveau){
            if($niveau['page'] === $page && self::surLaBonneFiche($niveau)){
                // Standing where the tutorial waits leaves nothing to point at, not even the menu.
                if($niveau['cle'] === null){
                    return $icones;
                }
                $requis = $niveau['requis'] === null ? '' : ' data-tuto-requis="'.$niveau['requis'].'"';
                return $attributs.' data-tuto-cible="'.$niveau['cle'].'"'.$requis;
            }
        }
        return $attributs;
    }

    private static function surLaBonneFiche(array $niveau): bool {
        // Without an order in hand, a click on the map opens a planet instead of sending ships there.
        if($niveau['page'] === 'carte' && $niveau['cle'] !== null){
            return isset($_GET['ordre']);
        }
        if($niveau['fiche'] === null){
            return true;
        }
        $parametre = self::PARAMETRES_DE_FICHE[$niveau['page']];
        return isset($_GET[$parametre]) && (int) $_GET[$parametre] === $niveau['fiche'];
    }

    public static function refusAction(Joueur $joueur, string $page): ?string {
        if(!$joueur->enTuto() || !in_array($page, self::PAGES_D_ACTION, true)){
            return null;
        }
        $autorisees = self::clesAutorisees($joueur);
        $action = self::actionDemandee($page);
        if(count($action['exigences']) === 0){
            return self::REFUS;
        }
        foreach($action['exigences'] as $alternatives){
            $permise = false;
            foreach($alternatives as $cle){
                if(isset($autorisees[$cle]) && ($action['nombre'] === null || $action['nombre'] <= $autorisees[$cle])){
                    $permise = true;
                }
            }
            if(!$permise){
                return self::REFUS;
            }
        }
        return null;
    }

    public static function maximumPour(Joueur $joueur, string $cle): ?int {
        if(!$joueur->enTuto()){
            return null;
        }
        return self::clesAutorisees($joueur)[$cle] ?? 0;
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

    private static function actionDemandee(string $page): array {
        $exigences = array();
        $nombre = null;
        $action = giveInputString($_POST, 'action');
        switch($page){
            case 'gererBatiment':
                if(giveInputString($_POST, 'operation') === Planete::OPERATION_CONSTRUIRE){
                    $exigences[] = array(self::CLE_CONSTRUIRE.giveInputString($_POST, 'batiment'));
                    $nombre = (int) giveInputString($_POST, 'nombre');
                }
                break;
            case 'produire':
                $exigences[] = array(self::CLE_PRODUIRE.giveInputString($_POST, 'type'));
                $nombre = (int) giveInputString($_POST, 'nombre');
                break;
            case 'recruter':
                $exigences[] = array(self::CLE_RECRUTER.giveInputString($_POST, 'role'));
                break;
            case 'deplacer':
                $exigences = self::exigencesDuVoyage();
                break;
            case 'embarquer':
                $hotes = is_array($_POST['vaisseaux'] ?? null) ? $_POST['vaisseaux'] : array($_POST['vaisseau'] ?? 0);
                $exigences[] = array(self::CLE_EMBARQUER_VALIDER.self::typeDuVaisseau((int) reset($hotes)));
                break;
            case 'embarquerPerso':
                if($action === Perso::ACTION_MONTER_A_BORD){
                    $exigences[] = array(self::CLE_MONTER.self::typeDuVaisseau((int) giveInputString($_POST, 'vaisseau')));
                    break;
                }
                $exigences[] = array($action);
                break;
            case 'gererFlotte':
                $exigences[] = array($action);
                break;
            case 'recomposerFlotte':
                $exigences[] = array(self::CLE_VALIDER_FLOTTE.(int) giveInputString($_POST, 'flotte'));
                break;
            case 'faireDiplomatie':
                if((int) $action === Perso::ACTION_CONQUETE){
                    $exigences[] = array(self::CLE_NEGOCIER);
                }
                break;
            case 'combattre':
                $exigences[] = array($action === Combat::ACTION_DEBARQUER ? self::CLE_DEBARQUEMENT : $action);
                break;
            case 'creerFlotte':
                $exigences[] = array(self::CLE_ENREGISTRER_FLOTTE);
                break;
            case 'renommerPlanete':
                $exigences[] = array(self::CLE_RENOMMER_VALIDER);
                break;
            case 'reparer':
                $exigences[] = array(self::CLE_REPARER);
                break;
            case 'saboter':
                $exigences[] = array(self::CLE_SABOTER);
                break;
            case 'assassinerGouverneur':
                $exigences[] = array(self::CLE_ASSASSIN);
                break;
            case 'acheterPalier':
                $exigences[] = array(self::CLE_ACHETER_PALIER);
                break;
            case 'voler':
                $exigences[] = array(self::CLE_VOLER);
                break;
            case 'capturer':
                $exigences[] = array(self::CLE_CAPTURER);
                break;
        }
        return array('exigences' => $exigences, 'nombre' => $nombre);
    }

    private static function exigencesDuVoyage(): array {
        if(giveInputString($_POST, 'destination') === Vaisseau::DESTINATION_EXPLORATION){
            return array(array(self::CLE_CHERCHER));
        }
        $exigences = array(array(self::CLE_PLANETE.(int) giveInputString($_POST, 'destination')));
        if(is_array($_POST['flotte'] ?? null) && count($_POST['flotte']) > 0){
            $exigences[] = array(self::CLE_VOYAGER_FLOTTE);
        }
        $vaisseau = (int) giveInputString($_POST, 'vaisseau');
        if($vaisseau > 0){
            $exigences[] = array(self::CLE_VOYAGER_VAISSEAU.$vaisseau, self::CLE_VOYAGER.self::typeDuVaisseau($vaisseau));
        }
        foreach(is_array($_POST['nombre'] ?? null) ? $_POST['nombre'] : array() as $type => $nombre){
            if((int) $nombre > 0){
                $exigences[] = array(self::CLE_VOYAGER_VALIDER.$type, self::CLE_VOYAGER.$type);
            }
        }
        return $exigences;
    }

    private static function typeDuVaisseau(int $vaisseauId): string {
        $lignes = MyPDO::getInstance()->query("SELECT type FROM " . MyPDO::DB_FLAG . "vaisseau WHERE id=?",$vaisseauId);
        return count($lignes) === 0 ? '' : $lignes[0]->type;
    }

    public static function garantirCredits(Joueur $joueur): void {
        if(!$joueur->enTuto()){
            return;
        }
        $query = "SELECT COALESCE(SUM(cout), 0) AS total FROM " . MyPDO::DB_FLAG . "production WHERE id_joueur=? AND id_vaisseau IS NULL";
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
                return $joueur->prixUnite(Perso::ROLES[$role]['prix']);
            }
            if($cle === self::CLE_REPARER || $cle === self::CLE_RENFLOUER){
                return self::coutDeRemiseEnEtat($joueur);
            }
            if($cle === self::CLE_ACHETER_PALIER){
                return Technologie::prixDuSuivant($joueur);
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
        return array(self::niveau('listePlanete', self::CLE_PLANETE.$mere->id), self::niveau('affichePlanete', $cle, $consigne, $requis, $mere->id));
    }

    private static function consigneConstruire(string $batiment): string {
        return 'Construire 1 × '.Batiment::CATALOGUE[$batiment]['nom'];
    }

    private static function consigneProduire(string $type, int $nombre): string {
        return 'Produire '.$nombre.' × '.Vaisseau::CATALOGUE[$type]['nom'];
    }

    private static function consigneEmbarquer(string $type, int $nombre): string {
        return 'Embarquer '.$nombre.' × '.Vaisseau::CATALOGUE[$type]['nom'];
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
        $query = "SELECT COUNT(*) AS nombre FROM " . MyPDO::DB_FLAG . "vaisseau WHERE id_joueur=? AND exploration=1 AND arrivee IS NOT NULL";
        return (int) MyPDO::getInstance()->query($query,$joueur->id)[0]->nombre > 0;
    }

    private static function trajetVersLaCibleEnCours(Joueur $joueur): bool {
        return self::trajetEnCoursVers($joueur, self::planeteCible($joueur));
    }

    // While ships travel, the countdown waits on the map, where their move is drawn.
    private static function routeDuVoyage(): array {
        return array(self::niveau('carte', null));
    }

    private static function trajetEnCoursVers(Joueur $joueur, Planete $destination): bool {
        $query = "SELECT COUNT(*) AS nombre FROM " . MyPDO::DB_FLAG . "vaisseau WHERE id_joueur=? AND id_destination=? AND exploration=0 AND arrivee IS NOT NULL";
        return (int) MyPDO::getInstance()->query($query,$joueur->id,$destination->id)[0]->nombre > 0;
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
        return self::routeVersPlanete($mere, self::CLE_PRODUIRE.$type, self::consigneProduire($type, 1));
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
        $query = "SELECT COUNT(*) AS nombre FROM " . MyPDO::DB_FLAG . "vaisseau WHERE id_joueur=? AND type=? AND id_hote IS " . ($embarques ? 'NOT ' : '') . "NULL";
        return (int) MyPDO::getInstance()->query($query,$joueur->id,$type)[0]->nombre;
    }

    private static function route(Joueur $joueur, string $page): array {
        if($joueur->etape_tuto === 0){
            return array(self::niveau('listePerso', null, 'Ouvrir vos persos'));
        }
        if($joueur->etape_tuto === self::ETAPE_DIPLOMATIE){
            if($joueur->giveMainPerso()->action_diplomatie !== null){
                return array();
            }
            return array(self::niveau('listePerso', 'perso', 'Ouvrir la fiche de votre perso'), self::niveau('affichePerso', self::CLE_NEGOCIER, 'Lancer la diplomatie'));
        }
        $idPlanete = Planete::premiereGouvernee($joueur->id);
        if($idPlanete === null){
            return array();
        }
        $mere = new Planete($idPlanete);
        switch($joueur->etape_tuto){
            case self::ETAPE_USINE:
                return $mere->nombreEnConstruction(Batiment::USINE_LEGERE) > 0 ? array() : self::routeVersPlanete($mere, self::CLE_CONSTRUIRE.Batiment::USINE_LEGERE, self::consigneConstruire(Batiment::USINE_LEGERE));
            case self::ETAPE_RECONNAISSANCE:
                return self::routeDeProduction($mere, Vaisseau::RECONNAISSANCE);
            case self::ETAPE_EXPLORATION:
                if(self::explorationEnCours($joueur)){
                    return self::explicationEnAttente($joueur) ? array(self::niveau($page, self::CLE_EN_ROUTE)) : array();
                }
                return array(self::niveau('listeVaisseau', self::CLE_CHERCHER, 'Chercher un système voisin'));
            case self::ETAPE_PREPARATION:
                $action = self::actionDePreparation($joueur, $mere);
                return $action === null ? array() : self::routeVersPlanete($mere, $action['cle'], $action['consigne'], $action['requis']);
            case self::ETAPE_FLOTTE:
                return array(self::niveau('listeVaisseau', self::CLE_ENREGISTRER_FLOTTE.' flotte-case creer-flotte', 'Créer une flotte avec la frégate et la barge'));
            case self::ETAPE_ENVOI:
                if(self::trajetVersLaCibleEnCours($joueur)){
                    return self::routeDuVoyage();
                }
                $action = self::actionDEnvoi($joueur);
                return self::routeVersLaCarte(array(self::niveau('listeVaisseau', $action['cle'], $action['consigne'], $action['requis'])), $action['cle'] === self::CLE_VOYAGER_FLOTTE ? self::planeteCible($joueur) : null);
            case self::ETAPE_ASSAUT:
                $cible = self::planeteCible($joueur);
                return self::routeDeDebarquement($cible);
            case self::ETAPE_ANALYSE:
                $deux = self::planeteDeux($joueur);
                if(self::trajetEnCoursVers($joueur, $deux)){
                    return self::routeDuVoyage();
                }
                return self::routeVersLaCarte(array(self::niveau('listeVaisseau', self::CLE_VOYAGER.Vaisseau::RECONNAISSANCE, 'Reconnaître '.$deux->nom)), $deux);
            case self::ETAPE_ORBITE:
                $chasseursEmbarques = self::nombreDeVaisseaux($joueur, Vaisseau::CHASSEUR, true) > 0;
                if($chasseursEmbarques){
                    return array(self::niveau('listeVaisseau', self::cleChargement('fregate', Vaisseau::CHASSEUR), 'Passer les chasseurs de la frégate à 0', 0));
                }
                $deux = self::planeteDeux($joueur);
                if(self::trajetEnCoursVers($joueur, $deux)){
                    return self::routeDuVoyage();
                }
                return self::routeVersLaCarte(array(self::niveau('listeVaisseau', self::cleVoyager(Vaisseau::CHASSEUR), 'Envoyer les chasseurs sur '.$deux->nom)), $deux);
            case self::ETAPE_BOMBARDEMENT:
                return self::routeDeBombardement($joueur, $mere);
            case self::ETAPE_REPARATION:
                return self::routeDeReparation($joueur, $mere);
            case self::ETAPE_ASSASSIN:
                return self::routeDEspion($joueur, $mere, Perso::ROLE_ASSASSIN, self::CLE_ASSASSIN, 'Assassiner le gouverneur de '.self::planeteDeux($joueur)->nom);
            case self::ETAPE_SABOTAGE:
                return self::routeDEspion($joueur, $mere, Perso::ROLE_SABOTEUR, self::CLE_SABOTER, 'Saboter le bouclier planétaire de '.self::planeteDeux($joueur)->nom);
            case self::ETAPE_CHASSEUR:
                return self::routeDeCapture($joueur, $mere);
            case self::ETAPE_HEROS:
                return self::routeDeRecrutement($joueur, $mere, Perso::ROLE_HEROS);
            case self::ETAPE_PALIER:
                if(Commande::enCours($joueur, Commande::PALIER) !== null){
                    return self::routeDAttente($mere);
                }
                if(Technologie::achete($joueur)){
                    return self::routeVersPlanete($mere, self::CLE_ACHETER_PALIER, 'Acheter le palier '.($joueur->palier + 1));
                }
                return self::routeDEspion($joueur, $mere, Perso::ROLE_INFILTRATEUR, self::CLE_VOLER, 'Voler le palier '.($joueur->palier + 1).' sur '.self::planeteDeux($joueur)->nom);
            case self::ETAPE_RESTRICTOR:
                return self::routeDeRestrictor($joueur, $mere);
            case self::ETAPE_CONQUETE:
                return self::routeDeConquete($joueur, $mere);
            case self::ETAPE_NOMMER:
                $renommable = self::planeteRenommable($joueur, $mere);
                return $renommable === null ? array() : self::routeVersPlanete($renommable, self::CLE_RENOMMER_VALIDER.' '.self::CLE_RENOMMER, 'Renommer '.$renommable->nom);
            case self::ETAPE_FERMES:
                $aGarnir = self::planeteAGarnir($joueur);
                return $aGarnir === null ? array() : self::routeVersPlanete($aGarnir, self::CLE_CURSEUR.self::CLE_CONSTRUIRE.Batiment::FERME.' '.self::CLE_CONSTRUIRE.Batiment::FERME, 'Construire des fermes sur '.$aGarnir->nom, $aGarnir->emplacementsLibres());
        }
        return array(self::niveau($page, self::CLE_COMPRENDRE));
    }

    private static function routeDeDebarquement(Planete $cible): array {
        return array(self::niveau('listeVaisseau', self::CLE_DEBARQUEMENT, Combat::LIBELLE_DEBARQUER.' sur '.$cible->nom));
    }

    // The galaxy button comes last: the arrow falls back on it only when the player opened another system.
    private static function clesDeCarte(Planete $planete): string {
        return self::CLE_SYSTEME.$planete->id_systeme.' '.self::CLE_PLANETE.$planete->id.' '.self::CLE_GALAXIE;
    }

    private static function routeVersLaCarte(array $route, ?Planete $cible): array {
        if($cible !== null){
            array_push($route, self::niveau('carte', self::clesDeCarte($cible)));
        }
        return $route;
    }

    private static function actionDePreparation(Joueur $joueur, Planete $mere): ?array {
        foreach(array(Batiment::USINE_MOYENNE, Batiment::ACADEMIE) as $batiment){
            if($mere->nombre($batiment) + $mere->nombreEnConstruction($batiment) < 1){
                return array('cle' => self::CLE_CONSTRUIRE.$batiment, 'consigne' => self::consigneConstruire($batiment), 'requis' => null);
            }
        }
        if($mere->nombre(Batiment::USINE_MOYENNE) < 1 || $mere->nombre(Batiment::ACADEMIE) < 1){
            return null;
        }
        $stock = Vaisseau::stock($mere->id, $joueur->id);
        foreach(self::requis() as $type => $minimum){
            $manquants = $minimum - ($stock[$type] ?? 0) - self::nombreEnProduction($mere, $type);
            if($manquants > 0){
                $cle = self::CLE_CURSEUR.self::CLE_PRODUIRE.$type.' '.self::CLE_PRODUIRE.$type;
                return array('cle' => $cle, 'consigne' => self::consigneProduire($type, $manquants), 'requis' => $manquants);
            }
        }
        if(self::enProductionQuelconque($mere)){
            return null;
        }
        return array('cle' => self::CLE_PRODUIRE.Vaisseau::TROUPE, 'consigne' => self::consigneProduire(Vaisseau::TROUPE, 1), 'requis' => null);
    }

    private static function routeDeRecrutement(Joueur $joueur, Planete $mere, string $role): array {
        $enCours = $role === Perso::ROLE_HEROS ? Commande::enCours($joueur, Commande::HEROS) : Commande::enCours($joueur, Commande::PERSO, $role);
        if($enCours !== null){
            return self::routeDAttente($mere);
        }
        return self::routeVersPlanete($mere, self::CLE_RECRUTER.$role, 'Recruter 1 × '.Perso::ROLES[$role]['nom']);
    }

    // The countdown waits on the planet, where its bar fills.
    private static function routeDAttente(Planete $mere): array {
        return array(self::niveau('listePlanete', self::CLE_PLANETE.$mere->id), self::niveau('affichePlanete', null, null, null, $mere->id));
    }

    private static function routeDEspion(Joueur $joueur, Planete $mere, string $role, string $cleAction, string $consigneAction): array {
        if(!self::possedePerso($joueur, $role)){
            return self::routeDeRecrutement($joueur, $mere, $role);
        }
        $espion = MyPDO::getInstance()->query("SELECT id, embarque, arrivee, sur_planete, action_diplomatie FROM " . MyPDO::DB_FLAG . "perso WHERE id_joueur=? AND role=? AND fin_mort IS NULL ORDER BY id LIMIT 1",$joueur->id,$role)[0] ?? null;
        $versLaFiche = array(self::niveau('listePerso', self::CLE_PERSO.$role));
        if($espion === null){
            return $versLaFiche;
        }
        $deux = self::planeteDeux($joueur);
        if((int) $espion->embarque === 1){
            return self::routeVersLaCarte(array(self::niveau('listeVaisseau', self::cleVoyager(Vaisseau::TRANSPORT_PERSO), 'Envoyer le transport sur '.$deux->nom)), $deux);
        }
        if($espion->arrivee !== null){
            return array();
        }
        // A mission under way waits on the specialist's sheet, where its story scrolls.
        if($espion->action_diplomatie !== null){
            return array_merge($versLaFiche, array(self::niveau('affichePerso', null, null, null, (int) $espion->id)));
        }
        if($deux !== null && (int) $espion->sur_planete === $deux->id){
            return array_merge($versLaFiche, array(self::niveau('affichePerso', $cleAction, $consigneAction, null, (int) $espion->id)));
        }
        if((Vaisseau::stockLibre((int) $espion->sur_planete, $joueur->id)[Vaisseau::TRANSPORT_PERSO] ?? 0) < 1){
            return self::routeDeProduction($mere, Vaisseau::TRANSPORT_PERSO);
        }
        return array_merge($versLaFiche, array(self::niveau('affichePerso', self::CLE_EMBARQUER_PERSO, 'Embarquer le '.mb_strtolower(Perso::ROLES[$role]['nom']), null, (int) $espion->id)));
    }

    private static function routeDeCapture(Joueur $joueur, Planete $mere): array {
        if($joueur->tuto_agent === null){
            return array();
        }
        if(!self::possedePerso($joueur, Perso::ROLE_CHASSEUR)){
            return self::routeDeRecrutement($joueur, $mere, Perso::ROLE_CHASSEUR);
        }
        $chasseur = MyPDO::getInstance()->query("SELECT id, action_diplomatie FROM " . MyPDO::DB_FLAG . "perso WHERE id_joueur=? AND role=? AND sur_planete=? AND fin_mort IS NULL AND arrivee IS NULL AND embarque=0 ORDER BY id LIMIT 1",$joueur->id,Perso::ROLE_CHASSEUR,$joueur->tuto_agent)[0] ?? null;
        if($chasseur === null){
            return array();
        }
        $versLaFiche = array(self::niveau('listePerso', self::CLE_PERSO.Perso::ROLE_CHASSEUR));
        // The hunt under way waits on the hunter's sheet, where its story scrolls.
        if($chasseur->action_diplomatie !== null){
            return array_merge($versLaFiche, array(self::niveau('affichePerso', null, null, null, (int) $chasseur->id)));
        }
        return array_merge($versLaFiche, array(self::niveau('affichePerso', self::CLE_CAPTURER, 'Capturer l\'infiltrateur ennemi', null, (int) $chasseur->id)));
    }

    public static function volScripte(Joueur $joueur, Planete $planete): bool {
        return $joueur->enTuto() && $joueur->etape_tuto === self::ETAPE_PALIER && $planete->id === self::planeteDeux($joueur)->id;
    }

    private static function actionDEnvoi(Joueur $joueur): array {
        $troupes = self::TROUPES_REQUISES - self::nombreDeVaisseaux($joueur, Vaisseau::TROUPE, true);
        if($troupes > 0){
            return array('cle' => self::cleChargement(Vaisseau::BARGE, Vaisseau::TROUPE), 'consigne' => self::consigneEmbarquer(Vaisseau::TROUPE, $troupes), 'requis' => self::embarquesSur($joueur, Vaisseau::TROUPE, Vaisseau::BARGE) + $troupes);
        }
        $chasseurs = self::CHASSEURS_REQUIS - self::nombreDeVaisseaux($joueur, Vaisseau::CHASSEUR, true);
        if($chasseurs > 0){
            return array('cle' => self::cleChargement('fregate', Vaisseau::CHASSEUR), 'consigne' => self::consigneEmbarquer(Vaisseau::CHASSEUR, $chasseurs), 'requis' => self::embarquesSur($joueur, Vaisseau::CHASSEUR, 'fregate') + $chasseurs);
        }
        return array('cle' => self::CLE_VOYAGER_FLOTTE, 'consigne' => 'Envoyer la flotte sur '.self::planeteCible($joueur)->nom, 'requis' => null);
    }

    private static function routeDeBombardement(Joueur $joueur, Planete $mere): array {
        $deux = self::planeteDeux($joueur);
        if(self::trajetEnCoursVers($joueur, $deux)){
            return self::routeDuVoyage();
        }
        $bombardementPret = Combat::raisonPasDeBombardement($joueur, $deux) === null;
        if($deux->canon > 0){
            if($bombardementPret){
                return self::routeVersLeBombardement('Bombarder le canon de '.$deux->nom);
            }
            return self::routeVersLaCarte(array(self::niveau('listeVaisseau', self::CLE_VOYAGER_FLOTTE, 'Envoyer la flotte sur '.$deux->nom)), $deux);
        }
        if(self::nombreDeVaisseaux($joueur, Vaisseau::BOMBARDIER, false) < 1){
            return self::routeDeProduction($mere, Vaisseau::BOMBARDIER);
        }
        if($bombardementPret){
            return self::routeVersLeBombardement('Bombarder le bouclier de '.$deux->nom);
        }
        return self::routeVersLaCarte(array(self::niveau('listeVaisseau', self::cleVoyager(Vaisseau::BOMBARDIER), 'Envoyer le Bombardier sur '.$deux->nom)), $deux);
    }

    private static function routeVersLeBombardement(string $consigne): array {
        return array(self::niveau('listeVaisseau', Combat::ACTION_BOMBARDER, $consigne));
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
            return self::routeVersLaCarte(array(self::niveau('listeVaisseau', self::CLE_VOYAGER_FLOTTE, 'Ramener la flotte sur '.$mere->nom)), $mere);
        }
        if(count(Vaisseau::reparables($joueur, $mere)) > 0){
            return array(self::niveau('listeVaisseau', self::CLE_REPARER, 'Réparer la flotte sur '.$mere->nom));
        }
        if(count(Vaisseau::besoinsRenflouement($joueur, $flotte)) > 0){
            return array(self::niveau('listeVaisseau', self::CLE_RENFLOUER, 'Renflouer la flotte'));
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
        $query = "SELECT COUNT(*) AS nombre FROM " . MyPDO::DB_FLAG . "production p JOIN " . MyPDO::DB_FLAG . "vaisseau v ON v.id=p.id_hote WHERE v.id_flotte=?";
        if((int) MyPDO::getInstance()->query($query,$flotte->id)[0]->nombre > 0){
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
                $cout += Vaisseau::placeLibre($vaisseau->type, Vaisseau::CAPACITES_EMBARQUABLES[$type], $embarques) * $joueur->prixVaisseau($type);
            }
        }
        return $cout;
    }

    private static function routeDeRestrictor(Joueur $joueur, Planete $mere): array {
        if($mere->nombre(Batiment::USINE_LOURDE) < 1){
            return $mere->nombreEnConstruction(Batiment::USINE_LOURDE) > 0 ? array() : self::routeVersPlanete($mere, self::CLE_CONSTRUIRE.Batiment::USINE_LOURDE, self::consigneConstruire(Batiment::USINE_LOURDE));
        }
        if(self::nombreDeVaisseaux($joueur, Vaisseau::RESTRICTOR, false) < 1){
            return self::routeDeProduction($mere, Vaisseau::RESTRICTOR);
        }
        $heros = self::herosAEmbarquer($joueur);
        if($heros !== null){
            $bonus = Perso::bonusDeHeros((int) $heros->FO, Combat::HEROS_BONUS_PAR_ETOILE_POURCENT) + Heros::bonusDeFlotte(array(Heros::fiche($heros->heros, (int) $heros->FO)));
            return array(self::niveau('listePerso', self::CLE_PERSO.Perso::ROLE_HEROS), self::niveau('affichePerso', self::CLE_MONTER.Vaisseau::RESTRICTOR, 'Embarquer '.$heros->nom.' dans le Restrictor : +'.$bonus.ESPACE_INSECABLE.'% de puissance au combat', null, (int) $heros->id));
        }
        $deux = self::planeteDeux($joueur);
        $trois = self::planeteTrois($joueur);
        if(self::trajetEnCoursVers($joueur, $deux) || self::trajetEnCoursVers($joueur, $trois)){
            return self::routeDuVoyage();
        }
        if(!self::restrictorSur($joueur, $deux)){
            return self::routeVersLaCarte(array(self::niveau('listeVaisseau', self::cleVoyager(Vaisseau::RESTRICTOR), 'Envoyer le Restrictor sur '.$deux->nom)), $deux);
        }
        $capacite = Vaisseau::CATALOGUE[Vaisseau::RESTRICTOR][Vaisseau::CAPACITE_CHASSEURS];
        $chasseurs = $capacite - self::embarquesSur($joueur, Vaisseau::CHASSEUR, Vaisseau::RESTRICTOR);
        if($chasseurs > 0){
            return array(self::niveau('listeVaisseau', self::cleChargement(Vaisseau::RESTRICTOR, Vaisseau::CHASSEUR), self::consigneEmbarquer(Vaisseau::CHASSEUR, $chasseurs), $capacite));
        }
        return self::routeVersLaCarte(array(self::niveau('listeVaisseau', self::cleVoyager(Vaisseau::RESTRICTOR), 'Envoyer le Restrictor sur '.$trois->nom)), $trois);
    }

    // Only a free hero in orbit with a resting Restrictor boards, and only while no hero is aboard one yet.
    private static function herosAEmbarquer(Joueur $joueur): ?object {
        $db = MyPDO::getInstance();
        $aBord = $db->query("SELECT COUNT(*) AS nombre FROM " . MyPDO::DB_FLAG . "perso p JOIN " . MyPDO::DB_FLAG . "vaisseau v ON v.id=p.id_vaisseau WHERE p.id_joueur=? AND p.role=? AND v.type=?",$joueur->id,Perso::ROLE_HEROS,Vaisseau::RESTRICTOR)[0]->nombre;
        if((int) $aBord > 0){
            return null;
        }
        $query = "SELECT p.id, p.nom, p.FO, p.heros FROM " . MyPDO::DB_FLAG . "perso p JOIN " . MyPDO::DB_FLAG . "vaisseau v ON v.id_planete=p.sur_planete AND v.id_joueur=p.id_joueur WHERE p.id_joueur=? AND p.role=? AND p.embarque=0 AND p.arrivee IS NULL AND p.action_diplomatie IS NULL AND p.fin_mort IS NULL AND (p.fin_prison IS NULL OR p.fin_prison<=?) AND v.type=? AND v.arrivee IS NULL ORDER BY p.id LIMIT 1";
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
    private static function garderSansDefense(Joueur $joueur): void {
        $aPrendre = array();
        foreach(array(self::planeteDeux($joueur), self::planeteTrois($joueur)) as $planete){
            if($planete->gouverneur !== $joueur->id){
                $aPrendre[] = $planete;
            }
        }
        self::vider($joueur, $aPrendre);
    }

    private static function vider(Joueur $joueur, array $planetes): void {
        foreach($planetes as $planete){
            $query = "UPDATE " . MyPDO::DB_FLAG . "planete SET id_camp=?, camp_origine=id_camp, gouverneur=0, pnj_endurance=NULL, flotte_ia=0, " . Batiment::sqlRases() . ", bouclier=0, canon=0, troupes=0, defense_maj=? WHERE id=?";
            MyPDO::getInstance()->query($query,Camp::PIRATES,Tools::now(),$planete->id);
        }
    }

    private static function bargeSur(Joueur $joueur, Planete $planete): ?object {
        $query = "SELECT id FROM " . MyPDO::DB_FLAG . "vaisseau WHERE id_joueur=? AND type=? AND id_planete=? AND arrivee IS NULL AND id_flotte IS NULL ORDER BY id LIMIT 1";
        return MyPDO::getInstance()->query($query,$joueur->id,Vaisseau::BARGE,$planete->id)[0] ?? null;
    }

    private static function barges(Joueur $joueur): array {
        $query = "SELECT b.id, b.type, b.id_planete, b.id_flotte, b.arrivee, (SELECT COUNT(*) FROM " . MyPDO::DB_FLAG . "vaisseau t WHERE t.id_hote=b.id AND t.type=?) AS troupes FROM " . MyPDO::DB_FLAG . "vaisseau b WHERE b.id_joueur=? AND b.type=? ORDER BY b.id";
        return MyPDO::getInstance()->query($query,Vaisseau::TROUPE,$joueur->id,Vaisseau::BARGE);
    }

    private static function bargeAPrendre(array $barges, Planete $depart): ?object {
        $choisie = null;
        foreach($barges as $barge){
            if((int) $barge->troupes > 0){
                return $barge;
            }
            if($choisie === null || ((int) $barge->id_planete === $depart->id && (int) $choisie->id_planete !== $depart->id)){
                $choisie = $barge;
            }
        }
        return $choisie;
    }

    private static function porteurDeTroupes(Joueur $joueur, Planete $planete): ?object {
        $query = "SELECT h.id, h.nom, h.type FROM " . MyPDO::DB_FLAG . "vaisseau h WHERE h.id_joueur=? AND h.id_planete=? AND h.arrivee IS NULL AND h.type<>? AND EXISTS (SELECT 1 FROM " . MyPDO::DB_FLAG . "vaisseau e WHERE e.id_hote=h.id AND e.type=?) ORDER BY h.id LIMIT 1";
        return MyPDO::getInstance()->query($query,$joueur->id,$planete->id,Vaisseau::BARGE,Vaisseau::TROUPE)[0] ?? null;
    }

    private static function routeDeConquete(Joueur $joueur, Planete $mere): array {
        $deux = self::planeteDeux($joueur);
        $trois = self::planeteTrois($joueur);
        $cible = $deux->gouverneur === $joueur->id ? $trois : $deux;
        $depart = $cible->id === $deux->id ? $mere : $deux;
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
        $auRepos = array();
        foreach($barges as $barge){
            if($barge->arrivee === null){
                $auRepos[] = $barge;
            }
        }
        if(count($auRepos) === 0){
            return array();
        }
        $barge = self::bargeAPrendre($auRepos, $depart);
        if($barge->id_flotte !== null){
            return array(self::niveau('listeVaisseau', self::CLE_CASE_VAISSEAU.$barge->id.' '.self::CLE_VALIDER_FLOTTE.$barge->id_flotte.' '.self::CLE_MODIFIER_FLOTTE.$barge->id_flotte, 'Sortir la barge de la flotte'));
        }
        if((int) $barge->troupes > 0){
            return self::routeVersLaCarte(array(self::niveau('listeVaisseau', self::CLE_VOYAGER_VAISSEAU.$barge->id, 'Envoyer la barge sur '.$cible->nom)), $cible);
        }
        $planete = new Planete((int) $barge->id_planete);
        if((Vaisseau::stockLibre($planete->id, $joueur->id)[Vaisseau::TROUPE] ?? 0) > 0){
            return array(self::niveau('listeVaisseau', self::cleChargementVaisseau($barge, Vaisseau::TROUPE), self::consigneEmbarquer(Vaisseau::TROUPE, 1), 1));
        }
        $porteur = self::porteurDeTroupes($joueur, $planete);
        if($porteur !== null){
            return array(self::niveau('listeVaisseau', self::cleChargementVaisseau($porteur, Vaisseau::TROUPE), 'Débarquer les troupes de '.$porteur->nom, 0));
        }
        if($planete->id === $mere->id){
            return self::routeDeProduction($mere, Vaisseau::TROUPE);
        }
        return self::routeVersLaCarte(array(self::niveau('listeVaisseau', self::CLE_VOYAGER_VAISSEAU.$barge->id, 'Ramener la barge sur '.$mere->nom)), $mere);
    }

    private static function envoyerRenfort(Joueur $joueur): void {
        $deux = self::planeteDeux($joueur);
        if($deux->gouverneur !== $joueur->id || self::planeteTrois($joueur)->gouverneur === $joueur->id || self::bargeSur($joueur, $deux) === null){
            return;
        }
        if(Vaisseau::troupesEnBarge($deux->id, $joueur->id) + (Vaisseau::stockLibre($deux->id, $joueur->id)[Vaisseau::TROUPE] ?? 0) > 0){
            return;
        }
        MyPDO::getInstance()->query("INSERT INTO " . MyPDO::DB_FLAG . "vaisseau (id_joueur,id_planete,type,creato) VALUES (?,?,?,?)",$joueur->id,$deux->id,Vaisseau::TROUPE,Tools::now());
        Tools::addMessage('Tutoriel : un renfort de troupes vous attend sur '.$deux->getNom().'.');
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
                MyPDO::getInstance()->query("UPDATE " . MyPDO::DB_FLAG . "planete SET $batiment=0 WHERE id=?",$planete->id);
            }
        }
    }

    private static function restrictorSur(Joueur $joueur, ?Planete $planete): bool {
        if($planete === null){
            return false;
        }
        $query = "SELECT COUNT(*) AS nombre FROM " . MyPDO::DB_FLAG . "vaisseau WHERE id_joueur=? AND type=? AND id_planete=? AND arrivee IS NULL";
        return (int) MyPDO::getInstance()->query($query,$joueur->id,Vaisseau::RESTRICTOR,$planete->id)[0]->nombre > 0;
    }

    private static function embarquesSur(Joueur $joueur, string $type, string $hote): int {
        $query = "SELECT COUNT(*) AS nombre FROM " . MyPDO::DB_FLAG . "vaisseau embarque JOIN " . MyPDO::DB_FLAG . "vaisseau hote ON hote.id=embarque.id_hote WHERE embarque.id_joueur=? AND embarque.type=? AND hote.type=?";
        return (int) MyPDO::getInstance()->query($query,$joueur->id,$type,$hote)[0]->nombre;
    }

    private static function garnirPlaneteDeux(Joueur $joueur): void {
        $deux = self::planeteDeux($joueur);
        if(!self::restrictorSur($joueur, $deux)){
            return;
        }
        $presents = (Vaisseau::stockLibre($deux->id, $joueur->id)[Vaisseau::CHASSEUR] ?? 0) + self::embarquesSur($joueur, Vaisseau::CHASSEUR, Vaisseau::RESTRICTOR);
        for($i = $presents; $i < Vaisseau::CATALOGUE[Vaisseau::RESTRICTOR][Vaisseau::CAPACITE_CHASSEURS]; $i++){
            MyPDO::getInstance()->query("INSERT INTO " . MyPDO::DB_FLAG . "vaisseau (id_joueur,id_planete,type,creato) VALUES (?,?,?,?)",$joueur->id,$deux->id,Vaisseau::CHASSEUR,Tools::now());
        }
    }

    private static function planeteDeux(Joueur $joueur): ?Planete {
        $query = "SELECT id FROM " . MyPDO::DB_FLAG . "planete WHERE id_systeme=? AND id<>? ORDER BY id LIMIT 1";
        $ligne = MyPDO::getInstance()->query($query,$joueur->id_systeme_voisin,self::planeteCible($joueur)->id)[0] ?? null;
        if($ligne === null){
            $idPlanete = Planete::premiereGouvernee($joueur->id);
            $ligne = $idPlanete === null ? null : Ia::sourceLaPlusProche($joueur, new Planete($idPlanete), array(Camp::PIRATES));
        }
        return $ligne === null ? null : new Planete($ligne->id);
    }

    private static function planeteTrois(Joueur $joueur): ?Planete {
        $deux = self::planeteDeux($joueur);
        $query = "SELECT id FROM " . MyPDO::DB_FLAG . "planete WHERE id_systeme=? AND id<>? AND id<>? ORDER BY id LIMIT 1";
        $ligne = MyPDO::getInstance()->query($query,$joueur->id_systeme_voisin,self::planeteCible($joueur)->id,$deux === null ? 0 : $deux->id)[0] ?? null;
        return $ligne === null ? $deux : new Planete($ligne->id);
    }

    private static function preparerPlaneteDeux(Joueur $joueur): void {
        $cible = self::planeteDeux($joueur);
        if($cible === null){
            return;
        }
        $query = "UPDATE " . MyPDO::DB_FLAG . "planete SET id_camp=?, camp_origine=id_camp, gouverneur=0, pnj_endurance=?, flotte_ia=?, " . Batiment::sqlRases(array(Batiment::BOUCLIER_PLANETAIRE)) . ", nb_bouclier_planetaire=1, bouclier=?, canon=?, troupes=?, defense_maj=NULL WHERE id=?";
        MyPDO::getInstance()->query($query,Camp::PIRATES,self::GOUVERNEUR_ETOILES,self::ORBITE_CHASSEURS,Planete::bouclierDeBase($cible->slot) + Planete::BOUCLIER_PAR_STRUCTURE,Planete::canonDeBase($cible->slot),Planete::troupesDeBase($cible->slot),$cible->id);
        Decouverte::ajouter($joueur->id, $cible->id_systeme);
    }

    private static function lancerFlotteReduite(Joueur $joueur): void {
        $cible = self::planeteTrois($joueur);
        if($cible === null){
            return;
        }
        MyPDO::getInstance()->query("UPDATE " . MyPDO::DB_FLAG . "planete SET id_camp=?, camp_origine=id_camp, gouverneur=0, pnj_endurance=NULL, flotte_ia=?, " . Batiment::sqlRases() . ", bouclier=0, canon=0, troupes=0, defense_maj=COALESCE(defense_maj, ?) WHERE id=?",Camp::PIRATES,self::FLOTTE_REDUITE,Tools::now(),$cible->id);
        Decouverte::ajouter($joueur->id, $cible->id_systeme);
    }

    private static function entrerDansEtape(Joueur $joueur, int $etape): void {
        if($etape === self::ETAPE_PREPARATION){
            $joueur->crediter(self::PRIME_CREDITS);
            Tools::addMessage(self::ETAPE_REUSSIE);
        }
        elseif($etape === self::ETAPE_HEROS){
            $joueur->crediter(self::PRIME_HEROS);
            Tools::addMessage(self::ETAPE_REUSSIE);
        }
        elseif($etape === self::ETAPE_CHASSEUR){
            if(in_array($joueur->id_camp, Perso::CAMPS_CHASSEURS, true)){
                $mere = new Planete(Planete::premiereGouvernee($joueur->id));
                MyPDO::getInstance()->query("UPDATE " . MyPDO::DB_FLAG . "joueur SET tuto_agent=? WHERE id=?",$mere->id,$joueur->id);
                $joueur->load($joueur->id);
                Tools::addMessage(self::ETAPE_REUSSIE);
                Tools::addMessage('Tutoriel : un infiltrateur ennemi est repéré sur '.$mere->nom.'.');
            }
        }
        elseif($etape === self::ETAPE_RESTRICTOR){
            Technologie::fixer($joueur, Technologie::palierRequis(Vaisseau::RESTRICTOR));
            $joueur->crediter(self::PRIME_RESTRICTOR);
            self::lancerFlotteReduite($joueur);
            Tools::addMessage(self::ETAPE_REUSSIE);
        }
        elseif($etape === self::ETAPE_CONQUETE){
            $prime = self::primeDe(Vaisseau::CATALOGUE[Vaisseau::BARGE]['prix'] + Vaisseau::CATALOGUE[Vaisseau::TROUPE]['prix']);
            self::vider($joueur, array(self::planeteDeux($joueur), self::planeteTrois($joueur)));
            $joueur->crediter($prime);
            Tools::addMessage(self::ETAPE_REUSSIE);
        }
        elseif($etape === self::ETAPE_FERMES){
            self::remplacerParDesFermes($joueur);
            $prime = self::primeDe(self::fermesManquantes($joueur) * Batiment::CATALOGUE[Batiment::FERME]['prix']);
            $joueur->crediter($prime);
            Tools::addMessage(self::ETAPE_REUSSIE);
        }
        elseif($etape === self::ETAPE_ANALYSE){
            self::preparerPlaneteDeux($joueur);
            Tools::addMessage('Tutoriel : planète capturée ; la planète voisine vous attend.');
        }
        elseif($etape === self::ETAPE_BOMBARDEMENT){
            $prime = self::primeDe($joueur->prixVaisseau(Vaisseau::BOMBARDIER));
            $joueur->crediter($prime);
            Tools::addMessage(self::ETAPE_REUSSIE);
        }
        elseif($etape === self::ETAPE_REPARATION){
            $prime = self::primeDe(self::coutDeRemiseEnEtat($joueur));
            $joueur->crediter($prime);
            Tools::addMessage(self::ETAPE_REUSSIE);
        }
        elseif($etape === self::ETAPE_ASSASSIN){
            $joueur->crediter(self::PRIME_ASSASSIN);
            Tools::addMessage('Tutoriel : flotte remise en état.');
        }
        elseif($etape === Joueur::TUTO_END_STEP){
            MyPDO::getInstance()->query("UPDATE " . MyPDO::DB_FLAG . "joueur SET fin_tuto=? WHERE id=?",Tools::now(),$joueur->id);
            MyPDO::getInstance()->query("UPDATE " . MyPDO::DB_FLAG . "planete SET revolte_maj=? WHERE gouverneur=?",Tools::now(),$joueur->id);
            if($joueur->palier > Technologie::PALIER_DEPART){
                Technologie::fixer($joueur, Technologie::PALIER_DEPART);
                Tools::addInfo('Sabotage', 'Des saboteurs ont détruit vos plans : retour au palier '.Technologie::PALIER_DEPART.'.', Technologie::ILLUSTRATION_SABOTAGE);
            }
            Tools::addMessage('Tutoriel terminé : vous avez appris toutes les mécaniques du jeu. '.strip_tags(self::phraseRevenuParMinute($joueur)));
        }
        elseif($etape !== self::ETAPE_MENACE_RETIREE){
            Tools::addMessage(self::ETAPE_REUSSIE);
        }
    }

    private static function objectifAtteint(Joueur $joueur): bool {
        $db = MyPDO::getInstance();
        switch($joueur->etape_tuto){
            case self::ETAPE_USINE:
                $query = "SELECT COUNT(*) AS nombre FROM " . MyPDO::DB_FLAG . "planete WHERE gouverneur=? AND " . Batiment::USINE_LEGERE . ">=1";
                return $db->query($query,$joueur->id)[0]->nombre > 0;
            case self::ETAPE_RECONNAISSANCE:
                $query = "SELECT COUNT(*) AS nombre FROM " . MyPDO::DB_FLAG . "vaisseau WHERE id_joueur=? AND type=?";
                return $db->query($query,$joueur->id,Vaisseau::RECONNAISSANCE)[0]->nombre > 0;
            case self::ETAPE_EXPLORATION:
                return Decouverte::existe($joueur->id, $joueur->id_systeme_voisin);
            case self::ETAPE_FLOTTE:
                $query = "SELECT COUNT(*) AS nombre FROM " . MyPDO::DB_FLAG . "flotte WHERE id_joueur=?";
                return $db->query($query,$joueur->id)[0]->nombre > 0;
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
                return (int) $db->query("SELECT COUNT(*) AS nombre FROM " . MyPDO::DB_FLAG . "planete WHERE gouverneur=? AND nom_origine IS NOT NULL",$joueur->id)[0]->nombre > 0;
            case self::ETAPE_FERMES:
                return self::planeteSansFermes($joueur) === null;
            case self::ETAPE_RESTRICTOR:
                return (int) $db->query("SELECT tuto_aneantie FROM " . MyPDO::DB_FLAG . "joueur WHERE id=?",$joueur->id)[0]->tuto_aneantie === 1;
            case self::ETAPE_PREPARATION:
                $query = "SELECT type, COUNT(*) AS nombre FROM " . MyPDO::DB_FLAG . "vaisseau WHERE id_joueur=? GROUP BY type";
                return self::atteint($db->query($query,$joueur->id), self::requis());
            case self::ETAPE_ENVOI:
                $cible = self::planeteCible($joueur);
                $query = "SELECT type, COUNT(*) AS nombre FROM " . MyPDO::DB_FLAG . "vaisseau WHERE id_joueur=? AND id_planete=? AND arrivee IS NULL GROUP BY type";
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

    public static function vaisseauxDeDemo(Joueur $joueur, string $type): int {
        if(!$joueur->enTuto()){
            return 0;
        }
        $demandes = self::vaisseauxDemandes($joueur->etape_tuto);
        if(!isset($demandes[$type])){
            return 0;
        }
        $db = MyPDO::getInstance();
        $possedes = (int) $db->query("SELECT COUNT(*) AS nombre FROM " . MyPDO::DB_FLAG . "vaisseau WHERE id_joueur=? AND type=?",$joueur->id,$type)[0]->nombre;
        $enProduction = (int) $db->query("SELECT COUNT(*) AS nombre FROM " . MyPDO::DB_FLAG . "production WHERE id_joueur=? AND type=? AND id_vaisseau IS NULL AND id_hote IS NULL",$joueur->id,$type)[0]->nombre;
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
        $query = "SELECT COUNT(*) AS nombre FROM " . MyPDO::DB_FLAG . "vaisseau WHERE id_joueur=? AND exploration=1";
        return (int) MyPDO::getInstance()->query($query,$joueur->id)[0]->nombre === 0;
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
                return array(Vaisseau::TRANSPORT_PERSO => 1);
            case self::ETAPE_SABOTAGE:
                return array(Vaisseau::TRANSPORT_PERSO => 2);
            case self::ETAPE_PALIER:
                return array(Vaisseau::TRANSPORT_PERSO => 3);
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
        $query = "SELECT COUNT(*) AS nombre FROM " . MyPDO::DB_FLAG . "perso WHERE id_joueur=? AND role=?";
        return MyPDO::getInstance()->query($query,$joueur->id,$role)[0]->nombre > 0;
    }

    private static function requis(): array {
        return array(Vaisseau::CHASSEUR => self::CHASSEURS_REQUIS, Vaisseau::TROUPE => self::TROUPES_REQUISES, 'fregate' => self::FREGATES_REQUISES, Vaisseau::BARGE => self::BARGES_REQUISES);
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
        $query = "SELECT id FROM " . MyPDO::DB_FLAG . "planete WHERE id_systeme=? ORDER BY id LIMIT 1";
        return new Planete(MyPDO::getInstance()->query($query,$joueur->id_systeme_voisin)[0]->id);
    }

    public static function bulle(Joueur $joueur, string $page): ?array {
        if(!$joueur->enTuto()){
            return null;
        }
        if(self::explicationEnAttente($joueur)){
            return array('consigne' => self::texteExplication($joueur), 'bouton' => self::BOUTON_EXPLICATION, 'echeance' => null);
        }
        if(in_array($joueur->etape_tuto, self::ETAPES_A_VALIDER, true)){
            return array('consigne' => self::texteAValider($joueur), 'bouton' => self::BOUTON_VALIDER, 'echeance' => null);
        }
        if($joueur->etape_tuto >= self::ETAPE_USINE && Planete::premiereGouvernee($joueur->id) === null){
            return array('consigne' => self::SANS_PLANETE, 'bouton' => null, 'echeance' => null);
        }
        $route = self::route($joueur, $page);
        $consigne = null;
        foreach($route as $niveau){
            if($consigne === null && $niveau['consigne'] !== null){
                $consigne = $niveau['consigne'];
            }
        }
        foreach(array_reverse($route) as $niveau){
            if($niveau['page'] === $page && $niveau['consigne'] !== null){
                $consigne = $niveau['consigne'];
                break;
            }
        }
        if($consigne === null){
            return array('consigne' => self::ATTENTE, 'bouton' => null, 'echeance' => self::prochaineEcheance($joueur));
        }
        return array('consigne' => $consigne, 'bouton' => null, 'echeance' => null);
    }

    // Whatever page the player waits on, the bubble counts down to the next thing that ends, then refreshes the page.
    private static function prochaineEcheance(Joueur $joueur): ?string {
        $sources = array('production' => 'fin', 'construction' => 'fin', 'commande' => 'fin', 'vaisseau' => 'arrivee', 'perso' => 'fin_diplomatie');
        $requetes = array();
        foreach($sources as $table => $colonne){
            $requetes[] = "SELECT MIN($colonne) AS fin FROM " . MyPDO::DB_FLAG . "$table WHERE id_joueur=?";
        }
        $query = "SELECT MIN(fin) AS fin FROM (" . implode(' UNION ALL ', $requetes) . ") AS echeances";
        return MyPDO::getInstance()->query($query,...array_fill(0, count($sources), $joueur->id))[0]->fin;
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
