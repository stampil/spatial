<?php

// Forbidden gear, sold only to pirates who run a black market on a corrupted planet.
class MarcheNoir {

    const MUNITIONS = 'munitions';
    const BROUILLEUR = 'brouilleur';
    const FURTIVITE = 'furtivite';
    const STIMULANTS = 'stimulants';
    const NIVEAU = 1;
    const EQUIPEMENTS = array(
        self::MUNITIONS => array('nom' => 'Obus perforants', 'icone' => Icone::CANON, 'prix' => 1200, 'pourcent' => 20, 'effet' => 'Puissance de feu des vaisseaux +%d %%'),
        self::BROUILLEUR => array('nom' => 'Brouilleur de boucliers', 'icone' => Icone::BOUCLIER, 'prix' => 1500, 'pourcent' => 25, 'effet' => 'Boucliers des vaisseaux ennemis −%d %%'),
        self::FURTIVITE => array('nom' => 'Voile furtif', 'icone' => Icone::FURTIF, 'prix' => 1000, 'pourcent' => 100, 'effet' => 'Flottes en route absentes de la carte des autres joueurs'),
        self::STIMULANTS => array('nom' => 'Stimulants de combat', 'icone' => Icone::TROUPE, 'prix' => 800, 'pourcent' => 20, 'effet' => 'Puissance de l\'infanterie +%d %%'),
    );

    public static function possede(Joueur $joueur, string $cle): bool {
        return Amelioration::niveau($joueur, $cle) > 0;
    }

    public static function pourcent(Joueur $joueur, string $cle): int {
        return self::possede($joueur, $cle) ? self::EQUIPEMENTS[$cle]['pourcent'] : 0;
    }

    public static function effet(string $cle): string {
        return sprintf(self::EQUIPEMENTS[$cle]['effet'], self::EQUIPEMENTS[$cle]['pourcent']);
    }

    public static function tientUnMarche(Joueur $joueur, Planete $planete): bool {
        return $planete->corrupteur === $joueur->id && $planete->corruption === Corruption::MARCHE_NOIR;
    }

    public static function acheter(Joueur $joueur, Planete $planete, string $cle): ?string {
        if(!isset(self::EQUIPEMENTS[$cle])){
            return 'Équipement inconnu.';
        }
        if(!self::tientUnMarche($joueur, $planete)){
            return 'Vous ne tenez pas de marché noir sur cette planète.';
        }
        if(self::possede($joueur, $cle)){
            return 'Vous avez déjà cet équipement.';
        }
        if(Commande::enCours($joueur, Commande::EQUIPEMENT, $cle) !== null){
            return Commande::DEJA_EN_COURS;
        }
        if(!$joueur->payer(self::EQUIPEMENTS[$cle]['prix'])){
            return 'Crédits insuffisants.';
        }
        Commande::lancer($joueur, $planete, Commande::EQUIPEMENT, $cle, self::EQUIPEMENTS[$cle]['nom']);
        return null;
    }

    public static function livrer(Joueur $joueur, string $cle): void {
        Amelioration::fixer($joueur, $cle, self::NIVEAU);
        Tools::addMessage('Livraison reçue : '.self::EQUIPEMENTS[$cle]['nom'].'.');
    }

}
