<?php

// The turn-based landing, with the same units, grounds, base and support from orbit as Assaut.
class CombatAuSol extends CombatParTours {

    const ENERGIE_TROUPE = 16;
    const ENERGIE_STRUCTURE = 8;
    const SONS_FUSIL = array(self::ATTAQUE => Son::TIR_FUSIL, self::SPECIAL => Son::TIR_FUSIL);
    const RAFALE = array('nom' => 'Rafale', 'zone' => true, 'sons' => self::SONS_FUSIL);
    const BARRAGE = array('nom' => 'Barrage', 'zone' => true, 'sons' => self::SONS_FUSIL);
    const OBUS = array('nom' => 'Obus', 'zone' => false, 'sons' => array(self::ATTAQUE => Son::TIR_OBUS, self::SPECIAL => Son::TIR_OBUS));
    const ROQUETTE = array('nom' => 'Roquette', 'zone' => false, 'sons' => array(self::ATTAQUE => Son::MISSILE, self::SPECIAL => Son::MISSILE));
    const ASSAUT = array('nom' => 'Assaut', 'zone' => false, 'sons' => self::SONS_FUSIL);
    const ARMES = array(
        Vaisseau::ANTICHAR => self::ROQUETTE,
        Vaisseau::VEHICULE_LEGER => self::RAFALE,
        Vaisseau::ANTIAERIEN => self::BARRAGE,
        Vaisseau::CHAR_LOURD => self::OBUS,
        Vaisseau::ARTILLERIE => self::OBUS,
        Assaut::TOUR => self::OBUS,
        Assaut::TOURELLE_INFANTERIE => self::RAFALE,
        Assaut::TOURELLE_CHAR => self::OBUS,
    );
    // No unit figure tells how quick a ground unit is.
    const VITESSES = array(
        Vaisseau::VEHICULE_LEGER => 9,
        Vaisseau::COMMANDO => 8,
        Vaisseau::ELITE => 7,
        Vaisseau::TROUPE => 6,
        Vaisseau::GARDE => 6,
        Vaisseau::ANDROIDE => 6,
        Vaisseau::ANTICHAR => 6,
        Vaisseau::ANTIAERIEN => 5,
        Assaut::HABITANTS => 4,
        Vaisseau::CHAR_LOURD => 4,
        Assaut::TOUR => 3,
        Assaut::TOURELLE_INFANTERIE => 3,
        Assaut::TOURELLE_CHAR => 3,
        Vaisseau::ARTILLERIE => 2,
    );
    // Drawn heights: every picture fills its frame, so a kneeling soldier is drawn smaller to stay at the scale of a standing one.
    const TAILLE_ENGIN = 1.0;
    const TAILLE_DEBOUT = 0.8;
    const TAILLE_A_GENOUX = 0.52;
    const TAILLES = array(
        Vaisseau::TROUPE => self::TAILLE_DEBOUT,
        Vaisseau::GARDE => self::TAILLE_DEBOUT,
        Vaisseau::ELITE => self::TAILLE_DEBOUT,
        Assaut::HABITANTS => self::TAILLE_DEBOUT,
        Vaisseau::ANTICHAR => self::TAILLE_A_GENOUX,
        Vaisseau::COMMANDO => self::TAILLE_A_GENOUX,
        Vaisseau::ANDROIDE => self::TAILLE_ENGIN,
        Vaisseau::VEHICULE_LEGER => self::TAILLE_ENGIN,
        Vaisseau::CHAR_LOURD => self::TAILLE_ENGIN,
        Vaisseau::ARTILLERIE => self::TAILLE_ENGIN,
        Vaisseau::ANTIAERIEN => self::TAILLE_ENGIN,
        Assaut::TOUR => self::TAILLE_ENGIN,
        Assaut::TOURELLE_INFANTERIE => self::TAILLE_ENGIN,
        Assaut::TOURELLE_CHAR => self::TAILLE_ENGIN,
    );
    const CHANCE_DE_RATER_POURCENT = 10;
    // A building is damaged by the first shot, and falls at the last one.
    const TOUCHES_POUR_DETRUIRE = 2;
    const EFFET_SABOTAGE = 'sabotage';
    const EFFET_RAID = 'raid';
    const EFFET_TIR_ORBITAL = 'tir_orbital';
    const EFFET_SOIN = 'soin';
    const EFFET_POINT = 'point';
    const EFFET_RENFORT = 'renfort';
    const EFFET_REDDITION = 'reddition';

