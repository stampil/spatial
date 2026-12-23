<?php

// A space battle, resolved second by second: both sides aim and fire, then the shields recharge. The player sees it by salvos.
class Bataille {

    const PERCENT = 100;
    const SECONDES_PAR_SALVE = 10;
    const SECONDES_PAR_TOUR = 60;
    // Without this share of the hulls broken in this time, nobody can win any more.
    const SECONDES_SANS_PROGRES = 1200;
    const PROGRES_POURCENT = 5;
    const SALVES_MONTREES = 12;
    // A group picks what it brings down first: this share of the hull counts, and a target falling in this time needs no more help.
    const COQUE_VISEE_POURCENT = 65;
    const SECONDES_POUR_ABATTRE = 180;
    const ARMES_PERDUES_POURCENT = 50;
    const ASTEROIDES_POURCENT = 5;
    const DEGATS_HYPERVITESSE = 800;
    const BROUILLEUR_POURCENT = 10;
    const BROUILLEUR_MAXIMUM_POURCENT = 50;
    const COQUE_MINIMUM = 1;
    // What sets each camp apart in space.
    const CHASSEURS_PAR_CAPITAL = 2;
    const PERCEE_POURCENT = 25;
    const MOTEURS = 'moteurs';
    const BOUCLIERS = 'boucliers';
    const ARMES = 'armes';
    const HANGAR = 'hangar';
    const POINTS = array(self::ARMES => 'armes', self::BOUCLIERS => 'boucliers', self::HANGAR => 'hangar', self::MOTEURS => 'moteurs');
    const ZONE_ASTEROIDES = 'asteroides';
    const ZONE_NEBULEUSE = 'nebuleuse';
    const ZONES = array(
        self::ZONE_ASTEROIDES => array('nom' => 'Champ d\'astéroïdes', 'effet' => 'Les gros vaisseaux y perdent '.self::ASTEROIDES_POURCENT.ESPACE_INSECABLE.'% de coque par minute de combat.'),
        self::ZONE_NEBULEUSE => array('nom' => 'Nébuleuse', 'effet' => 'Boucliers et pouvoirs des vaisseaux coupés pendant les combats.'),
    );
    const TRACTABLES = array(Vaisseau::CORVETTE, Vaisseau::CROISEUR_LEGER, Vaisseau::FREGATE, Vaisseau::PORTE_CHASSEURS, Vaisseau::BOMBARDIER);
    const TRACTEURS = array(Vaisseau::CAPITAL, Vaisseau::CUIRASSE, Vaisseau::SUPERCUIRASSE);
    const BROUILLEURS = array(Vaisseau::CORVETTE, Vaisseau::RESTRICTOR);

    private array $camps;
    private ?string $zone;
    private array $flottes = array();
    private array $enFuite = array();
    private array $vieDepart = array();
    private array $pertes = array();
    private array $pertesLancees = array();
    private array $morts = array();
    private array $retraite = array();
    private array $pouvoirs = array();
    private array $alea = array();
    private array $salves = array();
    private array $notes = array();
    private int $seconde = 0;

    public static function livrer(string $titre, array $camps, string $gauche, ?string $zone): array {
        return (new Bataille($camps, $zone))->jouer($titre, $gauche);
    }

    private function __construct(array $camps, ?string $zone) {
        $this->camps = $camps;
        $this->zone = $zone;
        foreach(Combat::ADVERSAIRE as $camp => $adversaire){
            $this->enFuite[$camp] = array_fill_keys(Combat::ESCADRE, array());
            $this->flottes[$camp] = $this->armer($camp, $camps[$adversaire]['brouillage']);
            $this->vieDepart[$camp] = self::vieTotale($this->flottes[$camp]);
            $this->pertes[$camp] = array_fill_keys(Combat::ESCADRE, 0);
            $this->pertesLancees[$camp] = 0;
            $this->morts[$camp] = array();
            $this->retraite[$camp] = false;
            $brouille = isset(Heros::pouvoirs($camps[$adversaire]['heros'])[Heros::AMIRAL]);
            $this->pouvoirs[$camp] = $brouille ? null : Heros::pouvoirs($camps[$camp]['heros']);
        }
    }

