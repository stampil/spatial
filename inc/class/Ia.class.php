<?php

class Ia {

    const CAMPS = array(Camp::PIRATES, Camp::EMPIRE, Camp::REBELLION);
    const DECISION_SECONDES = Planete::SECONDS_PER_HOUR;
    const PLANETES_PAR_PASSAGE = 5;
    const CHASSEURS_MINIMUM_ENVOI = 2;
    const CHASSEURS_AVEC_DIRIGEANT = 6;
    const PART_ENVOYEE_POURCENT = 50;
    const BLOCUS_HEURES = 6;
    const RAID_MENE_PAR_UN_HEROS_POURCENT = 25;
    const TROUPES_PAR_CHAR = 4;
    const DEFENSE_PAR_CHASSEUR = 5;
    const CORRUPTION_POURCENT = 10;
    const PERCENT = 100;

    public static function jouer(): void {
        self::resoudreArrivees();
        self::leverLesBlocusAnciens();
        Corruption::guerirLIa();
        foreach(self::planetesADecider() as $ligne){
            if(self::reserverDecision((int) $ligne->id)){
                self::decider(new Planete((int) $ligne->id));
            }
        }
    }

    public static function sourceLaPlusProche(Joueur $joueur, Planete $cible, array $camps = self::CAMPS): ?object {
        $camps = array_values(array_filter($camps, fn($camp) => !Camp::sontAllies($camp, $joueur->id_camp)));
        $marques = MyPDO::marques($camps);
        $query = "SELECT p.id, p.nom, p.slot, p.id_camp FROM planete p JOIN systeme s ON s.id=p.id_systeme
            WHERE p.gouverneur=0 AND p.id_camp IN ($marques) AND p.bouclier+p.canon>0
            ORDER BY (s.x-?)*(s.x-?)+(s.y-?)*(s.y-?), p.id LIMIT 1";
        $x = $cible->systeme->x;
        $y = $cible->systeme->y;
        $ret = MyPDO::getInstance()->query($query,...array_merge($camps, array($x, $x, $y, $y)));
        return $ret[0] ?? null;
    }

    public static function enRoute(): array {
        return MyPDO::getInstance()->query("SELECT * FROM trajet_ia WHERE arrivee>? ORDER BY arrivee",Tools::now());
    }

    public static function briserBlocus(Joueur $joueur, Planete $planete, array $suivants): void {
        $camp = new Camp((int) $planete->camp_adverse);
        $assiegeante = Combat::armee($camp->nom, $camp->id, Combat::flotteIA(array(Vaisseau::CHASSEUR => $planete->flotte_adverse), $camp->id), 0, array());
        $assiegeante['fuite'] = $planete->blocus_source !== null;
        $combat = CombatSpatial::engager('Blocus '.$camp->nom.' sur '.$planete->nomComplet(), array(
            Combat::ATTAQUANT => Combat::armeeDuJoueur($joueur, $planete, Combat::bonusDefenseur($planete)),
            Combat::DEFENSEUR => $assiegeante,
        ), Combat::ATTAQUANT, $planete->zone);
        $contexte = array('joueur' => $joueur->id, 'planete' => $planete->id, 'suivants' => $suivants);
        Affrontement::ouvrir($combat, Affrontement::BLOCUS_IA, $contexte, $planete->id, array(Combat::ATTAQUANT => $joueur->id, Combat::DEFENSEUR => null));
    }

