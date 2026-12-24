<?php

// What the machine of a camp decides in one turn. Every order goes through the functions of a player, at his price.
class StrategieIa {

    const PERCENT = 100;
    const ACHATS_PAR_TOUR = 2;
    const UNITES_EN_FILE = 3;
    const CIBLES_ETUDIEES = 12;
    const AVANTAGE_POURCENT = 150;
    const FICHE_PERIMEE_SECONDES = 3600;
    const GARNISON_MINIMUM = 2;
    const FERMES_PAR_COLONIE = 3;
    const PLANETES_PAR_DIPLOMATE = 4;
    const COLONIES_PAR_ECLAIREUR = 5;
    const DIPLOMATES_MAXIMUM = 3;
    const COLONIES_PAR_BARGE = 4;
    const COLONIES_PAR_NIVEAU_DE_STATION = 3;
    const COLONIES_PAR_PALIER = 4;
    const VAISSEAUX_PAR_COLONIE = 2;
    const PREMIERE_FLOTTE = 4;
    const PALIER_DU_CENTRE = 2;
    // A planet without a governor counts as twice as far: the players come first.
    const ELOIGNEMENT_SANS_GOUVERNEUR = 2;
    const LIGNE = array(Vaisseau::CORVETTE, Vaisseau::FREGATE, Vaisseau::BOMBARDIER, Vaisseau::CROISEUR_LEGER, Vaisseau::CROISEUR_LOURD, Vaisseau::CAPITAL, Vaisseau::CUIRASSE, Vaisseau::SUPERCUIRASSE);
    const CONTRE_LE_CANON = array(Vaisseau::FREGATE, Vaisseau::CAPITAL);
    // It looks before it decides: a planet that no scout has seen is no candidate for anything.
    const SQL_SONDEE = "p.id IN (SELECT id_planete FROM analyse_planete WHERE id_joueur=?)";
    const BATIMENT = 'batiment';
    const UNITE = 'unite';
    const PERSO = 'perso';
    const STATION = 'station';
    const PALIER = 'palier';

    private MyPDO $bdd;
    private Joueur $ia;
    private array $colonies;
    private Planete $capitale;
    private array $systemesConnus;

    public function __construct(Joueur $ia) {
        $this->bdd = MyPDO::getInstance();
        $this->ia = $ia;
        $this->systemesConnus = array_map(fn($systeme) => $systeme->id, Systeme::listeVisibles($ia->id));
        $this->recompter();
    }

    public function jouer(): void {
        $this->briserLesBlocus();
        $this->rappelerLesTransports();
        foreach(Perso::liste($this->ia) as $ligne){
            $this->diriger(new Perso((int) $ligne->id));
        }
        $this->rassembler();
        foreach(Flotte::flottesDe($this->ia->id) as $flotte){
            $this->mener($flotte);
        }
        $this->eclairer();
        $this->depenser();
    }

    // The capital is the colony that builds the most: everything the fleet needs comes from there.
    private function recompter(): void {
        $this->ia->load($this->ia->id);
        $this->colonies = Planete::coloniesDe($this->ia->id);
        $this->capitale = $this->colonies[0];
        foreach($this->colonies as $colonie){
            if($this->usines($colonie) > $this->usines($this->capitale)){
                $this->capitale = $colonie;
            }
        }
    }

    private function usines(Planete $planete): int {
        return $planete->nombre(Batiment::USINE_LEGERE) + $planete->station_niveau;
    }

    private function briserLesBlocus(): void {
        foreach($this->colonies as $colonie){
            if($colonie->sousBlocus()){
                Combat::engager($this->ia, $colonie);
            }
        }
    }

    // ---- The planets it knows

