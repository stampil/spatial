<?php

// Units broken up by their owner for half their price.
class Demontage {

    const REMBOURSEMENT_POURCENT = 50;
    const PERCENT = 100;
    // At rest, away from any battle, with nobody aboard and no repair under way.
    const SQL_VIDE = "arrivee IS NULL
        AND id_planete NOT IN (" . Affrontement::PLANETES_EN_COMBAT . ")
        AND id NOT IN (SELECT id_hote FROM vaisseau WHERE id_hote IS NOT NULL)
        AND id NOT IN (SELECT id_vaisseau FROM perso WHERE id_vaisseau IS NOT NULL)
        AND id NOT IN (SELECT id_vaisseau FROM production WHERE id_vaisseau IS NOT NULL)";

    public static function remboursement(Joueur $joueur, string $type): int {
        return intdiv($joueur->prixVaisseau($type) * self::REMBOURSEMENT_POURCENT, self::PERCENT);
    }

    public static function demonterPile(Joueur $joueur, Planete $planete, string $type, int $nombre): ?string {
        if(!isset(Vaisseau::CATALOGUE[$type])){
            return 'Type de vaisseau inconnu.';
        }
        if($nombre < 1){
            return 'Choisissez au moins une unité.';
        }
        if($type === Vaisseau::TRANSPORT_PERSO && Perso::placesLibres($joueur, $planete) < $nombre * Vaisseau::CAPACITE_TRANSPORT_PERSO){
            return 'Des persos sont à bord : faites-les d\'abord descendre.';
        }
        $query = "SELECT id FROM vaisseau
            WHERE id_joueur=? AND id_planete=? AND type=? AND id_flotte IS NULL AND id_hote IS NULL AND " . self::SQL_VIDE . "
            ORDER BY degats DESC, id DESC
            LIMIT " . $nombre;
        $lignes = MyPDO::getInstance()->query($query,$joueur->id,$planete->id,$type);
        if(count($lignes) < $nombre){
            return 'Pas assez d\'unités au repos sur '.$planete->nomComplet().'.';
        }
        $demontees = 0;
        foreach($lignes as $ligne){
            if(self::retirer((int) $ligne->id)){
                $demontees++;
            }
        }
        self::rembourser($joueur, $type, $demontees, $demontees.' × '.Vaisseau::CATALOGUE[$type]['nom']);
        return null;
    }

    public static function demonterNomme(Joueur $joueur, int $vaisseauId): ?string {
        $query = "SELECT id, type, nom FROM vaisseau WHERE id=? AND id_joueur=? AND id_flotte IS NULL AND " . self::SQL_VIDE;
        $vaisseau = MyPDO::getInstance()->query($query,$vaisseauId,$joueur->id)[0] ?? null;
        if($vaisseau === null || !self::retirer((int) $vaisseau->id)){
            return 'Ce vaisseau doit être au repos, vide, hors d\'une flotte et sans réparation en cours.';
        }
        self::rembourser($joueur, $vaisseau->type, 1, $vaisseau->nom);
        return null;
    }

    // Two pages can be served at once: only the one that deletes the unit counts it.
    private static function retirer(int $vaisseauId): bool {
        $db = MyPDO::getInstance();
        $db->query("DELETE FROM vaisseau WHERE id=? AND arrivee IS NULL",$vaisseauId);
        return $db->lastRowCount === 1;
    }

    private static function rembourser(Joueur $joueur, string $type, int $nombre, string $nom): void {
        $credits = $nombre * self::remboursement($joueur, $type);
        $joueur->crediter($credits);
        Tools::addMessage('Démonté : '.$nom.'. +'.$credits.ESPACE_INSECABLE.'cr.');
    }

}
