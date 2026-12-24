<?php

// The turn-based battle in space, with the same ships, zones, planet guns and heroes as Bataille.
class CombatSpatial extends CombatParTours {

    const SECONDES_PAR_MINUTE = 60;
    const BOUCLIER_RENDU_POURCENT = 40;
    const ENERGIE_ESCADRON = 8;
    const ENERGIE_MOYEN = 16;
    const ENERGIE_GROS = 24;
    const SONS_MISSILE = array(self::ATTAQUE => Son::TIR_LASER, self::SPECIAL => Son::MISSILE);
    const TORPILLE = array('nom' => 'Torpille', 'zone' => false, 'sons' => self::SONS_MISSILE);
    const PIQUE = array('nom' => 'Piqué', 'zone' => false, 'sons' => array(self::ATTAQUE => Son::TIR_LASER, self::SPECIAL => Son::TIR_LASER));
    const BORDEE = array('nom' => 'Bordée', 'zone' => true, 'sons' => array(self::ATTAQUE => Son::TIR_LASER, self::SPECIAL => Son::TIR_LOURD));
    const ARMES = array(
        Vaisseau::CHASSEUR => self::PIQUE,
        Vaisseau::INTERCEPTEUR => self::PIQUE,
        Vaisseau::TORPILLEUR => self::TORPILLE,
        Vaisseau::CHASSEUR_LOURD => self::TORPILLE,
        Vaisseau::CORVETTE => self::TORPILLE,
        Vaisseau::CROISEUR_LEGER => self::TORPILLE,
        Vaisseau::FREGATE => self::TORPILLE,
        Vaisseau::PORTE_CHASSEURS => self::PIQUE,
        Vaisseau::BOMBARDIER => array('nom' => 'Bombes', 'zone' => false, 'sons' => self::SONS_MISSILE),
    );
    const EFFET_TRACTEUR = 'tracteur';
    const EFFET_HANGAR = 'hangar';

    // The armies are those of Combat::armee(), the zone the one of the planet.
    public static function engager(string $titre, array $armees, string $gauche, ?string $zone): CombatSpatial {
        $camps = array();
        foreach($armees as $cote => $armee){
            $camps[$cote] = $armee;
            unset($camps[$cote]['flotte']);
            $camps[$cote]['pertes'] = array_fill_keys(Combat::ESCADRE, 0);
            $camps[$cote]['pertesLancees'] = 0;
        }
        $etat = self::etatInitial($titre, $gauche, $camps);
        $etat['zone'] = $zone;
        $etat['minutes'] = 0;
        $combat = new CombatSpatial($etat);
        foreach($armees as $cote => $armee){
            $combat->armer($cote, $armee['flotte']);
            $combat->etat['camps'][$cote]['vieDepart'] = $combat->vieDuCote($cote);
        }
        $combat->demarrer();
        return $combat;
    }

    // The posture chosen by the player sets how much shield each ship raises, a nebula cuts them all.
    private function armer(string $cote, array $flotte): void {
        $camp = $this->camp($cote);
        $brouillage = $this->camp(Combat::ADVERSAIRE[$cote])['brouillage'];
        $puissance = self::PERCENT + $camp['boucliers'] - $brouillage + Ordres::POSTURES[$camp['ordres']['posture']]['boucliers'];
        foreach(Combat::ESCADRE as $type){
            $unites = array();
            foreach($flotte[$type] as $unite){
                $maximum = $this->etat['zone'] === Bataille::ZONE_NEBULEUSE ? 0 : intdiv($unite['bouclierMax'] * $puissance, self::PERCENT);
                $unite['recharge'] = $maximum === 0 ? 0 : $unite['recharge'] * $puissance / self::PERCENT;
                $unite['bouclierMax'] = $maximum;
                $unite['bouclier'] = in_array(Bataille::BOUCLIERS, $unite['perdus'], true) ? 0 : $maximum;
                $unites[] = self::engagee($unite);
            }
            $this->rangerParType($cote, $type, $unites);
        }
    }

    // What the battle keeps on each ship: the vital points already lost, and what its shield can still produce in the round.
    private static function engagee(array $unite): array {
        $unite['perdusAuDepart'] = count($unite['perdus']);
        $unite['reserve'] = 0;
        return $unite;
    }

