<?php

// The turn-based battle in space, with the same ships, zones, planet guns and heroes as Bataille.
class CombatSpatial extends CombatParTours {

    const SECONDES_PAR_MINUTE = 60;
    const BOUCLIER_RENDU_POURCENT = 40;
    const SONS_MISSILE = array(self::ATTAQUE => Son::TIR_LASER, self::SPECIAL => Son::MISSILE);
    const SONS_LOURDS = array(self::ATTAQUE => Son::TIR_LASER, self::SPECIAL => Son::TIR_LOURD);
    const SONS_ONDE = array(self::ATTAQUE => Son::TIR_LASER, self::SPECIAL => Son::ONDE);
    const TORPILLE = array('nom' => 'Torpille', 'effet' => ArmeSpeciale::PERCE, 'texte' => 'Perce les boucliers', 'pourcent' => 170, 'sons' => self::SONS_MISSILE);
    const BOMBES = array('nom' => 'Bombes', 'effet' => ArmeSpeciale::PERCE, 'texte' => 'Perce les boucliers', 'pourcent' => 200, 'sons' => self::SONS_MISSILE);
    const MISSILES = array('nom' => 'Missiles', 'effet' => ArmeSpeciale::ECLATS, 'texte' => "Voisins\u{00A0}: 50\u{00A0}%", 'pourcent' => 170, 'sons' => self::SONS_MISSILE);
    const IONIQUE = array('nom' => 'Ionique', 'effet' => ArmeSpeciale::ENTRAVE, 'texte' => "Cible\u{00A0}: −1\u{00A0}tour", 'pourcent' => 150, 'sons' => self::SONS_LOURDS);
    const BROUILLAGE = array('nom' => 'Brouillage', 'effet' => ArmeSpeciale::BROUILLAGE, 'texte' => "Ennemis\u{00A0}: −1\u{00A0}tour", 'pourcent' => self::PERCENT, 'sons' => self::SONS_ONDE);
    const IEM = array('nom' => 'IEM', 'effet' => ArmeSpeciale::IEM, 'texte' => 'Boucliers coupés', 'pourcent' => self::PERCENT, 'sons' => self::SONS_ONDE);
    const SALVE = array('nom' => 'Salve', 'effet' => ArmeSpeciale::ZONE, 'texte' => 'Toute la ligne', 'pourcent' => 400, 'sons' => self::SONS_LOURDS);
    const SUPERLASER = array('nom' => 'Superlaser', 'effet' => ArmeSpeciale::DIRECT, 'texte' => 'Dégâts ×3,5', 'pourcent' => 350, 'sons' => self::SONS_LOURDS);
    const ARMES = array(
        Vaisseau::CHASSEUR => self::TORPILLE,
        Vaisseau::INTERCEPTEUR => self::IONIQUE,
        Vaisseau::TORPILLEUR => self::TORPILLE,
        Vaisseau::CHASSEUR_LOURD => self::MISSILES,
        Vaisseau::CORVETTE => self::BROUILLAGE,
        Vaisseau::CROISEUR_LEGER => self::IEM,
        Vaisseau::FREGATE => self::MISSILES,
        Vaisseau::PORTE_CHASSEURS => self::SALVE,
        Vaisseau::BOMBARDIER => self::BOMBES,
        Vaisseau::CROISEUR_LOURD => self::IONIQUE,
        Vaisseau::CAPITAL => self::SALVE,
        Vaisseau::CUIRASSE => self::SALVE,
        Vaisseau::SUPERCUIRASSE => self::SUPERLASER,
        Vaisseau::RESTRICTOR => self::BROUILLAGE,
        Vaisseau::ARME_ULTIME => self::SUPERLASER,
        Vaisseau::STATION => self::SALVE,
    );
    const EFFET_TRACTEUR = 'tracteur';
    const EFFET_HANGAR = 'hangar';
    const EFFET_PUITS = 'puits';

