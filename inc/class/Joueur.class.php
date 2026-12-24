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
    public ?string $repos_maj;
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
    public string $ordre_formation;
    public string $ordre_cible;
    public int $ordre_retraite;
    public string $ordre_sol_posture;
    public string $ordre_sol_cible;
    public int $ordre_sol_repli;
    public ?int $tuto_agent;
    public bool $ia;
    public bool $perte_absence;

    public string $IPs;
    
    const TUTO_END_STEP = 25;
    const JETON_OCTETS = 32;
    const VISIBILITE_APRES_TUTO_SECONDES = 7 * 24 * 3600;
    const PROTECTION_APRES_TUTO_SECONDES = 24 * 3600;
    const PROTEGE = 'Ce joueur est encore sous protection.';
    const TABLES_DU_JOUEUR = array('perso', 'vaisseau', 'flotte', 'production', 'construction', 'decouverte', 'journal', 'menace', 'analyse_planete', 'info_attente', 'amelioration', 'mission_reussie', 'commande', 'presence');
    const MESSAGE_REPARTI_SEUL = "Compte réinitialisé : le tutoriel recommence.";

    const CREDITS_DEPART = 500;
    private static ?Joueur $observateur = null;
    private static array $campsLus = array();
    

    
    public static function inscrire(array $infos): ?Joueur{
        $query = "INSERT INTO joueur (nom,IPs,mdp,credits,id_camp,creato,lastco) VALUES(?,?,?,?,?,now(),now()) ";
        $ret = MyPDO::getInstance()->query($query,$infos['nom'],giveIP(), $infos['mdp'],self::CREDITS_DEPART,$infos['id_camp']);
        if($ret === MyPDO::QUERY_FAILED){
            return null;
        }
        // pour chaque joueur crée on crée un systeme qui sera celui de départ ( id_joueur = id_systeme départ)
        $id_joueur =  MyPDO::getInstance()->lastInsertId();
        $joueur = new Joueur($id_joueur);
        self::demarrer($joueur);

        return $joueur;
    }

    // Played by the machine: without a password, nobody can sign in to it.
    public static function inscrireIa(string $nom, int $idCamp): ?Joueur{
        $query = "INSERT INTO joueur (nom,IPs,mdp,credits,id_camp,ia,creato,lastco) VALUES(?,'','',?,?,1,now(),now())";
        if(MyPDO::getInstance()->query($query,$nom,self::CREDITS_DEPART,$idCamp) === MyPDO::QUERY_FAILED){
            return null;
        }
        $joueur = new Joueur(MyPDO::getInstance()->lastInsertId());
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
        if($joueur->ia){
            self::installerIa($joueur, new Systeme($id_systeme));
            return;
        }
        Univers::creerVoisin($joueur, $systeme);
    }

    // The machine has no tutorial, no protection and no secret: its system is on the map like that of a veteran.
    private static function installerIa(Joueur $joueur, Systeme $systeme): void{
        $arrivee = Tools::formatDate(time() - self::VISIBILITE_APRES_TUTO_SECONDES);
        MyPDO::getInstance()->query("UPDATE joueur SET etape_tuto=?, fin_tuto=? WHERE id=?",self::TUTO_END_STEP,$arrivee,$joueur->id);
        (new Planete($systeme->planetes[0]->id))->gouverner($joueur);
    }

    public function repartirSeul(): string{
        foreach(Planete::coloniesDe($this->id) as $colonie){
            $colonie->redevenirNeutre();
        }
        Corruption::leverCellesDe($this);
        Perso::abandonnerLesTraques($this);
        Affrontement::abandonner($this);
        foreach(self::TABLES_DU_JOUEUR as $table){
            $this->bdd->query("DELETE FROM " . $table . " WHERE id_joueur=?",$this->id);
        }
        self::remettreAuDepart($this->id);
        return self::MESSAGE_REPARTI_SEUL;
    }

    private static function remettreAuDepart(int $id): void{
        $query = "UPDATE joueur
            SET credits=?, etape_tuto=0, id_systeme_voisin=NULL, fin_tuto=NULL, raid_maj=NULL, credits_maj=NULL, repos_maj=NULL, credits_reste=0, tuto_explication_lue=0,
            tuto_aneantie=0, palier=?, tuto_agent=NULL
            WHERE id=?";
        MyPDO::getInstance()->query($query,self::CREDITS_DEPART,Technologie::PALIER_DEPART,$id);
        self::demarrer(new Joueur($id));
    }

    
   
    
    public static function connecter(array $infos): ?object{
        $query = "select * from joueur where nom=? ";
        $ret = MyPDO::getInstance()->query($query,$infos['nom']);
        if(empty($ret) || $ret === MyPDO::QUERY_FAILED || !password_verify($infos['mdp'], $ret[0]->mdp)){
            return null;
        }
        return $ret[0];
    }
        
    public function creerJeton(): string{
        $jeton = bin2hex(random_bytes(self::JETON_OCTETS));
        $query = "INSERT INTO jeton_connexion (empreinte,id_joueur,creato) VALUES (?,?,?)";
        $this->bdd->query($query,hash('sha256', $jeton),$this->id,Tools::now());
        return $jeton;
    }

    public static function connecterParJeton(string $jeton): ?object{
        $query = "SELECT j.* FROM jeton_connexion t JOIN joueur j ON j.id=t.id_joueur WHERE t.empreinte=?";
        $ret = MyPDO::getInstance()->query($query,hash('sha256', $jeton));
        return $ret[0] ?? null;
    }

    public static function liste(): array{
        $query = "SELECT *
                FROM joueur ";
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
                FROM joueur
                WHERE id=? ";
        $ret = $this->bdd->query($query, $id);
        if(empty($ret)){
            throw new UnexpectedValueException("Ce joueur n'existe pas");
        }
        
        $ligne = $ret[0];
        $this->id = $ligne->id;
        $this->nom = $ligne->nom;
        $this->IPs = $ligne->IPs;

        $this->credits = $ligne->credits;
        $this->credits_maj = $ligne->credits_maj;
        $this->repos_maj = $ligne->repos_maj;
        $this->credits_reste = $ligne->credits_reste;
        $this->mdp = $ligne->mdp;
        $this->etape_tuto= $ligne->etape_tuto;
        $this->id_camp = $ligne->id_camp;
        $this->id_systeme_voisin = $ligne->id_systeme_voisin;
        $this->fin_tuto = $ligne->fin_tuto;
        $this->raid_maj = $ligne->raid_maj;
        $this->aide_icones_masquee = (bool) $ligne->aide_icones_masquee;
        $this->tuto_explication_lue = (int) $ligne->tuto_explication_lue;
        $this->palier = (int) $ligne->palier;
        $this->ordre_posture = $ligne->ordre_posture;
        $this->ordre_formation = $ligne->ordre_formation;
        $this->ordre_cible = $ligne->ordre_cible;
        $this->ordre_retraite = (int) $ligne->ordre_retraite;
        $this->ordre_sol_posture = $ligne->ordre_sol_posture;
        $this->ordre_sol_cible = $ligne->ordre_sol_cible;
        $this->ordre_sol_repli = (int) $ligne->ordre_sol_repli;
        $this->tuto_agent = $ligne->tuto_agent === null ? null : (int) $ligne->tuto_agent;
        $this->ia = (bool) $ligne->ia;
        $this->perte_absence = (bool) $ligne->perte_absence;
        $this->creato = $ligne->creato;
        $this->lastco = $ligne->lastco;

    }
    
        public function save(): void {     
        $query ="UPDATE joueur 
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
        $detail = array(
            'base' => 0,
            'fermes' => 0,
            'blocus' => 0,
            'fraude' => 0,
            'vol' => 0,
            'contrebande' => Perso::contrebandeDe($this),
            'routes' => Route::revenuDe($this),
            'corruption' => Corruption::revenuDe($this),
            'bonus' => 0,
        );
        foreach(Planete::coloniesDe($this->id) as $planete){
            $detail['base'] += $planete->revenuDeBase();
            $detail['fermes'] += $planete->revenuDesFermes();
            $detail['blocus'] += $planete->revenuBloque($planete->revenuBrut());
            $detail['fraude'] += $planete->revenuFraude();
            $detail['vol'] += $planete->revenuDetourne();
        }
        $gains = $detail['base'] + $detail['fermes'] + $detail['contrebande'] + $detail['routes'] + $detail['corruption'];
        $pertes = $detail['blocus'] + $detail['fraude'] + $detail['vol'];
        $revenu = $gains - $pertes;
        if($this->aBonus(Bonus::MARCHE)){
            $detail['bonus'] = intdiv($revenu * Bonus::valeur(Bonus::MARCHE), Bonus::PERCENT);
        }
        $detail['net'] = $revenu + $detail['bonus'];
        return $detail;
    }

    public function aBonus(string $bonus): bool {
        $query = "SELECT id FROM planete WHERE gouverneur=? AND bonus=? AND " . Corruption::sqlSans(Corruption::INTIMIDATION) . " LIMIT 1";
        return !empty($this->bdd->query($query,$this->id,$bonus));
    }

    public function payer(int $montant): bool {
        $query = "UPDATE joueur SET credits=credits-? WHERE id=? AND credits>=?";
        $this->bdd->query($query,$montant,$this->id,$montant);
        if($this->bdd->lastRowCount !== 1){
            return false;
        }
        $this->credits -= $montant;
        return true;
    }

    public function crediter(int $montant): void {
        $query = "UPDATE joueur SET credits=credits+? WHERE id=?";
        $this->bdd->query($query,$montant,$this->id);
        $this->credits += $montant;
    }

    // False when another page of the player moved it first.
    public function daterLeRepos(string $date): bool {
        $query = "UPDATE joueur SET repos_maj=? WHERE id=? AND repos_maj <=> ?";
        $this->bdd->query($query,$date,$this->id,$this->repos_maj);
        $this->repos_maj = $date;
        return $this->bdd->lastRowCount === 1;
    }

    public function updateCredits(): void {
        if($this->credits_maj === null){
            $query = "UPDATE joueur SET credits_maj=? WHERE id=? AND credits_maj IS NULL";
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
        $query = "UPDATE joueur SET credits=credits+?, credits_reste=?, credits_maj=? WHERE id=? AND credits_maj=?";
        $this->bdd->query($query,$gain,$reste,$nouvelleMaj,$this->id,$this->credits_maj);
        if($this->bdd->lastRowCount === 1){
            $this->credits += $gain;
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
        Affrontement::avancerTout();
        if(!$this->enTuto()){
            foreach(Planete::coloniesDe($this->id) as $colonie){
                $colonie->updateRevolte();
            }
        }
        Planete::resoudreConstructions($this);
        Station::terminerChantiers($this);
        Commande::resoudre($this);
        Vaisseau::resolveProduction($this);
        Vaisseau::resolveArrivees($this);
        Vaisseau::resoudreExpeditions($this);
        if(!$this->enTuto()){
            Repos::reparer($this);
            QuartierRebelle::installer();
        }
        Analyse::ecouter($this);
        Ia::jouer();
        ArmeUltime::resoudre();
        foreach(Perso::liste($this) as $ligne){
            (new Perso($ligne->id))->resolve($this);
        }
        Affrontement::remettreLesRapports($this);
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
        $query = "SELECT id FROM perso WHERE nom=? AND id_joueur=?";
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
        if($adversaire->estProtege() || ($this->ia && $adversaire->estEpargneParLesIa())){
            return self::PROTEGE;
        }
        return null;
    }

    // A player who is away loses at most one planet to the machines until he comes back, and never his last one.
    public function estEpargneParLesIa(): bool {
        if($this->ia || Presence::estConnecte($this->id)){
            return false;
        }
        return $this->perte_absence || count(Planete::coloniesDe($this->id)) <= 1;
    }

    public function noterUnePerteFaceAUneIa(): void {
        if(!$this->ia && !Presence::estConnecte($this->id)){
            $this->bdd->query("UPDATE joueur SET perte_absence=1 WHERE id=?",$this->id);
        }
    }

    public function prixVaisseau(string $type): int {
        $prix = Camp::prixUnite(Modele::de($type, $this->id_camp)['prix'], $this->id_camp);
        foreach(Bonus::REMISES_VAISSEAU as $bonus => $typesRemises){
            if(in_array($type, $typesRemises, true) && $this->aBonus($bonus)){
                $prix = Bonus::reduire($bonus, $prix);
            }
        }
        return $prix;
    }

    public function prixRole(string $role): int {
        $prix = Camp::prixUnite(Perso::ROLES[$role]['prix'], $this->id_camp);
        return $this->aBonus(Bonus::RESEAU) ? Bonus::reduire(Bonus::RESEAU, $prix) : $prix;
    }

    // The camp of any player, read once per page.
    public static function campDe(int $joueurId): ?int {
        if(!array_key_exists($joueurId, self::$campsLus)){
            $lignes = MyPDO::getInstance()->query("SELECT id_camp FROM joueur WHERE id=?",$joueurId);
            self::$campsLus[$joueurId] = empty($lignes) ? null : (int) $lignes[0]->id_camp;
        }
        return self::$campsLus[$joueurId];
    }

    public function peutCibler(Systeme $systeme): bool {
        return $systeme->estConnuDe($this->id);
    }

    public function ouvrirSession(): void {
        session_regenerate_id(true);
        $_SESSION[SESSION_JOUEUR] = $this->id;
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
        return Vue::nomAvecCamp(Page::joueur($this->id), 'nomJoueur', $this->nom, $this->id_camp);
    }

}