    // Squadrons fight in groups, every big ship by itself.
    private function rangerParType(string $cote, string $type, array $unites): void {
        if(in_array($type, Combat::LEGERS, true)){
            $this->ajouterEnGroupes($cote, $type, $unites);
            return;
        }
        foreach($unites as $unite){
            $this->ajouter($cote, $type, array($unite));
        }
    }

    protected function nomDuCombattant(string $type, array $unites): string {
        return in_array($type, Combat::LEGERS, true) ? Vaisseau::CATALOGUE[$type]['nom'] : $unites[0]['nom'];
    }

    protected function vitesse(string $type, array $unites): int {
        return $unites[0]['agilite'];
    }

    protected function taille(array $combattant): float {
        return $combattant['vieMax'] / $combattant['nombre'];
    }

    protected function energieMax(string $type): int {
        if(in_array($type, Combat::LEGERS, true)){
            return self::ENERGIE_ESCADRON;
        }
        return in_array($type, Bataille::TRACTABLES, true) ? self::ENERGIE_MOYEN : self::ENERGIE_GROS;
    }

    public function arme(string $type): array {
        return self::ARMES[$type] ?? self::BORDEE;
    }

    // Nobody waits outside the battle in space.
    protected function completerLesLignes(): void {
    }

    protected function aDesForces(string $cote): bool {
        return count($this->presents($cote)) > 0;
    }

    private function vieDuCote(string $cote): int {
        return array_sum(array_map(fn($id) => $this->vie($id), $this->presents($cote)));
    }

    // The heroes still able to use their power: an enemy admiral jams them all.
    private function pouvoirs(string $cote): ?array {
        if(isset(Heros::pouvoirs($this->camp(Combat::ADVERSAIRE[$cote])['heros'])[Heros::AMIRAL])){
            return null;
        }
        return Heros::pouvoirs($this->camp($cote)['heros']);
    }

    protected function jouerLesPouvoirs(): void {
        foreach(Combat::ADVERSAIRE as $cote => $adversaire){
            $amiral = Heros::pouvoirs($this->camp($cote)['heros'])[Heros::AMIRAL] ?? null;
            if($amiral !== null){
                $this->noterPouvoir(Heros::AMIRAL, $amiral, $cote, array());
            }
            $pouvoirs = $this->pouvoirs($cote);
            if(isset($pouvoirs[Heros::VOYANT])){
                $this->noterPouvoir(Heros::VOYANT, $pouvoirs[Heros::VOYANT], $cote, array());
            }
            $cible = $this->plusGros($adversaire, false);
            if(isset($pouvoirs[Heros::AS_PILOTE]) && $cible !== null){
                $degats = intdiv($this->maximumDuPremier($cible) * Heros::COUP_AU_BUT_POURCENT, self::PERCENT);
                $this->noterPouvoir(Heros::AS_PILOTE, $pouvoirs[Heros::AS_PILOTE], $cote, array($this->entamerLaCoque($cible, $degats)));
            }
        }
        foreach(Combat::ADVERSAIRE as $cote => $adversaire){
            $this->lancerLesChasseurs($cote);
        }
    }

    private function noterPouvoir(string $archetype, string $heros, string $cote, array $coups): void {
        $this->noterEffet(self::EVENEMENT_POUVOIR, $archetype, Heros::ARCHETYPES[$archetype]['pouvoir'].' : '.$heros, $cote, $coups);
    }