    // The battalions are those of Assaut::bataillon(), the base that of Assaut::base().
    public static function engager(string $titre, array $bataillons, ?string $terrain, array $base, array $appui, bool $conqueteAssuree, bool $vaguesEgales = false): CombatAuSol {
        $camps = array();
        foreach($bataillons as $cote => $bataillon){
            $camps[$cote] = $bataillon;
            unset($camps[$cote]['unites']);
            $camps[$cote]['inoffensif'] = false;
            $camps[$cote]['pertes'] = array_fill_keys(array_keys(Assaut::UNITES), 0);
            $camps[$cote]['reserves'] = $bataillon['unites'];
            $camps[$cote]['engagees'] = count($bataillon['unites']);
        }
        $etat = self::etatInitial($titre, Combat::ATTAQUANT, $camps);
        $etat['terrain'] = $terrain;
        $etat['base'] = $base;
        $etat['appui'] = $appui;
        $etat['conqueteAssuree'] = $conqueteAssuree;
        $etat['vaguesEgales'] = $vaguesEgales;
        $etat['points'] = 0;
        $etat['assauts'] = 0;
        $combat = new CombatAuSol($etat);
        $combat->renforcer(Combat::ATTAQUANT);
        $combat->renforcer(Combat::DEFENSEUR);
        $combat->demarrer();
        return $combat;
    }

    private static function famille(string $type): string {
        return Assaut::UNITES[$type]['famille'];
    }

    protected function nomDuCombattant(string $type, array $unites): string {
        return Assaut::nomDe($type);
    }

    protected function vitesse(string $type, array $unites): int {
        return self::VITESSES[$type];
    }

    protected function taille(array $combattant): float {
        return self::TAILLES[$combattant['type']];
    }

    protected function energieMax(string $type): int {
        return self::famille($type) === Assaut::STRUCTURES ? self::ENERGIE_STRUCTURE : self::ENERGIE_TROUPE;
    }

    public function arme(string $type): array {
        return self::ARMES[$type] ?? self::ASSAUT;
    }

    protected function aDesForces(string $cote): bool {
        return count($this->presents($cote)) + count($this->camp($cote)['reserves']) > 0;
    }

    // Every reinforcement point the attacker takes opens the way to more of his troops; in training, to those of both sides.
    private function places(string $cote): int {
        // A battle opened before this rule does not carry it.
        $parVagues = $cote === Combat::ATTAQUANT || !empty($this->etat['vaguesEgales']);
        if($parVagues){
            return Assaut::PLACES_ATTAQUANT + $this->etat['points'] * Assaut::PLACES_PAR_POINT;
        }
        return Assaut::PLACES_DEFENSEUR;
    }

    private function renforcer(string $cote): array {
        $places = $this->places($cote);
        foreach($this->presents($cote) as $id){
            $combattant = $this->combattant($id);
            $places -= count($combattant['unites']) * Assaut::UNITES[$combattant['type']]['places'];
        }
        $attente = array();
        $entrantes = array();
        foreach($this->camp($cote)['reserves'] as $unite){
            $cout = Assaut::UNITES[$unite['type']]['places'];
            if($cout > $places){
                $attente[] = $unite;
                continue;
            }
            $places -= $cout;
            $entrantes[$unite['type']][] = $unite;
        }
        $this->etat['camps'][$cote]['reserves'] = $attente;
        $ids = array();
        foreach($entrantes as $type => $unites){
            $ids = array_merge($ids, $this->ranger($cote, $type, $unites));
        }
        return $ids;
    }

