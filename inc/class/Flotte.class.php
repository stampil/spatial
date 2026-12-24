<?php

class Flotte {

    const ACTION_DISSOUDRE = 'dissoudre';
    const ACTION_RENFLOUER = 'renflouer';
    const ACTION_TRANSFERER = 'transferer';
    const NOUVELLE = 0;
    const ANCRE = 'flotte-';
    const RUBRIQUE_VAISSEAUX = 'vaisseaux';
    const RUBRIQUE_CHASSEURS = 'chasseurs';
    const RUBRIQUE_TROUPES = 'troupes';
    const RUBRIQUE_PERSOS = 'persos';

    const NOM_LONGUEUR_MAX = 32;
    const NOM_PAR_DEFAUT = 'Flotte ';
    const VAISSEAUX_MINIMUM = 2;

    private MyPDO $bdd;
    public int $id;
    public int $id_joueur;
    public string $nom;

    // A fleet whose ships all left it in a retreat has nothing to show.
    public static function liste(int $joueurId): array {
        $query = "SELECT * FROM flotte WHERE id_joueur=? AND id IN (SELECT id_flotte FROM vaisseau) ORDER BY id";
        return MyPDO::getInstance()->query($query,$joueurId);
    }

    public static function flottesDe(int $joueurId): array {
        $flottes = array();
        foreach(self::liste($joueurId) as $ligne){
            $flottes[] = new Flotte($ligne->id);
        }
        return $flottes;
    }

    // The fleets at rest, grouped by the planet they stay on.
    public static function auReposParPlanete(int $joueurId): array {
        $auRepos = array();
        foreach(self::flottesDe($joueurId) as $flotte){
            $idPlanete = $flotte->planeteAuRepos();
            if($idPlanete !== null){
                $auRepos[$idPlanete][] = $flotte;
            }
        }
        return $auRepos;
    }

    public static function creer(Joueur $joueur, Planete $planete, array $vaisseauxIds): ?string {
        $ids = array_values(array_unique(array_map('intval', $vaisseauxIds)));
        if(count($ids) < self::VAISSEAUX_MINIMUM){
            return 'Une flotte demande au moins '.self::VAISSEAUX_MINIMUM.' '.__('vaisseau', 'vaisseaux', self::VAISSEAUX_MINIMUM).'.';
        }
        $db = MyPDO::getInstance();
        $marquesIds = MyPDO::marques($ids);
        $types = Vaisseau::typesDeFlotte();
        $marquesTypes = MyPDO::marques($types);
        $conditions = "WHERE id IN ($marquesIds) AND id_joueur=? AND id_planete=? AND arrivee IS NULL AND id_flotte IS NULL AND type IN ($marquesTypes)";
        $parametres = array_merge($ids, array($joueur->id, $planete->id), $types);
        $eligibles = $db->compter("SELECT COUNT(*) AS nombre FROM vaisseau " . $conditions,...$parametres);
        if($eligibles !== count($ids)){
            return 'La situation a changé sur cette planète : recommencez.';
        }
        $query = "SELECT COALESCE(MAX(numero), 0) + 1 AS suivant FROM flotte WHERE id_joueur=?";
        $numero = (int) $db->query($query,$joueur->id)[0]->suivant;
        $db->query("INSERT INTO flotte (id_joueur,nom,numero,creato) VALUES (?,?,?,?)",$joueur->id,self::NOM_PAR_DEFAUT.$numero,$numero,Tools::now());
        $flotteId = (int) $db->lastInsertId();
        $db->query("UPDATE vaisseau SET id_flotte=? " . $conditions,$flotteId,...$parametres);
        if($db->lastRowCount !== count($ids)){
            $db->query("UPDATE vaisseau SET id_flotte=NULL WHERE id_flotte=?",$flotteId);
            $db->query("DELETE FROM flotte WHERE id=?",$flotteId);
            return 'La situation a changé sur cette planète : recommencez.';
        }
        return null;
    }

    public static function renommer(Joueur $joueur, int $flotteId, string $nom): ?string {
        $nom = trim($nom);
        if($nom === '' || mb_strlen($nom) > self::NOM_LONGUEUR_MAX){
            return 'Le nom de la flotte doit faire entre 1 et '.self::NOM_LONGUEUR_MAX.' caractères.';
        }
        if(!Moderation::estAccepte($nom)){
            return Moderation::MESSAGE_REFUSE;
        }
        MyPDO::getInstance()->query("UPDATE flotte SET nom=? WHERE id=? AND id_joueur=?",$nom,$flotteId,$joueur->id);
        return null;
    }