    // The hangars still working send out their fighters: one per station level, two per capital ship of the Empire.
    private function lancerLesChasseurs(string $cote): void {
        $camp = $this->camp($cote);
        $departs = array(Vaisseau::STATION => 0, Vaisseau::CAPITAL => 0);
        foreach($this->presents($cote) as $id){
            $combattant = $this->combattant($id);
            $unite = $combattant['unites'][0];
            if(in_array(Bataille::HANGAR, $unite['perdus'], true)){
                continue;
            }
            if($combattant['type'] === Vaisseau::STATION){
                $departs[Vaisseau::STATION] += $unite['niveau'];
            }
            elseif($combattant['type'] === Vaisseau::CAPITAL && $this->combatComme($cote, Camp::EMPIRE)){
                $departs[Vaisseau::CAPITAL] += Bataille::CHASSEURS_PAR_CAPITAL;
            }
        }
        foreach($departs as $type => $nombre){
            if($nombre === 0){
                continue;
            }
            $chasseurs = array();
            for($i = 0; $i < $nombre; $i++){
                $chasseur = Vaisseau::uniteNeuve(Vaisseau::CHASSEUR, $camp['id_camp']);
                $chasseur['lance'] = true;
                $chasseurs[] = self::engagee($chasseur);
            }
            $ids = $this->ajouterEnGroupes($cote, Vaisseau::CHASSEUR, $chasseurs);
            $nom = Vaisseau::CATALOGUE[$type]['nom'].' : '.quantite('chasseur', 'chasseurs', $nombre);
            $this->noterEffet(self::EVENEMENT_RENFORT, self::EFFET_HANGAR, $nom, $cote, array_map(fn($id) => $this->coup($id, array()), $ids));
        }
    }

    // The harmless fleet of the tutorial has none of the traits of its camp.
    private function combatComme(string $cote, int $idCamp): bool {
        return $this->camp($cote)['id_camp'] === $idCamp && !$this->camp($cote)['inoffensif'];
    }

    protected function ouvrirLeTour(): void {
        foreach(Combat::ADVERSAIRE as $cote => $adversaire){
            $this->rechargerLesBoucliers($cote);
            $this->tracter($cote, $this->rayonsTracteurs($adversaire));
        }
        $minutes = intdiv((int) $this->etat['temps'], self::SECONDES_PAR_MINUTE) + 1;
        $ecoulees = $minutes - $this->etat['minutes'];
        $this->etat['minutes'] = $minutes;
        if($ecoulees === 0){
            return;
        }
        if($this->etat['zone'] === Bataille::ZONE_ASTEROIDES){
            $this->traverserLesAsteroides($ecoulees);
        }
        foreach(Combat::ADVERSAIRE as $cote => $adversaire){
            foreach($this->camp($cote)['appuis'] as $batiment){
                $this->tirerDepuisLeSol($cote, $batiment, $ecoulees);
            }
        }
    }

    // A shield recharges while it is fired at: its reserve is what it produces before the round ends, or the ship falls under all the guns.
    private function rechargerLesBoucliers(string $cote): void {
        foreach($this->presents($cote) as $id){
            foreach($this->combattant($id)['unites'] as $rang => $unite){
                $unite['bouclier'] = min($unite['bouclierMax'], $unite['bouclier'] + $unite['reserve']);
                $unite['reserve'] = 0;
                $this->etat['combattants'][$id]['unites'][$rang] = $unite;
            }
        }
        $tirs = array_map(fn($id) => $this->tir($id), $this->presents(Combat::ADVERSAIRE[$cote]));
        foreach($this->presents($cote) as $id){
            $recharge = $this->recharge($id);
            if($recharge > 0){
                $sousLeFeu = min($this->duree(), $this->dureePourAbattre($tirs, $id));
                $this->etat['combattants'][$id]['unites'][0]['reserve'] = (int) round($recharge * $sousLeFeu);
            }
        }
    }

    // Only big ships recharge, and each one fights by itself; a damaged one recharges less.
    protected function recharge(string $id): float {
        $unite = $this->combattant($id)['unites'][0];
        return in_array(Bataille::BOUCLIERS, $unite['perdus'], true) ? 0 : $unite['recharge'] * $unite['vie'] / $unite['maximum'];
    }

    protected function bouclierDuTour(string $id): int {
        return $this->bouclier($id) + array_sum(array_column($this->combattant($id)['unites'], 'reserve'));
    }

    // One beam per big ship whose weapons still work, none in a nebula.
    private function rayonsTracteurs(string $cote): int {
        if($this->etat['zone'] === Bataille::ZONE_NEBULEUSE){
            return 0;
        }
        $rayons = 0;
        foreach($this->presents($cote) as $id){
            $combattant = $this->combattant($id);
            if(in_array($combattant['type'], Bataille::TRACTEURS, true) && !in_array(Bataille::ARMES, $combattant['unites'][0]['perdus'], true)){
                $rayons++;
            }
        }
        return $rayons;
    }

