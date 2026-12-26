<?php

class Combat {

    const PERCENT = 100;
    const ALEA_POURCENT = 20;
    const BONUS_PHASE_POURCENT = 25;
    const HEROS_BONUS_PAR_ETOILE_POURCENT = 1;
    const EPAVE_CREDITS_PAR_POINT = 10;
    const EPAVE_VAISSEAU_POURCENT = 50;
    const LEGERS = array(Vaisseau::CHASSEUR, Vaisseau::INTERCEPTEUR, Vaisseau::TORPILLEUR, Vaisseau::CHASSEUR_LOURD);
    const LOURDS = array(Vaisseau::CORVETTE, Vaisseau::CROISEUR_LEGER, Vaisseau::FREGATE, Vaisseau::PORTE_CHASSEURS, Vaisseau::BOMBARDIER, Vaisseau::CROISEUR_LOURD,
        Vaisseau::CAPITAL, Vaisseau::CUIRASSE, Vaisseau::SUPERCUIRASSE, Vaisseau::RESTRICTOR, Vaisseau::ARME_ULTIME, Vaisseau::STATION);
    const ESCADRE = array(...self::LEGERS, ...self::LOURDS);
    const ACTION_ENGAGER = 'engager';
    const LIBELLE_ENGAGER = 'Attaquer l\'orbite';
    const ACTION_DEBARQUER = 'debarquer';
    const LIBELLE_DEBARQUER = 'Débarquer les troupes';
    const ACTION_BOMBARDER = 'bombarder';
    const ACTION_RAID = 'raid';
    const LIBELLE_RAID = 'Raid furtif';
    const RAID_UNITES_MAXIMUM = 3;
    const INTERCEPTION_PAR_HEROS_POURCENT = 30;
    const INTERCEPTION_CAPTEUR_POURCENT = 25;
    const INTERCEPTION_MAXIMUM_POURCENT = 90;
    const PLANETE_ALLIEE = 'Cette planète est tenue par un allié.';
    const ILLUSTRATION_BOUCLIER_DETRUIT = 'evenement-bouclier-detruit';
    const ILLUSTRATION_CANON_DETRUIT = 'evenement-canon-detruit';
    const ILLUSTRATION_ATTAQUE_REPOUSSEE = 'evenement-attaque-repoussee';
    const ISSUE_VICTOIRE = 'victoire';
    const ISSUE_DEFAITE = 'defaite';
    // Stands for the fleet of the machine among the players who hold an orbit.
    const ASSIEGEANT_IA = 0;
    const ISSUE_RETRAITE = 'retraite';
    const ISSUE_EGALITE = 'egalite';
    const ATTAQUANT = 'attaquant';
    const DEFENSEUR = 'defenseur';
    const ADVERSAIRE = array(self::ATTAQUANT => self::DEFENSEUR, self::DEFENSEUR => self::ATTAQUANT);
    const BOUCLIER = 'bouclier';
    const CANON = 'canon';
    const BOMBARDEMENT = array(
        Vaisseau::CORVETTE => self::CANON,
        Vaisseau::CROISEUR_LEGER => self::CANON,
        Vaisseau::FREGATE => self::CANON,
        Vaisseau::CROISEUR_LOURD => self::CANON,
        Vaisseau::CAPITAL => self::CANON,
        Vaisseau::CUIRASSE => self::CANON,
        Vaisseau::SUPERCUIRASSE => self::CANON,
        Vaisseau::RESTRICTOR => self::CANON,
        Vaisseau::ARME_ULTIME => self::CANON,
        Vaisseau::BOMBARDIER => self::BOUCLIER,
    );
    // What one point of bombardment takes off a defence, and what one point of cannon takes off a hull in return.
    const DEFENSE_PAR_POINT = 10;
    const RIPOSTE_PAR_POINT = 150;
    const VIE_MINIMUM = 1;

    // One side of a battle: its ships, and what its heroes and officers bring to them.
    public static function armee(string $nom, ?int $idCamp, array $flotte, int $bonus, array $heros): array {
        return array(
            'nom' => $nom,
            'id_camp' => $idCamp,
            'flotte' => $flotte,
            'bonus' => $bonus + Heros::bonusDeFlotte($heros),
            'heros' => $heros,
            'vie' => 0,
            'boucliers' => 0,
            'brouillage' => 0,
            'ordres' => Ordres::parDefaut(),
            'appuis' => array(),
            'puits' => false,
            'fuite' => false,
            'inoffensif' => false,
        );
    }

    public static function armeeDuJoueur(Joueur $joueur, Planete $planete, int $bonus): array {
        $chezLui = $planete->gouverneur === $joueur->id;
        Vaisseau::recharger($joueur->id);
        $flotte = $chezLui ? Vaisseau::flotteDefensive($planete) : Vaisseau::flotteDeCombat($planete->id, $joueur->id);
        $armee = self::armee($joueur->nom, $joueur->id_camp, $flotte, $bonus, Heros::enOrbite($joueur, $planete));
        $armee['vie'] = Perso::vieDeFlotte($joueur, $planete);
        $armee['fuite'] = $planete->refugePour($joueur) !== null;
        $armee = self::equiper($armee, $joueur);
        return $chezLui ? self::appuyer($armee, $planete) : $armee;
    }

    private static function puissanceDuJoueur(Joueur $joueur): int {
        return Amelioration::pourcent($joueur, Amelioration::CANONS) + MarcheNoir::pourcent($joueur, MarcheNoir::MUNITIONS);
    }

    // What the player's research, gear and orders bring to any fleet of his.
    public static function equiper(array $armee, Joueur $joueur): array {
        $armee['bonus'] += self::puissanceDuJoueur($joueur);
        $armee['vie'] += Amelioration::pourcent($joueur, Amelioration::BLINDAGE);
        $armee['boucliers'] = Amelioration::pourcent($joueur, Amelioration::BOUCLIERS);
        $armee['brouillage'] = MarcheNoir::pourcent($joueur, MarcheNoir::BROUILLEUR);
        $armee['ordres'] = Ordres::du($joueur);
        return $armee;
    }

    // What the planet itself adds to the side that holds it.
    private static function appuyer(array $armee, Planete $planete): array {
        foreach(array(Batiment::CANON_IONS, Batiment::CANON_HYPERVITESSE) as $batiment){
            if($planete->nombre($batiment) > 0){
                $armee['appuis'][] = $batiment;
            }
        }
        $armee['puits'] = $planete->station_puits;
        return $armee;
    }

    public static function raisonPasDEngager(Joueur $joueur, Planete $planete): ?string {
        if(Affrontement::enCoursSur($planete->id)){
            return Affrontement::MESSAGE_EN_COURS;
        }
        $chezLui = $planete->gouverneur === $joueur->id;
        $raison = $chezLui ? null : $planete->raisonInattaquable($joueur);
        if($raison !== null){
            return $raison;
        }
        if($chezLui ? !$planete->sousBlocus() : array_sum(self::defenseurs($planete)) === 0){
            return 'Aucun ennemi en orbite.';
        }
        if(array_sum(Vaisseau::escadre($planete->id, $joueur->id)) === 0){
            return 'Aucun de vos vaisseaux de combat n\'est en orbite.';
        }
        return null;
    }

    public static function engager(Joueur $joueur, Planete $planete): ?string {
        $raison = self::raisonPasDEngager($joueur, $planete);
        if($raison !== null){
            return $raison;
        }
        if($planete->gouverneur === $joueur->id){
            self::briserLesBlocus($joueur, $planete);
            return null;
        }
        self::combatAerien($joueur, $planete, false);
        return null;
    }

