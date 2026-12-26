<?php

class Vaisseau {

    const TRAJET_SECONDES_PAR_UNITE = 1;
    const PERCENT = 100;
    const ILLUSTRATION_DECOUVERTE = 'evenement-decouverte';
    const ILLUSTRATION_RIEN = 'evenement-rien';
    const ILLUSTRATION_PERDU = 'evenement-perdu';
    const ILLUSTRATION_ANALYSE = 'evenement-analyse';
    const ILLUSTRATION_ARRIVEE = 'evenement-arrivee';
    const TITRE_ARRIVEE = 'Arrivée';
    const RECONNAISSANCE = 'reconnaissance';
    const CHASSEUR = 'chasseur';
    const BARGE = 'barge';
    const TROUPE = 'troupe_assaut';
    const GARDE = 'garde';
    const ANDROIDE = 'androide';
    const ELITE = 'elite';
    const ANTICHAR = 'antichar';
    const COMMANDO = 'commando';
    const VEHICULE_LEGER = 'vehicule_leger';
    const ANTIAERIEN = 'antiaerien';
    const CHAR_LOURD = 'char_lourd';
    const ARTILLERIE = 'artillerie';
    const AU_SOL = array(self::TROUPE, self::GARDE, self::ANDROIDE, self::ELITE, self::ANTICHAR, self::COMMANDO, self::VEHICULE_LEGER, self::ANTIAERIEN, self::CHAR_LOURD, self::ARTILLERIE);
    const RESTRICTOR = 'restrictor';
    const CAPITAL = 'capital';
    const BOMBARDIER = 'bombardier';
    const FREGATE = 'fregate';
    const CORVETTE = 'corvette';
    const TORPILLEUR = 'torpilleur';
    const INTERCEPTEUR = 'intercepteur';
    const CHASSEUR_LOURD = 'chasseur_lourd';
    const CROISEUR_LEGER = 'croiseur_leger';
    const PORTE_CHASSEURS = 'porte_chasseurs';
    const CROISEUR_LOURD = 'croiseur_lourd';
    const CUIRASSE = 'cuirasse';
    const SUPERCUIRASSE = 'supercuirasse';
    const TRANSPORT_LOURD = 'transport_lourd';
    const STATION = 'station';
    const ARME_ULTIME = 'arme_ultime';
    const DESTINATION_EXPLORATION = 'explorer';
    const EXPLORATION_SECONDES = 900;
    const EXPLORATION_PERTE_POURCENT = 20;
    const EXPLORATION_DECOUVERTE_POURCENT = 50;
    const ISSUE_TROUVE = 'trouve';
    const ISSUE_RIEN = 'rien';
    const ISSUE_PERDU = 'perdu';
    const TRANSPORT_PERSO = 'transport_perso';
    const CAPACITE_TRANSPORT_PERSO = 2;
    const NOM_LONGUEUR_MAX = 32;
    const ABIME_SOUS_TIERS = 2;
    const TIERS_DE_LA_VIE = 3;
    const CLE_PREFIXE = 'prefixe';
    const CAPACITE_TROUPES = 'troupes';
    const CAPACITE_CHASSEURS = 'chasseurs';
    const CAPACITE_VEHICULES = 'vehicules';
    // Several types can share the same room on board.
    const CAPACITES_EMBARQUABLES = array(
        self::TROUPE => self::CAPACITE_TROUPES,
        self::GARDE => self::CAPACITE_TROUPES,
        self::ANDROIDE => self::CAPACITE_TROUPES,
        self::ELITE => self::CAPACITE_TROUPES,
        self::ANTICHAR => self::CAPACITE_TROUPES,
        self::COMMANDO => self::CAPACITE_TROUPES,
        self::VEHICULE_LEGER => self::CAPACITE_VEHICULES,
        self::ANTIAERIEN => self::CAPACITE_VEHICULES,
        self::CHAR_LOURD => self::CAPACITE_VEHICULES,
        self::ARTILLERIE => self::CAPACITE_VEHICULES,
        self::CHASSEUR => self::CAPACITE_CHASSEURS,
        self::INTERCEPTEUR => self::CAPACITE_CHASSEURS,
        self::TORPILLEUR => self::CAPACITE_CHASSEURS,
        self::CHASSEUR_LOURD => self::CAPACITE_CHASSEURS,
    );
    const TRANSPORTS = array(self::BARGE, self::TRANSPORT_LOURD);
    // What a fleet refit brings back on board by itself.
    const RENFLOUABLES = array(self::TROUPE, self::CHASSEUR);
    const VIE_PAR_POINT = 10;
    // Torpedoes, bombs or salvos on board.
    const LEGER = 'leger';
    const MOYEN = 'moyen';
    const GROS = 'gros';
    const MUNITIONS = array(self::LEGER => 1, self::MOYEN => 2, self::GROS => 3);
    const REPARATION_DIVISEUR = 2;
    const CLE_REPARATION = 'reparation-';
    const ANCRE = 'unite-';

    const CATALOGUE = array(
        'chasseur' => array('icone' => Icone::CHASSEUR, 'nom' => 'Chasseur', 'usine' => Batiment::USINE_LEGERE, 'duree' => 30, 'places' => 1, 'vitesse' => 100, 'vehicules' => 0),
        'torpilleur' => array('icone' => Icone::TORPILLEUR, 'nom' => 'Torpilleur', 'usine' => Batiment::USINE_LEGERE, 'duree' => 45, 'places' => 1, 'vitesse' => 120, 'vehicules' => 0),
        'intercepteur' => array('icone' => Icone::CHASSEUR, 'nom' => 'Intercepteur', 'usine' => Batiment::USINE_LEGERE, 'duree' => 30, 'places' => 1, 'vitesse' => 90, 'vehicules' => 0),
        'chasseur_lourd' => array('icone' => Icone::CHASSEUR, 'nom' => 'Chasseur lourd', 'usine' => Batiment::USINE_LEGERE, 'duree' => 45, 'places' => 2, 'vitesse' => 110, 'vehicules' => 0),
        'reconnaissance' => array('icone' => Icone::RECONNAISSANCE, 'nom' => 'Vaisseau de reconnaissance', 'usine' => Batiment::USINE_LEGERE, 'duree' => 30, 'places' => 1, 'vitesse' => 50, 'vehicules' => 0),
        'transport_perso' => array('icone' => Icone::TRANSPORT, 'nom' => 'Transport personnel', 'usine' => Batiment::USINE_LEGERE, 'duree' => 45, 'places' => 1, 'vitesse' => 60, 'vehicules' => 0),
        'corvette' => array('icone' => Icone::CORVETTE, 'nom' => 'Corvette', 'usine' => Station::NIVEAU, 'duree' => 75, 'places' => 5, 'vitesse' => 80, 'vehicules' => 0, 'prefixe' => 'Corvette'),
        'croiseur_leger' => array('icone' => Icone::CORVETTE, 'nom' => 'Croiseur léger', 'usine' => Station::NIVEAU, 'duree' => 90, 'places' => 6, 'vitesse' => 90, 'vehicules' => 0, 'prefixe' => 'Croiseur'),
        'fregate' => array('icone' => Icone::FREGATE, 'nom' => 'Frégate', 'usine' => Station::NIVEAU, 'duree' => 90, 'places' => 6, 'vitesse' => 100, 'vehicules' => 0, 'prefixe' => 'Frégate'),
        'porte_chasseurs' => array('icone' => Icone::FREGATE, 'nom' => 'Porte-chasseurs', 'usine' => Station::NIVEAU, 'duree' => 120, 'places' => 6, 'vitesse' => 120, 'vehicules' => 0, 'prefixe' => 'Porte-chasseurs'),
        'bombardier' => array('icone' => Icone::BOMBARDIER, 'nom' => 'Bombardier', 'usine' => Station::NIVEAU, 'duree' => 90, 'places' => 7, 'vitesse' => 50, 'vehicules' => 0, 'prefixe' => 'Bombardier'),
        'barge' => array('icone' => Icone::BARGE, 'nom' => 'Barge de débarquement', 'usine' => Batiment::USINE_LEGERE, 'duree' => 120, 'places' => 4, 'vitesse' => 200, 'vehicules' => 4, 'prefixe' => 'Barge'),
        'transport_lourd' => array('icone' => Icone::BARGE, 'nom' => 'Transport lourd', 'usine' => Batiment::USINE_LEGERE, 'duree' => 120, 'places' => 5, 'vitesse' => 200, 'vehicules' => 4, 'prefixe' => 'Transport'),
        'croiseur_lourd' => array('icone' => Icone::FREGATE, 'nom' => 'Croiseur lourd', 'usine' => Station::NIVEAU, 'duree' => 200, 'places' => 7, 'vitesse' => 120, 'vehicules' => 0, 'prefixe' => 'Croiseur lourd'),
        'capital' => array('icone' => Icone::FUSEE, 'nom' => 'Vaisseau capital', 'usine' => Station::NIVEAU, 'duree' => 300, 'places' => 8, 'vitesse' => 150, 'vehicules' => 4, 'prefixe' => 'Capital'),
        'cuirasse' => array('icone' => Icone::FUSEE, 'nom' => 'Cuirassé', 'usine' => Station::NIVEAU, 'duree' => 420, 'places' => 9, 'vitesse' => 150, 'vehicules' => 4, 'prefixe' => 'Cuirassé'),
        'supercuirasse' => array('icone' => Icone::FUSEE, 'nom' => 'Supercuirassé', 'usine' => Station::NIVEAU, 'duree' => 900, 'places' => 10, 'vitesse' => 200, 'vehicules' => 8, 'prefixe' => 'Supercuirassé'),
        'restrictor' => array('icone' => Icone::RESTRICTOR, 'nom' => 'Restrictor', 'usine' => Station::NIVEAU, 'duree' => 300, 'places' => 7, 'vitesse' => 120, 'vehicules' => 0, 'prefixe' => 'Restrictor'),
        'arme_ultime' => array('icone' => Icone::ARME_ULTIME, 'nom' => 'Arme ultime', 'usine' => Station::NIVEAU, 'duree' => 10800, 'places' => 10, 'vitesse' => 400, 'vehicules' => 0, 'prefixe' => 'Arme ultime', 'camps' => array(Camp::EMPIRE), 'maximum' => 1),
        'troupe_assaut' => array('icone' => Icone::TROUPE, 'nom' => 'Troupe d\'assaut', 'usine' => Batiment::ACADEMIE, 'duree' => 20, 'places' => 2, 'vitesse' => 200, 'vehicules' => 0),
        'garde' => array('icone' => Icone::TROUPE, 'nom' => 'Garde planétaire', 'usine' => Batiment::ACADEMIE, 'duree' => 15, 'places' => 1, 'vitesse' => 200, 'vehicules' => 0),
        'androide' => array('icone' => Icone::TROUPE, 'nom' => 'Androïde de guerre', 'usine' => Batiment::CASERNE, 'duree' => 25, 'places' => 2, 'vitesse' => 200, 'vehicules' => 0),
        'elite' => array('icone' => Icone::COMMANDO, 'nom' => 'Garde d\'élite', 'usine' => Batiment::CASERNE, 'duree' => 40, 'places' => 2, 'vitesse' => 200, 'vehicules' => 0),
        'antichar' => array('icone' => Icone::ANTICHAR, 'nom' => 'Antichar', 'usine' => Batiment::CASERNE, 'duree' => 25, 'places' => 2, 'vitesse' => 200, 'vehicules' => 0),
        'commando' => array('icone' => Icone::COMMANDO, 'nom' => 'Commando', 'usine' => Batiment::CASERNE, 'duree' => 40, 'places' => 3, 'vitesse' => 200, 'vehicules' => 0),
        'vehicule_leger' => array('icone' => Icone::VEHICULE_LEGER, 'nom' => 'Véhicule léger', 'usine' => Batiment::USINE_VEHICULES, 'duree' => 40, 'places' => 3, 'vitesse' => 200, 'vehicules' => 0),
        'antiaerien' => array('icone' => Icone::ANTIAERIEN, 'nom' => 'Antiaérien', 'usine' => Batiment::USINE_VEHICULES, 'duree' => 40, 'places' => 3, 'vitesse' => 200, 'vehicules' => 0),
        'char_lourd' => array('icone' => Icone::CHAR_LOURD, 'nom' => 'Char lourd', 'usine' => Batiment::USINE_CHARS, 'duree' => 90, 'places' => 5, 'vitesse' => 200, 'vehicules' => 0),
        'artillerie' => array('icone' => Icone::ARTILLERIE, 'nom' => 'Artillerie', 'usine' => Batiment::USINE_CHARS, 'duree' => 75, 'places' => 5, 'vitesse' => 200, 'vehicules' => 0),
        'station' => array('icone' => Icone::STATION, 'nom' => 'Station spatiale', 'usine' => null, 'duree' => 0, 'vitesse' => 0, 'vehicules' => 0),
    );
    // Shield points, vital points, room taken in the fight, preferred targets, and the share of its force that bites on light and heavy ones.
    const POINTS_VITAUX = array(
        self::CORVETTE => array(Bataille::ARMES, Bataille::MOTEURS),
        self::CROISEUR_LEGER => array(Bataille::ARMES, Bataille::MOTEURS),
        self::FREGATE => array(Bataille::ARMES, Bataille::BOUCLIERS, Bataille::HANGAR, Bataille::MOTEURS),
        self::PORTE_CHASSEURS => array(Bataille::ARMES, Bataille::BOUCLIERS, Bataille::HANGAR, Bataille::MOTEURS),
        self::BOMBARDIER => array(Bataille::ARMES, Bataille::BOUCLIERS, Bataille::HANGAR, Bataille::MOTEURS),
        self::CROISEUR_LOURD => array(Bataille::ARMES, Bataille::BOUCLIERS, Bataille::MOTEURS),
        self::CAPITAL => array(Bataille::ARMES, Bataille::BOUCLIERS, Bataille::HANGAR, Bataille::MOTEURS),
        self::CUIRASSE => array(Bataille::ARMES, Bataille::BOUCLIERS, Bataille::HANGAR, Bataille::MOTEURS),
        self::SUPERCUIRASSE => array(Bataille::ARMES, Bataille::BOUCLIERS, Bataille::HANGAR, Bataille::MOTEURS),
        self::RESTRICTOR => array(Bataille::ARMES, Bataille::BOUCLIERS, Bataille::MOTEURS),
        self::STATION => array(Bataille::ARMES, Bataille::BOUCLIERS, Bataille::HANGAR),
    );
    const ATOUTS = array(
        self::CHASSEUR => 'Fort contre les autres escadrons',
        self::INTERCEPTEUR => 'Le plus dur à toucher, chasse les autres escadrons',
        self::TORPILLEUR => 'Ses torpilles frappent les gros vaisseaux dont le bouclier est tombé',
        self::CHASSEUR_LOURD => 'Lasers et torpilles : fort contre tout',
        self::CORVETTE => 'Abat les escadrons, brouille les torpilles adverses',
        self::CROISEUR_LEGER => 'Abat les escadrons, coque solide',
        self::FREGATE => 'Frappe les gros vaisseaux et les canons des planètes',
        self::PORTE_CHASSEURS => 'Transporte 8 escadrons',
        self::BOMBARDIER => 'Détruit les boucliers des planètes',
        self::CROISEUR_LOURD => 'Gros bouclier, frappe les gros vaisseaux',
        self::CAPITAL => 'Rayon tracteur : bloque un vaisseau moyen',
        self::CUIRASSE => 'Rayon tracteur, bien plus de tir qu\'un capital',
        self::SUPERCUIRASSE => 'Rayon tracteur, le plus gros vaisseau de ligne',
        self::TRANSPORT_LOURD => 'Débarque plus de troupes qu\'une barge',
        self::RESTRICTOR => 'Empêche la fuite, brouille les torpilles adverses',
        self::ARME_ULTIME => 'Détruit une planète dont l\'orbite est libre',
        self::GARDE => 'Bon marché, tient la planète',
        self::ANDROIDE => 'Attaque forte, défense faible',
        self::ELITE => 'La plus résistante',
        self::ANTICHAR => 'Double ses dégâts sur les véhicules',
        self::COMMANDO => 'Peut couper l\'énergie de la base, double ses dégâts sur les structures',
        self::VEHICULE_LEGER => 'Double ses dégâts sur l\'infanterie',
        self::ANTIAERIEN => 'Arrête 2 raids de bombardiers par tour',
        self::CHAR_LOURD => 'Fort contre les véhicules et les structures',
        self::ARTILLERIE => 'Double ses dégâts sur les structures',
    );

