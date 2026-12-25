<?php

class Decouverte {

    public static function ajouter(int $joueurId, int $systemeId): bool {
        $query = "INSERT INTO decouverte (id_joueur,id_systeme,creato) VALUES(?,?,now())";
        return MyPDO::getInstance()->query($query,$joueurId,$systemeId) !== MyPDO::QUERY_FAILED;
    }

    // The machines chart systems too, but leave their names to the players.
    public static function premierDecouvreur(int $systemeId): ?int {
        $query = "SELECT d.id_joueur FROM decouverte d JOIN joueur j ON j.id=d.id_joueur WHERE d.id_systeme=? AND j.ia=0 ORDER BY d.creato, d.id_joueur LIMIT 1";
        $lignes = MyPDO::getInstance()->query($query,$systemeId);
        return count($lignes) === 0 ? null : (int) $lignes[0]->id_joueur;
    }

    public static function systemeDeDepart(int $joueurId): int {
        $query = "SELECT id_systeme FROM decouverte WHERE id_joueur=? ORDER BY creato, id_systeme LIMIT 1";
        return (int) MyPDO::getInstance()->query($query,$joueurId)[0]->id_systeme;
    }

    public static function existe(int $joueurId, int $systemeId): bool {
        $query = "SELECT id_systeme FROM decouverte WHERE id_joueur=? AND id_systeme=?";
        return !empty(MyPDO::getInstance()->query($query,$joueurId,$systemeId));
    }

}
