<?php

class Carte {

    const STATUT_MIEN = 'Votre colonie';
    const STATUT_LIBRE = 'Libre';
    const STATUT_OCCUPE = 'Occupée';
    const STATUT_DETRUITE = 'Détruite';
    const FLOTTE_INCONNUE = 'Flotte inconnue';

    public static function donnees(Joueur $joueur): array {
        $camps = array();
        foreach(Camp::liste() as $camp){
            $camps[$camp->id] = $camp;
        }
        $systemes = self::systemesVisibles($joueur);

        $analyses = Analyse::toutes($joueur->id);
        $insigne = new Insigne($joueur, $analyses);
        $enRoute = self::enRoute($joueur, $systemes);
        $stocks = self::stocks($joueur, $systemes, $systemes);
        $flottes = self::flottes($joueur, $systemes, $systemes);
        $donnees = array(
            'maintenant' => time(),
            'base' => self::systemeDeBase($joueur),
            'systemes' => array(),
            'soleils' => self::soleils(),
            'routes' => self::routes($joueur, $systemes),
            'stocks' => $stocks,
            'sansHyperespace' => Modele::sansHyperespace($joueur->id_camp),
            'flottes' => $flottes,
            'enRoute' => $enRoute,
            'chemins' => self::chemins(array_merge($stocks, $flottes), $systemes),
            'autresTrajets' => self::autresTrajets($joueur, $systemes),
            'armes' => self::armesUltimes($systemes),
            'enRouteLibelle' => quantite('deplacement', 'deplacements', count($enRoute)),
            'suivreLesVoyages' => $joueur->enTuto(),
            'formes' => Insigne::FORMES,
            'fenetres' => Insigne::LEGENDES,
            'portraitArme' => Vue::cheminVaisseau(Vaisseau::ARME_ULTIME, Camp::EMPIRE),
        );
        foreach($systemes as $systeme){
            array_push($donnees['systemes'], self::systeme($joueur, $systeme, $camps, $analyses, $insigne));
        }
        return $donnees;
    }

    private static function systemesVisibles(Joueur $joueur): array {
        $systemes = array();
        foreach(Systeme::listeVisibles($joueur->id) as $systeme){
            $systemes[$systeme->id] = $systeme;
        }
        return $systemes;
    }

    private static function soleils(): array {
        $soleils = array();
        foreach(Systeme::ETOILES as $etoile => $lumiere){
            $soleils[$etoile] = array(
                'lumiere' => $lumiere,
                'coeur' => Vue::cheminSoleil($etoile),
                'laves' => array(Vue::cheminSoleil($etoile.'-lave-1'), Vue::cheminSoleil($etoile.'-lave-2')),
            );
        }
        return $soleils;
    }

    private static function routes(Joueur $joueur, array $systemes): array {
        $routes = array();
        foreach(Route::toutes() as $route){
            $de = (int) $route->id_systeme_a;
            $vers = (int) $route->id_systeme_b;
            if(isset($systemes[$de], $systemes[$vers])){
                $routes[] = array('de' => $de, 'vers' => $vers, 'tenue' => Route::estTenue($joueur, $de, $vers));
            }
        }
        return $routes;
    }

    public static function ordreDeLaRequete(Joueur $joueur, array $requete): ?array {
        if(!isset($requete['ordre'])){
            return null;
        }
        $ordre = array('planete' => (int) $requete['ordre'], 'nombres' => array(), 'flottes' => array(), 'vaisseau' => null, 'libelle' => '');
        if(isset($requete['vaisseau'])){
            $query = "SELECT id, type, nom FROM vaisseau WHERE id=? AND id_joueur=? AND nom IS NOT NULL";
            $lignes = MyPDO::getInstance()->query($query,(int) $requete['vaisseau'],$joueur->id);
            if(count($lignes) === 0){
                return null;
            }
            $ordre['vaisseau'] = (int) $lignes[0]->id;
            $ordre['nombres'][$lignes[0]->type] = 1;
            $ordre['libelle'] = $lignes[0]->nom;
        }
        elseif(isset($requete['flotte'])){
            $flotte = new Flotte((int) $requete['flotte']);
            if($flotte->id_joueur !== $joueur->id){
                return null;
            }
            $ordre['flottes'] = array($flotte->id);
            $ordre['libelle'] = $flotte->nom;
        }
        elseif(isset($requete['type']) && is_string($requete['type']) && isset(Vaisseau::CATALOGUE[$requete['type']])){
            $ordre['nombres'][$requete['type']] = max(1, (int) ($requete['nombre'] ?? 1));
            $ordre['libelle'] = $ordre['nombres'][$requete['type']].' × '.Vaisseau::CATALOGUE[$requete['type']]['nom'];
        }
        else{
            return null;
        }
        return $ordre;
    }

