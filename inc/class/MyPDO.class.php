<?php

class MyPDO extends PDO {

    const QUERY_FAILED = -1;
    // Where PDOStatement::errorInfo() keeps the text of the error.
    const ERREUR_TEXTE = 2;
    const ERREUR_DOUBLON = 'Duplicate entry';
    const VERROU_OBTENU = 1;

    public static array $cache = array();
    public int $lastRowCount = 0;
    private static ?MyPDO $_instance = null;

    private function __construct() {
        $config = require __DIR__ . '/../config.php';
        $DB_HOST = $config['host'];
        $DB_PORT = $config['port'];
        $DB_NAME = $config['name'];
        $DB_USER = $config['user'];
        $DB_PASS = $config['pass'];

        $path = 'mysql:host=' . $DB_HOST . ';port=' . $DB_PORT . ';dbname=' . $DB_NAME;

        try{
            parent::__construct($path, $DB_USER, $DB_PASS);
        }
        catch(Exception $e){
            error_log($e->getMessage());
            exit('Erreur de connexion à la base de données.');
        }
        $this->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_SILENT);
        $this->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
        $this->query("SET NAMES 'utf8'");
    }

    public static function getInstance(): MyPDO {

        if (is_null(self::$_instance)) {
            self::$_instance = new MyPDO();
        }

        return self::$_instance;
    }

    // One question mark per value, for the "IN (?,?,?)" conditions.
    public static function marques(array $valeurs): string {
        return implode(',', array_fill(0, count($valeurs), '?'));
    }

    // For the queries that only ask "SELECT COUNT(*) AS nombre".
    public function compter(string $query, ...$args): int {
        return (int) $this->query($query, ...$args)[0]->nombre;
    }

    // The cache would answer a second request for the same lock without asking the server, or keep what was read before it.
    public function verrouiller(string $nom, int $secondes): bool {
        MyPDO::$cache = array();
        $ret = $this->query("SELECT GET_LOCK(?, ?) AS obtenu", $nom, $secondes);
        MyPDO::$cache = array();
        return $ret !== self::QUERY_FAILED && (int) $ret[0]->obtenu === self::VERROU_OBTENU;
    }

    public function liberer(string $nom): void {
        $this->query("SELECT RELEASE_LOCK(?)", $nom);
        MyPDO::$cache = array();
    }

    #[\ReturnTypeWillChange]
    public function query(string $query, ...$args) { //secured query with prepare and execute
        if (is_array($args[0] ?? null)) {
            $args = $args[0];
        }

        $cacheKey = $query . "::" . serialize($args);
        if (isset(MyPDO::$cache[$cacheKey])) {
            return MyPDO::$cache[$cacheKey];
        }

        $reponse = parent::prepare($query);
        $reponse->execute($args);
        $this->lastRowCount = $reponse->rowCount();
        $erreur = $reponse->errorInfo()[self::ERREUR_TEXTE];
        if ($erreur !== null) {
            if (!str_contains($erreur, self::ERREUR_DOUBLON)) {
                error_log($erreur . ' | ' . $query);
            }
            return self::QUERY_FAILED;
        }

        if ($reponse->columnCount() === 0) { // a write may make cached SELECT results stale
            MyPDO::$cache = array();
        }

        $ret = array();
        while ($o = $reponse->fetch()) {
            array_push($ret, $o);
        }
        $reponse->closeCursor();
        if (count($ret)) {
            MyPDO::$cache[$cacheKey] = $ret; // on cache que les requete qui retourne des resultat, insert update doit tjrs etre executé
        }
        return $ret;
    }

}

?>