    public static function typesDeLUsine(string $usine): array {
        $types = array();
        foreach(self::CATALOGUE as $type => $infos){
            if($infos['usine'] === $usine){
                $types[] = $type;
            }
        }
        return $types;
    }

    // Some ships are built by a single camp.
    public static function estPermis(string $type, int $idCamp): bool {
        return !isset(self::CATALOGUE[$type]['camps']) || in_array($idCamp, self::CATALOGUE[$type]['camps'], true);
    }

    public static function typesPour(string $usine, int $idCamp): array {
        return array_values(array_filter(self::typesDeLUsine($usine), fn($type) => self::estPermis($type, $idCamp)));
    }

    public static function compositionDuJoueur(int $joueurId): array {
        $query = "SELECT type, COUNT(*) AS nombre FROM vaisseau WHERE id_joueur=? GROUP BY type";
        $composition = array();
        foreach(MyPDO::getInstance()->query($query,$joueurId) as $ligne){
            $composition[$ligne->type] = (int) $ligne->nombre;
        }
        return $composition;
    }

    // What the player can fight with: the strength, then the ships and the troops behind it.
    public static function puissanceDe(int $joueurId): array {
        $puissance = array('force' => 0, 'vaisseaux' => 0, 'troupes' => 0);
        $idCamp = Joueur::campDe($joueurId);
        foreach(self::compositionDuJoueur($joueurId) as $type => $nombre){
            $puissance['force'] += $nombre * Modele::force($type, $idCamp);
            $categorie = in_array($type, self::AU_SOL, true) ? 'troupes' : 'vaisseaux';
            $puissance[$categorie] += $nombre;
        }
        return $puissance;
    }

    public static function enProduction(int $planeteId): array {
        $query = "SELECT * FROM production WHERE id_planete=? ORDER BY fin";
        return MyPDO::getInstance()->query($query,$planeteId);
    }

    public static function nombreEnProduction(int $planeteId, string $usine): int {
        $types = self::typesDeLUsine($usine);
        if(count($types) === 0){
            return 0;
        }
        $marques = MyPDO::marques($types);
        $query = "SELECT COUNT(*) AS nombre FROM production WHERE id_planete=? AND type IN ($marques)";
        return MyPDO::getInstance()->compter($query,$planeteId,...$types);
    }

    public static function stock(int $planeteId, int $joueurId, ?int $flotteId = null): array {
        $query = "SELECT type, COUNT(*) AS nombre FROM vaisseau WHERE id_planete=? AND id_joueur=? AND arrivee IS NULL AND id_flotte <=> ? GROUP BY type";
        $stock = array();
        foreach(MyPDO::getInstance()->query($query,$planeteId,$joueurId,$flotteId) as $ligne){
            $stock[$ligne->type] = (int) $ligne->nombre;
        }
        return $stock;
    }

    public static function stockLibre(int $planeteId, int $joueurId): array {
        $query = "SELECT type, COUNT(*) AS nombre FROM vaisseau WHERE id_planete=? AND id_joueur=? AND arrivee IS NULL AND id_flotte IS NULL AND id_hote IS NULL GROUP BY type";
        $stock = array();
        foreach(MyPDO::getInstance()->query($query,$planeteId,$joueurId) as $ligne){
            $stock[$ligne->type] = (int) $ligne->nombre;
        }
        return $stock;
    }

    public static function escadre(int $planeteId, int $joueurId): array {
        $nombres = array_fill_keys(Combat::ESCADRE, 0);
        $marques = MyPDO::marques(Combat::ESCADRE);
        $query = "SELECT type, COUNT(*) AS nombre FROM vaisseau WHERE id_planete=? AND id_joueur=? AND arrivee IS NULL AND type IN ($marques) GROUP BY type";
        foreach(MyPDO::getInstance()->query($query,$planeteId,$joueurId,...Combat::ESCADRE) as $ligne){
            $nombres[$ligne->type] = (int) $ligne->nombre;
        }
        return $nombres;
    }

    public static function vieMax(string $type, ?int $idCamp): int {
        $modele = Modele::de($type, $idCamp);
        return $modele['coque'] ?? $modele['defense'] * self::VIE_PAR_POINT;
    }

    public static function munitionsMax(string $type): int {
        if(in_array($type, self::AU_SOL, true)){
            return Assaut::munitionsMax($type);
        }
        return in_array($type, Combat::ESCADRE, true) ? self::MUNITIONS[self::gabarit($type)] : 0;
    }

    // The squadrons, the ships a tractor beam can hold, and all the bigger ones.
    public static function gabarit(string $type): string {
        if(in_array($type, Combat::LEGERS, true)){
            return self::LEGER;
        }
        return in_array($type, Bataille::TRACTABLES, true) ? self::MOYEN : self::GROS;
    }

    // What some units have left to fire, out of all they can carry.
    public static function munitions(array $vaisseaux): array {
        $reste = 0;
        $maximum = 0;
        foreach($vaisseaux as $vaisseau){
            $plein = self::munitionsMax($vaisseau->type);
            $reste += $plein - (int) $vaisseau->munitions_tirees;
            $maximum += $plein;
        }
        return array('reste' => $reste, 'maximum' => $maximum);
    }

    // The usure is the one of the pile, as given by usureDesPiles().
    public static function munitionsDeLaPile(string $type, int $nombre, object $usure): array {
        $maximum = $nombre * self::munitionsMax($type);
        return array('reste' => $maximum - (int) $usure->munitions_tirees, 'maximum' => $maximum);
    }

    // Reloads by themselves, at once, on a planet of their owner: the ships at a station, the troops where their type is trained, landed or on board.
    public static function recharger(int $joueurId): void {
        $db = MyPDO::getInstance();
        $typesParLieu = array(Station::NIVEAU => Combat::ESCADRE);
        foreach(self::AU_SOL as $type){
            $typesParLieu[self::CATALOGUE[$type]['usine']][] = $type;
        }
        foreach($typesParLieu as $lieu => $types){
            $marques = MyPDO::marques($types);
            $query = "UPDATE vaisseau v JOIN planete p ON p.id=v.id_planete
                SET v.munitions_tirees=0
                WHERE v.id_joueur=? AND v.munitions_tirees>0 AND v.arrivee IS NULL AND p.gouverneur=v.id_joueur AND p.$lieu>0 AND v.type IN ($marques)";
            $db->query($query,$joueurId,...$types);
        }
        $lieuDeLaGarnison = self::CATALOGUE[self::TROUPE]['usine'];
        $db->query("UPDATE planete SET garnison_tirees=0 WHERE gouverneur=? AND garnison_tirees>0 AND $lieuDeLaGarnison>0",$joueurId);
    }

