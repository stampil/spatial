<?php

class Decouverte {

    public static function ajouter(int $joueurId, int $systemeId): bool {
        $query = "INSERT INTO " . MyPDO::DB_FLAG . "decouverte (id_joueur,id_systeme,creato) VALUES(?,?,now())";
        return MyPDO::getInstance()->query($query,$joueurId,$systemeId) !== MyPDO::QUERY_FAILED;
    }

    public static function premierDecouvreur(int $systemeId): int {
        $query = "SELECT id_joueur FROM " . MyPDO::DB_FLAG . "decouverte WHERE id_systeme=? ORDER BY creato, id_joueur LIMIT 1";
        return (int) MyPDO::getInstance()->query($query,$systemeId)[0]->id_joueur;
    }

    public static function existe(int $joueurId, int $systemeId): bool {
        $query = "SELECT id_systeme FROM " . MyPDO::DB_FLAG . "decouverte WHERE id_joueur=? AND id_systeme=?";
        return !empty(MyPDO::getInstance()->query($query,$joueurId,$systemeId));
    }

}