    // The infantry fights in groups, a vehicle or a structure by itself.
    private function ranger(string $cote, string $type, array $unites): array {
        foreach($unites as $rang => $unite){
            $unites[$rang]['bouclier'] = 0;
            $unites[$rang]['bouclierMax'] = 0;
        }
        if(self::famille($type) !== Assaut::INFANTERIE){
            return array_map(fn($unite) => $this->ajouter($cote, $type, array($unite)), $unites);
        }
        $ids = array();
        foreach($this->presents($cote) as $id){
            $combattant = $this->combattant($id);
            $place = self::TAILLE_DE_GROUPE - count($combattant['unites']);
            if($combattant['type'] === $type && $place > 0 && count($unites) > 0){
                $this->completerLeGroupe($id, array_splice($unites, 0, $place));
                $ids[] = $id;
            }
        }
        return array_merge($ids, $this->ajouterEnGroupes($cote, $type, $unites));
    }

    private function completerLeGroupe(string $id, array $unites): void {
        $combattant = $this->combattant($id);
        $unites = array_merge($combattant['unites'], self::pretes($unites));
        $this->etat['combattants'][$id]['unites'] = $unites;
        $this->etat['combattants'][$id]['vieMax'] = max($combattant['vieMax'], array_sum(array_column($unites, 'maximum')));
    }

    // A side with nobody left on the line calls in those who wait.
    protected function completerLesLignes(): void {
        foreach(Combat::ADVERSAIRE as $cote => $adversaire){
            if(count($this->presents($cote)) === 0){
                $this->faireEntrer($cote);
            }
        }
    }

    private function faireEntrer(string $cote): void {
        $entres = $this->renforcer($cote);
        if(count($entres) > 0){
            $coups = array_map(fn($id) => $this->coup($id, array()), $entres);
            $this->noterEffet(self::EVENEMENT_RENFORT, self::EFFET_RENFORT, 'Renforts de '.$this->camp($cote)['nom'], $cote, $coups);
        }
    }

    protected function jouerLesPouvoirs(): void {
        foreach(Combat::ADVERSAIRE as $cote => $adversaire){
            $pouvoirs = Heros::pouvoirs($this->camp($cote)['heros']);
            if(isset($pouvoirs[Heros::DIRIGEANT])){
                $coups = $this->retirerDeLInfanterie($adversaire, Heros::TROUPES_RALLIEES);
                $ralliees = Assaut::unites(Vaisseau::TROUPE, $this->camp($cote)['id_camp'], count($coups), Assaut::SOURCE_GARNISON);
                foreach($this->ranger($cote, Vaisseau::TROUPE, $ralliees) as $id){
                    $coups[] = $this->coup($id, array());
                }
                $this->noterPouvoir(Heros::DIRIGEANT, $pouvoirs[Heros::DIRIGEANT], $cote, $coups);
            }
            if(isset($pouvoirs[Heros::GENERAL])){
                $this->noterPouvoir(Heros::GENERAL, $pouvoirs[Heros::GENERAL], $cote, $this->retirerDeLInfanterie($adversaire, Heros::TROUPES_DU_BARRAGE));
            }
        }
    }

    private function noterPouvoir(string $archetype, string $heros, string $cote, array $coups): void {
        $this->noterEffet(self::EVENEMENT_POUVOIR, $archetype, Heros::ARCHETYPES[$archetype]['pouvoir'].' : '.$heros, $cote, $coups);
    }

