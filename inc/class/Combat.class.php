<?php

class Combat {

    const PERCENT = 100;
    const ALEA_POURCENT = 20;
    const BONUS_PHASE_POURCENT = 25;
    const HEROS_BONUS_PAR_ETOILE_POURCENT = 5;
    const EPAVE_CREDITS_PAR_POINT = 10;
    const EPAVE_VAISSEAU_POURCENT = 50;
    const ESCADRE = array('chasseur', 'fregate', 'bombardier', 'capital', 'restrictor');
    const BONUS_CHASSEUR_CAPITAL_POURCENT = 100;
    const ACTION_DEBARQUER = 'debarquer';
    const LIBELLE_DEBARQUER = 'Débarquer les troupes';
    const ACTION_BOMBARDER = 'bombarder';
    const PLANETE_ALLIEE = 'Cette planète est tenue par un allié.';
    const ILLUSTRATION_SPATIALE = 'combat';
    const ILLUSTRATION_TERRESTRE = 'combat-terrestre';
    const ILLUSTRATION_BOUCLIER_DETRUIT = 'evenement-bouclier-detruit';
    const ILLUSTRATION_CANON_DETRUIT = 'evenement-canon-detruit';
    const ILLUSTRATION_ATTAQUE_REPOUSSEE = 'evenement-attaque-repoussee';
    const RETRAITE_PERTES_POURCENT = 55;
    const ISSUE_VICTOIRE = 'victoire';
    const ISSUE_DEFAITE = 'defaite';
    const PHASE_ASSAUT = 'Assaut';
    const ISSUE_RETRAITE = 'retraite';
    const ATTAQUANT = 'attaquant';
    const DEFENSEUR = 'defenseur';
    const ADVERSAIRE = array(self::ATTAQUANT => self::DEFENSEUR, self::DEFENSEUR => self::ATTAQUANT);
    const BOUCLIER = 'bouclier';
    const CANON = 'canon';
    const BOMBARDEMENT = array('fregate' => self::CANON, 'capital' => self::CANON, Vaisseau::RESTRICTOR => self::CANON, Vaisseau::BOMBARDIER => self::BOUCLIER);
    const BOMBARDIER_DEGATS_BOUCLIER = 20;
    const RIPOSTE_CANON_MULTIPLICATEUR = 3;
    const VIE_MINIMUM = 1;
    const LOURDS = array('fregate', Vaisseau::BOMBARDIER, 'capital', Vaisseau::RESTRICTOR);
    const PART_PRINCIPALE_POURCENT = 75;
    const TOUCHE_LOURD_SUR_CHASSEUR_POURCENT = 50;

    // One side of a battle: its ships, and what its heroes and officers bring to them.
    public static function armee(string $nom, ?int $idCamp, array $flotte, int $bonus, array $heros, int $vie): array {
        return array('nom' => $nom, 'id_camp' => $idCamp, 'flotte' => $flotte, 'bonus' => $bonus + Heros::bonusDeFlotte($heros), 'heros' => $heros, 'vie' => $vie);
    }

    public static function armeeDuJoueur(Joueur $joueur, Planete $planete, int $bonus): array {
        return self::armee($joueur->nom, $joueur->id_camp, Vaisseau::flotteDeCombat($planete->id, $joueur->id), $bonus, Heros::enOrbite($joueur, $planete), Perso::vieDeFlotte($joueur, $planete));
    }

    private static function combatAerien(Joueur $joueur, Planete $planete, array $defenseurs): void {
        $scripte = $joueur->enTuto() && $planete->id_systeme === $joueur->id_systeme_voisin;
        $bataille = self::bataillePlanete($joueur, $planete, $defenseurs, $scripte);
        $flotte = $bataille['flottes'][self::ATTAQUANT];
        Vaisseau::enregistrerCombat($joueur->id, $flotte, $bataille['morts'][self::ATTAQUANT]);
        if($bataille['vainqueur'] !== self::ATTAQUANT){
            if($bataille['fuite'][self::ATTAQUANT]){
                Vaisseau::fuirTous($joueur, $planete, $planete->refugePour($joueur));
            }
            Tools::addMessage($bataille['bilan']);
            return;
        }
        $joueur->crediter($bataille['epaves']);
        $suite = '';
        if(self::bombardiersUtiles(self::compter($flotte), $planete->bouclier, $planete->canon) > 0){
            $suite = ' Espace aérien dominé : bombardez la défense de '.$planete->nom.' depuis sa fiche (Opérations).';
        }
        Tools::addMessage($bataille['bilan'].$suite);
    }

    private static function bombardiersUtiles(array $nombres, int $bouclier, int $canon): int {
        $utiles = 0;
        foreach(self::BOMBARDEMENT as $type => $cible){
            $visee = $cible === self::BOUCLIER ? $bouclier : $canon;
            if($visee > 0){
                $utiles += $nombres[$type];
            }
        }
        return $utiles;
    }

    public static function raisonPasDeBombardement(Joueur $joueur, Planete $planete): ?string {
        if($planete->gouverneur === $joueur->id){
            return 'Vous gouvernez cette planète.';
        }
        if($planete->estAmieDe($joueur)){
            return self::PLANETE_ALLIEE;
        }
        if($planete->bouclier + $planete->canon === 0){
            return "Cette planète n'a plus de défense.";
        }
        if(array_sum(self::defenseurs($planete)) > 0){
            return 'Des vaisseaux ennemis tiennent encore l\'orbite de '.$planete->nom.' : remportez d\'abord le combat aérien.';
        }
        if(self::bombardiersUtiles(self::compter(Vaisseau::flotteDeCombat($planete->id, $joueur->id)), $planete->bouclier, $planete->canon) === 0){
            return 'Aucun vaisseau capable de bombarder sur '.$planete->nom.' : frégate, capital ou Restrictor pour le canon, Bombardier pour le bouclier.';
        }
        return null;
    }

