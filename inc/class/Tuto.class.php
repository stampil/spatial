<?php

// One whole conquest with a fleet given ready: win the orbit, bring the shield down, land the troops.
class Tuto {

    const ETAPE_ORBITE = 0;
    const ETAPE_BOMBARDEMENT = 1;
    const ETAPE_DEBARQUEMENT = 2;
    const DIVISEUR_DUREES_DEMO = 5;
    const ESCORTE = array(Vaisseau::RESTRICTOR, Vaisseau::BOMBARDIER);
    const TROUPES_EMBARQUEES = 3;
    const CLE_ENVOYER = 'envoyer-';
    const CLE_VOYAGER_FLOTTE = 'voyager-flotte';
    const CLE_FLOTTE = 'flotte-';
    const CLE_PLANETE = 'planete-';
    const CLE_SYSTEME = 'systeme-';
    const CLE_GALAXIE = 'galaxie';
    const TITRE = 'Tutoriel · Conquête';
    const ORDRES_AU_COMBAT = array(
        self::ETAPE_ORBITE => 'Éliminez les chasseurs ennemis.',
        self::ETAPE_DEBARQUEMENT => 'Éliminez les défenseurs.',
    );
    const REFUS = 'Suivez d\'abord la consigne.';
    const EN_ROUTE = 'Rien à faire, amiral. Flotte en route';
    const COMBAT_OUVERT = 'Le combat vous attend, amiral.';
    const ETAPE_REUSSIE = 'Tutoriel : étape réussie.';
    const QUITTER = 'Quitter le tuto';
    const QUITTER_CONFIRMATION = 'Quitter le tutoriel et jouer librement ? Il ne reprendra pas.';
    // What the game still has to tell, written in the journal of a player who leaves the tutorial.
    const CONSEILS = array(
        'Conseil : certaines planètes ont un bonus. Il profite à leur gouverneur.',
        'Conseil : démolir un bâtiment libère son emplacement et rembourse '.Batiment::REFUND_PERCENT.ESPACE_INSECABLE.'% de son prix.',
        'Conseil : une planète rapporte 5 à 15'.ESPACE_INSECABLE.'cr/h selon sa taille, une ferme '.Batiment::FERME_INCOME.ESPACE_INSECABLE.'cr/h. Remplissez de fermes les emplacements libres.',
        'Conseil : au-delà de '.Planete::REVOLTE_TENUE.ESPACE_INSECABLE.'% de révolte, une planète ne rapporte plus rien et coûte des crédits. Des troupes l\'y retiennent, un diplomate la fige.',
        'Conseil : sans troupes ni diplomate, une planète passe aux Pirates à '.Planete::REVOLTE_PIRATE.ESPACE_INSECABLE.'% de révolte.',
        'Conseil : l\'académie forme des gouverneurs. Une planète apaisée change de nom dès qu\'un gouverneur y est affecté.',
        'Conseil : un diplomate rallie une planète libre sans combattre.',
        'Conseil : l\'usine légère produit les chasseurs et les barges, l\'académie forme les troupes, la station construit les gros vaisseaux.',
        'Conseil : un vaisseau de reconnaissance trouve de nouveaux systèmes et relève la fiche d\'une planète.',
        'Conseil : des vaisseaux réunis en flotte voyagent et combattent ensemble.',
        'Conseil : une frégate abat le canon d\'une planète, un Bombardier son bouclier.',
        'Conseil : un Restrictor, ou le puits de gravité d\'une station, empêche l\'ennemi de fuir.',
        'Conseil : une flotte abîmée se répare et se renfloue au-dessus d\'une de vos planètes.',
        'Conseil : un héros à bord renforce toute sa flotte.',
        'Conseil : un assassin élimine un gouverneur, un saboteur s\'en prend au bouclier et aux bâtiments, un chasseur de primes capture un perso ennemi.',
        'Conseil : chaque palier débloque de nouvelles unités. L\'Empire les achète à l\'académie, la Rébellion et les Pirates les volent avec un infiltrateur.',
    );