    // Each beam holds one medium ship, which does not fire this round.
    private function tracter(string $cote, int $rayons): void {
        $pris = array();
        foreach($this->presents($cote) as $id){
            $combattant = $this->combattant($id);
            if(!in_array($combattant['type'], Bataille::TRACTABLES, true)){
                continue;
            }
            $this->etat['combattants'][$id]['bloque'] = $rayons > 0;
            if($rayons > 0 && !$combattant['bloque']){
                $pris[] = $this->coup($id, array());
            }
            $rayons--;
        }
        if(count($pris) > 0){
            $this->noterEffet(self::EVENEMENT_LIEU, self::EFFET_TRACTEUR, 'Rayon tracteur', Combat::ADVERSAIRE[$cote], $pris);
        }
    }

    private function traverserLesAsteroides(int $minutes): void {
        $coups = array();
        foreach($this->etat['combattants'] as $id => $combattant){
            if(!$this->estPresent($id) || $combattant['type'] === Vaisseau::STATION || !in_array($combattant['type'], Combat::LOURDS, true)){
                continue;
            }
            $unite = $combattant['unites'][0];
            $degats = min(max(0, $unite['vie'] - Bataille::COQUE_MINIMUM), $minutes * intdiv($unite['maximum'] * Bataille::ASTEROIDES_POURCENT, self::PERCENT));
            $coups[] = $this->entamerLaCoque($id, $degats);
        }
        $this->noterEffet(self::EVENEMENT_LIEU, Bataille::ZONE_ASTEROIDES, Bataille::ZONES[Bataille::ZONE_ASTEROIDES]['nom'], null, $coups);
    }

    // The guns of the planet fire once a minute, and only serve the side that holds it.
    private function tirerDepuisLeSol(string $cote, string $batiment, int $minutes): void {
        $ions = $batiment === Batiment::CANON_IONS;
        $coups = array();
        for($i = 0; $i < $minutes; $i++){
            $cible = $this->plusGros(Combat::ADVERSAIRE[$cote], $ions);
            if($cible === null){
                break;
            }
            $coups[] = $ions ? $this->couperLesBoucliers($cible) : $this->entamerLaCoque($cible, Bataille::DEGATS_HYPERVITESSE);
        }
        if(count($coups) > 0){
            $this->noterEffet(self::EVENEMENT_LIEU, $batiment, Batiment::CATALOGUE[$batiment]['nom'], $cote, $coups);
        }
    }

    private function plusGros(string $cote, bool $sousBouclier): ?string {
        $choix = null;
        $plusGrand = 0;
        foreach($this->presents($cote) as $id){
            $valeur = $sousBouclier ? $this->bouclierDuPremier($id) : $this->maximumDuPremier($id);
            if($valeur > $plusGrand){
                $plusGrand = $valeur;
                $choix = $id;
            }
        }
        return $choix;
    }

    private function maximumDuPremier(string $id): int {
        return $this->combattant($id)['unites'][0]['maximum'];
    }

    private function bouclierDuPremier(string $id): int {
        return $this->combattant($id)['unites'][0]['bouclier'];
    }

    private function couperLesBoucliers(string $id): array {
        $coupes = $this->bouclierDuPremier($id);
        $this->etat['combattants'][$id]['unites'][0]['bouclier'] = 0;
        return $this->coup($id, array('bouclier' => $coupes));
    }

    // Straight on the hull of the first ship, shields or not.
    private function entamerLaCoque(string $id, int $degats): array {
        $unites = $this->combattant($id)['unites'];
        $avant = $unites[0]['vie'];
        $unites[0]['vie'] = max(0, $avant - $degats);
        return $this->coup($id, array('coque' => $avant - $unites[0]['vie']) + $this->compterLesPertes($id, $unites));
    }

    public function zone(): ?string {
        return $this->etat['zone'];
    }