    // The nearest first. The first system of a player still in the tutorial is left to him.
    private function planetesConnues(Planete $depuis, string $condition, array $valeurs): array {
        $marques = MyPDO::marques($this->systemesConnus);
        $eloignement = "POW(s.x-?, 2)+POW(s.y-?, 2)";
        $query = "SELECT p.id FROM planete p JOIN systeme s ON s.id=p.id_systeme
            WHERE p.id_systeme IN ($marques) AND p.detruite=0 AND p.gouverneur<>?
            AND p.id_systeme NOT IN (SELECT id_systeme_voisin FROM joueur WHERE etape_tuto<? AND id_systeme_voisin IS NOT NULL)
            AND " . $condition . "
            ORDER BY ($eloignement)*IF(p.gouverneur=0, ?, 1), p.id LIMIT " . self::CIBLES_ETUDIEES;
        $connues = array($this->ia->id, Joueur::TUTO_END_STEP);
        $ordre = array($depuis->systeme->x, $depuis->systeme->y, self::ELOIGNEMENT_SANS_GOUVERNEUR ** 2);
        $lignes = $this->bdd->query($query,...array_merge($this->systemesConnus, $connues, $valeurs, $ordre));
        return array_map(fn($ligne) => new Planete((int) $ligne->id), $lignes);
    }

    // The planets held by a rival, player or machine, that a scout has seen.
    private function planetesRivales(Planete $depuis): array {
        $rivales = $this->planetesConnues($depuis, "p.id_camp IS NOT NULL AND (p.gouverneur<>0 OR p.id_camp<>?) AND " . self::SQL_SONDEE, array($this->ia->id_camp, $this->ia->id));
        return array_values(array_filter($rivales, fn($planete) => $planete->raisonInattaquable($this->ia) === null));
    }

    private function planetesARallier(Planete $depuis): array {
        return $this->planetesConnues($depuis, "p.gouverneur=0 AND p.id_camp IS NULL AND p.pnj_endurance IS NULL AND " . self::SQL_SONDEE, array($this->ia->id));
    }

    // The governors the easiest to remove first.
    private function planetesAGouverneur(Planete $depuis): array {
        $condition = "p.pnj_endurance IS NOT NULL AND (p.id_camp IS NULL OR p.id_camp<>?) AND " . self::SQL_SONDEE;
        $planetes = $this->planetesConnues($depuis, $condition, array($this->ia->id_camp, $this->ia->id));
        usort($planetes, fn($premiere, $seconde) => $premiere->pnj_endurance <=> $seconde->pnj_endurance);
        return $planetes;
    }

    // ---- The characters

    private function diriger(Perso $perso): void {
        if($perso->peutDescendre()){
            $perso->descendre();
            $perso = new Perso($perso->id);
        }
        if(!$perso->canAct() || $this->confierUneMission($perso)){
            return;
        }
        $destination = $this->prochaineEscale($perso);
        if($destination !== null && $perso->embarquer() === null){
            Vaisseau::ordonner($this->ia, $perso->sur_planete, $destination, array(Vaisseau::TRANSPORT_PERSO => 1), array(), array());
        }
    }

    // A transport whose passenger is gone comes back for the next one.
    private function rappelerLesTransports(): void {
        $query = "SELECT v.id_planete, COUNT(*) AS nombre FROM vaisseau v
            WHERE v.id_joueur=? AND v.type=? AND v.arrivee IS NULL AND v.id_planete<>?
            AND v.id_planete NOT IN (SELECT sur_planete FROM perso WHERE id_joueur=?)
            GROUP BY v.id_planete";
        foreach($this->bdd->query($query,$this->ia->id,Vaisseau::TRANSPORT_PERSO,$this->capitale->id,$this->ia->id) as $ligne){
            Vaisseau::ordonner($this->ia, new Planete((int) $ligne->id_planete), $this->capitale, array(Vaisseau::TRANSPORT_PERSO => (int) $ligne->nombre), array(), array());
        }
    }

    private function confierUneMission(Perso $perso): bool {
        $planete = new Planete($perso->sur_planete->id);
        if($planete->gouverneur === $this->ia->id){
            return $this->estARassurer($planete) && $perso->startDiplomatie(Perso::ACTION_APAISER) === null;
        }
        if($planete->raisonInattaquable($this->ia) !== null){
            return false;
        }
        if($planete->pnj_endurance !== null){
            return $perso->assassinerGouverneur() === null;
        }
        if($planete->id_camp === null){
            return $perso->startDiplomatie(Perso::ACTION_CONQUETE) === null;
        }
        return $perso->voler() === null || $perso->saboter(Batiment::BOUCLIER_PLANETAIRE) === null || $perso->commencerSabotageBouclier() === null;
    }