    // The fleet of the tutorial, loaded and ready to leave the birth planet.
    public static function armer(Joueur $joueur, Planete $mere): void {
        $barge = Vaisseau::creer($joueur, $mere->id, Vaisseau::BARGE, null);
        for($i = 0; $i < self::TROUPES_EMBARQUEES; $i++){
            Vaisseau::creer($joueur, $mere->id, Vaisseau::TROUPE, $barge);
        }
        $flotte = array($barge);
        foreach(self::ESCORTE as $type){
            $flotte[] = Vaisseau::creer($joueur, $mere->id, $type, null);
        }
        Flotte::creer($joueur, $mere, $flotte);
    }

    public static function avancer(Joueur $joueur): void {
        while($joueur->enTuto() && self::objectifAtteint($joueur)){
            self::passerALEtapeSuivante($joueur);
        }
    }

    private static function objectifAtteint(Joueur $joueur): bool {
        $cible = self::planeteCible($joueur);
        switch($joueur->etape_tuto){
            case self::ETAPE_ORBITE:
                return array_sum(Combat::defenseurs($cible)) === 0;
            case self::ETAPE_BOMBARDEMENT:
                return $cible->bouclier === 0;
            case self::ETAPE_DEBARQUEMENT:
                return $cible->gouverneur === $joueur->id;
        }
        return false;
    }

    private static function passerALEtapeSuivante(Joueur $joueur): void {
        $query = "UPDATE joueur SET etape_tuto=etape_tuto+1 WHERE id=? AND etape_tuto=?";
        MyPDO::getInstance()->query($query,$joueur->id,$joueur->etape_tuto);
        $avance = MyPDO::getInstance()->lastRowCount === 1;
        $joueur->load($joueur->id);
        if(!$avance){
            return;
        }
        if($joueur->enTuto()){
            Journal::ajouter($joueur->id, self::ETAPE_REUSSIE);
        }
        else{
            self::terminer($joueur);
        }
    }

    private static function terminer(Joueur $joueur): void {
        self::ouvrirLeJeu($joueur);
        (new Systeme($joueur->id_systeme_voisin))->annoncer($joueur, 'Système découvert');
        Tools::addMessage('Tutoriel terminé : '.self::planeteCible($joueur)->nom.' est à vous. '.self::phraseDuRevenu($joueur));
    }

    public static function quitter(Joueur $joueur): void {
        if(!$joueur->enTuto()){
            return;
        }
        MyPDO::getInstance()->query("UPDATE joueur SET etape_tuto=? WHERE id=?",Joueur::TUTO_END_STEP,$joueur->id);
        $joueur->load($joueur->id);
        self::ouvrirLeJeu($joueur);
        Tools::addMessage('Tutoriel quitté. '.self::phraseDuRevenu($joueur));
    }

    private static function ouvrirLeJeu(Joueur $joueur): void {
        $db = MyPDO::getInstance();
        $db->query("UPDATE joueur SET fin_tuto=? WHERE id=?",Tools::now(),$joueur->id);
        $db->query("UPDATE planete SET revolte_maj=? WHERE gouverneur=?",Tools::now(),$joueur->id);
        foreach(self::CONSEILS as $conseil){
            Journal::ajouter($joueur->id, $conseil);
        }
        (new Systeme(Decouverte::systemeDeDepart($joueur->id)))->annoncer($joueur, 'Votre système de départ');
    }

    private static function phraseDuRevenu(Joueur $joueur): string {
        return 'Revenu : '.sprintf('%+d', $joueur->revenuNet()).ESPACE_INSECABLE.'cr/h.';
    }

    private static function planeteCible(Joueur $joueur): Planete {
        $query = "SELECT id FROM planete WHERE id_systeme=? ORDER BY id LIMIT 1";
        return new Planete(MyPDO::getInstance()->query($query,$joueur->id_systeme_voisin)[0]->id);
    }

    public static function accelerer(int $secondes): int {
        return intdiv($secondes, self::DIVISEUR_DUREES_DEMO);
    }

