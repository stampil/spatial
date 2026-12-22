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
        $marques = implode(',', array_fill(0, count($camps), '?'));
        $query = "SELECT p.id, p.nom, p.slot, p.id_camp FROM " . MyPDO::DB_FLAG . "planete p JOIN " . MyPDO::DB_FLAG . "systeme s ON s.id=p.id_systeme
            WHERE p.gouverneur=0 AND p.id_camp IN ($marques) AND p.bouclier+p.canon>0
            ORDER BY (s.x-?)*(s.x-?)+(s.y-?)*(s.y-?), p.id LIMIT 1";
        $x = $cible->systeme->x;
        $y = $cible->systeme->y;
        $ret = MyPDO::getInstance()->query($query,...array_merge($camps, array($x, $x, $y, $y)));
        return $ret[0] ?? null;
    }

    public static function enRoute(): array {
        return MyPDO::getInstance()->query("SELECT * FROM " . MyPDO::DB_FLAG . "trajet_ia WHERE arrivee>? ORDER BY arrivee",Tools::now());
    }

    public static function briserBlocus(Joueur $joueur, Planete $planete): void {
        $camp = new Camp((int) $planete->camp_adverse);
        $bataille = Bataille::livrer('Blocus '.$camp->nom.' sur '.$planete->nom, array(
            Combat::ATTAQUANT => Combat::armeeDuJoueur($joueur, $planete, Combat::bonusDefenseur($planete)),
            Combat::DEFENSEUR => Combat::armee($camp->nom, $camp->id, Combat::flotteIA(array(Vaisseau::CHASSEUR => $planete->flotte_adverse)), 0, array()),
        ), Combat::ATTAQUANT, $planete->zone);
        Vaisseau::enregistrerCombat($bataille['flottes'][Combat::ATTAQUANT], $bataille['morts'][Combat::ATTAQUANT]);
        Station::enregistrerCombat($planete, $bataille['flottes'][Combat::ATTAQUANT][Vaisseau::STATION]);
        $restants = $bataille['survivants'][Combat::DEFENSEUR][Vaisseau::CHASSEUR];
        $db = MyPDO::getInstance();
        if($bataille['vainqueur'] === Combat::ATTAQUANT){
            $joueur->crediter($bataille['epaves']);
        }
        if($restants === 0){
            $db->query("UPDATE " . MyPDO::DB_FLAG . "planete SET flotte_adverse=0, camp_adverse=NULL, blocus_source=NULL, blocus_debut=NULL WHERE id=?",$planete->id);
            Tools::addMessage('Blocus levé sur '.$planete->nom.'.');
        }
        else{
            $db->query("UPDATE " . MyPDO::DB_FLAG . "planete SET flotte_adverse=? WHERE id=?",$restants,$planete->id);
        }
        Tools::addMessage($bataille['bilan']);
        Tools::addRapport($bataille['rapport']);
    }

    private static function planetesADecider(): array {
        $marques = implode(',', array_fill(0, count(self::CAMPS), '?'));
        $query = "SELECT id FROM " . MyPDO::DB_FLAG . "planete
            WHERE gouverneur=0 AND id_camp IN ($marques) AND (ia_decision IS NULL OR ia_decision<=?)
            AND id_systeme NOT IN (SELECT id_systeme_voisin FROM " . MyPDO::DB_FLAG . "joueur WHERE etape_tuto<? AND id_systeme_voisin IS NOT NULL)
            ORDER BY ia_decision, id LIMIT " . self::PLANETES_PAR_PASSAGE;
        return MyPDO::getInstance()->query($query,...array_merge(self::CAMPS, array(self::limiteDeDecision(), Joueur::TUTO_END_STEP)));
    }

    private static function limiteDeDecision(): string {
        return Tools::formatDate(time() - dureeDuJeu(self::DECISION_SECONDES));
    }

    private static function reserverDecision(int $planeteId): bool {
        $db = MyPDO::getInstance();
        $db->query("UPDATE " . MyPDO::DB_FLAG . "planete SET ia_decision=? WHERE id=? AND (ia_decision IS NULL OR ia_decision<=?)",Tools::now(),$planeteId,self::limiteDeDecision());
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
        ArmeUltime::armerParLIa($source);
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
        $query = "SELECT COUNT(*) AS nombre FROM " . MyPDO::DB_FLAG . "trajet_ia WHERE id_depart=?";
        return (int) MyPDO::getInstance()->query($query,$source->id)[0]->nombre > 0;
    }

    private static function cibleDeReprise(Planete $source): ?Planete {
        return self::cible($source, "AND p.camp_origine=?", array($source->id_camp));
    }

    private static function cibleDeRaid(Planete $source): ?Planete {
        return self::cible($source, "", array());
    }

    private static function cible(Planete $source, string $condition, array $valeurs): ?Planete {
        $query = "SELECT p.id FROM " . MyPDO::DB_FLAG . "planete p JOIN " . MyPDO::DB_FLAG . "joueur j ON j.id=p.gouverneur
            WHERE p.id_systeme=? AND j.fin_tuto<=? AND (j.id_camp<>? OR j.id_camp=" . Camp::PIRATES . ") AND p.flotte_adverse=0 " . $condition . "
            AND p.id NOT IN (SELECT id_destination FROM " . MyPDO::DB_FLAG . "trajet_ia WHERE id_camp=?)
            ORDER BY p.id LIMIT 1";
        $finDeProtection = Tools::formatDate(time() - Joueur::PROTECTION_APRES_TUTO_SECONDES);
        return self::premiere(MyPDO::getInstance()->query($query,...array_merge(array($source->id_systeme, $finDeProtection, $source->id_camp), $valeurs, array($source->id_camp))));
    }

    private static function premiere(array $lignes): ?Planete {
        return count($lignes) === 0 ? null : new Planete((int) $lignes[0]->id);
    }

    private static function envoyer(Planete $source, Planete $cible, int $chasseurs, int $troupes): void {
        $db = MyPDO::getInstance();
        $query = "UPDATE " . MyPDO::DB_FLAG . "planete SET flotte_ia=flotte_ia-?, troupes=troupes-?, defense_maj=COALESCE(defense_maj, ?) WHERE id=? AND flotte_ia>=? AND troupes>=?";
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
        $query = "INSERT INTO " . MyPDO::DB_FLAG . "trajet_ia (id_camp,id_depart,id_destination,chasseurs,troupes,heros,depart,arrivee) VALUES (?,?,?,?,?,?,?,?)";
        MyPDO::getInstance()->query($query,$camp,$depart->id,$destination->id,$chasseurs,$troupes,Heros::tirerPourIa($camp, $chasseurs),Tools::now(),Tools::nowPlus($duree));
    }

    private static function resoudreArrivees(): void {
        $db = MyPDO::getInstance();
        foreach($db->query("SELECT * FROM " . MyPDO::DB_FLAG . "trajet_ia WHERE arrivee<=? ORDER BY arrivee",Tools::now()) as $trajet){
            $db->query("DELETE FROM " . MyPDO::DB_FLAG . "trajet_ia WHERE id=?",$trajet->id);
            if($db->lastRowCount === 1){
                self::arriver($trajet);
            }
        }
    }

    private static function arriver(object $trajet): void {
        $cible = new Planete((int) $trajet->id_destination);
        $camp = new Camp((int) $trajet->id_camp);
        if($cible->gouverneur === 0){
            if($cible->id_camp === $camp->id){
                $query = "UPDATE " . MyPDO::DB_FLAG . "planete SET flotte_ia=flotte_ia+?, troupes=troupes+? WHERE id=?";
                MyPDO::getInstance()->query($query,(int) $trajet->chasseurs,(int) $trajet->troupes,$cible->id);
            }
            return;
        }
        $defenseur = new Joueur($cible->gouverneur);
        $heros = Heros::fichesIa($trajet->heros);
        $troupes = (int) $trajet->troupes;
        if($camp->id === Camp::REBELLION && $troupes > 0 && $troupes <= Combat::RAID_UNITES_MAXIMUM){
            if(!Combat::raidIntercepte($cible) && self::reprendre($cible, $camp, $troupes, (int) $trajet->chasseurs, $heros)){
                return;
            }
            $troupes = 0;
            if((int) $trajet->chasseurs === 0){
                Tools::addInfoPour($defenseur->id, 'Raid repoussé', 'Un raid '.$camp->nom.' a été arrêté sur '.$cible->nom.'.', Combat::ILLUSTRATION_ATTAQUE_REPOUSSEE, $defenseur->id_camp);
                Victoire::siDirigeantIaTombe($heros, $camp->id, $defenseur->id_camp);
                return;
            }
        }
        $bataille = Bataille::livrer('Attaque '.$camp->nom.' sur '.$cible->nom, array(
            Combat::ATTAQUANT => Combat::armee(count($heros) === 0 ? $camp->nom : $camp->nom.' (avec '.$heros[0]['nom'].')', $camp->id, Combat::flotteIA(array(Vaisseau::CHASSEUR => (int) $trajet->chasseurs)), 0, $heros),
            Combat::DEFENSEUR => Combat::armeeDuJoueur($defenseur, $cible, Combat::bonusDefenseur($cible)),
        ), Combat::DEFENSEUR, $cible->zone);
        Vaisseau::enregistrerCombat($bataille['flottes'][Combat::DEFENSEUR], $bataille['morts'][Combat::DEFENSEUR]);
        Station::enregistrerCombat($cible, $bataille['flottes'][Combat::DEFENSEUR][Vaisseau::STATION]);
        Journal::ajouter($defenseur->id, $bataille['bilan']);
        $restants = $bataille['survivants'][Combat::ATTAQUANT][Vaisseau::CHASSEUR];
        if($bataille['vainqueur'] !== Combat::ATTAQUANT || $restants === 0){
            $defenseur->crediter($bataille['epaves']);
            Tools::addInfoPour($defenseur->id, 'Attaque repoussée', $bataille['bilan'], Combat::ILLUSTRATION_ATTAQUE_REPOUSSEE, $defenseur->id_camp);
            if($restants === 0){
                Victoire::siDirigeantIaTombe($heros, $camp->id, $defenseur->id_camp);
            }
            return;
        }
        list($bouclier, $canon) = Combat::infliger(Combat::forceTotale($bataille['survivants'][Combat::ATTAQUANT]), $cible->bouclier, $cible->canon);
        MyPDO::getInstance()->query("UPDATE " . MyPDO::DB_FLAG . "planete SET bouclier=?, canon=? WHERE id=?",$bouclier,$canon,$cible->id);
        Combat::annoncerDefensesDetruites($cible, $bouclier, $canon, '', null, 'une attaque '.$camp->nom);
        if($troupes > 0 && $bouclier + $canon === 0 && self::reprendre($cible, $camp, $troupes, $restants, $heros)){
            return;
        }
        $query = "UPDATE " . MyPDO::DB_FLAG . "planete SET flotte_adverse=flotte_adverse+?, camp_adverse=?, blocus_source=?, blocus_debut=COALESCE(blocus_debut, ?) WHERE id=?";
        MyPDO::getInstance()->query($query,$restants,$camp->id,(int) $trajet->id_depart,Tools::now(),$cible->id);
        if($cible->flotte_adverse === 0){
            $cible->annoncerBlocus($camp->nom, $camp->id);
        }
    }

    private static function reprendre(Planete $cible, Camp $camp, int $troupes, int $chasseurs, array $heros): bool {
        if($cible->nb_bouclier_planetaire > 0 || $cible->camp_origine !== $camp->id){
            return false;
        }
        $bataillons = array(
            Combat::ATTAQUANT => Assaut::bataillon($camp->nom, $camp->id, array_merge(
                Assaut::unites(Vaisseau::TROUPE, $troupes, Assaut::SOURCE_GARNISON),
                Assaut::unites(Vaisseau::CHAR_LOURD, intdiv($troupes, self::TROUPES_PAR_CHAR), Assaut::SOURCE_PASSAGERE)
            ), $heros, 0, array()),
            Combat::DEFENSEUR => Combat::bataillonDefenseur($cible),
        );
        $assaut = Assaut::livrer($bataillons, Assaut::terrain($cible), Assaut::base($cible), array('raids' => 0, 'capitaux' => 0), false);
        Combat::affaiblirLaDefense($cible, $bataillons[Combat::DEFENSEUR], $assaut);
        if(!$assaut['conquete']){
            return false;
        }
        $ancienGouverneur = $cible->gouverneur;
        $cible->reprendreParIa($camp->id, count($assaut['survivants'][Combat::ATTAQUANT]), $chasseurs);
        $texte = $cible->nom.' a été reprise par '.$camp->nom.'.'.Combat::sortDesMeneurs($bataillons, true);
        Tools::addInfoPour($ancienGouverneur, 'Planète reprise', $texte, Planete::ILLUSTRATION_REPRISE, $camp->id);
        Journal::ajouter($ancienGouverneur, $texte);
        return true;
    }

    private static function leverLesBlocusAnciens(): void {
        $db = MyPDO::getInstance();
        $query = "SELECT id FROM " . MyPDO::DB_FLAG . "planete WHERE flotte_adverse>0 AND blocus_debut<=?";
        foreach($db->query($query,Tools::formatDate(time() - dureeDuJeu(self::BLOCUS_HEURES * Planete::SECONDS_PER_HOUR))) as $ligne){
            $planete = new Planete((int) $ligne->id);
            $db->query("UPDATE " . MyPDO::DB_FLAG . "planete SET flotte_adverse=0, camp_adverse=NULL, blocus_source=NULL, blocus_debut=NULL WHERE id=? AND flotte_adverse=?",$planete->id,$planete->flotte_adverse);
            if($db->lastRowCount !== 1){
                continue;
            }
            if($planete->blocus_source !== null){
                self::lancer((int) $planete->camp_adverse, $planete, new Planete($planete->blocus_source), $planete->flotte_adverse, 0);
            }
            Tools::addInfoPour($planete->gouverneur, 'Blocus levé', 'La flotte '.(new Camp((int) $planete->camp_adverse))->nom.' quitte '.$planete->nom.'.', Planete::ILLUSTRATION_BLOCUS_LEVE, $planete->camp_adverse);
        }
    }

}
