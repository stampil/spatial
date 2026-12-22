<?php

// A space battle: rounds of salvos, one ship type after the other, until a side is gone or the last round ends.
class Bataille {

    const PERCENT = 100;
    const TOURS_MAXIMUM = 3;
    const PLACES_ENGAGEES = 40;
    const PART_PRINCIPALE_POURCENT = 75;
    const BONUS_PHASE_POURCENT = 25;
    const RECHARGE_POURCENT = 25;
    const ARMES_PERDUES_POURCENT = 50;
    const CHASSEUR_SUR_CAPITAL_POURCENT = 200;
    const ASTEROIDES_POURCENT = 5;
    const DEGATS_HYPERVITESSE = 100;
    const BROUILLEUR_POURCENT = 10;
    const BROUILLEUR_MAXIMUM_POURCENT = 50;
    const COQUE_MINIMUM = 1;
    // What sets each camp apart in space.
    const CHASSEURS_PAR_CAPITAL = 2;
    const BOUCLIER_ESCADRILLE = 20;
    const ESCADRILLES = array(Vaisseau::CHASSEUR, Vaisseau::TORPILLEUR);
    const PERCEE_POURCENT = 25;
    const MOTEURS = 'moteurs';
    const BOUCLIERS = 'boucliers';
    const ARMES = 'armes';
    const HANGAR = 'hangar';
    const POINTS = array(self::ARMES => 'armes', self::BOUCLIERS => 'boucliers', self::HANGAR => 'hangar', self::MOTEURS => 'moteurs');
    const ZONE_ASTEROIDES = 'asteroides';
    const ZONE_NEBULEUSE = 'nebuleuse';
    const ZONES = array(
        self::ZONE_ASTEROIDES => array('nom' => 'Champ d\'astéroïdes', 'effet' => 'Les gros vaisseaux y perdent '.self::ASTEROIDES_POURCENT.ESPACE_INSECABLE.'% de coque par tour de combat.'),
        self::ZONE_NEBULEUSE => array('nom' => 'Nébuleuse', 'effet' => 'Boucliers et pouvoirs des vaisseaux coupés pendant les combats.'),
    );
    const TRACTABLES = array(Vaisseau::CORVETTE, Vaisseau::FREGATE, Vaisseau::BOMBARDIER);
    const BROUILLEURS = array(Vaisseau::CORVETTE, Vaisseau::RESTRICTOR);

    private array $camps;
    private ?string $zone;
    private array $flottes = array();
    private array $reserves = array();
    private array $enFuite = array();
    private array $vieDepart = array();
    private array $pertes = array();
    private array $pertesLancees = array();
    private array $morts = array();
    private array $retraite = array();
    private array $bonusDePhase = array();
    private array $pouvoirs = array();
    private array $aTracter = array();
    private array $etapes = array();
    private array $notes = array();
    private bool $premiereSalve = true;

    public static function livrer(string $titre, array $camps, string $gauche, ?string $zone): array {
        return (new Bataille($camps, $zone))->jouer($titre, $gauche);
    }