    // The governor strikes back at whoever holds the orbit of his planet, one after the other: the machine, then the players.
    private static function briserLesBlocus(Joueur $joueur, Planete $planete): bool {
        $ennemis = $planete->assiegeants();
        if($planete->flotte_adverse > 0){
            array_unshift($ennemis, self::ASSIEGEANT_IA);
        }
        return self::chasserLeSuivant($joueur, $planete, $ennemis);
    }

    // Returns false when nobody is left to fight, on one side or the other.
    public static function chasserLeSuivant(Joueur $joueur, Planete $planete, array $ennemis): bool {
        while(count($ennemis) > 0 && array_sum(self::defenseurs($planete)) > 0){
            $ennemi = array_shift($ennemis);
            if($ennemi === self::ASSIEGEANT_IA){
                Ia::briserBlocus($joueur, $planete, $ennemis);
                return true;
            }
            if(in_array($ennemi, $planete->assiegeants(), true)){
                self::chasser($joueur, $planete, new Joueur($ennemi), $ennemis);
                return true;
            }
        }
        return false;
    }

    // Two enemies never share an orbit: the warships fight for it, the ships without guns are driven away.
    public static function disputerLesOrbites(Joueur $joueur): void {
        if($joueur->enTuto()){
            return;
        }
        foreach(Vaisseau::planetesSurvolees($joueur->id) as $idPlanete){
            $planete = new Planete($idPlanete);
            if($planete->gouverneur === $joueur->id){
                self::briserLesBlocus($joueur, $planete);
            }
            elseif(!$planete->estAmieDe($joueur)){
                self::disputer($joueur, $planete);
            }
        }
    }

    private static function disputer(Joueur $joueur, Planete $planete): void {
        $defenseurs = self::defenseurs($planete);
        if(array_sum($defenseurs) === 0){
            self::disputerAuxRivaux($joueur, $planete);
            return;
        }
        $raison = $planete->raisonInattaquable($joueur);
        if($raison !== null){
            self::renvoyer($joueur, $planete, $raison);
        }
        elseif(array_sum(Vaisseau::escadre($planete->id, $joueur->id)) > 0){
            self::combatAerien($joueur, $planete, true);
        }
        // A stealth raid waits unseen for the order to land.
        elseif(self::raisonPasDeRaid($joueur, $planete) !== null){
            Blocus::chasser($joueur, $planete, $defenseurs);
        }
    }

    // Once its warships are lost, the rest of a fleet does not wait among the winners.
    private static function evacuer(Joueur $joueur, Planete $planete): void {
        $sansEscorte = array_sum(Vaisseau::escadre($planete->id, $joueur->id)) === 0 && count(Vaisseau::enVue($planete->id, $joueur->id)) > 0;
        if($sansEscorte && $planete->gouverneur !== $joueur->id && !$joueur->enTuto()){
            self::disputer($joueur, new Planete($planete->id));
        }
    }

    // Above a planet that defends itself no more, the players settle who stays.
    private static function disputerAuxRivaux(Joueur $joueur, Planete $planete): void {
        foreach(Vaisseau::joueursArmes($planete->id, $joueur->id) as $idRival){
            $rival = new Joueur($idRival);
            if(Camp::sontAllies($joueur->id_camp, $rival->id_camp)){
                continue;
            }
            $raison = $joueur->raisonDEpargner($rival);
            if($raison === null){
                self::affronter($joueur, $planete, $rival);
                return;
            }
            // Under protection, it is up to the other one to leave.
            if(!$joueur->estProtege()){
                self::renvoyer($joueur, $planete, $raison);
                return;
            }
        }
    }

    private static function affronter(Joueur $joueur, Planete $planete, Joueur $rival): void {
        if(array_sum(Vaisseau::escadre($planete->id, $joueur->id)) > 0){
            self::chasser($joueur, $planete, $rival, array());
        }
        else{
            Blocus::chasser($joueur, $planete, Vaisseau::escadre($planete->id, $rival->id));
        }
    }

    // Those who may not fight here go back the way they came.
    private static function renvoyer(Joueur $joueur, Planete $planete, string $raison): void {
        if($planete->refugePour($joueur) !== null){
            Tools::addMessagePour($joueur->id, $planete->nomComplet().' : '.$raison);
            self::faireFuir($joueur, $planete);
        }
    }

    // From his own planet or above one that nobody defends any more, a player attacks another one in orbit.
    private static function chasser(Joueur $joueur, Planete $planete, Joueur $assiegeant, array $suivants): void {
        $chezLui = $planete->gouverneur === $joueur->id;
        $titre = $chezLui ? 'Blocus de '.$assiegeant->nom.' sur '.$planete->nomComplet() : 'Bataille de '.$planete->nomComplet();
        $combat = CombatSpatial::engager($titre, array(
            self::ATTAQUANT => $chezLui ? self::armeeDuJoueur($joueur, $planete, self::bonusDefenseur($planete)) : self::armeeEnCampagne($joueur, $planete),
            self::DEFENSEUR => self::armeeEnCampagne($assiegeant, $planete),
        ), self::ATTAQUANT, $planete->zone);
        $contexte = array('joueur' => $joueur->id, 'planete' => $planete->id, 'assiegeant' => $assiegeant->id, 'suivants' => $suivants);
        $joueurs = array(self::ATTAQUANT => $joueur->id, self::DEFENSEUR => $assiegeant->id);
        Affrontement::ouvrir($combat, Affrontement::BLOCUS, $contexte, $planete->id, $joueurs);
    }

    public static function terminerBlocus(array $contexte, array $bataille): array {
        $joueur = new Joueur($contexte['joueur']);
        $planete = new Planete($contexte['planete']);
        $assiegeant = new Joueur($contexte['assiegeant']);
        $chezLui = $planete->gouverneur === $joueur->id;
        foreach($bataille['flottes'] as $camp => $flotte){
            Vaisseau::enregistrerCombat($flotte, $bataille['morts'][$camp]);
        }
        if($chezLui){
            Station::enregistrerCombat($planete, $bataille['flottes'][self::ATTAQUANT][Vaisseau::STATION]);
        }
        if($bataille['vainqueur'] !== null){
            ($bataille['vainqueur'] === self::ATTAQUANT ? $joueur : $assiegeant)->crediter($bataille['epaves']);
        }
        if($bataille['fuite'][self::DEFENSEUR]){
            self::faireFuir($assiegeant, $planete);
        }
        if($bataille['fuite'][self::ATTAQUANT] && $chezLui){
            self::faireFuirLesDefenseurs($planete);
        }
        elseif($bataille['fuite'][self::ATTAQUANT]){
            self::faireFuir($joueur, $planete);
        }
        else{
            self::evacuer($joueur, $planete);
        }
        $camps = $bataille['rapport']['combat']['camps'];
        Journal::ajouter($joueur->id, $bataille['bilan'], Heros::rapporteur($camps[self::ATTAQUANT]['heros']));
        Journal::ajouter($assiegeant->id, $bataille['bilan'], Heros::rapporteur($camps[self::DEFENSEUR]['heros']));
        self::chasserLeSuivant($joueur, new Planete($planete->id), $contexte['suivants']);
        return array(self::ATTAQUANT => $bataille['rapport'], self::DEFENSEUR => $bataille['rapport']);
    }

    // The refuge may have been lost while the battle lasted: the fleet then stays where it is.
    public static function faireFuir(Joueur $joueur, Planete $planete): void {
        $refuge = $planete->refugePour($joueur);
        if($refuge !== null){
            Vaisseau::fuirTous($joueur, $planete, $refuge);
        }
    }

    // The governor of the planet leaves its orbit, and the allies who stood by him with him.
    public static function faireFuirLesDefenseurs(Planete $planete): void {
        foreach(array_merge(array($planete->gouverneur), Vaisseau::alliesEnDefense($planete)) as $idJoueur){
            self::faireFuir(new Joueur($idJoueur), $planete);
        }
    }