    private function estARassurer(Planete $planete): bool {
        return $planete->perc_revolte >= Planete::REVOLTE_ALERTE;
    }

    private function coloniesARassurer(): array {
        return array_filter($this->colonies, fn($colonie) => $this->estARassurer($colonie));
    }

    private function prochaineEscale(Perso $perso): ?Planete {
        $visees = $this->bdd->query("SELECT DISTINCT COALESCE(id_destination, sur_planete) AS id FROM perso WHERE id_joueur=? AND id<>?",$this->ia->id,$perso->id);
        $occupees = array_map('intval', array_column($visees, 'id'));
        $occupees[] = $perso->sur_planete->id;
        foreach($this->escalesPossibles($perso) as $planete){
            if(!in_array($planete->id, $occupees, true)){
                return $planete;
            }
        }
        return null;
    }

    private function escalesPossibles(Perso $perso): array {
        $escales = array();
        $depart = $perso->sur_planete;
        if($perso->peut(Perso::ROLE_DIPLOMATE)){
            $escales = $this->coloniesARassurer();
            array_push($escales, ...$this->planetesARallier($depart));
        }
        if($perso->peut(Perso::ROLE_ASSASSIN)){
            array_push($escales, ...$this->planetesAGouverneur($depart));
        }
        if($perso->peut(Perso::ROLE_INFILTRATEUR) && Technologie::vole($this->ia)){
            array_push($escales, ...array_filter($this->planetesRivales($depart), fn($planete) => $perso->volPossible($planete)));
        }
        if($perso->peut(Perso::ROLE_SABOTEUR)){
            array_push($escales, ...array_filter($this->planetesRivales($depart), fn($planete) => $planete->nb_bouclier_planetaire > 0));
        }
        return $escales;
    }

    // ---- The fleets

    // The nearest planet that this fleet would win, on the word of the scouts.
    private function choisirUneCible(Flotte $flotte): ?Planete {
        foreach($this->planetesRivales($this->capitale) as $planete){
            if($planete->pnj_endurance === null && $planete->nb_bouclier_planetaire === 0 && $this->peutVaincre($flotte, $planete)){
                return $planete;
            }
        }
        return null;
    }

    // A fleet strikes where it stands as long as it can, then comes home to load the next assault.
    private function mener(Flotte $flotte): void {
        $idPlanete = $flotte->planeteAuRepos();
        if($idPlanete === null || Affrontement::enCoursSur($idPlanete)){
            return;
        }
        if($idPlanete === $this->capitale->id){
            $this->lancerLAssaut($flotte);
            return;
        }
        $planete = new Planete($idPlanete);
        if($planete->gouverneur === $this->ia->id || !$this->frapper($planete)){
            $flotte->deplacer($this->ia, $this->capitale);
        }
    }

    // Returns false when nothing more can be done there.
    private function frapper(Planete $planete): bool {
        if(Combat::raisonPasDEngager($this->ia, $planete) === null){
            return Combat::engager($this->ia, $planete) === null;
        }
        if(Combat::raisonPasDeBombardement($this->ia, $planete) === null){
            return Combat::bombarder($this->ia, $planete) === null;
        }
        return Combat::debarquer($this->ia, $planete) === null;
    }

    private function lancerLAssaut(Flotte $flotte): void {
        $this->chargerLesBarges($flotte);
        $cible = $this->choisirUneCible($flotte);
        if($cible === null){
            $this->patrouiller($flotte);
            return;
        }
        $flotte->deplacer($this->ia, $cible);
    }

    // A fleet with nobody to beat goes and guards a colony of another system; a damaged one stays at the yard.
    private function patrouiller(Flotte $flotte): void {
        $lointaines = array_values(array_filter($this->colonies, fn($colonie) => $colonie->id_systeme !== $this->capitale->id_systeme));
        $degats = array_sum(array_column($flotte->vaisseaux(), 'degats'));
        if(count($lointaines) > 0 && $degats === 0){
            $flotte->deplacer($this->ia, $lointaines[random_int(0, count($lointaines) - 1)]);
        }
    }