    private static function systemeDeBase(Joueur $joueur): ?int {
        $idPlanete = Planete::premiereGouvernee($joueur->id);
        if($idPlanete !== null){
            return (new Planete($idPlanete))->id_systeme;
        }
        $planete = $joueur->giveMainPerso()->sur_planete;
        return $planete === null ? null : $planete->id_systeme;
    }

    private static function systeme(Joueur $joueur, Systeme $systeme, array $camps, array $analyses, Insigne $insigne): array {
        $couleur = null;
        $nomDuCamp = Camp::SANS_CAMP_NOM;
        $idCamp = $systeme->getIdCampPour($joueur);
        if($idCamp !== null){
            $couleur = $camps[$idCamp]->couleur;
            $nomDuCamp = $camps[$idCamp]->nom;
        }
        $planetes = array();
        $moi = false;
        foreach($systeme->planetes as $planete){
            if((int) $planete->gouverneur === $joueur->id){
                $moi = true;
            }
            $planetes[] = self::planete($joueur, $planete, $camps, $analyses, $insigne);
        }
        return array(
            'id' => $systeme->id,
            'nom' => $systeme->nom,
            'x' => $systeme->x,
            'y' => $systeme->y,
            'couleur' => $couleur,
            'etoile' => $systeme->etoile(),
            'camp' => $nomDuCamp,
            'moi' => $moi,
            'planetes' => $planetes,
        );
    }

    private static function planete(Joueur $joueur, object $planete, array $camps, array $analyses, Insigne $insigne): array {
        $campPlanete = Planete::campApparent($joueur, (int) $planete->id, $planete->id_camp);
        $campVisible = $planete->id_camp === null || $campPlanete !== null;
        $moi = $planete->gouverneur === $joueur->id;
        $couleur = $campPlanete === null ? Camp::SANS_CAMP_COULEUR : $camps[$campPlanete]->couleur;
        return array(
            'id' => (int) $planete->id,
            'nom' => $planete->nom,
            'x' => $planete->x,
            'y' => $planete->y,
            'couleur' => $couleur,
            'statut' => self::statut($joueur, $planete, $campVisible),
            'moi' => $moi,
            'diametre' => Planete::diametreAffiche($planete->slot),
            'texture' => Planete::cheminTextureDe($planete->id, (bool) $planete->detruite),
            'exploree' => $moi || isset($analyses[$planete->id]),
            'insignes' => $insigne->autourDe($planete, $campPlanete),
        );
    }

    // A planet whose camp is hidden from the player looks free.
    private static function statut(Joueur $joueur, object $planete, bool $campVisible): string {
        if((bool) $planete->detruite){
            return self::STATUT_DETRUITE;
        }
        $gouverneur = (int) $planete->gouverneur;
        if($gouverneur === $joueur->id){
            return self::STATUT_MIEN;
        }
        if($gouverneur !== 0 && $campVisible){
            return self::STATUT_OCCUPE;
        }
        return self::STATUT_LIBRE;
    }

    private static function secondes(Joueur $joueur, Planete $depart, array $types, array $destinations): array {
        $secondes = array();
        foreach($destinations as $destination){
            if($destination->id !== $depart->id_systeme){
                $base = Route::longueur($depart->id_systeme, $destination->id) * Vaisseau::TRAJET_SECONDES_PAR_UNITE;
                $reduction = $depart->reductionTrajet($joueur, $destination->id);
                $secondes[$destination->id] = self::dureeMaximale($types, $base, $reduction, Tuto::trajetDeDemo($joueur, $destination->id));
            }
        }
        return $secondes;
    }

    private static function secondesLocales(Joueur $joueur, Planete $depart, array $types): array {
        $reduction = $depart->reductionTrajet($joueur, $depart->id_systeme);
        $secondes = array();
        foreach($depart->systeme->planetes as $destination){
            if($destination->id !== $depart->id){
                $base = Planete::secondesEntre($depart->x, $depart->y, $destination->x, $destination->y);
                $secondes[$destination->id] = self::dureeMaximale($types, $base, $reduction, Tuto::trajetDeDemo($joueur, $destination->id_systeme));
            }
        }
        return $secondes;
    }

    private static function dureeMaximale(array $types, int $baseSecondes, int $reduction, bool $demo): int {
        $duree = 0;
        foreach($types as $type){
            $duree = max($duree, Vaisseau::dureeEntre($type, $baseSecondes, $reduction, $demo));
        }
        return $duree;
    }

