<?php

// The Empire's mobile station: slow, costly, and able to wipe a planet off the map. Only a player can build it and fire it.
class ArmeUltime {

    const ACTION_TIRER = 'tirer';
    const ACTION_ATTAQUER = 'attaquer_arme';
    const CHARGE_SECONDES = 8 * Planete::SECONDS_PER_HOUR;
    const PLANETES_MINIMUM = 2;
    const ESCADRILLE_MINIMUM = 4;
    const CHANCE_DE_BASE = 20;
    const CHANCE_PAR_CHASSEUR = 5;
    const CHANCE_PAR_ETOILE = 5;
    const MALUS_PAR_ESCORTE = 3;
    const CHANCE_MINIMUM = 10;
    const CHANCE_MAXIMUM = 80;
    const PERTES_DIVISEUR = 2;
    const PERCENT = 100;
    const ISSUE_TIR = 'tir';
    const ISSUE_ARRETE = 'arrete';
    const ISSUE_DETRUITE = 'detruite';
    const ILLUSTRATION_ALERTE = 'evenement-arme-ultime';
    const ILLUSTRATION_TIR = 'evenement-planete-detruite';
    const ILLUSTRATION_DETRUITE = 'evenement-arme-detruite';

    private static function enOrbite(Planete $planete): array {
        $query = "SELECT id, id_joueur FROM vaisseau WHERE type=? AND id_planete=? AND arrivee IS NULL ORDER BY id";
        return MyPDO::getInstance()->query($query,Vaisseau::ARME_ULTIME,$planete->id);
    }

    // A weapon at rest is its own destination.
    public static function toutes(): array {
        $query = "SELECT v.id, v.id_planete, COALESCE(v.id_destination, v.id_planete) AS id_destination, v.depart, v.arrivee, j.nom, MIN(t.fin) AS fin_du_tir
            FROM vaisseau v
            JOIN joueur j ON j.id=v.id_joueur
            LEFT JOIN tir_ultime t ON t.id_joueur=v.id_joueur AND t.id_depart=v.id_planete AND t.issue IS NULL AND v.arrivee IS NULL
            WHERE v.type=?
            GROUP BY v.id, v.id_planete, v.id_destination, v.depart, v.arrivee, j.nom
            ORDER BY v.id";
        return MyPDO::getInstance()->query($query,Vaisseau::ARME_ULTIME);
    }

    public static function dureeDeCharge(): int {
        return dureeDuJeu(self::CHARGE_SECONDES);
    }

    private static function estPosteeParJoueur(int $idJoueur, Planete $planete): bool {
        foreach(self::enOrbite($planete) as $ligne){
            if((int) $ligne->id_joueur === $idJoueur){
                return true;
            }
        }
        return false;
    }

    // The shots under way from this planet or at it.
    public static function tirsAutourDe(Planete $planete): array {
        $query = "SELECT * FROM tir_ultime WHERE issue IS NULL AND (id_depart=? OR id_cible=?) ORDER BY fin";
        return MyPDO::getInstance()->query($query,$planete->id,$planete->id);
    }

    private static function tirsDepuis(Planete $planete, int $idJoueur): array {
        $query = "SELECT * FROM tir_ultime WHERE issue IS NULL AND id_depart=? AND id_joueur=?";
        return MyPDO::getInstance()->query($query,$planete->id,$idJoueur);
    }

    // A player always keeps his last planet, and nothing touches those who are still learning the game.
    private static function raisonIntouchable(Planete $planete): ?string {
        if($planete->detruite){
            return Planete::MESSAGE_DETRUITE;
        }
        $query = "SELECT j.id
            FROM joueur j
            LEFT JOIN decouverte d ON d.id_joueur=j.id AND d.id_systeme=?
            WHERE j.etape_tuto<? AND (d.id_systeme IS NOT NULL OR j.id_systeme_voisin=?) LIMIT 1";
        if(!empty(MyPDO::getInstance()->query($query,$planete->id_systeme,Joueur::TUTO_END_STEP,$planete->id_systeme))){
            return 'Ce système est encore sous protection.';
        }
        if($planete->gouverneur === 0){
            return null;
        }
        if((new Joueur($planete->gouverneur))->estProtege()){
            return Joueur::PROTEGE;
        }
        if(count(Planete::listeGouvernees($planete->gouverneur)) < self::PLANETES_MINIMUM){
            return 'C\'est la dernière planète de ce joueur.';
        }
        return null;
    }

    public static function raisonPasDeTir(Joueur $joueur, Planete $planete): ?string {
        if(!self::estPosteeParJoueur($joueur->id, $planete)){
            return 'Aucune arme ultime en orbite.';
        }
        if($planete->id_camp === $joueur->id_camp){
            return Combat::PLANETE_ALLIEE;
        }
        if(Affrontement::enCoursSur($planete->id)){
            return Affrontement::MESSAGE_EN_COURS;
        }
        if(array_sum(Combat::defenseurs($planete)) > 0){
            return 'La flotte défenseuse tient encore : détruisez-la d\'abord.';
        }
        if(count(self::tirsDepuis($planete, $joueur->id)) > 0){
            return 'Le tir est déjà lancé.';
        }
        return $planete->raisonInattaquable($joueur) ?? self::raisonIntouchable($planete);
    }

