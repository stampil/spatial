<?php

// A battle in progress: kept in the database, so that each side plays it from its own page, or lets the AI do it.
class Affrontement {

    const ESPACE = 'espace';
    const SOL = 'sol';

    // Who gives the orders of a side. On automatic, the AI plays at the pace of the page and the player can take over; alone, it plays at once.
    const ATTENTE = 'attente';
    const JOUEUR = 'joueur';
    const AUTO = 'auto';
    const IA = 'ia';

    // What the end of the battle changes in the game.
    const ENTRAINEMENT = 'entrainement';
    const ORBITE = 'orbite';
    const BLOCUS = 'blocus';
    const BLOCUS_IA = 'blocus_ia';
    const ASSAUT = 'assaut';
    const ATTAQUE_IA = 'attaque_ia';
    const REPRISE_IA = 'reprise_ia';

    const PLANETES_EN_COMBAT = "SELECT id_planete FROM affrontement WHERE fin IS NULL AND id_planete IS NOT NULL";

    const SECONDES_POUR_REPONDRE = 30;
    const SECONDES_PAR_ORDRE = 30;
    // The page shows each event before it asks for an order: this time is not taken from the player.
    const SECONDES_PAR_EVENEMENT = 2;
    const TOURS_MANQUES_MAXIMUM = 2;

    const VERROU = 'spatial_affrontement_';
    const VERROU_SECONDES = 10;
    const MESSAGE_EN_COURS = 'Combat en cours sur cette planète.';
    const MESSAGE_INCONNU = 'Ce combat est terminé.';
    const MESSAGE_DEJA_JOUE = 'Ce tour est déjà joué.';
    const MESSAGE_OCCUPE = 'Combat occupé, réessayez.';

    private int $id;
    private string $lieu;
    private string $suite;
    private array $contexte;
    private CombatParTours $combat;
    private int $echeance;
    private array $camps;

    // The players are given by side, null for a side of the machine. Whoever has no page open is played by the AI.
    public static function ouvrir(CombatParTours $combat, string $suite, array $contexte, ?int $idPlanete, array $joueurs): void {
        $db = MyPDO::getInstance();
        $lieu = $combat instanceof CombatSpatial ? self::ESPACE : self::SOL;
        $query = "INSERT INTO affrontement (lieu, id_planete, suite, contexte, etat, echeance) VALUES (?,?,?,?,?,?)";
        $db->query($query,$lieu,$idPlanete,$suite,json_encode($contexte),json_encode($combat->exporter()),Tools::nowPlus(self::SECONDES_POUR_REPONDRE));
        $id = (int) $db->lastInsertId();
        $commandes = array();
        foreach($joueurs as $cote => $idJoueur){
            $commande = $idJoueur !== null && Presence::estConnecte($idJoueur) ? self::ATTENTE : self::IA;
            $commandes[] = $commande;
            $db->query("INSERT INTO affrontement_camp (id_affrontement, cote, id_joueur, commande) VALUES (?,?,?,?)",$id,$cote,$idJoueur,$commande);
        }
        if(in_array(self::ATTENTE, $commandes, true)){
            self::enregistrerLesEvenements($id, $combat);
        }
        self::avancer($id);
    }

    // Every battle whose time has come moves on, even when both players have left.
    public static function avancerTout(): void {
        $query = "SELECT id FROM affrontement WHERE fin IS NULL
            AND (echeance<=? OR (echeance<=? AND id IN (SELECT id_affrontement FROM affrontement_camp WHERE commande=?)))";
        foreach(MyPDO::getInstance()->query($query,Tools::now(),Tools::nowPlus(self::SECONDES_PAR_ORDRE),self::AUTO) as $ligne){
            self::avancer((int) $ligne->id);
        }
    }

    public static function enCoursSur(int $idPlanete): bool {
        return MyPDO::getInstance()->compter("SELECT COUNT(*) AS nombre FROM affrontement WHERE fin IS NULL AND id_planete=?",$idPlanete) > 0;
    }

    public static function prendreLesCommandes(Joueur $joueur, int $id): ?string {
        return self::commander($joueur, $id, self::JOUEUR);
    }

    public static function passerEnAuto(Joueur $joueur, int $id): ?string {
        return self::commander($joueur, $id, self::AUTO);
    }