    // The posture chosen by the player sets how much shield each ship raises, a nebula cuts them all.
    private function armer(string $camp, int $brouillage): array {
        $armee = $this->camps[$camp];
        $puissance = self::PERCENT + $armee['boucliers'] - $brouillage + Ordres::POSTURES[$armee['ordres']['posture']]['boucliers'];
        $flotte = array_fill_keys(Combat::ESCADRE, array());
        foreach($armee['flotte'] as $type => $unites){
            foreach($unites as $unite){
                $maximum = $this->zone === self::ZONE_NEBULEUSE ? 0 : intdiv($unite['bouclierMax'] * $puissance, self::PERCENT);
                $unite['recharge'] = $maximum === 0 ? 0 : $unite['recharge'] * $puissance / self::PERCENT;
                $unite['tracte'] = false;
                $unite['bouclierMax'] = $maximum;
                $unite['bouclier'] = in_array(self::BOUCLIERS, $unite['perdus'], true) ? 0 : $maximum;
                $flotte[$type][] = $unite;
            }
        }
        return $flotte;
    }

    // The harmless fleet of the tutorial has none of the traits of its camp.
    private function combatComme(string $camp, int $idCamp): bool {
        return $this->camps[$camp]['id_camp'] === $idCamp && !$this->camps[$camp]['inoffensif'];
    }

    private function jouer(string $titre, string $gauche): array {
        $vue = array('gauche' => $gauche, 'camps' => array(), 'initial' => array(), 'noms' => array());
        foreach(Combat::ESCADRE as $type){
            $vue['noms'][$type] = Vaisseau::CATALOGUE[$type]['nom'];
        }
        foreach(Combat::ADVERSAIRE as $camp => $adversaire){
            $visuels = Combat::visuels($this->flottes[$camp], $this->camps[$camp]['id_camp']);
            if(array_sum($this->chasseursALancer($camp)) > 0 && !isset($visuels[Vaisseau::CHASSEUR])){
                $visuels[Vaisseau::CHASSEUR] = Vue::visuelVaisseau(Vaisseau::CHASSEUR, $this->camps[$camp]['id_camp']);
            }
            $vue['camps'][$camp] = array('nom' => $this->camps[$camp]['nom'], 'visuels' => $visuels, 'heros' => $this->camps[$camp]['heros']);
            $vue['initial'][$camp] = Combat::etat($this->flottes[$camp]);
        }
        if(!$this->estFini()){
            $this->jouerLesPouvoirs();
        }
        $this->combattre();
        return $this->conclure($titre, $vue);
    }

    // It ends when a side is gone or has fled, or when nobody breaks anything for too long: the weaker one then gives up.
    private function combattre(): void {
        $progresAttendu = intdiv(($this->vieDepart[Combat::ATTAQUANT] + $this->vieDepart[Combat::DEFENSEUR]) * self::PROGRES_POURCENT, self::PERCENT);
        $plusBas = $this->vieDepart[Combat::ATTAQUANT] + $this->vieDepart[Combat::DEFENSEUR];
        $dernierProgres = 0;
        while(!$this->estFini() && $this->seconde - $dernierProgres < self::SECONDES_SANS_PROGRES){
            if($this->seconde % self::SECONDES_PAR_TOUR === 0){
                $this->ouvrirLeTour();
            }
            if($this->seconde % self::SECONDES_PAR_SALVE === 0){
                $this->tirerAuSort();
            }
            $this->passerUneSeconde();
            $this->seconde++;
            $vie = self::vieTotale($this->flottes[Combat::ATTAQUANT]) + self::vieTotale($this->flottes[Combat::DEFENSEUR]);
            if($plusBas - $vie >= $progresAttendu){
                $plusBas = $vie;
                $dernierProgres = $this->seconde;
            }
            if($this->seconde % self::SECONDES_PAR_SALVE === 0 || $this->estFini()){
                $this->finirLaSalve();
            }
        }
        if(!$this->estFini()){
            $this->abandonnerLePlusFaible();
        }
        if(count($this->salves) === 0){
            $this->noterSalve();
        }
    }

    private function finirLaSalve(): void {
        foreach(Combat::ADVERSAIRE as $camp => $adversaire){
            if($this->veutFuir($camp) && $this->peutFuir($camp)){
                $this->replier($camp);
            }
        }
        $this->noterSalve();
    }