    public static function bombarder(Joueur $joueur, Planete $planete): ?string {
        $raison = self::raisonPasDeBombardement($joueur, $planete);
        if($raison !== null){
            return $raison;
        }
        $heros = Heros::enOrbite($joueur, $planete);
        $bonusHeros = Perso::boostHeros($joueur, $planete, Perso::CARACTERISTIQUE_FORCE, self::HEROS_BONUS_PAR_ETOILE_POURCENT) + Heros::bonusDeFlotte($heros);
        $vieDeFlotte = Perso::vieDeFlotte($joueur, $planete);
        $resistance = $planete->bonus === Bonus::CITADELLE ? Bonus::pourcent(Bonus::CITADELLE) : 0;
        $scripte = $joueur->enTuto() && $planete->id_systeme === $joueur->id_systeme_voisin;
        $flotte = Vaisseau::flotteDeCombat($planete->id, $joueur->id);
        $nombres = self::compter($flotte);
        $pertes = array_fill_keys(self::ESCADRE, 0);
        $morts = array();
        $etapes = array();
        $bouclier = $planete->bouclier;
        $canon = $planete->canon;
        $bonus = 0;
        $lourds = self::seulementLourds($flotte);
        $vue = array(
            'gauche' => self::ATTAQUANT,
            'camps' => array(self::ATTAQUANT => array('nom' => $joueur->nom, 'visuels' => self::visuels($lourds, $joueur->id_camp), 'heros' => $heros)),
            'initial' => array(self::ATTAQUANT => self::etat($lourds)),
            'noms' => self::nomsDesTypes(),
        );
        foreach(self::BOMBARDEMENT as $type => $cible){
            $visee = $cible === self::BOUCLIER ? $bouclier : $canon;
            if($nombres[$type] === 0 || $visee === 0){
                continue;
            }
            $riposte = self::amortir($canon * self::RIPOSTE_CANON_MULTIPLICATEUR, $vieDeFlotte);
            $degats = self::garantirDegats(self::puissanceDeFrappe($nombres[$type], $type, $bonus + $bonusHeros, $resistance), $nombres[$type], $scripte, $planete);
            if($cible === self::BOUCLIER){
                $bouclier = max(0, $bouclier - $degats);
            }
            else{
                $canon = max(0, $canon - $degats);
            }
            $coup = self::encaisserType($flotte[$type], $riposte * Vaisseau::VIE_PAR_FORCE, !$scripte);
            $detruits = count($coup['morts']);
            $morts = array_merge($morts, $coup['morts']);
            $pertes[$type] += $detruits;
            self::noterFrappe($etapes, $nombres[$type], $type, $degats, $bouclier, $canon, $riposte, $detruits, $scripte, self::etat(self::seulementLourds($flotte)), $pertes);
            $restant = $cible === self::BOUCLIER ? $bouclier : $canon;
            $bonus = $restant === 0 ? self::BONUS_PHASE_POURCENT : 0;
        }

        $db = MyPDO::getInstance();
        $query = "UPDATE " . MyPDO::DB_FLAG . "planete SET bouclier=?, canon=?, defense_maj=COALESCE(defense_maj, ?) WHERE id=? AND bouclier=? AND canon=?";
        $db->query($query,$bouclier,$canon,Tools::now(),$planete->id,$planete->bouclier,$planete->canon);
        if($db->lastRowCount !== 1){
            return 'La situation a changé sur cette planète : recommencez.';
        }
        Analyse::enregistrer($joueur, new Planete($planete->id));

        $rapport = array();
        foreach($pertes as $type => $perdus){
            if($perdus > 0){
                array_push($rapport, $perdus.' × '.Vaisseau::CATALOGUE[$type]['nom']);
            }
        }
        Vaisseau::enregistrerCombat($joueur->id, $flotte, $morts);
        $message = 'Bombardement de '.$planete->nom.' : défense restante, bouclier '.$bouclier.' et canon '.$canon.'. Pertes : '.(count($rapport) > 0 ? implode(', ', $rapport) : 'aucune').'.';
        if($resistance > 0){
            $message .= ' Citadelle : défense +'.$resistance.ESPACE_INSECABLE.'%.';
        }
        if($bonusHeros > 0){
            $message .= ' Héros présent : +'.$bonusHeros.ESPACE_INSECABLE.'% de puissance.';
        }
        if($bouclier + $canon === 0){
            $epaves = ($planete->bouclier + $planete->canon) * self::EPAVE_CREDITS_PAR_POINT;
            $joueur->crediter($epaves);
            $message .= ' Défense détruite : épaves récupérées, +'.$epaves.ESPACE_INSECABLE.'cr.';
        }
        Tools::addMessage($message);
        if($bouclier + $canon === 0){
            $vue['issue'] = array(self::ATTAQUANT => self::ISSUE_VICTOIRE);
        }
        Tools::addRapport(array(
            'titre' => 'Bombardement de '.$planete->nom,
            'barres' => array(
                array('cle' => self::BOUCLIER, 'nom' => 'Bouclier', 'maximum' => $planete->bouclier),
                array('cle' => self::CANON, 'nom' => 'Canon', 'maximum' => $planete->canon),
            ),
            'combat' => $vue,
            'etapes' => $etapes,
            'pertes' => array(self::ATTAQUANT => $pertes),
            'bilan' => $message,
        ));
        self::annoncerDefensesDetruites($planete, $bouclier, $canon, 'votre bombardement', $joueur, 'le bombardement de '.$joueur->nom);
        return null;
    }

    public static function annoncerDefensesDetruites(Planete $planete, int $bouclier, int $canon, string $parPourLAttaquant, ?Joueur $attaquant, string $parPourLeDefenseur): void {
        $chutes = array();
        if($planete->bouclier > 0 && $bouclier === 0){
            array_push($chutes, array('titre' => 'Bouclier détruit', 'quoi' => 'Le bouclier', 'illustration' => self::ILLUSTRATION_BOUCLIER_DETRUIT));
        }
        if($planete->canon > 0 && $canon === 0){
            array_push($chutes, array('titre' => 'Canon détruit', 'quoi' => 'Le canon', 'illustration' => self::ILLUSTRATION_CANON_DETRUIT));
        }
        foreach($chutes as $chute){
            if($attaquant !== null){
                Tools::addInfo($chute['titre'], $chute['quoi'].' de '.$planete->nom.' est tombé sous '.$parPourLAttaquant.'.', $chute['illustration'], $attaquant->id_camp);
            }
            if($planete->gouverneur !== 0 && ($attaquant === null || $planete->gouverneur !== $attaquant->id)){
                Tools::addInfoPour($planete->gouverneur, $chute['titre'], $chute['quoi'].' de votre planète '.$planete->nom.' est tombé sous '.$parPourLeDefenseur.'.', $chute['illustration'], $planete->id_camp);
            }
        }
    }

