<?php

class Analyse {

    const PAR_RECONNAISSANCE = 'votre vaisseau de reconnaissance';
    const PAR_FLOTTE = 'votre flotte';
    const ECOUTE_SECONDES = 300;

    public static function enregistrer(Joueur $joueur, Planete $planete): void {
        $donnees = array(
            'troupes' => $planete->troupes,
            'bouclier' => $planete->bouclier,
            'canon' => $planete->canon,
            'flotte' => Combat::defenseurs($planete),
            'batiments' => $planete->batimentsTotal(),
            'usines' => $planete->nombreDe(Batiment::USINES),
            'fermes' => $planete->nombre(Batiment::FERME),
            'familles' => self::parFamille($planete),
            'terrain' => $planete->batimentsTotal(true),
            'defenses' => $planete->nombreDe(Batiment::DEFENSES),
            'boucliers' => $planete->nb_bouclier_planetaire,
            'canons' => $planete->nb_canon_orbital,
            'gouverneur' => $planete->pnj_endurance,
            'station' => $planete->station_niveau,
            'sol' => Assaut::compter(Combat::bataillonDefenseur($planete)['unites']),
        );
        $query = "REPLACE INTO analyse_planete (id_joueur,id_planete,donnees,analyse_le) VALUES (?,?,?,?)";
        MyPDO::getInstance()->query($query,$joueur->id,$planete->id,json_encode($donnees),Tools::now());
    }

    // How many of the slots each kind of building takes, apart from the ground defences.
    private static function parFamille(Planete $planete): array {
        $familles = array();
        foreach(array_keys(Batiment::FAMILLES) as $famille){
            if($famille !== Batiment::AU_SOL){
                $familles[$famille] = $planete->nombreDe(Batiment::deLaFamille($famille));
            }
        }
        return $familles;
    }

    public static function decouvrir(Joueur $joueur, Planete $planete, string $par): bool {
        $premiere = self::derniere($joueur->id, $planete->id) === null;
        self::enregistrer($joueur, $planete);
        if($premiere){
            Journal::ajouter($joueur->id, 'Planète découverte : '.$planete->nomComplet().', par '.$par.'.');
        }
        return $premiere;
    }

    // The systems a listening post covers: its own and those a trade route links to it.
    public static function systemesEcoutes(Joueur $joueur): array {
        $ecoutes = array();
        $query = "SELECT DISTINCT id_systeme FROM planete WHERE gouverneur=? AND " . Batiment::POSTE_ECOUTE . ">0";
        foreach(MyPDO::getInstance()->query($query,$joueur->id) as $ligne){
            $ecoutes = array_merge($ecoutes, array((int) $ligne->id_systeme), Route::voisins((int) $ligne->id_systeme));
        }
        return array_values(array_unique($ecoutes));
    }

    public static function ecouter(Joueur $joueur): void {
        $query = "SELECT p.id
            FROM planete p
            LEFT JOIN analyse_planete a ON a.id_planete=p.id AND a.id_joueur=?
            WHERE p.id_systeme=? AND p.gouverneur<>? AND (a.analyse_le IS NULL OR a.analyse_le<=?)";
        foreach(self::systemesEcoutes($joueur) as $idSysteme){
            if(!(new Systeme($idSysteme))->estConnuDe($joueur->id)){
                continue;
            }
            foreach(MyPDO::getInstance()->query($query,$joueur->id,$idSysteme,$joueur->id,Tools::formatDate(time() - self::ECOUTE_SECONDES)) as $ligne){
                self::enregistrer($joueur, new Planete((int) $ligne->id));
            }
        }
    }

    // Whoever is there sees the planet as it is: his report is always the one of the moment.
    public static function actualiserSurPlace(Joueur $joueur): void {
        $query = "SELECT id FROM planete WHERE gouverneur<>? AND detruite=0 AND (
            id IN (SELECT id_planete FROM vaisseau WHERE id_joueur=? AND arrivee IS NULL)
            OR id IN (SELECT sur_planete FROM perso WHERE id_joueur=? AND " . Perso::A_TERRE . "))";
        foreach(MyPDO::getInstance()->query($query,$joueur->id,$joueur->id,$joueur->id,Tools::now()) as $ligne){
            self::enregistrer($joueur, new Planete((int) $ligne->id));
        }
    }

    public static function derniere(int $joueurId, int $planeteId): ?array {
        $query = "SELECT donnees, analyse_le FROM analyse_planete WHERE id_joueur=? AND id_planete=?";
        $ligne = MyPDO::getInstance()->query($query,$joueurId,$planeteId)[0] ?? null;
        return $ligne === null ? null : self::lire($ligne);
    }

    private static function lire(object $ligne): array {
        $analyse = json_decode($ligne->donnees, true);
        $analyse['le'] = $ligne->analyse_le;
        return $analyse;
    }

    // An old report may know nothing of the ground: its force stays unknown.
    public static function forces(array $analyse, ?int $idCamp): array {
        $espace = Station::force($analyse['station'] ?? 0);
        foreach($analyse['flotte'] as $type => $nombre){
            if($type !== Vaisseau::STATION){
                $espace += $nombre * Modele::force($type, $idCamp);
            }
        }
        if(!isset($analyse['sol'])){
            return array('espace' => $espace, 'sol' => null);
        }
        $sol = 0;
        foreach($analyse['sol'] as $type => $nombre){
            $sol += $nombre * Assaut::unite($type, $idCamp, null, Assaut::SOURCE_GARNISON)['force'];
        }
        return array('espace' => $espace, 'sol' => $sol);
    }

    // The last report on each planet the player has analysed.
    public static function toutes(int $joueurId): array {
        $analyses = array();
        foreach(MyPDO::getInstance()->query("SELECT id_planete, donnees, analyse_le FROM analyse_planete WHERE id_joueur=?",$joueurId) as $ligne){
            $analyses[$ligne->id_planete] = self::lire($ligne);
        }
        return $analyses;
    }

    public static function releve(Joueur $joueur, Planete $planete): ?array {
        if($planete->gouverneur === $joueur->id){
            return array('troupes' => $planete->troupes, 'bouclier' => $planete->bouclier, 'canon' => $planete->canon);
        }
        return self::derniere($joueur->id, $planete->id);
    }

}
