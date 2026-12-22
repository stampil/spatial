<?php

// What a research centre brings to every unit of the player, level after level.
class Amelioration {

    const CANONS = 'canons';
    const BLINDAGE = 'blindage';
    const BOUCLIERS = 'boucliers';
    const REACTEURS = 'reacteurs';
    const INFANTERIE = 'infanterie';
    const VEHICULES = 'vehicules';
    const NIVEAU_MAX = 3;
    const PRIX = array(1 => 500, 2 => 1500, 3 => 3000);
    const PALIERS_REQUIS = array(1 => 2, 2 => 4, 3 => 5);
    const CATALOGUE = array(
        self::CANONS => array('nom' => 'Canons', 'icone' => 'canon', 'pourcent' => 10, 'effet' => 'Puissance de feu des vaisseaux +%d %%'),
        self::BLINDAGE => array('nom' => 'Blindage', 'icone' => 'station', 'pourcent' => 5, 'effet' => 'Dégâts subis par les vaisseaux −%d %%'),
        self::BOUCLIERS => array('nom' => 'Boucliers', 'icone' => 'bouclier', 'pourcent' => 15, 'effet' => 'Boucliers des vaisseaux +%d %%'),
        self::REACTEURS => array('nom' => 'Réacteurs', 'icone' => 'voyager', 'pourcent' => 5, 'effet' => 'Durée des trajets −%d %%'),
        self::INFANTERIE => array('nom' => 'Infanterie', 'icone' => 'troupe', 'pourcent' => 10, 'effet' => 'Puissance de l\'infanterie +%d %%'),
        self::VEHICULES => array('nom' => 'Véhicules', 'icone' => 'char_lourd', 'pourcent' => 10, 'effet' => 'Puissance des véhicules +%d %%'),
    );

    public static function niveau(Joueur $joueur, string $cle): int {
        foreach(MyPDO::getInstance()->query("SELECT cle, niveau FROM " . MyPDO::DB_FLAG . "amelioration WHERE id_joueur=?",$joueur->id) as $ligne){
            if($ligne->cle === $cle){
                return (int) $ligne->niveau;
            }
        }
        return 0;
    }

    public static function pourcent(Joueur $joueur, string $cle): int {
        return self::niveau($joueur, $cle) * self::CATALOGUE[$cle]['pourcent'];
    }

    public static function effet(string $cle, int $niveau): string {
        return sprintf(self::CATALOGUE[$cle]['effet'], $niveau * self::CATALOGUE[$cle]['pourcent']);
    }

    public static function fixer(Joueur $joueur, string $cle, int $niveau): void {
        MyPDO::getInstance()->query("REPLACE INTO " . MyPDO::DB_FLAG . "amelioration (id_joueur,cle,niveau) VALUES (?,?,?)",$joueur->id,$cle,$niveau);
    }

    public static function acheter(Joueur $joueur, Planete $planete, string $cle): ?string {
        if(!isset(self::CATALOGUE[$cle])){
            return 'Amélioration inconnue.';
        }
        if($planete->gouverneur !== $joueur->id || $planete->nombre(Batiment::CENTRE_RECHERCHE) < 1){
            return 'Il faut un centre de recherche sur une de vos planètes.';
        }
        $niveau = self::niveau($joueur, $cle) + 1;
        if($niveau > self::NIVEAU_MAX){
            return 'Cette amélioration est au niveau maximum.';
        }
        if($joueur->palier < self::PALIERS_REQUIS[$niveau]){
            return 'Palier '.self::PALIERS_REQUIS[$niveau].' requis.';
        }
        if(Commande::enCours($joueur, Commande::AMELIORATION, $cle) !== null){
            return Commande::DEJA_EN_COURS;
        }
        if(!$joueur->payer($planete->prixLocal($joueur, self::PRIX[$niveau]))){
            return 'Crédits insuffisants.';
        }
        Commande::lancer($joueur, $planete, Commande::AMELIORATION, $cle, self::CATALOGUE[$cle]['nom'].' niveau '.$niveau, $niveau);
        return null;
    }

    public static function terminer(Joueur $joueur, string $cle): void {
        $niveau = self::niveau($joueur, $cle) + 1;
        self::fixer($joueur, $cle, $niveau);
        Tools::addMessage(self::CATALOGUE[$cle]['nom'].' : niveau '.$niveau.'.');
    }

}