    // The armies are those of Combat::armee(), the zone the one of the planet.
    public static function engager(string $titre, array $armees, string $gauche, ?string $zone): CombatSpatial {
        $camps = array();
        foreach($armees as $cote => $armee){
            $camps[$cote] = $armee;
            unset($camps[$cote]['flotte']);
            $camps[$cote]['pertes'] = array_fill_keys(Combat::ESCADRE, 0);
            $camps[$cote]['pertesLancees'] = 0;
            $camps[$cote]['fuiteBloquee'] = false;
        }
        $etat = self::etatInitial($titre, $gauche, $camps);
        $etat['zone'] = $zone;
        $etat['minutes'] = 0;
        $combat = new CombatSpatial($etat);
        $flottes = array();
        foreach($armees as $cote => $armee){
            $flottes[$cote] = $combat->armer($cote, $armee['flotte']);
        }
        $nombre = $combat->nombreDeVagues($flottes);
        foreach($flottes as $cote => $unites){
            $combat->formerLesVagues($cote, $unites, $nombre);
            $combat->etat['camps'][$cote]['vieDepart'] = $combat->vieDuCote($cote);
        }
        $combat->demarrer();
        return $combat;
    }

    // The posture chosen by the player sets how much shield each ship raises, a nebula cuts them all.
    private function armer(string $cote, array $flotte): array {
        $unites = array();
        $camp = $this->camp($cote);
        $brouillage = $this->camp(Combat::ADVERSAIRE[$cote])['brouillage'];
        $puissance = self::PERCENT + $camp['boucliers'] - $brouillage + Ordres::POSTURES[$camp['ordres']['posture']]['boucliers'];
        foreach(Combat::ESCADRE as $type){
            foreach($flotte[$type] as $unite){
                $maximum = $this->etat['zone'] === Bataille::ZONE_NEBULEUSE ? 0 : intdiv($unite['bouclierMax'] * $puissance, self::PERCENT);
                $unite['recharge'] = $maximum === 0 ? 0 : $unite['recharge'] * $puissance / self::PERCENT;
                $unite['bouclierMax'] = $maximum;
                $unite['bouclier'] = in_array(Bataille::BOUCLIERS, $unite['perdus'], true) ? 0 : $maximum;
                $unites[] = self::engagee($unite);
            }
        }
        return $unites;
    }

    // As many waves on both sides, or a few big ships would meet a large fleet piece by piece.
    private function nombreDeVagues(array $flottes): int {
        $nombre = 1;
        foreach($flottes as $cote => $unites){
            $nombre = max($nombre, $this->vaguesNecessaires($cote, $unites));
        }
        return max(1, min($nombre, ...array_values(array_map(fn($unites) => self::nombreDeTypes($unites), $flottes))));
    }

    // What the battle keeps on each ship: the vital points already lost.
    private static function engagee(array $unite): array {
        $unite['perdusAuDepart'] = count($unite['perdus']);
        return $unite;
    }

    protected function combatEnGroupe(string $type): bool {
        return in_array($type, Combat::LEGERS, true);
    }

    protected function nomDuType(string $type): string {
        return Vaisseau::CATALOGUE[$type]['nom'];
    }

    protected function nomDuCombattant(string $type, array $unites): string {
        return $this->combatEnGroupe($type) || count($unites) > 1 ? $this->nomDuType($type) : $unites[0]['nom'];
    }

    protected function vitesse(string $type, array $unites): int {
        return $unites[0]['agilite'];
    }

    protected function taille(array $combattant): float {
        return $combattant['vieMax'] / $combattant['nombre'];
    }

    protected static function munitionsMax(string $type): int {
        return Vaisseau::munitionsMax($type);
    }

    public function arme(string $type): array {
        return self::ARMES[$type];
    }

