<?php

// What the AI orders for a side: it follows the standing orders of the player it replaces.
class Tactique {

    const BLESSE_POURCENT = 35;

    public static function choisir(CombatParTours $combat): array {
        $id = $combat->acteur();
        $cote = $combat->coteQuiJoue();
        if($combat->peutSeReplier($cote) && $combat->veutSeReplier($cote)){
            return self::ordre(CombatParTours::RETRAITE, null);
        }
        if($combat->camp($cote)['inoffensif']){
            return self::ordre(CombatParTours::ATTENTE, null);
        }
        if($combat->refus(CombatParTours::RELEVE, null) === null && self::releveUtile($combat)){
            return self::ordre(CombatParTours::RELEVE, null);
        }
        if($combat->refus(CombatParTours::ASSAUT, null) === null){
            return self::ordre(CombatParTours::ASSAUT, null);
        }
        $tir = self::tirer($combat, $cote);
        $blesse = self::plusAbime($combat, $id, $cote);
        if($blesse !== null && $combat->refus(CombatParTours::REPARATION, $blesse) === null && $combat->reparationPossible($id, $blesse) > $tir['effet']){
            return self::ordre(CombatParTours::REPARATION, $blesse);
        }
        return $tir['effet'] > 0 ? self::ordre($tir['ordre'], $tir['cible']) : self::ordre(CombatParTours::ATTENTE, null);
    }

    private static function ordre(string $ordre, ?string $cible): array {
        return array('ordre' => $ordre, 'cible' => $cible);
    }

    // A worn-out type gives its place to one in better shape.
    private static function releveUtile(CombatParTours $combat): bool {
        $part = self::partDeVie($combat->unitesRelevees());
        return $part < self::BLESSE_POURCENT / CombatParTours::PERCENT && $part < self::partDeVie($combat->unitesDeReleve());
    }

    private static function partDeVie(array $unites): float {
        return array_sum(array_column($unites, 'vie')) / array_sum(array_column($unites, 'maximum'));
    }

    // The best shot of the combatant: its target, then the weapon that hurts it most.
    private static function tirer(CombatParTours $combat, string $cote): array {
        $tir = $combat->tir($combat->acteur());
        $cible = self::cible($combat, $cote, $tir);
        $choix = array('ordre' => CombatParTours::ATTAQUE, 'cible' => $cible, 'effet' => $combat->effetPrevu(CombatParTours::ATTAQUE, $tir, $cible));
        if($combat->refus(CombatParTours::SPECIAL, $cible) !== null){
            return $choix;
        }
        $effet = $combat->effetPrevu(CombatParTours::SPECIAL, $tir, $cible);
        return $effet > $choix['effet'] ? array('ordre' => CombatParTours::SPECIAL, 'cible' => $cible, 'effet' => $effet) : $choix;
    }

    // Either the one target of the whole fleet, or the one that falls the soonest under these guns.
    public static function cible(CombatParTours $combat, string $cote, array $tir): string {
        if($combat->tirGroupe($cote)){
            return $combat->cibleCommune($cote);
        }
        $cibles = $combat->ciblesVoulues($cote, $combat->presents(Combat::ADVERSAIRE[$cote]));
        $choix = $cibles[0];
        $meilleure = 0;
        foreach($cibles as $cible){
            $part = $combat->degatsAttendus($tir, $cible) / $combat->resistance($cible);
            if($part > $meilleure){
                $meilleure = $part;
                $choix = $cible;
            }
        }
        return $choix;
    }

    private static function plusAbime(CombatParTours $combat, string $id, string $cote): ?string {
        $choix = null;
        $plusBas = self::BLESSE_POURCENT / CombatParTours::PERCENT;
        foreach($combat->presents($cote) as $allie){
            $part = $combat->vie($allie) / $combat->combattant($allie)['vieMax'];
            if($part < $plusBas && $combat->reparationPossible($id, $allie) > 0){
                $plusBas = $part;
                $choix = $allie;
            }
        }
        return $choix;
    }

}
