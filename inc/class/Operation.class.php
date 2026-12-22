<?php

// What the player can order above a planet, in the order the buttons are shown.
class Operation {

    public static function possibles(Joueur $joueur, Planete $planete): array {
        $operations = array(
            array('action' => Combat::ACTION_ENGAGER, 'cle' => Combat::ACTION_ENGAGER, 'libelle' => Combat::LIBELLE_ENGAGER, 'icone' => 'attaque', 'refus' => Combat::raisonPasDEngager($joueur, $planete)),
            array('action' => Combat::ACTION_BOMBARDER, 'cle' => Combat::ACTION_BOMBARDER, 'libelle' => 'Bombarder', 'icone' => 'bombardier', 'refus' => Combat::raisonPasDeBombardement($joueur, $planete)),
            array('action' => Combat::ACTION_DEBARQUER, 'cle' => Tuto::CLE_DEBARQUEMENT, 'libelle' => Combat::LIBELLE_DEBARQUER, 'icone' => 'debarquement', 'refus' => Combat::raisonPasDeDebarquement($joueur, $planete)),
            array('action' => Combat::ACTION_RAID, 'cle' => Combat::ACTION_RAID, 'libelle' => Combat::LIBELLE_RAID, 'icone' => 'furtif', 'refus' => Combat::raisonPasDeRaid($joueur, $planete)),
            array('action' => ArmeUltime::ACTION_TIRER, 'cle' => ArmeUltime::ACTION_TIRER, 'libelle' => 'Détruire la planète', 'icone' => 'arme_ultime', 'refus' => ArmeUltime::raisonPasDeTir($joueur, $planete)),
            array('action' => ArmeUltime::ACTION_ATTAQUER, 'cle' => ArmeUltime::ACTION_ATTAQUER, 'libelle' => 'Attaquer l\'arme ultime', 'icone' => 'chasseur', 'refus' => ArmeUltime::raisonPasDAttaque($joueur, $planete)),
        );
        return array_filter($operations, fn($operation) => $operation['refus'] === null);
    }

}
