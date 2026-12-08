<?php

class Technologie {

    const PALIER_DEPART = 1;
    const PALIER_MAX = 3;
    const PRIX_PALIERS = array(2 => 1000, 3 => 2000);
    const PALIERS_REQUIS = array(Vaisseau::CAPITAL => 2, Vaisseau::RESTRICTOR => 3);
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

    public static function prixDuSuivant(Joueur $joueur): int {
        return self::PRIX_PALIERS[$joueur->palier + 1];
    }

    public static function acheter(Joueur $joueur, Planete $planete): ?string {
        if(!self::achete($joueur)){
            return 'Votre camp vole ses paliers avec un infiltrateur.';
        }
        if($planete->gouverneur !== $joueur->id || $planete->nombre(Batiment::ACADEMIE) < 1){
            return 'Il faut une académie sur une de vos planètes.';
        }
        if($joueur->palier >= self::PALIER_MAX){
            return 'Vous avez déjà le dernier palier.';
        }
        if(!$joueur->payer(self::prixDuSuivant($joueur))){
            return 'Crédits insuffisants.';
        }
        self::monter($joueur);
        Tools::addInfo('Nouveau palier', 'Palier '.$joueur->palier.' acquis : '.self::debloques($joueur->palier).'.', self::ILLUSTRATION_PALIER, $joueur->id_camp);
        return null;
    }

    public static function monter(Joueur $joueur): void {
        MyPDO::getInstance()->query("UPDATE " . MyPDO::DB_FLAG . "joueur SET palier=palier+1 WHERE id=? AND palier<?",$joueur->id,self::PALIER_MAX);
        $joueur->load($joueur->id);
    }

    public static function fixer(Joueur $joueur, int $palier): void {
        MyPDO::getInstance()->query("UPDATE " . MyPDO::DB_FLAG . "joueur SET palier=? WHERE id=?",$palier,$joueur->id);
        $joueur->load($joueur->id);
    }

    public static function debloques(int $palier): string {
        $noms = array();
        foreach(self::PALIERS_REQUIS as $type => $requis){
            if($requis === $palier){
                $noms[] = Vaisseau::CATALOGUE[$type]['nom'];
            }
        }
        return implode(', ', $noms);
    }

}
