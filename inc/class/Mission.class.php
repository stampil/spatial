<?php

// What comes after the tutorial: lessons, each one a list of objectives the player does in the order he likes.
class Mission {

    const CASERNE = 'caserne';
    const ANTICHARS = 'antichars';
    const STATION = 'station';
    const USINE = 'usine';
    const CHASSEURS = 'chasseurs';
    const ACADEMIE = 'academie';
    const DIPLOMATE = 'diplomate';
    const DIPLOMATIE = 'diplomatie';
    const INFILTRATEUR = 'infiltrateur';
    const VOL = 'vol';
    const ECLAIREUR = 'eclaireur';
    const SONDE = 'sonde';
    const ENERGIE = 'energie';
    const BASE = 'base';
    const ECOUTE = 'ecoute';
    const STATION_AGRANDIE = 'station2';
    const CORVETTE = 'corvette';
    const TECHNOLOGIE = 'technologie';
    const COMMANDANT = 'commandant';
    const HEROS = 'heros';
    const VEHICULE = 'vehicule';
    const ORDRES = 'ordres';
    const ESCARMOUCHE = 'escarmouche';
    const ROUTE = 'route';
    const RECHERCHE = 'recherche';
    const CORRUPTEUR = 'corrupteur';
    const CORRUPTION = 'corruption';
    const RAID = 'raid';
    const ARME = 'arme';
    const HEROS_VOULUS = 2;
    const UNITES_VOULUES = 2;
    const LECONS = array(
        1 => array('titre' => 'Production', 'objectifs' => array(self::CASERNE, self::ANTICHARS, self::STATION, self::USINE, self::CHASSEURS)),
        2 => array('titre' => 'Agents', 'objectifs' => array(self::ACADEMIE, self::DIPLOMATE, self::DIPLOMATIE, self::INFILTRATEUR, self::VOL, self::ECLAIREUR, self::SONDE)),
        3 => array('titre' => 'Défense', 'objectifs' => array(self::ENERGIE, self::BASE, self::ECOUTE)),
        4 => array('titre' => 'Commandement', 'objectifs' => array(self::STATION_AGRANDIE, self::CORVETTE, self::TECHNOLOGIE, self::COMMANDANT, self::HEROS, self::VEHICULE)),
        5 => array('titre' => 'Entraînement', 'objectifs' => array(self::ORDRES, self::ESCARMOUCHE)),
        6 => array('titre' => 'Suprématie', 'objectifs' => array(self::ROUTE, self::RECHERCHE, self::CORRUPTEUR, self::CORRUPTION, self::RAID, self::ARME)),
    );
    // "rubrique" opens in the window of a planet that has "lieu", else what builds this "lieu"; "page" stands for the other objectives.
    // "colonne" and "niveau", "unite" and "nombre", or "role" tell when it is done; "prealable" is what the player must own first.
    const CATALOGUE = array(
        self::CASERNE => array('objectif' => 'Construire une caserne', 'prime' => 300, 'rubrique' => Batiment::ANCRE.Batiment::CASERNE, 'colonne' => Batiment::CASERNE, 'niveau' => 1),
        self::ANTICHARS => array('objectif' => 'Produire '.self::UNITES_VOULUES.' antichars', 'prime' => 100, 'rubrique' => Vaisseau::ANCRE.Vaisseau::ANTICHAR, 'lieu' => Batiment::CASERNE,
            'unite' => Vaisseau::ANTICHAR, 'nombre' => self::UNITES_VOULUES),
        self::STATION => array('objectif' => 'Construire une station', 'prime' => 300, 'rubrique' => PlaneteSurLaCarte::RUBRIQUE_STATION, 'colonne' => Station::NIVEAU, 'niveau' => 1),
        self::USINE => array('objectif' => 'Construire une usine légère', 'prime' => 100, 'rubrique' => Batiment::ANCRE.Batiment::USINE_LEGERE, 'colonne' => Batiment::USINE_LEGERE, 'niveau' => 1),
        self::CHASSEURS => array('objectif' => 'Produire '.self::UNITES_VOULUES.' chasseurs', 'prime' => 100, 'rubrique' => Vaisseau::ANCRE.Vaisseau::CHASSEUR, 'lieu' => Batiment::USINE_LEGERE,
            'unite' => Vaisseau::CHASSEUR, 'nombre' => self::UNITES_VOULUES),
        self::ACADEMIE => array('objectif' => 'Construire une académie', 'prime' => 200, 'rubrique' => Batiment::ANCRE.Batiment::ACADEMIE, 'colonne' => Batiment::ACADEMIE, 'niveau' => 1),
        self::DIPLOMATE => array('objectif' => 'Recruter un diplomate', 'prime' => 100, 'rubrique' => Perso::ANCRE_ROLE.Perso::ROLE_DIPLOMATE, 'lieu' => Batiment::ACADEMIE, 'role' => Perso::ROLE_DIPLOMATE),
        self::DIPLOMATIE => array('objectif' => 'Envoyer un perso en mission', 'prime' => 100, 'page' => Page::PERSO, 'prealable' => self::DIPLOMATE),
        self::INFILTRATEUR => array('objectif' => 'Recruter un infiltrateur', 'prime' => 100, 'rubrique' => Perso::ANCRE_ROLE.Perso::ROLE_INFILTRATEUR, 'lieu' => Batiment::ACADEMIE,
            'camps' => Technologie::CAMPS_VOLEURS, 'role' => Perso::ROLE_INFILTRATEUR),
        self::VOL => array('objectif' => 'Voler une technologie', 'prime' => 400, 'page' => Page::PERSO, 'prealable' => self::INFILTRATEUR, 'camps' => Technologie::CAMPS_VOLEURS),
        self::ECLAIREUR => array('objectif' => 'Produire un vaisseau de reconnaissance', 'prime' => 100, 'rubrique' => Vaisseau::ANCRE.Vaisseau::RECONNAISSANCE, 'lieu' => Batiment::USINE_LEGERE,
            'unite' => Vaisseau::RECONNAISSANCE, 'nombre' => 1),
        self::SONDE => array('objectif' => 'Reconnaître une planète', 'prime' => 200, 'page' => Page::FLOTTES, 'prealable' => self::ECLAIREUR),
        self::ENERGIE => array('objectif' => 'Construire un générateur d\'énergie', 'prime' => 100, 'rubrique' => Batiment::ANCRE.Batiment::GENERATEUR_ENERGIE, 'colonne' => Batiment::GENERATEUR_ENERGIE, 'niveau' => 1),
        self::BASE => array('objectif' => 'Construire un bouclier de base', 'prime' => 500, 'rubrique' => Batiment::ANCRE.Batiment::GENERATEUR_BOUCLIER, 'colonne' => Batiment::GENERATEUR_BOUCLIER, 'niveau' => 1),
        self::ECOUTE => array('objectif' => 'Construire un poste d\'écoute', 'prime' => 400, 'rubrique' => Batiment::ANCRE.Batiment::POSTE_ECOUTE, 'colonne' => Batiment::POSTE_ECOUTE, 'niveau' => 1),
        self::STATION_AGRANDIE => array('objectif' => 'Porter une station au niveau 2', 'prime' => 200, 'rubrique' => PlaneteSurLaCarte::RUBRIQUE_STATION, 'colonne' => Station::NIVEAU, 'niveau' => 2),
        self::CORVETTE => array('objectif' => 'Produire une corvette', 'prime' => 300, 'rubrique' => Vaisseau::ANCRE.Vaisseau::CORVETTE, 'lieu' => Station::NIVEAU, 'unite' => Vaisseau::CORVETTE, 'nombre' => 1),
        self::TECHNOLOGIE => array('objectif' => 'Acheter le palier 2', 'prime' => 400, 'lieu' => Batiment::ACADEMIE, 'camps' => Technologie::CAMPS_ACHETEURS),
        self::COMMANDANT => array('objectif' => 'Recruter un commandant de flotte', 'prime' => 200, 'rubrique' => Perso::ANCRE_ROLE.Perso::ROLE_COMMANDANT_FLOTTE, 'lieu' => Batiment::ACADEMIE,
            'role' => Perso::ROLE_COMMANDANT_FLOTTE),
        self::HEROS => array('objectif' => 'Réunir '.self::HEROS_VOULUS.' héros', 'prime' => 500, 'rubrique' => Batiment::ANCRE_ATELIER.Batiment::ACADEMIE, 'lieu' => Batiment::ACADEMIE,
            'cible' => Perso::ANCRE_ROLE.Perso::ROLE_HEROS),
        self::VEHICULE => array('objectif' => 'Produire un véhicule léger', 'prime' => 400, 'rubrique' => Vaisseau::ANCRE.Vaisseau::VEHICULE_LEGER, 'lieu' => Batiment::USINE_VEHICULES,
            'unite' => Vaisseau::VEHICULE_LEGER, 'nombre' => 1),
        self::ORDRES => array('objectif' => 'Donner un ordre de bataille', 'prime' => 200, 'page' => Page::FLOTTES),
        self::ESCARMOUCHE => array('objectif' => 'Livrer un combat d\'entraînement', 'prime' => 200, 'page' => Page::FLOTTES),
        self::ROUTE => array('objectif' => 'Tenir les deux bouts d\'une route commerciale', 'prime' => 600, 'page' => Page::CARTE),
        self::RECHERCHE => array('objectif' => 'Acheter une amélioration', 'prime' => 800, 'rubrique' => Batiment::ANCRE_ATELIER.Batiment::CENTRE_RECHERCHE, 'lieu' => Batiment::CENTRE_RECHERCHE),
        self::CORRUPTEUR => array('objectif' => 'Recruter un corrupteur', 'prime' => 100, 'rubrique' => Perso::ANCRE_ROLE.Perso::ROLE_CORRUPTEUR, 'lieu' => Batiment::ACADEMIE,
            'camps' => array(Camp::PIRATES), 'role' => Perso::ROLE_CORRUPTEUR),
        self::CORRUPTION => array('objectif' => 'Corrompre une planète', 'prime' => 1000, 'page' => Page::PERSO, 'prealable' => self::CORRUPTEUR, 'camps' => array(Camp::PIRATES)),
        self::RAID => array('objectif' => 'Prendre une planète par un raid furtif', 'prime' => 1000, 'page' => Page::CARTE, 'camps' => array(Camp::REBELLION)),
        self::ARME => array('objectif' => 'Construire l\'arme ultime', 'prime' => 3000, 'rubrique' => Vaisseau::ANCRE.Vaisseau::ARME_ULTIME, 'lieu' => Station::NIVEAU, 'camps' => array(Camp::EMPIRE),
            'unite' => Vaisseau::ARME_ULTIME, 'nombre' => 1),
    );
    // Where the page has the section and the button of the objective.
    const ANCRES = array(self::ORDRES => 'ordres', self::ESCARMOUCHE => 'escarmouche');
    // The objective the player asked to be shown: the arrow points at its button.
    const PARAMETRE_FLECHE = 'fleche';
    const PARAMETRE_LECON = 'lecon';

