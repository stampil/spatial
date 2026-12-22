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
    
    public static function addMessage(string $message): void{
        $message = elider($message);
        $_SESSION[MESSAGES_KEY][] = $message;
        if(!empty($_SESSION['Sid'])){
            Journal::ajouter((int) $_SESSION['Sid'], $message);
        }
    }
    
    // The orders of a player who is not the one browsing go to his journal.
    public static function addMessagePour(int $idJoueur, string $message): void{
        if((int) ($_SESSION['Sid'] ?? 0) === $idJoueur){
            self::addMessage($message);
            return;
        }
        Journal::ajouter($idJoueur, $message);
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
    
    public static function addInfo(string $titre, string $texte, ?string $illustration = null, ?int $idCamp = null, ?int $systemeANommer = null): void{
        $titre = elider($titre);
        $texte = elider($texte);
        $_SESSION[INFOS_KEY][] = array('titre' => $titre, 'texte' => $texte, 'illustration' => $illustration, 'id_camp' => $idCamp, 'nommage' => $systemeANommer);
        if(!empty($_SESSION['Sid'])){
            Journal::ajouter((int) $_SESSION['Sid'], $titre.' : '.$texte);
        }
    }

    // A player who is not the one browsing gets the notice at their next visit.
    public static function addInfoPour(int $idJoueur, string $titre, string $texte, ?string $illustration, ?int $idCamp): void{
        if((int) ($_SESSION['Sid'] ?? 0) === $idJoueur){
            self::addInfo($titre, $texte, $illustration, $idCamp);
            return;
        }
        $query = "INSERT INTO info_attente (id_joueur,titre,texte,illustration,id_camp,creato) VALUES (?,?,?,?,?,?)";
        MyPDO::getInstance()->query($query,$idJoueur,elider($titre),elider($texte),$illustration,$idCamp,self::now());
        Journal::ajouter($idJoueur, $titre.' : '.$texte);
    }

    public static function recupererInfosEnAttente(int $idJoueur): void{
        $db = MyPDO::getInstance();
        foreach($db->query("SELECT id, titre, texte, illustration, id_camp FROM info_attente WHERE id_joueur=? ORDER BY id",$idJoueur) as $ligne){
            $db->query("DELETE FROM info_attente WHERE id=?",$ligne->id);
            if($db->lastRowCount === 1){
                $_SESSION[INFOS_KEY][] = array('titre' => $ligne->titre, 'texte' => $ligne->texte, 'illustration' => $ligne->illustration, 'id_camp' => $ligne->id_camp === null ? null : (int) $ligne->id_camp);
            }
        }
    }

    public static function takeInfos(): array{
        $infos = $_SESSION[INFOS_KEY] ?? array();
        unset($_SESSION[INFOS_KEY]);
        return $infos;
    }

    public static function isValidCsrfToken(mixed $token): bool{
        return is_string($token) && hash_equals($_SESSION[CSRF_KEY], $token);
    }
    
    public static function show_error_html(string $err): void{
        
    ?>
        <div class="md3-alert md3-alert--error" role="alert"><strong>Attention :</strong> <?=htmlspecialchars($err)?></div>
<?php
    }
    
    public static function show_info_html(string $message): void{
    ?>
        <div class="md3-alert md3-alert--info" role="status"><?=htmlspecialchars($message)?></div>
<?php
    }
    
    public static function isFinCompteRebours(?string $quand): bool{
        if($quand === null){
            return true;
        }
        $now = new DateTime('NOW');
        $fin = new DateTime($quand);
        
        $timout = $fin->getTimestamp() - $now->getTimestamp();
        
        return $timout<=0;
        
        
    }
    
    
}