    // Big ships are aimed at one vital point after another.
    protected function encaisser(string $id, int $degats): array {
        $unites = $this->combattant($id)['unites'];
        usort($unites, fn($premiere, $seconde) => $premiere['vie'] + $premiere['bouclier'] <=> $seconde['vie'] + $seconde['bouclier']);
        $bouclier = 0;
        $coque = 0;
        foreach($unites as $rang => $unite){
            if($degats === 0){
                break;
            }
            $absorbes = min($unite['bouclier'] + $unite['reserve'], $degats);
            $portes = min($unite['vie'], $degats - $absorbes);
            $parLaReserve = min($unite['reserve'], $absorbes);
            $unites[$rang]['reserve'] -= $parLaReserve;
            $unites[$rang]['bouclier'] -= $absorbes - $parLaReserve;
            $unites[$rang]['vie'] -= $portes;
            $bouclier += $absorbes;
            $coque += $portes;
            $degats -= $absorbes + $portes;
        }
        return array('bouclier' => $bouclier, 'coque' => $coque, 'reste' => $degats) + $this->compterLesPertes($id, $unites);
    }

    // Puts the units back after a hit: the wrecks leave, the damaged ones lose their vital points.
    private function compterLesPertes(string $id, array $unites): array {
        $combattant = $this->combattant($id);
        $visee = $this->camp(Combat::ADVERSAIRE[$combattant['cote']])['ordres']['cible'];
        $gardees = array();
        $pannes = array();
        foreach($unites as $unite){
            if($unite['vie'] === 0){
                $this->perdre($combattant['cote'], $unite);
                continue;
            }
            foreach(Bataille::pointsPerdus($unite, $visee) as $point){
                $unite['perdus'][] = $point;
                $pannes[] = $point;
                $this->etat['notes'][] = $unite['nom'].' : '.Bataille::POINTS[$point].' hors service';
            }
            if(in_array(Bataille::BOUCLIERS, $unite['perdus'], true)){
                $unite['bouclier'] = 0;
                $unite['reserve'] = 0;
            }
            $gardees[] = $unite;
        }
        $this->etat['combattants'][$id]['unites'] = $gardees;
        return array('pertes' => count($unites) - count($gardees), 'pannes' => $pannes);
    }

    private function perdre(string $cote, array $unite): void {
        $this->etat['camps'][$cote]['pertes'][$unite['type']]++;
        if($unite['lance']){
            $this->etat['camps'][$cote]['pertesLancees']++;
        }
        if($unite['id'] !== null){
            $this->etat['camps'][$cote]['morts'][] = $unite['id'];
        }
    }

    // A hull mended in battle brings back the vital points this battle had broken, the last one first.
    protected function remettreEnService(string $id): void {
        foreach($this->combattant($id)['unites'] as $rang => $unite){
            $points = count(Vaisseau::POINTS_VITAUX[$unite['type']] ?? array());
            $attendus = min($points, intdiv(($unite['maximum'] - $unite['vie']) * ($points + 1), $unite['maximum']));
            $gardes = max($attendus, $unite['perdusAuDepart']);
            $this->etat['combattants'][$id]['unites'][$rang]['perdus'] = array_slice($unite['perdus'], 0, $gardes);
        }
    }

    // The rest of a shot avoids the ships on their guard.
    protected function semblables(string $id): array {
        $cible = $this->combattant($id);
        $semblables = array();
        foreach($this->presents($cible['cote']) as $autre){
            $combattant = $this->combattant($autre);
            if($autre !== $id && $combattant['type'] === $cible['type'] && !$combattant['garde']){
                $semblables[$autre] = $this->resistance($autre);
            }
        }
        asort($semblables);
        return array_keys($semblables);
    }

    protected function proteger(string $id): int {
        $rendu = 0;
        foreach($this->combattant($id)['unites'] as $rang => $unite){
            if(in_array(Bataille::BOUCLIERS, $unite['perdus'], true)){
                continue;
            }
            $part = min($unite['bouclierMax'] - $unite['bouclier'], intdiv($unite['bouclierMax'] * self::BOUCLIER_RENDU_POURCENT, self::PERCENT));
            $this->etat['combattants'][$id]['unites'][$rang]['bouclier'] += $part;
            $rendu += $part;
        }
        return $rendu;
    }

    protected function dureeTemoin(): float {
        return self::SECONDES_PAR_MINUTE;
    }

    // A seer makes the first salvo of the enemy miss.
    protected function manque(string $id): bool {
        $adversaire = Combat::ADVERSAIRE[$this->combattant($id)['cote']];
        return $this->tour() === 1 && isset($this->pouvoirs($adversaire)[Heros::VOYANT]);
    }

