<?php

// What a special weapon does beyond a plain shot. Each unit has one, and only a few shots for it.
class ArmeSpeciale {

    const DIRECT = 'direct';
    // The shield does not stop it.
    const PERCE = 'perce';
    // Those beside the target take a part of the blow.
    const ECLATS = 'eclats';
    const PART_DES_VOISINS_POURCENT = 50;
    // The whole enemy line shares it.
    const ZONE = 'zone';
    // The target loses its next turn.
    const ENTRAVE = 'entrave';
    // The whole enemy line loses its next turn.
    const BROUILLAGE = 'brouillage';
    // Shields down in space, machines stopped on the ground.
    const IEM = 'iem';
    const SANS_CIBLE = array(self::ZONE, self::BROUILLAGE, self::IEM);

    public static function toucheLaLigne(array $arme): bool {
        return in_array($arme['effet'], self::SANS_CIBLE, true);
    }

}
