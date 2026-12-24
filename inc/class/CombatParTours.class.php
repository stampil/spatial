<?php

// A turn-based battle: the quickest plays first, an order is an action and a target. Each place adds its own rules.
abstract class CombatParTours {

    const PERCENT = 100;
    const ATTAQUE = 'attaque';
    const SPECIAL = 'special';
    const DEFENSE = 'defense';
    const REPARATION = 'reparation';
    const RETRAITE = 'retraite';
    // Plays nothing: the harmless fleet of the tutorial.
    const ATTENTE = 'attente';
    const ORDRES = array(
        self::ATTAQUE => array('nom' => 'Attaque', 'cout' => 0),
        self::SPECIAL => array('cout' => 8),
        self::DEFENSE => array('nom' => 'Défense', 'cout' => 0),
        self::REPARATION => array('cout' => 6),
        self::RETRAITE => array('nom' => 'Retraite', 'cout' => 0),
    );
    const ORDRES_AVEC_CIBLE = array(self::ATTAQUE, self::SPECIAL, self::REPARATION);
    // What a hit throws out of a unit, by the name of its picture.
    const IMPACT_COQUE = 'coque';
    const IMPACT_BLESSURE = 'blessure';
    const IMPACT_ECLATS = 'eclats';
    const ENERGIE_PAR_TOUR = 2;
    const SPECIAL_POURCENT = 190;
    // Shared between all the targets it hits.
    const SPECIAL_DE_ZONE_POURCENT = 250;
    const CRITIQUE_POURCENT = 160;
    const CHANCE_DE_CRITIQUE_POURCENT = 10;
    const GARDE_POURCENT = 50;
    const REPARATION_POURCENT = 35;
    const TOURS_MAXIMUM = 30;
    // The first round is worth this share of the time a side needs to destroy the other, each next one lasts longer: a battle always ends.
    const PREMIER_TOUR_POURCENT = 10;
    const ALLONGEMENT_POURCENT = 25;
    // The units of one type share themselves between a few groups, never smaller than this.
    const GROUPES_PAR_TYPE = 5;
    const TAILLE_DE_GROUPE = 6;
    const ETAPES_MONTREES = 12;
    const PREFIXES = array(Combat::ATTAQUANT => 'a', Combat::DEFENSEUR => 'd');
    const EVENEMENT_ORDRE = 'ordre';
    const EVENEMENT_POUVOIR = 'pouvoir';
    const EVENEMENT_LIEU = 'lieu';
    const EVENEMENT_RENFORT = 'renfort';
    const EVENEMENT_FIN = 'fin';

    protected array $etat;
    private array $evenements = array();

    // The state is a plain array: what a page has left is taken up again by the next one.
    public function __construct(array $etat) {
        $this->etat = $etat;
    }

    abstract protected function jouerLesPouvoirs(): void;
    abstract protected function ouvrirLeTour(): void;
    abstract protected function completerLesLignes(): void;
    abstract protected function aDesForces(string $cote): bool;
    abstract protected function encaisser(string $id, int $degats): array;
    abstract protected function proteger(string $id): int;
    abstract protected function semblables(string $id): array;
    abstract protected function replier(string $cote): void;
    abstract protected function arreterSansVainqueur(): void;
    abstract protected function etatDuCote(string $cote): array;
    abstract protected function dureeTemoin(): float;
    abstract public function tir(string $id): array;
    abstract public function degatsPrevus(array $tir, string $cible, float $duree): float;
    abstract public function arme(string $type): array;
    abstract public function peutTirer(string $id): bool;
    abstract public function peutSeReplier(string $cote): bool;
    abstract public function veutSeReplier(string $cote): bool;
    abstract public function ciblesVoulues(string $cote, array $cibles): array;
    abstract public function tirGroupe(string $cote): bool;
    abstract public function resultat(): array;
    abstract public function issue(string $cote): string;
    abstract public function nomDeLaReparation(): string;
    abstract public static function visuel(string $type, ?int $idCamp, bool $abime = false): string;
    abstract public static function impact(string $type): string;

