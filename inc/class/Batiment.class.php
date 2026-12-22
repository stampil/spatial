<?php

class Batiment {

    const USINE_LEGERE = 'nb_usine_vaiss_leger';
    const USINE_MOYENNE = 'nb_usine_vaiss_moyen';
    const USINE_LOURDE = 'nb_usine_vaiss_lourd';
    const FERME = 'nb_usine_ressource';
    const ACADEMIE = 'nb_academie';
    const BOUCLIER_PLANETAIRE = 'nb_bouclier_planetaire';
    const CANON_ORBITAL = 'nb_canon_orbital';
    const CANON_IONS = 'nb_canon_ions';
    const CANON_HYPERVITESSE = 'nb_canon_hypervitesse';
    const BASE_INCOME = 10;
    const FERME_INCOME = 25;
    const REFUND_PERCENT = 50;
    const MAX_PERCENT = 100;
    const CATALOGUE = array(
        self::USINE_LEGERE => array('nom' => 'Usine de vaisseaux légers', 'court' => 'Usine légère', 'icone' => 'usine_legere', 'prix' => 100, 'maintenance' => 2, 'duree' => 60),
        self::USINE_MOYENNE => array('nom' => 'Usine de vaisseaux moyens', 'court' => 'Usine moyenne', 'icone' => 'usine_moyenne', 'prix' => 200, 'maintenance' => 4, 'duree' => 120),
        self::USINE_LOURDE => array('nom' => 'Usine de vaisseaux lourds', 'court' => 'Usine lourde', 'icone' => 'usine_lourde', 'prix' => 400, 'maintenance' => 8, 'duree' => 240),
        self::FERME => array('nom' => 'Ferme', 'court' => 'Ferme', 'icone' => 'ferme', 'prix' => 150, 'maintenance' => 3, 'duree' => 60),
        self::ACADEMIE => array('nom' => 'Académie', 'court' => 'Académie', 'icone' => 'academie', 'prix' => 250, 'maintenance' => 5, 'duree' => 120),
        self::BOUCLIER_PLANETAIRE => array('nom' => 'Bouclier planétaire', 'court' => 'Bouclier', 'icone' => 'bouclier', 'prix' => 300, 'maintenance' => 6, 'duree' => 180),
        self::CANON_ORBITAL => array('nom' => 'Canon orbital', 'court' => 'Canon', 'icone' => 'canon', 'prix' => 300, 'maintenance' => 6, 'duree' => 180),
        self::CANON_IONS => array('nom' => 'Canon à ions', 'court' => 'Ions', 'icone' => 'canon_ions', 'prix' => 600, 'maintenance' => 10, 'duree' => 300, 'maximum' => 1, 'palier' => 2),
        self::CANON_HYPERVITESSE => array('nom' => 'Canon hypervitesse', 'court' => 'Hypervitesse', 'icone' => 'canon_hypervitesse', 'prix' => 800, 'maintenance' => 12, 'duree' => 360, 'maximum' => 1, 'palier' => 3),
    );

    public static function description(string $batiment): string {
        if($batiment === self::FERME){
            return 'Rapporte '.self::FERME_INCOME.ESPACE_INSECABLE.'cr/h.';
        }
        if($batiment === self::BOUCLIER_PLANETAIRE){
            return 'Ajoute +'.Planete::BOUCLIER_PAR_STRUCTURE.' de bouclier maximum. Tant qu\'il en reste un, aucune troupe ne peut débarquer.';
        }
        if($batiment === self::CANON_ORBITAL){
            return 'Ajoute +'.Planete::CANON_PAR_STRUCTURE.' de canon maximum : la planète renvoie plus de dégâts aux attaquants.';
        }
        if($batiment === self::CANON_IONS){
            return 'Coupe le bouclier du plus gros vaisseau adverse à chaque tour de combat spatial.';
        }
        if($batiment === self::CANON_HYPERVITESSE){
            return 'Perce les boucliers : '.Bataille::DEGATS_HYPERVITESSE.' de dégâts sur la coque du plus gros vaisseau adverse à chaque tour de combat spatial.';
        }
        $noms = array();
        foreach(Vaisseau::typesDeLUsine($batiment) as $type){
            array_push($noms, Vaisseau::CATALOGUE[$type]['nom']);
        }
        $texte = 'Produit : '.implode(', ', $noms).'.';
        if($batiment === self::ACADEMIE){
            $roles = array();
            foreach(Perso::ROLES as $infosRole){
                array_push($roles, $infosRole['nom']);
            }
            $texte = 'Recrute des persos ('.implode(', ', $roles).'). '.$texte;
        }
        return $texte;
    }

    // The SQL that leaves a planet bare when it changes hands.
    public static function sqlRases(): string {
        return implode('=0, ', array_keys(self::CATALOGUE)).'=0, '.Station::SQL_RASEE;
    }

    public static function remboursement(string $batiment): int {
        return intdiv(self::CATALOGUE[$batiment]['prix'] * self::REFUND_PERCENT, self::MAX_PERCENT);
    }

}
