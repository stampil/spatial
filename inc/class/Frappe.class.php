<?php

// The bombardment of what stands on a planet, once its shield and its cannon are down.
class Frappe {

    const MILITAIRE = 'militaire';
    const CIVILE = 'civile';
    const GENERALE = 'generale';
    const LIBELLES = array(
        self::MILITAIRE => 'Bombardement militaire',
        self::CIVILE => 'Bombardement civil',
        self::GENERALE => 'Bombardement général',
    );
    // What each building resists, against a roll of ten.
    const MILITAIRES = array(
        Batiment::USINE_LEGERE => 2,
        Batiment::USINE_MOYENNE => 2,
        Batiment::USINE_LOURDE => 2,
        Batiment::ACADEMIE => 3,
        Batiment::CASERNE => 3,
        Batiment::USINE_VEHICULES => 3,
        Batiment::USINE_CHARS => 3,
        Batiment::GENERATEUR_ENERGIE => 2,
        Batiment::GENERATEUR_BOUCLIER => 2,
        Batiment::CANON_ORBITAL => 4,
        Batiment::CANON_IONS => 5,
        Batiment::CANON_HYPERVITESSE => 5,
        Batiment::TOUR_LASER => 4,
        Batiment::TOURELLE_INFANTERIE => 4,
        Batiment::TOURELLE_CHAR => 4,
        Batiment::TOURELLE_AIR => 4,
    );
    const CIVILS = array(
        Batiment::FERME => 5,
        Batiment::CENTRE_RECHERCHE => 3,
        Batiment::AVANT_POSTE => 3,
        Batiment::POSTE_ECOUTE => 3,
        Batiment::CANTINA => 3,
        Batiment::PALAIS => 3,
        Batiment::STATION_SOIN => 3,
        Batiment::ATELIER => 3,
        Batiment::CAPTEUR => 3,
    );
    const DE = 10;
    const POINTS_DU_MENEUR = 2;
    const REVOLTE_CIVILE = 20;
    const GARNISON = 'garnison';
    const ARMEE = 'armee';
    const BATIMENT = 'batiment';

    // The points of the warships in orbit, one strike each.
    private static function points(Joueur $joueur, Planete $planete): int {
        $points = 0;
        foreach(array_filter(Vaisseau::escadre($planete->id, $joueur->id)) as $type => $nombre){
            $points += $nombre * Modele::de($type, $joueur->id_camp)['bombardement'];
        }
        return $points;
    }

    // Everything the strikes can hit, one line per building or per troop.
    private static function cibles(Planete $planete, string $genre): array {
        $batiments = array();
        if($genre !== self::CIVILE){
            $batiments += self::MILITAIRES;
        }
        if($genre !== self::MILITAIRE){
            $batiments += self::CIVILS;
        }
        $cibles = array();
        foreach($batiments as $batiment => $resistance){
            for($i = 0; $i < $planete->nombre($batiment); $i++){
                $cibles[] = array('sorte' => self::BATIMENT, 'cle' => $batiment, 'nom' => Batiment::CATALOGUE[$batiment]['nom'], 'resistance' => $resistance);
            }
        }
        return $genre === self::CIVILE ? $cibles : array_merge($cibles, self::troupes($planete));
    }

    private static function troupes(Planete $planete): array {
        $cibles = array();
        for($i = 0; $i < $planete->troupes; $i++){
            $cibles[] = self::troupe(self::GARNISON, null, Vaisseau::TROUPE, $planete->id_camp);
        }
        foreach(Vaisseau::auSol($planete) as $ligne){
            $cibles[] = self::troupe(self::ARMEE, (int) $ligne->id, $ligne->type, (int) $ligne->id_camp);
        }
        return $cibles;
    }

    private static function troupe(string $sorte, ?int $cle, string $type, ?int $idCamp): array {
        return array(
            'sorte' => $sorte,
            'cle' => $cle,
            'nom' => Vaisseau::CATALOGUE[$type]['nom'],
            'resistance' => Modele::de($type, $idCamp)['bombardement'],
        );
    }