    public static function trajetDeDemo(Joueur $joueur, int $idSysteme): bool {
        return $joueur->enTuto() && $idSysteme === $joueur->id_systeme_voisin;
    }

    // The objectives of the conquest, each one done or not.
    public static function objectifs(Joueur $joueur): array {
        $cible = self::planeteCible($joueur);
        $etape = $joueur->etape_tuto;
        return array(
            'Envoyer la flotte sur '.$cible->nomComplet() => $etape > self::ETAPE_ORBITE || array_sum(Vaisseau::escadre($cible->id, $joueur->id)) > 0,
            'Gagner l\'orbite' => $etape > self::ETAPE_ORBITE,
            'Abattre le bouclier' => $etape > self::ETAPE_BOMBARDEMENT,
            'Débarquer les troupes' => $etape > self::ETAPE_DEBARQUEMENT,
        );
    }

    // The HTML attribute that lets the arrow find an element.
    public static function cible(string $cle): string {
        return ' data-tuto="'.$cle.'"';
    }

    // The pages the step goes through, each with what the arrow points at and what the officer says there.
    private static function route(Joueur $joueur): array {
        $cible = self::planeteCible($joueur);
        if(Affrontement::enCoursSur($cible->id)){
            return array();
        }
        if($joueur->etape_tuto === self::ETAPE_ORBITE){
            return self::routeDOrbite($joueur, $cible);
        }
        if($joueur->etape_tuto === self::ETAPE_BOMBARDEMENT){
            return self::routeDOperation($cible, Combat::ACTION_BOMBARDER, 'Bombardez '.$cible->nomComplet().' : tant que son bouclier tient, nos troupes ne débarquent pas.');
        }
        return self::routeDOperation($cible, Combat::ACTION_DEBARQUER, 'La voie est libre. Débarquez les troupes sur '.$cible->nomComplet().' pour prendre la planète.');
    }

    private static function routeDOrbite(Joueur $joueur, Planete $cible): array {
        // While the fleet travels, the countdown waits on the map, where its move is drawn.
        if(self::arriveeSur($joueur, $cible) !== null){
            return array(self::niveau(Page::CARTE, null, self::EN_ROUTE));
        }
        if(array_sum(Vaisseau::escadre($cible->id, $joueur->id)) > 0){
            return self::routeDOperation($cible, Combat::ACTION_ENGAGER, 'L\'ennemi tient encore l\'orbite de '.$cible->nomComplet().'. Engagez le combat.');
        }
        $mere = new Planete(Planete::premiereGouvernee($joueur->id));
        $depart = self::surLaCarte($mere, self::CLE_ENVOYER.$cible->id.' '.self::CLE_VOYAGER_FLOTTE.' '.self::CLE_FLOTTE.$mere->id);
        $consigne = 'Bienvenue à bord, amiral. Envoyez la flotte prendre '.$cible->nomComplet().' : notre Restrictor empêchera ses défenseurs de fuir.';
        return array(
            self::niveau(Page::CARTE, $depart, $consigne, ordre: false),
            self::niveau(Page::CARTE, self::surLaCarte($cible, self::CLE_PLANETE.$cible->id), 'Choisissez '.$cible->nomComplet().' sur la carte.', ordre: true),
            self::niveau(Page::FLOTTES, self::CLE_VOYAGER_FLOTTE, $consigne),
        );
    }

    // The arrow leads to the window of the planet, and the buttons of the other pages work as well.
    private static function routeDOperation(Planete $cible, string $action, string $consigne): array {
        return array(
            self::niveau(Page::CARTE, self::surLaCarte($cible, $action.' '.self::CLE_PLANETE.$cible->id), $consigne),
            self::niveau(Page::FLOTTES, $action, $consigne),
            self::niveau(Page::PLANETE, $action, $consigne, $cible->id),
        );
    }

    // The galaxy button comes last: the arrow falls back on it only when the player opened another system.
    private static function surLaCarte(Planete $planete, string $cles): string {
        return $cles.' '.self::CLE_SYSTEME.$planete->id_systeme.' '.self::CLE_GALAXIE;
    }

