<?php

class Batiment {

    const USINE_LEGERE = 'nb_usine_vaiss_leger';
    const FERME = 'nb_usine_ressource';
    const ACADEMIE = 'nb_academie';
    const BOUCLIER_PLANETAIRE = 'nb_bouclier_planetaire';
    const CANON_ORBITAL = 'nb_canon_orbital';
    const CANON_IONS = 'nb_canon_ions';
    const CANON_HYPERVITESSE = 'nb_canon_hypervitesse';
    const CASERNE = 'nb_caserne';
    const USINE_VEHICULES = 'nb_usine_vehicules';
    const USINE_CHARS = 'nb_usine_chars';
    const GENERATEUR_ENERGIE = 'nb_generateur_energie';
    const GENERATEUR_BOUCLIER = 'nb_generateur_bouclier';
    const TOUR_LASER = 'nb_tour_laser';
    const TOURELLE_INFANTERIE = 'nb_tourelle_infanterie';
    const TOURELLE_CHAR = 'nb_tourelle_char';
    const TOURELLE_AIR = 'nb_tourelle_air';
    const STATION_SOIN = 'nb_station_soin';
    const ATELIER = 'nb_atelier';
    const CAPTEUR = 'nb_capteur';
    const CENTRE_RECHERCHE = 'nb_centre_recherche';
    const ANCRE = 'bat-';
    const ANCRE_ATELIER = 'atelier-';
    const AVANT_POSTE = 'nb_avant_poste';
    const POSTE_ECOUTE = 'nb_poste_ecoute';
    const CANTINA = 'nb_cantina';
    const PALAIS = 'nb_palais';
    const USINES = array(self::USINE_LEGERE, self::USINE_VEHICULES, self::USINE_CHARS);
    const DEFENSES = array(self::BOUCLIER_PLANETAIRE, self::CANON_ORBITAL, self::CANON_IONS, self::CANON_HYPERVITESSE, self::GENERATEUR_BOUCLIER,
        self::TOUR_LASER, self::TOURELLE_INFANTERIE, self::TOURELLE_CHAR, self::TOURELLE_AIR);
    // Ground defences stand on their own sites, apart from the slots of the planet.
    const EMPLACEMENTS_TERRAIN = 6;
    const FERME_INCOME = 25;
    const REFUND_PERCENT = 50;
    const MAX_PERCENT = 100;
    const ECONOMIE = 'economie';
    const PRODUCTION = 'production';
    const DEFENSE = 'defense';
    const AU_SOL = 'sol';
    const FAMILLES = array(
        self::ECONOMIE => 'Économie',
        self::PRODUCTION => 'Production',
        self::DEFENSE => 'Défense',
        self::AU_SOL => 'Défense au sol',
    );
    const CATALOGUE = array(
        self::USINE_LEGERE => array('famille' => self::PRODUCTION, 'nom' => 'Usine de vaisseaux légers', 'court' => 'Usine légère', 'icone' => Icone::USINE_LEGERE, 'prix' => 100, 'duree' => 60),
        self::FERME => array('famille' => self::ECONOMIE, 'nom' => 'Ferme', 'court' => 'Ferme', 'icone' => Icone::FERME, 'prix' => 150, 'duree' => 60),
        self::ACADEMIE => array('famille' => self::PRODUCTION, 'nom' => 'Académie', 'court' => 'Académie', 'icone' => Icone::ACADEMIE, 'prix' => 250, 'duree' => 120),
        self::BOUCLIER_PLANETAIRE => array('famille' => self::DEFENSE, 'nom' => 'Bouclier planétaire', 'court' => 'Bouclier', 'icone' => Icone::BOUCLIER, 'prix' => 300, 'duree' => 180),
        self::CANON_ORBITAL => array('famille' => self::DEFENSE, 'nom' => 'Canon orbital', 'court' => 'Canon', 'icone' => Icone::CANON, 'prix' => 300, 'duree' => 180),
        self::CANON_IONS => array('famille' => self::DEFENSE, 'nom' => 'Canon à ions', 'court' => 'Ions', 'icone' => Icone::CANON_IONS, 'prix' => 600, 'duree' => 300, 'maximum' => 1, 'palier' => 2),
        self::CANON_HYPERVITESSE => array('famille' => self::DEFENSE, 'nom' => 'Canon hypervitesse', 'court' => 'Hypervitesse', 'icone' => Icone::CANON_HYPERVITESSE, 'prix' => 800, 'duree' => 360, 'maximum' => 1, 'palier' => 3),
        self::CASERNE => array('famille' => self::PRODUCTION, 'nom' => 'Caserne', 'court' => 'Caserne', 'icone' => Icone::CASERNE, 'prix' => 200, 'duree' => 100),
        self::USINE_VEHICULES => array('famille' => self::PRODUCTION, 'nom' => 'Usine de véhicules légers', 'court' => 'Véhicules', 'icone' => Icone::USINE_VEHICULES, 'prix' => 300, 'duree' => 150),
        self::USINE_CHARS => array('famille' => self::PRODUCTION, 'nom' => 'Usine de chars', 'court' => 'Chars', 'icone' => Icone::USINE_CHARS, 'prix' => 500, 'duree' => 240, 'palier' => 2),
        self::GENERATEUR_ENERGIE => array('famille' => self::DEFENSE, 'nom' => 'Générateur d\'énergie', 'court' => 'Énergie', 'icone' => Icone::GENERATEUR_ENERGIE, 'prix' => 200, 'duree' => 120, 'maximum' => 1),
        self::GENERATEUR_BOUCLIER => array('famille' => self::DEFENSE, 'nom' => 'Bouclier de base', 'court' => 'Bouclier de base', 'icone' => Icone::GENERATEUR_BOUCLIER, 'prix' => 400, 'duree' => 180, 'maximum' => 1),
        self::CENTRE_RECHERCHE => array('famille' => self::ECONOMIE, 'nom' => 'Centre de recherche', 'court' => 'Recherche', 'icone' => Icone::CENTRE_RECHERCHE, 'prix' => 600, 'duree' => 240, 'maximum' => 1),
        self::AVANT_POSTE => array('famille' => self::ECONOMIE, 'nom' => 'Avant-poste', 'court' => 'Avant-poste', 'icone' => Icone::AVANT_POSTE, 'prix' => 350, 'duree' => 150, 'maximum' => 1),
        self::POSTE_ECOUTE => array('famille' => self::ECONOMIE, 'nom' => 'Poste d\'écoute', 'court' => 'Écoute', 'icone' => Icone::POSTE_ECOUTE, 'prix' => 250, 'duree' => 120, 'maximum' => 1),
        self::CANTINA => array('famille' => self::ECONOMIE, 'nom' => 'Cantina', 'court' => 'Cantina', 'icone' => Icone::CANTINA, 'prix' => 300, 'duree' => 120, 'maximum' => 1, 'site' => Planete::SITE_CANTINA),
        self::PALAIS => array('famille' => self::ECONOMIE, 'nom' => 'Palais', 'court' => 'Palais', 'icone' => Icone::PALAIS, 'prix' => 400, 'duree' => 150, 'maximum' => 1, 'site' => Planete::SITE_PALAIS),
        self::TOUR_LASER => array('famille' => self::AU_SOL, 'nom' => 'Tour laser', 'court' => 'Tour', 'icone' => Icone::TOUR_LASER, 'prix' => 180, 'duree' => 100),
        self::TOURELLE_INFANTERIE => array('famille' => self::AU_SOL, 'nom' => 'Tourelle anti-infanterie', 'court' => 'Anti-infanterie', 'icone' => Icone::TOURELLE_INFANTERIE, 'prix' => 100, 'duree' => 60),
        self::TOURELLE_CHAR => array('famille' => self::AU_SOL, 'nom' => 'Tourelle antichar', 'court' => 'Antichar', 'icone' => Icone::TOURELLE_CHAR, 'prix' => 120, 'duree' => 60),
        self::TOURELLE_AIR => array('famille' => self::AU_SOL, 'nom' => 'Tourelle antiaérienne', 'court' => 'Anti-air', 'icone' => Icone::TOURELLE_AIR, 'prix' => 120, 'duree' => 60),
        self::STATION_SOIN => array('famille' => self::AU_SOL, 'nom' => 'Station de soin', 'court' => 'Soin', 'icone' => Icone::STATION_SOIN, 'prix' => 150, 'duree' => 60, 'maximum' => 1),
        self::ATELIER => array('famille' => self::AU_SOL, 'nom' => 'Atelier', 'court' => 'Atelier', 'icone' => Icone::ATELIER, 'prix' => 150, 'duree' => 60, 'maximum' => 1),
        self::CAPTEUR => array('famille' => self::AU_SOL, 'nom' => 'Capteur', 'court' => 'Capteur', 'icone' => Icone::CAPTEUR, 'prix' => 100, 'duree' => 60, 'maximum' => 1),
    );
    const DESCRIPTIONS = array(
        self::CENTRE_RECHERCHE => 'Paliers '.Technologie::PALIER_DU_CENTRE.' et plus, améliorations des unités.',
        self::AVANT_POSTE => '+'.Effectif::PAR_AVANT_POSTE.' places pour vos unités.',
        self::POSTE_ECOUTE => 'Fiches de défense et flottes du système et des systèmes reliés par une route.',
        self::CANTINA => 'Recrute des contrebandiers.',
        self::PALAIS => 'Recrute des chasseurs de primes.',
        self::GENERATEUR_ENERGIE => 'Alimente le bouclier de base et les tours laser.',
        self::GENERATEUR_BOUCLIER => 'Avec l\'énergie : dégâts des assaillants réduits de '.Assaut::BOUCLIER_POURCENT.ESPACE_INSECABLE.'%, aucun tir orbital.',
        self::TOUR_LASER => 'Avec l\'énergie : tire sur les assaillants, surtout les véhicules.',
        self::TOURELLE_INFANTERIE => 'Double ses dégâts sur l\'infanterie.',
        self::TOURELLE_CHAR => 'Double ses dégâts sur les véhicules.',
        self::TOURELLE_AIR => 'Arrête '.Assaut::RAIDS_ARRETES_PAR_ANTIAERIEN.' raids de bombardiers par tour.',
        self::STATION_SOIN => 'Soigne l\'infanterie de '.Assaut::SOIN_POURCENT.ESPACE_INSECABLE.'% par tour.',
        self::ATELIER => 'Répare les véhicules de '.Assaut::SOIN_POURCENT.ESPACE_INSECABLE.'% par tour.',
        self::CAPTEUR => 'Première salve de la défense à +'.Assaut::CAPTEUR_POURCENT.ESPACE_INSECABLE.'%.',
    );

