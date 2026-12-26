<?php

// Once the tutorial is over, one objective after another shows what the game still has to offer.
class Mission {

    const ORDRES = 'ordres';
    const ESCARMOUCHE = 'escarmouche';
    const STATION = 'station';
    const CORVETTE = 'corvette';
    const CASERNE = 'caserne';
    const VEHICULE = 'vehicule';
    const HEROS = 'heros';
    const BASE = 'base';
    const ECOUTE = 'ecoute';
    const ROUTE = 'route';
    const RECHERCHE = 'recherche';
    const CORRUPTION = 'corruption';
    const RAID = 'raid';
    const ARME = 'arme';
    const HEROS_VOULUS = 2;
    // "rubrique" opens in the window of a planet of the player, "colonne" is built there, "vaisseau" stands in his fleet, "camp" reserves the mission.
    const CATALOGUE = array(
        self::ORDRES => array('objectif' => 'Donner un ordre de bataille', 'page' => Page::FLOTTES.'#ordres', 'prime' => 200),
        self::ESCARMOUCHE => array('objectif' => 'Livrer un combat d\'entraînement', 'page' => Page::FLOTTES.'#escarmouche', 'prime' => 200),
        self::STATION => array('objectif' => 'Construire une station', 'rubrique' => PlaneteSurLaCarte::RUBRIQUE_STATION, 'prime' => 300, 'colonne' => Station::NIVEAU),
        self::CORVETTE => array('objectif' => 'Produire une corvette', 'rubrique' => PlaneteSurLaCarte::RUBRIQUE_STATION, 'prime' => 300, 'vaisseau' => Vaisseau::CORVETTE),
        self::CASERNE => array('objectif' => 'Construire une caserne', 'rubrique' => Batiment::ANCRE.Batiment::CASERNE, 'prime' => 300, 'colonne' => Batiment::CASERNE),
        self::VEHICULE => array('objectif' => 'Produire un véhicule léger', 'rubrique' => PlaneteSurLaCarte::RUBRIQUE_BATIMENTS, 'prime' => 400, 'vaisseau' => Vaisseau::VEHICULE_LEGER),
        self::HEROS => array('objectif' => 'Réunir '.self::HEROS_VOULUS.' héros', 'page' => Page::PERSOS, 'prime' => 500),
        self::BASE => array('objectif' => 'Construire un bouclier de base', 'rubrique' => Batiment::ANCRE.Batiment::GENERATEUR_BOUCLIER, 'prime' => 500, 'colonne' => Batiment::GENERATEUR_BOUCLIER),
        self::ECOUTE => array('objectif' => 'Construire un poste d\'écoute', 'rubrique' => Batiment::ANCRE.Batiment::POSTE_ECOUTE, 'prime' => 400, 'colonne' => Batiment::POSTE_ECOUTE),
        self::ROUTE => array('objectif' => 'Tenir les deux bouts d\'une route commerciale', 'page' => Page::CARTE, 'prime' => 600),
        self::RECHERCHE => array('objectif' => 'Acheter une amélioration dans un centre de recherche', 'rubrique' => Batiment::ANCRE.Batiment::CENTRE_RECHERCHE, 'prime' => 800),
        self::CORRUPTION => array('objectif' => 'Corrompre une planète', 'page' => Page::PERSOS, 'prime' => 1000, 'camp' => Camp::PIRATES),
        self::RAID => array('objectif' => 'Prendre une planète par un raid furtif', 'page' => Page::CARTE, 'prime' => 1000, 'camp' => Camp::REBELLION),
        self::ARME => array('objectif' => 'Construire l\'arme ultime', 'rubrique' => PlaneteSurLaCarte::RUBRIQUE_BATIMENTS, 'prime' => 3000, 'camp' => Camp::EMPIRE, 'vaisseau' => Vaisseau::ARME_ULTIME),
    );

    private static function reussies(Joueur $joueur): array {
        return array_column(MyPDO::getInstance()->query("SELECT cle FROM mission_reussie WHERE id_joueur=?",$joueur->id), 'cle');
    }

    public static function estReussie(Joueur $joueur, string $cle): bool {
        return in_array($cle, self::reussies($joueur), true);
    }

    // Where the mission is carried out.
    public static function adresse(Joueur $joueur, string $cle): string {
        $infos = self::CATALOGUE[$cle];
        if(isset($infos['page'])){
            return Page::lien($infos['page']);
        }
        $idPlanete = Planete::premiereGouvernee($joueur->id);
        return $idPlanete === null ? Page::lien(Page::CARTE) : Page::planete($idPlanete, $infos['rubrique']);
    }

    private static function duCamp(Joueur $joueur): array {
        return array_keys(array_filter(self::CATALOGUE, fn($mission) => !isset($mission['camp']) || $mission['camp'] === $joueur->id_camp));
    }

    // The mission under way with its rank, null once they are all done.
    public static function enCours(Joueur $joueur): ?array {
        $missions = self::duCamp($joueur);
        $restantes = array_values(array_diff($missions, self::reussies($joueur)));
        if($joueur->enTuto() || count($restantes) === 0){
            return null;
        }
        return array('cle' => $restantes[0], 'rang' => count($missions) - count($restantes) + 1, 'total' => count($missions));
    }

    public static function avancer(Joueur $joueur): void {
        $mission = self::enCours($joueur);
        while($mission !== null && self::estAtteinte($joueur, $mission['cle'])){
            self::reussir($joueur, $mission['cle']);
            $mission = self::enCours($joueur);
        }
    }

    // Two pages can be served at once: only the one that writes the line pays the reward.
    public static function reussir(Joueur $joueur, string $cle): void {
        if($joueur->enTuto()){
            return;
        }
        $db = MyPDO::getInstance();
        $db->query("INSERT IGNORE INTO mission_reussie (id_joueur,cle) VALUES (?,?)",$joueur->id,$cle);
        if($db->lastRowCount === 1){
            $joueur->crediter(self::CATALOGUE[$cle]['prime']);
            Tools::addMessage('Mission réussie : '.self::CATALOGUE[$cle]['objectif'].'. +'.self::CATALOGUE[$cle]['prime'].ESPACE_INSECABLE.'cr.');
        }
    }

    private static function estAtteinte(Joueur $joueur, string $cle): bool {
        $mission = self::CATALOGUE[$cle];
        if(isset($mission['colonne'])){
            $query = "SELECT id FROM planete WHERE gouverneur=? AND " . $mission['colonne'] . ">0 LIMIT 1";
            return !empty(MyPDO::getInstance()->query($query,$joueur->id));
        }
        if(isset($mission['vaisseau'])){
            return isset(Vaisseau::compositionDuJoueur($joueur->id)[$mission['vaisseau']]);
        }
        switch($cle){
            case self::HEROS:
                return count(array_filter(Perso::liste($joueur), fn($perso) => $perso->heros !== null)) >= self::HEROS_VOULUS;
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