    private static function reussies(Joueur $joueur): array {
        return array_column(MyPDO::getInstance()->query("SELECT cle FROM mission_reussie WHERE id_joueur=?",$joueur->id), 'cle');
    }

    public static function estReussie(Joueur $joueur, string $cle): bool {
        return in_array($cle, self::reussies($joueur), true);
    }

    private static function objectifsDeLaLecon(Joueur $joueur, int $numero): array {
        $objectifs = array();
        foreach(self::LECONS[$numero]['objectifs'] as $cle){
            if(!isset(self::CATALOGUE[$cle]['camps']) || in_array($joueur->id_camp, self::CATALOGUE[$cle]['camps'], true)){
                $objectifs[] = $cle;
            }
        }
        return $objectifs;
    }

    private static function restants(Joueur $joueur): array {
        $restants = array();
        $reussies = self::reussies($joueur);
        foreach(array_keys(self::LECONS) as $numero){
            $restants = array_merge($restants, array_diff(self::objectifsDeLaLecon($joueur, $numero), $reussies));
        }
        return $restants;
    }

    // Every lesson: its number => its title, and each of its objectives => done or not.
    public static function lecons(Joueur $joueur): array {
        $reussies = self::reussies($joueur);
        $lecons = array();
        foreach(self::LECONS as $numero => $infos){
            $objectifs = array();
            foreach(self::objectifsDeLaLecon($joueur, $numero) as $cle){
                $objectifs[$cle] = in_array($cle, $reussies, true);
            }
            $lecons[$numero] = array('titre' => $infos['titre'], 'objectifs' => $objectifs, 'finie' => !in_array(false, $objectifs, true));
        }
        return $lecons;
    }

