<?php

class Heros {

    const DIRIGEANT = 'dirigeant';
    const AMIRAL = 'amiral';
    const GENERAL = 'general';
    const AS_PILOTE = 'as';
    const CONTREBANDIER = 'contrebandier';
    const VOYANT = 'voyant';
    const PERCENT = 100;
    const REMISE_DIRIGEANT_POURCENT = 25;
    const PUISSANCE_AMIRAL_POURCENT = 10;
    const POINTS_DU_GENERAL = 3;
    const CHASSEURS_AS_POURCENT = 25;
    const CONTREBANDE_POURCENT = 25;
    const COUP_AU_BUT_POURCENT = 50;
    const TROUPES_DU_BARRAGE = 2;
    const TROUPES_RALLIEES = 1;
    const FORCE_AU_SOL_PAR_ETOILE = 2;
    const DOSSIER_PORTRAITS = 'role';
    // The half-stars of an archetype always total Perso::POINTS_REPARTIS stars, like any other perso.
    const ARCHETYPES = array(
        self::DIRIGEANT => array('nom' => 'Dirigeant', 'etoiles' => array('PV' => 4, 'FO' => 6, 'diplomatie' => 10),
            'effet' => 'Tout coûte '.self::REMISE_DIRIGEANT_POURCENT.ESPACE_INSECABLE.'% de moins sur sa planète', 'pouvoir' => 'Ralliement', 'action' => 'une troupe adverse change de camp'),
        self::AMIRAL => array('nom' => 'Amiral', 'etoiles' => array('PV' => 6, 'FO' => 10, 'diplomatie' => 4),
            'effet' => 'Sa flotte frappe '.self::PUISSANCE_AMIRAL_POURCENT.ESPACE_INSECABLE.'% plus fort', 'pouvoir' => 'Brouillage', 'action' => 'annule les bonus et pouvoirs adverses dans l\'espace'),
        self::GENERAL => array('nom' => 'Général', 'etoiles' => array('PV' => 8, 'FO' => 10, 'diplomatie' => 2),
            'effet' => 'Ses troupes ont +'.self::POINTS_DU_GENERAL.' en attaque et en défense', 'pouvoir' => 'Tir de barrage', 'action' => 'abat '.self::TROUPES_DU_BARRAGE.' troupes avant l\'assaut'),
        self::AS_PILOTE => array('nom' => 'As', 'etoiles' => array('PV' => 8, 'FO' => 8, 'diplomatie' => 4),
            'effet' => 'Ses escadrons frappent '.self::CHASSEURS_AS_POURCENT.ESPACE_INSECABLE.'% plus fort', 'pouvoir' => 'Coup au but', 'action' => 'retire la moitié de sa vie au plus gros vaisseau adverse'),
        self::CONTREBANDIER => array('nom' => 'Contrebandier', 'etoiles' => array('PV' => 6, 'FO' => 6, 'diplomatie' => 8),
            'effet' => 'Détourne '.self::CONTREBANDE_POURCENT.ESPACE_INSECABLE.'% du revenu de la planète ennemie où il se trouve', 'pouvoir' => 'Échappée', 'action' => 'sa flotte peut fuir malgré un Restrictor'),
        self::VOYANT => array('nom' => 'Voyant', 'etoiles' => array('PV' => 6, 'FO' => 4, 'diplomatie' => 10),
            'effet' => 'Révèle toutes les planètes du système où il arrive', 'pouvoir' => 'Prescience', 'action' => 'la première salve adverse manque sa flotte'),
    );
    const CATALOGUE = array(
        'ostravane' => array('nom' => 'Ostravane', 'camp' => Camp::EMPIRE, 'archetype' => self::DIRIGEANT),
        'vessarine' => array('nom' => 'Vessarine Korth', 'camp' => Camp::EMPIRE, 'archetype' => self::AMIRAL),
        'brask' => array('nom' => 'Brask Ordelin', 'camp' => Camp::EMPIRE, 'archetype' => self::GENERAL),
        'ishvane' => array('nom' => 'Ishvane Dol', 'camp' => Camp::EMPIRE, 'archetype' => self::VOYANT),
        'maera' => array('nom' => 'Maëra Sandoval', 'camp' => Camp::REBELLION, 'archetype' => self::DIRIGEANT),
        'tobias' => array('nom' => 'Tobias Helgard', 'camp' => Camp::REBELLION, 'archetype' => self::AMIRAL),
        'lyska' => array('nom' => 'Lyska Varro', 'camp' => Camp::REBELLION, 'archetype' => self::AS_PILOTE),
        'dario' => array('nom' => 'Dario Quintel', 'camp' => Camp::REBELLION, 'archetype' => self::CONTREBANDIER),
        'hadrek' => array('nom' => 'Hadrek le Skull', 'camp' => Camp::PIRATES, 'archetype' => self::DIRIGEANT),
        'rokka' => array('nom' => 'Rokka Duvain', 'camp' => Camp::PIRATES, 'archetype' => self::GENERAL),
        'seko' => array('nom' => 'Séko Marrow', 'camp' => Camp::PIRATES, 'archetype' => self::AS_PILOTE),
        'nesta' => array('nom' => 'Nesta Corvalis', 'camp' => Camp::PIRATES, 'archetype' => self::CONTREBANDIER),
    );

