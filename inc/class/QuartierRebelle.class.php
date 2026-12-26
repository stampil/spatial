<?php

// The hidden headquarters of the Rebellion: it stands on a planet of the camp, moves on the order of its governor, and whoever takes that planet wins.
class QuartierRebelle {

    const LIGNE_UNIQUE = 1;
    const NOM = 'QG de la Rébellion';
    const ICONE = Icone::QUARTIER;

    private static function ligne(): ?object {
        return MyPDO::getInstance()->query("SELECT id_planete, arrivee FROM quartier_rebelle WHERE id=?",self::LIGNE_UNIQUE)[0] ?? null;
    }

    public static function estSur(Planete $planete): bool {
        $ligne = self::ligne();
        return $ligne !== null && (int) $ligne->id_planete === $planete->id && Tools::isFinCompteRebours($ligne->arrivee);
    }

    public static function planete(): ?Planete {
        $ligne = self::ligne();
        return $ligne === null ? null : new Planete((int) $ligne->id_planete);
    }

    // When it is still on its way.
    public static function arrivee(): ?string {
        $ligne = self::ligne();
        if($ligne === null || Tools::isFinCompteRebours($ligne->arrivee)){
            return null;
        }
        return $ligne->arrivee;
    }

    // Lost or never set up, it settles on a planet of the Rebellion drawn by lot.
    public static function installer(): void {
        $ligne = self::ligne();
        $abris = self::abris();
        if(count($abris) === 0 || ($ligne !== null && isset($abris[(int) $ligne->id_planete]))){
            return;
        }
        $idPlanete = array_rand($abris);
        self::poser($idPlanete, Tools::now());
        self::prevenir(self::NOM.' établi sur '.$abris[$idPlanete].'.');
    }

    // The planets that can shelter it, by id: those of the players, those of the machine while no player holds any.
    public static function abris(): array {
        $query = "SELECT p.id
            FROM planete p
            JOIN joueur j ON j.id=p.gouverneur
            WHERE p.id_camp=? AND p.detruite=0 AND j.etape_tuto>=?
            ORDER BY p.nom";
        $lignes = MyPDO::getInstance()->query($query,Camp::REBELLION,Joueur::TUTO_END_STEP);
        if(count($lignes) === 0){
            $lignes = MyPDO::getInstance()->query("SELECT id FROM planete WHERE id_camp=? AND detruite=0 AND gouverneur=0",Camp::REBELLION);
        }
        $abris = array();
        foreach($lignes as $ligne){
            $abris[(int) $ligne->id] = (new Planete((int) $ligne->id))->nomComplet();
        }
        return $abris;
    }

    private static function poser(int $idPlanete, string $arrivee): void {
        MyPDO::getInstance()->query("REPLACE INTO quartier_rebelle (id,id_planete,arrivee) VALUES (?,?,?)",self::LIGNE_UNIQUE,$idPlanete,$arrivee);
        MyPDO::getInstance()->query("DELETE FROM quartier_trouve");
    }

    private static function prevenir(string $texte): void {
        $query = "SELECT id FROM joueur WHERE id_camp=? AND etape_tuto>=?";
        foreach(MyPDO::getInstance()->query($query,Camp::REBELLION,Joueur::TUTO_END_STEP) as $ligne){
            Tools::addMessagePour((int) $ligne->id, $texte);
        }
    }

    public static function deplacer(Joueur $joueur, Planete $depart, int $idDestination): ?string {
        if($depart->gouverneur !== $joueur->id || !self::estSur($depart)){
            return 'Le '.self::NOM.' n\'est pas sous vos ordres ici.';
        }
        if($idDestination === $depart->id || !isset(self::abris()[$idDestination])){
            return 'Le '.self::NOM.' ne peut pas aller là.';
        }
        $destination = new Planete($idDestination);
        $duree = self::dureeDuTrajet($joueur, $depart, $destination);
        self::poser($destination->id, Tools::nowPlus($duree));
        self::prevenir(self::NOM.' en route vers '.$destination->nomComplet().' : '.Tools::dureeLisible($duree).'.');
        return null;
    }

    public static function dureeDuTrajet(Joueur $joueur, Planete $depart, Planete $destination): int {
        return Vaisseau::dureeTrajet($joueur, Vaisseau::TRANSPORT_LOURD, $depart, $destination);
    }

    public static function connuDe(Joueur $joueur): bool {
        if($joueur->id_camp === Camp::REBELLION){
            return !$joueur->enTuto();
        }
        return !empty(MyPDO::getInstance()->query("SELECT id_joueur FROM quartier_trouve WHERE id_joueur=?",$joueur->id));
    }

    // Only an agent on the spot can find it.
    public static function chercher(Joueur $joueur, Planete $planete): void {
        if($joueur->id_camp === Camp::REBELLION || !self::estSur($planete)){
            return;
        }
        MyPDO::getInstance()->query("REPLACE INTO quartier_trouve (id_joueur) VALUES (?)",$joueur->id);
        Tools::addInfo(self::NOM.' trouvé', 'Il est caché sur '.$planete->nomComplet().'.', Victoire::ILLUSTRATION, $joueur->id_camp, idPlanete: $planete->id);
    }

    public static function tomberAvec(Planete $planete, int $idCampVainqueur): void {
        if(self::estSur($planete)){
            Victoire::remporter(Victoire::QUARTIER, $idCampVainqueur, Camp::REBELLION, $planete->nomComplet());
        }
    }

}