    public static function noterLesTirs(array $unites): void {
        foreach($unites as $unite){
            if($unite['id'] !== null){
                MyPDO::getInstance()->query("UPDATE vaisseau SET munitions_tirees=? WHERE id=?",Assaut::munitionsTirees(array($unite)),$unite['id']);
            }
        }
    }

    // What the carriers have on board.
    public static function chargement(array $porteurs): array {
        $ids = array_column($porteurs, 'id');
        $marques = MyPDO::marques($ids);
        return MyPDO::getInstance()->query("SELECT type, munitions_tirees FROM vaisseau WHERE id_hote IN ($marques)",...$ids);
    }

    // What the life bar of a ship shows.
    public static function sante(object $vaisseau): array {
        return array('vie' => self::vie($vaisseau), 'maximum' => self::vieMaxDe($vaisseau));
    }

    // Below two thirds of its life, a unit shows its damage: the same share as in js/scene.js.
    public static function estAbime(array $vie): bool {
        return $vie['vie'] * self::TIERS_DE_LA_VIE < $vie['maximum'] * self::ABIME_SOUS_TIERS;
    }

    public static function vie(object $vaisseau): int {
        return self::vieMaxDe($vaisseau) - (int) $vaisseau->degats;
    }

    // The hull of a ship already built follows the camp of its owner.
    public static function vieMaxDe(object $vaisseau): int {
        return self::vieMax($vaisseau->type, Joueur::campDe((int) $vaisseau->id_joueur));
    }

    public static function flotteDeCombat(int $planeteId, int $joueurId): array {
        $flotte = array_fill_keys(Combat::ESCADRE, array());
        $marques = MyPDO::marques(Combat::ESCADRE);
        $query = "SELECT * FROM vaisseau WHERE id_planete=? AND id_joueur=? AND arrivee IS NULL AND type IN ($marques) ORDER BY id";
        foreach(MyPDO::getInstance()->query($query,$planeteId,$joueurId,...Combat::ESCADRE) as $ligne){
            $flotte[$ligne->type][] = self::unite($ligne);
        }
        return $flotte;
    }

    // Everything in orbit that fights for the governor: his ships, those his allies left there, and the station.
    public static function flotteDefensive(Planete $planete): array {
        $flotte = self::flotteDeCombat($planete->id, $planete->gouverneur);
        foreach(self::alliesEnDefense($planete) as $idAllie){
            $flotte = array_merge_recursive($flotte, self::flotteDeCombat($planete->id, $idAllie));
        }
        $flotte[self::STATION] = Station::unites($planete);
        return $flotte;
    }

    // Where the player has units at rest, out of any battle. A personal transport hides on the ground with its agents.
    public static function planetesSurvolees(int $joueurId): array {
        $query = "SELECT DISTINCT id_planete FROM vaisseau
            WHERE id_joueur=? AND arrivee IS NULL AND id_hote IS NULL AND type<>? AND id_planete NOT IN (" . Affrontement::PLANETES_EN_COMBAT . ")";
        return array_map('intval', array_column(MyPDO::getInstance()->query($query,$joueurId,self::TRANSPORT_PERSO), 'id_planete'));
    }

    // The other players who have warships above the planet.
    public static function joueursArmes(int $planeteId, int $saufJoueurId): array {
        $marques = MyPDO::marques(Combat::ESCADRE);
        $query = "SELECT DISTINCT id_joueur FROM vaisseau WHERE id_planete=? AND id_joueur<>? AND arrivee IS NULL AND type IN ($marques)";
        return array_map('intval', array_column(MyPDO::getInstance()->query($query,$planeteId,$saufJoueurId,...Combat::ESCADRE), 'id_joueur'));
    }

    // What the player has above the planet, without what is on board. A personal transport hides on the ground with its agents.
    public static function enVue(int $planeteId, int $joueurId): array {
        $query = "SELECT id, type FROM vaisseau WHERE id_planete=? AND id_joueur=? AND arrivee IS NULL AND id_hote IS NULL AND type<>?";
        return MyPDO::getInstance()->query($query,$planeteId,$joueurId,self::TRANSPORT_PERSO);
    }

    // The units given by their ids are lost, with all they carry.
    public static function abattre(array $ids): void {
        $marques = MyPDO::marques($ids);
        $aBord = array_column(MyPDO::getInstance()->query("SELECT id FROM vaisseau WHERE id_hote IN ($marques)",...$ids), 'id');
        self::enregistrerCombat(array(), array_merge($ids, $aBord));
    }

    // The other players of the camp who left ships above the planet.
    public static function alliesEnDefense(Planete $planete): array {
        $allies = array();
        $query = "SELECT DISTINCT v.id_joueur, j.id_camp FROM vaisseau v JOIN joueur j ON j.id=v.id_joueur WHERE v.id_planete=? AND v.id_joueur<>? AND v.arrivee IS NULL";
        foreach(MyPDO::getInstance()->query($query,$planete->id,$planete->gouverneur) as $ligne){
            if(Camp::sontAllies($planete->id_camp, (int) $ligne->id_camp)){
                $allies[] = (int) $ligne->id_joueur;
            }
        }
        return $allies;
    }

    public static function uniteNeuve(string $type, ?int $idCamp): array {
        $modele = Modele::de($type, $idCamp);
        return array(
            'id' => null,
            'type' => $type,
            'nom' => self::CATALOGUE[$type]['nom'],
            'niveau' => 0,
            'vie' => $modele['coque'],
            'maximum' => $modele['coque'],
            'bouclier' => 0,
            'bouclierMax' => $modele['bouclier'],
            'recharge' => $modele['recharge'],
            'tir' => $modele['tir'],
            'tirEscadrons' => $modele['tirEscadrons'],
            'torpilles' => $modele['torpilles'],
            'agilite' => $modele['agilite'],
            'munitions' => self::munitionsMax($type),
            'perdus' => array(),
            'hote' => null,
            'lance' => false,
        );
    }

    private static function unite(object $ligne): array {
        $unite = self::uniteNeuve($ligne->type, Joueur::campDe((int) $ligne->id_joueur));
        $unite['id'] = (int) $ligne->id;
        $unite['nom'] = $ligne->nom ?? $unite['nom'];
        $unite['vie'] = self::vie($ligne);
        $unite['perdus'] = $ligne->points_perdus === '' ? array() : explode(',', $ligne->points_perdus);
        $unite['munitions'] -= (int) $ligne->munitions_tirees;
        $unite['hote'] = $ligne->id_hote === null ? null : (int) $ligne->id_hote;
        return $unite;
    }

    public static function enregistrerCombat(array $flotte, array $morts): void {
        $db = MyPDO::getInstance();
        $proprietaires = array();
        if(count($morts) > 0){
            $marques = MyPDO::marques($morts);
            $proprietaires = array_column($db->query("SELECT DISTINCT id_joueur FROM vaisseau WHERE id IN ($marques)",...$morts), 'id_joueur');
            $db->query("DELETE FROM vaisseau WHERE id IN ($marques)",...$morts);
        }
        Perso::debarquerDesEpaves($morts);
        foreach($flotte as $type => $vaisseaux){
            foreach($vaisseaux as $vaisseau){
                if($vaisseau['id'] !== null){
                    $tirees = self::munitionsMax($type) - $vaisseau['munitions'];
                    $query = "UPDATE vaisseau SET degats=?, points_perdus=?, munitions_tirees=? WHERE id=?";
                    $db->query($query,$vaisseau['maximum'] - $vaisseau['vie'],implode(',', $vaisseau['perdus']),$tirees,$vaisseau['id']);
                }
            }
        }
        foreach($proprietaires as $joueurId){
            Flotte::dissoudreVides((int) $joueurId);
        }
        self::libererOrphelins();
    }

    public static function viesParType(array $vaisseaux): array {
        $vies = array();
        foreach($vaisseaux as $vaisseau){
            if(!isset($vies[$vaisseau->type])){
                $vies[$vaisseau->type] = array('vie' => 0, 'maximum' => 0);
            }
            $vies[$vaisseau->type]['vie'] += self::vie($vaisseau);
            $vies[$vaisseau->type]['maximum'] += self::vieMaxDe($vaisseau);
        }
        return $vies;
    }

    public static function viesPleines(array $nombres, ?int $idCamp): array {
        $vies = array();
        foreach($nombres as $type => $nombre){
            $vie = $nombre * self::vieMax($type, $idCamp);
            $vies[$type] = array('vie' => $vie, 'maximum' => $vie);
        }
        return $vies;
    }

    public static function duStock(int $planeteId, int $joueurId): array {
        $query = "SELECT id_joueur, type, degats FROM vaisseau WHERE id_planete=? AND id_joueur=? AND arrivee IS NULL AND id_flotte IS NULL";
        return MyPDO::getInstance()->query($query,$planeteId,$joueurId);
    }

    public static function libres(int $planeteId, int $joueurId): array {
        $query = "SELECT id_joueur, type, degats FROM vaisseau WHERE id_planete=? AND id_joueur=? AND arrivee IS NULL AND id_flotte IS NULL AND id_hote IS NULL";
        return MyPDO::getInstance()->query($query,$planeteId,$joueurId);
    }

    public static function nombreDeplacements(int $joueurId): int {
        $query = "SELECT COUNT(DISTINCT id_planete, id_destination, arrivee) AS nombre FROM vaisseau WHERE id_joueur=? AND arrivee IS NOT NULL";
        return MyPDO::getInstance()->compter($query,$joueurId);
    }

    // The ships without a name of each planet, by type: the most damaged one, and all they have fired.
    public static function usureDesPiles(int $joueurId): array {
        $query = "SELECT id_planete, type, MAX(degats) AS degats, SUM(munitions_tirees) AS munitions_tirees
            FROM vaisseau
            WHERE id_joueur=? AND arrivee IS NULL AND id_flotte IS NULL AND id_hote IS NULL
            GROUP BY id_planete, type";
        $usure = array();
        foreach(MyPDO::getInstance()->query($query,$joueurId) as $ligne){
            $usure[$ligne->id_planete][$ligne->type] = $ligne;
        }
        return $usure;
    }

    public static function posees(int $joueurId): array {
        $query = "SELECT id_planete, type, COUNT(*) AS nombre
            FROM vaisseau
            WHERE id_joueur=? AND arrivee IS NULL AND id_flotte IS NULL AND id_hote IS NULL
            GROUP BY id_planete, type
            ORDER BY id_planete";
        $posees = array();
        foreach(MyPDO::getInstance()->query($query,$joueurId) as $ligne){
            $posees[$ligne->id_planete][$ligne->type] = (int) $ligne->nombre;
        }
        return $posees;
    }

