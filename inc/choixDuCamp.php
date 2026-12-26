<label class="camp"<?= Vue::imageDeFond(Vue::fichierBanniereCamp($camp->id)) ?>>
    <input class="camp__choix" type="radio" name="camp" value="<?= $camp->id ?>" required<?= $camp->id === $campBonus ? ' checked' : '' ?>>
    <span class="camp__vaisseaux" aria-hidden="true">
        <?= Vue::visuelVaisseau(Vaisseau::BARGE, $camp->id) ?>
        <?= Vue::visuelVaisseau(Vaisseau::TROUPE, $camp->id) ?>
    </span>
    <span class="camp__nom"><?= Vue::emblemeCamp($camp->id, Vue::EMBLEME_GRAND) ?><?= htmlspecialchars($camp->nom) ?></span>
    <span class="camp__texte"><?= htmlspecialchars($camp->histoire) ?></span>
    <span class="camp__avantage"><?= htmlspecialchars($camp->avantage()) ?></span>
    <?php if($camp->id === $campBonus){ ?>
    <span class="camp__bonus">Camp le moins peuplé : +<?= Camp::BONUS_INSCRIPTION.ESPACE_INSECABLE ?>cr</span>
    <?php } ?>
</label>