    public static function terminerBlocus(array $contexte, array $bataille): array {
        $joueur = new Joueur($contexte['joueur']);
        $planete = new Planete($contexte['planete']);
        Vaisseau::enregistrerCombat($bataille['flottes'][Combat::ATTAQUANT], $bataille['morts'][Combat::ATTAQUANT]);
        Station::enregistrerCombat($planete, $bataille['flottes'][Combat::ATTAQUANT][Vaisseau::STATION]);
        $restants = $bataille['survivants'][Combat::DEFENSEUR][Vaisseau::CHASSEUR];
        $db = MyPDO::getInstance();
        if($bataille['vainqueur'] === Combat::ATTAQUANT){
            $joueur->crediter($bataille['epaves']);
        }
        if($bataille['fuite'][Combat::ATTAQUANT]){
            Combat::faireFuirLesDefenseurs($planete);
        }
        if($bataille['fuite'][Combat::DEFENSEUR]){
            self::lancer((int) $planete->camp_adverse, $planete, new Planete($planete->blocus_source), $restants, 0);
            $restants = 0;
        }
        if($restants === 0){
            $db->query("UPDATE planete SET flotte_adverse=0, camp_adverse=NULL, blocus_source=NULL, blocus_debut=NULL WHERE id=?",$planete->id);
            Tools::addMessagePour($joueur->id, 'Blocus levé sur '.$planete->nomComplet().'.');
        }
        else{
            $db->query("UPDATE planete SET flotte_adverse=? WHERE id=?",$restants,$planete->id);
        }
        Journal::ajouter($joueur->id, $bataille['bilan']);
        Combat::chasserLeSuivant($joueur, new Planete($planete->id), $contexte['suivants']);
        return array(Combat::ATTAQUANT => $bataille['rapport']);
    }

    private static function planetesADecider(): array {
        $marques = MyPDO::marques(self::CAMPS);
        $query = "SELECT id FROM planete
            WHERE gouverneur=0 AND id_camp IN ($marques) AND (ia_decision IS NULL OR ia_decision<=?)
            AND id_systeme NOT IN (SELECT id_systeme_voisin FROM joueur WHERE etape_tuto<? AND id_systeme_voisin IS NOT NULL)
            AND id NOT IN (" . Affrontement::PLANETES_EN_COMBAT . ")
            ORDER BY ia_decision, id LIMIT " . self::PLANETES_PAR_PASSAGE;
        return MyPDO::getInstance()->query($query,...array_merge(self::CAMPS, array(self::limiteDeDecision(), Joueur::TUTO_END_STEP)));
    }

    private static function limiteDeDecision(): string {
        return Tools::formatDate(time() - dureeDuJeu(self::DECISION_SECONDES));
    }

    private static function reserverDecision(int $planeteId): bool {
        $db = MyPDO::getInstance();
        $db->query("UPDATE planete SET ia_decision=? WHERE id=? AND (ia_decision IS NULL OR ia_decision<=?)",Tools::now(),$planeteId,self::limiteDeDecision());
        return $db->lastRowCount === 1;
    }

    private static function corrompre(Planete $source): void {
        if($source->id_camp !== Camp::PIRATES || random_int(1, self::PERCENT) > self::CORRUPTION_POURCENT){
            return;
        }
        $cible = self::cible($source, "AND p.corruption IS NULL", array());
        if($cible !== null){
            Corruption::installer($cible, Corruption::PAR_IA, Corruption::GENRES_IA[random_int(0, count(Corruption::GENRES_IA) - 1)]);
        }
    }

    private static function decider(Planete $source): void {
        self::corrompre($source);
        if(self::trajetEnCoursDepuis($source)){
            return;
        }
        if($source->flotte_ia < self::CHASSEURS_MINIMUM_ENVOI){
            self::tenterUnRaid($source);
            return;
        }
        $cible = self::cibleDeReprise($source);
        $troupes = intdiv($source->troupes * self::PART_ENVOYEE_POURCENT, self::PERCENT);
        if($cible === null){
            $cible = self::cibleDeRaid($source);
            $troupes = 0;
        }
        if($cible === null){
            return;
        }
        $chasseurs = max(self::CHASSEURS_MINIMUM_ENVOI, intdiv($source->flotte_ia * self::PART_ENVOYEE_POURCENT, self::PERCENT));
        self::envoyer($source, $cible, $chasseurs, $troupes);
    }