    // Above the planets: every ship of the player, and the warships of the others over his colonies.
    // The ultimate weapons have their own mark on the map.
    public static function enOrbitePour(Joueur $joueur): array {
        $marquesAuSol = MyPDO::marques(self::AU_SOL);
        $marquesDeGuerre = MyPDO::marques(Combat::ESCADRE);
        $query = "SELECT v.id_planete, v.id_joueur, j.nom, j.id_camp, COUNT(*) AS nombre, SUM(v.type IN ($marquesDeGuerre)) AS armes
            FROM vaisseau v JOIN joueur j ON j.id=v.id_joueur JOIN planete p ON p.id=v.id_planete
            WHERE v.arrivee IS NULL AND v.id_hote IS NULL AND v.type<>?
            AND ((v.id_joueur=? AND v.type NOT IN ($marquesAuSol) AND (v.type<>? OR p.gouverneur=v.id_joueur)) OR (v.id_joueur<>? AND p.gouverneur=? AND v.type IN ($marquesDeGuerre)))
            GROUP BY v.id_planete, v.id_joueur, j.nom, j.id_camp
            ORDER BY v.id_joueur<>?";
        $parametres = array(...Combat::ESCADRE, ...array(self::ARME_ULTIME, $joueur->id), ...self::AU_SOL, ...array(self::TRANSPORT_PERSO, $joueur->id, $joueur->id), ...Combat::ESCADRE, ...array($joueur->id));
        $orbites = array();
        foreach(MyPDO::getInstance()->query($query,...$parametres) as $ligne){
            $orbites[$ligne->id_planete][] = $ligne;
        }
        return $orbites;
    }

    public static function enRoute(int $joueurId): array {
        // Each scout keeps its own line: its story follows its own outcome.
        $query = "SELECT id_planete, id_destination, type, depart, arrivee, exploration, MAX(issue_exploration) AS issue_exploration, COUNT(*) AS nombre
            FROM vaisseau
            WHERE id_joueur=? AND arrivee IS NOT NULL AND id_flotte IS NULL AND id_hote IS NULL
            GROUP BY id_planete, id_destination, type, depart, arrivee, exploration, CASE WHEN exploration=1 THEN id END
            ORDER BY arrivee";
        return MyPDO::getInstance()->query($query,$joueurId);
    }

    public static function secondesDeBase(Planete $depart, Planete $destination): int {
        if($depart->id_systeme === $destination->id_systeme){
            return $depart->secondesVers($destination);
        }
        return Route::longueur($depart->id_systeme, $destination->id_systeme) * self::TRAJET_SECONDES_PAR_UNITE;
    }

    public static function dureeTrajet(Joueur $joueur, string $type, Planete $depart, Planete $destination): int {
        return self::dureeEntre($type, self::secondesDeBase($depart, $destination), $depart->reductionTrajet($joueur, $destination->id_systeme), Tuto::trajetDeDemo($joueur, $destination->id_systeme));
    }

    public static function dureeEntre(string $type, int $baseSecondes, int $reductionPourcent, bool $demo): int {
        $duree = dureeDuJeu(intdiv($baseSecondes * self::CATALOGUE[$type]['vitesse'] * (self::PERCENT - $reductionPourcent), self::PERCENT * self::PERCENT));
        if($demo){
            return Tuto::accelerer($duree);
        }
        return $duree;
    }

    public static function dureeExpedition(): int {
        return dureeDuJeu(intdiv(self::EXPLORATION_SECONDES * self::CATALOGUE[self::RECONNAISSANCE]['vitesse'], self::PERCENT));
    }

    public static function explorer(Joueur $joueur, Planete $depart, int $nombre): ?string {
        $disponibles = self::stock($depart->id, $joueur->id)[self::RECONNAISSANCE] ?? 0;
        if($nombre < 1 || $nombre > $disponibles){
            return 'Pas assez de vaisseaux : '.self::CATALOGUE[self::RECONNAISSANCE]['nom'].' (disponibles : '.$disponibles.').';
        }
        $lances = self::lancerExpeditions($joueur, $depart, $nombre);
        if($lances !== $nombre){
            return self::pasAssezDe(self::RECONNAISSANCE, $lances);
        }
        return null;
    }

    private static function lancerExpeditions(Joueur $joueur, Planete $depart, int $nombre): int {
        $db = MyPDO::getInstance();
        $query = "SELECT id FROM vaisseau WHERE id_joueur=? AND id_planete=? AND type=? AND arrivee IS NULL AND id_flotte IS NULL ORDER BY id LIMIT " . $nombre;
        $lances = 0;
        foreach($db->query($query,$joueur->id,$depart->id,self::RECONNAISSANCE) as $ligne){
            $query = "UPDATE vaisseau SET id_destination=id_planete, depart=?, arrivee=?, exploration=1, issue_exploration=? WHERE id=? AND arrivee IS NULL AND id_flotte IS NULL";
            $db->query($query,Tools::now(),Tools::nowPlus(self::dureeExpedition()),self::issueDExpedition(),$ligne->id);
            $lances += $db->lastRowCount;
        }
        return $lances;
    }

    // Drawn at launch so the story told during the trip can follow it.
    private static function issueDExpedition(): string {
        if(random_int(1, self::PERCENT) <= self::EXPLORATION_PERTE_POURCENT){
            return self::ISSUE_PERDU;
        }
        if(random_int(1, self::PERCENT) <= self::EXPLORATION_DECOUVERTE_POURCENT){
            return self::ISSUE_TROUVE;
        }
        return self::ISSUE_RIEN;
    }

    public static function resoudreExpeditions(Joueur $joueur): void {
        $db = MyPDO::getInstance();
        $query = "SELECT id, id_planete, issue_exploration FROM vaisseau WHERE id_joueur=? AND exploration=1 AND arrivee<=? ORDER BY id";
        foreach($db->query($query,$joueur->id,Tools::now()) as $ligne){
            if($ligne->issue_exploration === self::ISSUE_PERDU){
                $db->query("DELETE FROM vaisseau WHERE id=? AND exploration=1",$ligne->id);
                if($db->lastRowCount === 1){
                    Tools::addInfo('Signal perdu', 'Plus de nouvelles de votre vaisseau de reconnaissance : perdu à jamais.', self::ILLUSTRATION_PERDU);
                }
                continue;
            }
            $db->query("UPDATE vaisseau SET exploration=0, id_destination=NULL, depart=NULL, arrivee=NULL WHERE id=? AND exploration=1",$ligne->id);
            if($db->lastRowCount !== 1){
                continue;
            }
            $planete = new Planete($ligne->id_planete);
            if($ligne->issue_exploration === self::ISSUE_TROUVE){
                Systeme::decouvrir($joueur, $planete->systeme)->annoncer($joueur, 'Système découvert');
            }
            else{
                Tools::addInfo('Rien trouvé', 'Votre vaisseau de reconnaissance est revenu sur '.$planete->nomComplet().' sans rien trouver.', self::ILLUSTRATION_RIEN, idPlanete: $planete->id);
            }
        }
    }

    // The ships that bear a name of their own.
    public static function typesDeFlotte(): array {
        return array_keys(array_filter(self::CATALOGUE, fn($infos) => isset($infos[self::CLE_PREFIXE])));
    }

    public static function ordonner(Joueur $joueur, Planete $depart, Planete $destination, array $nombres, array $flottes, array $vaisseaux): ?string {
        $nombres = array_filter($nombres, fn($nombre) => $nombre > 0);
        $refus = self::refus($joueur, $depart, $destination, $nombres, $flottes);
        if($refus !== null){
            return $refus;
        }
        $nommes = array();
        foreach($vaisseaux as $vaisseauId){
            $vaisseau = self::nommeAuDepart($joueur, $depart, (int) $vaisseauId);
            if($vaisseau === null){
                return 'Ce vaisseau ne peut pas partir de cette planète.';
            }
            $nommes[] = $vaisseau;
        }
        $heureDepart = Tools::now();
        $erreur = self::expedier($joueur, $depart, $destination, $nombres, $nommes, $flottes);
        Blocus::forcer($joueur, $depart, self::troupesParties($joueur, $depart, $heureDepart));
        return $erreur;
    }

    // What leaves on one order arrives together, at the pace of the slowest.
    public static function dureeDuGroupe(Joueur $joueur, Planete $depart, Planete $destination, array $nombres, array $nommes, array $flottes): int {
        $types = array_merge(array_keys($nombres), array_column($nommes, 'type'));
        foreach($flottes as $flotte){
            $types = array_merge($types, array_keys($flotte->composition()));
        }
        $duree = 0;
        foreach(array_unique($types) as $type){
            $duree = max($duree, self::dureeTrajet($joueur, $type, $depart, $destination));
        }
        return $duree;
    }

    private static function expedier(Joueur $joueur, Planete $depart, Planete $destination, array $nombres, array $nommes, array $flottes): ?string {
        $duree = self::dureeDuGroupe($joueur, $depart, $destination, $nombres, $nommes, $flottes);
        foreach($nombres as $type => $nombre){
            $erreur = self::envoyerType($joueur, $depart, $destination, $type, $nombre, $duree);
            if($erreur !== null){
                return $erreur;
            }
        }
        foreach($nommes as $vaisseau){
            $erreur = self::envoyerNomme($joueur, $depart, $destination, $vaisseau, $duree);
            if($erreur !== null){
                return $erreur;
            }
        }
        foreach($flottes as $flotte){
            $erreur = $flotte->deplacer($joueur, $destination, $duree);
            if($erreur !== null){
                return $erreur;
            }
        }
        return null;
    }

    private static function troupesParties(Joueur $joueur, Planete $depart, string $heureDepart): array {
        $marques = MyPDO::marques(self::AU_SOL);
        $query = "SELECT id FROM vaisseau WHERE id_joueur=? AND id_planete=? AND arrivee IS NOT NULL AND depart>=? AND type IN ($marques)";
        return array_column(MyPDO::getInstance()->query($query,$joueur->id,$depart->id,$heureDepart,...self::AU_SOL), 'id');
    }

    // The ground units reaching their destination, keyed by the planet.
    private static function troupesArrivantes(Joueur $joueur): array {
        $marques = MyPDO::marques(self::AU_SOL);
        $query = "SELECT id, id_destination FROM vaisseau WHERE id_joueur=? AND exploration=0 AND arrivee IS NOT NULL AND arrivee<=? AND type IN ($marques)";
        $parPlanete = array();
        foreach(MyPDO::getInstance()->query($query,$joueur->id,Tools::now(),...self::AU_SOL) as $ligne){
            $parPlanete[$ligne->id_destination][] = $ligne->id;
        }
        return $parPlanete;
    }

    // Why these units cannot make the trip, null when they can.
    public static function refus(Joueur $joueur, Planete $depart, Planete $destination, array $nombres, array $flottes): ?string {
        return self::refusDeDestination($joueur, $depart, $destination)
            ?? self::refusDesTypes($nombres, $joueur->id_camp, $depart, $destination)
            ?? self::refusDesFlottes($joueur, $depart, $flottes);
    }

    private static function refusDeDestination(Joueur $joueur, Planete $depart, Planete $destination): ?string {
        if($depart->id === $destination->id){
            return 'Les vaisseaux sont déjà sur cette planète.';
        }
        if(Affrontement::enCoursSur($depart->id)){
            return Affrontement::MESSAGE_EN_COURS;
        }
        if(!$joueur->peutCibler($destination->systeme)){
            return 'Destination inconnue.';
        }
        return null;
    }