    protected static function etatInitial(string $titre, string $gauche, array $camps): array {
        foreach(Combat::ADVERSAIRE as $cote => $adversaire){
            $camps[$cote]['crees'] = 0;
            $camps[$cote]['morts'] = array();
            $camps[$cote]['repli'] = false;
            $camps[$cote]['cible'] = null;
            $camps[$cote]['infliges'] = 0;
        }
        return array(
            'titre' => $titre,
            'gauche' => $gauche,
            'camps' => $camps,
            'combattants' => array(),
            'initial' => array(),
            'tour' => 0,
            'temps' => 0,
            'duree' => 0,
            'premier' => random_int(0, 1) === 0 ? Combat::ATTAQUANT : Combat::DEFENSEUR,
            'file' => array(),
            'coups' => 0,
            'evenements' => 0,
            'arrete' => false,
            'etapes' => array(),
            'notes' => array(),
        );
    }

    protected function demarrer(): void {
        foreach(Combat::ADVERSAIRE as $cote => $adversaire){
            $this->etat['initial'][$cote] = $this->etatDuCote($cote);
        }
        $this->etat['duree'] = $this->premiereDuree();
        if(!$this->estFini()){
            $this->jouerLesPouvoirs();
        }
        if(!$this->estFini()){
            $this->commencerUnTour();
        }
        if($this->estFini()){
            $this->terminer();
        }
    }

    public function exporter(): array {
        return $this->etat;
    }

    // What happened since this battle was read: each event is kept once, by the caller.
    public function evenements(): array {
        return $this->evenements;
    }

    public function camp(string $cote): array {
        return $this->etat['camps'][$cote];
    }

    public function tour(): int {
        return $this->etat['tour'];
    }

    // How many turns were played: an order names the one it answers.
    public function coups(): int {
        return $this->etat['coups'];
    }

    public function nombreDEvenements(): int {
        return $this->etat['evenements'];
    }

    public function duree(): float {
        return $this->etat['duree'];
    }

    public function file(): array {
        return $this->etat['file'];
    }

    public function estFini(): bool {
        return $this->etat['arrete'] || !$this->aDesForces(Combat::ATTAQUANT) || !$this->aDesForces(Combat::DEFENSEUR);
    }

    public function acteur(): string {
        return $this->etat['file'][0];
    }

    public function coteQuiJoue(): string {
        return $this->combattant($this->acteur())['cote'];
    }

    public function combattants(): array {
        return $this->etat['combattants'];
    }

    public function combattant(string $id): array {
        return $this->etat['combattants'][$id];
    }

    // The combatants of a side still in the battle.
    public function presents(string $cote): array {
        $presents = array();
        foreach($this->etat['combattants'] as $id => $combattant){
            if($combattant['cote'] === $cote && $this->estPresent($id)){
                $presents[] = $id;
            }
        }
        return $presents;
    }

    public function estPresent(string $id): bool {
        $combattant = $this->etat['combattants'][$id] ?? null;
        return $combattant !== null && count($combattant['unites']) > 0 && !$combattant['enFuite'];
    }

    // The one enemy a whole fleet aims at, kept until it falls: the one that falls the soonest under all its guns.
    public function cibleCommune(string $cote): string {
        $retenue = $this->etat['camps'][$cote]['cible'];
        if($retenue !== null && $this->estPresent($retenue)){
            return $retenue;
        }
        $tirs = array_map(fn($id) => $this->tir($id), $this->presents($cote));
        $plusCourte = INF;
        foreach($this->presents(Combat::ADVERSAIRE[$cote]) as $cible){
            $duree = $this->dureePourAbattre($tirs, $cible);
            if($retenue === null || !$this->estPresent($retenue) || $duree < $plusCourte){
                $plusCourte = $duree;
                $retenue = $cible;
            }
        }
        $this->etat['camps'][$cote]['cible'] = $retenue;
        return $retenue;
    }

    public function vie(string $id): int {
        return array_sum(array_column($this->combattant($id)['unites'], 'vie'));
    }