    public static function resoudre(Joueur $joueur, int $id): ?string {
        return self::commander($joueur, $id, self::IA);
    }

    // The battle a player has to answer first, or the one he is in; null when he has none.
    public static function appel(Joueur $joueur): ?array {
        $query = "SELECT a.id, a.echeance, c.commande FROM affrontement a JOIN affrontement_camp c ON c.id_affrontement=a.id
            WHERE c.id_joueur=? AND a.fin IS NULL ORDER BY c.commande=? DESC, a.id LIMIT 1";
        $lignes = MyPDO::getInstance()->query($query,$joueur->id,self::ATTENTE);
        if(count($lignes) === 0){
            return null;
        }
        $ligne = $lignes[0];
        return array(
            'id' => (int) $ligne->id,
            'attend' => $ligne->commande === self::ATTENTE,
            'secondes' => max(0, strtotime($ligne->echeance) - time()),
        );
    }

    public static function presenter(Joueur $joueur, int $id): EcranDeBataille {
        $affrontement = self::lire($id, true);
        $forces = $affrontement->combat->vueDesForces();
        $forces['gauche'] = $affrontement->coteDe($joueur);
        return EcranDeBataille::avant(elider($affrontement->combat->titre()), $affrontement->lieu, $forces, $affrontement->suite === self::ENTRAINEMENT);
    }

    // All the battle screen shows, with the events that came after the last one it has played.
    public static function ecran(Joueur $joueur, int $id, int $dernierEvenement): ?array {
        $affrontement = self::lire($id, true);
        $cote = $affrontement === null ? null : $affrontement->coteDe($joueur);
        if($cote === null){
            return null;
        }
        $combat = $affrontement->combat;
        $fini = $combat->estFini();
        $aMoi = !$fini && !$affrontement->attendUneReponse() && $combat->coteQuiJoue() === $cote && $affrontement->camps[$cote]['commande'] === self::JOUEUR;
        $noms = array();
        $vagues = array();
        foreach(Combat::ADVERSAIRE as $unCote => $adversaire){
            $noms[$unCote] = $combat->camp($unCote)['nom'];
            $vagues[$unCote] = $combat->vueDeLaVague($unCote);
        }
        $query = "SELECT contenu FROM affrontement_evenement WHERE id_affrontement=? AND numero>? ORDER BY numero";
        $evenements = MyPDO::getInstance()->query($query,$id,$dernierEvenement);
        return array(
            'cote' => $cote,
            'commande' => $affrontement->camps[$cote]['commande'],
            'attente' => !$fini && $affrontement->attendUneReponse(),
            'secondes' => $affrontement->secondesRestantes(),
            'fini' => $fini,
            'issue' => $fini ? $combat->issue($cote) : null,
            'tour' => $combat->tour(),
            'coup' => $combat->coups(),
            'noms' => $noms,
            'vagues' => $vagues,
            'file' => $combat->file(),
            'combattants' => $combat->vueDesCombattants(),
            'touches' => array_column($combat->batiments(), 'touches'),
            'ordres' => $aMoi ? $combat->ordresPossibles() : array(),
            'dernierEvenement' => $combat->nombreDEvenements(),
            'evenements' => array_map(fn(object $ligne): array => json_decode($ligne->contenu, true), $evenements),
        );
    }

    // Where a battle is fought, for its scenery: no planet for a training battle.
    public static function decor(int $id): array {
        $lignes = MyPDO::getInstance()->query("SELECT lieu, id_planete, suite FROM affrontement WHERE id=?",$id);
        if(count($lignes) === 0){
            return array('lieu' => self::ESPACE, 'planete' => null, 'zone' => null, 'batiments' => array(), 'entrainement' => false);
        }
        $idPlanete = $lignes[0]->id_planete;
        $combat = self::lire($id, true)->combat;
        return array(
            'lieu' => $lignes[0]->lieu,
            'planete' => $idPlanete === null ? null : new Planete((int) $idPlanete),
            'zone' => $combat->zone(),
            'batiments' => array_column($combat->batiments(), 'type'),
            'entrainement' => $lignes[0]->suite === self::ENTRAINEMENT,
        );
    }

