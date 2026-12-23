<?php

class Technologie {

    const PALIER_DEPART = 1;
    const PALIER_MAX = 5;
    const PALIER_DU_CENTRE = 4;
    const PRIX_PALIERS = array(2 => 1000, 3 => 2000, 4 => 4000, 5 => 7000);
    // Plans kept on an AI planet of a buying camp, by smallest size.
    const PALIERS_IA = array(14 => 5, 12 => 4, 10 => 3, 6 => 2);
    const PALIERS_REQUIS = array(
        Vaisseau::INTERCEPTEUR => 2,
        Vaisseau::ANDROIDE => 2,
        Vaisseau::TRANSPORT_LOURD => 2,
        Vaisseau::CAPITAL => 2,
        Vaisseau::CHASSEUR_LOURD => 3,
        Vaisseau::CROISEUR_LOURD => 3,
        Vaisseau::ELITE => 3,
        Vaisseau::RESTRICTOR => 3,
        Vaisseau::CUIRASSE => 4,
        Vaisseau::SUPERCUIRASSE => 5,
        Vaisseau::ARME_ULTIME => 5,
    );
    const CAMPS_ACHETEURS = array(Camp::EMPIRE);
    const CAMPS_VOLEURS = array(Camp::REBELLION, Camp::PIRATES);
    const ILLUSTRATION_PALIER = 'evenement-palier';
    const ILLUSTRATION_VOL = 'evenement-vol-technologie';
    const ILLUSTRATION_SABOTAGE = 'evenement-sabotage-technologie';

    public static function palierRequis(string $type): int {
        return self::PALIERS_REQUIS[$type] ?? self::PALIER_DEPART;
    }

    public static function achete(Joueur $joueur): bool {
        return in_array($joueur->id_camp, self::CAMPS_ACHETEURS, true);
    }

    public static function vole(Joueur $joueur): bool {
        return in_array($joueur->id_camp, self::CAMPS_VOLEURS, true);
    }

    public static function seRechercheSur(Planete $planete, int $palier): bool {
        return $planete->nombre(Batiment::CENTRE_RECHERCHE) > 0 || ($palier < self::PALIER_DU_CENTRE && $planete->nombre(Batiment::ACADEMIE) > 0);
    }

    // The highest level whose plans can be stolen on a planet.
    public static function palierDe(Planete $planete): int {
        if($planete->gouverneur !== 0){
            return (new Joueur($planete->gouverneur))->palier;
        }
        if(in_array($planete->id_camp, self::CAMPS_ACHETEURS, true)){
            foreach(self::PALIERS_IA as $slot => $palier){
                if($planete->slot >= $slot){
                    return $palier;
                }
            }
        }
        return self::PALIER_DEPART;
    }

    public static function prixDuSuivant(Joueur $joueur): int {
        return self::PRIX_PALIERS[$joueur->palier + 1];
    }

    public static function acheter(Joueur $joueur, Planete $planete): ?string {
        if(!self::achete($joueur)){
            return 'Votre camp vole ses paliers avec un infiltrateur.';
        }
        if($joueur->palier >= self::PALIER_MAX){
            return 'Vous avez déjà le dernier palier.';
        }
        if($planete->gouverneur !== $joueur->id || !self::seRechercheSur($planete, $joueur->palier + 1)){
            return $joueur->palier + 1 < self::PALIER_DU_CENTRE ? 'Il faut une académie sur une de vos planètes.' : 'Il faut un centre de recherche sur une de vos planètes.';
        }
        if(Commande::enCours($joueur, Commande::PALIER) !== null){
            return Commande::DEJA_EN_COURS;
        }
        if(!$joueur->payer(self::prixDuSuivant($joueur))){
            return 'Crédits insuffisants.';
        }
        $palier = $joueur->palier + 1;
        Commande::lancer($joueur, $planete, Commande::PALIER, (string) $palier, 'palier '.$palier, $palier);
        return null;
    }

    public static function terminer(Joueur $joueur): void {
        self::monter($joueur);
        Tools::addInfo('Nouveau palier', 'Palier '.$joueur->palier.' acquis : '.self::debloques($joueur, $joueur->palier).'.', self::ILLUSTRATION_PALIER, $joueur->id_camp);
    }

    public static function monter(Joueur $joueur): void {
        MyPDO::getInstance()->query("UPDATE joueur SET palier=palier+1 WHERE id=? AND palier<?",$joueur->id,self::PALIER_MAX);
        $joueur->load($joueur->id);
    }

    public static function fixer(Joueur $joueur, int $palier): void {
        MyPDO::getInstance()->query("UPDATE joueur SET palier=? WHERE id=?",$palier,$joueur->id);
        $joueur->load($joueur->id);
    }

    public static function debloques(Joueur $joueur, int $palier): string {
        $noms = array();
        foreach(self::PALIERS_REQUIS as $type => $requis){
            if($requis === $palier && Vaisseau::estPermis($type, $joueur->id_camp)){
                $noms[] = Vaisseau::CATALOGUE[$type]['nom'];
            }
        }
        foreach(Batiment::CATALOGUE as $infos){
            if(($infos['palier'] ?? null) === $palier){
                $noms[] = $infos['nom'];
            }
        }
        foreach(Amelioration::PALIERS_REQUIS as $niveau => $requis){
            if($requis === $palier){
                $noms[] = 'Améliorations de niveau '.$niveau;
            }
        }
        return implode(', ', $noms);
    }

}
