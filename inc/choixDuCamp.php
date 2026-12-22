<label class="faction" style="--accent:<?= htmlspecialchars($camp->couleur) ?>">
    <?= Vue::banniereCamp($camp->id) ?>
    <input type="radio" name="camp" value="<?= $camp->id ?>" required<?= $camp->id === $campBonus ? ' checked' : '' ?> />
    <?= Vue::emblemeCamp($camp->id, Vue::EMBLEME_GRAND) ?>
    <span class="faction__nom"><?= htmlspecialchars($camp->nom) ?></span>
    <span class="md3-secondary"><?= htmlspecialchars($camp->histoire) ?></span>
    <span class="faction__vaisseaux" aria-label="Design de la barge et des troupes de ce camp">
        <?= Vue::visuelVaisseau(Vaisseau::BARGE, $camp->id) ?>
        <?= Vue::visuelVaisseau(Vaisseau::TROUPE, $camp->id) ?>
    </span>
    <span class="faction__avantage"><?= htmlspecialchars($camp->avantage()) ?></span>
    <?php
    if($camp->id === $campBonus){
        echo Vue::pastille('Camp le moins peuplé : bonus +'.Camp::BONUS_INSCRIPTION.ESPACE_INSECABLE.'cr', Vue::PASTILLE_OK);
    }
    ?>
</label>