    private static function commander(Joueur $joueur, int $id, string $commande): ?string {
        return self::sousVerrou($id, function (Affrontement $affrontement) use ($joueur, $commande) {
            $cote = $affrontement->coteDe($joueur);
            if($cote === null){
                return self::MESSAGE_INCONNU;
            }
            $attendait = $affrontement->attendUneReponse();
            $repris = $affrontement->camps[$cote]['commande'] === self::AUTO && $commande === self::JOUEUR;
            $affrontement->camps[$cote]['commande'] = $commande;
            $affrontement->camps[$cote]['tours_manques'] = 0;
            if($attendait && !$affrontement->attendUneReponse()){
                $affrontement->commencer(time());
            }
            elseif($repris){
                $affrontement->echeance = max($affrontement->echeance, time() + self::SECONDES_PAR_ORDRE);
            }
            return null;
        }, $commande !== self::JOUEUR);
    }

    // The order names the turn it answers: a second click, or a page left open, plays nothing.
    public static function donnerOrdre(Joueur $joueur, int $id, int $coup, string $ordre, ?string $cible): ?string {
        return self::sousVerrou($id, function (Affrontement $affrontement) use ($joueur, $coup, $ordre, $cible) {
            $cote = $affrontement->coteDe($joueur);
            if($cote === null){
                return self::MESSAGE_INCONNU;
            }
            return $affrontement->jouerPour($cote, $coup, $ordre, $cible);
        });
    }

    private static function avancer(int $id): void {
        self::sousVerrou($id, fn(Affrontement $affrontement) => null);
    }

    // Two pages never play the same battle at once. What follows the battle is applied by the one that ends it, out of the lock.
    // Whoever takes over does it before the AI plays one more blow for him.
    private static function sousVerrou(int $id, callable $action, bool $lIaDAbord = true): ?string {
        $db = MyPDO::getInstance();
        if(!$db->verrouiller(self::VERROU.$id, self::VERROU_SECONDES)){
            return self::MESSAGE_OCCUPE;
        }
        $affrontement = self::lire($id);
        if($affrontement === null){
            $db->liberer(self::VERROU.$id);
            return self::MESSAGE_INCONNU;
        }
        $regarde = $affrontement->estRegarde();
        if($lIaDAbord){
            $affrontement->laisserJouerLIa();
        }
        $erreur = $affrontement->combat->estFini() ? self::MESSAGE_INCONNU : $action($affrontement);
        $affrontement->laisserJouerLIa();
        $affrontement->enregistrer($regarde);
        $db->liberer(self::VERROU.$id);
        if($affrontement->combat->estFini()){
            $affrontement->conclure();
        }
        return $erreur;
    }

    private static function lire(int $id, bool $memeFini = false): ?Affrontement {
        $db = MyPDO::getInstance();
        $lignes = $db->query("SELECT * FROM affrontement WHERE id=?",$id);
        if(count($lignes) === 0 || ($lignes[0]->fin !== null && !$memeFini)){
            return null;
        }
        $etat = json_decode($lignes[0]->etat, true);
        $affrontement = new Affrontement();
        $affrontement->id = $id;
        $affrontement->lieu = $lignes[0]->lieu;
        $affrontement->suite = $lignes[0]->suite;
        $affrontement->contexte = json_decode($lignes[0]->contexte, true);
        $affrontement->combat = $lignes[0]->lieu === self::ESPACE ? new CombatSpatial($etat) : new CombatAuSol($etat);
        $affrontement->echeance = strtotime($lignes[0]->echeance);
        foreach($db->query("SELECT * FROM affrontement_camp WHERE id_affrontement=?",$id) as $camp){
            $affrontement->camps[$camp->cote] = array(
                'id_joueur' => $camp->id_joueur === null ? null : (int) $camp->id_joueur,
                'commande' => $camp->commande,
                'tours_manques' => (int) $camp->tours_manques,
            );
        }
        return $affrontement;
    }

    private function attendUneReponse(): bool {
        return in_array(self::ATTENTE, array_column($this->camps, 'commande'), true);
    }