    private function chargerLesBarges(Flotte $flotte): void {
        $reserve = $this->troupesDisponibles();
        foreach($flotte->vaisseaux() as $vaisseau){
            $place = Vaisseau::placeLibre($vaisseau->type, Vaisseau::CAPACITE_TROUPES, $this->ia->id_camp, Vaisseau::embarques((int) $vaisseau->id));
            $nombre = min($place, $reserve);
            if($nombre > 0){
                $nombres = array_fill_keys(array_keys(Vaisseau::CAPACITES_EMBARQUABLES), 0);
                $nombres[Vaisseau::TROUPE] = $nombre;
                if(Vaisseau::embarquer($this->ia, (int) $vaisseau->id, $nombres) === null){
                    $reserve -= $nombre;
                }
            }
        }
    }

    // What the capital can spare once its garrison is counted.
    private function troupesDisponibles(): int {
        $enStock = Vaisseau::stockLibre($this->capitale->id, $this->ia->id)[Vaisseau::TROUPE] ?? 0;
        return max(0, min($enStock, $enStock + $this->capitale->troupes - $this->garnisonVoulue($this->capitale)));
    }

    private function garnisonVoulue(Planete $planete): int {
        return max(self::GARNISON_MINIMUM, $planete->garnisonRequise());
    }

    private function peutVaincre(Flotte $flotte, Planete $cible): bool {
        $fiche = $this->ficheAJour($cible);
        if($fiche === null){
            return false;
        }
        $composition = $flotte->composition();
        if($fiche['bouclier'] > 0 && !isset($composition[Vaisseau::BOMBARDIER])){
            return false;
        }
        if($fiche['canon'] > 0 && count(array_intersect(self::CONTRE_LE_CANON, array_keys($composition))) === 0){
            return false;
        }
        $miennes = $flotte->forces();
        foreach(Analyse::forces($fiche, $cible->id_camp) as $theatre => $force){
            if($force === null || $miennes[$theatre] === 0 || $miennes[$theatre] * self::PERCENT < $force * self::AVANTAGE_POURCENT){
                return false;
            }
        }
        return true;
    }

    private function ficheAJour(Planete $planete): ?array {
        $fiche = Analyse::derniere($this->ia->id, $planete->id);
        if($fiche === null || strtotime($fiche['le']) < time() - dureeDuJeu(self::FICHE_PERIMEE_SECONDES)){
            return null;
        }
        return $fiche;
    }

    // The new ships of the capital join the fleet that waits there, or make a new one.
    private function rassembler(): void {
        $marques = MyPDO::marques($this->typesDAssaut());
        $query = "SELECT id FROM vaisseau WHERE id_joueur=? AND id_planete=? AND arrivee IS NULL AND id_flotte IS NULL AND type IN ($marques)";
        $nouveaux = array_map('intval', array_column($this->bdd->query($query,$this->ia->id,$this->capitale->id,...$this->typesDAssaut()), 'id'));
        if(count($nouveaux) === 0){
            return;
        }
        $flottes = Flotte::flottesDe($this->ia->id);
        foreach($flottes as $flotte){
            if($flotte->planeteAuRepos() === $this->capitale->id){
                $anciens = array_map('intval', array_column($flotte->vaisseaux(), 'id'));
                $flotte->recomposer(array_merge($anciens, $nouveaux));
                return;
            }
        }
        // The new ships wait for the fleet that is out: a single large fleet storms better than several small ones.
        if(count($flottes) === 0 && count($nouveaux) >= Flotte::VAISSEAUX_MINIMUM){
            Flotte::creer($this->ia, $this->capitale, $nouveaux);
        }
    }

    private function typesDAssaut(): array {
        return array_merge(self::LIGNE, array(Vaisseau::BARGE));
    }