    // A fleet away from home is led by the best hero present.
    private static function armeeEnCampagne(Joueur $joueur, Planete $planete): array {
        return self::armeeDuJoueur($joueur, $planete, Perso::boostHeros($joueur, $planete, Perso::CARACTERISTIQUE_FORCE, self::HEROS_BONUS_PAR_ETOILE_POURCENT));
    }

    private static function combatAerien(Joueur $joueur, Planete $planete, bool $aLArrivee): void {
        $scripte = $joueur->enTuto() && $planete->id_systeme === $joueur->id_systeme_voisin;
        $armees = array(self::ATTAQUANT => self::armeeEnCampagne($joueur, $planete), self::DEFENSEUR => self::armeeDeLaPlanete($planete));
        $armees[self::DEFENSEUR]['inoffensif'] = $scripte;
        // A retreat breaks the fleet up, and the tutorial needs it whole.
        $armees[self::ATTAQUANT]['fuite'] = $armees[self::ATTAQUANT]['fuite'] && !$scripte;
        $combat = CombatSpatial::engager('Bataille de '.$planete->nomComplet(), $armees, self::ATTAQUANT, $scripte ? null : $planete->zone);
        $contexte = array('joueur' => $joueur->id, 'planete' => $planete->id, 'a_l_arrivee' => $aLArrivee);
        $joueurs = array(self::ATTAQUANT => $joueur->id, self::DEFENSEUR => $planete->gouverneur === 0 ? null : $planete->gouverneur);
        Affrontement::ouvrir($combat, Affrontement::ORBITE, $contexte, $planete->id, $joueurs);
    }

    private static function armeeDeLaPlanete(Planete $planete): array {
        if($planete->gouverneur !== 0){
            return self::armeeDuJoueur(new Joueur($planete->gouverneur), $planete, self::bonusDefenseur($planete));
        }
        $flotte = self::flotteIA(array(Vaisseau::CHASSEUR => $planete->flotte_ia), $planete->id_camp);
        $flotte[Vaisseau::STATION] = Station::unites($planete);
        $armee = self::appuyer(self::armee(Camp::nomDe($planete->id_camp), $planete->id_camp, $flotte, self::bonusDefenseur($planete), array()), $planete);
        $armee['fuite'] = $planete->refugeIA() !== null;
        return $armee;
    }

    public static function terminerOrbite(array $contexte, array $bataille): array {
        $joueur = new Joueur($contexte['joueur']);
        $planete = new Planete($contexte['planete']);
        $survivants = $bataille['survivants'];
        self::retirerDefenseurs($planete, $bataille, $joueur);
        if($bataille['fuite'][self::DEFENSEUR] && $planete->gouverneur === 0){
            self::faireFuirIA($planete);
        }
        elseif($bataille['fuite'][self::DEFENSEUR]){
            self::faireFuirLesDefenseurs($planete);
        }
        Vaisseau::enregistrerCombat($bataille['flottes'][self::ATTAQUANT], $bataille['morts'][self::ATTAQUANT]);
        if($bataille['vainqueur'] === self::ATTAQUANT){
            $joueur->crediter($bataille['epaves']);
        }
        elseif($bataille['fuite'][self::ATTAQUANT]){
            self::faireFuir($joueur, $planete);
        }
        else{
            self::evacuer($joueur, $planete);
        }
        Analyse::enregistrer($joueur, new Planete($planete->id));
        $suite = $bataille['vainqueur'] === self::ATTAQUANT ? self::suiteDeLaVictoire($joueur, new Planete($planete->id), $survivants[self::ATTAQUANT]) : '';
        $heros = $bataille['rapport']['combat']['camps'][self::ATTAQUANT]['heros'];
        $bilan = $bataille['bilan'].$suite;
        Journal::ajouter($joueur->id, $bilan, Heros::rapporteur($heros));
        if($contexte['a_l_arrivee']){
            self::assieger($joueur, $planete);
        }
        return array(self::ATTAQUANT => array('bilan' => $bilan) + $bataille['rapport'], self::DEFENSEUR => $bataille['rapport']);
    }

    private static function suiteDeLaVictoire(Joueur $joueur, Planete $planete, array $survivants): string {
        if(array_sum(self::defenseurs($planete)) > 0){
            return ' L\'ennemi tient encore l\'orbite.';
        }
        if(self::bombardiersUtiles($joueur->id_camp, $survivants, $planete->bouclier, $planete->canon) > 0){
            return ' La défense de '.$planete->nomComplet().' est à portée de vos bombardiers.';
        }
        return '';
    }

    // Warships left above the planet of another player hold its orbit.
    private static function assieger(Joueur $joueur, Planete $planete): void {
        if($planete->gouverneur !== 0 && array_sum(Vaisseau::escadre($planete->id, $joueur->id)) > 0){
            $planete->annoncerBlocus($joueur->nom, $joueur->id_camp);
        }
    }

    // The bombardment strength of each type of ship of a camp.
    private static function frappes(?int $idCamp): array {
        $frappes = array();
        foreach(array_keys(self::BOMBARDEMENT) as $type){
            $frappes[$type] = Modele::de($type, $idCamp)['bombardement'];
        }
        return $frappes;
    }

    private static function bombardiersUtiles(?int $idCamp, array $nombres, int $bouclier, int $canon): int {
        $frappes = self::frappes($idCamp);
        $utiles = 0;
        foreach(self::BOMBARDEMENT as $type => $cible){
            $visee = $cible === self::BOUCLIER ? $bouclier : $canon;
            if($visee > 0){
                $utiles += $nombres[$type] * $frappes[$type];
            }
        }
        return $utiles;
    }

    public static function raisonPasDeBombardement(Joueur $joueur, Planete $planete): ?string {
        if($planete->gouverneur === $joueur->id){
            return 'Vous gouvernez cette planète.';
        }
        $raison = $planete->raisonInattaquable($joueur);
        if($raison !== null){
            return $raison;
        }
        if(Affrontement::enCoursSur($planete->id)){
            return Affrontement::MESSAGE_EN_COURS;
        }
        if($planete->bouclier + $planete->canon === 0){
            return "Cette planète n'a plus de défense.";
        }
        if(array_sum(self::defenseurs($planete)) > 0){
            return 'Des vaisseaux ennemis tiennent encore l\'orbite de '.$planete->nomComplet().' : remportez d\'abord le combat aérien.';
        }
        if(self::bombardiersUtiles($joueur->id_camp, self::compter(Vaisseau::flotteDeCombat($planete->id, $joueur->id)), $planete->bouclier, $planete->canon) === 0){
            return 'Aucun vaisseau capable de bombarder sur '.$planete->nomComplet().' : frégate, capital ou Restrictor pour le canon, Bombardier pour le bouclier.';
        }
        return null;
    }

