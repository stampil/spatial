<?php

class Journal {

    const LONGUEUR_MAX = 500;
    const PAR_PAGE = 100;

    public static function ajouter(int $joueurId, string $message): void {
        $query = "INSERT INTO " . MyPDO::DB_FLAG . "journal (id_joueur,message,creato) VALUES (?,?,?)";
        MyPDO::getInstance()->query($query,$joueurId,mb_substr(elider($message), 0, self::LONGUEUR_MAX),Tools::now());
    }

    public static function depuisHier(int $joueurId): array {
        $query = "SELECT message, creato FROM " . MyPDO::DB_FLAG . "journal WHERE id_joueur=? AND creato>=? ORDER BY id DESC";
        return MyPDO::getInstance()->query($query,$joueurId,Tools::formatDate(strtotime('yesterday')));
    }

    public static function page(int $joueurId, int $numero): array {
        $query = "SELECT message, creato FROM " . MyPDO::DB_FLAG . "journal WHERE id_joueur=? ORDER BY id DESC LIMIT " . (self::PAR_PAGE + 1) . " OFFSET " . (($numero - 1) * self::PAR_PAGE);
        $evenements = MyPDO::getInstance()->query($query,$joueurId);
        $suite = count($evenements) > self::PAR_PAGE;
        return array('evenements' => array_slice($evenements, 0, self::PAR_PAGE), 'suite' => $suite);
    }

}
