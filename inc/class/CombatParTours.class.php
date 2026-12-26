<?php

// A turn-based battle: the quickest plays first, an order is an action and a target. Each place adds its own rules.
abstract class CombatParTours {

    const PERCENT = 100;
    const ATTAQUE = 'attaque';
    const SPECIAL = 'special';
    // The whole line fires at once, when the shots given and taken have filled its gauge.
    const ASSAUT = 'assaut';
    const REPARATION = 'reparation';
    const SOIN = 'soin';
    const RELEVE = 'releve';
    const RETRAITE = 'retraite';
    // Plays nothing: the harmless fleet of the tutorial, or a unit held fast.
    const ATTENTE = 'attente';
    const ORDRES = array(self::ATTAQUE, self::SPECIAL, self::ASSAUT, self::REPARATION, self::RELEVE, self::RETRAITE);
    // The special weapon has the name of what it fires.
    const NOMS_DES_ORDRES = array(
        self::ATTAQUE => 'Attaque',
        self::ASSAUT => 'Assaut',
        self::REPARATION => 'Réparer',
        self::SOIN => 'Soigner',
        self::RELEVE => 'Relève',
        self::RETRAITE => 'Retraite',
        self::ATTENTE => 'Attente',
    );
    const ORDRES_AVEC_CIBLE = array(self::ATTAQUE, self::SPECIAL, self::REPARATION);
    const TIRS = array(self::ATTAQUE, self::SPECIAL, self::ASSAUT);
    // What a hit throws out of a unit, by the name of its picture.
    const IMPACT_COQUE = 'coque';
    const IMPACT_BLESSURE = 'blessure';
    const IMPACT_ECLATS = 'eclats';
    const REPARATIONS_EN_GROUPE = 1;
    const REPARATIONS = 2;
    // The most one shot takes off a target: it always has the time to answer.
    const COUP_MAXIMUM_POURCENT = 65;
    const CRITIQUE_POURCENT = 160;
    const CHANCE_DE_CRITIQUE_POURCENT = 10;
    const REPARATION_POURCENT = 35;
    const ASSAUT_POURCENT = 120;
    const TEXTE_ASSAUT = 'Tir groupé';
    // How many rounds of fire fill the gauge, however many units there are.
    const TOURS_POUR_UN_ASSAUT = 3;
    // Since the last wave came in.
    const TOURS_MAXIMUM = 30;
    // The first round is worth this share of the time a side needs to destroy the other, each next one lasts longer: a battle always ends.
    const PREMIER_TOUR_POURCENT = 10;
    // The least a later round is worth, against those still standing: no shield holds more than a few rounds.
    const TOUR_MINIMUM_POURCENT = 18;
    // The same after the arrival of a wave: longer, so that three waves do not take three times as many rounds.
    const TOUR_DE_RELEVE_POURCENT = 30;
    const ALLONGEMENT_POURCENT = 25;
    // The units of one type share themselves between a few groups, never smaller than this.
    const GROUPES_PAR_TYPE = 5;
    const TAILLE_DE_GROUPE = 6;
    // What a player can read and order on each side: the others wait for their wave.
    const CASES_PAR_VAGUE = 8;
    const VAGUES_MAXIMUM = 3;
    const ETAPES_MONTREES = 12;
    const PREFIXES = array(Combat::ATTAQUANT => 'a', Combat::DEFENSEUR => 'd');
    const EVENEMENT_ORDRE = 'ordre';
    const EVENEMENT_POUVOIR = 'pouvoir';
    const EVENEMENT_LIEU = 'lieu';
    const EVENEMENT_RENFORT = 'renfort';
    const EVENEMENT_FIN = 'fin';
    const EFFET_VAGUE = 'vague';
    const EFFET_RELEVE = 'releve';

    // After a round lost, this many rounds go by before the same combatant can be struck again.
    const TOURS_DE_REPIT = 2;

    protected array $etat;
    private array $evenements = array();

    // The state is a plain array: what a page has left is taken up again by the next one.
    public function __construct(array $etat) {
        // A battle opened before the waves: those who wait form a last one.
        $etat += array('releve' => 0);
        foreach($etat['camps'] as $cote => $camp){
            if(!isset($camp['vague'])){
                $attente = $camp['reserves'] ?? array();
                $etat['camps'][$cote]['vague'] = 1;
                $etat['camps'][$cote]['appels'] = 0;
                $etat['camps'][$cote]['reserves'] = count($attente) > 0 ? array($attente) : array();
            }
        }
        $this->etat = $etat;
        $this->armerLesAnciens();
    }

    // A battle opened before the ammunition was counted goes on with a full load, one opened before the relief with everybody on the line.
    private function armerLesAnciens(): void {
        foreach($this->etat['combattants'] as $id => $combattant){
            $this->etat['combattants'][$id] += array('entree' => 0);
            if(isset($combattant['reparations'])){
                continue;
            }
            $this->etat['combattants'][$id]['reparations'] = $this->reparationsMax($combattant['type']);
            foreach($combattant['unites'] as $rang => $unite){
                $this->etat['combattants'][$id]['unites'][$rang]['munitions'] = static::munitionsMax($unite['type']);
            }
        }
        foreach($this->etat['camps'] as $cote => $camp){
            foreach($camp['reserves'] as $vague => $unites){
                foreach($unites as $rang => $unite){
                    $this->etat['camps'][$cote]['reserves'][$vague][$rang]['munitions'] ??= static::munitionsMax($unite['type']);
                }
            }
        }
    }