    // On automatic nobody has to think: the next blow only waits until the page has shown the last ones.
    private function secondesRestantes(): int {
        $limite = $this->echeance;
        if(!$this->combat->estFini() && !$this->attendUneReponse() && $this->camps[$this->combat->coteQuiJoue()]['commande'] === self::AUTO){
            $limite -= self::SECONDES_PAR_ORDRE;
        }
        return max(0, $limite - time());
    }

    // The AI plays until a player has an order to give. A deadline missed while nobody was looking counts from when it passed.
    private function laisserJouerLIa(): void {
        if($this->attendUneReponse()){
            if(time() < $this->echeance){
                return;
            }
            foreach($this->camps as $cote => $camp){
                if($camp['commande'] === self::ATTENTE){
                    $this->camps[$cote]['commande'] = self::AUTO;
                }
            }
            $this->commencer($this->echeance);
        }
        while(!$this->combat->estFini()){
            $cote = $this->combat->coteQuiJoue();
            $commande = $this->camps[$cote]['commande'];
            if($commande === self::JOUEUR && !$this->combat->peutAgir()){
                $this->jouerPuisAttendre(fn() => $this->combat->jouer(CombatParTours::ATTENTE, null));
                continue;
            }
            if($commande !== self::IA && $this->secondesRestantes() > 0){
                return;
            }
            if($commande === self::JOUEUR){
                $this->manquerUnTour($cote);
            }
            $this->jouerPuisAttendre(fn() => $this->combat->jouerParIa());
        }
    }

    private function commencer(int $instant): void {
        $this->echeance = $instant + self::SECONDES_PAR_ORDRE + $this->combat->nombreDEvenements() * self::SECONDES_PAR_EVENEMENT;
    }

    private function manquerUnTour(string $cote): void {
        $this->camps[$cote]['tours_manques']++;
        if($this->camps[$cote]['tours_manques'] >= self::TOURS_MANQUES_MAXIMUM){
            $this->camps[$cote]['commande'] = self::AUTO;
        }
        $this->echeance += self::SECONDES_PAR_ORDRE;
    }

    // The next order waits until the page has shown what was just played.
    private function jouerPuisAttendre(callable $coup): void {
        $avant = count($this->combat->evenements());
        $coup();
        $this->echeance += (count($this->combat->evenements()) - $avant) * self::SECONDES_PAR_EVENEMENT;
    }

    private function jouerPour(string $cote, int $coup, string $ordre, ?string $cible): ?string {
        if($this->attendUneReponse()){
            return 'L\'adversaire n\'a pas encore répondu.';
        }
        if($this->camps[$cote]['commande'] !== self::JOUEUR){
            return 'Reprenez d\'abord les commandes.';
        }
        if($this->combat->coups() !== $coup || $this->combat->coteQuiJoue() !== $cote){
            return self::MESSAGE_DEJA_JOUE;
        }
        $refus = $this->combat->refus($ordre, $cible);
        if($refus !== null){
            return $refus;
        }
        $this->camps[$cote]['tours_manques'] = 0;
        $this->echeance = time() + self::SECONDES_PAR_ORDRE;
        $this->jouerPuisAttendre(fn() => $this->combat->jouer($ordre, $cible));
        return null;
    }

    // Nobody watches a battle played by the AI alone: its report is enough.
    private function estRegarde(): bool {
        return array_unique(array_column($this->camps, 'commande')) !== array(self::IA);
    }

    private function enregistrer(bool $regarde): void {
        $db = MyPDO::getInstance();
        $fin = $this->combat->estFini() ? Tools::now() : null;
        $query = "UPDATE affrontement SET etat=?, echeance=?, fin=? WHERE id=?";
        $db->query($query,json_encode($this->combat->exporter()),Tools::formatDate($this->echeance),$fin,$this->id);
        foreach($this->camps as $cote => $camp){
            $query = "UPDATE affrontement_camp SET commande=?, tours_manques=? WHERE id_affrontement=? AND cote=?";
            $db->query($query,$camp['commande'],$camp['tours_manques'],$this->id,$cote);
        }
        if($regarde){
            self::enregistrerLesEvenements($this->id, $this->combat);
        }
    }

    private static function enregistrerLesEvenements(int $id, CombatParTours $combat): void {
        foreach($combat->evenements() as $evenement){
            $query = "INSERT INTO affrontement_evenement (id_affrontement, numero, contenu) VALUES (?,?,?)";
            MyPDO::getInstance()->query($query,$id,$evenement['numero'],json_encode($evenement));
        }
    }