    public function peutTirer(string $id): bool {
        return array_sum($this->tir($id)) > 0;
    }

    // The fire of a combatant each second, on big ships, on squadrons, and by torpedoes.
    public function tir(string $id): array {
        $combattant = $this->combattant($id);
        $tir = array('gros' => 0, 'escadrons' => 0, 'torpilles' => 0);
        if($combattant['bloque'] || $this->camp($combattant['cote'])['inoffensif']){
            return $tir;
        }
        $bonus = $this->bonusDeTir($combattant['cote'], $combattant['type']);
        foreach($combattant['unites'] as $unite){
            if($this->estCloueAuSol($combattant['cote'], $unite)){
                continue;
            }
            $etat = $bonus * $unite['vie'] / $unite['maximum'];
            if(in_array(Bataille::ARMES, $unite['perdus'], true)){
                $etat = $etat * Bataille::ARMES_PERDUES_POURCENT / self::PERCENT;
            }
            $tir['gros'] += $unite['tir'] * $etat;
            $tir['escadrons'] += $unite['tirEscadrons'] * $unite['agilite'] * $etat;
            $tir['torpilles'] += $unite['torpilles'] * $etat;
        }
        if($tir['torpilles'] > 0){
            $tir['torpilles'] = $tir['torpilles'] * $this->torpillesNonBrouillees(Combat::ADVERSAIRE[$combattant['cote']]);
        }
        return $tir;
    }

    private function bonusDeTir(string $cote, string $type): float {
        $camp = $this->camp($cote);
        $pouvoirs = $this->pouvoirs($cote);
        $bonus = Ordres::POSTURES[$camp['ordres']['posture']]['degats'];
        if($pouvoirs !== null){
            $bonus += $camp['bonus'];
        }
        if(in_array($type, Combat::LEGERS, true) && isset($pouvoirs[Heros::AS_PILOTE])){
            $bonus += Heros::CHASSEURS_AS_POURCENT;
        }
        return (self::PERCENT + $bonus) / self::PERCENT;
    }

    // What is left of the torpedoes fired at a fleet that jams them.
    private function torpillesNonBrouillees(string $cote): float {
        if($this->etat['zone'] === Bataille::ZONE_NEBULEUSE){
            return 1;
        }
        $brouilleurs = 0;
        foreach($this->presents($cote) as $id){
            if(in_array($this->combattant($id)['type'], Bataille::BROUILLEURS, true)){
                $brouilleurs++;
            }
        }
        return (self::PERCENT - min(Bataille::BROUILLEUR_MAXIMUM_POURCENT, $brouilleurs * Bataille::BROUILLEUR_POURCENT)) / self::PERCENT;
    }

    // Fighters carried by a ship whose hangar is gone cannot take off.
    private function estCloueAuSol(string $cote, array $unite): bool {
        if($unite['hote'] === null){
            return false;
        }
        foreach($this->presents($cote) as $id){
            foreach($this->combattant($id)['unites'] as $hote){
                if($hote['id'] === $unite['hote']){
                    return in_array(Bataille::HANGAR, $hote['perdus'], true);
                }
            }
        }
        return false;
    }

    // Nimble squadrons are hard to hit; torpedoes only bite on a big ship once its shield is down.
    public function degatsPrevus(array $tir, string $cible, float $duree): float {
        $combattant = $this->combattant($cible);
        $encaissement = $this->encaissement($combattant['cote']);
        if(in_array($combattant['type'], Combat::LEGERS, true)){
            return $tir['escadrons'] * $duree / $combattant['vitesse'] * $encaissement;
        }
        $lasers = $tir['gros'] * $duree * $encaissement;
        if($this->bouclierDuTour($cible) > 0){
            return $lasers;
        }
        return $lasers + $tir['torpilles'] * $duree * $encaissement;
    }

    // More life and more dodging are the same as weaker blows.
    private function encaissement(string $cote): float {
        $camp = $this->camp($cote);
        return self::PERCENT / (self::PERCENT + $camp['vie'] + Ordres::POSTURES[$camp['ordres']['posture']]['esquive']);
    }

