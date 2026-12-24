<?php

// The space station of a planet: it fights with the defenders, launches fighters and builds every ship too big to leave the ground.
class Station {

    const ACTION_AMELIORER = 'ameliorer';
    const ACTION_MODULE = 'module';
    const ACTION_REPARER = 'reparer';

    // The column that counts its levels: each one is a line of production, as each factory is on the ground.
    const NIVEAU = 'station_niveau';
    const NIVEAU_MAX = 5;
    const VIE_PAR_NIVEAU = 1200;
    const BOUCLIER_PAR_NIVEAU = 600;
    const RECHARGE_PAR_NIVEAU = 15;
    const TIR_PAR_NIVEAU = 13;
    const TIR_ESCADRONS_PAR_NIVEAU = 5;
    const PRIX_REPARATION_PAR_NIVEAU = 25;
    const SECONDES_PAR_NIVEAU = 240;
    // The station level of an AI planet by its size, the biggest first.
    const IA_NIVEAU_DES_SLOT = array(12 => 2, 8 => 1);
    const PRIX = array(1 => 150, 2 => 250, 3 => 400, 4 => 600, 5 => 1000);
    const COQUE = 'coque';
    const PUITS = 'station_puits';
    const SCANNER = 'station_scanner';
    const MODULES = array(
        self::SCANNER => array('nom' => 'Scanner longue portée', 'icone' => Icone::CHERCHER, 'prix' => 400, 'niveau' => 2, 'effet' => 'Identifie les flottes en route sur la carte'),
        self::PUITS => array('nom' => 'Puits de gravité', 'icone' => Icone::RESTRICTOR, 'prix' => 800, 'niveau' => 3, 'effet' => 'Les flottes ennemies ne peuvent plus fuir'),
    );
    const NIVEAUX_REQUIS = array(
        Vaisseau::CORVETTE => 1,
        Vaisseau::CROISEUR_LEGER => 1,
        Vaisseau::FREGATE => 1,
        Vaisseau::PORTE_CHASSEURS => 1,
        Vaisseau::BOMBARDIER => 2,
        Vaisseau::CROISEUR_LOURD => 3,
        Vaisseau::CAPITAL => 3,
        Vaisseau::CUIRASSE => 4,
        Vaisseau::RESTRICTOR => 4,
        Vaisseau::SUPERCUIRASSE => 5,
        Vaisseau::ARME_ULTIME => 5,
    );
    const SQL_RASEE = "station_niveau=0, station_degats=0, station_points='', station_puits=0, station_scanner=0, station_fin=NULL";

    // The tutorial builds its whole fleet whatever the level of its station.
    public static function niveauRequis(Joueur $joueur, string $type): int {
        return $joueur->enTuto() ? 0 : (self::NIVEAUX_REQUIS[$type] ?? 0);
    }

    public static function niveauPourIa(int $slot): int {
        foreach(self::IA_NIVEAU_DES_SLOT as $slotMinimum => $niveau){
            if($slot >= $slotMinimum){
                return $niveau;
            }
        }
        return 0;
    }

    public static function aUnScanner(Joueur $joueur): bool {
        return !empty(MyPDO::getInstance()->query("SELECT id FROM planete WHERE gouverneur=? AND station_scanner=1 LIMIT 1",$joueur->id));
    }

    public static function vieMax(int $niveau): int {
        return $niveau * self::VIE_PAR_NIVEAU;
    }

    // Its strength follows what its levels cost, like every ship.
    public static function force(int $niveau): int {
        return intdiv(array_sum(array_slice(self::PRIX, 0, $niveau)), Modele::CREDITS_PAR_POINT);
    }

    public static function pointsPerdus(Planete $planete): array {
        return $planete->station_points === '' ? array() : explode(',', $planete->station_points);
    }