    // Losses, wrecks, planets taken: each kind of battle knows what follows, and what it tells each side.
    private function conclure(): void {
        $resultat = $this->combat->resultat();
        $rapports = match($this->suite){
            self::ENTRAINEMENT => Escarmouche::terminer($this->contexte, $resultat),
            self::ORBITE => Combat::terminerOrbite($this->contexte, $resultat),
            self::BLOCUS => Combat::terminerBlocus($this->contexte, $resultat),
            self::BLOCUS_IA => Ia::terminerBlocus($this->contexte, $resultat),
            self::ASSAUT => Combat::terminerAssaut($this->contexte, $resultat),
            self::ATTAQUE_IA => Ia::terminerAttaque($this->contexte, $resultat),
            self::REPRISE_IA => Ia::terminerReprise($this->contexte, $resultat),
        };
        foreach($rapports as $cote => $rapport){
            $rapport['combat']['gauche'] = $cote;
            $rapport['lieu'] = $this->lieu;
            $rapport['entrainement'] = $this->suite === self::ENTRAINEMENT;
            $rapport['id_planete'] = $this->contexte['planete'] ?? null;
            $rapport['creato'] = Tools::now();
            $query = "UPDATE affrontement_camp SET rapport=? WHERE id_affrontement=? AND cote=? AND id_joueur IS NOT NULL";
            MyPDO::getInstance()->query($query,json_encode($rapport),$this->id,$cote);
        }
        MyPDO::getInstance()->query("UPDATE affrontement SET conclu=1 WHERE id=?",$this->id);
        self::oublierLesCombatsLus();
    }

    // Whoever was away reads the report at the next visit.
    public static function remettreLesRapports(Joueur $joueur): void {
        $db = MyPDO::getInstance();
        $query = "SELECT id_affrontement, cote, rapport FROM affrontement_camp WHERE id_joueur=? AND rapport IS NOT NULL ORDER BY id_affrontement";
        $lignes = $db->query($query,$joueur->id);
        foreach($lignes as $ligne){
            $db->query("UPDATE affrontement_camp SET rapport=NULL WHERE id_affrontement=? AND cote=? AND rapport IS NOT NULL",$ligne->id_affrontement,$ligne->cote);
            if($db->lastRowCount === 1){
                Tools::addRapport(json_decode($ligne->rapport, true));
            }
        }
        if(count($lignes) > 0){
            self::oublierLesCombatsLus();
        }
    }

    // A battle that has just ended is not concluded yet: its reports are still being written.
    private static function oublierLesCombatsLus(): void {
        $db = MyPDO::getInstance();
        $query = "SELECT id FROM affrontement WHERE conclu=1 AND id NOT IN (SELECT id_affrontement FROM affrontement_camp WHERE rapport IS NOT NULL)";
        foreach($db->query($query) as $ligne){
            self::effacer((int) $ligne->id);
        }
    }

    // An account that starts again leaves its battles unfinished; the reports of the others stay.
    public static function abandonner(Joueur $joueur): void {
        $db = MyPDO::getInstance();
        $query = "SELECT a.id FROM affrontement a JOIN affrontement_camp c ON c.id_affrontement=a.id WHERE c.id_joueur=? AND a.fin IS NULL";
        foreach($db->query($query,$joueur->id) as $ligne){
            self::effacer((int) $ligne->id);
        }
        $db->query("UPDATE affrontement_camp SET rapport=NULL WHERE id_joueur=?",$joueur->id);
        self::oublierLesCombatsLus();
    }

    private static function effacer(int $id): void {
        $db = MyPDO::getInstance();
        $db->query("DELETE FROM affrontement_evenement WHERE id_affrontement=?",$id);
        $db->query("DELETE FROM affrontement_camp WHERE id_affrontement=?",$id);
        $db->query("DELETE FROM affrontement WHERE id=?",$id);
    }

    private function coteDe(Joueur $joueur): ?string {
        foreach($this->camps as $cote => $camp){
            if($camp['id_joueur'] === $joueur->id){
                return $cote;
            }
        }
        return null;
    }

}