    // Rebels keep no fleet on their planets: a handful of troops slips in without one.
    private static function tenterUnRaid(Planete $source): void {
        $troupes = min(Combat::RAID_UNITES_MAXIMUM, intdiv($source->troupes * self::PART_ENVOYEE_POURCENT, self::PERCENT));
        if($source->id_camp !== Camp::REBELLION || $troupes === 0){
            return;
        }
        $cible = self::cibleDeReprise($source);
        if($cible !== null && $cible->nb_bouclier_planetaire === 0){
            self::envoyer($source, $cible, 0, $troupes);
        }
    }

    private static function trajetEnCoursDepuis(Planete $source): bool {
        $query = "SELECT COUNT(*) AS nombre FROM trajet_ia WHERE id_depart=?";
        return MyPDO::getInstance()->compter($query,$source->id) > 0;
    }

    private static function cibleDeReprise(Planete $source): ?Planete {
        return self::cible($source, "AND p.camp_origine=?", array($source->id_camp));
    }

    private static function cibleDeRaid(Planete $source): ?Planete {
        return self::cible($source, "", array());
    }

    private static function cible(Planete $source, string $condition, array $valeurs): ?Planete {
        $query = "SELECT p.id FROM planete p JOIN joueur j ON j.id=p.gouverneur
            WHERE p.id_systeme=? AND j.fin_tuto<=? AND (j.id_camp<>? OR j.id_camp=" . Camp::PIRATES . ") AND p.flotte_adverse=0 " . $condition . "
            AND p.id NOT IN (SELECT id_destination FROM trajet_ia WHERE id_camp=?)
            ORDER BY p.id LIMIT 1";
        $finDeProtection = Tools::formatDate(time() - Joueur::PROTECTION_APRES_TUTO_SECONDES);
        return self::premiere(MyPDO::getInstance()->query($query,...array_merge(array($source->id_systeme, $finDeProtection, $source->id_camp), $valeurs, array($source->id_camp))));
    }

    private static function premiere(array $lignes): ?Planete {
        return count($lignes) === 0 ? null : new Planete((int) $lignes[0]->id);
    }

    private static function envoyer(Planete $source, Planete $cible, int $chasseurs, int $troupes): void {
        $db = MyPDO::getInstance();
        $query = "UPDATE planete SET flotte_ia=flotte_ia-?, troupes=troupes-?, defense_maj=COALESCE(defense_maj, ?) WHERE id=? AND flotte_ia>=? AND troupes>=?";
        $db->query($query,$chasseurs,$troupes,Tools::now(),$source->id,$chasseurs,$troupes);
        if($db->lastRowCount !== 1){
            return;
        }
        self::lancer((int) $source->id_camp, $source, $cible, $chasseurs, $troupes);
    }

    private static function lancer(int $camp, Planete $depart, Planete $destination, int $chasseurs, int $troupes): void {
        $base = Vaisseau::secondesDeBase($depart, $destination);
        $duree = Vaisseau::dureeEntre(Vaisseau::CHASSEUR, $base, 0, false);
        if($troupes > 0){
            $duree = max($duree, Vaisseau::dureeEntre(Vaisseau::TROUPE, $base, 0, false));
        }
        $query = "INSERT INTO trajet_ia (id_camp,id_depart,id_destination,chasseurs,troupes,heros,depart,arrivee) VALUES (?,?,?,?,?,?,?,?)";
        MyPDO::getInstance()->query($query,$camp,$depart->id,$destination->id,$chasseurs,$troupes,Heros::tirerPourIa($camp, $chasseurs),Tools::now(),Tools::nowPlus($duree));
    }

    private static function resoudreArrivees(): void {
        $db = MyPDO::getInstance();
        foreach($db->query("SELECT * FROM trajet_ia WHERE arrivee<=? AND id_destination NOT IN (" . Affrontement::PLANETES_EN_COMBAT . ") ORDER BY arrivee",Tools::now()) as $trajet){
            $db->query("DELETE FROM trajet_ia WHERE id=?",$trajet->id);
            if($db->lastRowCount === 1){
                self::arriver($trajet);
            }
        }
    }

