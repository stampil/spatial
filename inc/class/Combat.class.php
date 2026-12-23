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
    const ILLUSTRATION_SPATIALE = 'combat';
    const ILLUSTRATION_TERRESTRE = 'combat-terrestre';
    const ILLUSTRATION_BOUCLIER_DETRUIT = 'evenement-bouclier-detruit';
    const ILLUSTRATION_CANON_DETRUIT = 'evenement-canon-detruit';
    const ILLUSTRATION_ATTAQUE_REPOUSSEE = 'evenement-attaque-repoussee';
    const ISSUE_VICTOIRE = 'victoire';
    const ISSUE_DEFAITE = 'defaite';
    const PHASE_ASSAUT = 'Assaut';
    const ISSUE_RETRAITE = 'retraite';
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
        $flotte = $chezLui ? Vaisseau::flotteDefensive($planete) : Vaisseau::flotteDeCombat($planete->id, $joueur->id);
        $armee = self::armee($joueur->nom, $joueur->id_camp, $flotte, $bonus, Heros::enOrbite($joueur, $planete));
        $armee['vie'] = Perso::vieDeFlotte($joueur, $planete);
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
        self::combatAerien($joueur, $planete, self::defenseurs($planete));
        return null;
    }

    // The governor strikes back at whoever holds the orbit of his planet, machine or players.
    private static function briserLesBlocus(Joueur $joueur, Planete $planete): bool {
        $assiegeants = $planete->assiegeants();
        if($planete->flotte_adverse > 0){
            Ia::briserBlocus($joueur, $planete);
        }
        $combat = $planete->flotte_adverse > 0;
        foreach($assiegeants as $idAssiegeant){
            $actuelle = new Planete($planete->id);
            if(array_sum(self::defenseurs($actuelle)) === 0){
                break;
            }
            self::chasser($joueur, $actuelle, new Joueur($idAssiegeant));
            $combat = true;
        }
        return $combat;
    }

    private static function chasser(Joueur $joueur, Planete $planete, Joueur $assiegeant): void {
        $bataille = Bataille::livrer('Blocus de '.$assiegeant->nom.' sur '.$planete->nom, array(
            self::ATTAQUANT => self::armeeDuJoueur($joueur, $planete, self::bonusDefenseur($planete)),
            self::DEFENSEUR => self::armeeEnCampagne($assiegeant, $planete),
        ), self::ATTAQUANT, $planete->zone);
        foreach($bataille['flottes'] as $camp => $flotte){
            Vaisseau::enregistrerCombat($flotte, $bataille['morts'][$camp]);
        }
        Station::enregistrerCombat($planete, $bataille['flottes'][self::ATTAQUANT][Vaisseau::STATION]);
        if($bataille['vainqueur'] !== null){
            ($bataille['vainqueur'] === self::ATTAQUANT ? $joueur : $assiegeant)->crediter($bataille['epaves']);
        }
        if($bataille['fuite'][self::DEFENSEUR]){
            Vaisseau::fuirTous($assiegeant, $planete, $planete->refugePour($assiegeant));
        }
        $bataille['rapport']['illustration'] = self::ILLUSTRATION_SPATIALE;
        Tools::addRapport($bataille['rapport']);
        Tools::addMessage($bataille['bilan']);
        Journal::ajouter($assiegeant->id, $bataille['bilan']);
    }

    // A fleet away from home: led by the best hero present, and free to flee when a refuge exists.
    private static function armeeEnCampagne(Joueur $joueur, Planete $planete): array {
        $armee = self::armeeDuJoueur($joueur, $planete, Perso::boostHeros($joueur, $planete, Perso::CARACTERISTIQUE_FORCE, self::HEROS_BONUS_PAR_ETOILE_POURCENT));
        $armee['fuite'] = $planete->refugePour($joueur) !== null;
        return $armee;
    }

    private static function combatAerien(Joueur $joueur, Planete $planete, array $defenseurs): void {
        $scripte = $joueur->enTuto() && $planete->id_systeme === $joueur->id_systeme_voisin;
        $bataille = self::bataillePlanete($joueur, $planete, $defenseurs, $scripte);
        $flotte = $bataille['flottes'][self::ATTAQUANT];
        Vaisseau::enregistrerCombat($flotte, $bataille['morts'][self::ATTAQUANT]);
        if($bataille['vainqueur'] !== self::ATTAQUANT){
            if($bataille['fuite'][self::ATTAQUANT]){
                Vaisseau::fuirTous($joueur, $planete, $planete->refugePour($joueur));
            }
            Tools::addMessage($bataille['bilan']);
            return;
        }
        $joueur->crediter($bataille['epaves']);
        $suite = '';
        if(array_sum(self::defenseurs(new Planete($planete->id))) > 0){
            $suite = ' L\'ennemi tient encore l\'orbite.';
        }
        elseif(self::bombardiersUtiles($joueur->id_camp, self::compter($flotte), $planete->bouclier, $planete->canon) > 0){
            $suite = ' Espace aérien dominé : bombardez la défense de '.$planete->nom.' depuis sa fiche (Opérations).';
        }
        Tools::addMessage($bataille['bilan'].$suite);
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
        if($planete->bouclier + $planete->canon === 0){
            return "Cette planète n'a plus de défense.";
        }
        if(array_sum(self::defenseurs($planete)) > 0){
            return 'Des vaisseaux ennemis tiennent encore l\'orbite de '.$planete->nom.' : remportez d\'abord le combat aérien.';
        }
        if(self::bombardiersUtiles($joueur->id_camp, self::compter(Vaisseau::flotteDeCombat($planete->id, $joueur->id)), $planete->bouclier, $planete->canon) === 0){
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
            $message .= ' Défense détruite : épaves récupérées, +'.$epaves.ESPACE_INSECABLE.'cr.';
            $vue['issue'] = array(self::ATTAQUANT => self::ISSUE_VICTOIRE);
        }
        Tools::addMessage($message);
        Tools::addRapport(array(
            'titre' => 'Bombardement de '.$planete->nom,
            'barres' => array(
                array('cle' => self::BOUCLIER, 'nom' => 'Bouclier', 'maximum' => $planete->bouclier),
                array('cle' => self::CANON, 'nom' => 'Canon', 'maximum' => $planete->canon),
            ),
            'combat' => $vue,
            'etapes' => $passe['etapes'],
            'pertes' => array(self::ATTAQUANT => $passe['pertes']),
            'bilan' => $message,
        ));
        self::annoncerDefensesDetruites($planete, $defense[self::BOUCLIER], $defense[self::CANON], 'votre bombardement', $joueur, 'le bombardement de '.$joueur->nom);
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
            $defense[$cible] = max(0, $defense[$cible] - $degats);

            $protection = $scripte ? 0 : self::boucliersLeves($flotte[$type]);
            $degatsRecus = max(0, $riposte - $protection);
            $coup = self::encaisserType($flotte[$type], $degatsRecus, !$scripte);
            $detruits = count($coup['morts']);
            $morts = array_merge($morts, $coup['morts']);
            $pertes[$type] += $detruits;
            $etat = self::etat(self::seulementLourds($flotte));
            $etapes[] = self::etapeDeFrappe($nombres[$type], $type, $degats, $defense, $riposte, $detruits, $scripte, $etat, $pertes);
            $bonusDePhase = $defense[$cible] === 0 ? self::BONUS_PHASE_POURCENT : 0;
        }
        return array('flotte' => $flotte, 'defense' => $defense, 'pertes' => $pertes, 'morts' => $morts, 'etapes' => $etapes);
    }

    private static function vueDuBombardement(Joueur $joueur, array $heros, array $lourds): array {
        $attaquant = array('nom' => $joueur->nom, 'visuels' => self::visuels($lourds, $joueur->id_camp), 'heros' => $heros);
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
        $message = 'Bombardement de '.$planete->nom.' : défense restante, bouclier '.$defense[self::BOUCLIER].' et canon '.$defense[self::CANON].'.';
        $message .= ' Pertes : '.$listeDesPertes.'.';
        if($resistance > 0){
            $message .= ' Citadelle : défense +'.$resistance.ESPACE_INSECABLE.'%.';
        }
        if($bonusHeros > 0){
            $message .= ' Héros présent : +'.$bonusHeros.ESPACE_INSECABLE.'% de puissance.';
        }
        return $message;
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
                $texte = $chute['quoi'].' de votre planète '.$planete->nom.' est tombé sous '.$parPourLeDefenseur.'.';
                Tools::addInfoPour($planete->gouverneur, $chute['titre'], $texte, $chute['illustration'], $planete->id_camp);
            }
        }
    }

    private static function bataillePlanete(Joueur $joueur, Planete $planete, array $defenseurs, bool $scripte): array {
        $attaque = self::armeeEnCampagne($joueur, $planete);
        if($planete->gouverneur === 0){
            $flotteIa = self::flotteIA(array(Vaisseau::CHASSEUR => $defenseurs[Vaisseau::CHASSEUR]), self::campDefenseur($planete));
            $flotteIa[Vaisseau::STATION] = Station::unites($planete);
            $armeeIa = self::armee(self::nomDefenseur($planete), self::campDefenseur($planete), $flotteIa, self::bonusDefenseur($planete), array());
            $defense = self::appuyer($armeeIa, $planete);
            $defense['fuite'] = $planete->refugeIA() !== null;
        }
        else{
            $defense = self::armeeDuJoueur(new Joueur($planete->gouverneur), $planete, self::bonusDefenseur($planete));
        }
        $defense['inoffensif'] = $scripte;
        $armees = array(self::ATTAQUANT => $attaque, self::DEFENSEUR => $defense);
        $bataille = Bataille::livrer('Combat aérien sur '.$planete->nom, $armees, self::ATTAQUANT, $scripte ? null : $planete->zone);
        self::retirerDefenseurs($planete, $bataille, $joueur);
        if($bataille['fuite'][self::DEFENSEUR]){
            self::faireFuirIA($planete);
        }
        $survivants = $bataille['survivants'];
        $flotteAneantie = array_sum($defenseurs) > 0 && array_sum($survivants[self::DEFENSEUR]) === 0;
        if($planete->gouverneur === 0 && $flotteAneantie && $survivants[self::ATTAQUANT][Vaisseau::RESTRICTOR] > 0){
            MyPDO::getInstance()->query("UPDATE joueur SET tuto_aneantie=1 WHERE id=?",$joueur->id);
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
        $restants = (int) $db->query("SELECT flotte_ia FROM planete WHERE id=?",$planete->id)[0]->flotte_ia;
        $db->query("UPDATE planete SET flotte_ia=0 WHERE id=?",$planete->id);
        $db->query("UPDATE planete SET flotte_ia=flotte_ia+?, defense_maj=COALESCE(defense_maj, ?) WHERE id=?",$restants,Tools::now(),$refuge->id);
    }

    public static function arrivee(Joueur $joueur, Planete $planete): bool {
        if($planete->gouverneur === $joueur->id){
            return self::briserLesBlocus($joueur, $planete);
        }
        if($planete->raisonInattaquable($joueur) !== null){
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
        if(array_sum(self::defenseurs($planete)) > 0){
            return 'Flotte ennemie en orbite';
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
        self::retirerLesTombes(self::enBarge($joueur, $planete, null), array());
        Tools::addMessage('Raid intercepté sur '.$planete->nom.' : '.quantite('troupe', 'troupes', $perdues).' en moins.');
        if($planete->gouverneur !== 0){
            $texte = 'Un raid de '.$joueur->nom.' a été arrêté sur '.$planete->nom.'.';
            Tools::addInfoPour($planete->gouverneur, 'Raid intercepté', $texte, self::ILLUSTRATION_ATTAQUE_REPOUSSEE, $planete->id_camp);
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

    private static function nomDefenseur(Planete $planete): string {
        if($planete->gouverneur === 0){
            return Camp::nomDe($planete->id_camp);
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
        Journal::ajouter($planete->gouverneur, $attaquant->nom.' attaque '.$planete->nom.' : '.quantite('vaisseau', 'vaisseaux', $total).' détruit(s).');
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
        $appui = self::appuiDeLaFlotte($joueur, $planete, $raid);
        $assaut = Assaut::livrer($bataillons, $terrain, Assaut::base($planete), $appui, $joueur->enTuto());
        if($assaut['conquete']){
            $message = self::prendre($joueur, $planete, $bataillons, $assaut, $raid);
        }
        else{
            $message = self::echouer($joueur, $planete, $bataillons, $assaut);
        }
        if($message === null){
            return 'La planète a changé de main : les troupes sont perdues.';
        }
        Tools::addMessage($message);
        if($assaut['conquete'] && $raid){
            Mission::reussir($joueur, Mission::RAID);
        }
        Tools::addRapport(self::rapportDAssaut($joueur, $planete, $assaut, $raid, $message));
        return null;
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

    private static function rapportDAssaut(Joueur $joueur, Planete $planete, array $assaut, bool $raid, string $bilan): array {
        $operation = $raid ? self::LIBELLE_RAID : 'Débarquement';
        $rapport = array(
            'titre' => $operation.' sur '.$planete->nom,
            'illustration' => self::ILLUSTRATION_TERRESTRE,
            'barres' => array(),
            'combat' => $assaut['combat'],
            'etapes' => $assaut['etapes'],
            'pertes' => $assaut['pertes'],
            'bilan' => $bilan,
        );
        if($assaut['conquete']){
            $rapport['id_camp'] = $joueur->id_camp;
            $rapport['illustration_finale'] = Vue::fichierFond(Planete::ILLUSTRATION_CONQUISE);
        }
        return $rapport;
    }

    private static function prendre(Joueur $joueur, Planete $planete, array $bataillons, array $assaut, bool $raid): ?string {
        $garnison = 0;
        $restants = array();
        foreach($assaut['survivants'][self::ATTAQUANT] as $unite){
            if($unite['type'] === Vaisseau::TROUPE){
                $garnison++;
            }
            elseif($unite['id'] !== null){
                $restants[] = $unite['id'];
            }
        }
        // Someone has to hold the planet, even when only its own people are left standing.
        if($garnison + count($restants) === 0){
            $garnison = 1;
        }
        $pris = $planete->capturer($joueur, $garnison, $raid);
        // The infantry becomes the garrison, everything else that survived stands on the planet.
        self::retirerLesTombes($bataillons[self::ATTAQUANT]['unites'], $pris ? $restants : array());
        if(!$pris){
            return null;
        }
        self::retirerLesTombes($bataillons[self::DEFENSEUR]['unites'], array());
        if($planete->gouverneur !== 0){
            Tools::addInfoPour($planete->gouverneur, 'Planète perdue', $joueur->nom.' a pris '.$planete->nom.'.', Planete::ILLUSTRATION_REPRISE, $joueur->id_camp);
        }
        foreach($restants as $id){
            MyPDO::getInstance()->query("UPDATE vaisseau SET id_hote=NULL WHERE id=?",$id);
        }
        foreach(array_keys($bataillons[self::ATTAQUANT]['meneurs']) as $id){
            (new Perso($id))->revelerLeSysteme($planete);
        }
        $survivants = count($assaut['survivants'][self::ATTAQUANT]);
        $garnison = quantite('troupe', 'troupes', $survivants).' en garnison';
        return 'Débarquement réussi : vous gouvernez maintenant '.$planete->nom.' ('.$garnison.').'
            .' La planète est révoltée à '.$planete->revolteALaCapture().ESPACE_INSECABLE.'%.'
            .self::sortDesMeneurs($bataillons, true);
    }

    private static function echouer(Joueur $joueur, Planete $planete, array $bataillons, array $assaut): string {
        self::retirerLesTombes($bataillons[self::ATTAQUANT]['unites'], array_column($assaut['survivants'][self::ATTAQUANT], 'id'));
        self::affaiblirLaDefense($planete, $bataillons[self::DEFENSEUR], $assaut);
        Analyse::enregistrer($joueur, new Planete($planete->id));
        $perdues = array_sum($assaut['pertes'][self::ATTAQUANT]);
        $abattues = array_sum($assaut['pertes'][self::DEFENSEUR]);
        if($planete->gouverneur !== 0){
            $texte = $joueur->nom.' a échoué à prendre '.$planete->nom.'.';
            Tools::addInfoPour($planete->gouverneur, 'Débarquement repoussé', $texte, self::ILLUSTRATION_ATTAQUE_REPOUSSEE, $planete->id_camp);
        }
        $pertes = ' : vous perdez '.quantite('troupe', 'troupes', $perdues).', la défense '.$abattues.'.';
        if($assaut['enlise']){
            return ($assaut['repli'] ? 'Repli ordonné' : 'Assaut enlisé').' sur '.$planete->nom.', vos survivants regagnent la barge'.$pertes;
        }
        return 'Débarquement repoussé sur '.$planete->nom.$pertes.self::sortDesMeneurs($bataillons, false);
    }

    // Removes for good every unit that was thrown in and is not among the survivors.
    private static function retirerLesTombes(array $unites, array $survivants): void {
        foreach($unites as $unite){
            if($unite['id'] !== null && !in_array($unite['id'], $survivants, true)){
                MyPDO::getInstance()->query("DELETE FROM vaisseau WHERE id=?",$unite['id']);
            }
        }
    }

    public static function affaiblirLaDefense(Planete $planete, array $bataillon, array $assaut): void {
        $db = MyPDO::getInstance();
        $survivants = $assaut['survivants'][self::DEFENSEUR];
        self::retirerLesTombes($bataillon['unites'], array_column($survivants, 'id'));
        $garnison = count(array_filter($survivants, fn($unite) => $unite['source'] === Assaut::SOURCE_GARNISON));
        $db->query("UPDATE planete SET troupes=LEAST(troupes,?), defense_maj=COALESCE(defense_maj, ?) WHERE id=?",$garnison,Tools::now(),$planete->id);
        foreach(Assaut::LOCAUX as $type => $infos){
            if($infos['batiment'] !== null && $assaut['pertes'][self::DEFENSEUR][$type] > 0){
                $query = "UPDATE planete SET " . $infos['batiment'] . "=GREATEST(" . $infos['batiment'] . "-?,0) WHERE id=?";
                $db->query($query,$assaut['pertes'][self::DEFENSEUR][$type],$planete->id);
            }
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
                $unites[] = Assaut::unite($ligne->type, $joueur->id_camp, (int) $ligne->id, Assaut::SOURCE_ARMEE);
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
        $unites = Assaut::unites(Vaisseau::TROUPE, $planete->id_camp, $planete->troupes, Assaut::SOURCE_GARNISON);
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
            return Assaut::bataillon(self::nomDefenseur($planete), $planete->id_camp, $unites, array(), 0, array());
        }
        foreach(Vaisseau::auSol($planete) as $ligne){
            $unites[] = Assaut::unite($ligne->type, (int) $ligne->id_camp, (int) $ligne->id, Assaut::SOURCE_ARMEE);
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
