<?php

// What the player can order above a planet, in the order the buttons are shown.
class Operation {

    public static function possibles(Joueur $joueur, Planete $planete): array {
        $operations = array(
            array(
                'action' => Combat::ACTION_ENGAGER,
                'cle' => Combat::ACTION_ENGAGER,
                'libelle' => Combat::LIBELLE_ENGAGER,
                'icone' => Icone::ATTAQUE,
                'refus' => Combat::raisonPasDEngager($joueur, $planete),
            ),
            array(
                'action' => Combat::ACTION_BOMBARDER,
                'cle' => Combat::ACTION_BOMBARDER,
                'libelle' => 'Bombarder',
                'icone' => Icone::BOMBARDIER,
                'refus' => Combat::raisonPasDeBombardement($joueur, $planete),
            ),
            self::frappe($joueur, $planete, Frappe::MILITAIRE),
            self::frappe($joueur, $planete, Frappe::CIVILE),
            self::frappe($joueur, $planete, Frappe::GENERALE),
            array(
                'action' => Combat::ACTION_DEBARQUER,
                'cle' => Tuto::CLE_DEBARQUEMENT,
                'libelle' => Combat::LIBELLE_DEBARQUER,
                'icone' => Icone::DEBARQUEMENT,
                'refus' => Combat::raisonPasDeDebarquement($joueur, $planete),
            ),
            array(
                'action' => Combat::ACTION_RAID,
                'cle' => Combat::ACTION_RAID,
                'libelle' => Combat::LIBELLE_RAID,
                'icone' => Icone::FURTIF,
                'refus' => Combat::raisonPasDeRaid($joueur, $planete),
            ),
            array(
                'action' => ArmeUltime::ACTION_TIRER,
                'cle' => ArmeUltime::ACTION_TIRER,
                'libelle' => 'Détruire la planète',
                'icone' => Icone::ARME_ULTIME,
                'refus' => ArmeUltime::raisonPasDeTir($joueur, $planete),
            ),
            array(
                'action' => ArmeUltime::ACTION_ATTAQUER,
                'cle' => ArmeUltime::ACTION_ATTAQUER,
                'libelle' => 'Attaquer l\'arme ultime',
                'icone' => Icone::CHASSEUR,
                'refus' => ArmeUltime::raisonPasDAttaque($joueur, $planete),
            ),
        );
        return array_filter($operations, fn($operation) => $operation['refus'] === null);
    }

    private static function frappe(Joueur $joueur, Planete $planete, string $genre): array {
        return array(
            'action' => $genre,
            'cle' => $genre,
            'libelle' => Frappe::LIBELLES[$genre],
            'icone' => Icone::BOMBARDIER,
            'refus' => Frappe::raisonPas($joueur, $planete, $genre),
        );
    }

}