    private static function arriver(object $trajet): void {
        $cible = new Planete((int) $trajet->id_destination);
        $contexte = array(
            'camp' => (int) $trajet->id_camp,
            'depart' => (int) $trajet->id_depart,
            'planete' => $cible->id,
            'chasseurs' => (int) $trajet->chasseurs,
            'troupes' => (int) $trajet->troupes,
            'heros' => $trajet->heros,
        );
        if($cible->gouverneur === 0){
            self::renforcer($cible, $contexte);
            return;
        }
        if($contexte['camp'] !== Camp::REBELLION || $contexte['troupes'] === 0 || $contexte['troupes'] > Combat::RAID_UNITES_MAXIMUM){
            self::attaquer($cible, $contexte);
            return;
        }
        if(Combat::raidIntercepte($cible) || !self::reprendre($cible, $contexte, true)){
            if($contexte['chasseurs'] === 0){
                $texte = 'Un raid '.Camp::nomDe($contexte['camp']).' a été arrêté sur '.$cible->nomComplet().'.';
                Tools::addInfoPour($cible->gouverneur, 'Raid repoussé', $texte, Combat::ILLUSTRATION_ATTAQUE_REPOUSSEE, $cible->id_camp, idPlanete: $cible->id);
            }
            self::continuerSansTroupes($cible, $contexte);
        }
    }

    // The raid has failed: the fighters that came along attack the orbit.
    private static function continuerSansTroupes(Planete $cible, array $contexte): void {
        $contexte['troupes'] = 0;
        if($contexte['chasseurs'] === 0){
            self::pleurerLesHeros($cible, $contexte);
            return;
        }
        self::attaquer($cible, $contexte);
    }

    // Nobody came back from the attack, its heroes neither.
    private static function pleurerLesHeros(Planete $cible, array $contexte): void {
        Victoire::siDirigeantIaTombe(Heros::fichesIa($contexte['heros']), $contexte['camp'], $cible->id_camp);
    }

    // The planet has no governor any more: the trip only helps when the camp still holds it.
    private static function renforcer(Planete $cible, array $contexte): void {
        if($cible->id_camp === $contexte['camp']){
            $query = "UPDATE planete SET flotte_ia=flotte_ia+?, troupes=troupes+? WHERE id=?";
            MyPDO::getInstance()->query($query,$contexte['chasseurs'],$contexte['troupes'],$cible->id);
        }
    }

    private static function attaquer(Planete $cible, array $contexte): void {
        $camp = new Camp($contexte['camp']);
        $heros = Heros::fichesIa($contexte['heros']);
        $nomAttaquant = $camp->nom;
        if(count($heros) > 0){
            $nomAttaquant .= ' (avec '.$heros[0]['nom'].')';
        }
        $flotte = Combat::flotteIA(array(Vaisseau::CHASSEUR => $contexte['chasseurs']), $camp->id);
        $armees = array(
            Combat::ATTAQUANT => Combat::armee($nomAttaquant, $camp->id, $flotte, 0, $heros),
            Combat::DEFENSEUR => Combat::armeeDuJoueur(new Joueur($cible->gouverneur), $cible, Combat::bonusDefenseur($cible)),
        );
        $armees[Combat::ATTAQUANT]['fuite'] = true;
        $combat = CombatSpatial::engager('Attaque '.$camp->nom.' sur '.$cible->nomComplet(), $armees, Combat::DEFENSEUR, $cible->zone);
        $joueurs = array(Combat::ATTAQUANT => null, Combat::DEFENSEUR => $cible->gouverneur);
        Affrontement::ouvrir($combat, Affrontement::ATTAQUE_IA, $contexte, $cible->id, $joueurs);
    }

