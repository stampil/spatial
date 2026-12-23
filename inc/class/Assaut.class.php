<?php

// A landing: rounds where both sides fire together, until the garrison falls, the assault breaks or bogs down.
class Assaut {

    const PERCENT = 100;
    const TOURS_MAXIMUM = 8;
    const INFANTERIE = 'infanterie';
    const VEHICULES = 'vehicules';
    const STRUCTURES = 'structures';
    const TOUR = 'tour';
    const TOURELLE_INFANTERIE = 'tourelle_infanterie';
    const TOURELLE_CHAR = 'tourelle_char';
    const HABITANTS = 'habitants';
    const PLACES_ATTAQUANT = 10;
    const PLACES_PAR_POINT = 5;
    const POINTS_DE_RENFORT = 4;
    const PLACES_DEFENSEUR = 40;
    const BOUCLIER_POURCENT = 40;
    const SABOTAGE_PAR_COMMANDO_POURCENT = 30;
    const SABOTAGE_MAXIMUM_POURCENT = 90;
    const DEGATS_PAR_RAID = 30;
    const RAIDS_ARRETES_PAR_ANTIAERIEN = 2;
    const DEGATS_TIR_ORBITAL = 60;
    const TIR_ORBITAL_TOUS_LES = 2;
    const SOIN_POURCENT = 20;
    const CAPTEUR_POURCENT = 25;
    const BLIZZARD_POURCENT = 50;
    const SOURCE_GARNISON = 'garnison';
    const SOURCE_ARMEE = 'armee';
    const SOURCE_PASSAGERE = 'passagere';
    const TERRAIN_BLIZZARD = 'blizzard';
    const TERRAIN_ETROIT = 'etroit';
    const TERRAIN_TEMPETE = 'tempete';
    const TERRAINS = array(
        self::TERRAIN_BLIZZARD => array('nom' => 'Blizzard', 'effet' => 'Première salve de l\'attaquant réduite de moitié.'),
        self::TERRAIN_ETROIT => array('nom' => 'Terrain étroit', 'effet' => 'Les véhicules ne peuvent pas y débarquer.'),
        self::TERRAIN_TEMPETE => array('nom' => 'Tempête de sable', 'effet' => 'Aucun raid de bombardiers possible.'),
    );
    const TERRAIN_PAR_MILIEU = array(
        DescriptionPlanete::MILIEU_GLACE => self::TERRAIN_BLIZZARD,
        DescriptionPlanete::MILIEU_TOUNDRA => self::TERRAIN_BLIZZARD,
        DescriptionPlanete::MILIEU_JUNGLE => self::TERRAIN_ETROIT,
        DescriptionPlanete::MILIEU_MARAIS => self::TERRAIN_ETROIT,
        DescriptionPlanete::MILIEU_DESERT => self::TERRAIN_TEMPETE,
    );
    // Family, room taken in the fight, and the share of its force that bites on each family.
    const UNITES = array(
        Vaisseau::TROUPE => array('famille' => self::INFANTERIE, 'places' => 1, self::INFANTERIE => 100, self::VEHICULES => 50, self::STRUCTURES => 50),
        Vaisseau::GARDE => array('famille' => self::INFANTERIE, 'places' => 1, self::INFANTERIE => 100, self::VEHICULES => 50, self::STRUCTURES => 50),
        Vaisseau::ANDROIDE => array('famille' => self::INFANTERIE, 'places' => 1, self::INFANTERIE => 100, self::VEHICULES => 50, self::STRUCTURES => 50),
        Vaisseau::ELITE => array('famille' => self::INFANTERIE, 'places' => 1, self::INFANTERIE => 100, self::VEHICULES => 50, self::STRUCTURES => 50),
        Vaisseau::ANTICHAR => array('famille' => self::INFANTERIE, 'places' => 1, self::INFANTERIE => 50, self::VEHICULES => 200, self::STRUCTURES => 100),
        Vaisseau::COMMANDO => array('famille' => self::INFANTERIE, 'places' => 1, self::INFANTERIE => 150, self::VEHICULES => 50, self::STRUCTURES => 200),
        Vaisseau::VEHICULE_LEGER => array('famille' => self::VEHICULES, 'places' => 2, self::INFANTERIE => 200, self::VEHICULES => 50, self::STRUCTURES => 50),
        Vaisseau::CHAR_LOURD => array('famille' => self::VEHICULES, 'places' => 3, self::INFANTERIE => 75, self::VEHICULES => 150, self::STRUCTURES => 150),
        Vaisseau::ARTILLERIE => array('famille' => self::VEHICULES, 'places' => 3, self::INFANTERIE => 100, self::VEHICULES => 75, self::STRUCTURES => 200),
        Vaisseau::ANTIAERIEN => array('famille' => self::VEHICULES, 'places' => 2, self::INFANTERIE => 75, self::VEHICULES => 50, self::STRUCTURES => 25),
        self::HABITANTS => array('famille' => self::INFANTERIE, 'places' => 0, self::INFANTERIE => 75, self::VEHICULES => 25, self::STRUCTURES => 25),
        self::TOUR => array('famille' => self::STRUCTURES, 'places' => 0, self::INFANTERIE => 75, self::VEHICULES => 150, self::STRUCTURES => 0),
        self::TOURELLE_INFANTERIE => array('famille' => self::STRUCTURES, 'places' => 0, self::INFANTERIE => 200, self::VEHICULES => 25, self::STRUCTURES => 0),
        self::TOURELLE_CHAR => array('famille' => self::STRUCTURES, 'places' => 0, self::INFANTERIE => 25, self::VEHICULES => 200, self::STRUCTURES => 0),
    );
    // Fighters that belong to the planet itself, and the building each structure stands for.
    const LOCAUX = array(
        self::HABITANTS => array('nom' => 'Habitants', 'icone' => Icone::PERSOS, 'attaque' => 5, 'defense' => 5, 'batiment' => null),
        self::TOUR => array('nom' => 'Tour laser', 'icone' => Icone::TOUR_LASER, 'attaque' => 15, 'defense' => 15, 'batiment' => Batiment::TOUR_LASER),
        self::TOURELLE_INFANTERIE => array('nom' => 'Tourelle anti-infanterie', 'icone' => Icone::TOURELLE_INFANTERIE, 'attaque' => 9, 'defense' => 9, 'batiment' => Batiment::TOURELLE_INFANTERIE),
        self::TOURELLE_CHAR => array('nom' => 'Tourelle antichar', 'icone' => Icone::TOURELLE_CHAR, 'attaque' => 9, 'defense' => 9, 'batiment' => Batiment::TOURELLE_CHAR),
    );
    // What each military building throws into the defence of its planet, at every assault.
    const GARNISONS = array(
        Batiment::CASERNE => array(Vaisseau::ANTICHAR => 2),
        Batiment::USINE_VEHICULES => array(Vaisseau::VEHICULE_LEGER => 1),
        Batiment::USINE_CHARS => array(Vaisseau::CHAR_LOURD => 1),
    );