    // One hit for each unit taken away.
    private function retirerDeLInfanterie(string $cote, int $nombre): array {
        $coups = array();
        foreach($this->presents($cote) as $id){
            if(self::famille($this->combattant($id)['type']) !== Assaut::INFANTERIE){
                continue;
            }
            while(count($coups) < $nombre && $this->estPresent($id)){
                $vie = $this->combattant($id)['unites'][0]['vie'];
                $coups[] = $this->coup($id, $this->encaisser($id, $vie));
            }
        }
        return $coups;
    }

    // One round of the landing of today covers several turns: what it does once a round is done when its time comes.
    protected function ouvrirLeTour(): void {
        while($this->etat['assauts'] <= $this->etat['temps'] && !$this->estFini()){
            $this->etat['assauts']++;
            $this->prendreUnPoint();
            $this->saboter();
            $this->bombarder($this->etat['assauts']);
            $this->soigner();
        }
        $this->faireEntrer(Combat::ATTAQUANT);
        $this->faireEntrer(Combat::DEFENSEUR);
        foreach($this->presents(Combat::DEFENSEUR) as $id){
            $this->etat['combattants'][$id]['bloque'] = $this->combattant($id)['type'] === Assaut::TOUR && !$this->etat['base']['energie'];
        }
    }

    // The assault bogs down after as many rounds as today.
    protected function tempsEcoule(): bool {
        return $this->etat['temps'] >= Assaut::TOURS_MAXIMUM;
    }

    // The attacker gains ground when he has hit harder than the defender.
    private function prendreUnPoint(): void {
        $gagne = $this->camp(Combat::ATTAQUANT)['infliges'] > $this->camp(Combat::DEFENSEUR)['infliges'];
        $this->etat['camps'][Combat::ATTAQUANT]['infliges'] = 0;
        $this->etat['camps'][Combat::DEFENSEUR]['infliges'] = 0;
        if(!$gagne || $this->etat['points'] >= Assaut::POINTS_DE_RENFORT){
            return;
        }
        $this->etat['points']++;
        if(count($this->camp(Combat::ATTAQUANT)['reserves']) > 0){
            $this->noterEffet(self::EVENEMENT_LIEU, self::EFFET_POINT, 'Point de renfort pris', Combat::ATTAQUANT, array());
        }
    }

    // Commandos look for the power generator: without it, neither the shield nor the laser towers work.
    private function saboter(): void {
        $commandos = $this->nombreDe(Combat::ATTAQUANT, Vaisseau::COMMANDO);
        if(!$this->etat['base']['energie'] || $commandos === 0){
            return;
        }
        $chance = min(Assaut::SABOTAGE_MAXIMUM_POURCENT, $commandos * Assaut::SABOTAGE_PAR_COMMANDO_POURCENT);
        if(random_int(1, self::PERCENT) <= $chance){
            $this->etat['base']['energie'] = false;
            $this->noterEffet(self::EVENEMENT_LIEU, self::EFFET_SABOTAGE, 'Sabotage : la base n\'a plus d\'énergie', Combat::ATTAQUANT, array());
        }
    }

    private function nombreDe(string $cote, string $type): int {
        $nombre = 0;
        foreach($this->presents($cote) as $id){
            if($this->combattant($id)['type'] === $type){
                $nombre += count($this->combattant($id)['unites']);
            }
        }
        return $nombre;
    }

    private function bouclierLeve(): bool {
        return $this->etat['base']['energie'] && $this->etat['base']['bouclier'];
    }