    // Each scout goes from planet to planet; it comes home when every report is up to date.
    private function eclairer(): void {
        $query = "SELECT id_planete FROM vaisseau WHERE id_joueur=? AND type=? AND arrivee IS NULL ORDER BY id";
        foreach($this->bdd->query($query,$this->ia->id,Vaisseau::RECONNAISSANCE) as $eclaireur){
            $depart = new Planete((int) $eclaireur->id_planete);
            $destination = $this->planeteASonder($depart) ?? $this->capitale;
            if($destination->id !== $depart->id){
                Vaisseau::ordonner($this->ia, $depart, $destination, array(Vaisseau::RECONNAISSANCE => 1), array(), array());
            }
        }
    }

    // A free planet is looked at once, the others again when their report gets old. Two scouts never go to the same one.
    private function planeteASonder(Planete $depart): ?Planete {
        $condition = "p.id<>? AND (p.id_camp IS NULL OR p.gouverneur<>0 OR p.id_camp<>?)
            AND p.id NOT IN (SELECT id_planete FROM analyse_planete WHERE id_joueur=? AND (p.id_camp IS NULL OR analyse_le>?))
            AND p.id NOT IN (SELECT id_destination FROM vaisseau WHERE id_joueur=? AND type=? AND id_destination IS NOT NULL)";
        $limite = Tools::formatDate(time() - dureeDuJeu(self::FICHE_PERIMEE_SECONDES));
        $valeurs = array($depart->id, $this->ia->id_camp, $this->ia->id, $limite, $this->ia->id, Vaisseau::RECONNAISSANCE);
        return $this->planetesConnues($depart, $condition, $valeurs)[0] ?? null;
    }

    // ---- The purse

    // The first wish it cannot pay stops the purchases: it saves for it.
    private function depenser(): void {
        for($achat = 0; $achat < self::ACHATS_PAR_TOUR; $achat++){
            $this->recompter();
            if(!$this->exaucerUnSouhait()){
                return;
            }
        }
    }

    private function exaucerUnSouhait(): bool {
        foreach($this->souhaits() as $souhait){
            if(!$this->estPossible($souhait)){
                continue;
            }
            if($this->prix($souhait) > $this->ia->credits){
                return false;
            }
            if($this->commander($souhait) === null){
                return true;
            }
        }
        return false;
    }

    private static function souhait(string $genre, Planete $planete, string $quoi = ''): array {
        return array('genre' => $genre, 'planete' => $planete, 'quoi' => $quoi);
    }

    // What is still missing, the most urgent first. Its ambitions grow with its colonies.
    private function souhaits(): array {
        $colonies = count($this->colonies);
        return array_merge(
            $this->souhaitsDeDepart(),
            $this->souhaitsDEscorte(),
            $this->souhaitsDEquipage(),
            $this->souhaitsDeFermes(1),
            $this->souhaitsDeFlotte(1, 1, self::PREMIERE_FLOTTE),
            $this->souhaitsDeFermes(self::FERMES_PAR_COLONIE),
            $this->souhaitsDeGarnison(),
            $this->souhaitsDeProgres(1 + intdiv($colonies, self::COLONIES_PAR_PALIER)),
            $this->souhaitsDeFlotte(1 + intdiv($colonies, self::COLONIES_PAR_NIVEAU_DE_STATION), 1 + intdiv($colonies, self::COLONIES_PAR_BARGE), self::PREMIERE_FLOTTE + $colonies * self::VAISSEAUX_PAR_COLONIE)
        );
    }

    // The first credits go to what brings more of them: a farm, then a scout and a transport to rally the free planets around.
    private function souhaitsDeDepart(): array {
        return array_merge(
            $this->batir($this->capitale, Batiment::USINE_LEGERE, 1),
            $this->batir($this->capitale, Batiment::FERME, 1),
            $this->armer(Vaisseau::RECONNAISSANCE, 1),
            $this->armer(Vaisseau::TRANSPORT_PERSO, 1)
        );
    }

    // The smallest fleet there is, to be seen between its systems long before it can storm anybody.
    private function souhaitsDEscorte(): array {
        return array_merge($this->souhaitsDeStation(1), $this->armer(Vaisseau::CORVETTE, Flotte::VAISSEAUX_MINIMUM));
    }