    private static function refusDesTypes(array $nombres, int $idCamp, Planete $depart, Planete $destination): ?string {
        $types = array_keys($nombres);
        foreach($types as $type){
            if(!isset(self::CATALOGUE[$type])){
                return 'Type de vaisseau inconnu.';
            }
            if(self::estNomme($type)){
                return 'Choisissez ce vaisseau par son nom.';
            }
        }
        if(count(array_intersect($types, self::AU_SOL)) > 0){
            return 'Les troupes ne voyagent jamais seules : embarquez-les sur une barge, une frégate ou un vaisseau capital.';
        }
        if($depart->id_systeme === $destination->id_systeme){
            return null;
        }
        $sansHyperespace = Modele::sansHyperespace($idCamp);
        foreach($types as $type){
            if(in_array($type, $sansHyperespace, true)){
                return self::CATALOGUE[$type]['nom'].' : sans hyperespace, il ne change de système qu\'à bord d\'un vaisseau.';
            }
        }
        return null;
    }

    private static function refusDesFlottes(Joueur $joueur, Planete $depart, array $flottes): ?string {
        foreach($flottes as $flotte){
            if($flotte->id_joueur !== $joueur->id || $flotte->planeteAuRepos() !== $depart->id){
                return $flotte->nom.' ne peut pas partir de cette planète.';
            }
        }
        return null;
    }

    private static function nommeAuDepart(Joueur $joueur, Planete $depart, int $vaisseauId): ?object {
        $vaisseau = self::auRepos($joueur, $vaisseauId);
        if($vaisseau === null || $vaisseau->id_planete !== $depart->id){
            return null;
        }
        if($vaisseau->id_flotte !== null || !self::estNomme($vaisseau->type)){
            return null;
        }
        return $vaisseau;
    }

    public static function troupesEnBarge(int $planeteId, int $joueurId): int {
        return count(self::enBarge($planeteId, $joueurId));
    }

    public static function enBarge(int $planeteId, int $joueurId): array {
        $marques = MyPDO::marques(self::AU_SOL);
        $transports = MyPDO::marques(self::TRANSPORTS);
        $query = "SELECT e.id, e.type, e.munitions_tirees
            FROM vaisseau e
            JOIN vaisseau h ON h.id=e.id_hote
            WHERE e.id_joueur=? AND e.id_planete=? AND e.arrivee IS NULL AND h.type IN ($transports) AND h.arrivee IS NULL AND e.type IN ($marques)
            ORDER BY e.id";
        return MyPDO::getInstance()->query($query,$joueurId,$planeteId,...self::TRANSPORTS,...self::AU_SOL);
    }

    // Ground units standing on the planet, out of any ship, ready to defend it.
    public static function auSol(Planete $planete): array {
        $marques = MyPDO::marques(self::AU_SOL);
        $query = "SELECT v.id, v.type, v.munitions_tirees, v.id_joueur, j.id_camp
            FROM vaisseau v
            JOIN joueur j ON j.id=v.id_joueur
            WHERE v.id_planete=? AND v.arrivee IS NULL AND v.id_hote IS NULL AND v.type IN ($marques)
            ORDER BY v.id";
        $presents = array();
        foreach(MyPDO::getInstance()->query($query,$planete->id,...self::AU_SOL) as $ligne){
            if((int) $ligne->id_joueur === $planete->gouverneur || Camp::sontAllies($planete->id_camp, (int) $ligne->id_camp)){
                $presents[] = $ligne;
            }
        }
        return $presents;
    }

    public static function perirAuSol(Planete $planete): void {
        $marques = MyPDO::marques(self::AU_SOL);
        $query = "SELECT id FROM vaisseau WHERE id_planete=? AND arrivee IS NULL AND id_hote IS NULL AND type IN ($marques)";
        self::enregistrerCombat(array(), array_column(MyPDO::getInstance()->query($query,$planete->id,...self::AU_SOL), 'id'));
    }

    // Infantry and fighters are always offered, the rest only once the player owns some.
    public static function aProposerABord(string $type, array $aBord, array $libres): bool {
        return in_array($type, self::RENFLOUABLES, true) || ($aBord[$type] ?? 0) + ($libres[$type] ?? 0) > 0;
    }

    // What this ship can carry and is worth showing: type => capacity it fills.
    public static function embarquablesSur(string $typeHote, ?int $idCamp, array $aBord, array $libres): array {
        $embarquables = array();
        foreach(self::CAPACITES_EMBARQUABLES as $type => $capacite){
            if(self::capacite($typeHote, $capacite, $idCamp) > 0 && self::aProposerABord($type, $aBord, $libres)){
                $embarquables[$type] = $capacite;
            }
        }
        return $embarquables;
    }

    public static function capacite(string $typeHote, string $capacite, ?int $idCamp): int {
        if($capacite === self::CAPACITE_VEHICULES){
            return self::CATALOGUE[$typeHote][self::CAPACITE_VEHICULES];
        }
        return Modele::de($typeHote, $idCamp)[$capacite];
    }

    // Room left for a capacity once everything on board that shares it is counted.
    public static function placeLibre(string $typeHote, string $capacite, ?int $idCamp, array $aBord): int {
        $place = self::capacite($typeHote, $capacite, $idCamp);
        foreach(self::CAPACITES_EMBARQUABLES as $type => $cle){
            if($cle === $capacite){
                $place -= $aBord[$type] ?? 0;
            }
        }
        return max(0, $place);
    }

    public static function fuir(Joueur $joueur, Planete $depart, Planete $refuge, ?int $flotteId): void {
        if($flotteId !== null){
            (new Flotte($flotteId))->deplacer($joueur, $refuge);
            return;
        }
        $types = self::typesEnFuite($joueur, $depart);
        $marques = MyPDO::marques($types);
        $query = "SELECT id, type, nom
            FROM vaisseau
            WHERE id_joueur=? AND id_planete=? AND arrivee IS NULL AND id_flotte IS NULL AND id_hote IS NULL AND FIND_IN_SET(?, points_perdus)=0 AND type IN ($marques)";
        $parametres = array_merge(array($joueur->id, $depart->id, Bataille::MOTEURS), $types);
        $anonymes = array();
        foreach(MyPDO::getInstance()->query($query,...$parametres) as $ligne){
            if(self::estNomme($ligne->type)){
                $ligne->id = (int) $ligne->id;
                self::envoyerNomme($joueur, $depart, $refuge, $ligne);
            }
            else{
                $anonymes[$ligne->type] = ($anonymes[$ligne->type] ?? 0) + 1;
            }
        }
        foreach($anonymes as $type => $nombre){
            self::envoyerType($joueur, $depart, $refuge, $type, $nombre);
        }
    }

    // Above a friendly planet, what has no guns waits on the ground; elsewhere only the agents stay, with their transport.
    private static function typesEnFuite(Joueur $joueur, Planete $depart): array {
        if($depart->estAmieDe($joueur)){
            return Combat::ESCADRE;
        }
        return array_values(array_diff(array_keys(self::CATALOGUE), array(self::TRANSPORT_PERSO)));
    }

    // Ships whose engines are out leave their fleet and stay behind.
    public static function fuirTous(Joueur $joueur, Planete $depart, Planete $refuge): void {
        $query = "UPDATE vaisseau SET id_flotte=NULL WHERE id_joueur=? AND id_planete=? AND arrivee IS NULL AND FIND_IN_SET(?, points_perdus)>0";
        MyPDO::getInstance()->query($query,$joueur->id,$depart->id,Bataille::MOTEURS);
        foreach(Flotte::flottesDe($joueur->id) as $flotte){
            if($flotte->planeteAuRepos() === $depart->id){
                $flotte->deplacer($joueur, $refuge);
            }
        }
        self::fuir($joueur, $depart, $refuge, null);
    }

    public static function estNomme(string $type): bool {
        return isset(self::CATALOGUE[$type][self::CLE_PREFIXE]);
    }

    public static function ligne(int $vaisseauId): object {
        return MyPDO::getInstance()->query("SELECT * FROM vaisseau WHERE id=?",$vaisseauId)[0];
    }

    // Persos board a warship to fight in space, or a barge to land with the troops.
    public static function porteursDePersos(int $planeteId, int $joueurId): array {
        $porteurs = array();
        $query = "SELECT id, type, nom FROM vaisseau WHERE id_planete=? AND id_joueur=? AND arrivee IS NULL ORDER BY id";
        foreach(MyPDO::getInstance()->query($query,$planeteId,$joueurId) as $ligne){
            if(self::estNomme($ligne->type)){
                $porteurs[(int) $ligne->id] = $ligne;
            }
        }
        return $porteurs;
    }

    // No ship of a planet at war is at rest.
    private static function auRepos(Joueur $joueur, int $vaisseauId): ?object {
        $query = "SELECT * FROM vaisseau WHERE id=? AND id_joueur=? AND arrivee IS NULL AND id_planete NOT IN (" . Affrontement::PLANETES_EN_COMBAT . ")";
        $lignes = MyPDO::getInstance()->query($query,$vaisseauId,$joueur->id);
        if(count($lignes) === 0){
            return null;
        }
        $lignes[0]->id = (int) $lignes[0]->id;
        $lignes[0]->id_planete = (int) $lignes[0]->id_planete;
        $lignes[0]->id_flotte = $lignes[0]->id_flotte === null ? null : (int) $lignes[0]->id_flotte;
        return $lignes[0];
    }

    private static function envoyerNomme(Joueur $joueur, Planete $depart, Planete $destination, object $vaisseau, int $dureeDuGroupe = 0): ?string {
        $db = MyPDO::getInstance();
        $duree = max($dureeDuGroupe, self::dureeTrajet($joueur, $vaisseau->type, $depart, $destination));
        $heureDepart = Tools::now();
        $arrivee = Tools::nowPlus($duree);
        $query = "UPDATE vaisseau SET id_destination=?, depart=?, arrivee=? WHERE id=? AND arrivee IS NULL AND id_flotte IS NULL";
        $db->query($query,$destination->id,$heureDepart,$arrivee,$vaisseau->id);
        if($db->lastRowCount !== 1){
            return $vaisseau->nom.' est déjà en déplacement.';
        }
        $query = "UPDATE vaisseau SET id_destination=?, depart=?, arrivee=? WHERE id_hote=? AND arrivee IS NULL";
        $db->query($query,$destination->id,$heureDepart,$arrivee,$vaisseau->id);
        Tools::addMessagePour($joueur->id, $vaisseau->nom.' : départ vers '.$destination->nomComplet().', arrivée dans '.Tools::chrono($duree).'.');
        return null;
    }

    public static function embarques(int $hoteId): array {
        $query = "SELECT type, COUNT(*) AS nombre FROM vaisseau WHERE id_hote=? GROUP BY type";
        $embarques = array();
        foreach(MyPDO::getInstance()->query($query,$hoteId) as $ligne){
            $embarques[$ligne->type] = (int) $ligne->nombre;
        }
        return $embarques;
    }