    private static function bataillePlanete(Joueur $joueur, Planete $planete, array $defenseurs, bool $scripte): array {
        $attaque = self::armeeDuJoueur($joueur, $planete, Perso::boostHeros($joueur, $planete, Perso::CARACTERISTIQUE_FORCE, self::HEROS_BONUS_PAR_ETOILE_POURCENT));
        $attaque['fuite'] = $planete->refugePour($joueur) !== null;
        if($planete->gouverneur === 0){
            $defense = self::armee(self::nomDefenseur($planete), self::campDefenseur($planete), self::flotteIA($defenseurs), self::bonusDefenseur($planete), array(), 0);
            $defense['fuite'] = $planete->refugeIA() !== null;
        }
        else{
            $defense = self::armeeDuJoueur(new Joueur($planete->gouverneur), $planete, self::bonusDefenseur($planete));
        }
        $defense['inoffensif'] = $scripte;
        $bataille = self::bataille('Combat aérien sur '.$planete->nom, array(self::ATTAQUANT => $attaque, self::DEFENSEUR => $defense), self::ATTAQUANT);
        self::retirerDefenseurs($planete, $bataille, $joueur);
        if($bataille['fuite'][self::DEFENSEUR]){
            self::faireFuirIA($planete);
        }
        if($planete->gouverneur === 0 && self::forceTotale($defenseurs) > 0 && self::forceTotale($bataille['survivants'][self::DEFENSEUR]) === 0 && $bataille['survivants'][self::ATTAQUANT][Vaisseau::RESTRICTOR] > 0){
            MyPDO::getInstance()->query("UPDATE " . MyPDO::DB_FLAG . "joueur SET tuto_aneantie=1 WHERE id=?",$joueur->id);
        }
        $bataille['rapport']['illustration'] = self::ILLUSTRATION_SPATIALE;
        Tools::addRapport($bataille['rapport']);
        return $bataille;
    }

    private static function faireFuirIA(Planete $planete): void {
        $refuge = $planete->refugeIA();
        if($refuge === null){
            return;
        }
        $db = MyPDO::getInstance();
        $restants = (int) $db->query("SELECT flotte_ia FROM " . MyPDO::DB_FLAG . "planete WHERE id=?",$planete->id)[0]->flotte_ia;
        $db->query("UPDATE " . MyPDO::DB_FLAG . "planete SET flotte_ia=0 WHERE id=?",$planete->id);
        $db->query("UPDATE " . MyPDO::DB_FLAG . "planete SET flotte_ia=flotte_ia+?, defense_maj=COALESCE(defense_maj, ?) WHERE id=?",$restants,Tools::now(),$refuge->id);
    }

    public static function arrivee(Joueur $joueur, Planete $planete): bool {
        if($planete->gouverneur === $joueur->id){
            if($planete->flotte_adverse > 0){
                Ia::briserBlocus($joueur, $planete);
                return true;
            }
            return false;
        }
        if($planete->estAmieDe($joueur)){
            return false;
        }
        $combat = false;
        $defenseurs = self::defenseurs($planete);
        if(array_sum($defenseurs) > 0 && array_sum(Vaisseau::escadre($planete->id, $joueur->id)) > 0){
            self::combatAerien($joueur, $planete, $defenseurs);
            $combat = true;
        }
        if($planete->gouverneur !== 0 && array_sum(Vaisseau::escadre($planete->id, $joueur->id)) > 0){
            $planete->annoncerBlocus($joueur->nom, $joueur->id_camp);
        }
        return $combat;
    }

    // Troops carry no wounds between fights: every one shows a full bar until it falls.
    private static function etatTroupes(int $nombre): array {
        if($nombre === 0){
            return array();
        }
        return array(Vaisseau::TROUPE => array('nombre' => $nombre, 'vie' => Vaisseau::vieMax(Vaisseau::TROUPE), 'maximum' => Vaisseau::vieMax(Vaisseau::TROUPE)));
    }

    public static function debarquementPossible(Joueur $joueur, Planete $planete): bool {
        return self::raisonPasDeDebarquement($joueur, $planete) === null;
    }

