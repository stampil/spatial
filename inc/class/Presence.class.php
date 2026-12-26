<?php

// Who has a page of the game open right now.
class Presence {

    const DELAI_SECONDES = 20;

    public static function signaler(Joueur $joueur): void {
        $query = "INSERT INTO presence (id_joueur, vu) VALUES (?,?) ON DUPLICATE KEY UPDATE vu=VALUES(vu)";
        MyPDO::getInstance()->query($query,$joueur->id,Tools::now());
        MyPDO::getInstance()->query("UPDATE joueur SET perte_absence=0 WHERE id=? AND perte_absence=1",$joueur->id);
    }

    public static function estConnecte(int $idJoueur): bool {
        $query = "SELECT COUNT(*) AS nombre FROM presence WHERE id_joueur=? AND vu>=?";
        return MyPDO::getInstance()->compter($query,$idJoueur,Tools::formatDate(time() - self::DELAI_SECONDES)) > 0;
    }

}