    public function bouclier(string $id): int {
        return array_sum(array_column($this->combattant($id)['unites'], 'bouclier'));
    }

    public function resistance(string $id): int {
        return $this->vie($id) + $this->bouclier($id);
    }

    // A repair only gives back what this battle took, and nobody mends more than his own size allows.
    public function reparationPossible(string $id, string $cible): int {
        $perdue = 0;
        foreach($this->combattant($cible)['unites'] as $unite){
            $perdue += $unite['depart'] - $unite['vie'];
        }
        $taille = min($this->combattant($id)['vieMax'], $this->combattant($cible)['vieMax']);
        return min($perdue, intdiv($taille * self::REPARATION_POURCENT, self::PERCENT));
    }

    // Null when the order can be played.
    public function refus(string $ordre, ?string $cible): ?string {
        if(!isset(self::ORDRES[$ordre])){
            return 'Ordre inconnu.';
        }
        $id = $this->acteur();
        $cote = $this->coteQuiJoue();
        if($this->combattant($id)['energie'] < self::ORDRES[$ordre]['cout']){
            return 'Énergie insuffisante.';
        }
        if($ordre === self::RETRAITE){
            return $this->peutSeReplier($cote) ? null : 'Retraite impossible.';
        }
        if($ordre === self::REPARATION){
            $legale = $cible !== null && $this->estPresent($cible) && $this->combattant($cible)['cote'] === $cote;
            if(!$legale){
                return 'Cible impossible.';
            }
            return $this->reparationPossible($id, $cible) > 0 ? null : 'Rien à '.mb_strtolower($this->nomDeLaReparation()).'.';
        }
        if($ordre === self::DEFENSE){
            return null;
        }
        if(!$this->peutTirer($id)){
            return 'Armes bloquées.';
        }
        if($ordre === self::SPECIAL && $this->arme($this->combattant($id)['type'])['zone']){
            return null;
        }
        $legale = $cible !== null && $this->estPresent($cible) && $this->combattant($cible)['cote'] !== $cote;
        return $legale ? null : 'Cible impossible.';
    }

    // The orders of the one whose turn it is, with the targets each of them accepts.
    public function ordresPossibles(): array {
        $id = $this->acteur();
        $arme = $this->arme($this->combattant($id)['type']);
        $ordres = array();
        foreach(self::ORDRES as $ordre => $infos){
            $deZone = $ordre === self::SPECIAL && $arme['zone'];
            $viseUneCible = !$deZone && in_array($ordre, self::ORDRES_AVEC_CIBLE, true);
            $cibles = array();
            if($viseUneCible){
                $cibles = array_values(array_filter(array_keys($this->combattants()), fn(string $cible): bool => $this->refus($ordre, $cible) === null));
            }
            $ordres[] = array(
                'cle' => $ordre,
                'nom' => $this->nomDeLOrdre($ordre, $arme),
                'cout' => $infos['cout'],
                'cibles' => $viseUneCible ? $cibles : null,
                'possible' => $viseUneCible ? count($cibles) > 0 : $this->refus($ordre, null) === null,
            );
        }
        return $ordres;
    }

    private function nomDeLOrdre(string $ordre, array $arme): string {
        return match($ordre){
            self::SPECIAL => $arme['nom'],
            self::REPARATION => $this->nomDeLaReparation(),
            self::ATTENTE => 'Attente',
            default => self::ORDRES[$ordre]['nom'],
        };
    }

    // What the page draws of each combatant.
    public function vueDesCombattants(): array {
        $vue = array();
        foreach($this->combattants() as $id => $combattant){
            $idCamp = $this->camp($combattant['cote'])['id_camp'];
            $vue[] = array(
                'id' => $id,
                'cote' => $combattant['cote'],
                'nom' => $combattant['nom'],
                'taille' => $this->taille($combattant),
                'nombre' => count($combattant['unites']),
                'vie' => $this->vie($id),
                'vieMax' => $combattant['vieMax'],
                'bouclier' => $this->bouclier($id),
                'bouclierMax' => $combattant['bouclierMax'],
                'energie' => $combattant['energie'],
                'energieMax' => $combattant['energieMax'],
                'garde' => $combattant['garde'],
                'present' => $this->estPresent($id),
                'visuel' => static::visuel($combattant['type'], $idCamp),
                'visuelAbime' => static::visuel($combattant['type'], $idCamp, true),
                'impact' => static::impact($combattant['type']),
            );
        }
        return $vue;
    }