    abstract protected function jouerLesPouvoirs(): void;
    abstract protected function ouvrirLeTour(): void;
    abstract protected function encaisser(string $id, int $degats, bool $perce = false): array;
    abstract protected function ciblesDeLIem(string $cote): array;
    abstract protected function subirLIem(string $id): array;
    abstract protected function semblables(string $id): array;
    abstract protected function replier(string $cote): void;
    abstract protected function arreterSansVainqueur(): void;
    abstract protected function etatDuCote(string $cote): array;
    abstract protected function dureeTemoin(): float;
    abstract public function tir(string $id): array;
    abstract public function degatsPrevus(array $tir, string $cible, float $duree, bool $perce = false): float;
    abstract public function arme(string $type): array;
    abstract public function peutTirer(string $id): bool;
    abstract protected function estMobile(string $type): bool;
    abstract public function peutSeReplier(string $cote): bool;
    abstract public function veutSeReplier(string $cote): bool;
    abstract public function ciblesVoulues(string $cote, array $cibles): array;
    abstract public function tirGroupe(string $cote): bool;
    abstract public function resultat(): array;
    abstract public function issue(string $cote): string;
    abstract protected function gesteDeRemiseEnEtat(array $cibles): string;
    abstract public static function visuel(string $type, ?int $idCamp, bool $abime = false): string;
    abstract public static function impact(string $type): string;