    // It makes units, trains persos or does research.
    public static function recoitDesOrdres(string $batiment, int $idCamp): bool {
        if($batiment === self::CENTRE_RECHERCHE || in_array($batiment, array_column(Perso::ROLES, 'lieu'), true)){
            return true;
        }
        return count(Vaisseau::typesPour($batiment, $idCamp)) > 0;
    }

    public static function description(string $batiment, int $idCamp): string {
        if($batiment === self::FERME){
            return 'Rapporte '.self::FERME_INCOME.ESPACE_INSECABLE.'cr/h, +'.Effectif::PAR_FERME.' places pour vos unités.';
        }
        if($batiment === self::BOUCLIER_PLANETAIRE){
            return 'Ajoute +'.Planete::BOUCLIER_PAR_STRUCTURE.' de bouclier maximum. Tant qu\'il en reste un, aucune troupe ne peut débarquer.';
        }
        if($batiment === self::CANON_ORBITAL){
            return 'Ajoute +'.Planete::CANON_PAR_STRUCTURE.' de canon maximum : la planète renvoie plus de dégâts aux attaquants.';
        }
        if(isset(self::DESCRIPTIONS[$batiment])){
            return self::DESCRIPTIONS[$batiment];
        }
        if($batiment === self::CANON_IONS){
            return 'Coupe le bouclier du plus gros vaisseau adverse à chaque tour de combat spatial.';
        }
        if($batiment === self::CANON_HYPERVITESSE){
            return 'Perce les boucliers : '.Bataille::DEGATS_HYPERVITESSE.' de dégâts sur la coque du plus gros vaisseau adverse à chaque tour de combat spatial.';
        }
        $noms = array();
        foreach(Vaisseau::typesPour($batiment, $idCamp) as $type){
            array_push($noms, Vaisseau::CATALOGUE[$type]['nom']);
        }
        $texte = 'Produit : '.implode(', ', $noms).'.';
        if(count(array_intersect(Vaisseau::typesPour($batiment, $idCamp), Vaisseau::AU_SOL)) > 0){
            $texte .= ' Recharge leurs munitions.';
        }
        foreach(Assaut::GARNISONS[$batiment] ?? array() as $type => $nombre){
            $texte .= ' En défense'.ESPACE_INSECABLE.': '.$nombre.' × '.Vaisseau::CATALOGUE[$type]['nom'].'.';
        }
        if($batiment === self::ACADEMIE){
            $roles = array();
            foreach(Perso::ROLES as $infosRole){
                if(($infosRole['camps'] ?? null) === array()){
                    continue;
                }
                array_push($roles, $infosRole['nom']);
            }
            $texte = 'Recrute des persos ('.implode(', ', $roles).'). '.$texte;
        }
        return $texte;
    }

    public static function palierRequis(string $batiment): int {
        return self::CATALOGUE[$batiment]['palier'] ?? 0;
    }

    // Ground defences have their own slots, apart from those of the city.
    public static function estSurLeTerrain(string $batiment): bool {
        return self::CATALOGUE[$batiment]['famille'] === self::AU_SOL;
    }

    public static function surLeTerrain(bool $terrain): array {
        $batiments = array();
        foreach(array_keys(self::CATALOGUE) as $batiment){
            if(self::estSurLeTerrain($batiment) === $terrain){
                $batiments[] = $batiment;
            }
        }
        return $batiments;
    }

    public static function deLaFamille(string $famille): array {
        return array_keys(array_filter(self::CATALOGUE, fn(array $infos): bool => $infos['famille'] === $famille));
    }

    // The SQL that leaves a planet bare when it changes hands.
    public static function sqlRases(array $epargnes = array()): string {
        return implode('=0, ', array_diff(array_keys(self::CATALOGUE), $epargnes)).'=0, '.Station::SQL_RASEE;
    }

    public static function remboursement(string $batiment): int {
        return intdiv(self::CATALOGUE[$batiment]['prix'] * self::REFUND_PERCENT, self::MAX_PERCENT);
    }

}