    public function jouer(string $ordre, ?string $cible): void {
        $id = $this->acteur();
        $arme = $this->arme($this->combattant($id)['type']);
        $coups = array();
        if($ordre === self::ATTAQUE){
            $coups = $this->tirer($id, $cible, self::PERCENT);
        }
        elseif($ordre === self::SPECIAL){
            $coups = $arme['zone'] ? $this->tirerSurTous($id) : $this->tirer($id, $cible, self::SPECIAL_POURCENT);
        }
        elseif($ordre === self::DEFENSE){
            $this->etat['combattants'][$id]['garde'] = true;
            $coups = array($this->coup($id, array('rendu' => $this->proteger($id))));
        }
        elseif($ordre === self::REPARATION){
            $coups = array($this->reparer($id, $cible));
        }
        elseif($ordre === self::RETRAITE){
            $this->replier($this->coteQuiJoue());
        }
        $this->etat['combattants'][$id]['energie'] -= self::ORDRES[$ordre]['cout'] ?? 0;
        $this->etat['camps'][$this->coteQuiJoue()]['infliges'] += array_sum(array_column($coups, 'coque'));
        $this->noterEvenement(self::EVENEMENT_ORDRE, array(
            'acteur' => $id,
            'ordre' => $ordre,
            'nom' => $this->nomDeLOrdre($ordre, $arme),
            'son' => $arme['sons'][$ordre] ?? null,
            'energie' => $this->combattant($id)['energie'],
            'coups' => $coups,
            'batiment' => in_array(true, array_column($coups, 'manque'), true) ? $this->perdreLeTir() : null,
        ));
        $this->passerAuSuivant();
    }

    public function jouerParIa(): void {
        $choix = Tactique::choisir($this);
        $this->jouer($choix['ordre'], $choix['cible']);
    }

    // What an order would take off its targets, luck aside.
    public function effetPrevu(string $ordre, array $tir, ?string $cible): float {
        if($ordre === self::ATTAQUE){
            return min($this->resistance($cible), $this->degatsAttendus($tir, $cible));
        }
        $arme = $this->arme($this->combattant($this->acteur())['type']);
        if(!$arme['zone']){
            return min($this->resistance($cible), $this->renforcer($cible, $this->degatsAttendus($tir, $cible), self::SPECIAL_POURCENT));
        }
        // Spread over a whole fleet, what the shields stop comes back before the next shot.
        $effet = 0;
        $cibles = $this->presents(Combat::ADVERSAIRE[$this->coteQuiJoue()]);
        foreach($cibles as $touchee){
            $degats = $this->degatsAttendus($tir, $touchee) * self::SPECIAL_DE_ZONE_POURCENT / self::PERCENT / count($cibles);
            $effet += min($this->vie($touchee), max(0, $degats - $this->bouclierDuTour($touchee)));
        }
        return $effet;
    }

    // What one shot takes off a target in this round, its guard included, luck aside.
    public function degatsAttendus(array $tir, string $cible): float {
        return $this->surLaGarde($cible, $this->degatsPrevus($tir, $cible, $this->duree()));
    }

    // The bonus of a special weapon only counts past the shield, as torpedoes do.
    private function renforcer(string $cible, float $degats, int $pourcent): float {
        $bouclier = $this->bouclierDuTour($cible);
        return $degats <= $bouclier ? $degats : $bouclier + ($degats - $bouclier) * $pourcent / self::PERCENT;
    }

    private function surLaGarde(string $cible, float $degats): float {
        return $this->combattant($cible)['garde'] ? $degats * self::GARDE_POURCENT / self::PERCENT : $degats;
    }