    protected static function etatInitial(string $titre, string $gauche, array $camps): array {
        foreach(Combat::ADVERSAIRE as $cote => $adversaire){
            $camps[$cote]['crees'] = 0;
            $camps[$cote]['morts'] = array();
            $camps[$cote]['repli'] = false;
            $camps[$cote]['cible'] = null;
            $camps[$cote]['infliges'] = 0;
            $camps[$cote]['elan'] = 0;
            $camps[$cote]['vague'] = 0;
            $camps[$cote]['reserves'] = array();
        }
        return array(
            'titre' => $titre,
            'gauche' => $gauche,
            'camps' => $camps,
            'combattants' => array(),
            'initial' => array(),
            'tour' => 0,
            'releve' => 0,
            'temps' => 0,
            'duree' => 0,
            'premier' => self::tirerLePremier(),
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
        $this->etat['duree'] = $this->partDuCombat(self::PREMIER_TOUR_POURCENT);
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

    private static function tirerLePremier(): string {
        return random_int(0, 1) === 0 ? Combat::ATTAQUANT : Combat::DEFENSEUR;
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

    // The waves still to come, each one a list of units.
    protected function reserves(string $cote): array {
        return $this->etat['camps'][$cote]['reserves'];
    }

    protected function aDesForces(string $cote): bool {
        return count($this->presents($cote)) + count($this->reserves($cote)) > 0;
    }

    // Every unit of a side still alive, those waiting for their wave included.
    protected function survivants(string $cote, bool $avecLesFuyards): array {
        $survivants = array_merge(...$this->reserves($cote));
        foreach($this->combattants() as $combattant){
            if($combattant['cote'] === $cote && ($avecLesFuyards || !$combattant['enFuite'])){
                $survivants = array_merge($survivants, $combattant['unites']);
            }
        }
        return $survivants;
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

    // How many shots a combatant has left: as many as the best supplied of its units.
    public function munitions(string $id): int {
        return max(array(0, ...array_column($this->combattant($id)['unites'], 'munitions')));
    }

    // How many times an order can still be played, null when nothing limits it.
    private function reste(string $id, string $ordre): ?int {
        return match($ordre){
            self::SPECIAL => $this->munitions($id),
            self::REPARATION => $this->combattant($id)['reparations'],
            default => null,
        };
    }

    // Null when the order can be played.
    public function refus(string $ordre, ?string $cible): ?string {
        if(!in_array($ordre, self::ORDRES, true)){
            return 'Ordre inconnu.';
        }
        $id = $this->acteur();
        $cote = $this->coteQuiJoue();
        if($this->reste($id, $ordre) === 0){
            return $ordre === self::SPECIAL ? 'Plus de munitions.' : 'Plus de quoi réparer.';
        }
        if($ordre === self::RETRAITE){
            return $this->peutSeReplier($cote) ? null : 'Retraite impossible.';
        }
        if($ordre === self::RELEVE){
            return $this->peutEtreReleve($id) ? null : 'Relève impossible.';
        }
        if($ordre === self::ASSAUT){
            $pret = $this->camp($cote)['elan'] === self::PERCENT && count($this->tireurs($cote)) > 0;
            return $pret ? null : 'Assaut impossible.';
        }
        if($ordre === self::REPARATION){
            $legale = $cible !== null && $this->estPresent($cible) && $this->combattant($cible)['cote'] === $cote;
            if(!$legale){
                return 'Cible impossible.';
            }
            return $this->reparationPossible($id, $cible) > 0 ? null : 'Rien à '.mb_strtolower(self::NOMS_DES_ORDRES[$this->gesteDeRemiseEnEtat(array($cible))]).'.';
        }
        if(!$this->peutTirer($id)){
            return 'Armes bloquées.';
        }
        if($ordre === self::SPECIAL && ArmeSpeciale::toucheLaLigne($this->arme($this->combattant($id)['type']))){
            return count($this->ciblesDeLaLigne($id)) > 0 ? null : 'Aucune cible.';
        }
        $legale = $cible !== null && $this->estPresent($cible) && $this->combattant($cible)['cote'] !== $cote;
        return $legale ? null : 'Cible impossible.';
    }

    // The orders of the one whose turn it is, with the targets each of them accepts.
    public function ordresPossibles(): array {
        $id = $this->acteur();
        $type = $this->combattant($id)['type'];
        $arme = $this->arme($type);
        $ordres = array();
        foreach(self::ORDRES as $ordre){
            if($ordre === self::SPECIAL && static::munitionsMax($type) === 0){
                continue;
            }
            $deLigne = $ordre === self::SPECIAL && ArmeSpeciale::toucheLaLigne($arme);
            $viseUneCible = !$deLigne && in_array($ordre, self::ORDRES_AVEC_CIBLE, true);
            $cibles = array();
            if($viseUneCible){
                $cibles = array_values(array_filter(array_keys($this->combattants()), fn(string $cible): bool => $this->refus($ordre, $cible) === null));
            }
            $geste = $ordre;
            if($ordre === self::REPARATION){
                $geste = $this->gesteDeRemiseEnEtat($cibles === array() ? array($id) : $cibles);
            }
            $ordres[] = array(
                'cle' => $ordre,
                'icone' => $ordre === self::SPECIAL ? $arme['effet'] : $geste,
                'nom' => $this->nomDeLOrdre($geste, $arme),
                'effet' => $this->effetDeLOrdre($ordre, $arme),
                'reste' => $this->reste($id, $ordre),
                'jauge' => $ordre === self::ASSAUT ? $this->camp($this->coteQuiJoue())['elan'] : null,
                'cibles' => $viseUneCible ? $cibles : null,
                'possible' => $viseUneCible ? count($cibles) > 0 : $this->refus($ordre, null) === null,
            );
        }
        return $ordres;
    }

    // A unit held fast, with nothing to mend and nobody to relieve it, has no order to give.
    public function peutAgir(): bool {
        foreach($this->ordresPossibles() as $ordre){
            if($ordre['possible'] && $ordre['cle'] !== self::RETRAITE){
                return true;
            }
        }
        return false;
    }

    private function effetDeLOrdre(string $ordre, array $arme): ?string {
        return match($ordre){
            self::SPECIAL => $arme['texte'],
            self::ASSAUT => self::TEXTE_ASSAUT,
            default => null,
        };
    }

    private function nomDeLOrdre(string $geste, array $arme): string {
        return $geste === self::SPECIAL ? $arme['nom'] : self::NOMS_DES_ORDRES[$geste];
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
                'munitions' => $this->munitions($id),
                'sonne' => $this->estSonne($id),
                'arrete' => $combattant['tourPerdu'] === $this->etat['tour'],
                'present' => $this->estPresent($id),
                'visuel' => static::visuel($combattant['type'], $idCamp),
                'visuelAbime' => static::visuel($combattant['type'], $idCamp, true),
                'impact' => static::impact($combattant['type']),
            );
        }
        return $vue;
    }

    // The two sides, as the windows before and after the battle show them.
    public function vueDesForces(): array {
        $vue = array('gauche' => $this->etat['gauche'], 'camps' => array(), 'initial' => $this->etat['initial'], 'noms' => array());
        foreach(Combat::ADVERSAIRE as $cote => $adversaire){
            $camp = $this->camp($cote);
            $visuels = array();
            $visuelsAbimes = array();
            foreach($this->typesEngages($cote) as $type){
                $visuels[$type] = static::visuel($type, $camp['id_camp']);
                $visuelsAbimes[$type] = static::visuel($type, $camp['id_camp'], true);
                $vue['noms'][$type] = $this->nomDuType($type);
            }
            $vue['camps'][$cote] = array('nom' => $camp['nom'], 'id_camp' => $camp['id_camp'], 'visuels' => $visuels, 'visuelsAbimes' => $visuelsAbimes, 'heros' => $camp['heros']);
        }
        return $vue;
    }

    protected function vueDuRapport(): array {
        $issues = array();
        foreach(Combat::ADVERSAIRE as $cote => $adversaire){
            $issues[$cote] = $this->issue($cote);
        }
        return $this->vueDesForces() + array('issue' => $issues);
    }

    // Those who never left the reserve included.
    private function typesEngages(string $cote): array {
        $combattants = array_filter($this->combattants(), fn($combattant) => $combattant['cote'] === $cote);
        return array_unique(array_merge(array_column($combattants, 'type'), array_column($this->survivants($cote, true), 'type')));
    }

    public function titre(): string {
        return $this->etat['titre'];
    }

    // What the page shows of the waves of a side: the one that fights, and who waits behind it.
    public function vueDeLaVague(string $cote): array {
        $idCamp = $this->camp($cote)['id_camp'];
        $attente = array();
        foreach(array_merge(...$this->reserves($cote)) as $unite){
            $type = $unite['type'];
            if(!isset($attente[$type])){
                $attente[$type] = array('nom' => $this->nomDuType($type), 'nombre' => 0, 'visuel' => static::visuel($type, $idCamp));
            }
            $attente[$type]['nombre']++;
        }
        $numero = $this->camp($cote)['vague'];
        return array('numero' => $numero, 'total' => $numero + count($this->reserves($cote)), 'attente' => array_values($attente));
    }

    public function jouer(string $ordre, ?string $cible): void {
        $id = $this->acteur();
        $arme = $this->arme($this->combattant($id)['type']);
        $coups = array();
        $releves = array();
        if($ordre === self::ATTAQUE){
            $coups = $this->tirer($id, $cible, self::PERCENT, false);
        }
        elseif($ordre === self::SPECIAL){
            $coups = $this->tirerLeSpecial($id, $cible, $arme);
            $this->depenserUneMunition($id);
        }
        elseif($ordre === self::ASSAUT){
            $coups = $this->donnerLAssaut($this->coteQuiJoue());
        }
        elseif($ordre === self::REPARATION){
            $coups = array($this->reparer($id, $cible));
            $this->etat['combattants'][$id]['reparations']--;
        }
        elseif($ordre === self::RELEVE){
            $releves = $this->memeType($id);
        }
        elseif($ordre === self::RETRAITE){
            $this->replier($this->coteQuiJoue());
        }
        $this->etat['camps'][$this->coteQuiJoue()]['infliges'] += array_sum(array_column($coups, 'coque'));
        $this->monterLElan($ordre);
        $this->noterEvenement(self::EVENEMENT_ORDRE, array(
            'acteur' => $id,
            'ordre' => $ordre,
            'nom' => $this->nomDeLOrdre($ordre, $arme),
            'effet' => $ordre === self::SPECIAL ? $arme['effet'] : null,
            'son' => $arme['sons'][$ordre === self::ASSAUT ? self::ATTAQUE : $ordre] ?? null,
            'munitions' => $this->munitions($id),
            'coups' => $coups,
            'releves' => array_map(fn($releve) => $this->coup($releve, array()), $releves),
            'batiment' => in_array(true, array_column($coups, 'manque'), true) ? $this->perdreLeTir() : null,
        ));
        if(count($releves) > 0){
            $this->faireLaReleve($releves);
        }
        $this->passerAuSuivant();
    }

    private function tireurs(string $cote): array {
        return array_values(array_filter($this->presents($cote), fn($id) => $this->peutTirer($id)));
    }

    // Each one fires at the target that suits it best among those still standing.
    private function donnerLAssaut(string $cote): array {
        $coups = array();
        foreach($this->tireurs($cote) as $tireur){
            if(count($this->presents(Combat::ADVERSAIRE[$cote])) === 0){
                break;
            }
            $cible = Tactique::cible($this, $cote, $this->tir($tireur));
            foreach($this->tirer($tireur, $cible, self::ASSAUT_POURCENT, false) as $coup){
                $coups[] = $coup + array('tireur' => $tireur);
            }
        }
        return $coups;
    }

    // Both sides warm up with every shot, whoever fires it.
    private function monterLElan(string $ordre): void {
        if(!in_array($ordre, self::TIRS, true)){
            return;
        }
        $presents = 0;
        foreach(Combat::ADVERSAIRE as $cote => $adversaire){
            $presents += count($this->presents($cote));
        }
        $gain = (int) ceil(self::PERCENT / ($presents * self::TOURS_POUR_UN_ASSAUT));
        foreach(Combat::ADVERSAIRE as $cote => $adversaire){
            $this->etat['camps'][$cote]['elan'] = min(self::PERCENT, $this->camp($cote)['elan'] + $gain);
        }
        if($ordre === self::ASSAUT){
            $this->etat['camps'][$this->coteQuiJoue()]['elan'] = 0;
        }
    }

    // The combatants of the same side and type: they leave the line together or not at all.
    private function memeType(string $id): array {
        $combattant = $this->combattant($id);
        return array_values(array_filter($this->presents($combattant['cote']), fn($autre) => $this->combattant($autre)['type'] === $combattant['type']));
    }

    // Those who have just come in stay for the round, or two types could take turns for ever.
    private function peutEtreReleve(string $id): bool {
        if(!$this->estMobile($this->combattant($id)['type']) || $this->prochaineReleve() === null){
            return false;
        }
        foreach($this->memeType($id) as $semblable){
            if($this->estRetenu($semblable) || $this->combattant($semblable)['entree'] === $this->etat['tour']){
                return false;
            }
        }
        return true;
    }

    protected function estRetenu(string $id): bool {
        return $this->combattant($id)['bloque'];
    }

    // The first type in the waiting line that can take the place of the one whose turn it is, and the wave it waits in.
    private function prochaineReleve(): ?array {
        $type = $this->combattant($this->acteur())['type'];
        foreach($this->reserves($this->coteQuiJoue()) as $vague => $unites){
            foreach($unites as $unite){
                if($unite['type'] !== $type && $this->estMobile($unite['type'])){
                    return array('vague' => $vague, 'type' => $unite['type']);
                }
            }
        }
        return null;
    }

    // The units a relief takes off the line, and those it brings in.
    public function unitesRelevees(): array {
        return array_merge(...array_map(fn($id) => $this->combattant($id)['unites'], $this->memeType($this->acteur())));
    }

    public function unitesDeReleve(): array {
        $releve = $this->prochaineReleve();
        $vague = $this->reserves($this->coteQuiJoue())[$releve['vague']];
        return array_values(array_filter($vague, fn($unite) => $unite['type'] === $releve['type']));
    }

    // Those who leave wait in the wave of those who come: there are as many waves as before.
    private function faireLaReleve(array $releves): void {
        $cote = $this->coteQuiJoue();
        ['vague' => $vague, 'type' => $type] = $this->prochaineReleve();
        $entrantes = $this->unitesDeReleve();
        $attente = array_filter($this->reserves($cote)[$vague], fn($unite) => $unite['type'] !== $type);
        $this->etat['camps'][$cote]['reserves'][$vague] = array_merge($attente, $this->retirerDeLaLigne($releves));
        $places = $this->placesDeLaVague($cote, $entrantes) - count($this->presents($cote));
        $entres = $this->prendrePlace($cote, $entrantes, $places);
        $this->donnerLesTours($releves, $entres);
        $nombre = count($entrantes) > 1 ? ' ×'.count($entrantes) : '';
        $nom = $this->camp($cote)['nom'].' : '.$this->nomDuType($type).$nombre.' en relève';
        $this->annoncerLArrivee(self::EFFET_RELEVE, $nom, $cote, $entres);
    }

    // They keep their wounds, their shots and what is left of their repairs.
    private function retirerDeLaLigne(array $releves): array {
        $unites = array();
        foreach($releves as $id){
            $combattant = $this->combattant($id);
            foreach($combattant['unites'] as $unite){
                $unite['reparations'] = $combattant['reparations'];
                $unites[] = $unite;
            }
            $this->etat['combattants'][$id]['unites'] = array();
        }
        return $unites;
    }

    // The newcomers play the turns those who leave still had in this round, the first one at once.
    private function donnerLesTours(array $releves, array $entres): void {
        $file = array($this->acteur());
        foreach($this->etat['file'] as $id){
            if(!in_array($id, $releves, true)){
                $file[] = $id;
            }
            elseif(count($entres) > 0){
                $file[] = array_shift($entres);
            }
        }
        $this->etat['file'] = $file;
    }

    // The units of a group that have nothing left to fire only attack.
    private function pourcentDuSpecial(string $id): float {
        $unites = $this->combattant($id)['unites'];
        $armees = count(array_filter($unites, fn($unite) => $unite['munitions'] > 0));
        $pourcent = $this->arme($this->combattant($id)['type'])['pourcent'];
        return self::PERCENT + ($pourcent - self::PERCENT) * $armees / count($unites);
    }

    private function depenserUneMunition(string $id): void {
        foreach($this->combattant($id)['unites'] as $rang => $unite){
            $this->etat['combattants'][$id]['unites'][$rang]['munitions'] = max(0, $unite['munitions'] - 1);
        }
    }

    public function jouerParIa(): void {
        $choix = Tactique::choisir($this);
        $this->jouer($choix['ordre'], $choix['cible']);
    }

    // What an order would take off its targets, luck aside. A turn the enemy loses is worth the blow he would have dealt.
    public function effetPrevu(string $ordre, array $tir, ?string $cible): float {
        if($ordre === self::ATTAQUE){
            return $this->effetDuTir($tir, $cible, self::PERCENT, false);
        }
        $acteur = $this->acteur();
        $pourcent = $this->pourcentDuSpecial($acteur);
        switch($this->arme($this->combattant($acteur)['type'])['effet']){
            case ArmeSpeciale::BROUILLAGE:
                return $this->menaces($this->ciblesDeLaLigne($acteur));
            case ArmeSpeciale::IEM:
                return $this->effetDeLIem($this->ciblesDeLaLigne($acteur));
            case ArmeSpeciale::ZONE:
                $cibles = $this->ciblesDeLaLigne($acteur);
                $effets = array_map(fn($touchee) => $this->effetDuTir($tir, $touchee, $pourcent / count($cibles), false), $cibles);
                return array_sum($effets);
            case ArmeSpeciale::ECLATS:
                $effets = array_map(fn($voisin) => $this->effetDuTir($tir, $voisin, $pourcent * ArmeSpeciale::PART_DES_VOISINS_POURCENT / self::PERCENT, false), $this->voisins($cible));
                return $this->effetDuTir($tir, $cible, $pourcent, false) + array_sum($effets);
            case ArmeSpeciale::ENTRAVE:
                $menace = $this->peutPerdreUnTour($cible) ? $this->menace($cible) : 0;
                return $this->effetDuTir($tir, $cible, $pourcent, false) + $menace;
            case ArmeSpeciale::PERCE:
                return $this->effetDuTir($tir, $cible, $pourcent, true);
            default:
                return $this->effetDuTir($tir, $cible, $pourcent, false);
        }
    }

    private function effetDuTir(array $tir, string $cible, float $pourcent, bool $perce): float {
        return $this->plafonner($cible, $this->degatsAttendus($tir, $cible, $perce) * $pourcent / self::PERCENT, $perce);
    }

    // What a combatant would take off the other side with one plain shot.
    private function menace(string $id): float {
        $tir = $this->tir($id);
        $effets = array_map(fn($cible) => $this->effetDuTir($tir, $cible, self::PERCENT, false), $this->presents(Combat::ADVERSAIRE[$this->combattant($id)['cote']]));
        return max($effets);
    }

    protected function menaces(array $ids): float {
        return array_sum(array_map(fn($id) => $this->menace($id), $ids));
    }

    abstract protected function effetDeLIem(array $cibles): float;

    // A shot that goes through the shield is measured against the hull alone.
    private function coupMaximum(string $cible, bool $perce): int {
        $combattant = $this->combattant($cible);
        $solidite = $perce ? $combattant['vieMax'] : $combattant['vieMax'] + $combattant['bouclierMax'];
        return intdiv($solidite * self::COUP_MAXIMUM_POURCENT, self::PERCENT);
    }

    private function plafonner(string $cible, float $degats, bool $perce): float {
        $resistance = $perce ? $this->vie($cible) : $this->resistance($cible);
        return min($resistance, $this->coupMaximum($cible, $perce), $degats);
    }

    // What one shot takes off a target in this round, luck aside.
    public function degatsAttendus(array $tir, string $cible, bool $perce = false): float {
        return $this->degatsPrevus($tir, $cible, $this->duree(), $perce);
    }

    private function tirerLeSpecial(string $id, ?string $cible, array $arme): array {
        $pourcent = $this->pourcentDuSpecial($id);
        switch($arme['effet']){
            case ArmeSpeciale::BROUILLAGE:
                return array_map(fn($touchee) => $this->perdreUnTour($touchee), $this->ciblesDeLaLigne($id));
            case ArmeSpeciale::IEM:
                return array_map(fn($touchee) => $this->subirLIem($touchee), $this->ciblesDeLaLigne($id));
            case ArmeSpeciale::ZONE:
                return $this->tirerSurLaLigne($id, $pourcent);
            case ArmeSpeciale::ECLATS:
                return $this->tirerParEclats($id, $cible, $pourcent);
            case ArmeSpeciale::ENTRAVE:
                return $this->entraver($id, $cible, $pourcent);
            case ArmeSpeciale::PERCE:
                return $this->tirer($id, $cible, $pourcent, true);
            default:
                return $this->tirer($id, $cible, $pourcent, false);
        }
    }

    // Those a weapon that needs no target can still harm.
    private function ciblesDeLaLigne(string $id): array {
        $combattant = $this->combattant($id);
        $adversaire = Combat::ADVERSAIRE[$combattant['cote']];
        switch($this->arme($combattant['type'])['effet']){
            case ArmeSpeciale::BROUILLAGE:
                return array_values(array_filter($this->presents($adversaire), fn($cible) => $this->peutPerdreUnTour($cible)));
            case ArmeSpeciale::IEM:
                return $this->ciblesDeLIem($adversaire);
            default:
                return $this->presents($adversaire);
        }
    }

    protected function peutPerdreUnTour(string $id): bool {
        $perdu = $this->combattant($id)['tourPerdu'];
        return $perdu === null || $this->etat['tour'] >= $perdu + self::TOURS_DE_REPIT;
    }

    // Until the round it loses is over.
    private function estSonne(string $id): bool {
        return ($this->combattant($id)['tourPerdu'] ?? 0) >= $this->etat['tour'];
    }

    // Always the next round, never the one being played: the quickest side would freeze the other before its first shot.
    protected function perdreUnTour(string $id): array {
        $this->etat['combattants'][$id]['tourPerdu'] = $this->etat['tour'] + 1;
        return $this->coup($id, array('sonne' => true));
    }

    private function entraver(string $id, string $cible, float $pourcent): array {
        $coups = $this->tirer($id, $cible, $pourcent, false);
        if(!$coups[0]['manque'] && $this->estPresent($cible) && $this->peutPerdreUnTour($cible)){
            $this->perdreUnTour($cible);
            $coups[0]['sonne'] = true;
        }
        return $coups;
    }

    // The two units drawn beside this one: the page lines each side up by size.
    private function voisins(string $id): array {
        $ligne = $this->presents($this->combattant($id)['cote']);
        usort($ligne, fn($premier, $second) => $this->taille($this->combattant($second)) <=> $this->taille($this->combattant($premier)));
        $rang = array_search($id, $ligne, true);
        $voisins = array();
        foreach(array($rang - 1, $rang + 1) as $rangVoisin){
            if(isset($ligne[$rangVoisin])){
                $voisins[] = $ligne[$rangVoisin];
            }
        }
        return $voisins;
    }

    private function tirerParEclats(string $id, string $cible, float $pourcent): array {
        $tir = $this->tir($id);
        $chance = $this->chance($id);
        $voisins = $chance['manque'] ? array() : $this->voisins($cible);
        $coups = array($this->toucher($tir, $cible, $chance, $pourcent));
        foreach($voisins as $voisin){
            $coups[] = $this->toucher($tir, $voisin, $chance, $pourcent * ArmeSpeciale::PART_DES_VOISINS_POURCENT / self::PERCENT);
        }
        return $coups;
    }

    // One blow on one target, whose excess is lost.
    private function toucher(array $tir, string $cible, array $chance, float $pourcent): array {
        $degats = min($this->degatsTires($tir, $cible, $chance, $pourcent, false), $this->coupMaximum($cible, false));
        return $this->coup($cible, $this->encaisser($cible, $degats) + $chance);
    }

    // What the first target cannot take goes to the others of its kind, the closest to their end first.
    private function tirer(string $id, string $cible, float $pourcent, bool $perce): array {
        $tir = $this->tir($id);
        $chance = $this->chance($id);
        $coups = array();
        $reste = $pourcent;
        foreach(array_merge(array($cible), $this->semblables($cible)) as $touchee){
            $degats = $this->degatsTires($tir, $touchee, $chance, $reste, $perce);
            if($touchee !== $cible && $degats === 0){
                break;
            }
            $portes = min($degats, $this->coupMaximum($touchee, $perce));
            $coup = $this->encaisser($touchee, $portes, $perce);
            $coups[] = $this->coup($touchee, $coup + $chance);
            $perdus = $degats - $portes + $coup['reste'];
            if($perdus === 0){
                break;
            }
            $reste = $reste * $perdus / $degats;
        }
        return $coups;
    }

    // The whole line shares the shot.
    private function tirerSurLaLigne(string $id, float $pourcent): array {
        $tir = $this->tir($id);
        $chance = $this->chance($id);
        $cibles = $this->ciblesDeLaLigne($id);
        return array_map(fn($cible) => $this->toucher($tir, $cible, $chance, $pourcent / count($cibles)), $cibles);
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

    protected function tempsEcoule(): bool {
        return false;
    }

    protected function remettreEnService(string $id): void {
    }

    protected function conclure(): void {
    }

    private function degatsTires(array $tir, string $cible, array $chance, float $pourcent, bool $perce): int {
        if($chance['manque']){
            return 0;
        }
        $degats = $this->degatsPrevus($tir, $cible, $this->duree(), $perce) * $pourcent / self::PERCENT * $chance['alea'] / self::PERCENT;
        if($chance['critique']){
            $degats = $degats * self::CRITIQUE_POURCENT / self::PERCENT;
        }
        return (int) round($degats);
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
            'sonne' => $valeurs['sonne'] ?? false,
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
    protected function noterEffet(string $genre, string $cle, string $nom, ?string $cote, array $coups, ?array $vague = null): void {
        $this->noterEvenement($genre, array('cle' => $cle, 'nom' => $nom, 'cote' => $cote, 'coups' => $coups, 'vague' => $vague));
        $this->etat['notes'][] = $nom;
    }

    private function passerAuSuivant(): void {
        $this->etat['coups']++;
        array_shift($this->etat['file']);
        $this->etat['file'] = array_values(array_filter($this->etat['file'], fn($id) => $this->estPresent($id)));
        // A fresh wave opens a round of its own: nobody fires at it before it can answer.
        if(!$this->estFini() && (count($this->etat['file']) === 0 || $this->uneLigneEstTombee())){
            $this->finirLeTour();
            $this->commencerUnTour();
        }
        if($this->estFini()){
            $this->terminer();
        }
    }

    protected function finirLeTour(): void {
        $this->etat['temps'] += $this->etat['duree'];
        $this->etat['duree'] = $this->etat['duree'] * (self::PERCENT + self::ALLONGEMENT_POURCENT) / self::PERCENT;
        $this->etat['premier'] = self::tirerLePremier();
        $this->noterEtape('Tour '.$this->etat['tour']);
    }

    private function commencerUnTour(): void {
        if($this->etat['tour'] - $this->etat['releve'] === self::TOURS_MAXIMUM || $this->tempsEcoule()){
            $this->arreterSansVainqueur();
            return;
        }
        $this->etat['tour']++;
        $this->releverLesLignes();
        if($this->etat['tour'] > 1){
            $this->etat['duree'] = max($this->etat['duree'], $this->partDuCombat(self::TOUR_MINIMUM_POURCENT));
        }
        $this->ouvrirLeTour();
        if(!$this->estFini()){
            $this->etat['file'] = $this->fileDuTour();
        }
    }

    // Those who lose this round stand aside. Two fleets that have jammed each other are even: everybody plays.
    private function fileDuTour(): array {
        $file = $this->ordreDeJeu();
        $libres = array_values(array_filter($file, fn($id) => !$this->estSonne($id)));
        if(count($libres) > 0){
            return $libres;
        }
        foreach($file as $id){
            $this->etat['combattants'][$id]['tourPerdu'] = $this->etat['tour'] - 1;
        }
        return $file;
    }

    // By speed, one of each side at a time: they take turns to open these duels, and the first one is drawn every round.
    private function ordreDeJeu(): array {
        $duels = array();
        foreach(Combat::ADVERSAIRE as $cote => $adversaire){
            $dejaVus = array();
            foreach($this->presents($cote) as $id){
                $vitesse = $this->combattant($id)['vitesse'];
                $dejaVus[$vitesse] = ($dejaVus[$vitesse] ?? 0) + 1;
                $duels[$vitesse][$dejaVus[$vitesse]][$cote] = $id;
            }
        }
        krsort($duels);
        $file = array();
        $ouvre = $this->etat['premier'];
        foreach(array_merge(...array_values($duels)) as $duel){
            $repond = Combat::ADVERSAIRE[$ouvre];
            foreach(array($ouvre, $repond) as $cote){
                if(isset($duel[$cote])){
                    $file[] = $duel[$cote];
                }
            }
            if(count($duel) > 1){
                $ouvre = $repond;
            }
        }
        return $file;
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

    // The time the quicker side would need to destroy the line of the other sets the pace of the battle.
    private function partDuCombat(int $pourcent): float {
        $duree = min($this->dureePourDetruire(Combat::ATTAQUANT, Combat::DEFENSEUR), $this->dureePourDetruire(Combat::DEFENSEUR, Combat::ATTAQUANT));
        if(is_infinite($duree)){
            $duree = $this->dureeTemoin();
        }
        return $duree * $pourcent / self::PERCENT;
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
        return $degats > 0 ? $this->resistance($cible) * $this->dureeTemoin() / $degats : INF;
    }

    protected static function nombreDeTypes(array $unites): int {
        return count(array_unique(array_column($unites, 'type')));
    }

    // From the smallest to the biggest: the fighters open the battle. A type is never split, and no wave is left empty.
    private function repartir(array $unites, int $nombre): array {
        usort($unites, fn($premiere, $seconde) => $premiere['maximum'] <=> $seconde['maximum']);
        $cases = $this->casesParType($unites);
        $vagues = array(array());
        $occupees = 0;
        $typesAPlacer = count($cases);
        foreach($cases as $type => $nombreDeCases){
            $vaguesAOuvrir = $nombre - count($vagues);
            $deborde = $occupees + $nombreDeCases > self::CASES_PAR_VAGUE;
            if($occupees > 0 && $vaguesAOuvrir > 0 && ($deborde || $typesAPlacer === $vaguesAOuvrir)){
                $vagues[] = array();
                $occupees = 0;
            }
            $semblables = array_filter($unites, fn($unite) => $unite['type'] === $type);
            $vagues[] = array_merge(array_pop($vagues), $semblables);
            $occupees += $nombreDeCases;
            $typesAPlacer--;
        }
        return $vagues;
    }

    // The fewest waves that all fit on the screen.
    protected function vaguesNecessaires(string $cote, array $unites): int {
        for($nombre = 1; $nombre < self::VAGUES_MAXIMUM; $nombre++){
            $cases = array_map(fn($vague) => array_sum($this->casesParType($vague)) + $this->casesReservees($cote, $vague), $this->repartir($unites, $nombre));
            if(max($cases) <= self::CASES_PAR_VAGUE){
                return $nombre;
            }
        }
        return self::VAGUES_MAXIMUM;
    }

    protected function formerLesVagues(string $cote, array $unites, int $nombre): void {
        if(count($unites) > 0){
            $this->etat['camps'][$cote]['reserves'] = $this->repartir($unites, $nombre);
            $this->faireEntrer($cote);
        }
    }

    // How many places each type takes: a few groups for the small ones, one place for each of the others, never more than the screen has.
    private function casesParType(array $unites): array {
        $cases = array_count_values(array_column($unites, 'type'));
        foreach($cases as $type => $nombre){
            if($this->combatEnGroupe($type)){
                $nombre = min(self::GROUPES_PAR_TYPE, (int) ceil($nombre / self::TAILLE_DE_GROUPE));
            }
            $cases[$type] = min(self::CASES_PAR_VAGUE, $nombre);
        }
        return $cases;
    }

    // Too many for the screen: the type that takes the most places tightens its groups, as long as one of them can.
    private function grouper(array $unites, int $places): array {
        $cases = $this->casesParType($unites);
        while(array_sum($cases) > $places && max($cases) > 1){
            $cases[array_search(max($cases), $cases, true)]--;
        }
        $groupes = array();
        foreach($cases as $type => $nombre){
            $semblables = array_values(array_filter($unites, fn($unite) => $unite['type'] === $type));
            usort($semblables, fn($premiere, $seconde) => $seconde['munitions'] <=> $premiere['munitions']);
            $taille = (int) ceil(count($semblables) / $nombre);
            if($this->combatEnGroupe($type)){
                $taille = max(self::TAILLE_DE_GROUPE, $taille);
            }
            $groupes = array_merge($groupes, array_chunk($semblables, $taille));
        }
        return $groupes;
    }

    protected function faireEntrer(string $cote): array {
        $unites = array_shift($this->etat['camps'][$cote]['reserves']);
        $this->etat['camps'][$cote]['vague']++;
        return $this->prendrePlace($cote, $unites, $this->placesDeLaVague($cote, $unites));
    }

    private function placesDeLaVague(string $cote, array $unites): int {
        return self::CASES_PAR_VAGUE - $this->casesReservees($cote, $unites);
    }

    private function prendrePlace(string $cote, array $unites, int $places): array {
        return array_map(fn($groupe) => $this->ajouter($cote, $groupe[0]['type'], $groupe), $this->grouper($unites, $places));
    }

    protected function envoyerLaVagueSuivante(string $cote): void {
        $entres = $this->faireEntrer($cote);
        $vue = $this->vueDeLaVague($cote);
        $nom = $this->camp($cote)['nom'].' : vague '.$vue['numero'].' / '.$vue['total'];
        $this->annoncerLArrivee(self::EFFET_VAGUE, $nom, $cote, $entres);
    }

    private function annoncerLArrivee(string $cle, string $nom, string $cote, array $entres): void {
        $coups = array_map(fn($id) => $this->coup($id, array()), $entres);
        $this->noterEffet(self::EVENEMENT_RENFORT, $cle, $nom, $cote, $coups, $this->vueDeLaVague($cote));
        $this->accueillirLaVague($cote, $entres);
    }

    private function uneLigneEstTombee(): bool {
        return count($this->presents(Combat::ATTAQUANT)) === 0 || count($this->presents(Combat::DEFENSEUR)) === 0;
    }

    // A side with nobody left on the line sends its next wave, and the rounds are short again: else the quickest would win at once.
    protected function releverLesLignes(): void {
        $releve = false;
        foreach(Combat::ADVERSAIRE as $cote => $adversaire){
            if(count($this->presents($cote)) === 0 && count($this->reserves($cote)) > 0){
                $this->envoyerLaVagueSuivante($cote);
                $releve = true;
            }
        }
        if($releve){
            $this->etat['duree'] = $this->partDuCombat(self::TOUR_DE_RELEVE_POURCENT);
            $this->etat['releve'] = $this->etat['tour'];
        }
    }

    protected function placePourLaVagueSuivante(string $cote): bool {
        $vague = $this->reserves($cote)[0];
        return count($this->presents($cote)) + count($this->grouper($vague, $this->placesDeLaVague($cote, $vague))) <= self::CASES_PAR_VAGUE;
    }

    // The places to keep free for those a wave brings with it.
    protected function casesReservees(string $cote, array $unites): int {
        return 0;
    }

    protected function accueillirLaVague(string $cote, array $entres): void {
    }

    // A repair never goes past the life a unit had when it joined the battle.
    protected static function pretes(array $unites): array {
        foreach($unites as $rang => $unite){
            $unites[$rang] += array('depart' => $unite['vie']);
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
            'reparations' => min(array($this->reparationsMax($type), ...array_column($unites, 'reparations'))),
            'entree' => $this->etat['tour'],
            'tourPerdu' => null,
            'bloque' => false,
            'enFuite' => false,
        );
        return $id;
    }

    private function reparationsMax(string $type): int {
        return $this->combatEnGroupe($type) ? self::REPARATIONS_EN_GROUPE : self::REPARATIONS;
    }

    abstract protected function nomDuType(string $type): string;
    abstract protected function nomDuCombattant(string $type, array $unites): string;
    // The small ones fight in groups, each of the others by itself.
    abstract protected function combatEnGroupe(string $type): bool;
    abstract protected function vitesse(string $type, array $unites): int;
    abstract protected static function munitionsMax(string $type): int;
    abstract protected function taille(array $combattant): float;

}