    public static function bombarder(Joueur $joueur, Planete $planete): ?string {
        $raison = self::raisonPasDeBombardement($joueur, $planete);
        if($raison !== null){
            return $raison;
        }
        $heros = Heros::enOrbite($joueur, $planete);
        $forces = self::forcesDuBombardement($joueur, $planete, $heros);
        $flotte = Vaisseau::flotteDeCombat($planete->id, $joueur->id);
        $vue = self::vueDuBombardement($joueur, $heros, self::seulementLourds($flotte));
        $passe = self::passeDeBombardement($planete, $flotte, $forces);
        $defense = $passe['defense'];
        if(!self::enregistrerDefense($planete, $defense)){
            return 'La situation a changé sur cette planète : recommencez.';
        }
        Analyse::enregistrer($joueur, new Planete($planete->id));
        Vaisseau::enregistrerCombat($passe['flotte'], $passe['morts']);
        $message = self::bilanDuBombardement($planete, $defense, $passe['pertes'], $forces['resistance'], $forces['heros']);
        if(array_sum($defense) === 0){
            $epaves = ($planete->bouclier + $planete->canon) * self::EPAVE_CREDITS_PAR_POINT;
            $joueur->crediter($epaves);
            $message .= ' Épaves récupérées : +'.$epaves.ESPACE_INSECABLE.'cr.';
        }
        Journal::ajouter($joueur->id, $message, Heros::rapporteur($heros));
        $chutes = self::defensesTombees($planete, $defense[self::BOUCLIER], $defense[self::CANON]);
        $derniereChute = end($chutes);
        Tools::addRapport(array(
            'titre' => 'Bombardement de '.$planete->nomComplet(),
            'lieu' => Affrontement::ESPACE,
            'entrainement' => false,
            'defense' => array(
                'nom' => $planete->nom,
                'id_camp' => $planete->id_camp,
                'barres' => array(
                    array('cle' => self::BOUCLIER, 'nom' => 'Bouclier', 'maximum' => $planete->bouclier),
                    array('cle' => self::CANON, 'nom' => 'Canon', 'maximum' => $planete->canon),
                ),
            ),
            'combat' => $vue,
            'scene' => array('nom' => $planete->nom, 'texture' => $planete->cheminTexture()),
            'etapes' => $passe['etapes'],
            'illustration_finale' => $derniereChute === false ? null : Vue::fichierFond($derniereChute['illustration']),
            'pertes' => array(self::ATTAQUANT => $passe['pertes']),
            'bilan' => $message,
            'id_planete' => $planete->id,
            'creato' => Tools::now(),
        ));
        self::prevenirLeGouverneur($planete, $chutes, 'le bombardement de '.$joueur->nom);
        return null;
    }

    // What weighs on the strikes: the bonuses of the fleet, what the planet resists, and the tutorial's safe script.
    private static function forcesDuBombardement(Joueur $joueur, Planete $planete, array $heros): array {
        $bonusHeros = Perso::boostHeros($joueur, $planete, Perso::CARACTERISTIQUE_FORCE, self::HEROS_BONUS_PAR_ETOILE_POURCENT)
            + Heros::bonusDeFlotte($heros);
        return array(
            'heros' => $bonusHeros,
            'frappes' => self::frappes($joueur->id_camp),
            'puissance' => $bonusHeros + self::puissanceDuJoueur($joueur),
            'vie' => Perso::vieDeFlotte($joueur, $planete) + Amelioration::pourcent($joueur, Amelioration::BLINDAGE),
            'resistance' => $planete->profiteDe(Bonus::CITADELLE) ? Bonus::valeur(Bonus::CITADELLE) : 0,
            'scripte' => $joueur->enTuto() && $planete->id_systeme === $joueur->id_systeme_voisin,
        );
    }

    // Each type of ship strikes once and takes the answer of the cannon; a target brought down helps the next type.
    private static function passeDeBombardement(Planete $planete, array $flotte, array $forces): array {
        $scripte = $forces['scripte'];
        $nombres = self::compter($flotte);
        $defense = array(self::BOUCLIER => $planete->bouclier, self::CANON => $planete->canon);
        $pertes = array_fill_keys(self::ESCADRE, 0);
        $morts = array();
        $etapes = array();
        $bonusDePhase = 0;
        foreach(self::BOMBARDEMENT as $type => $cible){
            if($nombres[$type] === 0 || $forces['frappes'][$type] === 0 || $defense[$cible] === 0){
                continue;
            }
            $riposte = self::amortir($defense[self::CANON] * self::RIPOSTE_PAR_POINT, $forces['vie']);
            $frappe = self::puissanceDeFrappe($nombres[$type] * $forces['frappes'][$type], $bonusDePhase + $forces['puissance'], $forces['resistance']);
            $degats = self::garantirDegats($frappe, $nombres[$type], $scripte, $planete);
            $defenseAvant = $defense[$cible];
            $defense[$cible] = max(0, $defenseAvant - $degats);

            $protection = $scripte ? 0 : self::boucliersLeves($flotte[$type]);
            $degatsRecus = max(0, $riposte - $protection);
            $vieAvant = array_sum(array_column($flotte[$type], 'vie'));
            $coup = self::encaisserType($flotte[$type], $degatsRecus, !$scripte);
            $detruits = count($coup['morts']);
            $morts = array_merge($morts, $coup['morts']);
            $pertes[$type] += $detruits;
            $etat = self::etat(self::seulementLourds($flotte));
            $etape = self::etapeDeFrappe($nombres[$type], $type, $degats, $defense, $riposte, $detruits, $scripte, $etat, $pertes);
            $etape['frappe'] = array(
                'type' => $type,
                'cible' => $cible,
                'degats' => $defenseAvant - $defense[$cible],
                'bouclier' => min($riposte, $protection),
                'coque' => (int) round($vieAvant - array_sum(array_column($flotte[$type], 'vie'))),
            );
            $etapes[] = $etape;
            $bonusDePhase = $defense[$cible] === 0 ? self::BONUS_PHASE_POURCENT : 0;
        }
        return array('flotte' => $flotte, 'defense' => $defense, 'pertes' => $pertes, 'morts' => $morts, 'etapes' => $etapes);
    }

    private static function vueDuBombardement(Joueur $joueur, array $heros, array $lourds): array {
        $attaquant = array(
            'nom' => $joueur->nom,
            'id_camp' => $joueur->id_camp,
            'visuels' => self::visuels($lourds, $joueur->id_camp, false),
            'visuelsAbimes' => self::visuels($lourds, $joueur->id_camp, true),
            'tailles' => array_map(fn($type) => CombatSpatial::tailleDe($type), array_combine(self::ESCADRE, self::ESCADRE)),
            'heros' => $heros,
        );
        return array(
            'gauche' => self::ATTAQUANT,
            'camps' => array(self::ATTAQUANT => $attaquant),
            'initial' => array(self::ATTAQUANT => self::etat($lourds)),
            'noms' => self::nomsDesTypes(),
        );
    }

    // False when another attack changed the defence meanwhile.
    private static function enregistrerDefense(Planete $planete, array $defense): bool {
        $db = MyPDO::getInstance();
        $query = "UPDATE planete SET bouclier=?, canon=?, defense_maj=COALESCE(defense_maj, ?) WHERE id=? AND bouclier=? AND canon=?";
        $db->query($query,$defense[self::BOUCLIER],$defense[self::CANON],Tools::now(),$planete->id,$planete->bouclier,$planete->canon);
        return $db->lastRowCount === 1;
    }

    private static function bilanDuBombardement(Planete $planete, array $defense, array $pertes, int $resistance, int $bonusHeros): string {
        $perdus = array();
        foreach($pertes as $type => $nombre){
            if($nombre > 0){
                $perdus[] = $nombre.' × '.Vaisseau::CATALOGUE[$type]['nom'];
            }
        }
        $listeDesPertes = count($perdus) > 0 ? implode(', ', $perdus) : 'aucune';
        $restante = array_sum($defense) === 0 ? 'plus aucune défense' : 'il reste '.$defense[self::BOUCLIER].' de bouclier et '.$defense[self::CANON].' de canon';
        $message = 'Bombardement de '.$planete->nomComplet().' : '.$restante.'.';
        $message .= ' Pertes : '.$listeDesPertes.'.';
        if($resistance > 0){
            $message .= ' Citadelle : défense +'.$resistance.ESPACE_INSECABLE.'%.';
        }
        if($bonusHeros > 0){
            $message .= ' Héros présent : +'.$bonusHeros.ESPACE_INSECABLE.'% de puissance.';
        }
        return $message;
    }