    // What the first target cannot take goes to the others of its kind, the closest to their end first.
    private function tirer(string $id, string $cible, int $pourcent): array {
        $tir = $this->tir($id);
        $chance = $this->chance($id);
        $coups = array();
        $reste = self::PERCENT;
        foreach(array_merge(array($cible), $this->semblables($cible)) as $touchee){
            $degats = (int) round($this->renforcer($touchee, $this->degatsTires($tir, $touchee, $chance, $reste), $pourcent));
            if($touchee !== $cible && $degats === 0){
                break;
            }
            $coup = $this->encaisser($touchee, $degats);
            $coups[] = $this->coup($touchee, $coup + $chance);
            if($coup['reste'] === 0){
                break;
            }
            $reste = $reste * $coup['reste'] / $degats;
        }
        return $coups;
    }

    private function tirerSurTous(string $id): array {
        $tir = $this->tir($id);
        $chance = $this->chance($id);
        $coups = array();
        $cibles = $this->presents(Combat::ADVERSAIRE[$this->combattant($id)['cote']]);
        foreach($cibles as $cible){
            $degats = $this->degatsTires($tir, $cible, $chance, self::SPECIAL_DE_ZONE_POURCENT / count($cibles));
            $coups[] = $this->coup($cible, $this->encaisser($cible, $degats) + $chance);
        }
        return $coups;
    }

    // One draw for the whole shot.
    private function chance(string $id): array {
        $manque = $this->manque($id);
        return array(
            'manque' => $manque,
            'critique' => !$manque && random_int(1, self::PERCENT) <= self::CHANCE_DE_CRITIQUE_POURCENT,
            'alea' => random_int(self::PERCENT - Combat::ALEA_POURCENT, self::PERCENT + Combat::ALEA_POURCENT),
        );
    }

    protected function manque(string $id): bool {
        return false;
    }

    // The buildings around the battle: none in space.
    public function batiments(): array {
        return array();
    }

    // What the battle is fought in, among Bataille::ZONES: nothing on the ground.
    public function zone(): ?string {
        return null;
    }

    // The building a missed shot ends on, if any.
    protected function perdreLeTir(): ?array {
        return null;
    }

    // What the shields of a combatant give back each second, then all they can stop in this round.
    protected function recharge(string $id): float {
        return 0;
    }

    protected function bouclierDuTour(string $id): int {
        return $this->bouclier($id);
    }

    protected function tempsEcoule(): bool {
        return false;
    }

    protected function remettreEnService(string $id): void {
    }

    protected function conclure(): void {
    }

    private function degatsTires(array $tir, string $cible, array $chance, float $pourcent): int {
        if($chance['manque']){
            return 0;
        }
        $degats = $this->degatsPrevus($tir, $cible, $this->duree()) * $pourcent / self::PERCENT * $chance['alea'] / self::PERCENT;
        if($chance['critique']){
            $degats = $degats * self::CRITIQUE_POURCENT / self::PERCENT;
        }
        return (int) round($this->surLaGarde($cible, $degats));
    }

    private function reparer(string $id, string $cible): array {
        $soin = $this->reparationPossible($id, $cible);
        $reste = $soin;
        foreach($this->combattant($cible)['unites'] as $rang => $unite){
            $part = min($reste, $unite['depart'] - $unite['vie']);
            $this->etat['combattants'][$cible]['unites'][$rang]['vie'] += $part;
            $reste -= $part;
        }
        $this->remettreEnService($cible);
        return $this->coup($cible, array('soin' => $soin));
    }

    // The full shape of a hit, whatever the order: the page reads the same fields every time.
    protected function coup(string $cible, array $valeurs): array {
        return array(
            'cible' => $cible,
            'critique' => $valeurs['critique'] ?? false,
            'manque' => $valeurs['manque'] ?? false,
            'bouclier' => $valeurs['bouclier'] ?? 0,
            'coque' => $valeurs['coque'] ?? 0,
            'pertes' => $valeurs['pertes'] ?? 0,
            'pannes' => $valeurs['pannes'] ?? array(),
            'rendu' => $valeurs['rendu'] ?? 0,
            'soin' => $valeurs['soin'] ?? 0,
            'detruit' => count($this->combattant($cible)['unites']) === 0,
            'vie' => $this->vie($cible),
            'bouclierRestant' => $this->bouclier($cible),
            'nombre' => count($this->combattant($cible)['unites']),
        );
    }

