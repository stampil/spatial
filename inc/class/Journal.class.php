<?php

class Journal {

    const LONGUEUR_MAX = 500;
    const PAR_PAGE = 100;

    // The perso is the one who acts or reports, if any.
    public static function ajouter(int $joueurId, string $message, ?int $idPerso = null): void {
        $query = "INSERT INTO journal (id_joueur,id_perso,message,creato) VALUES (?,?,?,?)";
        MyPDO::getInstance()->query($query,$joueurId,$idPerso,mb_substr(elider($message), 0, self::LONGUEUR_MAX),Tools::now());
    }

    // A traitor may have left the game with his new master.
    public static function dernierCompteRendu(int $joueurId): ?object {
        $query = "SELECT j.id_perso, j.message, j.creato FROM journal j JOIN perso p ON p.id=j.id_perso WHERE j.id_joueur=? ORDER BY j.id DESC LIMIT 1";
        return MyPDO::getInstance()->query($query,$joueurId)[0] ?? null;
    }

    public static function depuisHier(int $joueurId): array {
        $query = "SELECT message, creato FROM journal WHERE id_joueur=? AND creato>=? ORDER BY id DESC";
        return MyPDO::getInstance()->query($query,$joueurId,Tools::formatDate(strtotime('yesterday')));
    }

    public static function page(int $joueurId, int $numero): array {
        $query = "SELECT message, creato FROM journal WHERE id_joueur=? ORDER BY id DESC LIMIT " . (self::PAR_PAGE + 1) . " OFFSET " . (($numero - 1) * self::PAR_PAGE);
        $evenements = MyPDO::getInstance()->query($query,$joueurId);
        $suite = count($evenements) > self::PAR_PAGE;
        return array('evenements' => array_slice($evenements, 0, self::PAR_PAGE), 'suite' => $suite);
    }

}