    // The number of the first lesson that is not over, null once they all are.
    public static function leconEnCours(array $lecons): ?int {
        foreach($lecons as $numero => $lecon){
            if(!$lecon['finie']){
                return $numero;
            }
        }
        return null;
    }

    // ---- Where an objective is done

    // What to do now for this objective: first the agent or the ship it needs.
    private static function aFaire(Joueur $joueur, string $cle): string {
        $prealable = self::CATALOGUE[$cle]['prealable'] ?? null;
        if($prealable === null || self::estAtteint($joueur, $prealable, self::possessions($joueur))){
            return $cle;
        }
        return $prealable;
    }

    public static function adresse(Joueur $joueur, string $objectif): string {
        $parametres = array(self::PARAMETRE_FLECHE => $objectif);
        $cle = self::aFaire($joueur, $objectif);
        $infos = self::CATALOGUE[$cle];
        if(isset($infos['page'])){
            if($infos['page'] === Page::PERSO){
                $parametres['id'] = self::agentPour($joueur, $cle);
            }
            $ancre = isset(self::ANCRES[$cle]) ? '#'.self::ANCRES[$cle] : '';
            return Page::lien($infos['page'], $parametres).$ancre;
        }
        $idPlanete = self::planeteDe($joueur, $cle);
        if($idPlanete === null){
            return Page::lien(Page::CARTE);
        }
        return Page::lien(Page::CARTE, array('planete' => $idPlanete, 'rubrique' => self::rubriqueDe($joueur, $cle)) + $parametres);
    }