    private function abandonnerLePlusFaible(): void {
        $plusFaible = Combat::ATTAQUANT;
        if(self::vieTotale($this->flottes[Combat::DEFENSEUR]) < self::vieTotale($this->flottes[Combat::ATTAQUANT])){
            $plusFaible = Combat::DEFENSEUR;
        }
        if($this->peutFuir($plusFaible)){
            $this->replier($plusFaible);
            $this->noterSalve();
        }
    }

    // Long battles are told in a few steps, each one carrying what happened since the step before.
    private function etapes(): array {
        $parEtape = (int) ceil(count($this->salves) / self::SALVES_MONTREES);
        $etapes = array();
        $notes = array();
        foreach($this->salves as $rang => $salve){
            $notes = array_merge($notes, $salve['notes']);
            $estLaDerniere = $rang === count($this->salves) - 1;
            if($estLaDerniere || ($rang + 1) % $parEtape === 0){
                $salve['notes'] = $notes;
                $salve['phase'] = 'Salve '.(count($etapes) + 1);
                $salve['texte'] = $salve['phase'];
                $etapes[] = $salve;
                $notes = array();
            }
        }
        return $etapes;
    }

    private function conclure(string $titre, array $vue): array {
        $flottes = array();
        $survivants = array();
        foreach(Combat::ADVERSAIRE as $camp => $adversaire){
            foreach(Combat::ESCADRE as $type){
                $unites = array_merge($this->flottes[$camp][$type], $this->enFuite[$camp][$type]);
                $flottes[$camp][$type] = self::rentrerAuHangar($unites);
            }
            $survivants[$camp] = Combat::compter($flottes[$camp]);
        }
        $vainqueur = $this->vainqueur();
        $pertes = $this->pertes;
        foreach($pertes as $camp => $parType){
            $pertes[$camp][Vaisseau::CHASSEUR] = $parType[Vaisseau::CHASSEUR] - $this->pertesLancees[$camp];
        }
        $epaves = $vainqueur === null ? 0 : self::valeurEpaves($pertes[Combat::ADVERSAIRE[$vainqueur]], $this->camps[Combat::ADVERSAIRE[$vainqueur]]['id_camp']);
        foreach(Combat::ADVERSAIRE as $camp => $adversaire){
            $vue['issue'][$camp] = $this->issueDe($camp, $vainqueur);
        }
        $vue['epaves'] = $epaves;
        $bilan = $this->bilan($vainqueur, $pertes, $epaves);
        return array(
            'pertes' => $pertes,
            'survivants' => $survivants,
            'flottes' => $flottes,
            'morts' => $this->morts,
            'fuite' => $this->retraite,
            'vainqueur' => $vainqueur,
            'epaves' => $epaves,
            'bilan' => $bilan,
            'rapport' => array(
                'titre' => $titre,
                'barres' => array(),
                'combat' => $vue,
                'etapes' => $this->etapes(),
                'pertes' => $this->pertes,
                'bilan' => $bilan,
            ),
        );
    }

    // The fighters launched for the battle leave the fleet, every other ship keeps a whole number of hull points.
    private static function rentrerAuHangar(array $unites): array {
        $gardees = array();
        foreach($unites as $unite){
            if(!$unite['lance']){
                $unite['vie'] = (int) ceil($unite['vie']);
                $gardees[] = $unite;
            }
        }
        return $gardees;
    }

    private function issueDe(string $camp, ?string $vainqueur): string {
        if($this->retraite[$camp]){
            return Combat::ISSUE_RETRAITE;
        }
        return $vainqueur === $camp ? Combat::ISSUE_VICTOIRE : Combat::ISSUE_DEFAITE;
    }

    // Nobody wins while both sides still hold the orbit.
    private function vainqueur(): ?string {
        if(!$this->estFini()){
            return null;
        }
        foreach(Combat::ADVERSAIRE as $camp => $adversaire){
            if(self::vieTotale($this->flottes[$camp]) > 0){
                return $camp;
            }
        }
        return null;
    }

