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
            'boucliers' => $planete->nb_bouclier_planetaire,
            'canons' => $planete->nb_canon_orbital,
            'gouverneur' => $planete->pnj_endurance,
            'station' => $planete->station_niveau,
            'sol' => Assaut::compter(Combat::bataillonDefenseur($planete)['unites']),
        );
        $query = "REPLACE INTO " . MyPDO::DB_FLAG . "analyse_planete (id_joueur,id_planete,donnees,analyse_le) VALUES (?,?,?,?)";
        MyPDO::getInstance()->query($query,$joueur->id,$planete->id,json_encode($donnees),Tools::now());
    }

    public static function decouvrir(Joueur $joueur, Planete $planete, string $par): bool {
        $premiere = self::derniere($joueur->id, $planete->id) === null;
        self::enregistrer($joueur, $planete);
        if($premiere){
            Journal::ajouter($joueur->id, 'Planète découverte : '.$planete->nom.' (système '.$planete->systeme->nom.'), par '.$par.'.');
        }
        return $premiere;
    }

    // The systems a listening post covers: its own and those a trade route links to it.
    public static function systemesEcoutes(Joueur $joueur): array {
        $ecoutes = array();
        $query = "SELECT DISTINCT id_systeme FROM " . MyPDO::DB_FLAG . "planete WHERE gouverneur=? AND " . Batiment::POSTE_ECOUTE . ">0";
        foreach(MyPDO::getInstance()->query($query,$joueur->id) as $ligne){
            $ecoutes = array_merge($ecoutes, array((int) $ligne->id_systeme), Route::voisins((int) $ligne->id_systeme));
        }
        return array_values(array_unique($ecoutes));
    }

    public static function ecouter(Joueur $joueur): void {
        $query = "SELECT p.id FROM " . MyPDO::DB_FLAG . "planete p LEFT JOIN " . MyPDO::DB_FLAG . "analyse_planete a ON a.id_planete=p.id AND a.id_joueur=? WHERE p.id_systeme=? AND p.gouverneur<>? AND (a.analyse_le IS NULL OR a.analyse_le<=?)";
        foreach(self::systemesEcoutes($joueur) as $idSysteme){
            if(!(new Systeme($idSysteme))->estConnuDe($joueur->id)){
                continue;
            }
            foreach(MyPDO::getInstance()->query($query,$joueur->id,$idSysteme,$joueur->id,Tools::formatDate(time() - self::ECOUTE_SECONDES)) as $ligne){
                self::enregistrer($joueur, new Planete((int) $ligne->id));
            }
        }
    }

    public static function derniere(int $joueurId, int $planeteId): ?array {
        $query = "SELECT donnees, analyse_le FROM " . MyPDO::DB_FLAG . "analyse_planete WHERE id_joueur=? AND id_planete=?";
        $ligne = MyPDO::getInstance()->query($query,$joueurId,$planeteId)[0] ?? null;
        if($ligne === null){
            return null;
        }
        $analyse = json_decode($ligne->donnees, true);
        $analyse['le'] = $ligne->analyse_le;
        return $analyse;
    }

    // An old report may know nothing of the ground: its force stays unknown.
    public static function forces(array $analyse): array {
        $espace = ($analyse['station'] ?? 0) * Station::FORCE_PAR_NIVEAU;
        foreach($analyse['flotte'] as $type => $nombre){
            if($type !== Vaisseau::STATION){
                $espace += $nombre * Vaisseau::CATALOGUE[$type]['force'];
            }
        }
        if(!isset($analyse['sol'])){
            return array('espace' => $espace, 'sol' => null);
        }
        $sol = 0;
        foreach($analyse['sol'] as $type => $nombre){
            $sol += $nombre * Assaut::unite($type, null, Assaut::SOURCE_GARNISON)['force'];
        }
        return array('espace' => $espace, 'sol' => $sol);
    }

    public static function planetesAnalysees(int $joueurId): array {
        $analysees = array();
        foreach(MyPDO::getInstance()->query("SELECT id_planete FROM " . MyPDO::DB_FLAG . "analyse_planete WHERE id_joueur=?",$joueurId) as $ligne){
            $analysees[$ligne->id_planete] = true;
        }
        return $analysees;
    }

    public static function releve(Joueur $joueur, Planete $planete): ?array {
        if($planete->gouverneur === $joueur->id){
            return array('troupes' => $planete->troupes, 'bouclier' => $planete->bouclier, 'canon' => $planete->canon);
        }
        return self::derniere($joueur->id, $planete->id);
    }

}