    private function vieDuCote(string $cote): int {
        return array_sum(array_column($this->survivants($cote, false), 'vie'));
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
            $this->accueillirLaVague($cote, $this->presents($cote));
        }
    }

    private function noterPouvoir(string $archetype, string $heros, string $cote, array $coups): void {
        $this->noterEffet(self::EVENEMENT_POUVOIR, $archetype, Heros::ARCHETYPES[$archetype]['pouvoir'].' : '.$heros, $cote, $coups);
    }

    // The hangars still working send out their fighters: one per station level.
    private function chasseursEmbarques(array $unites): int {
        $nombre = 0;
        foreach($unites as $unite){
            if(isset($unite['hangarVide']) || in_array(Bataille::HANGAR, $unite['perdus'], true)){
                continue;
            }
            if($unite['type'] === Vaisseau::STATION){
                $nombre += $unite['niveau'];
            }
        }
        return $nombre;
    }

    protected function casesReservees(string $cote, array $unites): int {
        return $this->chasseursEmbarques($unites) > 0 ? 1 : 0;
    }

    // The fighters of a wave take off as soon as it arrives.
    protected function accueillirLaVague(string $cote, array $entres): void {
        $unites = array_merge(...array_map(fn($id) => $this->combattant($id)['unites'], $entres));
        $nombre = $this->chasseursEmbarques($unites);
        if($nombre === 0){
            return;
        }
        $chasseurs = array();
        for($i = 0; $i < $nombre; $i++){
            $chasseur = Vaisseau::uniteNeuve(Vaisseau::CHASSEUR, $this->camp($cote)['id_camp']);
            $chasseur['lance'] = true;
            $chasseurs[] = self::engagee($chasseur);
        }
        foreach($entres as $entre){
            $this->viderLesHangars($entre);
        }
        $id = $this->ajouter($cote, Vaisseau::CHASSEUR, $chasseurs);
        $this->noterEffet(self::EVENEMENT_RENFORT, self::EFFET_HANGAR, 'Hangars : '.quantite('chasseur', 'chasseurs', $nombre), $cote, array($this->coup($id, array())));
    }

    // A ship that comes back from the reserve has no other fighters to launch.
    private function viderLesHangars(string $id): void {
        foreach(array_keys($this->combattant($id)['unites']) as $rang){
            $this->etat['combattants'][$id]['unites'][$rang]['hangarVide'] = true;
        }
    }

    protected function ouvrirLeTour(): void {
        foreach(Combat::ADVERSAIRE as $cote => $adversaire){
            $this->rechargerLesBoucliers($cote);
            $this->tracter($cote, $this->rayonsTracteurs($adversaire));
            $this->bloquerLaFuite($cote);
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
        $this->releverLesLignes();
    }

    // A shield hit during a round does not recharge at the end of it: every shot counts, and a battle always moves on.
    private function rechargerLesBoucliers(string $cote): void {
        foreach($this->presents($cote) as $id){
            $combattant = $this->combattant($id);
            if(isset($combattant['touche'])){
                unset($this->etat['combattants'][$id]['touche']);
                continue;
            }
            if($this->boucliersCoupes($id)){
                continue;
            }
            foreach($combattant['unites'] as $rang => $unite){
                if(!in_array(Bataille::BOUCLIERS, $unite['perdus'], true)){
                    $rendu = (int) round($unite['recharge'] * $this->duree());
                    $this->etat['combattants'][$id]['unites'][$rang]['bouclier'] = min($unite['bouclierMax'], $unite['bouclier'] + $rendu);
                }
            }
        }
    }

    // One beam per big ship whose weapons still work, none in a nebula.
    private function rayonsTracteurs(string $cote): int {
        if($this->etat['zone'] === Bataille::ZONE_NEBULEUSE){
            return 0;
        }
        $rayons = 0;
        foreach($this->presents($cote) as $id){
            $combattant = $this->combattant($id);
            if(in_array($combattant['type'], Bataille::TRACTEURS, true)){
                $rayons += count(array_filter($combattant['unites'], fn($unite) => !in_array(Bataille::ARMES, $unite['perdus'], true)));
            }
        }
        return $rayons;
    }

    // Each beam holds one medium ship, which does not fire this round; a group needs a beam for each of its ships.
    private function tracter(string $cote, int $rayons): void {
        $pris = array();
        foreach($this->presents($cote) as $id){
            $combattant = $this->combattant($id);
            if(!in_array($combattant['type'], Bataille::TRACTABLES, true)){
                continue;
            }
            $nombre = count($combattant['unites']);
            $bloque = $rayons >= $nombre;
            $this->etat['combattants'][$id]['bloque'] = $bloque;
            if(!$bloque){
                continue;
            }
            $rayons -= $nombre;
            if(!$combattant['bloque']){
                $pris[] = $this->coup($id, array());
            }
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
            $unites = $combattant['unites'];
            $coque = 0;
            foreach($unites as $rang => $unite){
                $degats = min(max(0, $unite['vie'] - Bataille::COQUE_MINIMUM), $minutes * intdiv($unite['maximum'] * Bataille::ASTEROIDES_POURCENT, self::PERCENT));
                $unites[$rang]['vie'] -= $degats;
                $coque += $degats;
            }
            $coups[] = $this->coup($id, array('coque' => $coque) + $this->compterLesPertes($id, $unites));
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
            $valeur = $sousBouclier ? $this->plusGrosBouclier($id) : $this->maximumDuPremier($id);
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

    private function plusGrosBouclier(string $id): int {
        return max(array_column($this->combattant($id)['unites'], 'bouclier'));
    }

    private function couperLesBoucliers(string $id): array {
        $coupes = $this->plusGrosBouclier($id);
        $rang = array_search($coupes, array_column($this->combattant($id)['unites'], 'bouclier'), true);
        $this->etat['combattants'][$id]['unites'][$rang]['bouclier'] = 0;
        return $this->coup($id, array('bouclier' => $coupes));
    }

    // Straight on the hull of the first ship, shields or not.
    private function entamerLaCoque(string $id, int $degats): array {
        $unites = $this->combattant($id)['unites'];
        $avant = $unites[0]['vie'];
        $unites[0]['vie'] = max(0, $avant - $degats);
        return $this->coup($id, array('coque' => $avant - $unites[0]['vie']) + $this->compterLesPertes($id, $unites));
    }

    // An electromagnetic pulse only bites on the shields still up.
    protected function ciblesDeLIem(string $cote): array {
        return array_values(array_filter($this->presents($cote), fn($id) => $this->bouclier($id) > 0));
    }

    protected function effetDeLIem(array $cibles): float {
        return array_sum(array_map(fn($id) => $this->bouclier($id), $cibles));
    }

    // Down at once, and nothing brings them back before the end of the next round.
    protected function subirLIem(string $id): array {
        $coupes = $this->bouclier($id);
        foreach(array_keys($this->combattant($id)['unites']) as $rang){
            $this->etat['combattants'][$id]['unites'][$rang]['bouclier'] = 0;
        }
        $this->etat['combattants'][$id]['coupesJusquAu'] = $this->tour() + 1;
        return $this->coup($id, array('bouclier' => $coupes));
    }

    private function boucliersCoupes(string $id): bool {
        return ($this->combattant($id)['coupesJusquAu'] ?? 0) >= $this->tour();
    }

    public function zone(): ?string {
        return $this->etat['zone'];
    }

    // Big ships are aimed at one vital point after another.
    protected function encaisser(string $id, int $degats, bool $perce = false): array {
        $unites = $this->combattant($id)['unites'];
        usort($unites, fn($premiere, $seconde) => $premiere['vie'] + $premiere['bouclier'] <=> $seconde['vie'] + $seconde['bouclier']);
        $bouclier = 0;
        $coque = 0;
        foreach($unites as $rang => $unite){
            if($degats === 0){
                break;
            }
            $absorbes = $perce ? 0 : min($unite['bouclier'], $degats);
            $portes = min($unite['vie'], $degats - $absorbes);
            $unites[$rang]['bouclier'] -= $absorbes;
            $unites[$rang]['vie'] -= $portes;
            $bouclier += $absorbes;
            $coque += $portes;
            $degats -= $absorbes + $portes;
        }
        if($bouclier + $coque > 0){
            $this->etat['combattants'][$id]['touche'] = true;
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
        if($this->boucliersCoupes($id)){
            return $rendu;
        }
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
        foreach($this->survivants($cote, false) as $hote){
            if($hote['id'] === $unite['hote']){
                return in_array(Bataille::HANGAR, $hote['perdus'], true);
            }
        }
        return false;
    }

    // Nimble squadrons are hard to hit; torpedoes only bite on a big ship once its shield is down.
    public function degatsPrevus(array $tir, string $cible, float $duree, bool $perce = false): float {
        $combattant = $this->combattant($cible);
        $encaissement = $this->encaissement($combattant['cote']);
        if(in_array($combattant['type'], Combat::LEGERS, true)){
            return $tir['escadrons'] * $duree / $combattant['vitesse'] * $encaissement;
        }
        $lasers = $tir['gros'] * $duree * $encaissement;
        if($this->bouclier($cible) > 0 && !$perce){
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

    protected function estMobile(string $type): bool {
        return $type !== Vaisseau::STATION;
    }

    private function estSansMoteurs(array $unite): bool {
        return in_array(Bataille::MOTEURS, $unite['perdus'], true);
    }

    protected function estRetenu(string $id): bool {
        return parent::estRetenu($id) || count(array_filter($this->combattant($id)['unites'], fn($unite) => $this->estSansMoteurs($unite))) > 0;
    }

    public function peutSeReplier(string $cote): bool {
        return $this->aOuFuir($cote) && $this->puitsQuiRetient($cote) === null;
    }

    private function aOuFuir(string $cote): bool {
        return $this->camp($cote)['fuite'] && !$this->camp($cote)['repli'];
    }

    // The name of what keeps this side in the battle: a Restrictor, or the well of the station.
    private function puitsQuiRetient(string $cote): ?string {
        $adversaire = Combat::ADVERSAIRE[$cote];
        if(isset($this->pouvoirs($cote)[Heros::CONTREBANDIER])){
            return null;
        }
        if(in_array(Vaisseau::RESTRICTOR, array_column($this->survivants($adversaire, false), 'type'), true)){
            return $this->nomDuType(Vaisseau::RESTRICTOR);
        }
        return $this->camp($adversaire)['puits'] ? Station::MODULES[Station::PUITS]['nom'] : null;
    }

    // Told once: a beaten fleet would leave, and something holds it.
    private function bloquerLaFuite(string $cote): void {
        if($this->camp($cote)['fuiteBloquee'] || !$this->aOuFuir($cote) || !$this->veutSeReplier($cote)){
            return;
        }
        $puits = $this->puitsQuiRetient($cote);
        if($puits !== null){
            $this->etat['camps'][$cote]['fuiteBloquee'] = true;
            $this->noterEffet(self::EVENEMENT_LIEU, self::EFFET_PUITS, $puits.' : fuite impossible pour '.$this->camp($cote)['nom'], Combat::ADVERSAIRE[$cote], array());
        }
    }

    public function veutSeReplier(string $cote): bool {
        $camp = $this->camp($cote);
        return $this->vieDuCote($cote) * self::PERCENT <= $camp['vieDepart'] * (self::PERCENT - $camp['ordres']['retraite']);
    }

    // The waves still waiting leave too. The station and the ships without engines stay behind.
    protected function replier(string $cote): void {
        $this->etat['camps'][$cote]['repli'] = true;
        while(count($this->reserves($cote)) > 0){
            $this->faireEntrer($cote);
        }
        foreach($this->presents($cote) as $id){
            $this->fuir($id);
        }
    }

    private function fuir(string $id): void {
        $combattant = $this->combattant($id);
        $retenues = array();
        $partantes = array();
        foreach($combattant['unites'] as $unite){
            if(!$this->estMobile($unite['type']) || $this->estSansMoteurs($unite)){
                $retenues[] = $unite;
            }
            else{
                $partantes[] = $unite;
            }
        }
        if(count($partantes) === 0){
            return;
        }
        if(count($retenues) > 0){
            $this->etat['combattants'][$id]['unites'] = $retenues;
            $id = $this->ajouter($combattant['cote'], $combattant['type'], $partantes);
        }
        $this->etat['combattants'][$id]['enFuite'] = true;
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
        foreach($this->survivants($cote, $avecLesFuyards) as $unite){
            $flotte[$unite['type']][] = $unite;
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
                unset($unite['depart'], $unite['perdusAuDepart'], $unite['reparations'], $unite['hangarVide']);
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

    protected function gesteDeRemiseEnEtat(array $cibles): string {
        return self::REPARATION;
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

    // Those who never left the reserve included.
    private function typesEngages(string $cote): array {
        $combattants = array_filter($this->combattants(), fn($combattant) => $combattant['cote'] === $cote);
        return array_unique(array_merge(array_column($combattants, 'type'), array_column($this->survivants($cote, true), 'type')));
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
            foreach($this->typesEngages($cote) as $type){
                $visuels[$type] = self::visuel($type, $camp['id_camp']);
                $visuelsAbimes[$type] = self::visuel($type, $camp['id_camp'], true);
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