    private function bilan(?string $vainqueur, array $pertes, int $epaves): string {
        $attaquant = $this->camps[Combat::ATTAQUANT]['nom'];
        $defenseur = $this->camps[Combat::DEFENSEUR]['nom'];
        $sansVainqueur = !$this->estFini() || ($this->retraite[Combat::ATTAQUANT] && $this->retraite[Combat::DEFENSEUR]);
        $bilan = $sansVainqueur ? 'Combat sans vainqueur.' : 'Les deux flottes sont anéanties.';
        if($this->vieDepart[Combat::DEFENSEUR] === 0 && $vainqueur === Combat::ATTAQUANT){
            $bilan = 'Aucun vaisseau de '.$defenseur.' en orbite : '.$attaquant.' domine l\'espace aérien.';
        }
        elseif($vainqueur !== null){
            $perdusParLAttaquant = quantite('vaisseau', 'vaisseaux', array_sum($pertes[Combat::ATTAQUANT]));
            $perdusParLeDefenseur = quantite('vaisseau', 'vaisseaux', array_sum($pertes[Combat::DEFENSEUR]));
            $bilan = 'Victoire de '.$this->camps[$vainqueur]['nom'].' : ';
            $bilan .= $attaquant.' perd '.$perdusParLAttaquant.', '.$defenseur.' perd '.$perdusParLeDefenseur.'.';
            $bilan .= ' Épaves récupérées : +'.$epaves.ESPACE_INSECABLE.'cr.';
        }
        foreach(Combat::ADVERSAIRE as $camp => $adversaire){
            if($this->retraite[$camp]){
                $bilan .= ' '.$this->camps[$camp]['nom'].' bat en retraite.';
            }
        }
        return $bilan;
    }

    private static function valeurEpaves(array $pertes, ?int $idCamp): int {
        $prix = 0;
        foreach($pertes as $type => $nombre){
            if($nombre > 0 && $type !== Vaisseau::STATION){
                $prix += $nombre * Modele::de($type, $idCamp)['prix'];
            }
        }
        return intdiv($prix * Combat::EPAVE_VAISSEAU_POURCENT, self::PERCENT);
    }

    private static function vieTotale(array $flotte): float {
        $vie = 0;
        foreach($flotte as $unites){
            foreach($unites as $unite){
                $vie += $unite['vie'];
            }
        }
        return $vie;
    }

    private function estFini(): bool {
        foreach(Combat::ADVERSAIRE as $camp => $adversaire){
            if(array_sum(array_map('count', $this->flottes[$camp])) === 0){
                return true;
            }
        }
        return false;
    }

    private function ouvrirLeTour(): void {
        foreach(Combat::ADVERSAIRE as $camp => $adversaire){
            if($this->seconde === 0){
                $this->lancerLesChasseurs($camp);
            }
            $this->tracter($camp, $this->rayonsTracteurs($adversaire));
        }
        if($this->zone === self::ZONE_ASTEROIDES){
            $this->traverserLesAsteroides();
        }
        $this->tirerDepuisLeSol();
    }

    // The luck of each side for the coming salvo; a seer makes the first one of the enemy miss.
    private function tirerAuSort(): void {
        foreach(Combat::ADVERSAIRE as $camp => $adversaire){
            $this->alea[$camp] = random_int(self::PERCENT - Combat::ALEA_POURCENT, self::PERCENT + Combat::ALEA_POURCENT) / self::PERCENT;
            if($this->seconde === 0 && isset($this->pouvoirs[$adversaire][Heros::VOYANT])){
                $this->alea[$camp] = 0;
            }
        }
    }

    // One beam per big ship whose weapons still work, none in a nebula.
    private function rayonsTracteurs(string $camp): int {
        if($this->zone === self::ZONE_NEBULEUSE){
            return 0;
        }
        $rayons = 0;
        foreach(self::TRACTEURS as $type){
            foreach($this->flottes[$camp][$type] as $unite){
                if(!in_array(self::ARMES, $unite['perdus'], true)){
                    $rayons++;
                }
            }
        }
        return $rayons;
    }

    // Each beam holds one medium ship, which does not fire for a minute.
    private function tracter(string $camp, int $rayons): void {
        foreach(self::TRACTABLES as $type){
            foreach(array_keys($this->flottes[$camp][$type]) as $rang){
                $this->flottes[$camp][$type][$rang]['tracte'] = $rayons > 0;
                $rayons--;
            }
        }
    }

