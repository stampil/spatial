<?php

// What the player has paid for and receives after a short wait: recruits, research, station works, gear.
class Commande {

    const PERSO = 'perso';
    const HEROS = 'heros';
    const AMELIORATION = 'amelioration';
    const PALIER = 'palier';
    const MODULE = 'module';
    const REPARATION = 'reparation';
    const EQUIPEMENT = 'equipement';
    const GENRES = array(
        self::PERSO => array('nom' => 'Recrutement', 'lancement' => 'Recrutement lancé', 'icone' => 'recruter', 'secondes' => 40),
        self::HEROS => array('nom' => 'Recrutement', 'lancement' => 'Recrutement lancé', 'icone' => 'recruter', 'secondes' => 120),
        self::AMELIORATION => array('nom' => 'Recherche', 'lancement' => 'Recherche lancée', 'icone' => 'technologie', 'secondes' => 80),
        self::PALIER => array('nom' => 'Recherche', 'lancement' => 'Recherche lancée', 'icone' => 'technologie', 'secondes' => 60),
        self::MODULE => array('nom' => 'Installation', 'lancement' => 'Installation lancée', 'icone' => 'construire', 'secondes' => 120),
        self::REPARATION => array('nom' => 'Réparation', 'lancement' => 'Réparation lancée', 'icone' => 'reparer', 'secondes' => 80),
        self::EQUIPEMENT => array('nom' => 'Livraison', 'lancement' => 'Livraison lancée', 'icone' => 'credits', 'secondes' => 80),
    );
    const LIES_A_LA_PLANETE = array(self::PERSO, self::HEROS, self::MODULE, self::REPARATION);
    const DEJA_EN_COURS = 'Déjà en cours.';

    // Research takes longer level after level.
    public static function duree(Joueur $joueur, Planete $planete, string $genre, int $niveau = 1): int {
        $duree = $planete->dureeProduction(self::GENRES[$genre]['secondes'] * $niveau);
        return $joueur->enTuto() ? Tuto::accelerer($duree) : $duree;
    }

    public static function enCours(Joueur $joueur, string $genre, ?string $cle = null, ?Planete $planete = null): ?object {
        $query = "SELECT * FROM " . MyPDO::DB_FLAG . "commande WHERE id_joueur=? AND genre=?";
        $parametres = array($joueur->id, $genre);
        if($cle !== null){
            $query .= " AND cle=?";
            $parametres[] = $cle;
        }
        if($planete !== null){
            $query .= " AND id_planete=?";
            $parametres[] = $planete->id;
        }
        return MyPDO::getInstance()->query($query . " ORDER BY fin LIMIT 1",...$parametres)[0] ?? null;
    }

    public static function lancer(Joueur $joueur, Planete $planete, string $genre, string $cle, string $nom, int $niveau = 1): void {
        $duree = self::duree($joueur, $planete, $genre, $niveau);
        $query = "INSERT INTO " . MyPDO::DB_FLAG . "commande (id_joueur,id_planete,genre,cle,fin,duree) VALUES (?,?,?,?,?,?)";
        MyPDO::getInstance()->query($query,$joueur->id,$planete->id,$genre,$cle,Tools::nowPlus($duree),$duree);
        Tools::addMessage(self::GENRES[$genre]['lancement'].' : '.$nom.'.');
    }

    public static function resoudre(Joueur $joueur): void {
        $db = MyPDO::getInstance();
        foreach($db->query("SELECT * FROM " . MyPDO::DB_FLAG . "commande WHERE id_joueur=? AND fin<=? ORDER BY fin",$joueur->id,Tools::now()) as $ligne){
            $db->query("DELETE FROM " . MyPDO::DB_FLAG . "commande WHERE id=?",$ligne->id);
            if($db->lastRowCount === 1){
                self::livrer($joueur, new Planete((int) $ligne->id_planete), $ligne->genre, $ligne->cle);
            }
        }
    }

    private static function livrer(Joueur $joueur, Planete $planete, string $genre, string $cle): void {
        switch($genre){
            case self::PERSO:
                Perso::recruter($joueur, $planete, $cle);
                Tools::addMessage(Perso::ROLES[$cle]['nom'].' recruté sur '.$planete->nom.'.');
                break;
            case self::HEROS:
                Perso::recruterHeros($joueur, $planete, $cle);
                Tools::addMessage(Heros::CATALOGUE[$cle]['nom'].' vous rejoint sur '.$planete->nom.'.');
                break;
            case self::AMELIORATION:
                Amelioration::terminer($joueur, $cle);
                break;
            case self::PALIER:
                Technologie::terminer($joueur);
                break;
            case self::MODULE:
                Station::poserModule($joueur, $planete, $cle);
                break;
            case self::REPARATION:
                Station::terminerReparation($joueur, $planete, $cle);
                break;
            case self::EQUIPEMENT:
                MarcheNoir::livrer($joueur, $cle);
                break;
        }
    }

    // A lost planet takes the work still under way there; what was already finished waits for the player's return.
    public static function perdreCellesDe(Planete $planete): void {
        $marques = implode(',', array_fill(0, count(self::LIES_A_LA_PLANETE), '?'));
        $query = "DELETE FROM " . MyPDO::DB_FLAG . "commande WHERE id_planete=? AND fin>? AND genre IN ($marques)";
        MyPDO::getInstance()->query($query,$planete->id,Tools::now(),...self::LIES_A_LA_PLANETE);
    }

    public static function progression(object $commande, ?string $nom = null): string {
        $infos = self::GENRES[$commande->genre];
        return Vue::progression($nom ?? $infos['nom'], strtotime($commande->fin) - time(), (int) $commande->duree, $infos['icone']);
    }

}