    private function souhaitsDeStation(int $niveau): array {
        if($this->capitale->station_niveau < min(Station::NIVEAU_MAX, $niveau)){
            return array(self::souhait(self::STATION, $this->capitale));
        }
        return array();
    }

    private function souhaitsDeFermes(int $parColonie): array {
        $souhaits = array();
        foreach($this->colonies as $colonie){
            array_push($souhaits, ...$this->batir($colonie, Batiment::FERME, $parColonie));
        }
        return $souhaits;
    }

    // What the scouts have found decides who is hired: nobody to rally or to remove, no expansion.
    private function souhaitsDEquipage(): array {
        $aConvaincre = count($this->planetesARallier($this->capitale)) + count($this->coloniesARassurer());
        $diplomates = min(self::DIPLOMATES_MAXIMUM, (int) ceil($aConvaincre / self::PLANETES_PAR_DIPLOMATE));
        $souhaits = array_merge(
            $this->armer(Vaisseau::RECONNAISSANCE, 1 + intdiv(count($this->colonies), self::COLONIES_PAR_ECLAIREUR)),
            $this->batir($this->capitale, Batiment::ACADEMIE, 1),
            $this->engager(Perso::ROLE_DIPLOMATE, $diplomates)
        );
        if(count($this->planetesAGouverneur($this->capitale)) > 0){
            array_push($souhaits, ...$this->engager(Perso::ROLE_ASSASSIN, 1));
        }
        if(Technologie::vole($this->ia)){
            array_push($souhaits, ...$this->engager(Perso::ROLE_INFILTRATEUR, 1));
        }
        array_push($souhaits, ...$this->armer(Vaisseau::TRANSPORT_PERSO, count(Perso::liste($this->ia))));
        return $souhaits;
    }

    // Each colony trains the troops that hold it.
    private function souhaitsDeGarnison(): array {
        $souhaits = array();
        foreach($this->colonies as $colonie){
            array_push($souhaits, ...$this->batir($colonie, Batiment::ACADEMIE, 1));
            array_push($souhaits, ...$this->entrainer($colonie, $this->garnisonVoulue($colonie)));
        }
        return $souhaits;
    }

    private function souhaitsDeFlotte(int $niveauDeStation, int $barges, int $navires): array {
        $souhaits = $this->souhaitsDeStation($niveauDeStation);
        $troupes = $barges * Vaisseau::capacite(Vaisseau::BARGE, Vaisseau::CAPACITE_TROUPES, $this->ia->id_camp);
        array_push($souhaits, ...$this->armer(Vaisseau::BARGE, $barges));
        array_push($souhaits, ...$this->entrainer($this->capitale, $troupes + $this->garnisonVoulue($this->capitale)));
        $navire = $this->navireManquant($navires);
        if($navire !== null){
            $souhaits[] = self::souhait(self::UNITE, $this->capitale, $navire);
        }
        return $souhaits;
    }

    private function souhaitsDeProgres(int $palier): array {
        $souhaits = $this->engager(Perso::ROLE_SABOTEUR, 1);
        if(Technologie::achete($this->ia) && $this->ia->palier < min(Technologie::PALIER_MAX, $palier) && Commande::enCours($this->ia, Commande::PALIER) === null){
            $souhaits[] = self::souhait(self::PALIER, $this->capitale);
        }
        if($this->ia->palier >= self::PALIER_DU_CENTRE){
            array_push($souhaits, ...$this->batir($this->capitale, Batiment::CENTRE_RECHERCHE, 1));
        }
        return $souhaits;
    }

    private function batir(Planete $planete, string $batiment, int $voulus): array {
        $prevus = $planete->nombre($batiment) + $planete->nombreEnConstruction($batiment);
        return $prevus < $voulus ? array(self::souhait(self::BATIMENT, $planete, $batiment)) : array();
    }

    private function armer(string $type, int $voulus): array {
        return $this->nombreDe($type) < $voulus ? array(self::souhait(self::UNITE, $this->capitale, $type)) : array();
    }

    // The troops of the other colonies hold them: they never count for the next landing.
    private function entrainer(Planete $planete, int $voulues): array {
        $prevues = $planete->garnison() + Vaisseau::nombreEnProduction($planete->id, Batiment::ACADEMIE);
        return $prevues < $voulues ? array(self::souhait(self::UNITE, $planete, Vaisseau::TROUPE)) : array();
    }