    // The orders in space name a vital point, not a kind of ship.
    public function ciblesVoulues(string $cote, array $cibles): array {
        return $cibles;
    }

    // Surrounding the enemy means one target for the whole fleet.
    public function tirGroupe(string $cote): bool {
        return $this->camp($cote)['ordres']['formation'] === Ordres::ENCERCLER;
    }

    public function peutSeReplier(string $cote): bool {
        $adversaire = Combat::ADVERSAIRE[$cote];
        if($this->camp($cote)['repli'] || !$this->camp($cote)['fuite']){
            return false;
        }
        $retenu = $this->camp($adversaire)['puits'];
        foreach($this->presents($adversaire) as $id){
            $retenu = $retenu || $this->combattant($id)['type'] === Vaisseau::RESTRICTOR;
        }
        return !$retenu || isset($this->pouvoirs($cote)[Heros::CONTREBANDIER]);
    }

    public function veutSeReplier(string $cote): bool {
        $camp = $this->camp($cote);
        return $this->vieDuCote($cote) * self::PERCENT <= $camp['vieDepart'] * (self::PERCENT - $camp['ordres']['retraite']);
    }

    // The station and the ships without engines stay behind.
    protected function replier(string $cote): void {
        $this->etat['camps'][$cote]['repli'] = true;
        foreach($this->presents($cote) as $id){
            $combattant = $this->combattant($id);
            $retenu = $combattant['type'] === Vaisseau::STATION || in_array(Bataille::MOTEURS, $combattant['unites'][0]['perdus'], true);
            $this->etat['combattants'][$id]['enFuite'] = !$retenu;
        }
    }

    // Nobody can win any more: the weaker side gives up when it can.
    protected function arreterSansVainqueur(): void {
        $plusFaible = Combat::ATTAQUANT;
        if($this->vieDuCote(Combat::DEFENSEUR) < $this->vieDuCote(Combat::ATTAQUANT)){
            $plusFaible = Combat::DEFENSEUR;
        }
        if($this->peutSeReplier($plusFaible)){
            $this->replier($plusFaible);
        }
        $this->etat['arrete'] = true;
    }

    protected function etatDuCote(string $cote): array {
        return Combat::etat($this->flotte($cote, false));
    }

    // The ships of a side by type, as every other part of the game reads them.
    private function flotte(string $cote, bool $avecLesFuyards): array {
        $flotte = array_fill_keys(Combat::ESCADRE, array());
        foreach($this->combattants() as $combattant){
            if($combattant['cote'] === $cote && ($avecLesFuyards || !$combattant['enFuite'])){
                $flotte[$combattant['type']] = array_merge($flotte[$combattant['type']], $combattant['unites']);
            }
        }
        return $flotte;
    }

    // What the end of the battle changes in the game, and its report.
    public function resultat(): array {
        $flottes = array();
        $survivants = array();
        $pertes = array();
        $fuite = array();
        foreach(Combat::ADVERSAIRE as $cote => $adversaire){
            $flottes[$cote] = array_map(fn($unites) => self::rentrerAuHangar($unites), $this->flotte($cote, true));
            $survivants[$cote] = Combat::compter($flottes[$cote]);
            $pertes[$cote] = $this->camp($cote)['pertes'];
            $pertes[$cote][Vaisseau::CHASSEUR] -= $this->camp($cote)['pertesLancees'];
            $fuite[$cote] = $this->camp($cote)['repli'];
        }
        $vainqueur = $this->vainqueur();
        $epaves = $vainqueur === null ? 0 : self::valeurEpaves($pertes[Combat::ADVERSAIRE[$vainqueur]], $this->camp(Combat::ADVERSAIRE[$vainqueur])['id_camp']);
        $bilan = $this->bilan($vainqueur, $pertes, $epaves);
        return array(
            'pertes' => $pertes,
            'survivants' => $survivants,
            'flottes' => $flottes,
            'morts' => array_map(fn($camp) => $camp['morts'], $this->etat['camps']),
            'fuite' => $fuite,
            'vainqueur' => $vainqueur,
            'epaves' => $epaves,
            'bilan' => $bilan,
            'rapport' => array(
                'titre' => $this->etat['titre'],
                'barres' => array(),
                'combat' => $this->vueDuRapport($epaves),
                'etapes' => $this->etapesDuRapport(),
                'pertes' => array_map(fn($camp) => $camp['pertes'], $this->etat['camps']),
                'bilan' => $bilan,
            ),
        );
    }