    private array $bataillons;
    private ?string $terrain;
    private array $base;
    private array $appui;
    private array $lignes = array();
    private array $reserves = array();
    private array $pertes = array();
    private array $etapes = array();
    private array $notes = array();
    private int $points = 0;

    public static function terrain(Planete $planete): ?string {
        return self::TERRAIN_PAR_MILIEU[DescriptionPlanete::milieu($planete)] ?? null;
    }

    // Its attack is what it deals, its defence is what it can take.
    public static function unite(string $type, ?int $idCamp, ?int $id, string $source): array {
        $valeurs = self::LOCAUX[$type] ?? Modele::de($type, $idCamp);
        $vie = $valeurs['defense'] * Vaisseau::VIE_PAR_POINT;
        return array('id' => $id, 'type' => $type, 'force' => $valeurs['attaque'], 'vie' => $vie, 'maximum' => $vie, 'source' => $source);
    }

    public static function unites(string $type, ?int $idCamp, int $nombre, string $source): array {
        $unites = array();
        for($i = 0; $i < $nombre; $i++){
            $unites[] = self::unite($type, $idCamp, null, $source);
        }
        return $unites;
    }

    public static function compter(array $unites): array {
        $nombres = array();
        foreach($unites as $unite){
            $nombres[$unite['type']] = ($nombres[$unite['type']] ?? 0) + 1;
        }
        return $nombres;
    }

    public static function nomDe(string $type): string {
        return isset(self::LOCAUX[$type]) ? self::LOCAUX[$type]['nom'] : Vaisseau::CATALOGUE[$type]['nom'];
    }