    public static function unites(Planete $planete): array {
        if($planete->station_niveau === 0){
            return array();
        }
        $maximum = self::vieMax($planete->station_niveau);
        return array(array(
            'id' => null,
            'type' => Vaisseau::STATION,
            'nom' => Vaisseau::CATALOGUE[Vaisseau::STATION]['nom'],
            'niveau' => $planete->station_niveau,
            'vie' => max(1, $maximum - $planete->station_degats),
            'maximum' => $maximum,
            'bouclier' => 0,
            'bouclierMax' => $planete->station_niveau * self::BOUCLIER_PAR_NIVEAU,
            'recharge' => $planete->station_niveau * self::RECHARGE_PAR_NIVEAU,
            'tir' => $planete->station_niveau * self::TIR_PAR_NIVEAU,
            'tirEscadrons' => $planete->station_niveau * self::TIR_ESCADRONS_PAR_NIVEAU,
            'torpilles' => 0,
            'agilite' => 2,
            'munitions' => Vaisseau::munitionsMax(Vaisseau::STATION),
            'perdus' => self::pointsPerdus($planete),
            'hote' => null,
            'lance' => false,
        ));
    }

    public static function enregistrerCombat(Planete $planete, array $unites): void {
        if($planete->station_niveau === 0){
            return;
        }
        $db = MyPDO::getInstance();
        if(count($unites) === 0){
            $db->query("UPDATE planete SET " . self::SQL_RASEE . " WHERE id=?",$planete->id);
            if($planete->gouverneur !== 0){
                Tools::addInfoPour($planete->gouverneur, 'Station détruite', 'La station de '.$planete->nom.' a été détruite.', Combat::ILLUSTRATION_BOUCLIER_DETRUIT, $planete->id_camp, idPlanete: $planete->id);
            }
            return;
        }
        $query = "UPDATE planete SET station_degats=?, station_points=? WHERE id=?";
        $db->query($query,$unites[0]['maximum'] - $unites[0]['vie'],implode(',', $unites[0]['perdus']),$planete->id);
    }

    private static function refus(Joueur $joueur, Planete $planete): ?string {
        if($planete->gouverneur !== $joueur->id){
            return 'Vous ne gouvernez pas cette planète.';
        }
        if($planete->sousBlocus()){
            return 'Planète sous blocus : la station est inaccessible.';
        }
        return null;
    }

    // Names of the ships that a station of this level opens to a camp.
    public static function debloquesAu(int $niveau, int $idCamp): array {
        $debloques = array();
        foreach(self::NIVEAUX_REQUIS as $type => $requis){
            if($requis === $niveau && Vaisseau::estPermis($type, $idCamp)){
                $debloques[] = Vaisseau::CATALOGUE[$type]['nom'];
            }
        }
        return $debloques;
    }

    public static function duree(Joueur $joueur, Planete $planete): int {
        $duree = $planete->dureeProduction(($planete->station_niveau + 1) * self::SECONDES_PAR_NIVEAU);
        return Tuto::stationDeDemo($joueur, $planete) ? Tuto::accelerer($duree) : $duree;
    }

    public static function ameliorer(Joueur $joueur, Planete $planete): ?string {
        $refus = self::refus($joueur, $planete);
        if($refus !== null){
            return $refus;
        }
        if($planete->station_niveau >= self::NIVEAU_MAX){
            return 'La station est déjà au niveau maximum.';
        }
        if($planete->station_fin !== null){
            return 'La station est déjà en chantier.';
        }
        $prix = $planete->prixLocal($joueur, self::PRIX[$planete->station_niveau + 1]);
        if(!$joueur->payer($prix)){
            return 'Crédits insuffisants.';
        }
        $db = MyPDO::getInstance();
        $db->query("UPDATE planete SET station_fin=? WHERE id=? AND gouverneur=? AND station_fin IS NULL",Tools::nowPlus(self::duree($joueur, $planete)),$planete->id,$joueur->id);
        if($db->lastRowCount !== 1){
            $joueur->crediter($prix);
            return 'La station est déjà en chantier.';
        }
        return null;
    }