    // The attacker's ships in orbit support the landing: bombers every time, capital ships one time in two.
    private function bombarder(int $assaut): void {
        $antiaeriens = $this->etat['base']['antiaeriens'] + $this->nombreDe(Combat::DEFENSEUR, Vaisseau::ANTIAERIEN);
        $raids = max(0, $this->etat['appui']['raids'] - $antiaeriens * Assaut::RAIDS_ARRETES_PAR_ANTIAERIEN);
        if($raids > 0 && $this->etat['terrain'] !== Assaut::TERRAIN_TEMPETE){
            $this->noterEffet(self::EVENEMENT_LIEU, self::EFFET_RAID, 'Raid de bombardiers', Combat::ATTAQUANT, $this->pilonner($raids * Assaut::DEGATS_PAR_RAID));
        }
        $capitaux = $this->etat['appui']['capitaux'];
        if($capitaux > 0 && $assaut % Assaut::TIR_ORBITAL_TOUS_LES === 0 && !$this->bouclierLeve()){
            $this->noterEffet(self::EVENEMENT_LIEU, self::EFFET_TIR_ORBITAL, 'Tir orbital', Combat::ATTAQUANT, $this->pilonner($capitaux * Assaut::DEGATS_TIR_ORBITAL));
        }
    }

    // The structures first, then the vehicles, then the infantry.
    private function pilonner(int $degats): array {
        $coups = array();
        foreach(array(Assaut::STRUCTURES, Assaut::VEHICULES, Assaut::INFANTERIE) as $famille){
            foreach($this->presents(Combat::DEFENSEUR) as $id){
                if($degats > 0 && self::famille($this->combattant($id)['type']) === $famille){
                    $coup = $this->encaisser($id, $degats);
                    $coups[] = $this->coup($id, $coup);
                    $degats = $coup['reste'];
                }
            }
        }
        return $coups;
    }

    private function soigner(): void {
        $coups = array();
        foreach($this->presents(Combat::DEFENSEUR) as $id){
            $famille = self::famille($this->combattant($id)['type']);
            $soignee = ($famille === Assaut::INFANTERIE && $this->etat['base']['soin']) || ($famille === Assaut::VEHICULES && $this->etat['base']['atelier']);
            $soin = $soignee ? $this->soignerLesUnites($id) : 0;
            if($soin > 0){
                $coups[] = $this->coup($id, array('soin' => $soin));
            }
        }
        if(count($coups) > 0){
            $this->noterEffet(self::EVENEMENT_LIEU, self::EFFET_SOIN, 'Soins de la base', Combat::DEFENSEUR, $coups);
        }
    }

    private function soignerLesUnites(string $id): int {
        $soin = 0;
        foreach($this->combattant($id)['unites'] as $rang => $unite){
            $part = min($unite['maximum'] - $unite['vie'], intdiv($unite['maximum'] * Assaut::SOIN_POURCENT, self::PERCENT));
            $this->etat['combattants'][$id]['unites'][$rang]['vie'] += $part;
            $soin += $part;
        }
        return $soin;
    }

    protected function manque(string $id): bool {
        return random_int(1, self::PERCENT) <= self::CHANCE_DE_RATER_POURCENT;
    }

    public function batiments(): array {
        return $this->etat['base']['batiments'];
    }

    // The base stands behind the defender: only the attacker's shots can reach it.
    protected function perdreLeTir(): ?array {
        $debout = array_keys(array_filter($this->batiments(), fn($batiment) => $batiment['touches'] < self::TOUCHES_POUR_DETRUIRE));
        if($this->coteQuiJoue() !== Combat::ATTAQUANT || count($debout) === 0){
            return null;
        }
        $rang = $debout[array_rand($debout)];
        $this->etat['base']['batiments'][$rang]['touches']++;
        $batiment = $this->batiments()[$rang];
        $detruit = $batiment['touches'] === self::TOUCHES_POUR_DETRUIRE;
        if($detruit){
            $this->perdreLAide($batiment['type']);
        }
        return array('rang' => $rang, 'nom' => Batiment::CATALOGUE[$batiment['type']]['nom'], 'detruit' => $detruit);
    }

    // A building in ruins no longer helps the defence.
    private function perdreLAide(string $type): void {
        if($type === Batiment::TOURELLE_AIR){
            $this->etat['base']['antiaeriens']--;
        }
        $aide = array_search($type, Assaut::AIDES, true);
        if($aide !== false){
            $this->etat['base'][$aide] = false;
        }
    }