    private static function stocks(Joueur $joueur, array $systemes, array $destinations): array {
        $stocks = array();
        foreach(Vaisseau::posees($joueur->id) as $planeteId => $types){
            $planete = new Planete($planeteId);
            if(!isset($systemes[$planete->id_systeme])){
                continue;
            }
            $vaisseaux = array();
            foreach($types as $type => $nombre){
                array_push($vaisseaux, array(
                    'type' => $type,
                    'nom' => Vaisseau::CATALOGUE[$type]['nom'],
                    'nombre' => $nombre,
                    'combat' => in_array($type, Combat::ESCADRE, true),
                    'secondes' => self::secondes($joueur, $planete, array($type), $destinations),
                    'secondesLocales' => self::secondesLocales($joueur, $planete, array($type)),
                ));
            }
            array_push($stocks, array('planete' => $planete->id, 'systeme' => $planete->id_systeme, 'nom' => $planete->nom, 'vaisseaux' => $vaisseaux));
        }
        return $stocks;
    }

    private static function flottes(Joueur $joueur, array $systemes, array $destinations): array {
        $flottes = array();
        foreach(Flotte::flottesDe($joueur->id) as $flotte){
            $planeteId = $flotte->planeteAuRepos();
            if($planeteId === null){
                continue;
            }
            $planete = new Planete($planeteId);
            if(!isset($systemes[$planete->id_systeme])){
                continue;
            }
            $composition = array();
            foreach($flotte->composition() as $type => $nombre){
                array_push($composition, array('nom' => Vaisseau::CATALOGUE[$type]['nom'], 'nombre' => $nombre));
            }
            array_push($flottes, array(
                'id' => $flotte->id,
                'nom' => $flotte->nom,
                'planete' => $planete->id,
                'systeme' => $planete->id_systeme,
                'composition' => $composition,
                'secondes' => self::secondes($joueur, $planete, array_keys($flotte->composition()), $destinations),
                'secondesLocales' => self::secondesLocales($joueur, $planete, array_keys($flotte->composition())),
            ));
        }
        return $flottes;
    }

    // The stars on the way, with the places of those the player has not discovered: a fleet may pass by them.
    private static function chemin(array $systemes, int $idDepart, int $idDestination): array {
        $etapes = array();
        foreach(Route::chemin($idDepart, $idDestination) as $idSysteme){
            $etapes[] = Route::position($idSysteme) + array('connue' => isset($systemes[$idSysteme]));
        }
        return $etapes;
    }

    // From each system where the player has ships at rest, the way to every one he can choose.
    private static function chemins(array $auRepos, array $systemes): array {
        $chemins = array();
        foreach(array_unique(array_column($auRepos, 'systeme')) as $idDepart){
            foreach(array_keys($systemes) as $idDestination){
                $chemins[$idDepart][$idDestination] = self::chemin($systemes, $idDepart, $idDestination);
            }
        }
        return $chemins;
    }

    public static function cleDeTrajet(object $ligne): string {
        return $ligne->id_planete.'|'.$ligne->id_destination.'|'.$ligne->arrivee;
    }

    private static function enRoute(Joueur $joueur, array $destinations): array {
        $trajets = array();
        $heros = Perso::herosEnRoute($joueur);
        $couleurDuHeros = Insigne::couleurDe($joueur->id_camp);
        foreach(Vaisseau::enRoute($joueur->id) as $ligne){
            $cle = self::cleDeTrajet($ligne);
            $libelle = $ligne->nombre.' × '.Vaisseau::CATALOGUE[$ligne->type]['nom'];
            if(isset($trajets[$cle])){
                $trajets[$cle]['libelle'] .= ', '.$libelle;
                continue;
            }
            $trajets[$cle] = self::trajet($destinations, $libelle, $ligne, (bool) $ligne->exploration, isset($heros[$cle]) ? $couleurDuHeros : null);
        }
        foreach(Flotte::flottesDe($joueur->id) as $flotte){
            $ligneFlotte = $flotte->enRoute();
            if($ligneFlotte !== null){
                $aUnHeros = isset($heros[self::cleDeTrajet($ligneFlotte)]);
                $trajets['flotte|'.$flotte->id] = self::trajet($destinations, $flotte->nom, $ligneFlotte, false, $aUnHeros ? $couleurDuHeros : null);
            }
        }
        return array_values($trajets);
    }

    // What the map asks for again while it is open.
    public static function trajetsDesAutres(Joueur $joueur): array {
        return self::autresTrajets($joueur, self::systemesVisibles($joueur));
    }

