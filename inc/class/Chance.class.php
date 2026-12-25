<?php

// The odds of the agents: each table gives a percentage for the highest score it lists at or under the agent's.
class Chance {

    const MAX = 100;
    const ASSASSINAT = array(-100 => 0, -80 => 5, -60 => 10, -40 => 15, -20 => 20, 0 => 25, 20 => 30, 40 => 35, 50 => 40, 60 => 45, 80 => 50, 100 => 55);
    const DIPLOMATIE = array(-39 => 1, -29 => 3, -19 => 5, -9 => 10, 0 => 20, 10 => 30, 20 => 40, 30 => 50, 40 => 60, 50 => 70);
    // Sabotage, theft, corruption, rescue.
    const INFILTRATION = array(-1 => 0, 0 => 1, 10 => 10, 20 => 20, 30 => 30, 40 => 40, 50 => 50, 60 => 60, 70 => 70, 80 => 80, 90 => 90, 100 => 99);
    // Stirring a people up or calming it down.
    const REVOLTE = array(-20 => 1, -10 => 3, 0 => 5, 10 => 10, 20 => 20, 30 => 30, 40 => 40, 50 => 50, 60 => 60, 70 => 70, 80 => 80, 90 => 90, 100 => 99);
    const LEURRE = array(-20 => 10, -19 => 20, -9 => 40, 0 => 50, 10 => 60, 20 => 70, 30 => 80, 40 => 90, 50 => 92, 60 => 94, 70 => 95, 80 => 96, 90 => 98, 100 => 99);
    const REPERAGE = array(-20 => 99, -19 => 98, -9 => 96, 1 => 94, 11 => 90, 21 => 80, 31 => 70, 41 => 60, 51 => 50, 61 => 45, 71 => 40, 81 => 35, 91 => 30, 101 => 25);
    const FUITE = array(-20 => 15, -19 => 30, -9 => 40, 1 => 50, 11 => 70, 21 => 80, 31 => 85, 41 => 88, 51 => 90, 61 => 92, 71 => 94, 81 => 96, 91 => 98, 101 => 99);

    // A score under the whole table keeps the odds of its first line.
    public static function pourcent(array $table, int $score): int {
        $chance = $table[array_key_first($table)];
        foreach($table as $seuil => $pourcent){
            if($score >= $seuil){
                $chance = $pourcent;
            }
        }
        return $chance;
    }

    public static function tirer(int $pourcent): bool {
        return random_int(1, self::MAX) <= $pourcent;
    }

}