    // The fighters launched for the battle leave the fleet.
    private static function rentrerAuHangar(array $unites): array {
        $gardees = array();
        foreach($unites as $unite){
            if(!$unite['lance']){
                unset($unite['depart'], $unite['perdusAuDepart']);
                $gardees[] = $unite;
            }
        }
        return $gardees;
    }

    public function issue(string $cote): string {
        if($this->camp($cote)['repli']){
            return Combat::ISSUE_RETRAITE;
        }
        $vainqueur = $this->vainqueur();
        if($vainqueur === null){
            return Combat::ISSUE_EGALITE;
        }
        return $vainqueur === $cote ? Combat::ISSUE_VICTOIRE : Combat::ISSUE_DEFAITE;
    }

    public function nomDeLaReparation(): string {
        return 'Réparer';
    }

    public static function visuel(string $type, ?int $idCamp, bool $abime = false): string {
        return Vue::imageVaisseau($type, $idCamp, $abime);
    }

    public static function impact(string $type): string {
        return self::IMPACT_COQUE;
    }

    // Nobody wins while both sides still hold the orbit.
    private function vainqueur(): ?string {
        foreach(Combat::ADVERSAIRE as $cote => $adversaire){
            if($this->aDesForces($cote) && !$this->aDesForces($adversaire)){
                return $cote;
            }
        }
        return null;
    }

    private function vueDuRapport(int $epaves): array {
        $vue = array('gauche' => $this->etat['gauche'], 'camps' => array(), 'initial' => $this->etat['initial'], 'noms' => array(), 'epaves' => $epaves);
        foreach(Combat::ESCADRE as $type){
            $vue['noms'][$type] = Vaisseau::CATALOGUE[$type]['nom'];
        }
        foreach(Combat::ADVERSAIRE as $cote => $adversaire){
            $camp = $this->camp($cote);
            $visuels = array();
            $visuelsAbimes = array();
            foreach($this->combattants() as $combattant){
                if($combattant['cote'] === $cote){
                    $visuels[$combattant['type']] = self::visuel($combattant['type'], $camp['id_camp']);
                    $visuelsAbimes[$combattant['type']] = self::visuel($combattant['type'], $camp['id_camp'], true);
                }
            }
            $vue['camps'][$cote] = array('nom' => $camp['nom'], 'visuels' => $visuels, 'visuelsAbimes' => $visuelsAbimes, 'heros' => $camp['heros']);
            $vue['issue'][$cote] = $this->issue($cote);
        }
        return $vue;
    }

    private function bilan(?string $vainqueur, array $pertes, int $epaves): string {
        $attaquant = $this->camp(Combat::ATTAQUANT);
        $defenseur = $this->camp(Combat::DEFENSEUR);
        $bilan = 'Combat sans vainqueur.';
        if($vainqueur === Combat::ATTAQUANT && $defenseur['vieDepart'] === 0){
            $bilan = 'Aucun vaisseau de '.$defenseur['nom'].' en orbite : '.$attaquant['nom'].' domine l\'espace aérien.';
        }
        elseif($vainqueur !== null){
            $perdusParLAttaquant = quantite('vaisseau', 'vaisseaux', array_sum($pertes[Combat::ATTAQUANT]));
            $perdusParLeDefenseur = quantite('vaisseau', 'vaisseaux', array_sum($pertes[Combat::DEFENSEUR]));
            $bilan = 'Victoire de '.$this->camp($vainqueur)['nom'].' : ';
            $bilan .= $attaquant['nom'].' perd '.$perdusParLAttaquant.', '.$defenseur['nom'].' perd '.$perdusParLeDefenseur.'.';
            $bilan .= ' Épaves récupérées : +'.$epaves.ESPACE_INSECABLE.'cr.';
        }
        foreach(array($attaquant, $defenseur) as $camp){
            if($camp['repli']){
                $bilan .= ' '.$camp['nom'].' bat en retraite.';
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

}