    private static function autresTrajets(Joueur $joueur, array $destinations): array {
        $trajets = array();
        $scanner = Station::aUnScanner($joueur);
        $ecoutes = Analyse::systemesEcoutes($joueur);
        $query = "SELECT v.id_planete, v.id_destination, v.depart, v.arrivee, j.nom, j.id_camp, COUNT(*) AS nombre FROM vaisseau v JOIN joueur j ON j.id=v.id_joueur
            WHERE v.id_joueur<>? AND v.arrivee>? AND v.exploration=0 AND v.id_hote IS NULL
            AND v.id_joueur NOT IN (SELECT id_joueur FROM amelioration WHERE cle=?)
            GROUP BY v.id_joueur, j.nom, j.id_camp, v.id_planete, v.id_destination, v.depart, v.arrivee";
        foreach(MyPDO::getInstance()->query($query,$joueur->id,Tools::now(),MarcheNoir::FURTIVITE) as $ligne){
            $identifiee = $scanner
                || Camp::sontAllies((int) $ligne->id_camp, $joueur->id_camp)
                || self::estEcoute($ecoutes, (int) $ligne->id_planete, (int) $ligne->id_destination);
            $libelle = self::libelleDeFlotte($identifiee, (int) $ligne->nombre, $ligne->nom);
            $trajets[] = self::trajet($destinations, $libelle, $ligne);
        }
        foreach(Ia::enRoute() as $trajetIa){
            // A raid without ships goes unseen.
            if((int) $trajetIa->chasseurs === 0){
                continue;
            }
            $ligne = (object) array(
                'id_planete' => $trajetIa->id_depart,
                'id_destination' => $trajetIa->id_destination,
                'depart' => $trajetIa->depart,
                'arrivee' => $trajetIa->arrivee,
            );
            $identifiee = $scanner || self::estEcoute($ecoutes, (int) $trajetIa->id_depart, (int) $trajetIa->id_destination);
            $camp = new Camp((int) $trajetIa->id_camp);
            $libelle = self::libelleDeFlotte($identifiee, (int) $trajetIa->chasseurs, $camp->nom);
            $couleurDuHeros = $identifiee && $trajetIa->heros !== null ? Insigne::couleurDe($camp->id) : null;
            $trajets[] = self::trajet($destinations, $libelle, $ligne, false, $couleurDuHeros);
        }
        return $trajets;
    }

    // Nobody can hide an ultimate weapon: every player sees where it is, even in a system he has not explored.
    private static function armesUltimes(array $systemes): array {
        $armes = array();
        $rangs = array();
        foreach(ArmeUltime::toutes() as $ligne){
            $arme = self::trajet($systemes, 'Arme ultime de '.$ligne->nom, $ligne);
            $arme['joueur'] = $ligne->nom;
            $arme['tir'] = $ligne->fin_du_tir === null ? null : array(
                'debut' => strtotime($ligne->fin_du_tir) - ArmeUltime::dureeDeCharge(),
                'fin' => strtotime($ligne->fin_du_tir),
            );
            $lieu = $ligne->arrivee === null ? 'systeme'.$arme['de'] : 'arme'.$ligne->id;
            $arme['rang'] = $rangs[$lieu] ?? 0;
            $rangs[$lieu] = $arme['rang'] + 1;
            $armes[] = $arme;
        }
        return $armes;
    }

    private static function libelleDeFlotte(bool $identifiee, int $nombre, string $proprietaire): string {
        if(!$identifiee){
            return self::FLOTTE_INCONNUE;
        }
        return quantite('vaisseau', 'vaisseaux', $nombre).' de '.$proprietaire;
    }

    private static function estEcoute(array $ecoutes, int $idDepart, int $idDestination): bool {
        return in_array((new Planete($idDepart))->id_systeme, $ecoutes, true) || in_array((new Planete($idDestination))->id_systeme, $ecoutes, true);
    }

    private static function trajet(array $destinations, string $libelle, object $ligne, bool $expedition = false, ?string $couleurDuHeros = null): array {
        $depart = new Planete((int) $ligne->id_planete);
        $destination = new Planete((int) $ligne->id_destination);
        $vers = $destination->id_systeme;
        return array(
            'libelle' => elider($libelle),
            'expedition' => $expedition,
            'heros' => $couleurDuHeros,
            'de' => $depart->id_systeme,
            'vers' => isset($destinations[$vers]) ? $vers : null,
            'chemin' => self::chemin($destinations, $depart->id_systeme, $vers),
            'dePlanete' => (int) $ligne->id_planete,
            'versPlanete' => (int) $ligne->id_destination,
            'depart' => $ligne->depart === null ? null : strtotime($ligne->depart),
            'arrivee' => $ligne->arrivee === null ? null : strtotime($ligne->arrivee),
        );
    }

}