    private function rechargerLesBoucliers(string $camp): void {
        foreach($this->flottes[$camp] as $type => $unites){
            foreach($unites as $rang => $unite){
                if($unite['bouclier'] < $unite['bouclierMax'] && !in_array(self::BOUCLIERS, $unite['perdus'], true)){
                    $recharge = $unite['recharge'] * $unite['vie'] / $unite['maximum'];
                    $this->flottes[$camp][$type][$rang]['bouclier'] = min($unite['bouclierMax'], $unite['bouclier'] + $recharge);
                }
            }
        }
    }

    // How many fighters the hangars still working send out, by type of ship.
    private function chasseursALancer(string $camp): array {
        $departs = array(Vaisseau::STATION => 0, Vaisseau::CAPITAL => 0);
        foreach($this->flottes[$camp][Vaisseau::STATION] as $station){
            if(!in_array(self::HANGAR, $station['perdus'], true)){
                $departs[Vaisseau::STATION] += $station['niveau'];
            }
        }
        if($this->combatComme($camp, Camp::EMPIRE)){
            foreach($this->flottes[$camp][Vaisseau::CAPITAL] as $capital){
                if(!in_array(self::HANGAR, $capital['perdus'], true)){
                    $departs[Vaisseau::CAPITAL] += self::CHASSEURS_PAR_CAPITAL;
                }
            }
        }
        return $departs;
    }

    private function lancerLesChasseurs(string $camp): void {
        foreach($this->chasseursALancer($camp) as $type => $nombre){
            if($nombre === 0){
                continue;
            }
            for($i = 0; $i < $nombre; $i++){
                $chasseur = Vaisseau::uniteNeuve(Vaisseau::CHASSEUR, $this->camps[$camp]['id_camp']);
                $chasseur['lance'] = true;
                $chasseur['tracte'] = false;
                $this->flottes[$camp][Vaisseau::CHASSEUR][] = $chasseur;
            }
            $this->notes[] = Vaisseau::CATALOGUE[$type]['nom'].' : '.quantite('chasseur', 'chasseurs', $nombre);
        }
    }

    private function traverserLesAsteroides(): void {
        foreach(Combat::ADVERSAIRE as $camp => $adversaire){
            foreach(Combat::LOURDS as $type){
                if($type === Vaisseau::STATION){
                    continue;
                }
                foreach($this->flottes[$camp][$type] as $rang => $unite){
                    $degats = min(max(0, $unite['vie'] - self::COQUE_MINIMUM), intdiv($unite['maximum'] * self::ASTEROIDES_POURCENT, self::PERCENT));
                    $this->flottes[$camp][$type][$rang]['vie'] -= $degats;
                    $this->perdreDesPoints($this->flottes[$camp][$type][$rang], $this->camps[$adversaire]['ordres']['cible']);
                }
            }
        }
        $this->notes[] = self::ZONES[self::ZONE_ASTEROIDES]['nom'];
    }

    // The guns of the planet only serve the side that holds it.
    private function tirerDepuisLeSol(): void {
        foreach(Combat::ADVERSAIRE as $camp => $adversaire){
            foreach($this->camps[$camp]['appuis'] as $batiment){
                $cible = $this->plusGros($adversaire, $batiment === Batiment::CANON_IONS);
                if($cible === null){
                    continue;
                }
                if($batiment === Batiment::CANON_IONS){
                    $this->flottes[$adversaire][$cible['type']][$cible['rang']]['bouclier'] = 0;
                }
                else{
                    $this->entamerLaCoque($adversaire, $cible['type'], $cible['rang'], self::DEGATS_HYPERVITESSE);
                }
                $this->notes[] = Batiment::CATALOGUE[$batiment]['nom'];
            }
        }
    }

    private function plusGros(string $camp, bool $sousBouclier): ?array {
        $cible = null;
        foreach($this->flottes[$camp] as $type => $unites){
            foreach($unites as $rang => $unite){
                $valeur = $sousBouclier ? $unite['bouclier'] : $unite['maximum'];
                if($valeur > 0 && ($cible === null || $valeur > $cible['valeur'])){
                    $cible = array('type' => $type, 'rang' => $rang, 'valeur' => $valeur);
                }
            }
        }
        return $cible;
    }

