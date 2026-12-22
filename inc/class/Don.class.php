<?php

class Don {

    // The ceiling is on what one player receives: spare accounts cannot pile up their credits on a single one.
    const PLAFOND = 1000;
    const PERIODE_SECONDES = 86400;

    public static function restant(Joueur $receveur): int {
        $query = "SELECT COALESCE(SUM(montant),0) AS total FROM " . MyPDO::DB_FLAG . "don WHERE id_receveur=? AND creato>?";
        $total = (int) MyPDO::getInstance()->query($query,$receveur->id,Tools::formatDate(time() - self::PERIODE_SECONDES))[0]->total;
        return self::PLAFOND - $total;
    }

    public static function raisonDeRefus(Joueur $donneur, Joueur $receveur): ?string {
        if($donneur->id === $receveur->id || !Camp::sontAllies($donneur->id_camp, $receveur->id_camp)){
            return 'Ce joueur n\'est pas votre allié.';
        }
        if($donneur->enTuto() || $receveur->enTuto()){
            return 'Le tutoriel n\'est pas terminé.';
        }
        return self::restant($receveur) === 0 ? $receveur->nom.' a déjà reçu '.self::PLAFOND.' crédits en 24 h.' : null;
    }

    // The ceiling is checked by the write itself: two sessions sending at once cannot go over it.
    private static function noter(Joueur $donneur, Joueur $receveur, int $montant): bool {
        $db = MyPDO::getInstance();
        $query = "INSERT INTO " . MyPDO::DB_FLAG . "don (id_joueur,id_receveur,montant,creato) SELECT id,?,?,? FROM " . MyPDO::DB_FLAG . "joueur WHERE id=? AND (SELECT COALESCE(SUM(montant),0) FROM " . MyPDO::DB_FLAG . "don WHERE id_receveur=? AND creato>?)<=?";
        $db->query($query,$receveur->id,$montant,Tools::now(),$donneur->id,$receveur->id,Tools::formatDate(time() - self::PERIODE_SECONDES),self::PLAFOND - $montant);
        return $db->lastRowCount === 1;
    }

    public static function envoyer(Joueur $donneur, Joueur $receveur, int $montant): ?string {
        $raison = self::raisonDeRefus($donneur, $receveur);
        if($raison !== null){
            return $raison;
        }
        if($montant < 1){
            return 'Montant invalide.';
        }
        if(!$donneur->payer($montant)){
            return 'Crédits insuffisants.';
        }
        if(!self::noter($donneur, $receveur, $montant)){
            $donneur->crediter($montant);
            return $receveur->nom.' ne peut plus recevoir que '.self::restant($receveur).' crédits.';
        }
        $receveur->crediter($montant);
        Tools::addInfoPour($receveur->id, 'Crédits reçus', $donneur->nom.' vous envoie '.$montant.' crédits.', null, $donneur->id_camp);
        Tools::addMessage($montant.' crédits envoyés à '.$receveur->nom.'.');
        return null;
    }

}