    public static function duCamp(int $idCamp): array {
        $cles = array();
        foreach(self::CATALOGUE as $cle => $infos){
            if($infos['camp'] === $idCamp){
                $cles[] = $cle;
            }
        }
        return $cles;
    }

    public static function aRecruter(Joueur $joueur): array {
        $recrutes = array();
        foreach(Perso::liste($joueur) as $ligne){
            $recrutes[] = $ligne->heros;
        }
        return array_values(array_diff(self::duCamp($joueur->id_camp), $recrutes));
    }

    public static function infos(string $cle): array {
        return self::ARCHETYPES[self::CATALOGUE[$cle]['archetype']];
    }

    public static function portrait(string $cle): string {
        $portrait = Vue::visuel(self::DOSSIER_PORTRAITS, $cle);
        if($portrait !== ''){
            return $portrait;
        }
        return Vue::visuel(self::DOSSIER_PORTRAITS, Perso::ROLE_HEROS, Perso::ROLES[Perso::ROLE_HEROS]['icone']);
    }

    // What a battle needs to know of a hero. An AI hero has no perso of its own, hence the missing id.
    public static function fiche(string $cle, int $force, ?int $id = null): array {
        return array(
            'id' => $id,
            'nom' => self::CATALOGUE[$cle]['nom'],
            'archetype' => self::CATALOGUE[$cle]['archetype'],
            'etoiles' => intdiv($force, Perso::DEMIS_PAR_ETOILE),
            'visuel' => self::portrait($cle),
        );
    }

    public static function fichesIa(?string $cle): array {
        if($cle === null){
            return array();
        }
        return array(self::fiche($cle, self::infos($cle)['etoiles'][Perso::CARACTERISTIQUE_FORCE]));
    }

    public static function enOrbite(Joueur $joueur, Planete $planete): array {
        return self::fiches(Perso::presents($joueur, $planete, Perso::ROLE_HEROS));
    }

    public static function auSol(Joueur $joueur, Planete $planete): array {
        return self::fiches(Perso::auSol($joueur, $planete, Perso::ROLE_HEROS));
    }

    public static function duJoueur(Joueur $joueur): array {
        return self::fiches(array_filter(Perso::liste($joueur), fn($perso) => $perso->heros !== null && $perso->fin_mort === null));
    }

    private static function fiches(array $lignes): array {
        $fiches = array();
        foreach($lignes as $ligne){
            $fiches[] = self::fiche($ligne->heros, (int) $ligne->FO, (int) $ligne->id);
        }
        return $fiches;
    }

    // Who reports the battle: nobody when no hero of the player fought it.
    public static function rapporteur(array $fiches): ?int {
        return $fiches[0]['id'] ?? null;
    }

    // The archetypes on a side, each with the name of the hero who holds its power.
    public static function pouvoirs(array $fiches): array {
        $pouvoirs = array();
        foreach($fiches as $fiche){
            $pouvoirs[$fiche['archetype']] = $fiche['nom'];
        }
        return $pouvoirs;
    }

    public static function bonusDeFlotte(array $fiches): int {
        return isset(self::pouvoirs($fiches)[self::AMIRAL]) ? self::PUISSANCE_AMIRAL_POURCENT : 0;
    }

    // A general adds the same points to the attack and to the defence of every unit he leads.
    public static function encadrer(array $unites, array $fiches): array {
        if(!isset(self::pouvoirs($fiches)[self::GENERAL])){
            return $unites;
        }
        foreach($unites as $rang => $unite){
            $unites[$rang]['force'] += self::POINTS_DU_GENERAL;
            $unites[$rang]['vie'] += self::POINTS_DU_GENERAL * Vaisseau::VIE_PAR_POINT;
            $unites[$rang]['maximum'] += self::POINTS_DU_GENERAL * Vaisseau::VIE_PAR_POINT;
        }
        return $unites;
    }

    public static function archetypeSurPlanete(Joueur $joueur, Planete $planete, string $archetype): bool {
        return isset(self::pouvoirs(self::fiches(Perso::surLaPlanete($joueur, $planete, Perso::ROLE_HEROS)))[$archetype]);
    }

    // The leader's death gives the enemy a victory: he only leaves home with a real fleet around him.
    public static function tirerPourIa(int $idCamp, int $chasseurs): ?string {
        if(random_int(1, self::PERCENT) > Ia::RAID_MENE_PAR_UN_HEROS_POURCENT){
            return null;
        }
        $cles = self::duCamp($idCamp);
        if($chasseurs < Ia::CHASSEURS_AVEC_DIRIGEANT){
            $cles = array_values(array_filter($cles, fn($cle) => self::CATALOGUE[$cle]['archetype'] !== self::DIRIGEANT));
        }
        return $cles[random_int(0, count($cles) - 1)];
    }

}