    // One side of a landing: its units and those who lead them, who share the fate of the assault.
    public static function bataillon(string $nom, ?int $idCamp, array $unites, array $heros, int $vie, array $meneurs): array {
        return array(
            'nom' => $nom,
            'id_camp' => $idCamp,
            'unites' => Heros::encadrer($unites, $heros),
            'heros' => $heros,
            'bonus' => $vie,
            'ameliorations' => array(self::INFANTERIE => 0, self::VEHICULES => 0, self::STRUCTURES => 0),
            'meneurs' => $meneurs,
            'ordres' => Ordres::parDefautAuSol(),
        );
    }

    const SANS_BASE = array('energie' => false, 'bouclier' => false, 'soin' => false, 'atelier' => false, 'capteur' => false, 'antiaeriens' => 0);

    // What the planet opposes to a landing on top of its troops.
    public static function base(Planete $planete): array {
        return array(
            'energie' => $planete->nombre(Batiment::GENERATEUR_ENERGIE) > 0,
            'bouclier' => $planete->nombre(Batiment::GENERATEUR_BOUCLIER) > 0,
            'soin' => $planete->nombre(Batiment::STATION_SOIN) > 0,
            'atelier' => $planete->nombre(Batiment::ATELIER) > 0,
            'capteur' => $planete->nombre(Batiment::CAPTEUR) > 0,
            'antiaeriens' => $planete->nombre(Batiment::TOURELLE_AIR),
        );
    }

    public static function livrer(array $bataillons, ?string $terrain, array $base, array $appui, bool $conqueteAssuree): array {
        return (new Assaut($bataillons, $terrain, $base, $appui))->jouer($conqueteAssuree);
    }

    private function __construct(array $bataillons, ?string $terrain, array $base, array $appui) {
        $this->bataillons = $bataillons;
        $this->terrain = $terrain;
        $this->base = $base;
        $this->appui = $appui;
        foreach(Combat::ADVERSAIRE as $camp => $adversaire){
            $this->lignes[$camp] = array();
            $this->reserves[$camp] = $bataillons[$camp]['unites'];
            $this->pertes[$camp] = array_fill_keys(array_keys(self::UNITES), 0);
        }
    }

    private function jouer(bool $conqueteAssuree): array {
        $this->engager(Combat::ATTAQUANT);
        $this->engager(Combat::DEFENSEUR);
        $initial = array(Combat::ATTAQUANT => $this->etat(Combat::ATTAQUANT), Combat::DEFENSEUR => $this->etat(Combat::DEFENSEUR));
        $this->jouerLesPouvoirs();
        $repli = false;
        for($tour = 1; $tour <= self::TOURS_MAXIMUM && !$repli && !$this->estFini(); $tour++){
            $this->saboter();
            $this->bombarder($tour);
            $this->soigner();
            $this->tirer($tour);
            $repli = !$conqueteAssuree && !$this->estFini() && $this->doitSeReplier();
            foreach(Combat::ADVERSAIRE as $camp => $adversaire){
                $this->engager($camp);
            }
        }
        if($conqueteAssuree){
            $this->assurerLaConquete();
        }
        if($repli){
            $this->noterEtape('Repli vers les barges');
        }
        if(count($this->etapes) === 0){
            $this->noterEtape(Combat::PHASE_ASSAUT);
        }
        $survivants = array();
        foreach(Combat::ADVERSAIRE as $camp => $adversaire){
            $survivants[$camp] = array_merge($this->lignes[$camp], $this->reserves[$camp]);
        }
        $conquete = count($survivants[Combat::DEFENSEUR]) === 0 && count($survivants[Combat::ATTAQUANT]) > 0;
        return array(
            'conquete' => $conquete,
            'enlise' => !$conquete && count($survivants[Combat::ATTAQUANT]) > 0,
            'repli' => $repli,
            'survivants' => $survivants,
            'pertes' => $this->pertes,
            'etapes' => $this->etapes,
            'combat' => $this->vue($initial, $conquete, $repli),
        );
    }

    private static function visuelDe(string $type, ?int $idCamp): string {
        if(isset(self::LOCAUX[$type])){
            $icone = self::LOCAUX[$type]['icone'];
            return Vue::visuel('batiment', $icone, $icone);
        }
        return Vue::visuelVaisseau($type, $idCamp);
    }

