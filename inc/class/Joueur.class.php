<?php

class Joueur {

    const SECONDES_PAR_MINUTE = 60;
    const MINUTES_PAR_HEURE = 60;

    private MyPDO $bdd;
    private string $mdp;
    
    public string $creato;
    public string $lastco;
    public int $id;
    public string $nom;
    public int $credits;
    public ?string $credits_maj;
    public int $credits_reste;
    public int $etape_tuto;
    public int $id_camp;
    public ?int $id_systeme_voisin;
    public ?string $fin_tuto;
    public ?string $raid_maj;
    public bool $aide_icones_masquee;
    public int $tuto_explication_lue;
    public int $palier;
    public string $ordre_posture;
    public string $ordre_cible;
    public int $ordre_retraite;
    public string $ordre_sol_posture;
    public string $ordre_sol_cible;
    public int $ordre_sol_repli;
    public ?int $tuto_agent;

    public string $IPs;
    
    const TUTO_END_STEP = 25;
    const JETON_OCTETS = 32;
    const VISIBILITE_APRES_TUTO_SECONDES = 7 * 24 * 3600;
    const PROTECTION_APRES_TUTO_SECONDES = 24 * 3600;
    const PROTEGE = 'Ce joueur est encore sous protection.';
    const TABLES_DU_JOUEUR = array('perso', 'vaisseau', 'flotte', 'production', 'construction', 'decouverte', 'journal', 'menace', 'analyse_planete', 'info_attente', 'amelioration', 'mission_reussie', 'commande');
    const MESSAGE_REPARTI_SEUL = "Compte réinitialisé : le tutoriel recommence.";

    private static int $credits_depart = 500;
    private static ?Joueur $observateur = null;
    

    
    public static function inscrire(array $infos): ?Joueur{
        $query = "INSERT INTO " . MyPDO::DB_FLAG . "joueur (nom,IPs,mdp,credits,id_camp,creato,lastco) VALUES(?,?,?,?,?,now(),now()) ";
        $ret = MyPDO::getInstance()->query($query,$infos['nom'],giveIP(), $infos['mdp'],self::$credits_depart,$infos['id_camp']);
        if($ret === MyPDO::QUERY_FAILED){
            return null;
        }
        // pour chaque joueur crée on crée un systeme qui sera celui de départ ( id_joueur = id_systeme départ)
        $id_joueur =  MyPDO::getInstance()->lastInsertId();
        $joueur = new Joueur($id_joueur);
        self::demarrer($joueur);

        return $joueur;
    }

    private static function demarrer(Joueur $joueur): void{
        $id_systeme = Systeme::create();
        $systeme = new Systeme($id_systeme);
        $id_perso = Perso::create($joueur);
        $perso = new Perso($id_perso);
        Planete::fillSysteme($perso,$systeme);
        Decouverte::ajouter($joueur->id, $id_systeme);
        Univers::creerVoisin($joueur, $systeme);
    }

    public function repartirSeul(): string{
        foreach(Planete::listeGouvernees($this->id) as $ligne){
            (new Planete($ligne->id))->redevenirNeutre();
        }
        Corruption::leverCellesDe($this);
        Perso::abandonnerLesTraques($this);
        foreach(self::TABLES_DU_JOUEUR as $table){
            $this->bdd->query("DELETE FROM " . MyPDO::DB_FLAG . $table . " WHERE id_joueur=?",$this->id);
        }
        self::remettreAuDepart($this->id);
        return self::MESSAGE_REPARTI_SEUL;
    }

