<?php

class Detournement {

    const DUREE_HEURES = 6;
    const POURCENT = 50;
    const PERCENT = 100;

    public static function appliquer(Planete $planete): void {
        if($planete->revenuNet() <= 0){
            Tools::addMessage('Les Pirates repartent bredouilles : '.$planete->nom.' ne leur rapporte rien.');
            return;
        }
        $db = MyPDO::getInstance();
        $query = "UPDATE " . MyPDO::DB_FLAG . "planete SET detournement_fin=? WHERE id=? AND (detournement_fin IS NULL OR detournement_fin<=?)";
        $db->query($query,Tools::nowPlus(self::DUREE_HEURES * Planete::SECONDS_PER_HOUR),$planete->id,Tools::now());
        if($db->lastRowCount !== 1){
            Tools::addMessage('Les revenus de '.$planete->nom.' sont déjà détournés : les Pirates ne prélèvent rien de plus.');
            return;
        }
        Tools::addMessage('Les Pirates détournent '.self::POURCENT.ESPACE_INSECABLE.'% des revenus de '.$planete->nom.' pendant '.self::DUREE_HEURES.' h, sans conquérir la planète.');
    }

}