    public static function terminerAttaque(array $contexte, array $bataille): array {
        $cible = new Planete($contexte['planete']);
        $flotte = $bataille['flottes'][Combat::DEFENSEUR];
        Vaisseau::enregistrerCombat($flotte, $bataille['morts'][Combat::DEFENSEUR]);
        Station::enregistrerCombat($cible, $flotte[Vaisseau::STATION]);
        if($bataille['fuite'][Combat::DEFENSEUR]){
            Combat::faireFuirLesDefenseurs($cible);
        }
        Journal::ajouter($cible->gouverneur, $bataille['bilan']);
        $contexte['chasseurs'] = $bataille['survivants'][Combat::ATTAQUANT][Vaisseau::CHASSEUR];
        if($bataille['vainqueur'] !== Combat::ATTAQUANT || $contexte['chasseurs'] === 0){
            (new Joueur($cible->gouverneur))->crediter($bataille['epaves']);
            if($contexte['chasseurs'] === 0){
                self::pleurerLesHeros($cible, $contexte);
            }
            elseif($bataille['fuite'][Combat::ATTAQUANT]){
                self::lancer($contexte['camp'], $cible, new Planete($contexte['depart']), $contexte['chasseurs'], $contexte['troupes']);
            }
        }
        else{
            self::exploiterLaVictoire($cible, $contexte);
        }
        return array(Combat::DEFENSEUR => $bataille['rapport']);
    }

    // The orbit is won: the fighters strike the defence, then the troops land, or the fleet stays above the planet.
    private static function exploiterLaVictoire(Planete $cible, array $contexte): void {
        $defenseTombee = self::frapperLaDefense($cible, new Camp($contexte['camp']), $contexte['chasseurs'] * self::DEFENSE_PAR_CHASSEUR);
        if($contexte['troupes'] === 0 || !$defenseTombee || !self::reprendre($cible, $contexte, false)){
            self::poserLeBlocus($cible, $contexte);
        }
    }

    // Returns true when neither shield nor cannon is left to stop a landing.
    private static function frapperLaDefense(Planete $cible, Camp $camp, int $force): bool {
        list($bouclier, $canon) = Combat::infliger($force, $cible->bouclier, $cible->canon);
        MyPDO::getInstance()->query("UPDATE planete SET bouclier=?, canon=? WHERE id=?",$bouclier,$canon,$cible->id);
        Combat::prevenirLeGouverneur($cible, Combat::defensesTombees($cible, $bouclier, $canon), 'une attaque '.$camp->nom);
        return $bouclier + $canon === 0;
    }

    private static function poserLeBlocus(Planete $cible, array $contexte): void {
        $query = "UPDATE planete SET flotte_adverse=flotte_adverse+?, camp_adverse=?, blocus_source=?, blocus_debut=COALESCE(blocus_debut, ?) WHERE id=?";
        MyPDO::getInstance()->query($query,$contexte['chasseurs'],$contexte['camp'],$contexte['depart'],Tools::now(),$cible->id);
        if($cible->flotte_adverse === 0){
            $cible->annoncerBlocus(Camp::nomDe($contexte['camp']), $contexte['camp']);
        }
    }