    public static function tirer(Joueur $joueur, Planete $planete): ?string {
        $raison = self::raisonPasDeTir($joueur, $planete);
        if($raison !== null){
            return $raison;
        }
        self::charger($joueur->id, $planete);
        Tools::addMessage('Tir sur '.$planete->nomComplet().' dans '.Tools::dureeLisible(self::dureeDeCharge()).'.');
        return null;
    }

    // The governor under threat and the Rebels, the only ones able to destroy the weapon, are told at once.
    private static function charger(int $idJoueur, Planete $cible): void {
        $db = MyPDO::getInstance();
        $db->query("INSERT INTO tir_ultime (id_joueur,id_depart,id_cible,fin) VALUES (?,?,?,?)",$idJoueur,$cible->id,$cible->id,Tools::nowPlus(self::dureeDeCharge()));
        $texte = 'Cible : '.$cible->nomComplet().'. Tir dans '.Tools::dureeLisible(self::dureeDeCharge()).'.';
        foreach($db->query("SELECT id FROM joueur WHERE id=? OR (id_camp=? AND etape_tuto>=?)",$cible->gouverneur,Camp::REBELLION,Joueur::TUTO_END_STEP) as $ligne){
            Tools::addInfoPour((int) $ligne->id, 'Arme ultime', $texte, self::ILLUSTRATION_ALERTE, Camp::EMPIRE);
        }
    }

    // What a squadron can attack above a planet.
    private static function cible(Planete $planete): ?array {
        $vaisseaux = self::enOrbite($planete);
        if(count($vaisseaux) === 0){
            return null;
        }
        $idProprietaire = (int) $vaisseaux[0]->id_joueur;
        return array('vaisseau' => (int) $vaisseaux[0]->id, 'joueur' => $idProprietaire, 'escorte' => array_sum(Vaisseau::escadre($planete->id, $idProprietaire)));
    }

    public static function raisonPasDAttaque(Joueur $joueur, Planete $planete): ?string {
        if($joueur->id_camp !== Camp::REBELLION){
            return 'Seul un héros rebelle peut mener cette attaque.';
        }
        if(Affrontement::enCoursSur($planete->id)){
            return Affrontement::MESSAGE_EN_COURS;
        }
        $cible = self::cible($planete);
        if($cible === null){
            return 'Aucune arme ultime en orbite.';
        }
        $raison = $joueur->raisonDEpargner(new Joueur($cible['joueur']));
        if($raison !== null){
            return $raison;
        }
        if(count(Heros::enOrbite($joueur, $planete)) === 0){
            return 'Il faut un héros pour mener l\'escadrille.';
        }
        if(Vaisseau::escadre($planete->id, $joueur->id)[Vaisseau::CHASSEUR] < self::ESCADRILLE_MINIMUM){
            return 'Il faut au moins '.self::ESCADRILLE_MINIMUM.' chasseurs.';
        }
        return null;
    }

    public static function chance(Joueur $joueur, Planete $planete): int {
        $chasseurs = Vaisseau::escadre($planete->id, $joueur->id)[Vaisseau::CHASSEUR];
        $etoiles = max(array_column(Heros::enOrbite($joueur, $planete), 'etoiles'));
        $chance = self::CHANCE_DE_BASE + $chasseurs * self::CHANCE_PAR_CHASSEUR + $etoiles * self::CHANCE_PAR_ETOILE - self::cible($planete)['escorte'] * self::MALUS_PAR_ESCORTE;
        return max(self::CHANCE_MINIMUM, min($chance, self::CHANCE_MAXIMUM));
    }

    public static function attaquer(Joueur $joueur, Planete $planete): ?string {
        $raison = self::raisonPasDAttaque($joueur, $planete);
        if($raison !== null){
            return $raison;
        }
        $cible = self::cible($planete);
        $reussie = random_int(1, self::PERCENT) <= self::chance($joueur, $planete);
        $meneur = Heros::enOrbite($joueur, $planete)[0]['nom'];
        $chasseurs = array_column(Vaisseau::flotteDeCombat($planete->id, $joueur->id)[Vaisseau::CHASSEUR], 'id');
        $perdus = array_slice($chasseurs, 0, intdiv(count($chasseurs), self::PERTES_DIVISEUR));
        Vaisseau::enregistrerCombat(array(), $perdus);
        $pertes = quantite('chasseur', 'chasseurs', count($perdus)).' en moins.';
        if(!$reussie){
            Tools::addInfo('Attaque manquée', 'L\'escadrille de '.$meneur.' n\'a pas percé l\'arme ultime : '.$pertes, Combat::ILLUSTRATION_ATTAQUE_REPOUSSEE, $joueur->id_camp);
            return null;
        }
        $texte = 'L\'escadrille de '.$meneur.' a détruit l\'arme ultime au-dessus de '.$planete->nomComplet().'.';
        self::perdre($cible, $planete, $texte);
        Tools::addInfo('Arme ultime détruite', $texte.' '.$pertes, self::ILLUSTRATION_DETRUITE, $joueur->id_camp);
        Victoire::remporter(Victoire::ARME_DETRUITE, Camp::REBELLION, Camp::EMPIRE, $planete->nomComplet());
        return null;
    }