    // What the strikes have brought to zero.
    public static function defensesTombees(Planete $planete, int $bouclier, int $canon): array {
        $chutes = array();
        if($planete->bouclier > 0 && $bouclier === 0){
            $chutes[] = array('cle' => self::BOUCLIER, 'titre' => 'Bouclier détruit', 'quoi' => 'Le bouclier', 'illustration' => self::ILLUSTRATION_BOUCLIER_DETRUIT);
        }
        if($planete->canon > 0 && $canon === 0){
            $chutes[] = array('cle' => self::CANON, 'titre' => 'Canon détruit', 'quoi' => 'Le canon', 'illustration' => self::ILLUSTRATION_CANON_DETRUIT);
        }
        return $chutes;
    }

    public static function prevenirLeGouverneur(Planete $planete, array $chutes, string $cause): void {
        if($planete->gouverneur === 0){
            return;
        }
        foreach($chutes as $chute){
            $texte = $chute['quoi'].' de votre planète '.$planete->nomComplet().' est tombé sous '.$cause.'.';
            Tools::addInfoPour($planete->gouverneur, $chute['titre'], $texte, $chute['illustration'], $planete->id_camp, idPlanete: $planete->id);
        }
    }

    private static function faireFuirIA(Planete $planete): void {
        $refuge = $planete->refugeIA();
        if($refuge === null){
            return;
        }
        $db = MyPDO::getInstance();
        $restants = (int) $db->query("SELECT flotte_ia FROM planete WHERE id=?",$planete->id)[0]->flotte_ia;
        $db->query("UPDATE planete SET flotte_ia=0 WHERE id=?",$planete->id);
        $db->query("UPDATE planete SET flotte_ia=flotte_ia+?, defense_maj=COALESCE(defense_maj, ?) WHERE id=?",$restants,Tools::now(),$refuge->id);
    }

    // Whoever arrives during a battle stays out of it.
    public static function arrivee(Joueur $joueur, Planete $planete): bool {
        if(Affrontement::enCoursSur($planete->id)){
            return false;
        }
        if($planete->gouverneur === $joueur->id){
            return self::briserLesBlocus($joueur, $planete);
        }
        if($planete->raisonInattaquable($joueur) !== null){
            return false;
        }
        if(array_sum(self::defenseurs($planete)) > 0 && array_sum(Vaisseau::escadre($planete->id, $joueur->id)) > 0){
            self::combatAerien($joueur, $planete, true);
            return true;
        }
        self::assieger($joueur, $planete);
        return false;
    }

    private static function raisonDeLaCible(Joueur $joueur, Planete $planete): ?string {
        if($planete->gouverneur === $joueur->id){
            return 'Vous gouvernez déjà cette planète.';
        }
        $raison = $planete->raisonInattaquable($joueur);
        if($raison !== null){
            return $raison;
        }
        if(!$planete->systeme->estConnuDe($joueur->id)){
            return 'Cette planète est inconnue.';
        }
        if($planete->detruite){
            return Planete::MESSAGE_DETRUITE;
        }
        if(Affrontement::enCoursSur($planete->id)){
            return Affrontement::MESSAGE_EN_COURS;
        }
        return null;
    }

    private static function raisonAuSol(Joueur $joueur, Planete $planete): ?string {
        if($planete->pnj_endurance !== null){
            return 'Un gouverneur est en place : assassinez-le d\'abord.';
        }
        if($planete->nb_bouclier_planetaire > 0){
            return 'Un bouclier planétaire protège la planète : aucune troupe ne peut débarquer, sabotez-le d\'abord.';
        }
        if(Vaisseau::troupesEnBarge($planete->id, $joueur->id) === 0){
            return "Aucune troupe d'assaut embarquée dans une barge de débarquement sur cette planète.";
        }
        return null;
    }

    public static function raisonPasDeDebarquement(Joueur $joueur, Planete $planete): ?string {
        $raison = self::raisonDeLaCible($joueur, $planete);
        if($raison !== null){
            return $raison;
        }
        if($planete->bouclier + $planete->canon > 0){
            return "La défense planétaire tient encore : détruisez-la d'abord.";
        }
        if(array_sum(self::defenseurs($planete)) > 0){
            return 'La flotte défenseuse tient encore : détruisez-la d\'abord.';
        }
        return self::raisonAuSol($joueur, $planete);
    }

    // Shown when troops wait in orbit, so that a missing landing button never stays unexplained.
    public static function obstacleAuDebarquement(Joueur $joueur, Planete $planete): ?string {
        if(Vaisseau::troupesEnBarge($planete->id, $joueur->id) === 0 || self::raisonDeLaCible($joueur, $planete) !== null){
            return null;
        }
        if($planete->bouclier + $planete->canon > 0){
            return 'Défense planétaire active';
        }
        if($planete->pnj_endurance !== null){
            return 'Gouverneur en place';
        }
        if($planete->nb_bouclier_planetaire > 0){
            return 'Bouclier planétaire actif';
        }
        return null;
    }

    // Rebels can slip a few units past the fleet, the shield and the cannons of a planet.
    public static function raisonPasDeRaid(Joueur $joueur, Planete $planete): ?string {
        if($joueur->id_camp !== Camp::REBELLION || $joueur->enTuto()){
            return 'Seuls les Rebelles mènent des raids furtifs.';
        }
        if(self::raisonPasDeDebarquement($joueur, $planete) === null){
            return 'L\'orbite est libre : débarquez vos troupes.';
        }
        $raison = self::raisonDeLaCible($joueur, $planete) ?? self::raisonAuSol($joueur, $planete);
        if($raison !== null){
            return $raison;
        }
        if(Vaisseau::troupesEnBarge($planete->id, $joueur->id) > self::RAID_UNITES_MAXIMUM){
            return self::RAID_UNITES_MAXIMUM.' unités au plus pour un raid furtif.';
        }
        return null;
    }

    // Heroes in garrison and ground sensors are what can catch a raid.
    public static function raidIntercepte(Planete $planete): bool {
        $chance = $planete->nombre(Batiment::CAPTEUR) > 0 ? self::INTERCEPTION_CAPTEUR_POURCENT : 0;
        if($planete->gouverneur !== 0){
            $chance += count(Perso::surLaPlanete(new Joueur($planete->gouverneur), $planete, Perso::ROLE_HEROS)) * self::INTERCEPTION_PAR_HEROS_POURCENT;
        }
        return random_int(1, self::PERCENT) <= min($chance, self::INTERCEPTION_MAXIMUM_POURCENT);
    }

    public static function mener(Joueur $joueur, Planete $planete): ?string {
        $raison = self::raisonPasDeRaid($joueur, $planete);
        if($raison !== null){
            return $raison;
        }
        if(!self::raidIntercepte($planete)){
            return self::livrerLAssaut($joueur, $planete, true);
        }
        $perdues = Vaisseau::troupesEnBarge($planete->id, $joueur->id);
        self::enregistrerLesUnites(self::enBarge($joueur, $planete, null), array());
        Tools::addMessage('Raid intercepté sur '.$planete->nomComplet().' : '.quantite('troupe', 'troupes', $perdues).' en moins.');
        if($planete->gouverneur !== 0){
            $texte = 'Un raid de '.$joueur->nom.' a été arrêté sur '.$planete->nomComplet().'.';
            Tools::addInfoPour($planete->gouverneur, 'Raid intercepté', $texte, self::ILLUSTRATION_ATTAQUE_REPOUSSEE, $planete->id_camp, idPlanete: $planete->id);
        }
        return null;
    }

    public static function defenseurs(Planete $planete): array {
        if($planete->gouverneur === 0){
            $nombres = array_fill_keys(self::ESCADRE, 0);
            $nombres[Vaisseau::CHASSEUR] = $planete->flotte_ia;
            $nombres[Vaisseau::STATION] = count(Station::unites($planete));
            return $nombres;
        }
        return self::compter(Vaisseau::flotteDefensive($planete));
    }