    private function __construct(array $camps, ?string $zone) {
        $this->camps = $camps;
        $this->zone = $zone;
        foreach(Combat::ADVERSAIRE as $camp => $adversaire){
            $this->flottes[$camp] = array_fill_keys(Combat::ESCADRE, array());
            $this->enFuite[$camp] = array_fill_keys(Combat::ESCADRE, array());
            $this->reserves[$camp] = $this->armer($camp, $camps[$adversaire]['brouillage']);
            $this->vieDepart[$camp] = self::vieTotale($this->reserves[$camp]);
            $this->pertes[$camp] = array_fill_keys(Combat::ESCADRE, 0);
            $this->pertesLancees[$camp] = 0;
            $this->morts[$camp] = array();
            $this->retraite[$camp] = false;
            $this->bonusDePhase[$camp] = 0;
            $this->aTracter[$camp] = 0;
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
                if($this->combatComme($camp, Camp::REBELLION) && in_array($type, self::ESCADRILLES, true)){
                    $unite['bouclierMax'] = self::BOUCLIER_ESCADRILLE;
                }
                $maximum = $this->zone === self::ZONE_NEBULEUSE ? 0 : intdiv($unite['bouclierMax'] * $puissance, self::PERCENT);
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
            $visuels = Combat::visuels($this->reserves[$camp], $this->camps[$camp]['id_camp']);
            if(array_sum($this->chasseursALancer($camp, $this->reserves[$camp])) > 0 && !isset($visuels[Vaisseau::CHASSEUR])){
                $visuels[Vaisseau::CHASSEUR] = Vue::visuelVaisseau(Vaisseau::CHASSEUR, $this->camps[$camp]['id_camp']);
            }
            $vue['camps'][$camp] = array('nom' => $this->camps[$camp]['nom'], 'visuels' => $visuels, 'heros' => $this->camps[$camp]['heros']);
            $this->engager($camp);
            $vue['initial'][$camp] = $this->etat($camp);
        }
        if(!$this->estFini()){
            $this->jouerLesPouvoirs();
        }
        for($tour = 1; $tour <= self::TOURS_MAXIMUM && !$this->estFini(); $tour++){
            $this->ouvrirLeTour($tour);
            foreach(Combat::ESCADRE as $type){
                if($this->estFini()){
                    break;
                }
                $this->tirer($type);
            }
        }
        if(count($this->etapes) === 0){
            $this->noterEtape('Orbite');
        }
        return $this->conclure($titre, $vue);
    }

