<?php

// What a camp can win. The universe goes on: a victory is announced to every player and kept in the record.
class Victoire {

    const DIRIGEANT = 'dirigeant';
    const ARME_TIREE = 'arme_tiree';
    const ARME_DETRUITE = 'arme_detruite';
    const CHASSE = 'chasse';
    const QUARTIER = 'quartier';
    const OBJECTIFS = array(
        self::DIRIGEANT => array('nom' => 'Éliminer un dirigeant ennemi', 'fait' => 'Dirigeant éliminé', 'camps' => array(Camp::PIRATES, Camp::EMPIRE, Camp::REBELLION)),
        self::ARME_TIREE => array('nom' => 'Détruire une planète ennemie avec l\'arme ultime', 'fait' => 'Planète détruite', 'camps' => array(Camp::EMPIRE)),
        self::ARME_DETRUITE => array('nom' => 'Détruire l\'arme ultime', 'fait' => 'Arme ultime détruite', 'camps' => array(Camp::REBELLION)),
        self::QUARTIER => array('nom' => 'Trouver et prendre le QG de la Rébellion', 'fait' => 'QG de la Rébellion pris', 'camps' => array(Camp::PIRATES, Camp::EMPIRE)),
        self::CHASSE => array('nom' => 'Chasser un camp de la carte', 'fait' => 'Camp chassé de la carte', 'camps' => array(Camp::PIRATES, Camp::EMPIRE, Camp::REBELLION)),
    );
    const TREVE_SECONDES = 168 * Planete::SECONDS_PER_HOUR;
    const PALMARES_LIGNES = 10;
    const ILLUSTRATION = 'evenement-victoire';

    public static function objectifsDe(int $idCamp): array {
        return array_filter(self::OBJECTIFS, fn($objectif) => in_array($idCamp, $objectif['camps'], true));
    }

    public static function palmares(): array {
        return MyPDO::getInstance()->query("SELECT * FROM victoire ORDER BY id DESC LIMIT " . self::PALMARES_LIGNES);
    }

    public static function nombre(int $idCamp): int {
        return MyPDO::getInstance()->compter("SELECT COUNT(*) AS nombre FROM victoire WHERE id_camp=?",$idCamp);
    }

    public static function resume(object $victoire): string {
        return self::OBJECTIFS[$victoire->objectif]['fait'].' : '.$victoire->detail;
    }

    // The same victory over the same camp only counts once per truce.
    public static function remporter(string $objectif, int $idCamp, int $idCampVaincu, string $detail): void {
        if($idCamp === $idCampVaincu){
            return;
        }
        $db = MyPDO::getInstance();
        $finDeTreve = Tools::formatDate(time() - dureeDuJeu(self::TREVE_SECONDES));
        if(!empty($db->query("SELECT id FROM victoire WHERE objectif=? AND id_camp=? AND id_camp_vaincu=? AND creato>? LIMIT 1",$objectif,$idCamp,$idCampVaincu,$finDeTreve))){
            return;
        }
        $db->query("INSERT INTO victoire (objectif,id_camp,id_camp_vaincu,detail,creato) VALUES (?,?,?,?,?)",$objectif,$idCamp,$idCampVaincu,$detail,Tools::now());
        $texte = (new Camp($idCamp))->nom.'. '.self::OBJECTIFS[$objectif]['fait'].' : '.$detail.'.';
        foreach($db->query("SELECT id FROM joueur WHERE etape_tuto>=?",Joueur::TUTO_END_STEP) as $ligne){
            Tools::addInfoPour((int) $ligne->id, 'Victoire', $texte, self::ILLUSTRATION, $idCamp);
        }
    }

    // No winner when neutral locals did it, and nothing counts against a player still learning the game.
    public static function siDirigeantTombe(Perso $perso, ?int $idCamp): void {
        if($idCamp === null || $perso->heros === null || $perso->joueur->enTuto()){
            return;
        }
        if(Heros::CATALOGUE[$perso->heros]['archetype'] === Heros::DIRIGEANT){
            self::remporter(self::DIRIGEANT, $idCamp, $perso->joueur->id_camp, $perso->nom);
        }
    }

    public static function siDirigeantIaTombe(array $heros, int $idCampIa, int $idCamp): void {
        foreach($heros as $fiche){
            if($fiche['archetype'] === Heros::DIRIGEANT){
                self::remporter(self::DIRIGEANT, $idCamp, $idCampIa, $fiche['nom']);
            }
        }
    }

    public static function siCampChasse(?int $idCampVaincu, int $idCamp): void {
        if($idCampVaincu === null){
            return;
        }
        $query = "SELECT id FROM planete WHERE id_camp=? LIMIT 1";
        if(empty(MyPDO::getInstance()->query($query,$idCampVaincu))){
            self::remporter(self::CHASSE, $idCamp, $idCampVaincu, (new Camp($idCampVaincu))->nom);
        }
    }

}
