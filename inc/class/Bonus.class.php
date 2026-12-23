<?php

class Bonus {

    const CHANTIER = 'chantier';
    const FORGE = 'forge';
    const MARCHE = 'marche';
    const CITADELLE = 'citadelle';
    const RELAIS = 'relais';
    const ARSENAL = 'arsenal';
    const ESCORTE = 'escorte';
    const ECOLE = 'ecole';
    const FONDERIE = 'fonderie';
    const FERTILE = 'fertile';
    const MINES = 'mines';
    const CALE = 'cale';
    const RESEAU = 'reseau';
    const CADENCE = 'cadence';
    const METROPOLE = 'metropole';
    const LOYAUTE = 'loyaute';
    const PERCENT = 100;
    const CATALOGUE = array(
        self::CHANTIER => array('icone' => Icone::CONSTRUIRE, 'nom' => 'Chantier', 'valeur' => 25, 'description' => 'Gros vaisseaux à -%d %% pour son gouverneur.'),
        self::FORGE => array('icone' => Icone::CHASSEUR, 'nom' => 'Forge de chasse', 'valeur' => 25, 'description' => 'Chasseurs à -%d %% pour son gouverneur.'),
        self::MARCHE => array('icone' => Icone::REVENU, 'nom' => 'Marché', 'valeur' => 20, 'description' => 'Revenu du gouverneur à +%d %% (revenu positif).'),
        self::CITADELLE => array('icone' => Icone::BOUCLIER, 'nom' => 'Citadelle', 'valeur' => 25, 'description' => 'Défense de la planète à +%d %% face aux attaques.'),
        self::RELAIS => array('icone' => Icone::ROUTE, 'nom' => 'Relais', 'valeur' => 25, 'description' => 'Trajets à -%d %% au départ de cette planète pour son gouverneur.'),
        self::ARSENAL => array('icone' => Icone::BOMBARDIER, 'nom' => 'Arsenal', 'valeur' => 25, 'description' => 'Bombardiers et torpilleurs à -%d %% pour son gouverneur.'),
        self::ESCORTE => array('icone' => Icone::FREGATE, 'nom' => 'Port d\'escorte', 'valeur' => 25, 'description' => 'Vaisseaux d\'escorte à -%d %% pour son gouverneur.'),
        self::ECOLE => array('icone' => Icone::ACADEMIE, 'nom' => 'École de guerre', 'valeur' => 25, 'description' => 'Infanterie à -%d %% pour son gouverneur.'),
        self::FONDERIE => array('icone' => Icone::USINE_CHARS, 'nom' => 'Fonderie', 'valeur' => 25, 'description' => 'Véhicules et chars à -%d %% pour son gouverneur.'),
        self::FERTILE => array('icone' => Icone::FERME, 'nom' => 'Terres fertiles', 'valeur' => 50, 'description' => 'Fermes de la planète à +%d %%.'),
        self::MINES => array('icone' => Icone::CREDITS, 'nom' => 'Mines', 'valeur' => 30, 'description' => '+%d cr/h pour son gouverneur.'),
        self::CALE => array('icone' => Icone::REPARER, 'nom' => 'Cale sèche', 'valeur' => 50, 'description' => 'Réparations sur la planète à -%d %%.'),
        self::RESEAU => array('icone' => Icone::PERSOS, 'nom' => 'Réseau d\'agents', 'valeur' => 25, 'description' => 'Persos à -%d %% pour son gouverneur.'),
        self::CADENCE => array('icone' => Icone::PRODUIRE, 'nom' => 'Chaîne d\'assemblage', 'valeur' => 25, 'description' => 'Constructions et productions de la planète %d %% plus rapides.'),
        self::METROPOLE => array('icone' => Icone::PLANETES, 'nom' => 'Métropole', 'valeur' => 100, 'description' => 'Plafond d\'entretien du gouverneur à +%d.'),
        self::LOYAUTE => array('icone' => Icone::APAISER, 'nom' => 'Peuple loyal', 'valeur' => 0, 'description' => 'La révolte n\'augmente jamais.'),
    );
    const REMISES_VAISSEAU = array(
        self::CHANTIER => array(Vaisseau::CROISEUR_LOURD, Vaisseau::CAPITAL, Vaisseau::CUIRASSE, Vaisseau::SUPERCUIRASSE),
        self::FORGE => array(Vaisseau::CHASSEUR, Vaisseau::INTERCEPTEUR, Vaisseau::CHASSEUR_LOURD),
        self::ARSENAL => array(Vaisseau::BOMBARDIER, Vaisseau::TORPILLEUR),
        self::ESCORTE => array(Vaisseau::CORVETTE, Vaisseau::CROISEUR_LEGER, Vaisseau::FREGATE, Vaisseau::PORTE_CHASSEURS),
        self::ECOLE => array(Vaisseau::TROUPE, Vaisseau::GARDE, Vaisseau::ANDROIDE, Vaisseau::ELITE, Vaisseau::ANTICHAR, Vaisseau::COMMANDO),
        self::FONDERIE => array(Vaisseau::VEHICULE_LEGER, Vaisseau::ANTIAERIEN, Vaisseau::CHAR_LOURD, Vaisseau::ARTILLERIE),
    );

    // One different bonus for each planet of a system.
    public static function repartir(int $nombre, array $exclus): array {
        $bonus = array_values(array_diff(array_keys(self::CATALOGUE), $exclus));
        shuffle($bonus);
        return array_slice($bonus, 0, $nombre);
    }

    public static function valeur(string $bonus): int {
        return self::CATALOGUE[$bonus]['valeur'];
    }

    // The price or the time left once the bonus has taken its share.
    public static function reduire(string $bonus, int $montant): int {
        return intdiv($montant * (self::PERCENT - self::valeur($bonus)), self::PERCENT);
    }

    public static function libelle(?string $bonus): string {
        if($bonus === null){
            return '';
        }
        return self::CATALOGUE[$bonus]['nom'];
    }

    public static function description(string $bonus): string {
        return sprintf(self::CATALOGUE[$bonus]['description'], self::valeur($bonus));
    }

}