    public static function dissoudreVides(int $joueurId): void {
        $query = "DELETE FROM flotte WHERE id_joueur=? AND id NOT IN (SELECT id_flotte FROM vaisseau WHERE id_flotte IS NOT NULL)";
        MyPDO::getInstance()->query($query,$joueurId);
    }

    public function __construct(int $id) {
        $this->bdd = MyPDO::getInstance();
        $this->load($id);
    }

    private function load(int $id): void {
        $ret = $this->bdd->query("SELECT * FROM flotte WHERE id=?",$id);
        if(empty($ret)){
            throw new UnexpectedValueException("Cette flotte n'existe pas");
        }
        $ligne = $ret[0];
        $this->id = $ligne->id;
        $this->id_joueur = $ligne->id_joueur;
        $this->nom = $ligne->nom;
    }

    public function composition(): array {
        $query = "SELECT type, COUNT(*) AS nombre FROM vaisseau WHERE id_flotte=? GROUP BY type";
        $composition = array();
        foreach($this->bdd->query($query,$this->id) as $ligne){
            $composition[$ligne->type] = (int) $ligne->nombre;
        }
        return $composition;
    }

    // Troops ride inside the ships of the fleet without belonging to it.
    public function forces(): array {
        $query = "SELECT v.type, COUNT(*) AS nombre FROM vaisseau v LEFT JOIN vaisseau h ON h.id=v.id_hote WHERE v.id_flotte=? OR h.id_flotte=? GROUP BY v.type";
        $forces = array('espace' => 0, 'sol' => 0);
        $idCamp = Joueur::campDe((int) $this->id_joueur);
        foreach($this->bdd->query($query,$this->id,$this->id) as $ligne){
            $theatre = in_array($ligne->type, Vaisseau::AU_SOL, true) ? 'sol' : 'espace';
            $forces[$theatre] += (int) $ligne->nombre * Modele::force($ligne->type, $idCamp);
        }
        return $forces;
    }

    // What its ships carry, by tab of the fleet page.
    public function soute(): array {
        $query = "SELECT v.type, COUNT(*) AS nombre FROM vaisseau v JOIN vaisseau h ON h.id=v.id_hote WHERE h.id_flotte=? GROUP BY v.type";
        $soute = array(self::RUBRIQUE_CHASSEURS => array(), self::RUBRIQUE_TROUPES => array());
        foreach($this->bdd->query($query,$this->id) as $ligne){
            $rubrique = in_array($ligne->type, Vaisseau::AU_SOL, true) ? self::RUBRIQUE_TROUPES : self::RUBRIQUE_CHASSEURS;
            $soute[$rubrique][$ligne->type] = (int) $ligne->nombre;
        }
        return $soute;
    }

    public function vaisseaux(): array {
        return $this->bdd->query("SELECT id, id_joueur, id_planete, type, nom, degats, munitions_tirees FROM vaisseau WHERE id_flotte=? ORDER BY id",$this->id);
    }

    // Every ship that takes part in its battles, the fighters on board included.
    public function armement(): array {
        $query = "SELECT v.type, v.munitions_tirees FROM vaisseau v LEFT JOIN vaisseau hote ON hote.id=v.id_hote WHERE v.id_flotte=? OR hote.id_flotte=?";
        return $this->bdd->query($query,$this->id,$this->id);
    }

    public function planeteAuRepos(): ?int {
        $query = "SELECT id_planete, COUNT(*) AS nombre FROM vaisseau WHERE id_flotte=? AND arrivee IS NULL GROUP BY id_planete";
        $lignes = $this->bdd->query($query,$this->id);
        if(count($lignes) !== 1 || (int) $lignes[0]->nombre !== array_sum($this->composition())){
            return null;
        }
        return (int) $lignes[0]->id_planete;
    }

    public function enRoute(): ?object {
        $query = "SELECT id_planete, id_destination, depart, arrivee FROM vaisseau WHERE id_flotte=? AND arrivee IS NOT NULL ORDER BY arrivee DESC LIMIT 1";
        $ret = $this->bdd->query($query,$this->id);
        return $ret[0] ?? null;
    }