    private function jouerLesPouvoirs(): void {
        foreach(Combat::ADVERSAIRE as $camp => $adversaire){
            $amiral = Heros::pouvoirs($this->camps[$camp]['heros'])[Heros::AMIRAL] ?? null;
            if($amiral !== null){
                $this->notes[] = Heros::ARCHETYPES[Heros::AMIRAL]['pouvoir'].' : '.$amiral;
            }
            if(isset($this->pouvoirs[$camp][Heros::VOYANT])){
                $this->notes[] = Heros::ARCHETYPES[Heros::VOYANT]['pouvoir'].' : '.$this->pouvoirs[$camp][Heros::VOYANT];
            }
            $cible = $this->plusGros($adversaire, false);
            if(isset($this->pouvoirs[$camp][Heros::AS_PILOTE]) && $cible !== null){
                $this->entamerLaCoque($adversaire, $cible['type'], $cible['rang'], intdiv($cible['valeur'] * Heros::COUP_AU_BUT_POURCENT, self::PERCENT));
                $this->notes[] = Heros::ARCHETYPES[Heros::AS_PILOTE]['pouvoir'].' : '.$this->pouvoirs[$camp][Heros::AS_PILOTE];
            }
        }
    }

    // Both sides aim before anyone is hit: nobody gains from firing first.
    private function passerUneSeconde(): void {
        $tirs = array();
        foreach(Combat::ADVERSAIRE as $camp => $adversaire){
            $tirs[$adversaire] = $this->viser($camp);
        }
        foreach($tirs as $camp => $degatsParType){
            foreach($degatsParType as $type => $degats){
                $this->toucher($camp, $type, $degats);
            }
            $this->rechargerLesBoucliers($camp);
        }
    }

    // The damage dealt this second to each type of enemy ship.
    private function viser(string $camp): array {
        if($this->camps[$camp]['inoffensif']){
            return array();
        }
        $adversaire = Combat::ADVERSAIRE[$camp];
        $cibles = $this->ciblesPossibles($adversaire);
        $groupes = $this->puissances($camp);
        if($this->camps[$camp]['ordres']['formation'] === Ordres::ENCERCLER){
            $groupes = array(self::rassembler($groupes));
        }
        $degats = array();
        foreach($groupes as $puissance){
            $type = self::choisirLaCible($puissance, $cibles);
            $infliges = self::degatsSur($puissance, $cibles[$type]);
            $cibles[$type]['promis'] += $infliges;
            $degats[$type] = ($degats[$type] ?? 0) + $infliges * $this->encaissement($adversaire);
        }
        return $degats;
    }

    // One target per type of ship: the one closest to its end.
    private function ciblesPossibles(string $camp): array {
        $cibles = array();
        foreach($this->flottes[$camp] as $type => $unites){
            foreach($unites as $unite){
                $resistance = self::resistance($unite);
                if(!isset($cibles[$type]) || $resistance < $cibles[$type]['resistance']){
                    $cibles[$type] = array(
                        'escadron' => in_array($type, Combat::LEGERS, true),
                        'resistance' => $resistance,
                        'recharge' => $unite['recharge'],
                        'agilite' => $unite['agilite'],
                        'sansBouclier' => $unite['bouclier'] <= 0,
                        'promis' => 0,
                    );
                }
            }
        }
        return $cibles;
    }

    private static function resistance(array $unite): float {
        return $unite['vie'] * self::COQUE_VISEE_POURCENT / self::PERCENT + $unite['bouclier'];
    }

    // The fire of each type of ship this second, on big ships, on squadrons, and by torpedoes.
    private function puissances(string $camp): array {
        $brouillage = $this->brouillage(Combat::ADVERSAIRE[$camp]);
        $puissances = array();
        foreach($this->flottes[$camp] as $type => $unites){
            if(count($unites) === 0){
                continue;
            }
            $bonus = $this->bonusDeTir($camp, $type);
            $puissances[$type] = array('gros' => 0, 'escadrons' => 0, 'torpilles' => 0);
            foreach($unites as $unite){
                if($unite['tracte'] || $this->estCloueAuSol($camp, $unite)){
                    continue;
                }
                $etat = $bonus * $unite['vie'] / $unite['maximum'];
                if(in_array(self::ARMES, $unite['perdus'], true)){
                    $etat = $etat * self::ARMES_PERDUES_POURCENT / self::PERCENT;
                }
                $puissances[$type]['gros'] += $unite['tir'] * $etat;
                $puissances[$type]['escadrons'] += $unite['tirEscadrons'] * $unite['agilite'] * $etat;
                $puissances[$type]['torpilles'] += $unite['torpilles'] * $etat * $brouillage;
            }
        }
        return $puissances;
    }