    private function batimentsDetruits(): array {
        $detruits = array_filter($this->batiments(), fn($batiment) => $batiment['touches'] === self::TOUCHES_POUR_DETRUIRE);
        return array_column($detruits, 'type');
    }

    protected function encaisser(string $id, int $degats): array {
        $combattant = $this->combattant($id);
        $unites = $combattant['unites'];
        $restantes = array();
        $coque = 0;
        usort($unites, fn($premiere, $seconde) => $premiere['vie'] <=> $seconde['vie']);
        foreach($unites as $unite){
            $portes = min($unite['vie'], $degats);
            $unite['vie'] -= $portes;
            $degats -= $portes;
            $coque += $portes;
            if($unite['vie'] > 0){
                $restantes[] = $unite;
            }
        }
        $pertes = count($unites) - count($restantes);
        $this->etat['combattants'][$id]['unites'] = $restantes;
        $this->etat['camps'][$combattant['cote']]['pertes'][$combattant['type']] += $pertes;
        return array('coque' => $coque, 'pertes' => $pertes, 'reste' => $degats);
    }

    // Within a family every unit takes the same share of a shot.
    protected function semblables(string $id): array {
        $cible = $this->combattant($id);
        $semblables = array();
        foreach($this->presents($cible['cote']) as $autre){
            if($autre !== $id && self::famille($this->combattant($autre)['type']) === self::famille($cible['type'])){
                $semblables[$autre] = $this->vie($autre);
            }
        }
        asort($semblables);
        return array_keys($semblables);
    }

    protected function proteger(string $id): int {
        return 0;
    }

    protected function dureeTemoin(): float {
        return 1;
    }

    private function posture(string $cote): array {
        return Ordres::POSTURES_AU_SOL[$this->camp($cote)['ordres']['sol_posture']];
    }

    // The heroes fight beside the first troops still standing, or beside whoever is left.
    private function groupeDesHeros(string $cote): string {
        $presents = $this->presents($cote);
        foreach($presents as $id){
            if($this->combattant($id)['type'] === Vaisseau::TROUPE){
                return $id;
            }
        }
        return $presents[0];
    }

    // The fire of a combatant during one round of the landing of today, on each family.
    public function tir(string $id): array {
        $combattant = $this->combattant($id);
        $cote = $combattant['cote'];
        $type = $combattant['type'];
        $familles = array(Assaut::INFANTERIE, Assaut::VEHICULES, Assaut::STRUCTURES);
        if($combattant['bloque']){
            return array_fill_keys($familles, 0);
        }
        $camp = $this->camp($cote);
        $force = array_sum(array_column($combattant['unites'], 'force'));
        if(count($camp['heros']) > 0 && $this->groupeDesHeros($cote) === $id){
            $force += array_sum(array_column($camp['heros'], 'etoiles')) * Heros::FORCE_AU_SOL_PAR_ETOILE;
        }
        $pourcent = self::PERCENT + $camp['bonus'] + $this->posture($cote)['degats'];
        if($this->etat['assauts'] === 1 && $cote === Combat::DEFENSEUR && $this->etat['base']['capteur']){
            $pourcent += Assaut::CAPTEUR_POURCENT;
        }
        if($this->etat['assauts'] === 1 && $cote === Combat::ATTAQUANT && $this->etat['terrain'] === Assaut::TERRAIN_BLIZZARD){
            $pourcent = intdiv($pourcent * Assaut::BLIZZARD_POURCENT, self::PERCENT);
        }
        $pourcent += $camp['ameliorations'][self::famille($type)];
        if($cote === Combat::ATTAQUANT && $this->bouclierLeve()){
            $pourcent = intdiv($pourcent * (self::PERCENT - Assaut::BOUCLIER_POURCENT), self::PERCENT);
        }
        $degats = $force * Vaisseau::VIE_PAR_POINT * $pourcent / self::PERCENT;
        $tir = array();
        foreach($familles as $famille){
            $tir[$famille] = $degats * Assaut::UNITES[$type][$famille] / self::PERCENT;
        }
        return $tir;
    }