    public function deplacer(Joueur $joueur, Planete $destination): ?string {
        $depart = $this->planeteAuRepos();
        if($depart === null){
            return $this->nom.' est déjà en déplacement.';
        }
        if($depart === $destination->id){
            return $this->nom.' est déjà sur cette planète.';
        }
        if(!$joueur->peutCibler($destination->systeme)){
            return 'Destination inconnue.';
        }
        $refusTutoriel = Tuto::verifierDestination($joueur, $destination);
        if($refusTutoriel !== null){
            return $refusTutoriel;
        }
        $duree = 0;
        foreach(array_keys($this->composition()) as $type){
            $duree = max($duree, Vaisseau::dureeTrajet($joueur, $type, new Planete($depart), $destination));
        }
        $heureDepart = Tools::now();
        $arrivee = Tools::nowPlus($duree);
        $query = "UPDATE vaisseau SET id_destination=?, depart=?, arrivee=? WHERE id_flotte=? AND arrivee IS NULL";
        $this->bdd->query($query,$destination->id,$heureDepart,$arrivee,$this->id);
        if($this->bdd->lastRowCount === 0){
            return $this->nom.' est déjà en déplacement.';
        }
        $query = "UPDATE vaisseau e JOIN vaisseau h ON h.id=e.id_hote SET e.id_destination=?, e.depart=?, e.arrivee=? WHERE h.id_flotte=? AND e.arrivee IS NULL";
        $this->bdd->query($query,$destination->id,$heureDepart,$arrivee,$this->id);
        Tools::addMessagePour($joueur->id, $this->nom.' : départ vers '.$destination->nom.', arrivée dans '.Tools::chrono($duree).'.');
        return null;
    }

    public function recomposer(array $vaisseauxIds): ?string {
        $planeteId = $this->planeteAuRepos();
        if($planeteId === null){
            return 'Cette flotte n\'est pas au repos : recomposez-la une fois arrivée.';
        }
        $marquesIds = MyPDO::marques($vaisseauxIds);
        $types = Vaisseau::typesDeFlotte();
        $marquesTypes = MyPDO::marques($types);
        $conditions = "WHERE id IN ($marquesIds) AND id_joueur=? AND id_planete=? AND arrivee IS NULL AND (id_flotte IS NULL OR id_flotte=?) AND type IN ($marquesTypes)";
        $parametres = array_merge($vaisseauxIds, array($this->id_joueur, $planeteId, $this->id), $types);
        $eligibles = $this->bdd->compter("SELECT COUNT(*) AS nombre FROM vaisseau " . $conditions,...$parametres);
        if($eligibles !== count($vaisseauxIds)){
            return 'La situation a changé sur cette planète : recommencez.';
        }
        $this->bdd->query("UPDATE vaisseau SET id_flotte=NULL WHERE id_flotte=? AND id NOT IN ($marquesIds)",$this->id,...$vaisseauxIds);
        $this->bdd->query("UPDATE vaisseau SET id_flotte=? " . $conditions,$this->id,...$parametres);
        return null;
    }

    // Moves ships to another fleet of the same planet, or to a new one when no destination is given.
    public function transferer(Joueur $joueur, array $vaisseauxIds, ?Flotte $destination): ?string {
        $membres = array_map(fn(object $membre): int => (int) $membre->id, $this->vaisseaux());
        $planeteId = $this->planeteAuRepos();
        if($planeteId === null || Affrontement::enCoursSur($planeteId)){
            return 'Cette flotte ne peut pas transférer de vaisseaux maintenant.';
        }
        if(count($vaisseauxIds) === 0 || count(array_diff($vaisseauxIds, $membres)) > 0){
            return 'Choisissez les vaisseaux à transférer.';
        }
        if($destination === null && count($vaisseauxIds) < self::VAISSEAUX_MINIMUM){
            return 'Une flotte demande au moins '.self::VAISSEAUX_MINIMUM.' vaisseaux.';
        }
        if($destination !== null && !$destination->peutRecevoirDe($this, $planeteId)){
            return 'Ces deux flottes ne sont pas au repos sur la même planète.';
        }
        $marques = MyPDO::marques($vaisseauxIds);
        $this->bdd->query("UPDATE vaisseau SET id_flotte=NULL WHERE id_flotte=? AND id IN ($marques)",$this->id,...$vaisseauxIds);
        if(count($membres) - count($vaisseauxIds) < self::VAISSEAUX_MINIMUM){
            $this->dissoudre();
        }
        if($destination === null){
            return self::creer($joueur, new Planete($planeteId), $vaisseauxIds);
        }
        $dejaDedans = array_map(fn(object $membre): int => (int) $membre->id, $destination->vaisseaux());
        return $destination->recomposer(array_merge($dejaDedans, $vaisseauxIds));
    }

    private function peutRecevoirDe(Flotte $origine, int $planeteId): bool {
        return $this->id !== $origine->id && $this->id_joueur === $origine->id_joueur && $this->planeteAuRepos() === $planeteId;
    }

    public function dissoudre(): void {
        $this->bdd->query("UPDATE vaisseau SET id_flotte=NULL WHERE id_flotte=?",$this->id);
        $this->bdd->query("DELETE FROM flotte WHERE id=?",$this->id);
    }

}