    private function bonusDeTir(string $camp, string $type): float {
        $bonus = Ordres::POSTURES[$this->camps[$camp]['ordres']['posture']]['degats'];
        if($this->pouvoirs[$camp] !== null){
            $bonus += $this->camps[$camp]['bonus'];
        }
        if(in_array($type, Combat::LEGERS, true) && isset($this->pouvoirs[$camp][Heros::AS_PILOTE])){
            $bonus += Heros::CHASSEURS_AS_POURCENT;
        }
        return $this->alea[$camp] * (self::PERCENT + $bonus) / self::PERCENT;
    }

    // What is left of the torpedoes fired at a fleet that jams them.
    private function brouillage(string $camp): float {
        if($this->zone === self::ZONE_NEBULEUSE){
            return 1;
        }
        $brouilleurs = 0;
        foreach(self::BROUILLEURS as $type){
            $brouilleurs += count($this->flottes[$camp][$type]);
        }
        return (self::PERCENT - min(self::BROUILLEUR_MAXIMUM_POURCENT, $brouilleurs * self::BROUILLEUR_POURCENT)) / self::PERCENT;
    }

    // More life and more dodging are the same as weaker blows.
    private function encaissement(string $camp): float {
        $protection = $this->camps[$camp]['vie'] + Ordres::POSTURES[$this->camps[$camp]['ordres']['posture']]['esquive'];
        return self::PERCENT / (self::PERCENT + $protection);
    }

    private static function rassembler(array $groupes): array {
        $ensemble = array('gros' => 0, 'escadrons' => 0, 'torpilles' => 0);
        foreach($groupes as $puissance){
            foreach($puissance as $arme => $tir){
                $ensemble[$arme] += $tir;
            }
        }
        return $ensemble;
    }

    // Nimble squadrons are hard to hit, and torpedoes only bite on a big ship whose shield is down.
    private static function degatsSur(array $puissance, array $cible): float {
        if($cible['escadron']){
            return $puissance['escadrons'] / $cible['agilite'];
        }
        return $puissance['gros'] + ($cible['sansBouclier'] ? $puissance['torpilles'] : 0);
    }

    // The target that falls the soonest with the help already promised, leaving aside those already doomed.
    private static function choisirLaCible(array $puissance, array $cibles): string {
        $choix = null;
        foreach($cibles as $type => $cible){
            $candidate = array(
                'condamnee' => self::secondesPourAbattre($cible, $cible['promis']) <= self::SECONDES_POUR_ABATTRE,
                'secondes' => self::secondesPourAbattre($cible, $cible['promis'] + self::degatsSur($puissance, $cible)),
                'type' => $type,
            );
            if($choix === null || $candidate < $choix){
                $choix = $candidate;
            }
        }
        return $choix['type'];
    }

    private static function secondesPourAbattre(array $cible, float $degats): float {
        if($degats <= $cible['recharge']){
            return INF;
        }
        return $cible['resistance'] / ($degats - $cible['recharge']);
    }

    // Fighters carried by a ship whose hangar is gone cannot take off.
    private function estCloueAuSol(string $camp, array $unite): bool {
        if($unite['hote'] === null){
            return false;
        }
        foreach($this->flottes[$camp] as $unites){
            foreach($unites as $hote){
                if($hote['id'] === $unite['hote']){
                    return in_array(self::HANGAR, $hote['perdus'], true);
                }
            }
        }
        return false;
    }

    // The ships of a type closest to their end fall first, what is left over goes to the next ones.
    private function toucher(string $camp, string $type, float $degats): void {
        $percee = $this->combatComme(Combat::ADVERSAIRE[$camp], Camp::PIRATES) ? self::PERCEE_POURCENT / self::PERCENT : 0;
        $visee = $this->camps[Combat::ADVERSAIRE[$camp]]['ordres']['cible'];
        uasort($this->flottes[$camp][$type], fn($premiere, $seconde) => self::resistance($premiere) <=> self::resistance($seconde));
        foreach(array_keys($this->flottes[$camp][$type]) as $rang){
            if($degats <= 0){
                break;
            }
            $unite = $this->flottes[$camp][$type][$rang];
            $absorbes = min($unite['bouclier'], $degats * (1 - $percee));
            $surLaCoque = $degats - $absorbes;
            $degats = max(0, $surLaCoque - $unite['vie']);
            $unite['bouclier'] -= $absorbes;
            $unite['vie'] -= $surLaCoque;
            if($unite['vie'] <= 0){
                $this->retirer($camp, $type, $rang);
                continue;
            }
            $this->perdreDesPoints($unite, $visee);
            $this->flottes[$camp][$type][$rang] = $unite;
        }
        $this->flottes[$camp][$type] = array_values($this->flottes[$camp][$type]);
    }