    private function vue(array $initial, bool $conquete, bool $repli): array {
        $echec = $repli ? Combat::ISSUE_RETRAITE : Combat::ISSUE_DEFAITE;
        $vue = array('gauche' => Combat::ATTAQUANT, 'camps' => array(), 'initial' => $initial, 'issue' => array(
            Combat::ATTAQUANT => $conquete ? Combat::ISSUE_VICTOIRE : $echec,
            Combat::DEFENSEUR => $conquete ? Combat::ISSUE_DEFAITE : Combat::ISSUE_VICTOIRE,
        ));
        foreach($this->bataillons as $camp => $bataillon){
            $visuels = array();
            foreach(array_keys(self::UNITES) as $type){
                $visuels[$type] = self::visuelDe($type, $bataillon['id_camp']);
            }
            $vue['camps'][$camp] = array('nom' => $bataillon['nom'], 'visuels' => $visuels, 'heros' => $bataillon['heros']);
        }
        return $vue;
    }

    // Only the attacker has barges to go back to.
    private function doitSeReplier(): bool {
        $seuil = $this->bataillons[Combat::ATTAQUANT]['ordres']['sol_repli'];
        $engagees = count($this->bataillons[Combat::ATTAQUANT]['unites']);
        return $seuil !== Ordres::JAMAIS && array_sum($this->pertes[Combat::ATTAQUANT]) * self::PERCENT >= $engagees * $seuil;
    }

    private function posture(string $camp): array {
        return Ordres::POSTURES_AU_SOL[$this->bataillons[$camp]['ordres']['sol_posture']];
    }

    private function estFini(): bool {
        foreach(Combat::ADVERSAIRE as $camp => $adversaire){
            if(count($this->lignes[$camp]) + count($this->reserves[$camp]) === 0){
                return true;
            }
        }
        return false;
    }

    // Every reinforcement point the attacker takes opens the way to more of his troops.
    private function engager(string $camp): void {
        $places = $camp === Combat::ATTAQUANT ? self::PLACES_ATTAQUANT + $this->points * self::PLACES_PAR_POINT : self::PLACES_DEFENSEUR;
        foreach($this->lignes[$camp] as $unite){
            $places -= self::UNITES[$unite['type']]['places'];
        }
        $attente = array();
        foreach($this->reserves[$camp] as $unite){
            $cout = self::UNITES[$unite['type']]['places'];
            if($cout > $places){
                $attente[] = $unite;
                continue;
            }
            $places -= $cout;
            $this->lignes[$camp][] = $unite;
        }
        $this->reserves[$camp] = $attente;
    }

    private function jouerLesPouvoirs(): void {
        foreach(Combat::ADVERSAIRE as $camp => $adversaire){
            $pouvoirs = Heros::pouvoirs($this->bataillons[$camp]['heros']);
            if(isset($pouvoirs[Heros::DIRIGEANT])){
                $ralliees = $this->retirerDeLInfanterie($adversaire, Heros::TROUPES_RALLIEES);
                $this->lignes[$camp] = array_merge($this->lignes[$camp], self::unites(Vaisseau::TROUPE, $this->bataillons[$camp]['id_camp'], $ralliees, self::SOURCE_GARNISON));
                $this->noterEtape(Heros::ARCHETYPES[Heros::DIRIGEANT]['pouvoir'].' : '.$pouvoirs[Heros::DIRIGEANT]);
            }
            if(isset($pouvoirs[Heros::GENERAL])){
                $this->retirerDeLInfanterie($adversaire, Heros::TROUPES_DU_BARRAGE);
                $this->noterEtape(Heros::ARCHETYPES[Heros::GENERAL]['pouvoir'].' : '.$pouvoirs[Heros::GENERAL]);
            }
        }
    }

    private function retirerDeLInfanterie(string $camp, int $nombre): int {
        $retirees = 0;
        foreach($this->lignes[$camp] as $rang => $unite){
            if($retirees < $nombre && self::UNITES[$unite['type']]['famille'] === self::INFANTERIE){
                $this->perdre($camp, $rang);
                $retirees++;
            }
        }
        $this->lignes[$camp] = array_values($this->lignes[$camp]);
        return $retirees;
    }

    private function nombreDe(string $camp, string $type): int {
        return count(array_filter($this->lignes[$camp], fn($unite) => $unite['type'] === $type));
    }

    // Commandos look for the power generator: without it, neither the shield nor the laser towers work.
    private function saboter(): void {
        $commandos = $this->nombreDe(Combat::ATTAQUANT, Vaisseau::COMMANDO);
        if(!$this->base['energie'] || $commandos === 0){
            return;
        }
        $chance = min(self::SABOTAGE_MAXIMUM_POURCENT, $commandos * self::SABOTAGE_PAR_COMMANDO_POURCENT);
        if(random_int(1, self::PERCENT) <= $chance){
            $this->base['energie'] = false;
            $this->noterEtape('Sabotage : la base n\'a plus d\'énergie');
        }
    }