    public static function embarquer(Joueur $joueur, int $hoteId, array $nombres): ?string {
        $hote = self::auRepos($joueur, $hoteId);
        if($hote === null || !self::estNomme($hote->type)){
            return 'Ce vaisseau ne peut pas embarquer maintenant.';
        }
        $deja = self::embarques($hote->id);
        $libres = self::stockLibre($hote->id_planete, $joueur->id);
        $total = 0;
        foreach(self::CAPACITES_EMBARQUABLES as $type => $cle){
            $nombre = $nombres[$type];
            $place = min(self::placeLibre($hote->type, $cle, Joueur::campDe((int) $hote->id_joueur), $deja), $libres[$type] ?? 0);
            if($nombre < 0 || $nombre > $place){
                return $hote->nom.' peut embarquer au plus '.$place.' × '.self::CATALOGUE[$type]['nom'].'.';
            }
            $deja[$type] = ($deja[$type] ?? 0) + $nombre;
            $total += $nombre;
        }
        if($total === 0){
            return 'Choisissez au moins un vaisseau à embarquer.';
        }
        $db = MyPDO::getInstance();
        foreach(self::CAPACITES_EMBARQUABLES as $type => $cle){
            $nombre = $nombres[$type];
            if($nombre === 0){
                continue;
            }
            $query = "UPDATE vaisseau SET id_hote=? WHERE id_joueur=? AND id_planete=? AND type=? AND arrivee IS NULL AND id_flotte IS NULL AND id_hote IS NULL ORDER BY id LIMIT " . $nombre;
            $db->query($query,$hote->id,$joueur->id,$hote->id_planete,$type);
            if($db->lastRowCount !== $nombre){
                return 'La situation a changé sur cette planète : recommencez.';
            }
        }
        if(self::auRepos($joueur, $hote->id) === null){
            $db->query("UPDATE vaisseau SET id_hote=NULL WHERE id_hote=? AND arrivee IS NULL",$hote->id);
            return 'La situation a changé sur cette planète : recommencez.';
        }
        return null;
    }

    public static function debarquer(Joueur $joueur, int $hoteId, array $nombres): ?string {
        $hote = self::auRepos($joueur, $hoteId);
        if($hote === null || !self::estNomme($hote->type)){
            return 'Ce vaisseau ne peut pas débarquer maintenant.';
        }
        $embarques = self::embarques($hote->id);
        $total = 0;
        foreach(self::CAPACITES_EMBARQUABLES as $type => $cle){
            $nombre = $nombres[$type];
            $present = $embarques[$type] ?? 0;
            if($nombre < 0 || $nombre > $present){
                return $hote->nom.' ne porte que '.$present.' × '.self::CATALOGUE[$type]['nom'].'.';
            }
            $total += $nombre;
        }
        if($total === 0){
            return 'Choisissez au moins un vaisseau à débarquer.';
        }
        foreach(self::CAPACITES_EMBARQUABLES as $type => $cle){
            $nombre = $nombres[$type];
            if($nombre === 0){
                continue;
            }
            $query = "UPDATE vaisseau SET id_hote=NULL WHERE id_hote=? AND type=? ORDER BY id LIMIT " . $nombre;
            MyPDO::getInstance()->query($query,$hote->id,$type);
        }
        return null;
    }

    public static function embarquerGroupe(Joueur $joueur, array $hoteIds, array $nombres): ?string {
        $restants = $nombres;
        $parHote = array();
        foreach($hoteIds as $hoteId){
            $hote = self::auRepos($joueur, $hoteId);
            if($hote === null || !self::estNomme($hote->type)){
                return 'Ce groupe ne peut pas embarquer maintenant.';
            }
            $deja = self::embarques($hote->id);
            $part = array();
            foreach(self::CAPACITES_EMBARQUABLES as $type => $cle){
                $part[$type] = min($restants[$type], self::placeLibre($hote->type, $cle, Joueur::campDe((int) $hote->id_joueur), $deja));
                $deja[$type] = ($deja[$type] ?? 0) + $part[$type];
                $restants[$type] -= $part[$type];
            }
            $parHote[$hote->id] = $part;
        }
        if(array_sum($restants) > 0){
            return 'Le groupe n\'a pas assez de place pour cet embarquement.';
        }
        return self::appliquerAuGroupe($parHote, function (int $hoteId, array $part) use ($joueur): ?string {
            return self::embarquer($joueur, $hoteId, $part);
        });
    }

    public static function debarquerGroupe(Joueur $joueur, array $hoteIds, array $nombres): ?string {
        $restants = $nombres;
        $parHote = array();
        foreach($hoteIds as $hoteId){
            $hote = self::auRepos($joueur, $hoteId);
            if($hote === null || !self::estNomme($hote->type)){
                return 'Ce groupe ne peut pas débarquer maintenant.';
            }
            $embarques = self::embarques($hote->id);
            $part = array();
            foreach(self::CAPACITES_EMBARQUABLES as $type => $cle){
                $part[$type] = min($restants[$type], $embarques[$type] ?? 0);
                $restants[$type] -= $part[$type];
            }
            $parHote[$hote->id] = $part;
        }
        if(array_sum($restants) > 0){
            return 'Le groupe ne porte pas autant de vaisseaux.';
        }
        return self::appliquerAuGroupe($parHote, function (int $hoteId, array $part) use ($joueur): ?string {
            return self::debarquer($joueur, $hoteId, $part);
        });
    }

    private static function appliquerAuGroupe(array $parHote, callable $action): ?string {
        foreach($parHote as $hoteId => $part){
            if(array_sum($part) === 0){
                continue;
            }
            $erreur = $action($hoteId, $part);
            if($erreur !== null){
                return $erreur;
            }
        }
        return null;
    }

    public static function charger(Joueur $joueur, int $hoteId, array $cibles): ?string {
        return self::chargerVers(self::embarques($hoteId), $cibles, function (array $nombres) use ($joueur, $hoteId): ?string {
            return self::debarquer($joueur, $hoteId, $nombres);
        }, function (array $nombres) use ($joueur, $hoteId): ?string {
            return self::embarquer($joueur, $hoteId, $nombres);
        });
    }

    public static function chargerGroupe(Joueur $joueur, array $hoteIds, array $cibles): ?string {
        $aBord = array();
        foreach($hoteIds as $hoteId){
            foreach(self::embarques($hoteId) as $type => $nombre){
                $aBord[$type] = ($aBord[$type] ?? 0) + $nombre;
            }
        }
        return self::chargerVers($aBord, $cibles, function (array $nombres) use ($joueur, $hoteIds): ?string {
            return self::debarquerGroupe($joueur, $hoteIds, $nombres);
        }, function (array $nombres) use ($joueur, $hoteIds): ?string {
            return self::embarquerGroupe($joueur, $hoteIds, $nombres);
        });
    }

    // Each slider gives the count wanted on board: what is in excess lands, what is missing boards.
    private static function chargerVers(array $aBord, array $cibles, callable $debarquer, callable $embarquer): ?string {
        $aEmbarquer = array();
        $aDebarquer = array();
        foreach(array_keys(self::CAPACITES_EMBARQUABLES) as $type){
            $ecart = $cibles[$type] - ($aBord[$type] ?? 0);
            $aEmbarquer[$type] = max(0, $ecart);
            $aDebarquer[$type] = max(0, -$ecart);
        }
        if(array_sum($aEmbarquer) + array_sum($aDebarquer) === 0){
            return 'Aucun changement à bord.';
        }
        if(array_sum($aDebarquer) > 0){
            $erreur = $debarquer($aDebarquer);
            if($erreur !== null){
                return $erreur;
            }
            Tools::addMessage('Débarquement : '.self::resume($aDebarquer).'.');
        }
        if(array_sum($aEmbarquer) > 0){
            $erreur = $embarquer($aEmbarquer);
            if($erreur !== null){
                return $erreur;
            }
            Tools::addMessage('Embarquement : '.self::resume($aEmbarquer).'.');
        }
        return null;
    }

    public static function resume(array $nombres): string {
        $morceaux = array();
        foreach($nombres as $type => $nombre){
            if($nombre > 0){
                array_push($morceaux, $nombre.' × '.self::CATALOGUE[$type]['nom']);
            }
        }
        return implode(', ', $morceaux);
    }

    public static function renommer(Joueur $joueur, int $vaisseauId, string $nom): ?string {
        $nom = trim($nom);
        if($nom === '' || mb_strlen($nom) > self::NOM_LONGUEUR_MAX){
            return 'Le nom doit faire entre 1 et '.self::NOM_LONGUEUR_MAX.' caractères.';
        }
        if(!Moderation::estAccepte($nom)){
            return Moderation::MESSAGE_REFUSE;
        }
        $query = "UPDATE vaisseau SET nom=? WHERE id=? AND id_joueur=? AND nom IS NOT NULL";
        MyPDO::getInstance()->query($query,$nom,$vaisseauId,$joueur->id);
        return null;
    }

    public static function libererOrphelins(): void {
        $query = "UPDATE vaisseau e LEFT JOIN vaisseau h ON h.id=e.id_hote SET e.id_hote=NULL WHERE e.id_hote IS NOT NULL AND h.id IS NULL";
        MyPDO::getInstance()->query($query);
    }

    public static function nommesAuRepos(int $joueurId): array {
        $marques = MyPDO::marques(self::typesNommes());
        $query = "SELECT id, id_joueur, id_planete, type, nom, degats, munitions_tirees
            FROM vaisseau
            WHERE id_joueur=? AND arrivee IS NULL AND id_flotte IS NULL AND type IN ($marques)
            ORDER BY id";
        $parPlanete = array();
        foreach(MyPDO::getInstance()->query($query,$joueurId,...self::typesNommes()) as $ligne){
            $parPlanete[$ligne->id_planete][] = $ligne;
        }
        return $parPlanete;
    }

    public static function typesNommes(): array {
        return array_keys(array_filter(self::CATALOGUE, fn($infos) => isset($infos[self::CLE_PREFIXE])));
    }

    private static function envoyerType(Joueur $joueur, Planete $depart, Planete $destination, string $type, int $nombre, int $dureeDuGroupe = 0): ?string {
        $disponibles = self::stockLibre($depart->id, $joueur->id)[$type] ?? 0;
        if($nombre > $disponibles){
            return 'Pas assez de vaisseaux : '.self::CATALOGUE[$type]['nom'].' (disponibles : '.$disponibles.').';
        }
        $db = MyPDO::getInstance();
        $duree = max($dureeDuGroupe, self::dureeTrajet($joueur, $type, $depart, $destination));
        $arrivee = Tools::nowPlus($duree);
        $query = "UPDATE vaisseau SET id_destination=?, depart=?, arrivee=?
            WHERE id_joueur=? AND id_planete=? AND type=? AND arrivee IS NULL AND id_flotte IS NULL AND id_hote IS NULL
            ORDER BY id LIMIT " . $nombre;
        $db->query($query,$destination->id,Tools::now(),$arrivee,$joueur->id,$depart->id,$type);
        if($db->lastRowCount !== $nombre){
            return self::pasAssezDe($type, $db->lastRowCount);
        }
        Tools::addMessagePour($joueur->id, $nombre.' × '.self::CATALOGUE[$type]['nom'].' : départ vers '.$destination->nomComplet().', arrivée dans '.Tools::chrono($duree).'.');
        if($type === self::TRANSPORT_PERSO){
            $passagers = Perso::emmener($joueur, $depart, $destination, $nombre * self::CAPACITE_TRANSPORT_PERSO, $arrivee);
            if($passagers > 0){
                Tools::addMessage(quantite('perso', 'persos', $passagers).' '.__('voyage','voyagent',$passagers).' à bord.');
            }
        }
        return null;
    }

