<?php

class Tuto {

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
    const ETAPE_HEROS = 15;
    const ETAPE_BONUS = 16;
    const ETAPE_DEMOLITION = 17;
    const ETAPE_MENACE = 18;
    const ETAPE_RESTRICTOR = 19;
    const ETAPE_CONQUETE = 20;
    const ETAPE_NOMMER = 21;
    const ETAPE_FERMES = 22;
    const ETAPES_A_VALIDER = array(self::ETAPE_BONUS, self::ETAPE_DEMOLITION);
    const DIVISEUR_DUREES_DEMO = 5;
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
    const CLE_FICHE = 'planete-fiche';
    const CLE_DEBARQUEMENT = 'debarquement';
    const CLE_VOYAGER_FLOTTE = 'voyager-flotte';
    const CLE_PERSO = 'perso-';
    const CLE_COMPRENDRE = 'comprendre';
    const CLE_EN_ROUTE = 'en-route';
    const CLE_CURSEUR = 'curseur-';
    const CLE_EMBARQUER = 'embarquer-';
    const CLE_EMBARQUER_VAISSEAU = 'embarquer-vaisseau-';
    const CLE_VOYAGER_VAISSEAU = 'voyager-vaisseau-';
    const SESSION_CONSIGNE = 'tuto_consigne';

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
        $route = self::route($joueur, $page);
        if(count($route) === 0){
            return '';
        }
        $attributs = isset(MENU_PLAYER[$route[0]['page']]) ? ' data-tuto-menu="'.$route[0]['page'].'"' : '';
        foreach(array_reverse($route) as $niveau){
            if($niveau['page'] === $page){
                $requis = $niveau['requis'] === null ? '' : ' data-tuto-requis="'.$niveau['requis'].'"';
                return $attributs.($niveau['cle'] === null ? '' : ' data-tuto-cible="'.$niveau['cle'].'"').$requis;
            }
        }
        return $attributs;
    }

    public static function consigneNouvelle(Joueur $joueur, string $page): ?string {
        if(!$joueur->enTuto()){
            return null;
        }
        $consigne = null;
        foreach(self::route($joueur, $page) as $niveau){
            if($consigne === null && $niveau['consigne'] !== null){
                $consigne = $niveau['consigne'];
            }
        }
        if($consigne === null || $consigne === ($_SESSION[self::SESSION_CONSIGNE] ?? null)){
            return null;
        }
        $_SESSION[self::SESSION_CONSIGNE] = $consigne;
        return $consigne;
    }

    private static function niveau(string $page, ?string $cle, ?string $consigne = null, ?int $requis = null): array {
        return array('page' => $page, 'cle' => $cle, 'consigne' => $consigne, 'requis' => $requis);
    }

    private static function routeVersPlanete(Planete $mere, string $cle, string $consigne, ?int $requis = null): array {
        return array(self::niveau('listePlanete', self::CLE_PLANETE.$mere->id), self::niveau('affichePlanete', $cle, $consigne, $requis));
    }

    private static function consigneConstruire(string $batiment): string {
        return 'Construire 1 × '.Batiment::CATALOGUE[$batiment]['nom'];
    }

    private static function consigneProduire(string $type, int $nombre): string {
        return 'Produire '.$nombre.' × '.Vaisseau::CATALOGUE[$type]['nom'];
    }

    private static function consigneEmbarquer(string $type, int $nombre, string $hote): string {
        return 'Embarquer '.$nombre.' × '.Vaisseau::CATALOGUE[$type]['nom'].' sur : '.Vaisseau::CATALOGUE[$hote]['nom'];
    }

    private static function cleEmbarquer(string $hote, string $type): string {
        return self::clePanneauEmbarquer($hote, $type).' '.self::CLE_EMBARQUER.$hote;
    }

    private static function clePanneauEmbarquer(string $hote, string $type): string {
        return self::CLE_CURSEUR.self::CLE_EMBARQUER.$hote.'-'.$type.' embarquer-valider-'.$hote;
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
            return array(self::niveau('listePerso', null));
        }
        if($joueur->etape_tuto === 1){
            return array(self::niveau('listePerso', 'perso'), self::niveau('affichePerso', 'negocier'));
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
                return array(self::niveau('listeVaisseau', 'chercher', 'Chercher un système voisin dans l\'inconnu'));
            case self::ETAPE_PREPARATION:
                $action = self::actionDePreparation($joueur, $mere);
                return $action === null ? array() : self::routeVersPlanete($mere, $action['cle'], $action['consigne'], $action['requis']);
            case self::ETAPE_FLOTTE:
                return array(self::niveau('listeVaisseau', 'enregistrer-flotte flotte-case creer-flotte', 'Créer une flotte avec la frégate et la barge'));
            case self::ETAPE_ENVOI:
                if(self::trajetVersLaCibleEnCours($joueur)){
                    return self::explicationEnAttente($joueur) ? array(self::niveau('carte', null)) : array();
                }
                $action = self::actionDEnvoi($joueur);
                return self::routeVersLaCarte(array(self::niveau('listeVaisseau', $action['cle'], $action['consigne'], $action['requis'])), $action['cle'] === self::CLE_VOYAGER_FLOTTE ? self::planeteCible($joueur) : null);
            case self::ETAPE_ASSAUT:
                $cible = self::planeteCible($joueur);
                return self::routeDeDebarquement($cible);
            case self::ETAPE_ANALYSE:
                $deux = self::planeteDeux($joueur);
                return self::routeVersLaCarte(array(self::niveau('listeVaisseau', self::CLE_VOYAGER.Vaisseau::RECONNAISSANCE, 'Envoyer le vaisseau de reconnaissance sur '.$deux->nom)), $deux);
            case self::ETAPE_ORBITE:
                $chasseursEmbarques = self::nombreDeVaisseaux($joueur, Vaisseau::CHASSEUR, true) > 0;
                if($chasseursEmbarques){
                    return array(self::niveau('listeVaisseau', 'debarquer-valider decharger', 'Débarquer les chasseurs de la frégate'));
                }
                $deux = self::planeteDeux($joueur);
                return self::routeVersLaCarte(array(self::niveau('listeVaisseau', self::cleVoyager(Vaisseau::CHASSEUR), 'Envoyer les chasseurs sur '.$deux->nom)), $deux);
            case self::ETAPE_BOMBARDEMENT:
                return self::routeDeBombardement($joueur, $mere);
            case self::ETAPE_REPARATION:
                return self::routeDeReparation($joueur, $mere);
            case self::ETAPE_ASSASSIN:
                return self::routeDEspion($joueur, $mere, Perso::ROLE_ASSASSIN, 'assassin', 'Assassiner le gouverneur de '.self::planeteDeux($joueur)->nom);
            case self::ETAPE_SABOTAGE:
                return self::routeDEspion($joueur, $mere, Perso::ROLE_SABOTEUR, 'saboter', 'Saboter le bouclier planétaire de '.self::planeteDeux($joueur)->nom);
            case self::ETAPE_HEROS:
                return self::routeVersPlanete($mere, self::CLE_RECRUTER.Perso::ROLE_HEROS, 'Recruter 1 × '.Perso::ROLES[Perso::ROLE_HEROS]['nom']);
            case self::ETAPE_MENACE:
                return array(self::niveau('listeVaisseau', 'combattre laisser', 'Combattre ou laisser la flotte pirate'));
            case self::ETAPE_RESTRICTOR:
                return self::routeDeRestrictor($joueur, $mere);
            case self::ETAPE_CONQUETE:
                return self::routeDeConquete($joueur, $mere);
            case self::ETAPE_NOMMER:
                $renommable = self::planeteRenommable($joueur, $mere);
                return $renommable === null ? array() : self::routeVersPlanete($renommable, self::CLE_RENOMMER_VALIDER.' '.self::CLE_RENOMMER, 'Renommer '.$renommable->nom);
            case self::ETAPE_FERMES:
                $aGarnir = self::planeteAGarnir($joueur);
                return $aGarnir === null ? array() : self::routeVersPlanete($aGarnir, self::CLE_CONSTRUIRE.Batiment::FERME, 'Construire des fermes sur '.$aGarnir->nom);
        }
        return array(self::niveau($page, self::CLE_COMPRENDRE, 'Lire la mission « '.self::titre($joueur).' » puis valider « J\'ai compris »'));
    }

    private static function routeDeDebarquement(Planete $cible): array {
        return array(self::niveau('carte', self::CLE_DEBARQUEMENT.' systeme-'.$cible->id_systeme.' '.self::CLE_PLANETE.$cible->id, 'Débarquer les troupes sur '.$cible->nom), self::niveau('affichePlanete', self::CLE_DEBARQUEMENT));
    }

    private static function routeVersLaCarte(array $route, ?Planete $cible): array {
        if($cible !== null){
            array_push($route, self::niveau('carte', self::CLE_PLANETE.$cible->id.' systeme-'.$cible->id_systeme));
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

    private static function routeDEspion(Joueur $joueur, Planete $mere, string $role, string $cleAction, string $consigneAction): array {
        if(!self::possedePerso($joueur, $role)){
            return self::routeVersPlanete($mere, self::CLE_RECRUTER.$role, 'Recruter 1 × '.Perso::ROLES[$role]['nom']);
        }
        $espion = MyPDO::getInstance()->query("SELECT embarque, arrivee, sur_planete FROM " . MyPDO::DB_FLAG . "perso WHERE id_joueur=? AND role=? AND fin_mort IS NULL ORDER BY id LIMIT 1",$joueur->id,$role)[0] ?? null;
        $versLaFiche = array(self::niveau('listePerso', self::CLE_PERSO.$role));
        if($espion === null){
            return $versLaFiche;
        }
        $deux = self::planeteDeux($joueur);
        if((int) $espion->embarque === 1){
            return self::routeVersLaCarte(array(self::niveau('listeVaisseau', self::cleVoyager(Vaisseau::TRANSPORT_PERSO), 'Envoyer le transport sur '.$deux->nom)), $deux);
        }
        if($espion->arrivee !== null){
            return $versLaFiche;
        }
        if($deux !== null && (int) $espion->sur_planete === $deux->id){
            return array_merge($versLaFiche, array(self::niveau('affichePerso', $cleAction, $consigneAction)));
        }
        if((Vaisseau::stockLibre((int) $espion->sur_planete, $joueur->id)[Vaisseau::TRANSPORT_PERSO] ?? 0) < 1){
            return self::routeDeProduction($mere, Vaisseau::TRANSPORT_PERSO);
        }
        return array_merge($versLaFiche, array(self::niveau('affichePerso', 'embarquer', 'Faire monter le '.mb_strtolower(Perso::ROLES[$role]['nom']).' dans le transport')));
    }

    private static function actionDEnvoi(Joueur $joueur): array {
        $troupes = self::TROUPES_REQUISES - self::nombreDeVaisseaux($joueur, Vaisseau::TROUPE, true);
        if($troupes > 0){
            return array('cle' => self::cleEmbarquer(Vaisseau::BARGE, Vaisseau::TROUPE), 'consigne' => self::consigneEmbarquer(Vaisseau::TROUPE, $troupes, Vaisseau::BARGE), 'requis' => $troupes);
        }
        $chasseurs = self::CHASSEURS_REQUIS - self::nombreDeVaisseaux($joueur, Vaisseau::CHASSEUR, true);
        if($chasseurs > 0){
            return array('cle' => self::cleEmbarquer('fregate', Vaisseau::CHASSEUR), 'consigne' => self::consigneEmbarquer(Vaisseau::CHASSEUR, $chasseurs, 'fregate'), 'requis' => $chasseurs);
        }
        return array('cle' => self::CLE_VOYAGER_FLOTTE, 'consigne' => 'Envoyer la flotte sur '.self::planeteCible($joueur)->nom, 'requis' => null);
    }

    private static function routeDeBombardement(Joueur $joueur, Planete $mere): array {
        $deux = self::planeteDeux($joueur);
        if(self::trajetEnCoursVers($joueur, $deux)){
            return array();
        }
        $bombardementPret = Combat::raisonPasDeBombardement($joueur, $deux) === null;
        if($deux->canon > 0){
            if($bombardementPret){
                return self::routeVersLeBombardement($deux, 'Bombarder le canon de '.$deux->nom);
            }
            return self::routeVersLaCarte(array(self::niveau('listeVaisseau', self::CLE_VOYAGER_FLOTTE, 'Envoyer la flotte sur '.$deux->nom)), $deux);
        }
        if(self::nombreDeVaisseaux($joueur, Vaisseau::BOMBARDIER, false) < 1){
            return self::routeDeProduction($mere, Vaisseau::BOMBARDIER);
        }
        if($bombardementPret){
            return self::routeVersLeBombardement($deux, 'Bombarder le bouclier de '.$deux->nom);
        }
        return self::routeVersLaCarte(array(self::niveau('listeVaisseau', self::cleVoyager(Vaisseau::BOMBARDIER), 'Envoyer le Bombardier sur '.$deux->nom)), $deux);
    }

    private static function routeVersLeBombardement(Planete $planete, string $consigne): array {
        return array(self::niveau('carte', self::CLE_FICHE.' systeme-'.$planete->id_systeme.' '.self::CLE_PLANETE.$planete->id, $consigne), self::niveau('affichePlanete', 'bombarder', $consigne));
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
            return array(self::niveau('listeVaisseau', 'reparer', 'Réparer la flotte sur '.$mere->nom));
        }
        if(count(Vaisseau::besoinsRenflouement($joueur, $flotte)) > 0){
            return array(self::niveau('listeVaisseau', 'renflouer', 'Renflouer la flotte'));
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
            $cout += Vaisseau::coutReparation($joueur, $vaisseau);
            $embarques = Vaisseau::embarques((int) $vaisseau->id);
            foreach(Vaisseau::CAPACITES_EMBARQUABLES as $type => $cle){
                $cout += max(0, Vaisseau::CATALOGUE[$vaisseau->type][$cle] - ($embarques[$type] ?? 0)) * $joueur->prixVaisseau($type);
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
        $deux = self::planeteDeux($joueur);
        if(!self::restrictorSur($joueur, $deux)){
            return self::routeVersLaCarte(array(self::niveau('listeVaisseau', self::cleVoyager(Vaisseau::RESTRICTOR), 'Envoyer le Restrictor sur '.$deux->nom)), $deux);
        }
        $chasseurs = Vaisseau::CATALOGUE[Vaisseau::RESTRICTOR][Vaisseau::CAPACITE_CHASSEURS] - self::chasseursSurRestrictor($joueur);
        if($chasseurs > 0){
            return array(self::niveau('listeVaisseau', self::cleEmbarquer(Vaisseau::RESTRICTOR, Vaisseau::CHASSEUR), self::consigneEmbarquer(Vaisseau::CHASSEUR, $chasseurs, Vaisseau::RESTRICTOR), $chasseurs));
        }
        $trois = self::planeteTrois($joueur);
        return self::routeVersLaCarte(array(self::niveau('listeVaisseau', self::cleVoyager(Vaisseau::RESTRICTOR), 'Envoyer le Restrictor sur '.$trois->nom)), $trois);
    }

    private static function phraseRevenuParMinute(Joueur $joueur): string {
        $revenu = $joueur->revenuNet();
        $parMinute = intdiv($revenu, Joueur::MINUTES_PAR_HEURE);
        $gain = $parMinute > 0 ? 'environ '.$parMinute.' '.__('credit', 'credits', $parMinute).' chaque minute' : 'une fraction de crédit chaque minute, qui s\'accumule jusqu\'à faire un crédit entier';
        return 'Le revenu affiché en haut de l\'écran est un montant par heure ('.sprintf('%+d', $revenu).ESPACE_INSECABLE.'cr/h), mais vous en gagnez l\'équivalent chaque minute : '.$gain.'.';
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
            $query = "UPDATE " . MyPDO::DB_FLAG . "planete SET id_camp=?, gouverneur=0, pnj_endurance=NULL, flotte_ia=0, nb_bouclier_planetaire=0, nb_canon_orbital=0, bouclier=0, canon=0, troupes=0, defense_maj=? WHERE id=?";
            MyPDO::getInstance()->query($query,Camp::PIRATES,Tools::now(),$planete->id);
        }
    }

    private static function bargeSur(Joueur $joueur, Planete $planete): ?object {
        $query = "SELECT id FROM " . MyPDO::DB_FLAG . "vaisseau WHERE id_joueur=? AND type=? AND id_planete=? AND arrivee IS NULL AND id_flotte IS NULL ORDER BY id LIMIT 1";
        return MyPDO::getInstance()->query($query,$joueur->id,Vaisseau::BARGE,$planete->id)[0] ?? null;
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
            return array();
        }
        $barge = self::bargeSur($joueur, $depart);
        if($barge === null){
            return self::routeDeProduction($mere, Vaisseau::BARGE);
        }
        if((Vaisseau::embarques((int) $barge->id)[Vaisseau::TROUPE] ?? 0) < 1){
            if((Vaisseau::stockLibre($depart->id, $joueur->id)[Vaisseau::TROUPE] ?? 0) > 0){
                return array(self::niveau('listeVaisseau', self::clePanneauEmbarquer(Vaisseau::BARGE, Vaisseau::TROUPE).' '.self::CLE_EMBARQUER_VAISSEAU.$barge->id, self::consigneEmbarquer(Vaisseau::TROUPE, 1, Vaisseau::BARGE), 1));
            }
            return $depart->id === $mere->id ? self::routeDeProduction($mere, Vaisseau::TROUPE) : array();
        }
        return self::routeVersLaCarte(array(self::niveau('listeVaisseau', self::CLE_VOYAGER_VAISSEAU.$barge->id, 'Envoyer la barge sur '.$cible->nom)), $cible);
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

    private static function chasseursSurRestrictor(Joueur $joueur): int {
        $query = "SELECT COUNT(*) AS nombre FROM " . MyPDO::DB_FLAG . "vaisseau chasseur JOIN " . MyPDO::DB_FLAG . "vaisseau hote ON hote.id=chasseur.id_hote WHERE chasseur.id_joueur=? AND chasseur.type=? AND hote.type=?";
        return (int) MyPDO::getInstance()->query($query,$joueur->id,Vaisseau::CHASSEUR,Vaisseau::RESTRICTOR)[0]->nombre;
    }

    private static function garnirPlaneteDeux(Joueur $joueur): void {
        $deux = self::planeteDeux($joueur);
        if(!self::restrictorSur($joueur, $deux)){
            return;
        }
        $presents = (Vaisseau::stockLibre($deux->id, $joueur->id)[Vaisseau::CHASSEUR] ?? 0) + self::chasseursSurRestrictor($joueur);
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
        $query = "UPDATE " . MyPDO::DB_FLAG . "planete SET id_camp=?, gouverneur=0, pnj_endurance=?, flotte_ia=?, nb_bouclier_planetaire=1, nb_canon_orbital=0, bouclier=?, canon=?, troupes=?, defense_maj=NULL WHERE id=?";
        MyPDO::getInstance()->query($query,Camp::PIRATES,self::GOUVERNEUR_ETOILES,self::ORBITE_CHASSEURS,Planete::bouclierDeBase($cible->slot) + Planete::BOUCLIER_PAR_STRUCTURE,Planete::canonDeBase($cible->slot),Planete::troupesDeBase($cible->slot),$cible->id);
        Decouverte::ajouter($joueur->id, $cible->id_systeme);
    }

    private static function lancerFlotteReduite(Joueur $joueur): void {
        $cible = self::planeteTrois($joueur);
        if($cible === null){
            return;
        }
        MyPDO::getInstance()->query("UPDATE " . MyPDO::DB_FLAG . "planete SET id_camp=?, gouverneur=0, pnj_endurance=NULL, flotte_ia=?, nb_bouclier_planetaire=0, nb_canon_orbital=0, bouclier=0, canon=0, troupes=0, defense_maj=COALESCE(defense_maj, ?) WHERE id=?",Camp::PIRATES,self::FLOTTE_REDUITE,Tools::now(),$cible->id);
        Decouverte::ajouter($joueur->id, $cible->id_systeme);
    }

    private static function lancerMenace(Joueur $joueur): void {
        $idPlanete = Planete::premiereGouvernee($joueur->id);
        if($idPlanete === null){
            return;
        }
        $planete = new Planete($idPlanete);
        $source = Ia::sourceLaPlusProche($joueur, $planete, array(Camp::PIRATES));
        if($source !== null){
            Menace::creer($joueur, $planete, $source);
        }
    }

    private static function entrerDansEtape(Joueur $joueur, int $etape): void {
        if($etape === self::ETAPE_PREPARATION){
            $joueur->crediter(self::PRIME_CREDITS);
            Tools::addMessage('Tutoriel : étape réussie, prime de '.self::PRIME_CREDITS.' '.__('credit', 'credits', self::PRIME_CREDITS).' pour préparer l\'assaut.');
        }
        elseif($etape === self::ETAPE_HEROS){
            $joueur->crediter(self::PRIME_HEROS);
            Tools::addMessage('Tutoriel : prime de '.self::PRIME_HEROS.' '.__('credit', 'credits', self::PRIME_HEROS).' pour recruter un héros.');
        }
        elseif($etape === self::ETAPE_MENACE){
            self::lancerMenace($joueur);
        }
        elseif($etape === self::ETAPE_RESTRICTOR){
            $joueur->crediter(self::PRIME_RESTRICTOR);
            self::lancerFlotteReduite($joueur);
            Tools::addMessage('Tutoriel : prime de '.self::PRIME_RESTRICTOR.' '.__('credit', 'credits', self::PRIME_RESTRICTOR).' pour une usine lourde et un Restrictor.');
        }
        elseif($etape === self::ETAPE_CONQUETE){
            $prime = self::primeDe(Vaisseau::CATALOGUE[Vaisseau::BARGE]['prix'] + Vaisseau::CATALOGUE[Vaisseau::TROUPE]['prix']);
            self::vider($joueur, array(self::planeteDeux($joueur), self::planeteTrois($joueur)));
            $joueur->crediter($prime);
            Tools::addMessage('Tutoriel : prime de '.$prime.' '.__('credit', 'credits', $prime).' pour une barge et une troupe d\'assaut.');
        }
        elseif($etape === self::ETAPE_FERMES){
            self::remplacerParDesFermes($joueur);
            $prime = self::primeDe(self::fermesManquantes($joueur) * Batiment::CATALOGUE[Batiment::FERME]['prix']);
            $joueur->crediter($prime);
            Tools::addMessage('Tutoriel : prime de '.$prime.' '.__('credit', 'credits', $prime).' pour construire les fermes.');
        }
        elseif($etape === self::ETAPE_ANALYSE){
            self::preparerPlaneteDeux($joueur);
            Tools::addMessage('Tutoriel : planète capturée ; la planète voisine vous attend.');
        }
        elseif($etape === self::ETAPE_BOMBARDEMENT){
            $prime = self::primeDe($joueur->prixVaisseau(Vaisseau::BOMBARDIER));
            $joueur->crediter($prime);
            Tools::addMessage('Tutoriel : prime de '.$prime.' '.__('credit', 'credits', $prime).' pour un Bombardier.');
        }
        elseif($etape === self::ETAPE_REPARATION){
            $prime = self::primeDe(self::coutDeRemiseEnEtat($joueur));
            $joueur->crediter($prime);
            Tools::addMessage('Tutoriel : prime de '.$prime.' '.__('credit', 'credits', $prime).' pour réparer et renflouer la flotte.');
        }
        elseif($etape === self::ETAPE_ASSASSIN){
            $joueur->crediter(self::PRIME_ASSASSIN);
            Tools::addMessage('Tutoriel : flotte remise en état, prime de '.self::PRIME_ASSASSIN.' '.__('credit', 'credits', self::PRIME_ASSASSIN).' pour un assassin, un saboteur et leurs transports.');
        }
        elseif($etape === Joueur::TUTO_END_STEP){
            MyPDO::getInstance()->query("UPDATE " . MyPDO::DB_FLAG . "joueur SET fin_tuto=? WHERE id=?",Tools::now(),$joueur->id);
            Tools::addMessage('Tutoriel terminé : vous avez appris toutes les mécaniques du jeu. '.strip_tags(self::phraseRevenuParMinute($joueur)));
        }
        else{
            Tools::addMessage('Tutoriel : étape réussie.');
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
            case self::ETAPE_HEROS:
                return self::possedePerso($joueur, Perso::ROLE_HEROS);
            case self::ETAPE_MENACE:
                return Menace::enCours($joueur->id) === null;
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
        if($joueur->etape_tuto === self::ETAPE_USINE && $batiment === Batiment::USINE_LEGERE){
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

    public static function titre(Joueur $joueur): string {
        switch($joueur->etape_tuto){
            case self::ETAPE_USINE:
                return 'Construire une usine';
            case self::ETAPE_RECONNAISSANCE:
                return 'Produire un vaisseau de reconnaissance';
            case self::ETAPE_EXPLORATION:
                return 'Partir dans l\'inconnu';
            case self::ETAPE_PREPARATION:
                return 'Préparer l\'assaut';
            case self::ETAPE_FLOTTE:
                return 'Former une flotte';
            case self::ETAPE_ENVOI:
                return 'Envoyer la flotte';
            case self::ETAPE_ASSAUT:
                return 'Prendre et tenir la planète pirate';
            case self::ETAPE_ANALYSE:
                return 'Reconnaître la planète voisine';
            case self::ETAPE_ORBITE:
                return 'Dégager l\'orbite';
            case self::ETAPE_BOMBARDEMENT:
                return 'Bombarder la défense';
            case self::ETAPE_REPARATION:
                return 'Réparer et renflouer la flotte';
            case self::ETAPE_ASSASSIN:
                return 'Assassiner le gouverneur';
            case self::ETAPE_SABOTAGE:
                return 'Saboter le bouclier planétaire';
            case self::ETAPE_HEROS:
                return 'Recruter un héros';
            case self::ETAPE_BONUS:
                return 'Les bonus de planète';
            case self::ETAPE_DEMOLITION:
                return 'Démolir un bâtiment';
            case self::ETAPE_MENACE:
                return 'Répondre à une menace pirate';
            case self::ETAPE_RESTRICTOR:
                return 'Anéantir une flotte avec un Restrictor';
            case self::ETAPE_CONQUETE:
                return 'Prendre les deux planètes restantes';
            case self::ETAPE_NOMMER:
                return 'Nommer une planète';
            case self::ETAPE_FERMES:
                return 'Des fermes partout';
        }
        return '';
    }

    public static function texte(Joueur $joueur): string {
        $idPlanete = Planete::premiereGouvernee($joueur->id);
        if($idPlanete === null){
            return 'Vous n\'avez plus de planète : conquérez-en une par la diplomatie pour poursuivre le tutoriel.';
        }
        $planete = new Planete($idPlanete);
        switch($joueur->etape_tuto){
            case self::ETAPE_USINE:
                return 'Votre planète '.$planete->getNom().' peut accueillir des bâtiments. Allez dans le menu Colonies, ouvrez sa fiche et construisez une usine de vaisseaux légers (curseur sur 1, puis Construire). Une construction prend un peu de temps : pour cette mission, sa durée est divisée par '.self::DIVISEUR_DUREES_DEMO.'.';
            case self::ETAPE_RECONNAISSANCE:
                return 'Sur la fiche de '.$planete->getNom().', l\'usine de vaisseaux légers peut produire un vaisseau de reconnaissance. Lancez sa production : pour cette mission, sa durée est divisée par '.self::DIVISEUR_DUREES_DEMO.'.';
            case self::ETAPE_EXPLORATION:
                if(self::explicationEnAttente($joueur)){
                    return 'Votre vaisseau de reconnaissance est parti dans l\'inconnu : il est en transit. Le compteur « en route » en haut de l\'écran, à côté de la fusée, compte les déplacements de vaisseaux en cours. Quand le vaisseau reviendra avec ce qu\'il a trouvé, le tutoriel continuera.';
                }
                return 'Un système voisin, encore inconnu, existe près du vôtre. Allez dans le menu Flottes : sur '.$planete->getNom().', '.self::action('chercher', 'Chercher').' envoie votre vaisseau de reconnaissance chercher un système dans l\'inconnu, et il revient avec ce qu\'il a trouvé. Pendant le tutoriel il réussit à coup sûr ; plus tard il peut ne rien trouver, voire ne pas revenir.';
            case self::ETAPE_PREPARATION:
                return 'Le système voisin est découvert : sa planète '.self::planeteCible($joueur)->getNom().' est aux mains des Pirates. Préparez l\'assaut sur la fiche de '.$planete->getNom().' : construisez une usine de vaisseaux moyens et une académie, puis produisez '.self::FREGATES_REQUISES.' '.__('fregate', 'fregates', self::FREGATES_REQUISES).', '.self::BARGES_REQUISES.' '.__('barge', 'barges', self::BARGES_REQUISES).', '.self::TROUPES_REQUISES.' '.__('troupe', 'troupes', self::TROUPES_REQUISES).' d\'assaut et '.self::CHASSEURS_REQUIS.' '.__('chasseur', 'chasseurs', self::CHASSEURS_REQUIS).' (réglez le curseur avant '.self::action('produire', 'Produire').' : les unités sortent une par une). La frégate détruit la défense avec les chasseurs qu\'elle embarque ('.Vaisseau::CATALOGUE['fregate']['chasseurs'].' au plus) ; seule la barge débarque les troupes, et seules les troupes embarquées dans une barge débarquent ('.Vaisseau::CATALOGUE['barge']['troupes'].' au plus). Vous les embarquerez vous-même.';
            case self::ETAPE_FLOTTE:
                return 'Une flotte regroupe vos vaisseaux moyens et lourds (frégate, barge, capital). Allez dans le menu Flottes : sur l\'encart de '.$planete->getNom().', '.self::action('creer_flotte', 'Créer une flotte').' (en haut à droite) vous laisse cocher la frégate et la barge, puis '.self::action('valider', 'Enregistrer').'.';
            case self::ETAPE_ENVOI:
                if(self::explicationEnAttente($joueur)){
                    return 'Le trajet vers '.self::planeteCible($joueur)->getNom().' est long. Ouvrez le menu Carte pour le suivre en direct : votre flotte avance sur un trajet en pointillés entre les deux systèmes. En attendant : sans analyse par un vaisseau de reconnaissance ('.self::action('reconnaitre', 'Reconnaître').'), on ne sait pas si une planète est protégée par un bouclier et un canon, ni si des flottes la gardent en orbite. Si elle en a, vous devrez les combattre avant de pouvoir débarquer.';
                }
                return 'Dans le menu Flottes, ouvrez '.self::action('embarquer', 'Embarquer').' sur la barge de votre flotte : réglez le curseur des troupes sur '.self::TROUPES_REQUISES.' '.__('troupe', 'troupes', self::TROUPES_REQUISES).' et validez ; sur la frégate, réglez celui des chasseurs sur '.self::CHASSEURS_REQUIS.' et validez. Un seul bouton valide tous les curseurs du panneau, et un curseur laissé à 0 n\'embarque rien. Ensuite '.self::action('voyager', 'Voyager').' sur votre flotte : touchez le système voisin, puis la planète '.self::planeteCible($joueur)->getNom().' : le voyage part aussitôt. À l\'arrivée, la flotte pirate en orbite engage la vôtre automatiquement : le combat aérien n\'est pas un choix.';
            case self::ETAPE_ASSAUT:
                return 'Votre flotte est arrivée : le combat aérien contre la flotte pirate en orbite de '.self::planeteCible($joueur)->getNom().' s\'est déclenché tout seul, les chasseurs embarqués sur la frégate combattent avec elle. Le rapport de bataille s\'ouvre à l\'arrivée : "Résoudre" le déroule en direct. Pendant le tutoriel vous le gagnez d\'avance. Cette planète n\'a ni bouclier ni canon : une fois l\'orbite dégagée, touchez la planète sur la carte et '.self::action('debarquement', 'Débarquer').' les troupes de vos barges. Les troupes débarquées deviennent l\'armée d\'occupation : tant qu\'elles sont présentes, la révolte de la planète ne progresse plus. Si l\'assaut échoue, produisez de nouvelles troupes et recommencez.';
            case self::ETAPE_ANALYSE:
                $deux = self::planeteDeux($joueur);
                return 'Planète capturée et tenue. Inutile de faire de la diplomatie ni de la rallier à votre cause : tant que votre garnison y reste, ses bâtiments produisent, avec un léger malus de temps ('.Planete::MALUS_OCCUPATION_POURCENT.ESPACE_INSECABLE.'%). Si la garnison disparaît ou est détruite, la planète redevient neutre, élit un gouverneur une fois sur deux et reconstruit ses défenses. Plus tard, un diplomate pourra apaiser sa révolte jusqu\'à 0 % : elle sera alors pleinement acquise et votre garnison pourra partir. Place à la planète voisine '.($deux === null ? '' : $deux->getNom()).' : elle a un gouverneur. Envoyez-y votre vaisseau de reconnaissance (menu Flottes, '.self::action('reconnaitre', 'Reconnaître').') : une reconnaissance ne déclenche aucun combat (un joueur adverse peut pourtant l\'attaquer) et, à l\'arrivée, elle analyse la planète : garnison, vaisseaux en orbite, bâtiments et gouverneur, qui restaient inconnus.';
            case self::ETAPE_ORBITE:
                return 'L\'analyse montre un gouverneur, un bouclier planétaire et seulement '.self::ORBITE_CHASSEURS.' chasseur en orbite. Les chasseurs de votre frégate sont à bord : dans le menu Flottes, ouvrez '.self::action('decharger', 'Débarquer').' sur la frégate, poussez le curseur des chasseurs au maximum et validez : ils descendent de la frégate. Dans un même système, les vaisseaux légers peuvent se déplacer seuls : envoyez uniquement les chasseurs sur la planète voisine ('.self::action('voyager', 'Voyager').'), l\'arrivée déclenche le combat aérien. Les chasseurs ne combattent que dans l\'espace : ils ne touchent ni au bouclier ni au canon de la planète. Une orbite vide réduit fortement les chances que l\'espion se fasse attraper : chaque vaisseau en orbite retire '.Perso::PENALITE_ORBITE_PAR_VAISSEAU_POURCENT.ESPACE_INSECABLE.'% à ses chances.';
            case self::ETAPE_BOMBARDEMENT:
                $deux = self::planeteDeux($joueur);
                return 'Vous dominez l\'espace aérien de '.$deux->getNom().', mais son bouclier et son canon sont intacts : le combat aérien ne les touche pas. Une fois l\'espace dominé, les gros vaisseaux (frégate, capital, Restrictor) bombardent le canon ; le bouclier, lui, ne cède qu\'au Bombardier, un vaisseau spécialisé (usine de vaisseaux moyens), ou, bien plus lentement, au sabotage d\'un assassin. C\'est risqué : à chaque frappe, tant qu\'il n\'est pas détruit, le canon riposte avec '.Combat::RIPOSTE_CANON_MULTIPLICATEUR.' fois sa valeur en dégâts. Le bombardement ne part pas tout seul : envoyez d\'abord votre flotte sur '.$deux->getNom().' ('.self::action('voyager', 'Voyager').'), puis, sur la fiche de la planète, '.self::action('bombardier', 'Bombarder').' pour détruire le canon. Produisez ensuite un Bombardier sur '.$planete->getNom().' (une prime le couvre), envoyez-le sur la planète et bombardez de nouveau pour faire tomber le bouclier. Pendant le tutoriel, la riposte ne détruit rien.';
            case self::ETAPE_REPARATION:
                return 'Défense détruite, mais le canon a riposté : votre frégate est abîmée, comme le montre la barre de vie au-dessus de son image. Un vaisseau se répare sur une planète que vous gouvernez et qui a l\'usine de sa catégorie (frégate : usine de vaisseaux moyens) ; la réparation coûte la moitié de son prix et prend la moitié de son temps de production, au prorata des dégâts. Ramenez la flotte sur '.$planete->getNom().' ('.self::action('voyager', 'Voyager').'), puis '.self::action('reparer', 'Réparer').'. Ensuite, '.self::action('renflouer', 'Renflouer la flotte').' produit les chasseurs et les troupes d\'assaut qui manquent dans ses vaisseaux : chacun embarque tout seul à sa sortie d\'usine. Une prime couvre les frais.';
            case self::ETAPE_ASSASSIN:
                return 'Tant qu\'un gouverneur est en place, on ne peut ni gouverner la planète ni baisser sa révolte : il faut l\'éliminer. Recrutez un assassin à l\'académie de '.$planete->getNom().' ('.Perso::ROLES[Perso::ROLE_ASSASSIN]['prix'].ESPACE_INSECABLE.'cr), produisez un transport personnel, faites-y monter l\'assassin (sa fiche, '.self::action('embarquer', 'Monter dans un transport').'), envoyez le transport sur la planète voisine ('.self::action('voyager', 'Voyager').', même système), puis '.self::action('assassin', 'Assassiner').' le gouverneur depuis la fiche de l\'assassin.';
            case self::ETAPE_SABOTAGE:
                return 'Le gouverneur est éliminé, mais le bouclier planétaire interdit encore tout débarquement de troupes : tant qu\'il existe, la flotte ne peut pas débarquer. L\'assassin ne sabote pas : c\'est le métier du saboteur. Recrutez un saboteur à l\'académie de '.$planete->getNom().' ('.Perso::ROLES[Perso::ROLE_SABOTEUR]['prix'].ESPACE_INSECABLE.'cr), produisez un second transport personnel, faites-y monter le saboteur, envoyez-le sur la planète voisine, puis '.self::action('saboter', 'Saboter').' le bouclier planétaire depuis sa fiche.';
            case self::ETAPE_HEROS:
                return 'Recrutez maintenant un héros à l\'académie de '.$planete->getNom().' ('.Perso::ROLES[Perso::ROLE_HEROS]['prix'].ESPACE_INSECABLE.'cr). Présent sur une planète, il ajoute '.Perso::HEROS_SUCCESS_PER_STAR_PERCENT.ESPACE_INSECABLE.'% de chances de réussite par étoile de diplomatie aux diplomates qui s\'y trouvent, et '.Combat::HEROS_BONUS_PAR_ETOILE_POURCENT.ESPACE_INSECABLE.'% de défense par étoile de force face aux menaces pirates.';
            case self::ETAPE_BONUS:
                return 'Certaines planètes portent un bonus, visible sur leur fiche, qui profite à leur gouverneur : '.self::texteBonus().' Quand vous avez compris, validez.';
            case self::ETAPE_DEMOLITION:
                return 'Sur la fiche d\'une de vos planètes, '.self::action('demolir', 'Démolir').' supprime un bâtiment et rembourse '.Batiment::REFUND_PERCENT.ESPACE_INSECABLE.'% de son prix : l\'emplacement redevient libre. C\'est impossible tant qu\'une production occupe toutes les usines de ce type. Quand vous avez compris, validez.';
            case self::ETAPE_MENACE:
                return 'Une flotte pirate menace '.$planete->getNom().'. Allez dans le menu Flottes : '.self::action('combattre', 'Combattre').' l\'oppose à vos vaisseaux présents sur la planète (bonus des héros et de la citadelle) ; '.self::action('laisser', 'Laisser').' laisse les Pirates détourner '.Detournement::POURCENT.ESPACE_INSECABLE.'% de '.Detournement::DUREE_HEURES.' h de revenus. Sans réponse sous '.intdiv(Menace::EXPIRATION_SECONDES, Planete::SECONDS_PER_HOUR).' h, ils détournent. Répondez pour continuer.';
            case self::ETAPE_RESTRICTOR:
                $cible = self::planeteTrois($joueur);
                $deux = self::planeteDeux($joueur);
                return 'Une flotte pirate réduite ('.self::FLOTTE_REDUITE.' '.__('chasseur', 'chasseurs', self::FLOTTE_REDUITE).') est stationnée sur '.($cible === null ? 'une planète voisine' : $cible->getNom()).'. Une flotte battue s\'enfuit vers la planète alliée ou neutre la plus proche : le Restrictor l\'en empêche, tant qu\'il vit dans votre flotte. Construisez une usine de vaisseaux lourds sur '.$planete->getNom().' et produisez un Restrictor ('.Vaisseau::CATALOGUE[Vaisseau::RESTRICTOR]['prix'].ESPACE_INSECABLE.'cr) : il embarque '.Vaisseau::CATALOGUE[Vaisseau::RESTRICTOR][Vaisseau::CAPACITE_CHASSEURS].' '.__('chasseur', 'chasseurs', Vaisseau::CATALOGUE[Vaisseau::RESTRICTOR][Vaisseau::CAPACITE_CHASSEURS]).' et '.Vaisseau::CATALOGUE[Vaisseau::RESTRICTOR][Vaisseau::CAPACITE_TROUPES].' '.__('troupe', 'troupes', Vaisseau::CATALOGUE[Vaisseau::RESTRICTOR][Vaisseau::CAPACITE_TROUPES]).' d\'assaut. Menu Flottes : '.self::action('voyager', 'Voyager').' avec lui sur '.($deux === null ? 'la planète voisine' : $deux->getNom()).', déjà nettoyée, où vos chasseurs vous attendent. Là, '.self::action('embarquer', 'Embarquer').' les '.Vaisseau::CATALOGUE[Vaisseau::RESTRICTOR][Vaisseau::CAPACITE_CHASSEURS].' chasseurs sur le Restrictor (curseur des chasseurs sur '.Vaisseau::CATALOGUE[Vaisseau::RESTRICTOR][Vaisseau::CAPACITE_CHASSEURS].', celui des troupes à 0, puis validez), et '.self::action('voyager', 'Voyager').' sur '.($cible === null ? 'la planète pirate' : $cible->getNom()).' : l\'arrivée déclenche le combat tout seul, et pendant le tutoriel vous le gagnez d\'avance.';
            case self::ETAPE_CONQUETE:
                $deux = self::planeteDeux($joueur);
                $trois = self::planeteTrois($joueur);
                return $deux->getNom().' et '.$trois->getNom().' ne sont plus défendues, mais personne ne les gouverne : les Pirates peuvent encore les reprendre. Prenez-les, comme la première. Menu Flottes : produisez une barge et une troupe d\'assaut sur '.$planete->getNom().' (prime comprise), '.self::action('embarquer', 'Embarquer').' la troupe dans la barge, puis '.self::action('voyager', 'Voyager').' sur '.$deux->getNom().' et '.self::action('debarquement', 'Débarquer').'. Une troupe de renfort vous y attend ensuite : embarquez-la, voyagez sur '.$trois->getNom().' et débarquez. Une barge débarque toutes ses troupes sur une seule planète, d\'où le renfort ; pendant le tutoriel, le débarquement est gagné d\'avance.';
            case self::ETAPE_NOMMER:
                return 'Vous gouvernez les trois planètes du système voisin. Un gouverneur dont un perso se trouve sur la planète peut la renommer : ouvrez la fiche d\'une planète où l\'un de vos persos est présent (l\'assassin est resté sur '.self::planeteDeux($joueur)->getNom().') et '.self::action('renommer', 'Renommer la planète').'. Si le gouverneur perd la planète, elle reprend son nom d\'origine.';
            case self::ETAPE_FERMES:
                return 'Chaque ferme rapporte '.Batiment::FERME_INCOME.ESPACE_INSECABLE.'cr/h pour '.Batiment::CATALOGUE[Batiment::FERME]['maintenance'].ESPACE_INSECABLE.'cr/h de maintenance. Une prime couvre le coût : sur chacune de vos trois planètes du système voisin (menu Colonies, puis la fiche de la planète), construisez des fermes sur tous les emplacements (curseur au maximum, puis Construire), rien d\'autre ; elles arrivent après leur durée de construction. '.self::phraseRevenuParMinute($joueur);
        }
        return '';
    }

    private static function action(string $icone, string $libelle): string {
        return '<span class="tuto-action">'.Icone::html($icone, Vue::ICONE_TEXTE_TAILLE).' '.htmlspecialchars($libelle).'</span>';
    }

    private static function texteBonus(): string {
        $bonus = array();
        foreach(array_keys(Bonus::CATALOGUE) as $cle){
            array_push($bonus, Bonus::libelle($cle).' ('.Bonus::description($cle).')');
        }
        return implode(' ; ', $bonus).'.';
    }

    public static function texteIcones(): string {
        return 'Crédits : votre monnaie, dépensée en bâtiments, vaisseaux, troupes et recrutements. '
            .'Cr/h : votre revenu net par heure. Chaque planète rapporte '.Batiment::BASE_INCOME.ESPACE_INSECABLE.'cr/h, chaque ferme '.Batiment::FERME_INCOME.' de plus ; hors tutoriel, chaque bâtiment coûte sa maintenance, et un revenu négatif interdit de construire. Construisez des fermes, démolissez l\'inutile. '
            .'Planètes (sur grand écran ; sur téléphone, voyez le QG) : le nombre de planètes que vous gouvernez ; conquérez-en par la force ou la diplomatie. '
            .'En route : le nombre de déplacements de vaisseaux en cours, visibles sur la page Flottes.';
    }

}