    public static function bonusDefenseur(Planete $planete): int {
        $bonus = $planete->profiteDe(Bonus::CITADELLE) ? Bonus::valeur(Bonus::CITADELLE) : 0;
        if($planete->gouverneur === 0){
            return $bonus;
        }
        return $bonus + Perso::boostHeros(new Joueur($planete->gouverneur), $planete, Perso::CARACTERISTIQUE_FORCE, self::HEROS_BONUS_PAR_ETOILE_POURCENT);
    }

    private static function retirerDefenseurs(Planete $planete, array $bataille, Joueur $attaquant): void {
        $pertes = $bataille['pertes'][self::DEFENSEUR];
        $total = array_sum($pertes);
        Vaisseau::enregistrerCombat($bataille['flottes'][self::DEFENSEUR], $bataille['morts'][self::DEFENSEUR]);
        Station::enregistrerCombat($planete, $bataille['flottes'][self::DEFENSEUR][Vaisseau::STATION]);
        if($total === 0){
            return;
        }
        if($planete->gouverneur === 0){
            $query = "UPDATE planete SET flotte_ia=GREATEST(0, flotte_ia-?), defense_maj=COALESCE(defense_maj, ?) WHERE id=?";
            MyPDO::getInstance()->query($query,$pertes[Vaisseau::CHASSEUR],Tools::now(),$planete->id);
            return;
        }
        Journal::ajouter($planete->gouverneur, $attaquant->nom.' attaque '.$planete->nomComplet().' : '.quantite('vaisseau', 'vaisseaux', $total).' détruit(s).');
    }

    public static function debarquer(Joueur $joueur, Planete $planete): ?string {
        return self::raisonPasDeDebarquement($joueur, $planete) ?? self::livrerLAssaut($joueur, $planete, false);
    }

    private static function livrerLAssaut(Joueur $joueur, Planete $planete, bool $raid): ?string {
        $terrain = Assaut::terrain($planete);
        $bataillons = array(
            self::ATTAQUANT => self::bataillonDAssaut($joueur, $planete, $terrain),
            self::DEFENSEUR => self::bataillonDefenseur($planete),
        );
        if(count($bataillons[self::ATTAQUANT]['unites']) === 0){
            return 'Terrain étroit : aucun véhicule ne peut débarquer ici.';
        }
        $titre = ($raid ? self::LIBELLE_RAID : 'Débarquement').' sur '.$planete->nomComplet();
        $appui = self::appuiDeLaFlotte($joueur, $planete, $raid);
        $combat = CombatAuSol::engager($titre, $bataillons, $terrain, Assaut::base($planete), $appui, $joueur->enTuto());
        $contexte = array(
            'joueur' => $joueur->id,
            'planete' => $planete->id,
            'raid' => $raid,
            'titre' => $titre,
            'bataillons' => self::bataillonsEngages($bataillons),
        );
        $joueurs = array(self::ATTAQUANT => $joueur->id, self::DEFENSEUR => $planete->gouverneur === 0 ? null : $planete->gouverneur);
        Affrontement::ouvrir($combat, Affrontement::ASSAUT, $contexte, $planete->id, $joueurs);
        return null;
    }

    // What the end of a ground battle has to know of those who started it.
    public static function bataillonsEngages(array $bataillons): array {
        return array_map(fn($bataillon) => array(
            'id_camp' => $bataillon['id_camp'],
            'unites' => $bataillon['unites'],
            'meneurs' => $bataillon['meneurs'],
        ), $bataillons);
    }

    public static function terminerAssaut(array $contexte, array $assaut): array {
        $joueur = new Joueur($contexte['joueur']);
        $planete = new Planete($contexte['planete']);
        $bataillons = $contexte['bataillons'];
        $bilans = array(self::ATTAQUANT => 'La planète a changé de main : les troupes sont perdues.', self::DEFENSEUR => $joueur->nom.' a échoué à prendre '.$planete->nomComplet().'.');
        if(!$assaut['conquete']){
            $ruines = self::bilanDesRuines($assaut);
            $bilans[self::ATTAQUANT] = self::echouer($joueur, $planete, $bataillons, $assaut).$ruines;
            $bilans[self::DEFENSEUR] .= $ruines;
        }
        elseif(self::prendre($joueur, $planete, $bataillons, $assaut, $contexte['raid'])){
            $bilans = array(self::ATTAQUANT => self::bilanDeLaPrise($planete, $bataillons, $assaut), self::DEFENSEUR => $joueur->nom.' a pris '.$planete->nomComplet().'.');
            if($contexte['raid']){
                Mission::reussir($joueur, Mission::RAID);
            }
        }
        $heros = $assaut['combat']['camps'][self::ATTAQUANT]['heros'];
        Journal::ajouter($joueur->id, $bilans[self::ATTAQUANT], Heros::rapporteur($heros));
        return array_map(fn($bilan) => self::rapportAuSol($contexte['titre'], $assaut, $bilan), $bilans);
    }

    // The enemy still holds the orbit during a raid: no ship can support it.
    private static function appuiDeLaFlotte(Joueur $joueur, Planete $planete, bool $raid): array {
        if($raid){
            return array('raids' => 0, 'capitaux' => 0);
        }
        $flotte = self::compter(Vaisseau::flotteDeCombat($planete->id, $joueur->id));
        return array(
            'raids' => $flotte[Vaisseau::TORPILLEUR] + $flotte[Vaisseau::BOMBARDIER],
            'capitaux' => $flotte[Vaisseau::CAPITAL],
        );
    }

    public static function rapportAuSol(string $titre, array $assaut, string $bilan): array {
        $combat = $assaut['combat'];
        $pertes = $assaut['pertes'];
        foreach(array_count_values($assaut['batimentsDetruits']) as $batiment => $nombre){
            $icone = Batiment::CATALOGUE[$batiment]['icone'];
            $combat['camps'][self::DEFENSEUR]['visuels'][$batiment] = Vue::visuel('batiment', $icone, $icone);
            $combat['noms'][$batiment] = Batiment::CATALOGUE[$batiment]['nom'];
            $pertes[self::DEFENSEUR][$batiment] = $nombre;
        }
        $rapport = array(
            'titre' => $titre,
            'combat' => $combat,
            'etapes' => $assaut['etapes'],
            'pertes' => $pertes,
            'bilan' => $bilan,
        );
        if($assaut['conquete']){
            $rapport['illustration_finale'] = Vue::fichierFond(Planete::ILLUSTRATION_CONQUISE);
        }
        return $rapport;
    }

    private static function prendre(Joueur $joueur, Planete $planete, array $bataillons, array $assaut, bool $raid): bool {
        $garnison = array();
        $restants = array();
        foreach($assaut['survivants'][self::ATTAQUANT] as $unite){
            if($unite['type'] === Vaisseau::TROUPE){
                $garnison[] = $unite;
            }
            elseif($unite['id'] !== null){
                $restants[] = $unite;
            }
        }
        // Someone has to hold the planet, even when only its own people are left standing.
        $troupes = count($garnison) + count($restants) === 0 ? 1 : count($garnison);
        $pris = $planete->raisonInattaquable($joueur) === null && $planete->capturer($joueur, $troupes, Assaut::munitionsTirees($garnison), $raid);
        // The infantry becomes the garrison, everything else that survived stands on the planet.
        self::enregistrerLesUnites($bataillons[self::ATTAQUANT]['unites'], $pris ? $restants : array());
        if(!$pris){
            return false;
        }
        self::enregistrerLesUnites($bataillons[self::DEFENSEUR]['unites'], array());
        if($planete->gouverneur !== 0){
            if($joueur->ia){
                (new Joueur($planete->gouverneur))->noterUnePerteFaceAUneIa();
            }
            Tools::addInfoPour($planete->gouverneur, 'Planète perdue', $joueur->nom.' a pris '.$planete->nomComplet().'.', Planete::ILLUSTRATION_REPRISE, $joueur->id_camp, idPlanete: $planete->id);
        }
        foreach($restants as $unite){
            MyPDO::getInstance()->query("UPDATE vaisseau SET id_hote=NULL WHERE id=?",$unite['id']);
        }
        foreach(array_keys($bataillons[self::ATTAQUANT]['meneurs']) as $id){
            (new Perso($id))->revelerLeSysteme($planete);
        }
        return true;
    }