    public static function resolveArrivees(Joueur $joueur): void {
        $planetesArmees = array();
        $arrivees = array();
        $troupes = self::troupesArrivantes($joueur);
        $query = "SELECT id_destination, type FROM vaisseau WHERE id_joueur=? AND exploration=0 AND arrivee IS NOT NULL AND arrivee<=? GROUP BY id_destination, type";
        foreach(MyPDO::getInstance()->query($query,$joueur->id,Tools::now()) as $ligne){
            $nombre = self::poserALArrivee($joueur, $ligne->id_destination, $ligne->type);
            if($nombre === 0){
                continue;
            }
            $planete = new Planete($ligne->id_destination);
            if(in_array($ligne->type, Combat::ESCADRE, true)){
                $planetesArmees[$planete->id] = $planete;
            }
            if($ligne->type === self::RECONNAISSANCE){
                self::annoncerReconnaissance($joueur, $planete, $nombre);
                continue;
            }
            $arrivees[$planete->id]['planete'] = $planete;
            $arrivees[$planete->id]['parties'][] = $nombre.' × '.self::CATALOGUE[$ligne->type]['nom'];
        }
        Perso::suivreLeurVaisseau($joueur);
        self::recharger($joueur->id);
        $combats = self::combattreALArrivee($joueur, $planetesArmees);
        self::annoncerArrivees($joueur, $arrivees, $combats);
        // An escort that fights opens the way; troops alone run the blockade.
        foreach(array_diff_key($troupes, $combats) as $idPlanete => $ids){
            Blocus::forcer($joueur, new Planete($idPlanete), $ids);
        }
    }

    private static function poserALArrivee(Joueur $joueur, int $idDestination, string $type): int {
        $db = MyPDO::getInstance();
        $query = "UPDATE vaisseau
            SET id_planete=id_destination, id_destination=NULL, depart=NULL, arrivee=NULL
            WHERE id_joueur=? AND id_destination=? AND type=? AND exploration=0 AND arrivee IS NOT NULL AND arrivee<=?";
        $db->query($query,$joueur->id,$idDestination,$type,Tools::now());
        return $db->lastRowCount;
    }

    private static function annoncerReconnaissance(Joueur $joueur, Planete $planete, int $nombre): void {
        Tools::addMessage($nombre.' × '.self::CATALOGUE[self::RECONNAISSANCE]['nom'].' : arrivée sur '.$planete->nomComplet().'.');
        $premiereAnalyse = Analyse::decouvrir($joueur, $planete, Analyse::PAR_RECONNAISSANCE);
        Mission::reussir($joueur, Mission::SONDE);
        $systemeNeuf = Decouverte::ajouter($joueur->id, $planete->id_systeme);
        if(!$premiereAnalyse && !$systemeNeuf){
            Tools::addMessage($planete->nomComplet().' : fiche mise à jour.');
            return;
        }
        $analyse = $planete->nomComplet().' : fiche complète relevée.';
        $nommage = null;
        if($systemeNeuf){
            $decouvertes = count($planete->systeme->planetes);
            $analyse = $planete->nomComplet().' : fiche complète relevée, système exploré, '
                .quantite('planete', 'planetes', $decouvertes).' '.__('decouverte','decouvertes',$decouvertes).'.';
            $nommage = Systeme::offrirNommage($joueur, $planete->systeme);
        }
        Tools::addInfo('Planète analysée', $analyse, self::ILLUSTRATION_ANALYSE, null, $nommage);
    }

    // Returns the planets where a battle started, keyed by their id.
    private static function combattreALArrivee(Joueur $joueur, array $planetesArmees): array {
        $combats = array();
        foreach($planetesArmees as $planete){
            if(Combat::arrivee($joueur, new Planete($planete->id))){
                $combats[$planete->id] = true;
            }
            if($planete->gouverneur !== $joueur->id){
                Analyse::decouvrir($joueur, new Planete($planete->id), Analyse::PAR_FLOTTE);
            }
        }
        return $combats;
    }

    // Where a battle started, its report already takes the screen: the arrival is only a line of text.
    private static function annoncerArrivees(Joueur $joueur, array $arrivees, array $combats): void {
        foreach($arrivees as $idPlanete => $arrivee){
            $texte = implode(', ', $arrivee['parties']).' : arrivée sur '.$arrivee['planete']->nom.'.';
            if(isset($combats[$idPlanete])){
                Tools::addMessage($texte);
            }
            else{
                Tools::addInfo(self::TITRE_ARRIVEE, $texte, self::ILLUSTRATION_ARRIVEE, $joueur->id_camp);
            }
        }
    }

    public static function obstacleALaProduction(Joueur $joueur, Planete $planete, string $type, int $nombre): ?string {
        $usine = self::CATALOGUE[$type]['usine'];
        if($planete->nombre($usine) < 1){
            return $usine === Station::NIVEAU ? 'Il faut une station spatiale en orbite.' : "Cette planète n'a pas l'usine nécessaire.";
        }
        if($planete->sousBlocus()){
            return 'Planète sous blocus : aucune unité ne peut être produite.';
        }
        if(Technologie::palierRequis($type) > $joueur->palier){
            return 'Palier '.Technologie::palierRequis($type).' requis.';
        }
        if(Station::niveauRequis($type) > $planete->station_niveau){
            return 'Station de niveau '.Station::niveauRequis($type).' requise.';
        }
        if(Effectif::limiter($joueur, $type, $nombre) < $nombre){
            return Effectif::COMPLET;
        }
        if($joueur->credits < $nombre * $planete->prixLocal($joueur, $joueur->prixVaisseau($type))){
            return 'Crédits insuffisants.';
        }
        return null;
    }

    public static function produire(Joueur $joueur, Planete $planete, string $type, int $nombre): ?string {
        if(!isset(self::CATALOGUE[$type]) || self::CATALOGUE[$type]['usine'] === null || !self::estPermis($type, $joueur->id_camp)){
            return 'Type de vaisseau inconnu.';
        }
        if($planete->gouverneur !== $joueur->id){
            return 'Vous ne gouvernez pas cette planète.';
        }
        if($nombre < 1){
            return 'Choisissez au moins une unité.';
        }
        $infos = self::CATALOGUE[$type];
        $obstacle = self::obstacleALaProduction($joueur, $planete, $type, $nombre);
        if($obstacle !== null){
            return $obstacle;
        }
        $prix = $planete->prixLocal($joueur, $joueur->prixVaisseau($type));
        $duree = $planete->dureeProduction($infos['duree']);
        self::mettreEnFile($joueur, $planete, $type, $nombre, $duree, $prix);
        return null;
    }

    public static function annulerProduction(Joueur $joueur, Planete $planete, string $type): ?string {
        if(!isset(self::CATALOGUE[$type])){
            return 'Type de vaisseau inconnu.';
        }
        $query = "DELETE FROM production WHERE id_joueur=? AND id_planete=? AND type=? AND id_vaisseau IS NULL AND id_hote IS NULL";
        $db = MyPDO::getInstance();
        $db->query($query,$joueur->id,$planete->id,$type);
        if($db->lastRowCount === 0){
            return 'Aucune production de ce type en cours.';
        }
        self::replanifier($planete, self::CATALOGUE[$type]['usine']);
        return null;
    }

    // What a lost factory or station had started ends on a single line.
    private static function voies(Planete $planete, string $usine): array {
        return array_fill(0, max(1, $planete->nombre($usine)), time());
    }

    private static function replanifier(Planete $planete, string $usine): void {
        $types = self::typesDeLUsine($usine);
        $marques = MyPDO::marques($types);
        $query = "SELECT id, fin, duree FROM production WHERE id_planete=? AND type IN ($marques) ORDER BY fin";
        $voies = self::voies($planete, $usine);
        foreach(MyPDO::getInstance()->query($query,$planete->id,...$types) as $ligne){
            sort($voies);
            $fin = strtotime($ligne->fin);
            if($fin - (int) $ligne->duree <= time()){
                $voies[0] = $fin;
                continue;
            }
            $voies[0] += (int) $ligne->duree;
            MyPDO::getInstance()->query("UPDATE production SET fin=? WHERE id=?",Tools::formatDate($voies[0]),$ligne->id);
        }
    }

    private static function mettreEnPause(object $ligne): void {
        $types = self::typesDeLUsine(self::CATALOGUE[$ligne->type]['usine']);
        $marques = MyPDO::marques($types);
        $retard = time() - strtotime($ligne->fin);
        $query = "UPDATE production SET fin=DATE_ADD(fin, INTERVAL ? SECOND) WHERE id_planete=? AND type IN ($marques)";
        MyPDO::getInstance()->query($query,$retard,$ligne->id_planete,...$types);
    }

    public static function rendreDeLaCoque(int $idVaisseau, int $points): void {
        $db = MyPDO::getInstance();
        $db->query("UPDATE vaisseau SET degats=GREATEST(degats-?, 0) WHERE id=?",$points,$idVaisseau);
        $db->query("UPDATE vaisseau SET points_perdus='' WHERE id=? AND degats=0",$idVaisseau);
    }

    public static function reparables(Joueur $joueur, Planete $planete): array {
        if($planete->gouverneur !== $joueur->id){
            return array();
        }
        $query = "SELECT id, id_joueur, type, nom, degats
            FROM vaisseau
            WHERE id_joueur=? AND id_planete=? AND arrivee IS NULL AND degats>0 AND id NOT IN (SELECT id_vaisseau FROM production WHERE id_vaisseau IS NOT NULL)
            ORDER BY id";
        $reparables = array();
        foreach(MyPDO::getInstance()->query($query,$joueur->id,$planete->id) as $vaisseau){
            if($planete->nombre(self::CATALOGUE[$vaisseau->type]['usine']) > 0){
                array_push($reparables, $vaisseau);
            }
        }
        return $reparables;
    }

    public static function coutReparation(Joueur $joueur, Planete $planete, object $vaisseau): int {
        $diviseur = self::REPARATION_DIVISEUR * self::vieMaxDe($vaisseau);
        $cout = intdiv($joueur->prixVaisseau($vaisseau->type) * (int) $vaisseau->degats + $diviseur - 1, $diviseur);
        return $planete->profiteDe(Bonus::CALE) ? Bonus::reduire(Bonus::CALE, $cout) : $cout;
    }

    public static function reparer(Joueur $joueur, Planete $planete): ?string {
        $reparables = self::reparables($joueur, $planete);
        if(count($reparables) === 0){
            return 'Aucun vaisseau à réparer ici : il faut une planète que vous gouvernez, avec une station pour les gros vaisseaux, une usine légère pour les autres.';
        }
        $cout = 0;
        foreach($reparables as $vaisseau){
            $cout += self::coutReparation($joueur, $planete, $vaisseau);
        }
        if(!$joueur->payer($cout)){
            return 'Crédits insuffisants : la réparation coûte '.$cout.ESPACE_INSECABLE.'cr.';
        }
        foreach($reparables as $vaisseau){
            $usine = self::CATALOGUE[$vaisseau->type]['usine'];
            $duree = max(1, intdiv($planete->dureeProduction(self::CATALOGUE[$vaisseau->type]['duree']) * (int) $vaisseau->degats, self::REPARATION_DIVISEUR * self::vieMaxDe($vaisseau)));
            $fin = self::finsDeFile($planete, $usine, 1, $duree)[0];
            $query = "INSERT INTO production (id_joueur,id_planete,type,fin,id_vaisseau,cout,duree) VALUES (?,?,?,?,?,?,?)";
            MyPDO::getInstance()->query($query,$joueur->id,$planete->id,$vaisseau->type,$fin,$vaisseau->id,self::coutReparation($joueur, $planete, $vaisseau),$duree);
        }
        Tools::addMessage('Réparation lancée sur '.$planete->nomComplet().' : '.quantite('vaisseau', 'vaisseaux', count($reparables)).', '.$cout.ESPACE_INSECABLE.'cr.');
        return null;
    }