    // Returns false when the troops cannot even land.
    private static function reprendre(Planete $cible, array $contexte, bool $raid): bool {
        if($cible->nb_bouclier_planetaire > 0 || $cible->camp_origine !== $contexte['camp'] || (new Joueur($cible->gouverneur))->estEpargneParLesIa()){
            return false;
        }
        $camp = new Camp($contexte['camp']);
        $unites = array_merge(
            Assaut::unites(Vaisseau::TROUPE, $camp->id, $contexte['troupes'], Assaut::SOURCE_GARNISON),
            Assaut::unites(Vaisseau::CHAR_LOURD, $camp->id, intdiv($contexte['troupes'], self::TROUPES_PAR_CHAR), Assaut::SOURCE_PASSAGERE)
        );
        $bataillons = array(
            Combat::ATTAQUANT => Assaut::bataillon($camp->nom, $camp->id, $unites, Heros::fichesIa($contexte['heros']), 0, array()),
            Combat::DEFENSEUR => Combat::bataillonDefenseur($cible),
        );
        $contexte['raid'] = $raid;
        $contexte['titre'] = ($raid ? 'Raid ' : 'Débarquement ').$camp->nom.' sur '.$cible->nomComplet();
        $contexte['bataillons'] = Combat::bataillonsEngages($bataillons);
        $combat = CombatAuSol::engager($contexte['titre'], $bataillons, Assaut::terrain($cible), Assaut::base($cible), array('raids' => 0, 'capitaux' => 0), false);
        $joueurs = array(Combat::ATTAQUANT => null, Combat::DEFENSEUR => $cible->gouverneur);
        Affrontement::ouvrir($combat, Affrontement::REPRISE_IA, $contexte, $cible->id, $joueurs);
        return true;
    }

    public static function terminerReprise(array $contexte, array $assaut): array {
        $cible = new Planete($contexte['planete']);
        $nomDuCamp = Camp::nomDe($contexte['camp']);
        $bilan = $nomDuCamp.' a échoué à reprendre '.$cible->nomComplet().'.'.Combat::bilanDesRuines($assaut);
        Combat::affaiblirLaDefense($cible, $contexte['bataillons'][Combat::DEFENSEUR], $assaut);
        $gouverneur = new Joueur($cible->gouverneur);
        if($assaut['conquete'] && !$gouverneur->estEpargneParLesIa()){
            $gouverneur->noterUnePerteFaceAUneIa();
            $cible->reprendreParIa($contexte['camp'], count($assaut['survivants'][Combat::ATTAQUANT]), $contexte['chasseurs']);
            $bilan = $cible->nomComplet().' a été reprise par '.$nomDuCamp.'.'.Combat::sortDesMeneurs($contexte['bataillons'], true);
            Tools::addInfoPour($cible->gouverneur, 'Planète reprise', $bilan, Planete::ILLUSTRATION_REPRISE, $contexte['camp'], idPlanete: $cible->id);
        }
        elseif($contexte['raid']){
            self::continuerSansTroupes($cible, $contexte);
        }
        else{
            self::poserLeBlocus($cible, $contexte);
        }
        Journal::ajouter($cible->gouverneur, $bilan);
        return array(Combat::DEFENSEUR => Combat::rapportAuSol($contexte['titre'], $assaut, $bilan));
    }

    private static function leverLesBlocusAnciens(): void {
        $db = MyPDO::getInstance();
        $query = "SELECT id FROM planete WHERE flotte_adverse>0 AND blocus_debut<=? AND id NOT IN (" . Affrontement::PLANETES_EN_COMBAT . ")";
        foreach($db->query($query,Tools::formatDate(time() - dureeDuJeu(self::BLOCUS_HEURES * Planete::SECONDS_PER_HOUR))) as $ligne){
            $planete = new Planete((int) $ligne->id);
            $query = "UPDATE planete SET flotte_adverse=0, camp_adverse=NULL, blocus_source=NULL, blocus_debut=NULL WHERE id=? AND flotte_adverse=?";
            $db->query($query,$planete->id,$planete->flotte_adverse);
            if($db->lastRowCount !== 1){
                continue;
            }
            if($planete->blocus_source !== null){
                self::lancer((int) $planete->camp_adverse, $planete, new Planete($planete->blocus_source), $planete->flotte_adverse, 0);
            }
            $campAdverse = new Camp((int) $planete->camp_adverse);
            $texte = 'La flotte '.$campAdverse->nom.' quitte '.$planete->nomComplet().'.';
            Tools::addInfoPour($planete->gouverneur, 'Blocus levé', $texte, Planete::ILLUSTRATION_BLOCUS_LEVE, $planete->camp_adverse, idPlanete: $planete->id);
        }
    }

}