    private function bouclierLeve(): bool {
        return $this->base['energie'] && $this->base['bouclier'];
    }

    // The attacker's ships in orbit support the landing: bombers every round, capital ships one round in two.
    private function bombarder(int $tour): void {
        $antiaeriens = $this->base['antiaeriens'] + $this->nombreDe(Combat::DEFENSEUR, Vaisseau::ANTIAERIEN);
        $raids = $this->terrain === self::TERRAIN_TEMPETE ? 0 : max(0, $this->appui['raids'] - $antiaeriens * self::RAIDS_ARRETES_PAR_ANTIAERIEN);
        if($raids > 0){
            $this->toucher(Combat::DEFENSEUR, array_fill_keys(array(self::STRUCTURES, self::VEHICULES, self::INFANTERIE), self::PERCENT), $raids * self::DEGATS_PAR_RAID);
            $this->noterEtape('Raid de bombardiers');
        }
        if($this->appui['capitaux'] > 0 && $tour % self::TIR_ORBITAL_TOUS_LES === 0 && !$this->bouclierLeve()){
            $toutesLesCibles = array_fill_keys(array(self::STRUCTURES, self::VEHICULES, self::INFANTERIE), self::PERCENT);
            $this->toucher(Combat::DEFENSEUR, $toutesLesCibles, $this->appui['capitaux'] * self::DEGATS_TIR_ORBITAL);
            $this->noterEtape('Tir orbital');
        }
    }

    private function soigner(): void {
        foreach($this->lignes[Combat::DEFENSEUR] as $rang => $unite){
            $famille = self::UNITES[$unite['type']]['famille'];
            if(($famille === self::INFANTERIE && $this->base['soin']) || ($famille === self::VEHICULES && $this->base['atelier'])){
                $this->lignes[Combat::DEFENSEUR][$rang]['vie'] = min($unite['maximum'], $unite['vie'] + intdiv($unite['maximum'] * self::SOIN_POURCENT, self::PERCENT));
            }
        }
    }

    private function force(string $camp, int $tour): array {
        $forces = array();
        foreach($this->lignes[$camp] as $unite){
            if($unite['type'] === self::TOUR && !$this->base['energie']){
                continue;
            }
            $forces[$unite['type']] = ($forces[$unite['type']] ?? 0) + $unite['force'];
        }
        $etoiles = 0;
        foreach($this->bataillons[$camp]['heros'] as $heros){
            $etoiles += $heros['etoiles'];
        }
        if($etoiles > 0){
            $forces[Vaisseau::TROUPE] = ($forces[Vaisseau::TROUPE] ?? 0) + $etoiles * Heros::FORCE_AU_SOL_PAR_ETOILE;
        }
        $pourcent = self::PERCENT + $this->bataillons[$camp]['bonus'] + $this->posture($camp)['degats'];
        if($tour === 1 && $camp === Combat::DEFENSEUR && $this->base['capteur']){
            $pourcent += self::CAPTEUR_POURCENT;
        }
        if($tour === 1 && $camp === Combat::ATTAQUANT && $this->terrain === self::TERRAIN_BLIZZARD){
            $pourcent = intdiv($pourcent * self::BLIZZARD_POURCENT, self::PERCENT);
        }
        foreach($forces as $type => $force){
            $forces[$type] = intdiv(Combat::alea($force) * ($pourcent + $this->bataillons[$camp]['ameliorations'][self::UNITES[$type]['famille']]), self::PERCENT);
        }
        return $forces;
    }

    private function tirer(int $tour): void {
        if($this->estFini()){
            return;
        }
        $forces = array(Combat::ATTAQUANT => $this->force(Combat::ATTAQUANT, $tour), Combat::DEFENSEUR => $this->force(Combat::DEFENSEUR, $tour));
        $infliges = array(Combat::ATTAQUANT => 0, Combat::DEFENSEUR => 0);
        foreach(Combat::ADVERSAIRE as $camp => $adversaire){
            foreach($forces[$camp] as $type => $force){
                $degats = $force * Vaisseau::VIE_PAR_POINT;
                if($camp === Combat::ATTAQUANT && $this->bouclierLeve()){
                    $degats = intdiv($degats * (self::PERCENT - self::BOUCLIER_POURCENT), self::PERCENT);
                }
                $degats = intdiv($degats * (self::PERCENT + $this->posture($adversaire)['subis']), self::PERCENT);
                $infliges[$camp] += $degats;
                $this->toucher($adversaire, self::efficacites($type, $this->bataillons[$camp]['ordres']['sol_cible']), $degats);
            }
        }
        if($infliges[Combat::ATTAQUANT] > $infliges[Combat::DEFENSEUR] && $this->points < self::POINTS_DE_RENFORT){
            $this->points++;
            if(count($this->reserves[Combat::ATTAQUANT]) > 0){
                $this->notes[] = 'Point de renfort pris';
            }
        }
        $this->noterEtape(Combat::PHASE_ASSAUT.' : tour '.$tour);
    }

