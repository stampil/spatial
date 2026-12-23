<?php

// Units broken up: by their owner for half their price, or lost one by one while the upkeep is past its ceiling.
class Demontage {

    const REMBOURSEMENT_POURCENT = 50;
    const PERCENT = 100;
    const PERTE_HEURES = 10;
    // They weigh next to nothing: losing them would not bring the upkeep down.
    const EPARGNES = array(Vaisseau::RECONNAISSANCE, Vaisseau::TRANSPORT_PERSO);
    // At rest, with nobody aboard and no repair under way.
    const SQL_VIDE = "arrivee IS NULL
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
            return 'Pas assez d\'unités au repos sur '.$planete->nom.'.';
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

    public static function appliquerLePlafond(Joueur $joueur): void {
        if(!Effectif::depasse($joueur)){
            if($joueur->surcharge_maj !== null){
                $joueur->daterLaSurcharge(null);
            }
            return;
        }
        if($joueur->surcharge_maj === null){
            $joueur->daterLaSurcharge(Tools::now());
            Tools::addMessage('Plafond d\'entretien dépassé : une unité démontée toutes les '.self::PERTE_HEURES.ESPACE_INSECABLE.'h.');
            return;
        }
        $secondesParPerte = self::PERTE_HEURES * Planete::SECONDS_PER_HOUR;
        $depuis = strtotime($joueur->surcharge_maj);
        $pertes = intdiv(time() - $depuis, $secondesParPerte);
        if($pertes < 1 || !$joueur->daterLaSurcharge(Tools::formatDate($depuis + $pertes * $secondesParPerte))){
            return;
        }
        for($i = 0; $i < $pertes && Effectif::depasse($joueur); $i++){
            self::perdreLaDerniere($joueur);
        }
        Flotte::dissoudreVides($joueur->id);
    }

    // The last unit built goes first.
    private static function perdreLaDerniere(Joueur $joueur): void {
        $marques = MyPDO::marques(self::EPARGNES);
        $query = "SELECT id, type, nom, id_planete FROM vaisseau WHERE id_joueur=? AND type NOT IN ($marques) AND " . self::SQL_VIDE . " ORDER BY id DESC LIMIT 1";
        $vaisseau = MyPDO::getInstance()->query($query,$joueur->id,...self::EPARGNES)[0] ?? null;
        if($vaisseau === null || !self::retirer((int) $vaisseau->id)){
            return;
        }
        $nom = $vaisseau->nom ?? Vaisseau::CATALOGUE[$vaisseau->type]['nom'];
        $texte = 'Plafond d\'entretien dépassé, démonté sur '.(new Planete((int) $vaisseau->id_planete))->nom.' : '.$nom.'.';
        Tools::addMessage($texte);
        Journal::ajouter($joueur->id, $texte);
    }

}
