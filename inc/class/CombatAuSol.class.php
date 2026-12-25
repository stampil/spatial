<?php

// The turn-based landing, with the same units, grounds, base and support from orbit as Assaut.
class CombatAuSol extends CombatParTours {

    const SONS_FUSIL = array(self::ATTAQUE => Son::TIR_FUSIL, self::SPECIAL => Son::TIR_FUSIL);
    const SONS_OBUS = array(self::ATTAQUE => Son::TIR_OBUS, self::SPECIAL => Son::TIR_OBUS);
    const SONS_ONDE = array(self::ATTAQUE => Son::TIR_FUSIL, self::SPECIAL => Son::ONDE);
    const RAFALE = array('nom' => 'Rafale', 'effet' => ArmeSpeciale::ZONE, 'texte' => 'Toute la ligne', 'pourcent' => 400, 'sons' => self::SONS_FUSIL);
    const BARRAGE = array('nom' => 'Barrage', 'effet' => ArmeSpeciale::ZONE, 'texte' => 'Toute la ligne', 'pourcent' => 500, 'sons' => self::SONS_OBUS);
    const OBUS = array('nom' => 'Obus', 'effet' => ArmeSpeciale::DIRECT, 'texte' => 'Dégâts ×3', 'pourcent' => 300, 'sons' => self::SONS_OBUS);
    const ROQUETTE = array('nom' => 'Roquette', 'effet' => ArmeSpeciale::ENTRAVE, 'texte' => "Cible\u{00A0}: −1\u{00A0}tour", 'pourcent' => 150, 'sons' => array(self::ATTAQUE => Son::MISSILE, self::SPECIAL => Son::MISSILE));
    const GRENADES = array('nom' => 'Grenades', 'effet' => ArmeSpeciale::ECLATS, 'texte' => "Voisins\u{00A0}: 50\u{00A0}%", 'pourcent' => 170, 'sons' => array(self::ATTAQUE => Son::TIR_FUSIL, self::SPECIAL => Son::TIR_OBUS));
    const BROUILLAGE = array('nom' => 'Brouillage', 'effet' => ArmeSpeciale::BROUILLAGE, 'texte' => "Ennemis\u{00A0}: −1\u{00A0}tour", 'pourcent' => self::PERCENT, 'sons' => self::SONS_ONDE);
    const IEM = array('nom' => 'IEM', 'effet' => ArmeSpeciale::IEM, 'texte' => "Machines\u{00A0}: −1\u{00A0}tour", 'pourcent' => self::PERCENT, 'sons' => self::SONS_ONDE);
    // Inhabitants only carry a plain laser pistol: no limited weapon.
    const PISTOLET = array('sons' => array(self::ATTAQUE => Son::TIR_LASER));
    const ARMES = array(
        Vaisseau::TROUPE => self::GRENADES,
        Vaisseau::GARDE => self::GRENADES,
        Vaisseau::ANDROIDE => self::GRENADES,
        Vaisseau::ELITE => self::GRENADES,
        Assaut::HABITANTS => self::PISTOLET,
        Vaisseau::ANTICHAR => self::ROQUETTE,
        Vaisseau::COMMANDO => self::IEM,
        Vaisseau::VEHICULE_LEGER => self::RAFALE,
        Vaisseau::ANTIAERIEN => self::BROUILLAGE,
        Vaisseau::CHAR_LOURD => self::OBUS,
        Vaisseau::ARTILLERIE => self::BARRAGE,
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
    const EFFET_REDDITION = 'reddition';

    // The battalions are those of Assaut::bataillon(), the base that of Assaut::base().
    public static function engager(string $titre, array $bataillons, ?string $terrain, array $base, array $appui, bool $conqueteAssuree, bool $vaguesEgales = false): CombatAuSol {
        $camps = array();
        foreach($bataillons as $cote => $bataillon){
            $camps[$cote] = $bataillon;
            unset($camps[$cote]['unites']);
            $camps[$cote]['inoffensif'] = false;
            $camps[$cote]['pertes'] = array_fill_keys(array_keys(Assaut::UNITES), 0);
            $camps[$cote]['engagees'] = count($bataillon['unites']);
            $camps[$cote]['appels'] = 0;
        }
        $etat = self::etatInitial($titre, Combat::ATTAQUANT, $camps);
        $etat['terrain'] = $terrain;
        $etat['base'] = $base;
        $etat['appui'] = $appui;
        $etat['conqueteAssuree'] = $conqueteAssuree;
        $etat['vaguesEgales'] = $vaguesEgales;
        $etat['assauts'] = 0;
        $combat = new CombatAuSol($etat);
        foreach($bataillons as $cote => $bataillon){
            $parBarges = $cote === Combat::ATTAQUANT || $vaguesEgales;
            $places = $parBarges ? Assaut::PLACES_PAR_VAGUE : Assaut::PLACES_DEFENSEUR;
            $unites = array_map(fn($unite) => self::engagee($unite), $bataillon['unites']);
            $combat->formerLesVagues($cote, $unites, self::nombreDeVagues($unites, $places));
        }
        $combat->demarrer();
        return $combat;
    }

    // Nobody has a shield of his own on the ground.
    private static function engagee(array $unite): array {
        $unite['bouclier'] = 0;
        $unite['bouclierMax'] = 0;
        return $unite;
    }

    private static function famille(string $type): string {
        return Assaut::UNITES[$type]['famille'];
    }

    private static function nombreDeVagues(array $unites, int $placesParVague): int {
        $places = array_sum(array_map(fn($unite) => Assaut::UNITES[$unite['type']]['places'], $unites));
        return max(1, min(self::VAGUES_MAXIMUM, self::nombreDeTypes($unites), (int) ceil($places / $placesParVague)));
    }

    // The infantry fights in groups, a vehicle or a structure by itself.
    protected function combatEnGroupe(string $type): bool {
        return self::famille($type) === Assaut::INFANTERIE;
    }

    protected function nomDuType(string $type): string {
        return Assaut::nomDe($type);
    }

    protected function nomDuCombattant(string $type, array $unites): string {
        return $this->nomDuType($type);
    }

    protected function vitesse(string $type, array $unites): int {
        return self::VITESSES[$type];
    }

    protected function taille(array $combattant): float {
        return self::TAILLES[$combattant['type']];
    }

    protected static function munitionsMax(string $type): int {
        return Assaut::munitionsMax($type);
    }

    public function arme(string $type): array {
        return self::ARMES[$type];
    }

    // New troops join a group already in the fight, or form their own.
    private function rallier(string $cote, int $nombre): string {
        $ralliees = Assaut::unites(Vaisseau::TROUPE, $this->camp($cote)['id_camp'], $nombre, Assaut::SOURCE_GARNISON);
        $unites = array_map(fn($unite) => self::engagee($unite), $ralliees);
        foreach($this->presents($cote) as $id){
            $combattant = $this->combattant($id);
            if($combattant['type'] === Vaisseau::TROUPE){
                $unites = array_merge($combattant['unites'], self::pretes($unites));
                $this->etat['combattants'][$id]['unites'] = $unites;
                $this->etat['combattants'][$id]['vieMax'] = max($combattant['vieMax'], array_sum(array_column($unites, 'maximum')));
                return $id;
            }
        }
        return $this->ajouter($cote, Vaisseau::TROUPE, $unites);
    }

    protected function jouerLesPouvoirs(): void {
        foreach(Combat::ADVERSAIRE as $cote => $adversaire){
            $pouvoirs = Heros::pouvoirs($this->camp($cote)['heros']);
            if(isset($pouvoirs[Heros::DIRIGEANT])){
                $coups = $this->retirerDeLInfanterie($adversaire, Heros::TROUPES_RALLIEES);
                if(count($coups) > 0){
                    $coups[] = $this->coup($this->rallier($cote, count($coups)), array());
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
        $this->releverLesLignes();
        foreach(Combat::ADVERSAIRE as $cote => $adversaire){
            $this->repondreALAppel($cote);
        }
        foreach($this->presents(Combat::DEFENSEUR) as $id){
            $this->etat['combattants'][$id]['bloque'] = $this->combattant($id)['type'] === Assaut::TOUR && !$this->etat['base']['energie'];
        }
    }

    // The assault bogs down after as many rounds as today.
    protected function tempsEcoule(): bool {
        return $this->etat['temps'] >= Assaut::TOURS_MAXIMUM;
    }

    // The side that has hit harder takes a reinforcement point: the attacker, or in training either of them.
    private function prendreUnPoint(): void {
        $attaquant = $this->camp(Combat::ATTAQUANT)['infliges'];
        $defenseur = $this->camp(Combat::DEFENSEUR)['infliges'];
        $this->etat['camps'][Combat::ATTAQUANT]['infliges'] = 0;
        $this->etat['camps'][Combat::DEFENSEUR]['infliges'] = 0;
        if($attaquant > $defenseur){
            $this->appelerUneVague(Combat::ATTAQUANT);
        }
        elseif($defenseur > $attaquant && $this->etat['vaguesEgales']){
            $this->appelerUneVague(Combat::DEFENSEUR);
        }
    }

    private function appelerUneVague(string $cote): void {
        if(count($this->reserves($cote)) > 0){
            $this->etat['camps'][$cote]['appels']++;
            $this->noterEffet(self::EVENEMENT_LIEU, self::EFFET_POINT, $this->camp($cote)['nom'].' : point de renfort', $cote, array());
        }
    }

    // A wave called by a reinforcement point only waits for some room, not for the fall of the one before.
    private function repondreALAppel(string $cote): void {
        if($this->camp($cote)['appels'] > 0 && count($this->reserves($cote)) > 0 && $this->placePourLaVagueSuivante($cote)){
            $this->etat['camps'][$cote]['appels']--;
            $this->envoyerLaVagueSuivante($cote);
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

    // Nobody has a shield to go through here.
    protected function encaisser(string $id, int $degats, bool $perce = false): array {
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

    public function degatsPrevus(array $tir, string $cible, float $duree, bool $perce = false): float {
        $combattant = $this->combattant($cible);
        $subis = self::PERCENT + $this->posture($combattant['cote'])['subis'];
        return $tir[self::famille($combattant['type'])] * $duree * $subis / self::PERCENT;
    }

    // An electromagnetic pulse stops everything that is not made of flesh.
    protected function ciblesDeLIem(string $cote): array {
        return array_values(array_filter($this->presents($cote), fn($id) => !self::estDeChair($this->combattant($id)['type']) && $this->peutPerdreUnTour($id)));
    }

    protected function effetDeLIem(array $cibles): float {
        return $this->menaces($cibles);
    }

    protected function subirLIem(string $id): array {
        return $this->perdreUnTour($id);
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

    protected function estMobile(string $type): bool {
        return self::famille($type) !== Assaut::STRUCTURES && $type !== Assaut::HABITANTS;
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
            $this->rallier(Combat::ATTAQUANT, 1);
        }
        if(!$this->aDesForces(Combat::DEFENSEUR)){
            return;
        }
        foreach(array_merge(...$this->reserves(Combat::DEFENSEUR)) as $unite){
            $this->etat['camps'][Combat::DEFENSEUR]['pertes'][$unite['type']]++;
        }
        $this->etat['camps'][Combat::DEFENSEUR]['reserves'] = array();
        $coups = array();
        foreach($this->presents(Combat::DEFENSEUR) as $id){
            $coups[] = $this->coup($id, $this->encaisser($id, $this->vie($id)));
        }
        $this->noterEffet(self::EVENEMENT_LIEU, self::EFFET_REDDITION, 'La garnison se rend', Combat::ATTAQUANT, $coups);
    }

    protected function etatDuCote(string $cote): array {
        $etat = array();
        foreach($this->survivants($cote, true) as $unite){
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
        return !$this->aDesForces(Combat::DEFENSEUR) && $this->aDesForces(Combat::ATTAQUANT);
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

    // A soldier among the wounded makes it a care; machines alone are repaired.
    protected function gesteDeRemiseEnEtat(array $cibles): string {
        foreach($cibles as $cible){
            if(self::estDeChair($this->combattant($cible)['type'])){
                return self::SOIN;
            }
        }
        return self::REPARATION;
    }

    // What the end of the landing changes in the game, and its report.
    public function resultat(): array {
        $survivants = array();
        $pertes = array();
        foreach(Combat::ADVERSAIRE as $cote => $adversaire){
            $survivants[$cote] = array();
            foreach($this->survivants($cote, true) as $unite){
                unset($unite['depart'], $unite['reparations'], $unite['bouclier'], $unite['bouclierMax']);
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
            $local = Assaut::LOCAUX[$type];
            $dossier = $abime ? $local['dossier'].'/'.Vue::DOSSIER_ABIME : $local['dossier'];
            return Vue::visuel($dossier, $local['visuel']);
        }
        return Vue::imageVaisseau($type, $idCamp, $abime);
    }

    // Only flesh bleeds: a robot breaks like a vehicle or a turret.
    public static function impact(string $type): string {
        return self::estDeChair($type) ? self::IMPACT_BLESSURE : self::IMPACT_ECLATS;
    }

    private static function estDeChair(string $type): bool {
        return self::famille($type) === Assaut::INFANTERIE && $type !== Vaisseau::ANDROIDE;
    }

}
