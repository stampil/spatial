<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of Tools
 *
 * @author sgourmand
 */
class Tools {

    public static function crypte(string $clair): string{
        return password_hash($clair, PASSWORD_DEFAULT);
    }
    
    const DATE_FORMAT = 'Y-m-d H:i:s';
    const SECONDES_PAR_MINUTE = 60;
    const SECONDES_PAR_HEURE = 3600;

    public static function formatDate(int $timestamp): string{
        return date(self::DATE_FORMAT, $timestamp);
    }
    
    public static function now(): string{
        return self::formatDate(time());
    }
    
    public static function nowPlus(int $seconds): string{
        return self::formatDate(time() + $seconds);
    }

    // "12:34", for the waits announced before an order is given.
    public static function chrono(int $secondes): string{
        return gmdate('i:s', $secondes);
    }

    public static function chronoAvecHeures(int $secondes): string{
        return gmdate('H:i:s', $secondes);
    }

    public static function dureeLisible(int $secondes): string{
        $heures = intdiv($secondes, self::SECONDES_PAR_HEURE);
        $minutes = intdiv($secondes % self::SECONDES_PAR_HEURE, self::SECONDES_PAR_MINUTE);
        $reste = $secondes % self::SECONDES_PAR_MINUTE;
        $morceaux = array();
        if($heures > 0){
            $morceaux[] = $heures.ESPACE_INSECABLE.'h';
        }
        if($minutes > 0){
            $morceaux[] = $minutes.ESPACE_INSECABLE.'min';
        }
        if($reste > 0){
            $morceaux[] = $reste.ESPACE_INSECABLE.'s';
        }
        return implode(' ', $morceaux);
    }
    
    public static function addMessage(string $message, ?int $idPerso = null): void{
        $message = elider($message);
        $_SESSION[MESSAGES_KEY][] = $message;
        if(!empty($_SESSION[SESSION_JOUEUR])){
            Journal::ajouter((int) $_SESSION[SESSION_JOUEUR], $message, $idPerso);
        }
    }
    
    // The orders of a player who is not the one browsing go to his journal.
    public static function addMessagePour(int $idJoueur, string $message, ?int $idPerso = null): void{
        if((int) ($_SESSION[SESSION_JOUEUR] ?? 0) === $idJoueur){
            self::addMessage($message, $idPerso);
            return;
        }
        Journal::ajouter($idJoueur, $message, $idPerso);
    }

    public static function takeMessages(): array{
        $messages = $_SESSION[MESSAGES_KEY] ?? array();
        unset($_SESSION[MESSAGES_KEY]);
        return $messages;
    }
    
    public static function addRapport(array $rapport): void{
        array_walk_recursive($rapport, function (&$valeur) {
            if(is_string($valeur)){
                $valeur = elider($valeur);
            }
        });
        $_SESSION[RAPPORTS_KEY][] = $rapport;
    }
    
    public static function takeRapports(): array{
        $rapports = $_SESSION[RAPPORTS_KEY] ?? array();
        unset($_SESSION[RAPPORTS_KEY]);
        return $rapports;
    }
    
    public static function addInfo(string $titre, string $texte, ?string $illustration = null, ?int $idCamp = null, ?int $systemeANommer = null, ?int $idPlanete = null, ?int $idPerso = null): void{
        $titre = elider($titre);
        $texte = elider($texte);
        self::deposerInfo($titre, $texte, $illustration, $idCamp, $systemeANommer, $idPlanete, self::now());
        if(!empty($_SESSION[SESSION_JOUEUR])){
            Journal::ajouter((int) $_SESSION[SESSION_JOUEUR], $titre.' : '.$texte, $idPerso);
        }
    }

    private static function deposerInfo(string $titre, string $texte, ?string $illustration, ?int $idCamp, ?int $systemeANommer, ?int $idPlanete, string $creato): void{
        $_SESSION[INFOS_KEY][] = array(
            'titre' => $titre,
            'texte' => $texte,
            'illustration' => $illustration,
            'id_camp' => $idCamp,
            'id_planete' => $idPlanete,
            'creato' => $creato,
            'nommage' => $systemeANommer,
        );
    }

    // A player who is not the one browsing gets the notice at their next visit.
    public static function addInfoPour(int $idJoueur, string $titre, string $texte, ?string $illustration, ?int $idCamp, ?int $idPlanete = null): void{
        if((int) ($_SESSION[SESSION_JOUEUR] ?? 0) === $idJoueur){
            self::addInfo($titre, $texte, $illustration, $idCamp, null, $idPlanete);
            return;
        }
        $query = "INSERT INTO info_attente (id_joueur,titre,texte,illustration,id_camp,id_planete,creato) VALUES (?,?,?,?,?,?,?)";
        MyPDO::getInstance()->query($query,$idJoueur,elider($titre),elider($texte),$illustration,$idCamp,$idPlanete,self::now());
        Journal::ajouter($idJoueur, $titre.' : '.$texte);
    }

    public static function recupererInfosEnAttente(int $idJoueur): void{
        $db = MyPDO::getInstance();
        foreach($db->query("SELECT id, titre, texte, illustration, id_camp, id_planete, creato FROM info_attente WHERE id_joueur=? ORDER BY id",$idJoueur) as $ligne){
            $db->query("DELETE FROM info_attente WHERE id=?",$ligne->id);
            if($db->lastRowCount === 1){
                self::deposerInfo($ligne->titre, $ligne->texte, $ligne->illustration, $ligne->id_camp, null, $ligne->id_planete, $ligne->creato);
            }
        }
    }

    // Naming a system leaves the page: whatever follows that window waits for the next one.
    public static function takeInfos(): array{
        $infos = $_SESSION[INFOS_KEY] ?? array();
        unset($_SESSION[INFOS_KEY]);
        foreach($infos as $rang => $info){
            if($info['nommage'] !== null){
                $_SESSION[INFOS_KEY] = array_slice($infos, $rang + 1);
                return array_slice($infos, 0, $rang + 1);
            }
        }
        return $infos;
    }

    public static function isValidCsrfToken(mixed $token): bool{
        return is_string($token) && hash_equals($_SESSION[CSRF_KEY], $token);
    }

    // Data for the scripts of a page, safe inside a <script> tag.
    public static function jsonDePage(array $donnees): string{
        return json_encode($donnees, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);
    }

    public static function isFinCompteRebours(?string $quand): bool{
        return $quand === null || strtotime($quand) <= time();
    }

}