    private static function agentPour(Joueur $joueur, string $cle): int {
        $role = self::CATALOGUE[self::CATALOGUE[$cle]['prealable']]['role'];
        foreach(Perso::liste($joueur) as $perso){
            if($perso->role === $role){
                return $perso->id;
            }
        }
        throw new LogicException('Aucun perso pour '.$cle);
    }

    private static function planeteDe(Joueur $joueur, string $cle): ?int {
        return self::planeteEquipee($joueur, $cle) ?? Planete::premiereGouvernee($joueur->id);
    }

    // The planet of the player where the unit, the agent or the research of this objective is made.
    private static function planeteEquipee(Joueur $joueur, string $cle): ?int {
        if(!isset(self::CATALOGUE[$cle]['lieu'])){
            return null;
        }
        $query = "SELECT id FROM planete WHERE gouverneur=? AND " . self::CATALOGUE[$cle]['lieu'] . ">0 ORDER BY id LIMIT 1";
        $lignes = MyPDO::getInstance()->query($query,$joueur->id);
        return empty($lignes) ? null : (int) $lignes[0]->id;
    }

    // Without the building that makes it, the player is first led to this building.
    private static function rubriqueDe(Joueur $joueur, string $cle): string {
        $infos = self::CATALOGUE[$cle];
        $idPlanete = self::planeteEquipee($joueur, $cle);
        if($cle === self::TECHNOLOGIE && $idPlanete !== null){
            return Batiment::ANCRE_ATELIER.(new Planete($idPlanete))->lieuDuPalier();
        }
        if(!isset($infos['lieu']) || $idPlanete !== null){
            return $infos['rubrique'];
        }
        return $infos['lieu'] === Station::NIVEAU ? PlaneteSurLaCarte::RUBRIQUE_STATION : Batiment::ANCRE.$infos['lieu'];
    }

    // The arrow stays on the objective the player asked for, then goes on to the next ones of its lesson.
    private static function objectifMontre(Joueur $joueur): ?string {
        $demande = $_GET[self::PARAMETRE_FLECHE] ?? null;
        $restants = self::restants($joueur);
        if(in_array($demande, $restants, true)){
            return $demande;
        }
        foreach(array_keys(self::LECONS) as $numero){
            $objectifs = self::objectifsDeLaLecon($joueur, $numero);
            if(in_array($demande, $objectifs, true)){
                return array_values(array_intersect($objectifs, $restants))[0] ?? null;
            }
        }
        return null;
    }