    private static function remettreAuDepart(int $id): void{
        MyPDO::getInstance()->query("UPDATE " . MyPDO::DB_FLAG . "joueur SET credits=?, etape_tuto=0, id_systeme_voisin=NULL, fin_tuto=NULL, raid_maj=NULL, credits_maj=NULL, credits_reste=0, tuto_explication_lue=0, tuto_aneantie=0, palier=?, tuto_agent=NULL WHERE id=?",self::$credits_depart,Technologie::PALIER_DEPART,$id);
        self::demarrer(new Joueur($id));
    }

    
   
    
    public static function connecter(array $infos): ?object{
        $query = "select * from " . MyPDO::DB_FLAG . "joueur where nom=? ";
        $ret = MyPDO::getInstance()->query($query,$infos['nom']);
        if(empty($ret) || $ret === MyPDO::QUERY_FAILED || !password_verify($infos['mdp'], $ret[0]->mdp)){
            return null;
        }
        return $ret[0];
    }
        
    public function creerJeton(): string{
        $jeton = bin2hex(random_bytes(self::JETON_OCTETS));
        $query = "INSERT INTO " . MyPDO::DB_FLAG . "jeton_connexion (empreinte,id_joueur,creato) VALUES (?,?,?)";
        $this->bdd->query($query,hash('sha256', $jeton),$this->id,Tools::now());
        return $jeton;
    }

    public static function connecterParJeton(string $jeton): ?object{
        $query = "SELECT j.* FROM " . MyPDO::DB_FLAG . "jeton_connexion t JOIN " . MyPDO::DB_FLAG . "joueur j ON j.id=t.id_joueur WHERE t.empreinte=?";
        $ret = MyPDO::getInstance()->query($query,hash('sha256', $jeton));
        return $ret[0] ?? null;
    }

