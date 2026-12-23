<?php

// A training fight at equal strength: the player's orders, upgrades and heroes are put to the test, nothing is ever lost.
class Escarmouche {

    const ESPACE = 'espace';
    const SOL = 'sol';
    const LIEUX = array(self::ESPACE => 'Espace', self::SOL => 'Sol');
    const ARMEES = array(
        'escadrille' => array('nom' => 'Escadrille', 'lieu' => self::ESPACE, 'unites' => array(Vaisseau::CHASSEUR => 8, Vaisseau::CORVETTE => 2, Vaisseau::TORPILLEUR => 4)),
        'flotte' => array('nom' => 'Flotte de ligne', 'lieu' => self::ESPACE, 'unites' => array(Vaisseau::CAPITAL => 1, Vaisseau::FREGATE => 2, Vaisseau::BOMBARDIER => 2, Vaisseau::CORVETTE => 2, Vaisseau::CHASSEUR => 10)),
        'infanterie' => array('nom' => 'Infanterie', 'lieu' => self::SOL, 'unites' => array(Vaisseau::TROUPE => 8, Vaisseau::ANTICHAR => 2, Vaisseau::COMMANDO => 2)),
        'blindes' => array('nom' => 'Colonne blindée', 'lieu' => self::SOL, 'unites' => array(Vaisseau::TROUPE => 4, Vaisseau::VEHICULE_LEGER => 3, Vaisseau::ANTIAERIEN => 1, Vaisseau::ARTILLERIE => 1, Vaisseau::CHAR_LOURD => 2)),
    );
    const CLE_CAMP = 'camp-';
    const CLE_JOUEUR = 'joueur-';

    public static function armeesDe(string $lieu): array {
        return array_filter(self::ARMEES, fn($armee) => $armee['lieu'] === $lieu);
    }

    // Every camp played by the machine, then every player who has finished the tutorial.
    public static function adversaires(Joueur $joueur): array {
        $adversaires = array();
        foreach(Camp::liste() as $ligne){
            $adversaires[self::CLE_CAMP.$ligne->id] = array('nom' => $ligne->nom.' (IA)', 'id_camp' => (int) $ligne->id, 'id_joueur' => null);
        }
        $query = "SELECT id, nom, id_camp FROM joueur WHERE id<>? AND etape_tuto>=? ORDER BY nom";
        foreach(MyPDO::getInstance()->query($query,$joueur->id,Joueur::TUTO_END_STEP) as $ligne){
            $adversaires[self::CLE_JOUEUR.$ligne->id] = array('nom' => $ligne->nom, 'id_camp' => (int) $ligne->id_camp, 'id_joueur' => (int) $ligne->id);
        }
        return $adversaires;
    }

    public static function livrer(Joueur $joueur, string $cleArmee, string $cleAdversaire): ?string {
        $adversaire = self::adversaires($joueur)[$cleAdversaire] ?? null;
        if(!isset(self::ARMEES[$cleArmee]) || $adversaire === null){
            return 'Entraînement inconnu.';
        }
        $moi = array('nom' => $joueur->nom, 'id_camp' => $joueur->id_camp, 'id_joueur' => $joueur->id);
        $camps = array(Combat::ATTAQUANT => $moi, Combat::DEFENSEUR => $adversaire);
        $rapport = self::ARMEES[$cleArmee]['lieu'] === self::ESPACE ? self::dansLEspace($camps, $cleArmee) : self::auSol($camps, $cleArmee);
        $rapport['titre'] = 'Entraînement contre '.$adversaire['nom'];
        Tools::addRapport($rapport);
        Mission::reussir($joueur, Mission::ESCARMOUCHE);
        return null;
    }

    private static function dansLEspace(array $camps, string $cleArmee): array {
        $armees = array();
        foreach($camps as $cote => $camp){
            $armees[$cote] = Combat::armee($camp['nom'], $camp['id_camp'], Combat::flotteIA(self::ARMEES[$cleArmee]['unites'], $camp['id_camp']), 0, self::heros($camp));
            if($camp['id_joueur'] !== null){
                $armees[$cote] = Combat::equiper($armees[$cote], new Joueur($camp['id_joueur']));
            }
        }
        $bataille = Bataille::livrer('', $armees, Combat::ATTAQUANT, null);
        $rapport = $bataille['rapport'];
        $rapport['illustration'] = Combat::ILLUSTRATION_SPATIALE;
        $rapport['combat']['epaves'] = 0;
        $rapport['bilan'] = self::bilan($bataille['vainqueur'] === null ? null : $camps[$bataille['vainqueur']]['nom']);
        return $rapport;
    }

    private static function auSol(array $camps, string $cleArmee): array {
        $bataillons = array();
        foreach($camps as $cote => $camp){
            $unites = array();
            foreach(self::ARMEES[$cleArmee]['unites'] as $type => $nombre){
                $unites = array_merge($unites, Assaut::unites($type, $camp['id_camp'], $nombre, Assaut::SOURCE_PASSAGERE));
            }
            $bataillons[$cote] = Assaut::bataillon($camp['nom'], $camp['id_camp'], $unites, self::heros($camp), 0, array());
            if($camp['id_joueur'] !== null){
                $bataillons[$cote] = Combat::equiperBataillon($bataillons[$cote], new Joueur($camp['id_joueur']));
            }
        }
        $assaut = Assaut::livrer($bataillons, null, Assaut::SANS_BASE, array('raids' => 0, 'capitaux' => 0), false);
        return array(
            'illustration' => Combat::ILLUSTRATION_TERRESTRE,
            'barres' => array(),
            'combat' => $assaut['combat'],
            'etapes' => $assaut['etapes'],
            'pertes' => $assaut['pertes'],
            'bilan' => self::bilan($camps[$assaut['conquete'] ? Combat::ATTAQUANT : Combat::DEFENSEUR]['nom']),
        );
    }

    private static function heros(array $camp): array {
        return $camp['id_joueur'] === null ? array() : Heros::duJoueur(new Joueur($camp['id_joueur']));
    }

    private static function bilan(?string $vainqueur): string {
        return $vainqueur === null ? 'Aucun vainqueur.' : 'Victoire de '.$vainqueur.'.';
    }

}