    // The families a type can hurt: the one it was told to aim at, then the one it hurts most.
    private static function efficacites(string $type, string $cible): array {
        $efficacites = array();
        foreach(array(self::INFANTERIE, self::VEHICULES, self::STRUCTURES) as $famille){
            if(self::UNITES[$type][$famille] > 0){
                $efficacites[$famille] = self::UNITES[$type][$famille];
            }
        }
        arsort($efficacites);
        if(!isset($efficacites[$cible])){
            return $efficacites;
        }
        $ordonnees = array($cible => $efficacites[$cible]);
        foreach($efficacites as $famille => $efficacite){
            $ordonnees[$famille] = $efficacite;
        }
        return $ordonnees;
    }

    private function toucher(string $camp, array $efficacites, int $degats): void {
        foreach($efficacites as $famille => $efficacite){
            foreach($this->lignes[$camp] as $rang => $unite){
                if($degats <= 0){
                    break;
                }
                if(self::UNITES[$unite['type']]['famille'] !== $famille){
                    continue;
                }
                $portes = intdiv($degats * $efficacite, self::PERCENT);
                if($portes < $unite['vie']){
                    $this->lignes[$camp][$rang]['vie'] -= $portes;
                    $degats = 0;
                    continue;
                }
                $degats -= intdiv($unite['vie'] * self::PERCENT + $efficacite - 1, $efficacite);
                $this->perdre($camp, $rang);
            }
        }
        $this->lignes[$camp] = array_values($this->lignes[$camp]);
    }

    private function perdre(string $camp, int $rang): void {
        $this->pertes[$camp][$this->lignes[$camp][$rang]['type']]++;
        unset($this->lignes[$camp][$rang]);
    }

    // The tutorial promises the planet: whatever is left of its garrison gives up.
    private function assurerLaConquete(): void {
        if(count($this->lignes[Combat::ATTAQUANT]) + count($this->reserves[Combat::ATTAQUANT]) === 0){
            $this->lignes[Combat::ATTAQUANT] = self::unites(Vaisseau::TROUPE, $this->bataillons[Combat::ATTAQUANT]['id_camp'], 1, self::SOURCE_GARNISON);
            $this->pertes[Combat::ATTAQUANT][Vaisseau::TROUPE] = max(0, $this->pertes[Combat::ATTAQUANT][Vaisseau::TROUPE] - 1);
        }
        if(count($this->lignes[Combat::DEFENSEUR]) + count($this->reserves[Combat::DEFENSEUR]) === 0){
            return;
        }
        $this->lignes[Combat::DEFENSEUR] = array_merge($this->lignes[Combat::DEFENSEUR], $this->reserves[Combat::DEFENSEUR]);
        $this->reserves[Combat::DEFENSEUR] = array();
        foreach(array_keys($this->lignes[Combat::DEFENSEUR]) as $rang){
            $this->perdre(Combat::DEFENSEUR, $rang);
        }
        $this->noterEtape('La garnison se rend');
    }

    private function etat(string $camp): array {
        $etat = array();
        foreach(array_merge($this->lignes[$camp], $this->reserves[$camp]) as $unite){
            $type = $unite['type'];
            if(!isset($etat[$type])){
                $etat[$type] = array('nombre' => 0, 'vie' => $unite['vie'], 'maximum' => $unite['maximum']);
            }
            $etat[$type]['nombre']++;
            $etat[$type]['vie'] = min($etat[$type]['vie'], $unite['vie']);
        }
        return $etat;
    }

    private function noterEtape(string $phase): void {
        $etat = array(Combat::ATTAQUANT => $this->etat(Combat::ATTAQUANT), Combat::DEFENSEUR => $this->etat(Combat::DEFENSEUR));
        $this->etapes[] = array('phase' => $phase, 'texte' => $phase, 'notes' => $this->notes, 'valeurs' => array(), 'etat' => $etat, 'pertes' => $this->pertes);
        $this->notes = array();
    }

}
