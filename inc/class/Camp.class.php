<?php

class Camp {

    const PIRATES = 1;
    const EMPIRE = 2;
    const REBELLION = 3;
    const DISCRETS = array(self::PIRATES, self::REBELLION);
    const EMPIRE_REMISE_POURCENT = 20;
    const BONUS_INSCRIPTION = 250;
    const PERCENT = 100;
    const AVANTAGES = array(
        self::PIRATES => 'Détourne les ressources des planètes sans les conquérir. '.Bataille::PERCEE_POURCENT.ESPACE_INSECABLE.'% de ses dégâts dans l\'espace percent les boucliers.',
        self::EMPIRE => 'Unités à -'.self::EMPIRE_REMISE_POURCENT.ESPACE_INSECABLE.'%, toujours visible sur la carte. Chaque vaisseau capital lance '.Bataille::CHASSEURS_PAR_CAPITAL.' chasseurs par tour de combat.',
        self::REBELLION => 'Invisible sur la carte tant qu\'on ne l\'a pas découverte. Ses chasseurs et torpilleurs ont un bouclier.',
    );
    const VISUELS = array(self::PIRATES => 'pirates', self::EMPIRE => 'empire', self::REBELLION => 'rebellion');
    const SANS_CAMP_NOM = 'Neutre';
    const SANS_CAMP_COULEUR = '#79747E';

    private MyPDO $bdd;
    public int $id;
    public string $nom;
    public string $histoire;
    public bool $jouable;
    public string $couleur;

    // Players of a same faction are allies, except the pirates who prey on each other too.
    public static function sontAllies(?int $idCamp, int $idAutreCamp): bool {
        return $idCamp === $idAutreCamp && $idCamp !== self::PIRATES;
    }

    public static function liste(): array {
        $query = "SELECT *
                FROM camp ";
        $ret = MyPDO::getInstance()->query($query);
        return $ret;
    }

    public static function listeJouables(): array {
        $query = "SELECT *
                FROM camp
                WHERE jouable=1 ";
        $ret = MyPDO::getInstance()->query($query);
        return $ret;
    }

    public static function moinsPeuple(): ?int {
        $comptes = array();
        foreach(self::listeJouables() as $ligne){
            $comptes[(int) $ligne->id] = 0;
        }
        foreach(MyPDO::getInstance()->query("SELECT id_camp, COUNT(*) AS nombre FROM joueur GROUP BY id_camp") as $ligne){
            if(isset($comptes[(int) $ligne->id_camp])){
                $comptes[(int) $ligne->id_camp] = (int) $ligne->nombre;
            }
        }
        $moinsPeuples = array_keys($comptes, min($comptes), true);
        if(count($moinsPeuples) !== 1){
            return null;
        }
        return $moinsPeuples[0];
    }

    public static function estJouable(int $id): bool {
        foreach(self::listeJouables() as $ligne){
            if((int) $ligne->id === $id){
                return true;
            }
        }
        return false;
    }

    /**
     * __construct
     * @param int $id
     * @throws UnexpectedValueException
     */
    public function __construct(int $id) {
        $this->bdd = MyPDO::getInstance();
        $this->load($id);
    }

    private function load(int $id): void {
        $query = "SELECT *
                FROM camp
                WHERE id=? ";
        $ret = $this->bdd->query($query, $id);
        if(empty($ret)){
            throw new UnexpectedValueException("Ce camp n'existe pas");
        }

        $ligne = $ret[0];
        $this->id = $ligne->id;
        $this->nom = $ligne->nom;
        $this->histoire = $ligne->histoire;
        $this->jouable = (bool) $ligne->jouable;
        $this->couleur = $ligne->couleur;
    }

    public static function couleurDe(?int $idCamp): string {
        return $idCamp === null ? self::SANS_CAMP_COULEUR : (new Camp($idCamp))->couleur;
    }

    public static function nomDe(?int $idCamp): string {
        return $idCamp === null ? self::SANS_CAMP_NOM : (new Camp($idCamp))->nom;
    }

    public static function libelle(?int $id_camp): string {
        $nom = self::SANS_CAMP_NOM;
        $couleur = self::SANS_CAMP_COULEUR;
        if($id_camp !== null){
            $camp = new Camp($id_camp);
            $nom = $camp->nom;
            $couleur = $camp->couleur;
        }
        return '<span class="md3-camp-dot" style="background-color:'.htmlspecialchars($couleur).'"></span> '.htmlspecialchars($nom);
    }

    public function avantage(): string {
        return self::AVANTAGES[$this->id];
    }

    public function adversaires(): array {
        $query = "SELECT *
                FROM camp
                WHERE id<>? ";
        $ret = $this->bdd->query($query, $this->id);
        return $ret;
    }

}