    // "ordre" tells the map with a fleet in hand from the map without one; null accepts both.
    private static function niveau(string $page, ?string $cle, string $consigne, ?int $idPlanete = null, ?bool $ordre = null): array {
        return array('page' => $page, 'cle' => $cle, 'consigne' => $consigne, 'planete' => $idPlanete, 'ordre' => $ordre);
    }

    // The system the map opens on, null while a fleet crosses the galaxy or a battle waits.
    public static function systemeDeLEtape(Joueur $joueur): ?int {
        $route = self::route($joueur);
        if(count($route) === 0 || $route[0]['cle'] === null){
            return null;
        }
        foreach(explode(' ', $route[0]['cle']) as $cle){
            if(str_starts_with($cle, self::CLE_SYSTEME)){
                return (int) substr($cle, strlen(self::CLE_SYSTEME));
            }
        }
        return null;
    }

    private static function arriveeSur(Joueur $joueur, Planete $planete): ?string {
        $query = "SELECT MIN(arrivee) AS fin FROM vaisseau WHERE id_joueur=? AND id_destination=? AND arrivee IS NOT NULL";
        return MyPDO::getInstance()->query($query,$joueur->id,$planete->id)[0]->fin;
    }

    private static function estIci(array $niveau, string $page): bool {
        if($niveau['page'] !== $page){
            return false;
        }
        if($niveau['ordre'] !== null){
            return $niveau['ordre'] === isset($_GET['ordre']);
        }
        return $niveau['planete'] === null || (int) ($_GET['id_planete'] ?? 0) === $niveau['planete'];
    }

    public static function attributsFleche(Joueur $joueur, string $page): string {
        $route = self::route($joueur);
        if(count($route) === 0){
            return '';
        }
        $menu = ' data-tuto-menu="'.$route[0]['page'].'"';
        foreach($route as $niveau){
            if(self::estIci($niveau, $page)){
                // Standing where the tutorial waits leaves nothing to point at, not even the menu.
                return $niveau['cle'] === null ? '' : $menu.' data-tuto-cible="'.$niveau['cle'].'"';
            }
        }
        return $menu;
    }

    // What the officer says, and when what he waits for ends.
    public static function bulle(Joueur $joueur, string $page): array {
        $route = self::route($joueur);
        if(count($route) === 0){
            return array('consigne' => self::COMBAT_OUVERT, 'echeance' => null);
        }
        $echeance = self::arriveeSur($joueur, self::planeteCible($joueur));
        if($echeance !== null){
            return array('consigne' => self::EN_ROUTE, 'echeance' => $echeance);
        }
        return array('consigne' => self::consigneDeLaPage($route, $page), 'echeance' => null);
    }

    // The order of the page the player stands on; elsewhere, the first order of the step and the page to open.
    private static function consigneDeLaPage(array $route, string $page): string {
        foreach($route as $niveau){
            if(self::estIci($niveau, $page)){
                return $niveau['consigne'];
            }
        }
        return $route[0]['consigne'].' Ouvrez «'.ESPACE_INSECABLE.Page::MENU_JOUEUR[$route[0]['page']].ESPACE_INSECABLE.'».';
    }

    public static function refusAction(Joueur $joueur, string $page): ?string {
        if(!$joueur->enTuto() || !in_array($page, Page::ACTIONS, true)){
            return null;
        }
        return self::estLaConsigne($joueur, $page) ? null : self::REFUS;
    }

    // Whether the received form is what the step asks for.
    private static function estLaConsigne(Joueur $joueur, string $page): bool {
        $cles = array();
        foreach(self::route($joueur) as $niveau){
            $cles = array_merge($cles, explode(' ', (string) $niveau['cle']));
        }
        if($page === Page::COMBATTRE){
            return in_array(Page::texteRecu('action'), $cles, true);
        }
        return $page === Page::DEPLACER && in_array(self::CLE_PLANETE.Page::entierRecu('destination'), $cles, true);
    }

}