    public static function attributsFleche(Joueur $joueur): string {
        $cle = self::objectifMontre($joueur);
        if($cle === null){
            return '';
        }
        return ' data-tuto-cible="'.self::cibleDe($joueur, self::aFaire($joueur, $cle)).'"';
    }

    private static function cibleDe(Joueur $joueur, string $cle): string {
        $infos = self::CATALOGUE[$cle];
        if(isset($infos['page'])){
            return $cle;
        }
        if(isset($infos['cible']) && self::planeteEquipee($joueur, $cle) !== null){
            return $infos['cible'];
        }
        return self::rubriqueDe($joueur, $cle);
    }

    // ---- What the player has done

    private static function possessions(Joueur $joueur): array {
        return array(
            'planetes' => MyPDO::getInstance()->query("SELECT * FROM planete WHERE gouverneur=?",$joueur->id),
            'unites' => Vaisseau::compositionDuJoueur($joueur->id),
            'persos' => Perso::liste($joueur),
        );
    }

    public static function avancer(Joueur $joueur): void {
        $restants = self::restants($joueur);
        if($joueur->ia || $joueur->enTuto() || count($restants) === 0){
            return;
        }
        $possessions = self::possessions($joueur);
        foreach($restants as $cle){
            if(self::estAtteint($joueur, $cle, $possessions)){
                self::reussir($joueur, $cle);
            }
        }
    }

    // Two pages can be served at once: only the one that writes the line pays the reward.
    public static function reussir(Joueur $joueur, string $cle): void {
        if($joueur->ia || $joueur->enTuto()){
            return;
        }
        $db = MyPDO::getInstance();
        $db->query("INSERT IGNORE INTO mission_reussie (id_joueur,cle) VALUES (?,?)",$joueur->id,$cle);
        if($db->lastRowCount === 1){
            $joueur->crediter(self::CATALOGUE[$cle]['prime']);
            Tools::addMessage('Objectif atteint : '.self::CATALOGUE[$cle]['objectif'].'. +'.self::CATALOGUE[$cle]['prime'].ESPACE_INSECABLE.'cr.'.self::leconFinieAvec($joueur, $cle));
        }
    }

    private static function leconFinieAvec(Joueur $joueur, string $cle): string {
        foreach(self::lecons($joueur) as $lecon){
            if(isset($lecon['objectifs'][$cle]) && $lecon['finie']){
                return ' Leçon «'.ESPACE_INSECABLE.$lecon['titre'].ESPACE_INSECABLE.'» terminée.';
            }
        }
        return '';
    }

    private static function estAtteint(Joueur $joueur, string $cle, array $possessions): bool {
        $objectif = self::CATALOGUE[$cle];
        if(isset($objectif['colonne'])){
            return count(array_filter(array_column($possessions['planetes'], $objectif['colonne']), fn($niveau) => $niveau >= $objectif['niveau'])) > 0;
        }
        if(isset($objectif['unite'])){
            return ($possessions['unites'][$objectif['unite']] ?? 0) >= $objectif['nombre'];
        }
        if(isset($objectif['role'])){
            return in_array($objectif['role'], array_column($possessions['persos'], 'role'), true);
        }
        switch($cle){
            case self::DIPLOMATIE:
                return count(array_filter(array_column($possessions['persos'], 'action_diplomatie'))) > 0;
            case self::VOL:
            case self::TECHNOLOGIE:
                return $joueur->palier > Technologie::PALIER_DEPART;
            case self::HEROS:
                return count(array_filter(array_column($possessions['persos'], 'heros'))) >= self::HEROS_VOULUS;
            case self::ROUTE:
                return count(Route::tenues($joueur)) > 0;
            case self::RECHERCHE:
                return !empty(MyPDO::getInstance()->query("SELECT cle FROM amelioration WHERE id_joueur=? LIMIT 1",$joueur->id));
            case self::CORRUPTION:
                return count(Corruption::corrompues($joueur)) > 0;
        }
        return false;
    }

}
