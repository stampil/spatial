<?php

// What pirates do to a planet they do not hold: one kind at a time, some kinds open others.
class Corruption {

    const ENLEVEMENT = 'enlevement';
    const POT_DE_VIN = 'pot_de_vin';
    const PIRATERIE = 'piraterie';
    const MARCHE_NOIR = 'marche_noir';
    const ESCLAVAGE = 'esclavage';
    const INTIMIDATION = 'intimidation';
    const RACKET = 'racket';
    const MILICE = 'milice';
    const RANCON_PAR_SLOT = 40;
    const PART_PIRATERIE_POURCENT = 25;
    const PART_RACKET_POURCENT = 50;
    const ESCLAVES_PAR_PLANETE = 4;
    const PRIX_GUERISON = 300;
    const PAR_IA = 0;
    const GUERISON_IA_HEURES = 24;
    const GENRES_IA = array(self::PIRATERIE, self::INTIMIDATION, self::POT_DE_VIN);
    const ILLUSTRATION = 'evenement-corruption';
    const PERCENT = 100;
    const CATALOGUE = array(
        self::ENLEVEMENT => array('nom' => 'Enlèvement', 'prix' => 100, 'requiert' => null, 'part' => 0, 'effet' => 'Rançon selon la taille de la planète.'),
        self::POT_DE_VIN => array('nom' => 'Pot-de-vin', 'prix' => 250, 'requiert' => self::ENLEVEMENT, 'part' => 0, 'effet' => 'La garnison ne se renouvelle plus.'),
        self::PIRATERIE => array('nom' => 'Piraterie', 'prix' => 150, 'requiert' => null, 'part' => self::PART_PIRATERIE_POURCENT, 'effet' => self::PART_PIRATERIE_POURCENT.ESPACE_INSECABLE.'% du revenu de la planète.'),
        self::MARCHE_NOIR => array('nom' => 'Marché noir', 'prix' => 300, 'requiert' => self::PIRATERIE, 'part' => 0, 'effet' => 'Équipements interdits.'),
        self::ESCLAVAGE => array('nom' => 'Esclavage', 'prix' => 300, 'requiert' => self::PIRATERIE, 'part' => 0, 'effet' => '+'.self::ESCLAVES_PAR_PLANETE.' combattants à chaque débarquement.'),
        self::INTIMIDATION => array('nom' => 'Intimidation', 'prix' => 150, 'requiert' => null, 'part' => 0, 'effet' => 'Bonus de la planète coupé.'),
        self::RACKET => array('nom' => 'Racket', 'prix' => 300, 'requiert' => self::INTIMIDATION, 'part' => self::PART_RACKET_POURCENT, 'effet' => self::PART_RACKET_POURCENT.ESPACE_INSECABLE.'% du revenu de la planète.'),
        self::MILICE => array('nom' => 'Milice corrompue', 'prix' => 200, 'requiert' => null, 'part' => 0, 'effet' => 'Les habitants se battent pour le corrupteur.'),
    );

    public static function nom(string $genre): string {
        return self::CATALOGUE[$genre]['nom'];
    }

    // True for the planets free of a given kind, whose value comes from the constants above.
    public static function sqlSans(string $genre): string {
        return "(corruption IS NULL OR corruption<>'" . $genre . "')";
    }

    public static function corrompues(Joueur $joueur): array {
        return MyPDO::getInstance()->query("SELECT id, corruption FROM " . MyPDO::DB_FLAG . "planete WHERE corrupteur=? ORDER BY nom, id",$joueur->id);
    }

    public static function nombre(Joueur $joueur, string $genre): int {
        return count(array_filter(self::corrompues($joueur), fn($ligne) => $ligne->corruption === $genre));
    }

    // Once the player has corrupted a planet, only what this corruption opens is left to do there.
    public static function possibles(Joueur $joueur, Planete $planete): array {
        if($joueur->id_camp !== Camp::PIRATES || $joueur->enTuto() || $planete->id_camp === null || $planete->gouverneur === $joueur->id){
            return array();
        }
        if($planete->gouverneur !== 0 && (new Joueur($planete->gouverneur))->estProtege()){
            return array();
        }
        $possibles = array();
        foreach(self::CATALOGUE as $genre => $infos){
            if($planete->corrupteur !== $joueur->id || $infos['requiert'] === $planete->corruption){
                $possibles[] = $genre;
            }
        }
        return $possibles;
    }

    public static function estOuverte(Joueur $joueur, string $genre): bool {
        $requiert = self::CATALOGUE[$genre]['requiert'];
        return $requiert === null || self::nombre($joueur, $requiert) > 0;
    }

    public static function installer(Planete $planete, int $corrupteur, string $genre): void {
        MyPDO::getInstance()->query("UPDATE " . MyPDO::DB_FLAG . "planete SET corruption=?, corrupteur=?, corrompue_le=? WHERE id=?",$genre,$corrupteur,Tools::now(),$planete->id);
        $texte = $planete->nom.' : '.self::nom($genre).'. '.self::CATALOGUE[$genre]['effet'];
        if($planete->gouverneur !== 0){
            Tools::addInfoPour($planete->gouverneur, 'Planète corrompue', $texte, self::ILLUSTRATION, Camp::PIRATES);
        }
        if($planete->corrupteur !== null && $planete->corrupteur !== self::PAR_IA && $planete->corrupteur !== $corrupteur){
            Journal::ajouter($planete->corrupteur, 'Un autre corrupteur vous a évincé de '.$planete->nom.'.');
        }
    }

    public static function lever(Planete $planete): void {
        MyPDO::getInstance()->query("UPDATE " . MyPDO::DB_FLAG . "planete SET corruption=NULL, corrupteur=NULL, corrompue_le=NULL WHERE id=?",$planete->id);
        if($planete->corrupteur !== null && $planete->corrupteur !== self::PAR_IA){
            Journal::ajouter($planete->corrupteur, $planete->nom.' : '.self::nom($planete->corruption).' terminé.');
        }
    }

    public static function leverCellesDe(Joueur $joueur): void {
        MyPDO::getInstance()->query("UPDATE " . MyPDO::DB_FLAG . "planete SET corruption=NULL, corrupteur=NULL, corrompue_le=NULL WHERE corrupteur=?",$joueur->id);
    }

    public static function part(Planete $planete): int {
        if($planete->corruption === null){
            return 0;
        }
        return intdiv(max(0, $planete->revenuBrut()) * self::CATALOGUE[$planete->corruption]['part'], self::PERCENT);
    }

    public static function revenuDe(Joueur $joueur): int {
        $revenu = 0;
        foreach(self::corrompues($joueur) as $ligne){
            $revenu += self::part(new Planete((int) $ligne->id));
        }
        return $revenu;
    }

    // The camps played by the machine drive the corruption out by themselves after a while.
    public static function guerirLIa(): void {
        $query = "SELECT id FROM " . MyPDO::DB_FLAG . "planete WHERE gouverneur=0 AND corrompue_le<=?";
        foreach(MyPDO::getInstance()->query($query,Tools::formatDate(time() - dureeDuJeu(self::GUERISON_IA_HEURES * Planete::SECONDS_PER_HOUR))) as $ligne){
            self::lever(new Planete((int) $ligne->id));
        }
    }

}