    public static function raisonPasDeDebarquement(Joueur $joueur, Planete $planete): ?string {
        if($planete->gouverneur === $joueur->id){
            return 'Vous gouvernez déjà cette planète.';
        }
        if($planete->estAmieDe($joueur)){
            return self::PLANETE_ALLIEE;
        }
        if(!$planete->systeme->estConnuDe($joueur->id)){
            return 'Cette planète est inconnue.';
        }
        if($planete->bouclier + $planete->canon > 0){
            return "La défense planétaire tient encore : détruisez-la d'abord.";
        }
        if(array_sum(self::defenseurs($planete)) > 0){
            return 'La flotte défenseuse tient encore : détruisez-la d\'abord.';
        }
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

    public static function defenseurs(Planete $planete): array {
        if($planete->gouverneur === 0){
            $nombres = array_fill_keys(self::ESCADRE, 0);
            $nombres[Vaisseau::CHASSEUR] = $planete->flotte_ia;
            return $nombres;
        }
        return Vaisseau::escadre($planete->id, $planete->gouverneur);
    }

    private static function nomDefenseur(Planete $planete): string {
        if($planete->gouverneur === 0){
            return (new Camp($planete->id_camp))->nom;
        }
        return (new Joueur($planete->gouverneur))->nom;
    }

    private static function campDefenseur(Planete $planete): ?int {
        if($planete->gouverneur === 0){
            return $planete->id_camp;
        }
        return (new Joueur($planete->gouverneur))->id_camp;
    }

    public static function bonusDefenseur(Planete $planete): int {
        $bonus = $planete->bonus === Bonus::CITADELLE ? Bonus::pourcent(Bonus::CITADELLE) : 0;
        if($planete->gouverneur === 0){
            return $bonus;
        }
        return $bonus + Perso::boostHeros(new Joueur($planete->gouverneur), $planete, Perso::CARACTERISTIQUE_FORCE, self::HEROS_BONUS_PAR_ETOILE_POURCENT);
    }

    private static function retirerDefenseurs(Planete $planete, array $bataille, Joueur $attaquant): void {
        $pertes = $bataille['pertes'][self::DEFENSEUR];
        $total = array_sum($pertes);
        if($planete->gouverneur !== 0){
            Vaisseau::enregistrerCombat($planete->gouverneur, $bataille['flottes'][self::DEFENSEUR], $bataille['morts'][self::DEFENSEUR]);
        }
        if($total === 0){
            return;
        }
        if($planete->gouverneur === 0){
            $query = "UPDATE " . MyPDO::DB_FLAG . "planete SET flotte_ia=GREATEST(0, flotte_ia-?), defense_maj=COALESCE(defense_maj, ?) WHERE id=?";
            MyPDO::getInstance()->query($query,$pertes[Vaisseau::CHASSEUR],Tools::now(),$planete->id);
            return;
        }
        Journal::ajouter($planete->gouverneur, $attaquant->nom.' attaque '.$planete->nom.' : '.$total.' '.__('vaisseau','vaisseaux',$total).' détruit(s).');
    }

    public static function debarquer(Joueur $joueur, Planete $planete): ?string {
        $raison = self::raisonPasDeDebarquement($joueur, $planete);
        if($raison !== null){
            return $raison;
        }
        $troupes = Vaisseau::troupesEnBarge($planete->id, $joueur->id);
        $db = MyPDO::getInstance();
        $db->query("DELETE e" . Vaisseau::TROUPES_EN_BARGE,$joueur->id,$planete->id,Vaisseau::TROUPE,Vaisseau::BARGE);
        if($db->lastRowCount !== $troupes){
            return 'La situation a changé sur cette planète : recommencez.';
        }

        $bataillons = array(
            self::ATTAQUANT => self::bataillonDuJoueur($joueur, $planete, $troupes),
            self::DEFENSEUR => self::bataillonDefenseur($planete),
        );
        $assaut = self::assaut($bataillons, $joueur->enTuto());
        $survivants = $assaut['troupes'][self::ATTAQUANT];
        $abattues = $assaut['pertes'][self::DEFENSEUR][Vaisseau::TROUPE];
        $nomDefenseur = self::nomDefenseur($planete);
        $campDefenseur = self::campDefenseur($planete);
        if($assaut['conquete']){
            if(!$planete->capturer($joueur, $survivants)){
                return 'La planète a changé de main : les troupes sont perdues.';
            }
            $message = 'Débarquement réussi : vous gouvernez maintenant '.$planete->nom.' ('.$survivants.' '.__('troupe','troupes',$survivants).' en garnison). La planète est révoltée à '.Planete::CAPTURE_REVOLTE.ESPACE_INSECABLE.'%.';
        }
        else{
            $query = "UPDATE " . MyPDO::DB_FLAG . "planete SET troupes=GREATEST(troupes-?,0), defense_maj=COALESCE(defense_maj, ?) WHERE id=?";
            $db->query($query,$abattues,Tools::now(),$planete->id);
            Analyse::enregistrer($joueur, new Planete($planete->id));
            $message = 'Débarquement repoussé sur '.$planete->nom.' : '.__('votre', 'vos', $troupes).' '.$troupes.' '.__('troupe','troupes',$troupes).' '.__('perdue','perdues',$troupes).', la garnison perd '.$abattues.' '.__('troupe','troupes',$abattues).'.';
        }
        $message .= self::sortDesMeneurs($bataillons, $assaut['conquete']);
        if($assaut['conquete']){
            foreach($bataillons[self::ATTAQUANT]['meneurs'] as $id => $nom){
                (new Perso($id))->revelerLeSysteme($planete);
            }
        }
        Tools::addMessage($message);
        $rapport = array(
            'titre' => 'Débarquement sur '.$planete->nom,
            'illustration' => self::ILLUSTRATION_TERRESTRE,
            'barres' => array(),
            'combat' => array(
                'gauche' => self::ATTAQUANT,
                'camps' => array(
                    self::ATTAQUANT => array('nom' => $joueur->nom, 'visuels' => array(Vaisseau::TROUPE => Vue::visuelVaisseau(Vaisseau::TROUPE, $joueur->id_camp)), 'heros' => $bataillons[self::ATTAQUANT]['heros']),
                    self::DEFENSEUR => array('nom' => $nomDefenseur, 'visuels' => array(Vaisseau::TROUPE => Vue::visuelVaisseau(Vaisseau::TROUPE, $campDefenseur)), 'heros' => $bataillons[self::DEFENSEUR]['heros']),
                ),
                'initial' => array(self::ATTAQUANT => self::etatTroupes($troupes), self::DEFENSEUR => self::etatTroupes($bataillons[self::DEFENSEUR]['troupes'])),
                'issue' => array(
                    self::ATTAQUANT => $assaut['conquete'] ? self::ISSUE_VICTOIRE : self::ISSUE_DEFAITE,
                    self::DEFENSEUR => $assaut['conquete'] ? self::ISSUE_DEFAITE : self::ISSUE_VICTOIRE,
                ),
            ),
            'etapes' => $assaut['etapes'],
            'pertes' => $assaut['pertes'],
            'bilan' => $message,
        );
        if($assaut['conquete']){
            $rapport['id_camp'] = $joueur->id_camp;
            $rapport['illustration_finale'] = Vue::fichierFond(Planete::ILLUSTRATION_CONQUISE);
        }
        Tools::addRapport($rapport);
        return null;
    }

    // One side of a landing: its troops and those who lead them, who share the fate of the assault.
    public static function bataillon(int $troupes, array $heros, int $vie, array $meneurs): array {
        return array('troupes' => $troupes, 'heros' => $heros, 'bonus' => Heros::bonusDeTroupes($heros) + $vie, 'meneurs' => $meneurs);
    }

    private static function bataillonDuJoueur(Joueur $joueur, Planete $planete, int $troupes): array {
        $meneurs = array();
        foreach(array(Perso::ROLE_HEROS, Perso::ROLE_COMMANDANT_TERRAIN) as $role){
            foreach(Perso::auSol($joueur, $planete, $role) as $ligne){
                $meneurs[(int) $ligne->id] = (new Perso((int) $ligne->id))->nom;
            }
        }
        return self::bataillon($troupes, Heros::auSol($joueur, $planete), Perso::vieDesTroupes($joueur, $planete), $meneurs);
    }

    public static function bataillonDefenseur(Planete $planete): array {
        if($planete->gouverneur === 0){
            return self::bataillon($planete->troupes, array(), 0, array());
        }
        return self::bataillonDuJoueur(new Joueur($planete->gouverneur), $planete, $planete->troupes);
    }

    private static function forceDuBataillon(array $bataillon): int {
        $force = intdiv($bataillon['troupes'] * Vaisseau::CATALOGUE[Vaisseau::TROUPE]['force'] * (self::PERCENT + $bataillon['bonus']), self::PERCENT);
        foreach($bataillon['heros'] as $heros){
            $force += $heros['etoiles'] * Heros::FORCE_AU_SOL_PAR_ETOILE;
        }
        return $force;
    }

    public static function assaut(array $bataillons, bool $conqueteAssuree): array {
        $pertes = array(self::ATTAQUANT => array(Vaisseau::TROUPE => 0), self::DEFENSEUR => array(Vaisseau::TROUPE => 0));
        $etapes = array();
        foreach(self::ADVERSAIRE as $camp => $adversaire){
            foreach(Heros::pouvoirs($bataillons[$camp]['heros']) as $archetype => $nom){
                if($archetype !== Heros::DIRIGEANT && $archetype !== Heros::GENERAL){
                    continue;
                }
                $visees = $archetype === Heros::DIRIGEANT ? Heros::TROUPES_RALLIEES : Heros::TROUPES_DU_BARRAGE;
                $touchees = min($visees, $bataillons[$adversaire]['troupes']);
                $bataillons[$adversaire]['troupes'] -= $touchees;
                $pertes[$adversaire][Vaisseau::TROUPE] += $touchees;
                if($archetype === Heros::DIRIGEANT){
                    $bataillons[$camp]['troupes'] += $touchees;
                }
                $etapes[] = self::etapeAuSol(Heros::ARCHETYPES[$archetype]['pouvoir'].' : '.$nom, $bataillons, $pertes);
            }
        }
        $attaque = self::alea(self::forceDuBataillon($bataillons[self::ATTAQUANT]));
        $defense = self::forceDuBataillon($bataillons[self::DEFENSEUR]);
        $assaillants = $bataillons[self::ATTAQUANT]['troupes'];
        $garnison = $bataillons[self::DEFENSEUR]['troupes'];
        $conquete = $conqueteAssuree || ($assaillants > 0 && $attaque > $defense);
        $restants = $conquete
            ? array(self::ATTAQUANT => max(1, $assaillants - $garnison), self::DEFENSEUR => 0)
            : array(self::ATTAQUANT => 0, self::DEFENSEUR => $garnison - min($garnison, intdiv($attaque, Vaisseau::CATALOGUE[Vaisseau::TROUPE]['force'])));
        foreach($restants as $camp => $nombre){
            $pertes[$camp][Vaisseau::TROUPE] += max(0, $bataillons[$camp]['troupes'] - $nombre);
            $bataillons[$camp]['troupes'] = $nombre;
        }
        $etapes[] = self::etapeAuSol(self::PHASE_ASSAUT, $bataillons, $pertes);
        return array('conquete' => $conquete, 'troupes' => $restants, 'pertes' => $pertes, 'etapes' => $etapes);
    }

    private static function etapeAuSol(string $phase, array $bataillons, array $pertes): array {
        $etat = array();
        foreach(self::ADVERSAIRE as $camp => $adversaire){
            $etat[$camp] = self::etatTroupes($bataillons[$camp]['troupes']);
        }
        return array('phase' => $phase, 'texte' => $phase, 'valeurs' => array(), 'etat' => $etat, 'pertes' => $pertes);
    }

    // The leaders of the losing side fall, those of a victorious landing set foot on the planet.
    public static function sortDesMeneurs(array $bataillons, bool $conquete): string {
        $perdants = $conquete ? self::DEFENSEUR : self::ATTAQUANT;
        $tombes = array();
        foreach($bataillons[$perdants]['meneurs'] as $id => $nom){
            if(Perso::tuer($id)){
                $tombes[] = $nom;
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

    public static function bataille(string $titre, array $camps, string $gauche): array {
        $flottes = array();
        $enFuite = array();
        $vieDepart = array();
        $maximum = array();
        $pertes = array();
        $morts = array();
        $retraite = array();
        $bonusDePhase = array();
        $premiereSalve = true;
        foreach(self::ADVERSAIRE as $camp => $adversaire){
            $flottes[$camp] = array_merge(array_fill_keys(self::ESCADRE, array()), $camps[$camp]['flotte']);
            $enFuite[$camp] = array_fill_keys(self::ESCADRE, array());
            $vieDepart[$camp] = self::vieTotale($flottes[$camp]);
            $maximum[$camp] = self::forceTotale(self::compter($flottes[$camp]));
            $pertes[$camp] = array_fill_keys(self::ESCADRE, 0);
            $morts[$camp] = array();
            $retraite[$camp] = false;
            $bonusDePhase[$camp] = 0;
        }
        $vue = array('gauche' => $gauche, 'camps' => array(), 'initial' => array(), 'noms' => self::nomsDesTypes());
        foreach(self::ADVERSAIRE as $camp => $adversaire){
            $vue['camps'][$camp] = array('nom' => $camps[$camp]['nom'], 'visuels' => self::visuels($flottes[$camp], $camps[$camp]['id_camp']), 'heros' => $camps[$camp]['heros']);
            $vue['initial'][$camp] = self::etat($flottes[$camp]);
        }
        $pouvoirs = self::pouvoirsEnJeu($camps);
        $etapes = array();
        if(!self::combatTermine($flottes)){
            self::jouerLesPouvoirs($camps, $pouvoirs, $flottes, $pertes, $morts, $etapes);
        }
        foreach(self::ESCADRE as $type){
            // A side with no ship left in the fight ends it: the next phases would have nobody to shoot at.
            if(count($etapes) > 0 && self::combatTermine($flottes)){
                break;
            }
            $presents = 0;
            $degats = array();
            foreach(self::ADVERSAIRE as $camp => $adversaire){
                $nombre = count($flottes[$camp][$type]);
                $presents += $nombre;
                $degats[$camp] = ($camps[$camp]['inoffensif'] ?? false) ? 0 : self::puissance($nombre, $type, self::bonusEnJeu($camps[$camp]['bonus'], $pouvoirs, $camp, $type) + $bonusDePhase[$camp], 0);
            }
            if($presents === 0){
                continue;
            }
            foreach(self::ADVERSAIRE as $camp => $adversaire){
                if($premiereSalve && isset($pouvoirs[$adversaire][Heros::VOYANT])){
                    $degats[$camp] = 0;
                }
            }
            $premiereSalve = false;
            foreach(self::ADVERSAIRE as $camp => $adversaire){
                foreach(self::encaisser($flottes[$adversaire], self::amortir($degats[$camp], $camps[$adversaire]['vie']), $type === Vaisseau::CHASSEUR) as $perdu => $identifiants){
                    $pertes[$adversaire][$perdu] += count($identifiants);
                    $morts[$adversaire] = array_merge($morts[$adversaire], array_filter($identifiants, fn($identifiant) => $identifiant !== null));
                }
                $bonusDePhase[$camp] = 0;
            }
            $etat = array();
            foreach(self::ADVERSAIRE as $camp => $adversaire){
                $retraite[$camp] = $retraite[$camp] || self::doitBattreEnRetraite($flottes, $enFuite, $vieDepart, $camp, $camps[$camp]['fuite'] ?? false, isset($pouvoirs[$camp][Heros::CONTREBANDIER]));
                if($retraite[$camp]){
                    self::quitterLeCombat($flottes, $enFuite, $camp);
                }
                $etat[$camp] = self::etat($flottes[$camp]);
            }
            if($degats[self::ATTAQUANT] > $degats[self::DEFENSEUR]){
                $bonusDePhase[self::ATTAQUANT] = self::BONUS_PHASE_POURCENT;
            }
            elseif($degats[self::DEFENSEUR] > $degats[self::ATTAQUANT]){
                $bonusDePhase[self::DEFENSEUR] = self::BONUS_PHASE_POURCENT;
            }
            array_push($etapes, array('phase' => Vaisseau::CATALOGUE[$type]['nom'], 'texte' => Vaisseau::CATALOGUE[$type]['nom'], 'valeurs' => array(), 'etat' => $etat, 'pertes' => $pertes));
        }

        $forceAttaquant = self::forceTotale(self::compter($flottes[self::ATTAQUANT]));
        $forceDefenseur = self::forceTotale(self::compter($flottes[self::DEFENSEUR]));
        $vainqueur = null;
        if($retraite[self::ATTAQUANT] && !$retraite[self::DEFENSEUR]){
            $vainqueur = self::DEFENSEUR;
        }
        elseif($retraite[self::DEFENSEUR] && !$retraite[self::ATTAQUANT]){
            $vainqueur = self::ATTAQUANT;
        }
        elseif(!$retraite[self::ATTAQUANT] && $forceAttaquant > $forceDefenseur){
            $vainqueur = self::ATTAQUANT;
        }
        elseif(!$retraite[self::DEFENSEUR] && $forceDefenseur > 0){
            $vainqueur = self::DEFENSEUR;
        }
        foreach(self::ADVERSAIRE as $camp => $adversaire){
            foreach(self::ESCADRE as $type){
                $flottes[$camp][$type] = array_merge($flottes[$camp][$type], $enFuite[$camp][$type]);
            }
        }
        $epaves = $vainqueur === null ? 0 : self::valeurEpaves($pertes[self::ADVERSAIRE[$vainqueur]]);
        $issue = array();
        foreach(self::ADVERSAIRE as $camp => $adversaire){
            $issue[$camp] = $retraite[$camp] ? self::ISSUE_RETRAITE : ($vainqueur === $camp ? self::ISSUE_VICTOIRE : self::ISSUE_DEFAITE);
        }
        $vue['issue'] = $issue;
        $vue['epaves'] = $epaves;
        $bilan = $retraite[self::ATTAQUANT] && $retraite[self::DEFENSEUR] ? 'Combat sans vainqueur.' : 'Les deux flottes sont anéanties.';
        if($maximum[self::DEFENSEUR] === 0 && $vainqueur === self::ATTAQUANT){
            $bilan = 'Aucun vaisseau de '.$camps[self::DEFENSEUR]['nom'].' en orbite : '.$camps[self::ATTAQUANT]['nom'].' domine l\'espace aérien.';
        }
        elseif($vainqueur !== null){
            $bilan = 'Victoire de '.$camps[$vainqueur]['nom'].' : '.$camps[self::ATTAQUANT]['nom'].' perd '.array_sum($pertes[self::ATTAQUANT]).' '.__('vaisseau','vaisseaux',array_sum($pertes[self::ATTAQUANT])).', '.$camps[self::DEFENSEUR]['nom'].' perd '.array_sum($pertes[self::DEFENSEUR]).' '.__('vaisseau','vaisseaux',array_sum($pertes[self::DEFENSEUR])).'. Épaves récupérées : +'.$epaves.ESPACE_INSECABLE.'cr.';
        }
        foreach(self::ADVERSAIRE as $camp => $adversaire){
            if($retraite[$camp]){
                $bilan .= ' '.$camps[$camp]['nom'].' bat en retraite.';
            }
        }
        return array(
            'pertes' => $pertes,
            'survivants' => array(self::ATTAQUANT => self::compter($flottes[self::ATTAQUANT]), self::DEFENSEUR => self::compter($flottes[self::DEFENSEUR])),
            'flottes' => $flottes,
            'morts' => $morts,
            'fuite' => $retraite,
            'vainqueur' => $vainqueur,
            'epaves' => $epaves,
            'bilan' => $bilan,
            'rapport' => array(
                'titre' => $titre,
                'barres' => array(),
                'combat' => $vue,
                'etapes' => $etapes,
                'pertes' => $pertes,
                'bilan' => $bilan,
            ),
        );
    }

    // An admiral jams the other side: its bonuses and its powers are lost for the whole battle.
    private static function pouvoirsEnJeu(array $camps): array {
        $pouvoirs = array();
        foreach(self::ADVERSAIRE as $camp => $adversaire){
            $brouille = isset(Heros::pouvoirs($camps[$adversaire]['heros'])[Heros::AMIRAL]);
            $pouvoirs[$camp] = $brouille ? null : Heros::pouvoirs($camps[$camp]['heros']);
        }
        return $pouvoirs;
    }

    private static function bonusEnJeu(int $bonus, array $pouvoirs, string $camp, string $type): int {
        if($pouvoirs[$camp] === null){
            return 0;
        }
        if($type === Vaisseau::CHASSEUR && isset($pouvoirs[$camp][Heros::AS_PILOTE])){
            return $bonus + Heros::CHASSEURS_AS_POURCENT;
        }
        return $bonus;
    }

    private static function combatTermine(array $flottes): bool {
        foreach(self::ADVERSAIRE as $camp => $adversaire){
            if(array_sum(self::compter($flottes[$camp])) === 0){
                return true;
            }
        }
        return false;
    }

    private static function jouerLesPouvoirs(array $camps, array $pouvoirs, array &$flottes, array &$pertes, array &$morts, array &$etapes): void {
        foreach(self::ADVERSAIRE as $camp => $adversaire){
            $amiral = Heros::pouvoirs($camps[$camp]['heros'])[Heros::AMIRAL] ?? null;
            if($amiral !== null){
                $etapes[] = self::etapeDePouvoir(Heros::AMIRAL, $amiral, $flottes, $pertes);
            }
            foreach(array(Heros::VOYANT, Heros::AS_PILOTE) as $archetype){
                if(!isset($pouvoirs[$camp][$archetype])){
                    continue;
                }
                if($archetype === Heros::AS_PILOTE && !self::combatTermine($flottes)){
                    $perdu = self::frapperLePlusGros($flottes[$adversaire]);
                    if($perdu !== null){
                        $pertes[$adversaire][$perdu['type']]++;
                        if($perdu['id'] !== null){
                            $morts[$adversaire][] = $perdu['id'];
                        }
                    }
                }
                $etapes[] = self::etapeDePouvoir($archetype, $pouvoirs[$camp][$archetype], $flottes, $pertes);
            }
        }
    }

    private static function etapeDePouvoir(string $archetype, string $nom, array $flottes, array $pertes): array {
        $phase = Heros::ARCHETYPES[$archetype]['pouvoir'].' : '.$nom;
        $etat = array();
        foreach(self::ADVERSAIRE as $camp => $adversaire){
            $etat[$camp] = self::etat($flottes[$camp]);
        }
        return array('phase' => $phase, 'texte' => $phase, 'valeurs' => array(), 'etat' => $etat, 'pertes' => $pertes);
    }

    // The strongest ship type present takes the hit on its healthiest ship; returns that ship when it dies.
    private static function frapperLePlusGros(array &$flotte): ?array {
        $cible = null;
        foreach(self::ESCADRE as $type){
            foreach($flotte[$type] as $rang => $vaisseau){
                $vieMax = Vaisseau::vieMax($type);
                if($cible === null || $vieMax > $cible['vieMax'] || ($vieMax === $cible['vieMax'] && $vaisseau['vie'] > $cible['vie'])){
                    $cible = array('type' => $type, 'rang' => $rang, 'vieMax' => $vieMax, 'vie' => $vaisseau['vie'], 'id' => $vaisseau['id']);
                }
            }
        }
        $degats = intdiv($cible['vieMax'] * Heros::COUP_AU_BUT_POURCENT, self::PERCENT);
        if($degats < $cible['vie']){
            $flotte[$cible['type']][$cible['rang']]['vie'] -= $degats;
            return null;
        }
        unset($flotte[$cible['type']][$cible['rang']]);
        $flotte[$cible['type']] = array_values($flotte[$cible['type']]);
        return $cible;
    }

    // More life is the same as weaker blows, which leaves the life written on each ship untouched.
    private static function amortir(int $degats, int $viePourcent): int {
        return intdiv($degats * self::PERCENT, self::PERCENT + $viePourcent);
    }

    private static function doitBattreEnRetraite(array $flottes, array $enFuite, array $vieDepart, string $camp, bool $refugeDisponible, bool $echappee): bool {
        $adversaire = self::ADVERSAIRE[$camp];
        $retenue = count($flottes[$adversaire][Vaisseau::RESTRICTOR]) > 0 && !$echappee;
        if(!$refugeDisponible || $retenue || $vieDepart[$camp] === 0){
            return false;
        }
        $vieRestante = self::vieTotale($flottes[$camp]) + self::vieTotale($enFuite[$camp]);
        return $vieRestante * self::PERCENT <= $vieDepart[$camp] * (self::PERCENT - self::RETRAITE_PERTES_POURCENT);
    }

    private static function quitterLeCombat(array &$flottes, array &$enFuite, string $camp): void {
        $partants = self::LOURDS;
        if(count($flottes[self::ADVERSAIRE[$camp]][Vaisseau::CHASSEUR]) === 0){
            array_push($partants, Vaisseau::CHASSEUR);
        }
        foreach($partants as $type){
            $enFuite[$camp][$type] = array_merge($enFuite[$camp][$type], $flottes[$camp][$type]);
            $flottes[$camp][$type] = array();
        }
    }

    private static function vieTotale(array $flotte): int {
        $vie = 0;
        foreach(self::ESCADRE as $type){
            foreach($flotte[$type] as $vaisseau){
                $vie += $vaisseau['vie'];
            }
        }
        return $vie;
    }

    public static function forceTotale(array $nombres): int {
        $force = 0;
        foreach(self::ESCADRE as $type){
            $force += $nombres[$type] * Vaisseau::CATALOGUE[$type]['force'];
        }
        return $force;
    }

    public static function encaisser(array &$flotte, int $degats, bool $tireurChasseur): array {
        $morts = array_fill_keys(self::ESCADRE, array());
        $total = $degats * Vaisseau::VIE_PAR_FORCE;
        $partChasseurs = $tireurChasseur ? self::PART_PRINCIPALE_POURCENT : self::PERCENT - self::PART_PRINCIPALE_POURCENT;
        if(self::nombreDeLourds($flotte) === 0){
            $partChasseurs = self::PERCENT;
        }
        if(count($flotte[Vaisseau::CHASSEUR]) === 0){
            $partChasseurs = 0;
        }
        $surChasseurs = intdiv($total * $partChasseurs, self::PERCENT);
        $surLourds = $total - $surChasseurs;
        $coup = self::encaisserType($flotte[Vaisseau::CHASSEUR], self::toucheSurChasseurs($surChasseurs, $tireurChasseur), true);
        $morts[Vaisseau::CHASSEUR] = $coup['morts'];
        $reste = self::encaisserLourds($flotte, $surLourds + $coup['reste'], $tireurChasseur, $morts);
        if($reste > 0){
            $coup = self::encaisserType($flotte[Vaisseau::CHASSEUR], self::toucheSurChasseurs($reste, $tireurChasseur), true);
            $morts[Vaisseau::CHASSEUR] = array_merge($morts[Vaisseau::CHASSEUR], $coup['morts']);
        }
        return $morts;
    }

    private static function toucheSurChasseurs(int $degats, bool $tireurChasseur): int {
        if($tireurChasseur){
            return $degats;
        }
        return intdiv($degats * self::TOUCHE_LOURD_SUR_CHASSEUR_POURCENT, self::PERCENT);
    }

    private static function nombreDeLourds(array $flotte): int {
        $nombre = 0;
        foreach(self::LOURDS as $type){
            $nombre += count($flotte[$type]);
        }
        return $nombre;
    }

    private static function encaisserLourds(array &$flotte, int $degats, bool $tireurChasseur, array &$morts): int {
        $cibles = array();
        foreach(self::LOURDS as $type){
            foreach($flotte[$type] as $rang => $vaisseau){
                $cibles[] = array('type' => $type, 'rang' => $rang, 'vie' => $vaisseau['vie']);
            }
        }
        usort($cibles, fn($premiere, $seconde) => $premiere['vie'] <=> $seconde['vie']);
        $reste = $degats;
        foreach($cibles as $cible){
            if($reste === 0){
                break;
            }
            $multiplicateur = $tireurChasseur && $cible['type'] === 'capital' ? self::PERCENT + self::BONUS_CHASSEUR_CAPITAL_POURCENT : self::PERCENT;
            $efficaces = intdiv($reste * $multiplicateur, self::PERCENT);
            if($efficaces >= $cible['vie']){
                $reste -= intdiv($cible['vie'] * self::PERCENT + $multiplicateur - 1, $multiplicateur);
                $morts[$cible['type']][] = $flotte[$cible['type']][$cible['rang']]['id'];
                unset($flotte[$cible['type']][$cible['rang']]);
                continue;
            }
            $flotte[$cible['type']][$cible['rang']]['vie'] -= $efficaces;
            $reste = 0;
        }
        foreach(self::LOURDS as $type){
            $flotte[$type] = array_values($flotte[$type]);
        }
        return max(0, $reste);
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
            $reste = 0;
        }
        $vaisseaux = array_values($vaisseaux);
        return array('morts' => $morts, 'reste' => $reste);
    }

    public static function flotteIA(array $nombres): array {
        $flotte = array_fill_keys(self::ESCADRE, array());
        foreach($nombres as $type => $nombre){
            for($i = 0; $i < $nombre; $i++){
                $flotte[$type][] = array('id' => null, 'vie' => Vaisseau::vieMax($type));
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
            $faible = Vaisseau::vieMax($type);
            foreach($flotte[$type] as $vaisseau){
                $faible = min($faible, $vaisseau['vie']);
            }
            $etat[$type] = array('nombre' => count($flotte[$type]), 'vie' => $faible, 'maximum' => Vaisseau::vieMax($type));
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

    public static function visuels(array $flotte, ?int $idCamp): array {
        $visuels = array();
        foreach(self::ESCADRE as $type){
            if(count($flotte[$type]) > 0){
                $visuels[$type] = Vue::visuelVaisseau($type, $idCamp);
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

    private static function valeurEpaves(array $pertes): int {
        $prix = 0;
        foreach($pertes as $type => $nombre){
            $prix += $nombre * Vaisseau::CATALOGUE[$type]['prix'];
        }
        return intdiv($prix * self::EPAVE_VAISSEAU_POURCENT, self::PERCENT);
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

    private static function puissanceDeFrappe(int $nombre, string $type, int $bonusPourcent, int $resistancePourcent): int {
        if($type !== Vaisseau::BOMBARDIER){
            return self::puissance($nombre, $type, $bonusPourcent, $resistancePourcent);
        }
        $frappe = intdiv(self::alea($nombre * self::BOMBARDIER_DEGATS_BOUCLIER) * (self::PERCENT + $bonusPourcent), self::PERCENT);
        return intdiv($frappe * self::PERCENT, self::PERCENT + $resistancePourcent);
    }

    private static function puissance(int $nombre, string $type, int $bonusPourcent, int $resistancePourcent): int {
        $force = $nombre * Vaisseau::CATALOGUE[$type]['force'];
        $puissance = intdiv(self::alea($force) * (self::PERCENT + $bonusPourcent), self::PERCENT);
        return intdiv($puissance * self::PERCENT, self::PERCENT + $resistancePourcent);
    }

    private static function seulementLourds(array $flotte): array {
        $lourds = array_fill_keys(self::ESCADRE, array());
        foreach(self::LOURDS as $type){
            $lourds[$type] = $flotte[$type];
        }
        return $lourds;
    }

    private static function noterFrappe(array &$etapes, int $nombre, string $type, int $degats, int $bouclier, int $canon, int $riposte, int $detruits, bool $scripte, array $etat, array $pertes): void {
        $texte = $nombre.' × '.Vaisseau::CATALOGUE[$type]['nom'].' : '.$degats.' de dégâts';
        if($riposte > 0){
            $texte .= ' ; riposte du canon : '.$riposte.' de dégâts, '.($scripte ? 'aucun vaisseau détruit' : 'pertes : '.$detruits.' × '.Vaisseau::CATALOGUE[$type]['nom']);
        }
        array_push($etapes, array(
            'phase' => 'Frappe : '.Vaisseau::CATALOGUE[$type]['nom'],
            'texte' => $texte,
            'valeurs' => array(self::BOUCLIER => $bouclier, self::CANON => $canon),
            'etat' => array(self::ATTAQUANT => $etat),
            'pertes' => array(self::ATTAQUANT => $pertes),
        ));
    }

    public static function alea(int $force): int {
        return intdiv($force * random_int(self::PERCENT - self::ALEA_POURCENT, self::PERCENT + self::ALEA_POURCENT), self::PERCENT);
    }

}
