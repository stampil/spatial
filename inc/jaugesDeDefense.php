<?= Vue::jauge('Bouclier', $defense['bouclier'], max($planete->bouclierMax(), $defense['bouclier']), Icone::BOUCLIER, 'bouclier') ?>
<?= Vue::jauge('Canon', $defense['canon'], max($planete->canonMax(), $defense['canon']), Icone::CANON, 'canon') ?>
<?= Vue::jauge('Garnison', $defense['troupes'], max(Planete::troupesDeBase($planete->slot), $defense['troupes']), Icone::PERSOS, 'troupes') ?>