    private function entamerLaCoque(string $camp, string $type, int $rang, int $degats): void {
        if($degats >= $this->flottes[$camp][$type][$rang]['vie']){
            $this->retirer($camp, $type, $rang);
            $this->flottes[$camp][$type] = array_values($this->flottes[$camp][$type]);
            return;
        }
        $this->flottes[$camp][$type][$rang]['vie'] -= $degats;
        $this->perdreDesPoints($this->flottes[$camp][$type][$rang], $this->camps[Combat::ADVERSAIRE[$camp]]['ordres']['cible']);
    }

    private function retirer(string $camp, string $type, int $rang): void {
        $unite = $this->flottes[$camp][$type][$rang];
        unset($this->flottes[$camp][$type][$rang]);
        $this->pertes[$camp][$type]++;
        if($unite['lance']){
            $this->pertesLancees[$camp]++;
        }
        if($unite['id'] !== null){
            $this->morts[$camp][] = $unite['id'];
        }
    }

    private function perdreDesPoints(array &$unite, string $cible): void {
        foreach(self::pointsPerdus($unite, $cible) as $point){
            $unite['perdus'][] = $point;
            if($point === self::BOUCLIERS){
                $unite['bouclier'] = 0;
            }
            $this->notes[] = $unite['nom'].' : '.self::POINTS[$point].' hors service';
        }
    }

    // The hull gives way in equal steps, each one costing a vital point, the one aimed at first.
    public static function pointsPerdus(array $unite, string $cible): array {
        $points = Vaisseau::POINTS_VITAUX[$unite['type']] ?? array();
        if(count($points) === 0){
            return array();
        }
        $attendus = min(count($points), (int) (($unite['maximum'] - $unite['vie']) * (count($points) + 1) / $unite['maximum']));
        $restants = array_values(array_diff($points, $unite['perdus']));
        if(in_array($cible, $restants, true)){
            $restants = array_merge(array($cible), array_values(array_diff($restants, array($cible))));
        }
        return array_slice($restants, 0, max(0, $attendus - count($unite['perdus'])));
    }

    private function peutFuir(string $camp): bool {
        $adversaire = Combat::ADVERSAIRE[$camp];
        if($this->retraite[$camp] || !$this->camps[$camp]['fuite']){
            return false;
        }
        $retenu = count($this->flottes[$adversaire][Vaisseau::RESTRICTOR]) > 0 || $this->camps[$adversaire]['puits'];
        return !$retenu || isset($this->pouvoirs[$camp][Heros::CONTREBANDIER]);
    }

    private function veutFuir(string $camp): bool {
        $vieRestante = self::vieTotale($this->flottes[$camp]);
        return $vieRestante > 0 && $vieRestante * self::PERCENT <= $this->vieDepart[$camp] * (self::PERCENT - $this->camps[$camp]['ordres']['retraite']);
    }

    // The station and the ships without engines stay behind.
    private function replier(string $camp): void {
        $this->retraite[$camp] = true;
        foreach(Combat::ESCADRE as $type){
            $retenus = array();
            foreach($this->flottes[$camp][$type] as $unite){
                if($type === Vaisseau::STATION || in_array(self::MOTEURS, $unite['perdus'], true)){
                    $retenus[] = $unite;
                    continue;
                }
                $this->enFuite[$camp][$type][] = $unite;
            }
            $this->flottes[$camp][$type] = $retenus;
        }
    }

    private function noterSalve(): void {
        $etat = array();
        foreach(Combat::ADVERSAIRE as $camp => $adversaire){
            $etat[$camp] = Combat::etat($this->flottes[$camp]);
        }
        $this->salves[] = array('notes' => $this->notes, 'valeurs' => array(), 'etat' => $etat, 'pertes' => $this->pertes);
        $this->notes = array();
    }

}