    public function peutTirer(string $id): bool {
        return array_sum($this->tir($id)) > 0;
    }

    public function degatsPrevus(array $tir, string $cible, float $duree): float {
        $combattant = $this->combattant($cible);
        $subis = self::PERCENT + $this->posture($combattant['cote'])['subis'];
        return $tir[self::famille($combattant['type'])] * $duree * $subis / self::PERCENT;
    }

    public function tirGroupe(string $cote): bool {
        return false;
    }

    // The family the player told his troops to aim at first, as long as one of its units stands.
    public function ciblesVoulues(string $cote, array $cibles): array {
        $voulue = $this->camp($cote)['ordres']['sol_cible'];
        $voulues = array_values(array_filter($cibles, fn($id) => self::famille($this->combattant($id)['type']) === $voulue));
        return count($voulues) > 0 ? $voulues : $cibles;
    }

    // Only the attacker has barges to go back to.
    public function peutSeReplier(string $cote): bool {
        return $cote === Combat::ATTAQUANT && !$this->etat['conqueteAssuree'];
    }

    public function veutSeReplier(string $cote): bool {
        $camp = $this->camp($cote);
        $seuil = $camp['ordres']['sol_repli'];
        return $seuil !== Ordres::JAMAIS && array_sum($camp['pertes']) * self::PERCENT >= $camp['engagees'] * $seuil;
    }

    protected function replier(string $cote): void {
        $this->etat['camps'][$cote]['repli'] = true;
        $this->etat['notes'][] = 'Repli vers les barges';
        $this->etat['arrete'] = true;
    }

    protected function arreterSansVainqueur(): void {
        $this->etat['arrete'] = true;
    }

    // The tutorial promises the planet: whatever is left of its garrison gives up.
    protected function conclure(): void {
        if(!$this->etat['conqueteAssuree']){
            return;
        }
        if(!$this->aDesForces(Combat::ATTAQUANT)){
            $this->etat['camps'][Combat::ATTAQUANT]['pertes'][Vaisseau::TROUPE] = max(0, $this->camp(Combat::ATTAQUANT)['pertes'][Vaisseau::TROUPE] - 1);
            $this->ranger(Combat::ATTAQUANT, Vaisseau::TROUPE, Assaut::unites(Vaisseau::TROUPE, $this->camp(Combat::ATTAQUANT)['id_camp'], 1, Assaut::SOURCE_GARNISON));
        }
        if(!$this->aDesForces(Combat::DEFENSEUR)){
            return;
        }
        foreach($this->camp(Combat::DEFENSEUR)['reserves'] as $unite){
            $this->etat['camps'][Combat::DEFENSEUR]['pertes'][$unite['type']]++;
        }
        $this->etat['camps'][Combat::DEFENSEUR]['reserves'] = array();
        $coups = array();
        foreach($this->presents(Combat::DEFENSEUR) as $id){
            $coups[] = $this->coup($id, $this->encaisser($id, $this->vie($id)));
        }
        $this->noterEffet(self::EVENEMENT_LIEU, self::EFFET_REDDITION, 'La garnison se rend', Combat::ATTAQUANT, $coups);
    }

    // Every unit of a side still alive, those waiting in the barges included.
    private function survivants(string $cote): array {
        $survivants = array();
        foreach($this->combattants() as $combattant){
            if($combattant['cote'] === $cote){
                $survivants = array_merge($survivants, $combattant['unites']);
            }
        }
        return array_merge($survivants, $this->camp($cote)['reserves']);
    }