    protected function noterEvenement(string $genre, array $contenu): void {
        $this->etat['evenements']++;
        $this->evenements[] = array('numero' => $this->etat['evenements'], 'tour' => $this->etat['tour'], 'genre' => $genre) + $contenu;
    }

    // What the place, a hero or the planet does by itself.
    protected function noterEffet(string $genre, string $cle, string $nom, ?string $cote, array $coups): void {
        $this->noterEvenement($genre, array('cle' => $cle, 'nom' => $nom, 'cote' => $cote, 'coups' => $coups));
        $this->etat['notes'][] = $nom;
    }

    private function passerAuSuivant(): void {
        $this->etat['coups']++;
        array_shift($this->etat['file']);
        $this->completerLesLignes();
        $this->etat['file'] = array_values(array_filter($this->etat['file'], fn($id) => $this->estPresent($id)));
        if(!$this->estFini() && count($this->etat['file']) === 0){
            $this->finirLeTour();
            $this->commencerUnTour();
        }
        elseif(!$this->estFini()){
            $this->reposer($this->acteur());
        }
        if($this->estFini()){
            $this->terminer();
        }
    }

    protected function finirLeTour(): void {
        $this->etat['temps'] += $this->etat['duree'];
        $this->etat['duree'] = $this->etat['duree'] * (self::PERCENT + self::ALLONGEMENT_POURCENT) / self::PERCENT;
        $this->etat['premier'] = Combat::ADVERSAIRE[$this->etat['premier']];
        $this->noterEtape('Tour '.$this->etat['tour']);
    }

    private function commencerUnTour(): void {
        if($this->etat['tour'] === self::TOURS_MAXIMUM || $this->tempsEcoule()){
            $this->arreterSansVainqueur();
            return;
        }
        $this->etat['tour']++;
        $this->ouvrirLeTour();
        if(!$this->estFini()){
            $this->etat['file'] = $this->ordreDeJeu();
            $this->reposer($this->acteur());
        }
    }

    // By speed; at the same speed the sides take turns, and the first one changes every round.
    public function ordreDeJeu(): array {
        $rangs = array();
        foreach(Combat::ADVERSAIRE as $cote => $adversaire){
            $dejaVus = array();
            foreach($this->presents($cote) as $id){
                $vitesse = $this->combattant($id)['vitesse'];
                $dejaVus[$vitesse] = ($dejaVus[$vitesse] ?? 0) + 1;
                $rangs[$id] = array(-$vitesse, $dejaVus[$vitesse], $cote === $this->etat['premier'] ? 0 : 1);
            }
        }
        asort($rangs);
        return array_keys($rangs);
    }

    // The combatant gets some energy back and lowers its guard when its turn comes.
    protected function reposer(string $id): void {
        $combattant = $this->combattant($id);
        $this->etat['combattants'][$id]['garde'] = false;
        if($this->etat['tour'] > 1){
            $this->etat['combattants'][$id]['energie'] = min($combattant['energieMax'], $combattant['energie'] + self::ENERGIE_PAR_TOUR);
        }
    }

    private function terminer(): void {
        $this->etat['file'] = array();
        $this->conclure();
        $this->noterEtape('Fin du combat');
        $this->noterEvenement(self::EVENEMENT_FIN, array());
    }

    protected function noterEtape(string $phase): void {
        $etat = array();
        $pertes = array();
        foreach(Combat::ADVERSAIRE as $cote => $adversaire){
            $etat[$cote] = $this->etatDuCote($cote);
            $pertes[$cote] = $this->etat['camps'][$cote]['pertes'];
        }
        $this->etat['etapes'][] = array('phase' => $phase, 'texte' => $phase, 'notes' => $this->etat['notes'], 'valeurs' => array(), 'etat' => $etat, 'pertes' => $pertes);
        $this->etat['notes'] = array();
    }