    public static function raisonPas(Joueur $joueur, Planete $planete, string $genre): ?string {
        if($joueur->enTuto() || $planete->gouverneur === $joueur->id){
            return 'Cette planète ne se bombarde pas.';
        }
        $raison = $planete->raisonInattaquable($joueur);
        if($raison !== null){
            return $raison;
        }
        if(Affrontement::enCoursSur($planete->id)){
            return Affrontement::MESSAGE_EN_COURS;
        }
        if($planete->bouclier + $planete->canon > 0 || $planete->nombre(Batiment::BOUCLIER_PLANETAIRE) > 0){
            return 'La défense de '.$planete->nom.' tient encore.';
        }
        if(array_sum(Combat::defenseurs($planete)) > 0){
            return 'Des vaisseaux ennemis tiennent encore l\'orbite de '.$planete->nom.'.';
        }
        if(self::points($joueur, $planete) === 0){
            return 'Aucun vaisseau capable de bombarder sur '.$planete->nom.'.';
        }
        if(count(self::cibles($planete, $genre)) === 0){
            return 'Plus aucune cible sur '.$planete->nom.'.';
        }
        if($planete->frappe_maj !== null && strtotime($planete->frappe_maj) + Planete::SECONDS_PER_HOUR > time()){
            return 'Une seule salve par heure sur '.$planete->nom.'.';
        }
        return null;
    }

    public static function lancer(Joueur $joueur, Planete $planete, string $genre): ?string {
        $raison = isset(self::LIBELLES[$genre]) ? self::raisonPas($joueur, $planete, $genre) : 'Bombardement inconnu.';
        if($raison !== null){
            return $raison;
        }
        if(!$planete->noterUneFrappe()){
            return 'La situation a changé sur cette planète : recommencez.';
        }
        $detruites = self::tirer($joueur, $planete, self::cibles($planete, $genre));
        self::appliquer($planete, $detruites);
        self::annoncer($joueur, $planete, $genre, $detruites);
        Analyse::enregistrer($joueur, new Planete($planete->id));
        return null;
    }

    // Each point strikes one target at random; the leaders weigh on the roll.
    private static function tirer(Joueur $joueur, Planete $planete, array $cibles): array {
        $adresse = Heros::bonusDeFlotte(Heros::enOrbite($joueur, $planete)) > 0 ? self::POINTS_DU_MENEUR : 0;
        $detruites = array();
        for($points = self::points($joueur, $planete); $points > 0 && count($cibles) > 0; $points--){
            $rang = array_rand($cibles);
            if(random_int(1, self::DE) + $adresse > $cibles[$rang]['resistance']){
                $detruites[] = $cibles[$rang];
                unset($cibles[$rang]);
            }
        }
        return $detruites;
    }

    private static function appliquer(Planete $planete, array $detruites): void {
        $batiments = array();
        $garnison = 0;
        $morts = array();
        foreach($detruites as $cible){
            if($cible['sorte'] === self::BATIMENT){
                $batiments[$cible['cle']] = ($batiments[$cible['cle']] ?? 0) + 1;
            }
            elseif($cible['sorte'] === self::ARMEE){
                $morts[] = $cible['cle'];
            }
            else{
                $garnison++;
            }
        }
        $civilsTouches = count(array_intersect_key($batiments, self::CIVILS)) > 0;
        $planete->subirUneFrappe($batiments, $garnison, $civilsTouches ? self::REVOLTE_CIVILE : 0);
        Vaisseau::enregistrerCombat(array(), $morts);
    }

    private static function annoncer(Joueur $joueur, Planete $planete, string $genre, array $detruites): void {
        $pertes = array();
        foreach(array_count_values(array_column($detruites, 'nom')) as $nom => $nombre){
            $pertes[] = $nombre.' × '.$nom;
        }
        $texte = self::LIBELLES[$genre].' de '.$planete->nom.'. Détruit : '.(count($pertes) === 0 ? 'rien' : implode(', ', $pertes)).'.';
        Tools::addMessage($texte);
        Journal::ajouter($joueur->id, $texte);
        if($planete->gouverneur !== 0){
            $texteDuGouverneur = $joueur->nom.' : '.$texte;
            Tools::addMessagePour($planete->gouverneur, $texteDuGouverneur);
            Journal::ajouter($planete->gouverneur, $texteDuGouverneur);
        }
    }

}
