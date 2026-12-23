<?php

// Troops that slip in or out of a blockaded planet leave some of theirs behind.
class Blocus {

    const PERTE_PAR_VAISSEAU_POURCENT = 5;
    const PERTE_PAR_ESCADRON_POURCENT = 2;
    const PERCENT = 100;

    // The chance of losing each unit, out of a hundred.
    public static function risque(Planete $planete): int {
        if(!$planete->sousBlocus()){
            return 0;
        }
        $escadrons = $planete->flotte_adverse;
        $vaisseaux = 0;
        foreach($planete->assiegeants() as $idAssiegeant){
            foreach(Vaisseau::escadre($planete->id, $idAssiegeant) as $type => $nombre){
                if(in_array($type, Combat::LEGERS, true)){
                    $escadrons += $nombre;
                }
                else{
                    $vaisseaux += $nombre;
                }
            }
        }
        return min(self::PERCENT, $vaisseaux * self::PERTE_PAR_VAISSEAU_POURCENT + $escadrons * self::PERTE_PAR_ESCADRON_POURCENT);
    }

    // The ground units given by their ids run the blockade of the planet.
    public static function forcer(Joueur $joueur, Planete $planete, array $troupes): void {
        $risque = $joueur->enTuto() ? 0 : self::risque($planete);
        $perdues = array();
        foreach($troupes as $id){
            if(random_int(1, self::PERCENT) <= $risque){
                $perdues[] = $id;
            }
        }
        if(count($perdues) === 0){
            return;
        }
        Vaisseau::enregistrerCombat(array(), $perdues);
        $texte = 'Blocus de '.$planete->nom.' forcé : '.quantite('troupe', 'troupes', count($perdues)).' '.__('perdue', 'perdues', count($perdues)).'.';
        Tools::addMessagePour($joueur->id, $texte);
        Journal::ajouter($joueur->id, $texte);
    }

}