    private static function bilanDeLaPrise(Planete $planete, array $bataillons, array $assaut): string {
        $garnison = quantite('troupe', 'troupes', count($assaut['survivants'][self::ATTAQUANT])).' en garnison';
        return 'Débarquement réussi : vous gouvernez maintenant '.$planete->nomComplet().' ('.$garnison.').'
            .' La planète est révoltée à '.$planete->revolteALaCapture().ESPACE_INSECABLE.'%.'
            .self::sortDesMeneurs($bataillons, true);
    }

    private static function echouer(Joueur $joueur, Planete $planete, array $bataillons, array $assaut): string {
        self::enregistrerLesUnites($bataillons[self::ATTAQUANT]['unites'], $assaut['survivants'][self::ATTAQUANT]);
        self::affaiblirLaDefense($planete, $bataillons[self::DEFENSEUR], $assaut);
        Analyse::enregistrer($joueur, new Planete($planete->id));
        $perdues = array_sum($assaut['pertes'][self::ATTAQUANT]);
        $abattues = array_sum($assaut['pertes'][self::DEFENSEUR]);
        $pertes = ' : vous perdez '.quantite('troupe', 'troupes', $perdues).', la défense '.$abattues.'.';
        if($assaut['enlise']){
            return ($assaut['repli'] ? 'Repli ordonné' : 'Assaut enlisé').' sur '.$planete->nomComplet().', vos survivants regagnent la barge'.$pertes;
        }
        return 'Débarquement repoussé sur '.$planete->nomComplet().$pertes.self::sortDesMeneurs($bataillons, false);
    }

    // Removes for good every unit that was thrown in and is not among the survivors, who remember what they have fired.
    private static function enregistrerLesUnites(array $unites, array $survivants): void {
        $debout = array_column($survivants, 'id');
        foreach($unites as $unite){
            if($unite['id'] !== null && !in_array($unite['id'], $debout, true)){
                MyPDO::getInstance()->query("DELETE FROM vaisseau WHERE id=?",$unite['id']);
            }
        }
        Vaisseau::noterLesTirs($survivants);
    }

    public static function bilanDesRuines(array $assaut): string {
        if(count($assaut['batimentsDetruits']) === 0){
            return '';
        }
        $noms = array_map(fn($type) => Batiment::CATALOGUE[$type]['nom'], $assaut['batimentsDetruits']);
        return ' '.(count($noms) > 1 ? 'Bâtiments détruits' : 'Bâtiment détruit').' : '.implode(', ', $noms).'.';
    }

    public static function affaiblirLaDefense(Planete $planete, array $bataillon, array $assaut): void {
        $db = MyPDO::getInstance();
        $survivants = $assaut['survivants'][self::DEFENSEUR];
        self::enregistrerLesUnites($bataillon['unites'], $survivants);
        $garnison = array_filter($survivants, fn($unite) => $unite['source'] === Assaut::SOURCE_GARNISON);
        // A planet without a governor always fights with a full load.
        $tirees = $planete->gouverneur === 0 ? 0 : Assaut::munitionsTirees($garnison);
        $query = "UPDATE planete SET troupes=LEAST(troupes,?), garnison_tirees=?, defense_maj=COALESCE(defense_maj, ?) WHERE id=?";
        $db->query($query,count($garnison),$tirees,Tools::now(),$planete->id);
        foreach(Assaut::LOCAUX as $type => $infos){
            if($infos['batiment'] !== null && $assaut['pertes'][self::DEFENSEUR][$type] > 0){
                $query = "UPDATE planete SET " . $infos['batiment'] . "=GREATEST(" . $infos['batiment'] . "-?,0) WHERE id=?";
                $db->query($query,$assaut['pertes'][self::DEFENSEUR][$type],$planete->id);
            }
        }
        foreach($assaut['batimentsDetruits'] as $batiment){
            $planete->perdreUnBatiment($batiment);
        }
        if($planete->gouverneur !== 0){
            Vaisseau::recharger($planete->gouverneur);
        }
    }

    private static function meneurs(Joueur $joueur, Planete $planete): array {
        $meneurs = array();
        foreach(array(Perso::ROLE_HEROS, Perso::ROLE_COMMANDANT_TERRAIN) as $role){
            foreach(Perso::auSol($joueur, $planete, $role) as $ligne){
                $meneurs[(int) $ligne->id] = (new Perso((int) $ligne->id))->nom;
            }
        }
        return $meneurs;
    }

    // The people side with their camp, unless a pirate has corrupted the militia.
    private static function habitantsPour(Planete $planete, ?int $idCamp, ?int $idJoueur): array {
        if($planete->corruption === Corruption::MILICE){
            $rallies = $planete->corrupteur === $idJoueur;
        }
        else{
            $rallies = $planete->habitants_camp !== null && $planete->habitants_camp === $idCamp;
        }
        if(!$rallies){
            return array();
        }
        return Assaut::unites(Assaut::HABITANTS, $idCamp, $planete->habitants, Assaut::SOURCE_PASSAGERE);
    }

    private static function bataillonDuJoueur(Joueur $joueur, Planete $planete, array $unites): array {
        $heros = Heros::auSol($joueur, $planete);
        $vie = Perso::vieDesTroupes($joueur, $planete);
        $bataillon = Assaut::bataillon($joueur->nom, $joueur->id_camp, $unites, $heros, $vie, self::meneurs($joueur, $planete));
        return self::equiperBataillon($bataillon, $joueur);
    }

    public static function equiperBataillon(array $bataillon, Joueur $joueur): array {
        $bataillon['ameliorations'][Assaut::INFANTERIE] = Amelioration::pourcent($joueur, Amelioration::INFANTERIE) + MarcheNoir::pourcent($joueur, MarcheNoir::STIMULANTS);
        $bataillon['ameliorations'][Assaut::VEHICULES] = Amelioration::pourcent($joueur, Amelioration::VEHICULES);
        $bataillon['ordres'] = Ordres::auSolDe($joueur);
        return $bataillon;
    }

    // The units waiting in the landing barges that can set foot on this ground.
    private static function enBarge(Joueur $joueur, Planete $planete, ?string $terrain): array {
        $unites = array();
        foreach(Vaisseau::enBarge($planete->id, $joueur->id) as $ligne){
            if($terrain !== Assaut::TERRAIN_ETROIT || Assaut::UNITES[$ligne->type]['famille'] === Assaut::INFANTERIE){
                $unites[] = Assaut::uniteDArmee($ligne, $joueur->id_camp);
            }
        }
        return $unites;
    }

    private static function bataillonDAssaut(Joueur $joueur, Planete $planete, ?string $terrain): array {
        $unites = self::enBarge($joueur, $planete, $terrain);
        if(count($unites) > 0){
            // Between two players of one camp the people stay with their governor.
            $campRallie = $planete->id_camp === $joueur->id_camp ? null : $joueur->id_camp;
            $esclaves = Corruption::nombre($joueur, Corruption::ESCLAVAGE) * Corruption::ESCLAVES_PAR_PLANETE;
            $unites = array_merge($unites, self::habitantsPour($planete, $campRallie, $joueur->id), Assaut::unites(Assaut::HABITANTS, $joueur->id_camp, $esclaves, Assaut::SOURCE_PASSAGERE));
        }
        return self::bataillonDuJoueur($joueur, $planete, $unites);
    }

