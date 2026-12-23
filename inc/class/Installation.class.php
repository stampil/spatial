<?php

class Installation {

    const SQL_FILE = 'database/installation.sql';
    const TABLES_A_VIDER = array('joueur', 'jeton_connexion', 'perso', 'planete', 'systeme', 'production', 'vaisseau', 'flotte', 'decouverte', 'journal', 'menace', 'analyse_planete', 'construction', 'info_attente', 'trajet_ia', 'route', 'amelioration', 'tir_ultime', 'victoire', 'mission_reussie', 'don', 'commande', 'quartier_rebelle', 'quartier_trouve');
    const MIGRATIONS_DIR = 'database/migrations';
    const LOCK_NAME = 'spatial_installation';
    const LOCK_TIMEOUT_SECONDS = 30;
    const LOCK_OBTAINED = 1;

    public static function verifier(): void {
        if(self::estInstallee() && count(self::enAttente()) === 0){
            return;
        }
        $bdd = MyPDO::getInstance();
        self::verrouiller();
        $nouvelle = !self::estInstallee();
        if($nouvelle){
            if(self::existe('joueur')){
                exit("La base est incomplète : importer database/migration_revival.sql, ou supprimer ses tables pour une nouvelle installation.");
            }
            self::executer(self::SQL_FILE);
        }
        foreach(self::enAttente() as $version){
            self::executer(self::MIGRATIONS_DIR . '/' . $version . '.sql');
            $bdd->query("INSERT INTO schema_migrations (version) VALUES (?)", $version);
        }
        if($nouvelle){
            Univers::peupler();
        }
        $bdd->query("SELECT RELEASE_LOCK(?)", self::LOCK_NAME);
    }

    public static function reinitialiser(): void {
        $bdd = MyPDO::getInstance();
        self::verrouiller();
        $dernierJoueur = (int) $bdd->query("SELECT MAX(id) AS id FROM joueur")[0]->id;
        foreach(self::TABLES_A_VIDER as $table){
            if($bdd->query("TRUNCATE TABLE " . $table) === MyPDO::QUERY_FAILED){
                exit("La réinitialisation a échoué en vidant la table " . $table . " : voir le journal d'erreurs du serveur.");
            }
        }
        // A player still logged in would enter the account of a newcomer given the same id.
        $bdd->query("ALTER TABLE joueur AUTO_INCREMENT = " . ($dernierJoueur + 1));
        Univers::peupler();
        $bdd->query("SELECT RELEASE_LOCK(?)", self::LOCK_NAME);
    }

    private static function verrouiller(): void {
        $ret = MyPDO::getInstance()->query("SELECT GET_LOCK(?, ?) AS obtenu", self::LOCK_NAME, self::LOCK_TIMEOUT_SECONDS);
        if($ret === MyPDO::QUERY_FAILED || (int) $ret[0]->obtenu !== self::LOCK_OBTAINED){
            exit("Installation de la base en cours, réessayez dans un instant.");
        }
    }

    private static function existe(string $table): bool {
        return !empty(MyPDO::getInstance()->query("SHOW TABLES LIKE ?", $table));
    }

    private static function estInstallee(): bool {
        $ret = MyPDO::getInstance()->query("SELECT id FROM camp LIMIT 1");
        return $ret !== MyPDO::QUERY_FAILED && !empty($ret);
    }

    private static function enAttente(): array {
        $appliquees = array();
        $ret = MyPDO::getInstance()->query("SELECT version FROM schema_migrations");
        if($ret === MyPDO::QUERY_FAILED){
            MyPDO::getInstance()->query("CREATE TABLE IF NOT EXISTS schema_migrations (version varchar(64) NOT NULL, PRIMARY KEY (version)) ENGINE=InnoDB DEFAULT CHARSET=utf8");
        }
        else{
            foreach($ret as $ligne){
                array_push($appliquees, $ligne->version);
            }
        }
        $enAttente = array();
        foreach(glob(self::MIGRATIONS_DIR . '/*.sql') as $fichier){
            $version = basename($fichier, '.sql');
            // A failed upload can leave an empty file: applied, it would be recorded without having changed anything.
            if(filesize($fichier) > 0 && !in_array($version, $appliquees, true)){
                array_push($enAttente, $version);
            }
        }
        sort($enAttente);
        return $enAttente;
    }

    private static function executer(string $fichier): void {
        foreach(preg_split('/;\s*\n/', file_get_contents($fichier)) as $statement){
            if(trim($statement) === ''){
                continue;
            }
            if(MyPDO::getInstance()->query($statement) === MyPDO::QUERY_FAILED){
                exit("L'installation de la base a échoué sur " . $fichier . " : voir le journal d'erreurs du serveur.");
            }
        }
    }

}