    public static function terminerChantiers(Joueur $joueur): void {
        $db = MyPDO::getInstance();
        foreach($db->query("SELECT id FROM planete WHERE gouverneur=? AND station_fin<=?",$joueur->id,Tools::now()) as $ligne){
            $db->query("UPDATE planete SET station_niveau=station_niveau+1, station_fin=NULL WHERE id=? AND station_fin IS NOT NULL",$ligne->id);
            if($db->lastRowCount === 1){
                $planete = new Planete((int) $ligne->id);
                Tools::addMessage('Station de '.$planete->nom.' : niveau '.$planete->station_niveau.'.');
            }
        }
    }

    public static function monterModule(Joueur $joueur, Planete $planete, string $module): ?string {
        $refus = self::refus($joueur, $planete);
        if($refus !== null){
            return $refus;
        }
        if(!isset(self::MODULES[$module])){
            return 'Module inconnu.';
        }
        if($planete->station_niveau < self::MODULES[$module]['niveau']){
            return 'Station de niveau '.self::MODULES[$module]['niveau'].' requise.';
        }
        if($planete->$module){
            return 'Ce module est déjà en place.';
        }
        if(Commande::enCours($joueur, Commande::MODULE, $module, $planete) !== null){
            return Commande::DEJA_EN_COURS;
        }
        if(!$joueur->payer($planete->prixLocal($joueur, self::MODULES[$module]['prix']))){
            return 'Crédits insuffisants.';
        }
        Commande::lancer($joueur, $planete, Commande::MODULE, $module, self::MODULES[$module]['nom'].' sur '.$planete->nom);
        return null;
    }

    // A station shot down during the work takes the module with it.
    public static function poserModule(Joueur $joueur, Planete $planete, string $module): void {
        $db = MyPDO::getInstance();
        $db->query("UPDATE planete SET $module=1 WHERE id=? AND gouverneur=? AND station_niveau>0",$planete->id,$joueur->id);
        if($db->lastRowCount === 1){
            Tools::addMessage('Module installé : '.self::MODULES[$module]['nom'].' sur '.$planete->nom.'.');
        }
    }

    public static function prixReparation(Planete $planete): int {
        return $planete->station_niveau * self::PRIX_REPARATION_PAR_NIVEAU;
    }

    // One vital point at a time, each repair giving back its share of the hull; with no point lost it closes the hull.
    public static function reparer(Joueur $joueur, Planete $planete, string $point): ?string {
        $refus = self::refus($joueur, $planete);
        if($refus !== null){
            return $refus;
        }
        $perdus = self::pointsPerdus($planete);
        if($planete->station_degats === 0 || (count($perdus) > 0 && !in_array($point, $perdus, true))){
            return 'Rien à réparer ici.';
        }
        $partie = count($perdus) > 0 ? $point : self::COQUE;
        if(Commande::enCours($joueur, Commande::REPARATION, $partie, $planete) !== null){
            return Commande::DEJA_EN_COURS;
        }
        if(!$joueur->payer($planete->prixLocal($joueur, self::prixReparation($planete)))){
            return 'Crédits insuffisants.';
        }
        Commande::lancer($joueur, $planete, Commande::REPARATION, $partie, self::nomDePartie($partie).' sur '.$planete->nom);
        return null;
    }

    public static function nomDePartie(string $partie): string {
        return $partie === self::COQUE ? self::COQUE : Bataille::POINTS[$partie];
    }

    // The damage is read again at the end: a battle may have hit the station during the work.
    public static function terminerReparation(Joueur $joueur, Planete $planete, string $partie): void {
        $restants = array_values(array_diff(self::pointsPerdus($planete), array($partie)));
        $parts = count(Vaisseau::POINTS_VITAUX[Vaisseau::STATION]) + 1;
        $degats = intdiv(self::vieMax($planete->station_niveau) * count($restants), $parts);
        $db = MyPDO::getInstance();
        $query = "UPDATE planete SET station_degats=LEAST(station_degats, ?), station_points=? WHERE id=? AND gouverneur=? AND station_niveau>0";
        $db->query($query,$degats,implode(',', $restants),$planete->id,$joueur->id);
        if($db->lastRowCount === 1){
            Tools::addMessage('Réparation terminée : '.self::nomDePartie($partie).' sur '.$planete->nom.'.');
        }
    }

}