    public static function bataillonDefenseur(Planete $planete): array {
        $unites = Assaut::garnison($planete);
        $garnisons = $planete->corruption === Corruption::POT_DE_VIN ? array() : Assaut::GARNISONS;
        foreach($garnisons as $batiment => $garnison){
            foreach($garnison as $type => $nombre){
                $unites = array_merge($unites, Assaut::unites($type, $planete->id_camp, $nombre * $planete->nombre($batiment), Assaut::SOURCE_PASSAGERE));
            }
        }
        foreach(Assaut::LOCAUX as $type => $infos){
            if($infos['batiment'] !== null){
                $unites = array_merge($unites, Assaut::unites($type, $planete->id_camp, $planete->nombre($infos['batiment']), Assaut::SOURCE_PASSAGERE));
            }
        }
        $unites = array_merge($unites, self::habitantsPour($planete, $planete->id_camp, $planete->gouverneur === 0 ? null : $planete->gouverneur));
        if($planete->gouverneur === 0){
            return Assaut::bataillon(Camp::nomDe($planete->id_camp), $planete->id_camp, $unites, array(), 0, array());
        }
        foreach(Vaisseau::auSol($planete) as $ligne){
            $unites[] = Assaut::uniteDArmee($ligne, (int) $ligne->id_camp);
        }
        return self::bataillonDuJoueur(new Joueur($planete->gouverneur), $planete, $unites);
    }

    // The leaders of the losing side fall, those of a victorious landing set foot on the planet.
    public static function sortDesMeneurs(array $bataillons, bool $conquete): string {
        $perdants = $conquete ? self::DEFENSEUR : self::ATTAQUANT;
        $vainqueurs = $conquete ? self::ATTAQUANT : self::DEFENSEUR;
        $tombes = array();
        foreach($bataillons[$perdants]['meneurs'] as $id => $nom){
            if(Perso::tuer($id)){
                $tombes[] = $nom;
                Victoire::siDirigeantTombe(new Perso($id), $bataillons[$vainqueurs]['id_camp']);
            }
        }
        if($conquete){
            foreach($bataillons[self::ATTAQUANT]['meneurs'] as $id => $nom){
                Perso::mettrePiedATerre($id);
            }
        }
        if(count($tombes) === 0){
            return '';
        }
        return ' '.implode(', ', $tombes).' '.__('tombe', 'tombent', count($tombes)).' au combat.';
    }

    // More life is the same as weaker blows, which leaves the life written on each ship untouched.
    public static function amortir(int $degats, int $viePourcent): int {
        return intdiv($degats * self::PERCENT, self::PERCENT + $viePourcent);
    }

    private static function boucliersLeves(array $vaisseaux): int {
        $boucliers = 0;
        foreach($vaisseaux as $vaisseau){
            if(!in_array(Bataille::BOUCLIERS, $vaisseau['perdus'], true)){
                $boucliers += $vaisseau['bouclierMax'];
            }
        }
        return $boucliers;
    }

    private static function encaisserType(array &$vaisseaux, int $degats, bool $mortel): array {
        usort($vaisseaux, fn($premier, $second) => $premier['vie'] <=> $second['vie']);
        $morts = array();
        $reste = $degats;
        foreach($vaisseaux as $rang => $vaisseau){
            if($reste === 0){
                break;
            }
            if($mortel && $reste >= $vaisseau['vie']){
                $reste -= $vaisseau['vie'];
                $morts[] = $vaisseau['id'];
                unset($vaisseaux[$rang]);
                continue;
            }
            $vaisseaux[$rang]['vie'] = max(self::VIE_MINIMUM, $vaisseau['vie'] - $reste);
            $vaisseaux[$rang]['perdus'] = array_merge($vaisseau['perdus'], Bataille::pointsPerdus($vaisseaux[$rang], Bataille::ARMES));
            $reste = 0;
        }
        $vaisseaux = array_values($vaisseaux);
        return array('morts' => $morts, 'reste' => $reste);
    }

    public static function flotteIA(array $nombres, ?int $idCamp): array {
        $flotte = array_fill_keys(self::ESCADRE, array());
        foreach($nombres as $type => $nombre){
            for($i = 0; $i < $nombre; $i++){
                $flotte[$type][] = Vaisseau::uniteNeuve($type, $idCamp);
            }
        }
        return $flotte;
    }

    public static function etat(array $flotte): array {
        $etat = array();
        foreach(self::ESCADRE as $type){
            if(count($flotte[$type]) === 0){
                continue;
            }
            $faible = $flotte[$type][0];
            foreach($flotte[$type] as $vaisseau){
                if($vaisseau['vie'] < $faible['vie']){
                    $faible = $vaisseau;
                }
            }
            $etat[$type] = array(
                'nombre' => count($flotte[$type]),
                'vie' => (int) ceil($faible['vie']),
                'maximum' => $faible['maximum'],
                'bouclier' => (int) $faible['bouclier'],
                'bouclierMaximum' => $faible['bouclierMax'],
            );
        }
        return $etat;
    }

    private static function nomsDesTypes(): array {
        $noms = array();
        foreach(self::ESCADRE as $type){
            $noms[$type] = Vaisseau::CATALOGUE[$type]['nom'];
        }
        return $noms;
    }

    private static function visuels(array $flotte, ?int $idCamp, bool $abime): array {
        $visuels = array();
        foreach(self::ESCADRE as $type){
            if(count($flotte[$type]) > 0){
                $visuels[$type] = Vue::imageVaisseau($type, $idCamp, $abime);
            }
        }
        return $visuels;
    }

    public static function compter(array $flotte): array {
        $nombres = array_fill_keys(self::ESCADRE, 0);
        foreach(self::ESCADRE as $type){
            $nombres[$type] = count($flotte[$type]);
        }
        return $nombres;
    }

    public static function infliger(int $degats, int $principal, int $secondaire): array {
        $surplus = max(0, $degats - $principal);
        return array(max(0, $principal - $degats), max(0, $secondaire - $surplus));
    }

    private static function garantirDegats(int $degats, int $nombre, bool $scripte, Planete $planete): int {
        if(!$scripte || $nombre === 0){
            return $degats;
        }
        return max($degats, $planete->bouclier + $planete->canon);
    }

    private static function puissanceDeFrappe(int $points, int $bonusPourcent, int $resistancePourcent): int {
        $frappe = intdiv(self::alea($points * self::DEFENSE_PAR_POINT) * (self::PERCENT + $bonusPourcent), self::PERCENT);
        return intdiv($frappe * self::PERCENT, self::PERCENT + $resistancePourcent);
    }

    private static function seulementLourds(array $flotte): array {
        $lourds = array_fill_keys(self::ESCADRE, array());
        foreach(self::LOURDS as $type){
            $lourds[$type] = $flotte[$type];
        }
        return $lourds;
    }

    private static function etapeDeFrappe(int $nombre, string $type, int $degats, array $defense, int $riposte, int $detruits, bool $scripte, array $etat, array $pertes): array {
        $nom = Vaisseau::CATALOGUE[$type]['nom'];
        $texte = $nombre.' × '.$nom.' : '.$degats.' de dégâts';
        if($riposte > 0){
            $bilan = $scripte ? 'aucun vaisseau détruit' : 'pertes : '.$detruits.' × '.$nom;
            $texte .= ' ; riposte du canon : '.$riposte.' de dégâts, '.$bilan;
        }
        return array(
            'phase' => 'Frappe : '.$nom,
            'texte' => $texte,
            'valeurs' => $defense,
            'etat' => array(self::ATTAQUANT => $etat),
            'pertes' => array(self::ATTAQUANT => $pertes),
        );
    }

    public static function alea(int $force): int {
        return intdiv($force * random_int(self::PERCENT - self::ALEA_POURCENT, self::PERCENT + self::ALEA_POURCENT), self::PERCENT);
    }

}