    private static function perdre(array $cible, Planete $planete, string $texte): void {
        Vaisseau::enregistrerCombat(array(), array($cible['vaisseau']));
        Tools::addInfoPour($cible['joueur'], 'Arme ultime détruite', $texte, self::ILLUSTRATION_DETRUITE, Camp::REBELLION);
        foreach(self::tirsDepuis($planete, $cible['joueur']) as $tir){
            if(self::clore($tir, self::ISSUE_DETRUITE)){
                self::prevenirLeGouverneur(new Planete((int) $tir->id_cible), 'Arme ultime détruite', $texte, self::ILLUSTRATION_DETRUITE);
            }
        }
    }

    private static function prevenirLeGouverneur(Planete $planete, string $titre, string $texte, ?string $illustration): void {
        if($planete->gouverneur !== 0){
            Tools::addInfoPour($planete->gouverneur, $titre, $texte, $illustration, $planete->id_camp, idPlanete: $planete->id);
        }
    }

    // Two pages can be served at once: only the one that closes the shot plays its outcome.
    private static function clore(object $tir, string $issue): bool {
        $db = MyPDO::getInstance();
        $db->query("UPDATE tir_ultime SET issue=? WHERE id=? AND issue IS NULL",$issue,$tir->id);
        return $db->lastRowCount === 1;
    }

    public static function resoudre(): void {
        $query = "SELECT * FROM tir_ultime WHERE issue IS NULL AND id_cible NOT IN (" . Affrontement::PLANETES_EN_COMBAT . ") ORDER BY fin";
        foreach(MyPDO::getInstance()->query($query) as $tir){
            $cible = new Planete((int) $tir->id_cible);
            if(!self::tient($tir, $cible)){
                if(self::clore($tir, self::ISSUE_ARRETE)){
                    self::annoncerLArret($tir, $cible);
                }
            }
            elseif(Tools::isFinCompteRebours($tir->fin) && self::clore($tir, self::ISSUE_TIR)){
                self::faireFeu($tir, $cible);
            }
        }
    }

    // A shot stops when its weapon leaves, when the orbit is defended again, or when the target changes side.
    private static function tient(object $tir, Planete $cible): bool {
        if(self::raisonIntouchable($cible) !== null || $cible->id_camp === Camp::EMPIRE){
            return false;
        }
        return self::estPosteeParJoueur((int) $tir->id_joueur, $cible) && array_sum(Combat::defenseurs($cible)) === 0;
    }

    private static function annoncerLArret(object $tir, Planete $cible): void {
        $texte = 'Le tir de l\'arme ultime sur '.$cible->nomComplet().' est interrompu.';
        self::prevenirLeGouverneur($cible, 'Tir interrompu', $texte, null);
        if((int) $tir->id_joueur !== $cible->gouverneur){
            Tools::addInfoPour((int) $tir->id_joueur, 'Tir interrompu', $texte, null, Camp::EMPIRE);
        }
    }

    private static function faireFeu(object $tir, Planete $cible): void {
        $texte = $cible->nomComplet().' a été détruite par l\'arme ultime.';
        self::prevenirLeGouverneur($cible, 'Planète détruite', $texte, self::ILLUSTRATION_TIR);
        Tools::addInfoPour((int) $tir->id_joueur, 'Planète détruite', $texte, self::ILLUSTRATION_TIR, Camp::EMPIRE);
        Perso::perirSur($cible);
        Vaisseau::perirAuSol($cible);
        $cible->detruire();
        if($cible->id_camp !== null){
            Victoire::remporter(Victoire::ARME_TIREE, Camp::EMPIRE, $cible->id_camp, $cible->nomComplet());
            Victoire::siCampChasse($cible->id_camp, Camp::EMPIRE);
            QuartierRebelle::tomberAvec($cible, Camp::EMPIRE);
        }
    }

    // The planets wiped out when the machine still had the weapon carry the name of its camp.
    public static function mentionDe(Planete $planete): string {
        $query = "SELECT id_joueur FROM tir_ultime WHERE id_cible=? AND issue=?";
        $idJoueur = MyPDO::getInstance()->query($query,$planete->id,self::ISSUE_TIR)[0]->id_joueur;
        return 'Détruite par '.($idJoueur === null ? Camp::nomDe(Camp::EMPIRE) : (new Joueur((int) $idJoueur))->nom);
    }

}