    private function conclure(string $titre, array $vue): array {
        $flottes = array();
        $survivants = array();
        foreach(Combat::ADVERSAIRE as $camp => $adversaire){
            foreach(Combat::ESCADRE as $type){
                $unites = array_merge($this->flottes[$camp][$type], $this->reserves[$camp][$type], $this->enFuite[$camp][$type]);
                $flottes[$camp][$type] = array_values(array_filter($unites, fn($unite) => !$unite['lance']));
            }
            $survivants[$camp] = Combat::compter($flottes[$camp]);
        }
        $vainqueur = $this->vainqueur();
        $pertes = $this->pertes;
        foreach($pertes as $camp => $parType){
            $pertes[$camp][Vaisseau::CHASSEUR] = $parType[Vaisseau::CHASSEUR] - $this->pertesLancees[$camp];
        }
        $epaves = $vainqueur === null ? 0 : self::valeurEpaves($pertes[Combat::ADVERSAIRE[$vainqueur]]);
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
                'etapes' => $this->etapes,
                'pertes' => $this->pertes,
                'bilan' => $bilan,
            ),
        );
    }

    private function issueDe(string $camp, ?string $vainqueur): string {
        if($this->retraite[$camp]){
            return Combat::ISSUE_RETRAITE;
        }
        return $vainqueur === $camp ? Combat::ISSUE_VICTOIRE : Combat::ISSUE_DEFAITE;
    }

    private function vainqueur(): ?string {
        $forces = array();
        foreach(Combat::ADVERSAIRE as $camp => $adversaire){
            $forces[$camp] = self::vieTotale($this->flottes[$camp]) + self::vieTotale($this->reserves[$camp]);
        }
        if($forces[Combat::ATTAQUANT] > $forces[Combat::DEFENSEUR]){
            return Combat::ATTAQUANT;
        }
        return $forces[Combat::DEFENSEUR] > 0 ? Combat::DEFENSEUR : null;
    }

    private function bilan(?string $vainqueur, array $pertes, int $epaves): string {
        $attaquant = $this->camps[Combat::ATTAQUANT]['nom'];
        $defenseur = $this->camps[Combat::DEFENSEUR]['nom'];
        $bilan = $this->retraite[Combat::ATTAQUANT] && $this->retraite[Combat::DEFENSEUR] ? 'Combat sans vainqueur.' : 'Les deux flottes sont anéanties.';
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

    private static function valeurEpaves(array $pertes): int {
        $prix = 0;
        foreach($pertes as $type => $nombre){
            $prix += $nombre * Vaisseau::CATALOGUE[$type]['prix'];
        }
        return intdiv($prix * Combat::EPAVE_VAISSEAU_POURCENT, self::PERCENT);
    }

    private static function vieTotale(array $flotte): int {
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
            if(self::vieTotale($this->flottes[$camp]) + self::vieTotale($this->reserves[$camp]) === 0){
                return true;
            }
        }
        return false;
    }

    // Only so many ships fit in the fight at once: the others wait and take the place of the losses, heaviest first.
    private function engager(string $camp): int {
        $places = self::PLACES_ENGAGEES;
        foreach($this->flottes[$camp] as $type => $unites){
            $places -= count(array_filter($unites, fn($unite) => !$unite['lance'])) * Vaisseau::COMBAT[$type]['places'];
        }
        $arrives = 0;
        foreach(array_reverse(Combat::ESCADRE) as $type){
            $cout = Vaisseau::COMBAT[$type]['places'];
            while(count($this->reserves[$camp][$type]) > 0 && $places >= $cout){
                $this->flottes[$camp][$type][] = array_shift($this->reserves[$camp][$type]);
                $places -= $cout;
                $arrives++;
            }
        }
        return $arrives;
    }

    private function ouvrirLeTour(int $tour): void {
        foreach(Combat::ADVERSAIRE as $camp => $adversaire){
            if($tour > 1 && $this->engager($camp) > 0){
                $this->noterEtape('Renforts : '.$this->camps[$camp]['nom']);
            }
            if($tour > 1){
                $this->rechargerLesBoucliers($camp);
            }
            $this->lancerLesChasseurs($camp);
            $this->aTracter[$camp] = $this->rayonsTracteurs($adversaire);
        }
        if($this->zone === self::ZONE_ASTEROIDES){
            $this->traverserLesAsteroides();
        }
        $this->tirerDepuisLeSol();
    }

    // One beam per capital ship whose weapons still work, none in a nebula.
    private function rayonsTracteurs(string $camp): int {
        if($this->zone === self::ZONE_NEBULEUSE){
            return 0;
        }
        $rayons = 0;
        foreach($this->flottes[$camp][Vaisseau::CAPITAL] as $unite){
            if(!in_array(self::ARMES, $unite['perdus'], true)){
                $rayons++;
            }
        }
        return $rayons;
    }

    private function rechargerLesBoucliers(string $camp): void {
        foreach($this->flottes[$camp] as $type => $unites){
            foreach($unites as $rang => $unite){
                if(!in_array(self::BOUCLIERS, $unite['perdus'], true)){
                    $recharge = intdiv($unite['bouclierMax'] * self::RECHARGE_POURCENT, self::PERCENT);
                    $this->flottes[$camp][$type][$rang]['bouclier'] = min($unite['bouclierMax'], $unite['bouclier'] + $recharge);
                }
            }
        }
    }

    // How many fighters the hangars still working send out, by type of ship.
    private function chasseursALancer(string $camp, array $flotte): array {
        $departs = array(Vaisseau::STATION => 0, Vaisseau::CAPITAL => 0);
        foreach($flotte[Vaisseau::STATION] as $station){
            if(!in_array(self::HANGAR, $station['perdus'], true)){
                $departs[Vaisseau::STATION] += $station['niveau'];
            }
        }
        if($this->combatComme($camp, Camp::EMPIRE)){
            foreach($flotte[Vaisseau::CAPITAL] as $capital){
                if(!in_array(self::HANGAR, $capital['perdus'], true)){
                    $departs[Vaisseau::CAPITAL] += self::CHASSEURS_PAR_CAPITAL;
                }
            }
        }
        return $departs;
    }

    private function lancerLesChasseurs(string $camp): void {
        foreach($this->chasseursALancer($camp, $this->flottes[$camp]) as $type => $nombre){
            if($nombre === 0){
                continue;
            }
            for($i = 0; $i < $nombre; $i++){
                $chasseur = Vaisseau::uniteNeuve(Vaisseau::CHASSEUR);
                $chasseur['lance'] = true;
                $this->flottes[$camp][Vaisseau::CHASSEUR][] = $chasseur;
            }
            $this->noterEtape(Vaisseau::CATALOGUE[$type]['nom'].' : '.quantite('chasseur', 'chasseurs', $nombre));
        }
    }

    private function traverserLesAsteroides(): void {
        foreach(Combat::ADVERSAIRE as $camp => $adversaire){
            foreach(Combat::LOURDS as $type){
                if($type === Vaisseau::STATION){
                    continue;
                }
                foreach($this->flottes[$camp][$type] as $rang => $unite){
                    $degats = min($unite['vie'] - self::COQUE_MINIMUM, intdiv($unite['maximum'] * self::ASTEROIDES_POURCENT, self::PERCENT));
                    $this->flottes[$camp][$type][$rang]['vie'] -= $degats;
                    $this->perdreDesPoints($this->flottes[$camp][$type][$rang], $this->camps[$adversaire]['ordres']['cible']);
                }
            }
        }
        $this->noterEtape(self::ZONES[self::ZONE_ASTEROIDES]['nom']);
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
                $this->noterEtape(Batiment::CATALOGUE[$batiment]['nom']);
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
                $this->noterEtape(Heros::ARCHETYPES[Heros::AMIRAL]['pouvoir'].' : '.$amiral);
            }
            if(isset($this->pouvoirs[$camp][Heros::VOYANT])){
                $this->noterEtape(Heros::ARCHETYPES[Heros::VOYANT]['pouvoir'].' : '.$this->pouvoirs[$camp][Heros::VOYANT]);
            }
            $cible = $this->plusGros($adversaire, false);
            if(isset($this->pouvoirs[$camp][Heros::AS_PILOTE]) && $cible !== null){
                $this->entamerLaCoque($adversaire, $cible['type'], $cible['rang'], intdiv($cible['valeur'] * Heros::COUP_AU_BUT_POURCENT, self::PERCENT));
                $this->noterEtape(Heros::ARCHETYPES[Heros::AS_PILOTE]['pouvoir'].' : '.$this->pouvoirs[$camp][Heros::AS_PILOTE]);
            }
        }
    }

    private function tirer(string $type): void {
        $presents = 0;
        $degats = array();
        foreach(Combat::ADVERSAIRE as $camp => $adversaire){
            $presents += count($this->flottes[$camp][$type]);
            $degats[$camp] = $this->puissance($camp, $type);
        }
        if($presents === 0){
            return;
        }
        foreach(Combat::ADVERSAIRE as $camp => $adversaire){
            if($this->premiereSalve && isset($this->pouvoirs[$adversaire][Heros::VOYANT])){
                $degats[$camp] = 0;
            }
        }
        $this->premiereSalve = false;
        foreach(Combat::ADVERSAIRE as $camp => $adversaire){
            $this->encaisser($adversaire, $type, $this->attenuer($degats[$camp], $adversaire, $type));
            $this->bonusDePhase[$camp] = 0;
        }
        foreach(Combat::ADVERSAIRE as $camp => $adversaire){
            if($degats[$camp] > $degats[$adversaire]){
                $this->bonusDePhase[$camp] = self::BONUS_PHASE_POURCENT;
            }
            $this->battreEnRetraite($camp);
        }
        $this->noterEtape(Vaisseau::CATALOGUE[$type]['nom']);
    }

    private function puissance(string $camp, string $type): int {
        if($this->camps[$camp]['inoffensif']){
            return 0;
        }
        $force = 0;
        foreach($this->flottes[$camp][$type] as $unite){
            if($this->estTracte($camp, $type) || $this->estCloueAuSol($camp, $unite)){
                continue;
            }
            $force += in_array(self::ARMES, $unite['perdus'], true) ? intdiv($unite['force'] * self::ARMES_PERDUES_POURCENT, self::PERCENT) : $unite['force'];
        }
        $bonus = $this->bonusDePhase[$camp] + Ordres::POSTURES[$this->camps[$camp]['ordres']['posture']]['degats'];
        if($this->pouvoirs[$camp] !== null){
            $bonus += $this->camps[$camp]['bonus'];
        }
        if($type === Vaisseau::CHASSEUR && isset($this->pouvoirs[$camp][Heros::AS_PILOTE])){
            $bonus += Heros::CHASSEURS_AS_POURCENT;
        }
        return intdiv(Combat::alea($force) * (self::PERCENT + $bonus), self::PERCENT);
    }

    // Each enemy capital ship holds one medium ship in its beam per round.
    private function estTracte(string $camp, string $type): bool {
        if($this->aTracter[$camp] === 0 || !in_array($type, self::TRACTABLES, true)){
            return false;
        }
        $this->aTracter[$camp]--;
        return true;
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

    private function attenuer(int $degats, string $camp, string $tireur): int {
        $protection = $this->camps[$camp]['vie'] + Ordres::POSTURES[$this->camps[$camp]['ordres']['posture']]['esquive'];
        $degats = Combat::amortir($degats, $protection);
        if($tireur !== Vaisseau::TORPILLEUR || $this->zone === self::ZONE_NEBULEUSE){
            return $degats;
        }
        $brouilleurs = 0;
        foreach(self::BROUILLEURS as $type){
            $brouilleurs += count($this->flottes[$camp][$type]);
        }
        $brouille = min(self::BROUILLEUR_MAXIMUM_POURCENT, $brouilleurs * self::BROUILLEUR_POURCENT);
        return intdiv($degats * (self::PERCENT - $brouille), self::PERCENT);
    }

    private function encaisser(string $camp, string $tireur, int $degats): void {
        $total = $degats * Vaisseau::VIE_PAR_FORCE;
        $legers = $this->nombre($camp, Combat::LEGERS);
        $lourds = $this->nombre($camp, Combat::LOURDS);
        $part = Vaisseau::COMBAT[$tireur]['vise'] === Vaisseau::VISE_LES_LEGERS ? self::PART_PRINCIPALE_POURCENT : self::PERCENT - self::PART_PRINCIPALE_POURCENT;
        if($lourds === 0){
            $part = self::PERCENT;
        }
        if($legers === 0){
            $part = 0;
        }
        $surLegers = intdiv($total * $part, self::PERCENT);
        $reste = $this->toucher($camp, $tireur, Combat::LEGERS, $surLegers);
        $reste = $this->toucher($camp, $tireur, Combat::LOURDS, $total - $surLegers + $reste);
        $this->toucher($camp, $tireur, Combat::LEGERS, $reste);
    }

    private function nombre(string $camp, array $types): int {
        $nombre = 0;
        foreach($types as $type){
            $nombre += count($this->flottes[$camp][$type]);
        }
        return $nombre;
    }

    private static function efficacite(string $tireur, string $cible): int {
        if($tireur === Vaisseau::CHASSEUR && $cible === Vaisseau::CAPITAL){
            return self::CHASSEUR_SUR_CAPITAL_POURCENT;
        }
        return Vaisseau::COMBAT[$tireur][in_array($cible, Combat::LEGERS, true) ? 'legers' : 'lourds'];
    }

    // Shots that go through the shields can bring a hull down before its shields are.
    private static function degatsMortels(array $unite, int $percee): int {
        $sansPercee = $unite['vie'] + $unite['bouclier'];
        if($percee === 0){
            return $sansPercee;
        }
        return min($sansPercee, intdiv($unite['vie'] * self::PERCENT + $percee - 1, $percee));
    }

    // The weakest ships fall first. Returns the damage left once every target is gone.
    private function toucher(string $camp, string $tireur, array $types, int $degats): int {
        $percee = $this->combatComme(Combat::ADVERSAIRE[$camp], Camp::PIRATES) ? self::PERCEE_POURCENT : 0;
        $cibles = array();
        foreach($types as $type){
            foreach($this->flottes[$camp][$type] as $rang => $unite){
                $cibles[] = array('type' => $type, 'rang' => $rang, 'besoin' => self::degatsMortels($unite, $percee));
            }
        }
        usort($cibles, fn($premiere, $seconde) => $premiere['besoin'] <=> $seconde['besoin']);
        $morts = array();
        foreach($cibles as $cible){
            if($degats <= 0){
                break;
            }
            $efficacite = self::efficacite($tireur, $cible['type']);
            $portes = intdiv($degats * $efficacite, self::PERCENT);
            if($portes >= $cible['besoin']){
                $degats -= intdiv($cible['besoin'] * self::PERCENT + $efficacite - 1, $efficacite);
                $morts[] = $cible;
                continue;
            }
            $unite = &$this->flottes[$camp][$cible['type']][$cible['rang']];
            $absorbes = min($unite['bouclier'], $portes - intdiv($portes * $percee, self::PERCENT));
            $unite['bouclier'] -= $absorbes;
            $unite['vie'] -= $portes - $absorbes;
            $this->perdreDesPoints($unite, $this->camps[Combat::ADVERSAIRE[$camp]]['ordres']['cible']);
            unset($unite);
            $degats = 0;
        }
        foreach($morts as $mort){
            $this->retirer($camp, $mort['type'], $mort['rang']);
        }
        foreach($types as $type){
            $this->flottes[$camp][$type] = array_values($this->flottes[$camp][$type]);
        }
        return max(0, $degats);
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
        $points = Vaisseau::COMBAT[$unite['type']]['points'];
        if(count($points) === 0){
            return array();
        }
        $attendus = min(count($points), intdiv(($unite['maximum'] - $unite['vie']) * (count($points) + 1), $unite['maximum']));
        $restants = array_values(array_diff($points, $unite['perdus']));
        if(in_array($cible, $restants, true)){
            $restants = array_merge(array($cible), array_values(array_diff($restants, array($cible))));
        }
        return array_slice($restants, 0, max(0, $attendus - count($unite['perdus'])));
    }

    private function battreEnRetraite(string $camp): void {
        $adversaire = Combat::ADVERSAIRE[$camp];
        $retenu = (count($this->flottes[$adversaire][Vaisseau::RESTRICTOR]) > 0 || $this->camps[$adversaire]['puits']) && !isset($this->pouvoirs[$camp][Heros::CONTREBANDIER]);
        if($this->retraite[$camp] || !$this->camps[$camp]['fuite'] || $retenu || $this->vieDepart[$camp] === 0){
            return;
        }
        $vieRestante = self::vieTotale($this->flottes[$camp]) + self::vieTotale($this->reserves[$camp]);
        if($vieRestante === 0 || $vieRestante * self::PERCENT > $this->vieDepart[$camp] * (self::PERCENT - $this->camps[$camp]['ordres']['retraite'])){
            return;
        }
        $this->retraite[$camp] = true;
        foreach(Combat::ESCADRE as $type){
            $retenus = array();
            foreach(array_merge($this->flottes[$camp][$type], $this->reserves[$camp][$type]) as $unite){
                if($type === Vaisseau::STATION || in_array(self::MOTEURS, $unite['perdus'], true)){
                    $retenus[] = $unite;
                    continue;
                }
                $this->enFuite[$camp][$type][] = $unite;
            }
            $this->flottes[$camp][$type] = $retenus;
            $this->reserves[$camp][$type] = array();
        }
    }

    private function etat(string $camp): array {
        $flotte = array();
        foreach(Combat::ESCADRE as $type){
            $flotte[$type] = array_merge($this->flottes[$camp][$type], $this->reserves[$camp][$type]);
        }
        return Combat::etat($flotte);
    }

    private function noterEtape(string $phase): void {
        $etat = array();
        foreach(Combat::ADVERSAIRE as $camp => $adversaire){
            $etat[$camp] = $this->etat($camp);
        }
        $this->etapes[] = array('phase' => $phase, 'texte' => $phase, 'notes' => $this->notes, 'valeurs' => array(), 'etat' => $etat, 'pertes' => $this->pertes);
        $this->notes = array();
    }

}
