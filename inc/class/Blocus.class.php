<?php

// Whoever comes under the guns of an enemy without an escort leaves some of his units behind.
class Blocus {

    const PERTE_PAR_VAISSEAU_POURCENT = 5;
    const PERTE_PAR_ESCADRON_POURCENT = 2;
    const PERCENT = 100;

    // The chance of losing each unit, out of a hundred.
    public static function risque(Planete $planete): int {
        if(!$planete->sousBlocus()){
            return 0;
        }
        $risque = self::risqueFaceA(array(Vaisseau::CHASSEUR => $planete->flotte_adverse));
        foreach($planete->assiegeants() as $idAssiegeant){
            $risque += self::risqueFaceA(Vaisseau::escadre($planete->id, $idAssiegeant));
        }
        return min(self::PERCENT, $risque);
    }

    // The enemies are given by type.
    private static function risqueFaceA(array $ennemis): int {
        $risque = 0;
        foreach($ennemis as $type => $nombre){
            $perte = in_array($type, Combat::LEGERS, true) ? self::PERTE_PAR_ESCADRON_POURCENT : self::PERTE_PAR_VAISSEAU_POURCENT;
            $risque += $nombre * $perte;
        }
        return min(self::PERCENT, $risque);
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
        Tools::addMessagePour($joueur->id, 'Blocus de '.$planete->nomComplet().' forcé : '.quantite('troupe', 'troupes', count($perdues)).' '.__('perdue', 'perdues', count($perdues)).'.');
    }

    // Unarmed ships never stay among enemies: some are shot down, the others run. Held by a gravity well or without a refuge, all are lost.
    public static function chasser(Joueur $joueur, Planete $planete, array $ennemis): void {
        $puits = $ennemis[Vaisseau::RESTRICTOR] > 0 || ($planete->station_puits && $ennemis[Vaisseau::STATION] > 0);
        $sansIssue = $puits || $planete->refugePour($joueur) === null;
        $risque = $sansIssue ? self::PERCENT : self::risqueFaceA($ennemis);
        $abattus = array();
        $types = array();
        $vaisseaux = Vaisseau::enVue($planete->id, $joueur->id);
        foreach($vaisseaux as $vaisseau){
            if(random_int(1, self::PERCENT) <= $risque){
                $abattus[] = $vaisseau->id;
                $types[] = $vaisseau->type;
            }
        }
        if(count($abattus) > 0){
            Vaisseau::abattre($abattus);
            Tools::addMessagePour($joueur->id, $planete->nomComplet().' : sans escorte, vous perdez '.Vaisseau::resume(array_count_values($types)).'.');
        }
        if(count($abattus) < count($vaisseaux)){
            Tools::addMessagePour($joueur->id, $planete->nomComplet().' : orbite ennemie, vos vaisseaux sans escorte se replient.');
            Combat::faireFuir($joueur, $planete);
        }
    }

}