    public static function liste(): array{
        $query = "SELECT *
                FROM " . MyPDO::DB_FLAG . "joueur ";
        $ret = MyPDO::getInstance()->query($query);
        return $ret;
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

    public function load(int $id): void {
        $query = "SELECT *
                FROM " . MyPDO::DB_FLAG . "joueur
                WHERE id=? ";
        $ret = $this->bdd->query($query, $id);
        if(empty($ret)){
            throw new UnexpectedValueException("Ce joueur n'existe pas");
        }
        
        $this->id = $ret[0]->id;
        $this->nom = $ret[0]->nom;
        $this->IPs = $ret[0]->IPs;

        $this->credits = $ret[0]->credits;
        $this->credits_maj = $ret[0]->credits_maj;
        $this->credits_reste = $ret[0]->credits_reste;
        $this->mdp = $ret[0]->mdp;
        $this->etape_tuto= $ret[0]->etape_tuto;
        $this->id_camp = $ret[0]->id_camp;
        $this->id_systeme_voisin = $ret[0]->id_systeme_voisin;
        $this->fin_tuto = $ret[0]->fin_tuto;
        $this->raid_maj = $ret[0]->raid_maj;
        $this->aide_icones_masquee = (bool) $ret[0]->aide_icones_masquee;
        $this->tuto_explication_lue = (int) $ret[0]->tuto_explication_lue;
        $this->palier = (int) $ret[0]->palier;
        $this->ordre_posture = $ret[0]->ordre_posture;
        $this->ordre_cible = $ret[0]->ordre_cible;
        $this->ordre_retraite = (int) $ret[0]->ordre_retraite;
        $this->ordre_sol_posture = $ret[0]->ordre_sol_posture;
        $this->ordre_sol_cible = $ret[0]->ordre_sol_cible;
        $this->ordre_sol_repli = (int) $ret[0]->ordre_sol_repli;
        $this->tuto_agent = $ret[0]->tuto_agent === null ? null : (int) $ret[0]->tuto_agent;
        $this->creato = $ret[0]->creato;
        $this->lastco = $ret[0]->lastco;

    }
    
        public function save(): void {     
        $query ="UPDATE " . MyPDO::DB_FLAG . "joueur 
            set
            nom = ?,
            IPs = ?,
            mdp =?,
            etape_tuto = ?,
            lastco = ?
            WHERE id =?";
        $ret = $this->bdd->query($query,          
                $this->nom,
                $this->IPs,
                $this->mdp,
                $this->etape_tuto,
                $this->lastco,
                $this->id
                );
    }
    

    public function revenuNet(): int {
        return $this->revenuDetaille()['net'];
    }

    public function revenuDetaille(): array {
        $detail = array('base' => 0, 'fermes' => 0, 'maintenance' => 0, 'blocus' => 0, 'vol' => 0, 'contrebande' => Perso::contrebandeDe($this), 'routes' => Route::revenuDe($this), 'corruption' => Corruption::revenuDe($this), 'bonus' => 0);
        foreach(Planete::listeGouvernees($this->id) as $ligne){
            $planete = new Planete($ligne->id);
            $fermes = $planete->revenuDesFermes();
            $maintenance = $planete->maintenance();
            $detail['base'] += $planete->revenuDeBase();
            $detail['fermes'] += $fermes;
            $detail['maintenance'] += $maintenance;
            $detail['blocus'] += $planete->revenuBloque($planete->revenuBrut());
            $detail['vol'] += $planete->revenuDetourne();
        }
        $revenu = $detail['base'] + $detail['fermes'] + $detail['contrebande'] + $detail['routes'] + $detail['corruption'] - $detail['maintenance'] - $detail['blocus'] - $detail['vol'];
        if($revenu > 0 && $this->aBonus(Bonus::MARCHE)){
            $detail['bonus'] = intdiv($revenu * Bonus::valeur(Bonus::MARCHE), Bonus::PERCENT);
        }
        $detail['net'] = $revenu + $detail['bonus'];
        return $detail;
    }

    public function aBonus(string $bonus): bool {
        $query = "SELECT id FROM " . MyPDO::DB_FLAG . "planete WHERE gouverneur=? AND bonus=? AND " . Corruption::sqlSans(Corruption::INTIMIDATION) . " LIMIT 1";
        return !empty($this->bdd->query($query,$this->id,$bonus));
    }

    public function payer(int $montant): bool {
        $query = "UPDATE " . MyPDO::DB_FLAG . "joueur SET credits=credits-? WHERE id=? AND credits>=?";
        $this->bdd->query($query,$montant,$this->id,$montant);
        if($this->bdd->lastRowCount !== 1){
            return false;
        }
        $this->credits -= $montant;
        return true;
    }

    public function crediter(int $montant): void {
        $query = "UPDATE " . MyPDO::DB_FLAG . "joueur SET credits=credits+? WHERE id=?";
        $this->bdd->query($query,$montant,$this->id);
        $this->credits += $montant;
    }

    public function updateCredits(): void {
        if($this->credits_maj === null){
            $query = "UPDATE " . MyPDO::DB_FLAG . "joueur SET credits_maj=? WHERE id=? AND credits_maj IS NULL";
            $maintenant = Tools::now();
            $this->bdd->query($query,$maintenant,$this->id);
            $this->credits_maj = $maintenant;
            return;
        }
        $depuis = strtotime($this->credits_maj);
        $minutes = intdiv(time() - $depuis, self::SECONDES_PAR_MINUTE);
        if($minutes < 1){
            return;
        }
        $total = $minutes * $this->revenuNet() + $this->credits_reste;
        $gain = intdiv($total, self::MINUTES_PAR_HEURE);
        $reste = $total - $gain * self::MINUTES_PAR_HEURE;
        $nouvelleMaj = Tools::formatDate($depuis + $minutes * self::SECONDES_PAR_MINUTE);
        $query = "UPDATE " . MyPDO::DB_FLAG . "joueur SET credits=GREATEST(credits+?,0), credits_reste=?, credits_maj=? WHERE id=? AND credits_maj=?";
        $this->bdd->query($query,$gain,$reste,$nouvelleMaj,$this->id,$this->credits_maj);
        if($this->bdd->lastRowCount === 1){
            $this->credits = max($this->credits + $gain, 0);
            $this->credits_reste = $reste;
            $this->credits_maj = $nouvelleMaj;
        }
    }

    public function secondesAvantCredits(): int {
        return self::SECONDES_PAR_MINUTE - (time() - strtotime($this->credits_maj)) % self::SECONDES_PAR_MINUTE;
    }

    public function resolveEvents(): void {
        Tools::recupererInfosEnAttente($this->id);
        Planete::regenererDefenses();
        Planete::terminerReparationsDefense($this);
        $this->updateCredits();
        Tuto::garantirCredits($this);
        if(!$this->enTuto()){
            foreach(Planete::listeGouvernees($this->id) as $ligne){
                (new Planete($ligne->id))->updateRevolte();
            }
        }
        Planete::resoudreConstructions($this);
        Station::terminerChantiers($this);
        Commande::resoudre($this);
        Vaisseau::resolveProduction($this);
        Vaisseau::resolveArrivees($this);
        Vaisseau::resoudreExpeditions($this);
        Analyse::ecouter($this);
        Ia::jouer();
        ArmeUltime::resoudre();
        foreach(Perso::liste($this) as $ligne){
            (new Perso($ligne->id))->resolve($this);
        }
        // The missions just resolved can end a step: the arrow must not point at them once more.
        $this->load($this->id);
        Tuto::avancer($this);
        Mission::avancer($this);
    }

    public static function observer(Joueur $joueur): void {
        self::$observateur = $joueur;
    }

    public static function observateur(): ?Joueur {
        return self::$observateur;
    }

    public function giveMainPerso(): Perso {
        $query = "SELECT id FROM " . MyPDO::DB_FLAG . "perso WHERE nom=? AND id_joueur=?";
        $ret = $this->bdd->query($query,          
                $this->nom,
                $this->id
        );
        return new Perso($ret[0]->id);
    
    }
    public function peutReinitialiser(): bool {
        return in_array(strtolower($this->nom), RESET_NOMS_AUTORISES, true);
    }

    public function enTuto(): bool {
        return $this->etape_tuto < self::TUTO_END_STEP;
    }

    public function estProtege(): bool {
        return $this->enTuto() || ($this->fin_tuto !== null && strtotime($this->fin_tuto) > time() - self::PROTECTION_APRES_TUTO_SECONDES);
    }

    // The protection works both ways: whoever enjoys it cannot strike another player either.
    public function raisonDEpargner(Joueur $adversaire): ?string {
        if($this->estProtege()){
            return 'Vous êtes encore sous protection : aucune attaque contre un joueur.';
        }
        return $adversaire->estProtege() ? self::PROTEGE : null;
    }

    public function prixUnite(int $prix): int {
        if($this->id_camp === Camp::EMPIRE){
            return intdiv($prix * (Camp::PERCENT - Camp::EMPIRE_REMISE_POURCENT), Camp::PERCENT);
        }
        return $prix;
    }

    public function prixVaisseau(string $type): int {
        $prix = $this->prixUnite(Vaisseau::CATALOGUE[$type]['prix']);
        foreach(Bonus::REMISES_VAISSEAU as $bonus => $typesRemises){
            if(in_array($type, $typesRemises, true) && $this->aBonus($bonus)){
                $prix = Bonus::reduire($bonus, $prix);
            }
        }
        return $prix;
    }

    public function prixRole(string $role): int {
        $prix = $this->prixUnite(Perso::ROLES[$role]['prix']);
        return $this->aBonus(Bonus::RESEAU) ? Bonus::reduire(Bonus::RESEAU, $prix) : $prix;
    }

    public function peutCibler(Systeme $systeme): bool {
        return $systeme->estConnuDe($this->id);
    }

    public function ouvrirSession(): void {
        session_regenerate_id(true);
        $_SESSION['Sid'] = $this->id;
        $ips = explode(" ",$this->IPs);
        array_push($ips, giveIP());
        $this->IPs = implode(' ', array_unique($ips));
        $this->lastco = Tools::now();
        $this->save();
    }

    public function getCamp(): Camp {
        return new Camp($this->id_camp);
    }

    public function getNom(): string {
        return '<a href="?p=afficheJoueur&id_joueur='.$this->id.'" class="nomJoueur">'.htmlspecialchars($this->nom).'</a> '.Camp::libelle($this->id_camp);
    }  
       
}