    public static function besoinsRenflouement(Joueur $joueur, Flotte $flotte): array {
        $besoins = array();
        $planeteId = $flotte->planeteAuRepos();
        if($planeteId === null){
            return $besoins;
        }
        $planete = new Planete($planeteId);
        if($planete->gouverneur !== $joueur->id){
            return $besoins;
        }
        $barges = array();
        $autres = array();
        foreach($flotte->vaisseaux() as $hote){
            if(in_array($hote->type, self::TRANSPORTS, true)){
                $barges[] = $hote;
            }
            else{
                $autres[] = $hote;
            }
        }
        foreach(self::RENFLOUABLES as $type){
            if($planete->nombre(self::CATALOGUE[$type]['usine']) < 1){
                continue;
            }
            foreach(array_merge($barges, $autres) as $hote){
                $manque = self::placeLibre($hote->type, self::CAPACITES_EMBARQUABLES[$type], Joueur::campDe((int) $hote->id_joueur), self::embarques((int) $hote->id)) - (self::commandesPour((int) $hote->id)[$type] ?? 0);
                for($i = 0; $i < $manque; $i++){
                    $besoins[$type][] = (int) $hote->id;
                }
            }
        }
        return $besoins;
    }

    public static function coutRenflouement(Joueur $joueur, array $besoins): int {
        $cout = 0;
        foreach($besoins as $type => $hotes){
            $cout += count($hotes) * $joueur->prixVaisseau($type);
        }
        return $cout;
    }

    public static function renflouer(Joueur $joueur, Flotte $flotte): ?string {
        $besoins = self::besoinsRenflouement($joueur, $flotte);
        if(count($besoins) === 0){
            return $flotte->nom.' est déjà pleine, ou la planète n\'a pas les usines nécessaires.';
        }
        $places = 0;
        foreach($besoins as $type => $hotes){
            $places += count($hotes) * Effectif::places($type);
        }
        if($places > Effectif::libre($joueur)){
            return Effectif::COMPLET;
        }
        $cout = self::coutRenflouement($joueur, $besoins);
        if(!$joueur->payer($cout)){
            return 'Crédits insuffisants : le renflouement coûte '.$cout.ESPACE_INSECABLE.'cr.';
        }
        $planete = new Planete($flotte->planeteAuRepos());
        $total = 0;
        foreach($besoins as $type => $hotes){
            $duree = $planete->dureeProduction(self::CATALOGUE[$type]['duree']);
            $fins = self::finsDeFile($planete, self::CATALOGUE[$type]['usine'], count($hotes), $duree);
            foreach($hotes as $rang => $hoteId){
                $query = "INSERT INTO production (id_joueur,id_planete,type,fin,id_hote,duree) VALUES (?,?,?,?,?,?)";
                MyPDO::getInstance()->query($query,$joueur->id,$planete->id,$type,$fins[$rang],$hoteId,$duree);
                $total++;
            }
        }
        Tools::addMessage('Renflouement de '.$flotte->nom.' lancé : '.quantite('vaisseau', 'vaisseaux', $total).', '.$cout.ESPACE_INSECABLE.'cr. Chacun embarquera dès sa sortie d\'usine.');
        return null;
    }

    private static function commandesPour(int $hoteId): array {
        $query = "SELECT type, COUNT(*) AS nombre FROM production WHERE id_hote=? GROUP BY type";
        $commandes = array();
        foreach(MyPDO::getInstance()->query($query,$hoteId) as $ligne){
            $commandes[$ligne->type] = (int) $ligne->nombre;
        }
        return $commandes;
    }

    private static function pasAssezDe(string $type, int $disponibles): string {
        $debut = __('seul', 'seuls', $disponibles).' '.quantite('vaisseau', 'vaisseaux', $disponibles);
        return $debut.' '.__('disponible', 'disponibles', $disponibles).' : '.self::CATALOGUE[$type]['nom'].'.';
    }

    public static function niveauManquant(Joueur $joueur, Planete $planete, string $type): bool {
        return Technologie::palierRequis($type) > $joueur->palier || Station::niveauRequis($type) > $planete->station_niveau;
    }

    // How many of this ship the player can order right now, for the slider.
    public static function maximumProductible(Joueur $joueur, Planete $planete, string $type): int {
        if($joueur->enTuto() || $planete->sousBlocus() || self::niveauManquant($joueur, $planete, $type)){
            return 0;
        }
        $payables = intdiv($joueur->credits, $planete->prixLocal($joueur, $joueur->prixVaisseau($type)));
        return Effectif::limiter($joueur, $type, $payables);
    }

    public static function enFile(int $planeteId): array {
        $file = array();
        foreach(self::enProduction($planeteId) as $ligne){
            $reparation = $ligne->id_vaisseau !== null;
            $cle = ($reparation ? self::CLE_REPARATION : '').$ligne->type;
            if(!isset($file[$cle])){
                $file[$cle] = array(
                    'type' => $ligne->type,
                    'restants' => 0,
                    'fin' => $ligne->fin,
                    'reparation' => $reparation,
                    'duree' => (int) $ligne->duree,
                    'en_pause' => strtotime($ligne->fin) <= time(),
                );
            }
            $file[$cle]['restants']++;
        }
        return array_values($file);
    }

    private static function mettreEnFile(Joueur $joueur, Planete $planete, string $type, int $nombre, int $duree, int $prix): void {
        foreach(self::finsDeFile($planete, self::CATALOGUE[$type]['usine'], $nombre, $duree) as $fin){
            $query = "INSERT INTO production (id_joueur,id_planete,type,fin,cout,duree) VALUES (?,?,?,?,?,?)";
            MyPDO::getInstance()->query($query,$joueur->id,$planete->id,$type,$fin,$prix,$duree);
        }
    }

    private static function finsDeFile(Planete $planete, string $usine, int $nombre, int $duree): array {
        $types = self::typesDeLUsine($usine);
        $marques = MyPDO::marques($types);
        $query = "SELECT fin FROM production WHERE id_planete=? AND type IN ($marques) ORDER BY fin";
        $voies = self::voies($planete, $usine);
        foreach(MyPDO::getInstance()->query($query,$planete->id,...$types) as $ligne){
            sort($voies);
            $voies[0] = max($voies[0], strtotime($ligne->fin));
        }
        $fins = array();
        for($i = 0; $i < $nombre; $i++){
            sort($voies);
            $voies[0] += $duree;
            array_push($fins, Tools::formatDate($voies[0]));
        }
        return $fins;
    }

    private static function terminerReparation(Joueur $joueur, object $ligne): void {
        $planete = new Planete((int) $ligne->id_planete);
        $query = "SELECT id, type, nom FROM vaisseau WHERE id=? AND id_joueur=? AND id_planete=? AND arrivee IS NULL";
        $vaisseau = MyPDO::getInstance()->query($query,$ligne->id_vaisseau,$joueur->id,$planete->id)[0] ?? null;
        $nom = self::CATALOGUE[$ligne->type]['nom'];
        if($vaisseau === null){
            $joueur->crediter((int) $ligne->cout);
            Tools::addMessage('Réparation annulée : le vaisseau ('.$nom.') a quitté '.$planete->nomComplet().', '.$ligne->cout.ESPACE_INSECABLE.'cr remboursés.');
            return;
        }
        MyPDO::getInstance()->query("UPDATE vaisseau SET degats=0, points_perdus='' WHERE id=?",$vaisseau->id);
        Tools::addMessage(($vaisseau->nom ?? $nom).' réparé sur '.$planete->nomComplet().'.');
    }

    private static function hoteDisponible(Joueur $joueur, int $hoteId, int $planeteId, string $type): ?int {
        $query = "SELECT id, type FROM vaisseau WHERE id=? AND id_joueur=? AND id_planete=? AND arrivee IS NULL";
        $hote = MyPDO::getInstance()->query($query,$hoteId,$joueur->id,$planeteId)[0] ?? null;
        if($hote === null){
            return null;
        }
        return self::placeLibre($hote->type, self::CAPACITES_EMBARQUABLES[$type], $joueur->id_camp, self::embarques($hoteId)) > 0 ? $hoteId : null;
    }

    public static function resolveProduction(Joueur $joueur): void {
        $db = MyPDO::getInstance();
        $prets = array();
        $enPause = array();
        $query = "SELECT * FROM production WHERE id_joueur=? AND fin<=? ORDER BY fin";
        foreach($db->query($query,$joueur->id,Tools::now()) as $ligne){
            $chaine = $ligne->id_planete.'-'.self::CATALOGUE[$ligne->type]['usine'];
            if(isset($enPause[$chaine])){
                continue;
            }
            if(!self::payerALaSortie($joueur, $ligne)){
                self::mettreEnPause($ligne);
                $enPause[$chaine] = true;
                continue;
            }
            $db->query("DELETE FROM production WHERE id=?",$ligne->id);
            if($db->lastRowCount !== 1){
                self::rembourserLaSortie($joueur, $ligne);
                continue;
            }
            if($ligne->id_vaisseau !== null){
                self::terminerReparation($joueur, $ligne);
                continue;
            }
            self::livrer($joueur, $ligne);
            $prets[$ligne->id_planete][$ligne->type] = ($prets[$ligne->id_planete][$ligne->type] ?? 0) + 1;
        }
        self::annoncerLivraisons($prets);
    }

    // A ship is paid when it leaves the factory; a repair was paid when ordered. A blockade or the lack of places stops the factories.
    private static function payerALaSortie(Joueur $joueur, object $ligne): bool {
        if($ligne->id_vaisseau !== null){
            return true;
        }
        if((new Planete((int) $ligne->id_planete))->sousBlocus() || !Effectif::accueille($joueur, $ligne->type)){
            return false;
        }
        return (int) $ligne->cout === 0 || $joueur->payer((int) $ligne->cout);
    }

    private static function rembourserLaSortie(Joueur $joueur, object $ligne): void {
        if($ligne->id_vaisseau === null && (int) $ligne->cout > 0){
            $joueur->crediter((int) $ligne->cout);
        }
    }

    private static function livrer(Joueur $joueur, object $ligne): void {
        $hote = null;
        if($ligne->id_hote !== null){
            $hote = self::hoteDisponible($joueur, (int) $ligne->id_hote, (int) $ligne->id_planete, $ligne->type);
        }
        self::creer($joueur, (int) $ligne->id_planete, $ligne->type, $hote);
    }

    // A new ship above a planet, or aboard another one. Gives its id.
    public static function creer(Joueur $joueur, int $idPlanete, string $type, ?int $idHote): int {
        $db = MyPDO::getInstance();
        $numero = null;
        $nom = null;
        if(self::estNomme($type)){
            $query = "SELECT COALESCE(MAX(numero), 0) + 1 AS suivant FROM vaisseau WHERE id_joueur=? AND type=?";
            $numero = (int) $db->query($query,$joueur->id,$type)[0]->suivant;
            $nom = self::CATALOGUE[$type][self::CLE_PREFIXE].' '.$numero;
        }
        $query = "INSERT INTO vaisseau (id_joueur,id_planete,type,numero,nom,creato,id_hote) VALUES (?,?,?,?,?,?,?)";
        $db->query($query,$joueur->id,$idPlanete,$type,$numero,$nom,Tools::now(),$idHote);
        return (int) $db->lastInsertId();
    }

    private static function annoncerLivraisons(array $prets): void {
        foreach($prets as $planeteId => $types){
            $planete = new Planete($planeteId);
            foreach($types as $type => $nombre){
                Tools::addMessage($nombre.' × '.self::CATALOGUE[$type]['nom'].' prêt sur '.$planete->nomComplet().'.');
            }
        }
    }

}