    private function engager(string $role, int $voulus): array {
        $enPoste = count(array_filter(Perso::liste($this->ia), fn($ligne) => $ligne->role === $role));
        return $enPoste < $voulus ? array(self::souhait(self::PERSO, $this->capitale, $role)) : array();
    }

    // The ship of the line it can build and owns the least of, until the fleet is large enough.
    private function navireManquant(int $voulus): ?string {
        $total = 0;
        $choix = null;
        $moindre = PHP_INT_MAX;
        foreach(self::LIGNE as $type){
            $nombre = $this->nombreDe($type);
            $total += $nombre;
            if($nombre < $moindre && $this->estPossible(self::souhait(self::UNITE, $this->capitale, $type))){
                $choix = $type;
                $moindre = $nombre;
            }
        }
        return $total < $voulus ? $choix : null;
    }

    private function nombreDe(string $type): int {
        $possedes = $this->bdd->compter("SELECT COUNT(*) AS nombre FROM vaisseau WHERE id_joueur=? AND type=?",$this->ia->id,$type);
        return $possedes + $this->bdd->compter("SELECT COUNT(*) AS nombre FROM production WHERE id_joueur=? AND type=?",$this->ia->id,$type);
    }

    // Everything but the price: an order that would be refused must not make it save for ever.
    private function estPossible(array $souhait): bool {
        $planete = $souhait['planete'];
        $quoi = $souhait['quoi'];
        return match($souhait['genre']){
            self::BATIMENT => $planete->accueille($quoi) && $planete->placesPour($quoi) > 0 && Batiment::palierRequis($quoi) <= $this->ia->palier,
            self::UNITE => $this->peutProduire($planete, $quoi),
            self::PERSO => $planete->nombre(Batiment::ACADEMIE) > 0 && Perso::recrutable($quoi, $this->ia->id_camp) && Commande::enCours($this->ia, Commande::PERSO, $quoi, $planete) === null,
            self::STATION => $planete->station_fin === null && !$planete->sousBlocus(),
            self::PALIER => Technologie::seRechercheSur($planete, $this->ia->palier + 1),
        };
    }

    private function peutProduire(Planete $planete, string $type): bool {
        $usine = Vaisseau::CATALOGUE[$type]['usine'];
        if(!Vaisseau::estPermis($type, $this->ia->id_camp) || $planete->nombre($usine) === 0 || $planete->sousBlocus()){
            return false;
        }
        if(Vaisseau::niveauManquant($this->ia, $planete, $type) || Vaisseau::nombreEnProduction($planete->id, $usine) >= self::UNITES_EN_FILE * $planete->nombre($usine)){
            return false;
        }
        return Effectif::limiter($this->ia, $type, 1) === 1;
    }

    private function prix(array $souhait): int {
        $planete = $souhait['planete'];
        $quoi = $souhait['quoi'];
        return match($souhait['genre']){
            self::BATIMENT => $planete->prixLocal($this->ia, Batiment::CATALOGUE[$quoi]['prix']),
            self::UNITE => $planete->prixLocal($this->ia, $this->ia->prixVaisseau($quoi)),
            self::PERSO => $planete->prixLocal($this->ia, $this->ia->prixRole($quoi)),
            self::STATION => $planete->prixLocal($this->ia, Station::PRIX[$planete->station_niveau + 1]),
            self::PALIER => Technologie::prixDuSuivant($this->ia),
        };
    }

    private function commander(array $souhait): ?string {
        $planete = $souhait['planete'];
        $quoi = $souhait['quoi'];
        return match($souhait['genre']){
            self::BATIMENT => $planete->construire($this->ia, $quoi, 1),
            self::UNITE => Vaisseau::produire($this->ia, $planete, $quoi, 1),
            self::PERSO => $planete->recruter($this->ia, $quoi, ''),
            self::STATION => Station::ameliorer($this->ia, $planete),
            self::PALIER => Technologie::acheter($this->ia, $planete),
        };
    }

}