    protected function etatDuCote(string $cote): array {
        $etat = array();
        foreach($this->survivants($cote) as $unite){
            $type = $unite['type'];
            if(!isset($etat[$type])){
                $etat[$type] = array('nombre' => 0, 'vie' => $unite['vie'], 'maximum' => $unite['maximum']);
            }
            $etat[$type]['nombre']++;
            $etat[$type]['vie'] = min($etat[$type]['vie'], $unite['vie']);
        }
        return $etat;
    }

    private function estConquise(): bool {
        return count($this->survivants(Combat::DEFENSEUR)) === 0 && count($this->survivants(Combat::ATTAQUANT)) > 0;
    }

    public function issue(string $cote): string {
        if($cote === Combat::DEFENSEUR){
            return $this->estConquise() ? Combat::ISSUE_DEFAITE : Combat::ISSUE_VICTOIRE;
        }
        if($this->estConquise()){
            return Combat::ISSUE_VICTOIRE;
        }
        return $this->camp($cote)['repli'] ? Combat::ISSUE_RETRAITE : Combat::ISSUE_DEFAITE;
    }

    public function nomDeLaReparation(): string {
        return 'Soigner';
    }

    // What the end of the landing changes in the game, and its report.
    public function resultat(): array {
        $survivants = array();
        $pertes = array();
        foreach(Combat::ADVERSAIRE as $cote => $adversaire){
            $survivants[$cote] = array();
            foreach($this->survivants($cote) as $unite){
                unset($unite['depart'], $unite['bouclier'], $unite['bouclierMax']);
                $survivants[$cote][] = $unite;
            }
            $pertes[$cote] = $this->camp($cote)['pertes'];
        }
        $conquete = $this->estConquise();
        return array(
            'conquete' => $conquete,
            'vainqueur' => $conquete ? Combat::ATTAQUANT : Combat::DEFENSEUR,
            'enlise' => !$conquete && count($survivants[Combat::ATTAQUANT]) > 0,
            'repli' => $this->camp(Combat::ATTAQUANT)['repli'],
            'survivants' => $survivants,
            'pertes' => $pertes,
            'batimentsDetruits' => $this->batimentsDetruits(),
            'etapes' => $this->etapesDuRapport(),
            'combat' => $this->vueDuRapport(),
        );
    }

    private function vueDuRapport(): array {
        $vue = array('gauche' => $this->etat['gauche'], 'camps' => array(), 'initial' => $this->etat['initial'], 'issue' => array(
            Combat::ATTAQUANT => $this->issue(Combat::ATTAQUANT),
            Combat::DEFENSEUR => $this->issue(Combat::DEFENSEUR),
        ));
        foreach(Combat::ADVERSAIRE as $cote => $adversaire){
            $camp = $this->camp($cote);
            $visuels = array();
            $visuelsAbimes = array();
            foreach(array_keys(Assaut::UNITES) as $type){
                $visuels[$type] = self::visuel($type, $camp['id_camp']);
                $visuelsAbimes[$type] = self::visuel($type, $camp['id_camp'], true);
            }
            $vue['camps'][$cote] = array('nom' => $camp['nom'], 'visuels' => $visuels, 'visuelsAbimes' => $visuelsAbimes, 'heros' => $camp['heros']);
        }
        return $vue;
    }

    public static function visuel(string $type, ?int $idCamp, bool $abime = false): string {
        if(isset(Assaut::LOCAUX[$type])){
            $icone = Assaut::LOCAUX[$type]['icone'];
            $dossier = $abime ? 'batiment/'.Vue::DOSSIER_ABIME : 'batiment';
            return Vue::visuel($dossier, $icone, $icone);
        }
        return Vue::imageVaisseau($type, $idCamp, $abime);
    }

    // Only flesh bleeds: a robot breaks like a vehicle or a turret.
    public static function impact(string $type): string {
        if(Assaut::UNITES[$type]['famille'] === Assaut::INFANTERIE && $type !== Vaisseau::ANDROIDE){
            return self::IMPACT_BLESSURE;
        }
        return self::IMPACT_ECLATS;
    }

}