    // Long battles are told in a few steps, each one carrying what happened since the step before.
    protected function etapesDuRapport(): array {
        $parEtape = (int) ceil(count($this->etat['etapes']) / self::ETAPES_MONTREES);
        $etapes = array();
        $notes = array();
        foreach($this->etat['etapes'] as $rang => $etape){
            $notes = array_merge($notes, $etape['notes']);
            $estLaDerniere = $rang === count($this->etat['etapes']) - 1;
            if($estLaDerniere || ($rang + 1) % $parEtape === 0){
                $etape['notes'] = $notes;
                $etapes[] = $etape;
                $notes = array();
            }
        }
        return $etapes;
    }

    // The time the quicker side would need to destroy the other sets the pace of the battle.
    private function premiereDuree(): float {
        $duree = min($this->dureePourDetruire(Combat::ATTAQUANT, Combat::DEFENSEUR), $this->dureePourDetruire(Combat::DEFENSEUR, Combat::ATTAQUANT));
        if(is_infinite($duree)){
            $duree = $this->dureeTemoin();
        }
        return $duree * self::PREMIER_TOUR_POURCENT / self::PERCENT;
    }

    private function dureePourDetruire(string $cote, string $adversaire): float {
        $tirs = array_map(fn($id) => $this->tir($id), $this->presents($cote));
        $duree = 0;
        foreach($this->presents($adversaire) as $cible){
            $duree += $this->dureePourAbattre($tirs, $cible);
        }
        return $duree;
    }

    // Infinite when none of these guns can hurt it.
    protected function dureePourAbattre(array $tirs, string $cible): float {
        $degats = 0;
        foreach($tirs as $tir){
            $degats += $this->degatsPrevus($tir, $cible, $this->dureeTemoin());
        }
        $utiles = $degats / $this->dureeTemoin() - $this->recharge($cible);
        return $utiles > 0 ? $this->resistance($cible) / $utiles : INF;
    }

    // Same type, same group: a few of them whatever the number of units, so that a turn stays readable.
    protected function ajouterEnGroupes(string $cote, string $type, array $unites): array {
        $taille = max(self::TAILLE_DE_GROUPE, (int) ceil(count($unites) / self::GROUPES_PAR_TYPE));
        $ids = array();
        foreach(array_chunk($unites, $taille) as $groupe){
            $ids[] = $this->ajouter($cote, $type, $groupe);
        }
        return $ids;
    }

    // A repair never goes past the life a unit had when it joined the battle.
    protected static function pretes(array $unites): array {
        foreach($unites as $rang => $unite){
            $unites[$rang]['depart'] = $unite['vie'];
        }
        return $unites;
    }

    protected function ajouter(string $cote, string $type, array $unites): string {
        $this->etat['camps'][$cote]['crees']++;
        $id = self::PREFIXES[$cote].$this->etat['camps'][$cote]['crees'];
        $unites = self::pretes($unites);
        $this->etat['combattants'][$id] = array(
            'cote' => $cote,
            'type' => $type,
            'nom' => $this->nomDuCombattant($type, $unites),
            'nombre' => count($unites),
            'unites' => $unites,
            'vieMax' => array_sum(array_column($unites, 'maximum')),
            'bouclierMax' => array_sum(array_column($unites, 'bouclierMax')),
            'vitesse' => $this->vitesse($type, $unites),
            'energie' => $this->energieMax($type),
            'energieMax' => $this->energieMax($type),
            'garde' => false,
            'bloque' => false,
            'enFuite' => false,
        );
        return $id;
    }

    abstract protected function nomDuCombattant(string $type, array $unites): string;
    abstract protected function vitesse(string $type, array $unites): int;
    abstract protected function energieMax(string $type): int;
    abstract protected function taille(array $combattant): float;

}
