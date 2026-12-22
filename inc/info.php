<dialog class="popin" data-auto aria-label="<?= htmlspecialchars($info['titre']) ?>">
    <?php
    if($info['illustration'] !== null){
        echo Vue::bandeau($info['illustration']);
    }
    ?>
    <h3><?= htmlspecialchars($info['titre']) ?></h3>
    <?php if($info['id_camp'] !== null){ ?>
    <p class="popin__camp"><?= Vue::emblemeCamp($info['id_camp'], Vue::ICONE_VAISSEAU_TAILLE).htmlspecialchars(Camp::nomDe($info['id_camp'])) ?></p>
    <?php } ?>
    <p><?= htmlspecialchars($info['texte']) ?></p>
    <?php if($info['nommage'] === null){ ?>
    <form method="dialog"><?= Vue::boutonIcone(Icone::FERMER, 'Fermer', false, Vue::BOUTON_TONAL) ?></form>
    <?php } else { ?>
    <?= Vue::formulaire(Page::NOMMER_SYSTEME, array('systeme' => $info['nommage']), '', 'data-navigation') ?>
        <div class="ligne-jeu">
            <input type="text" class="md3-text" name="nom" maxlength="<?= Planete::NOM_LONGUEUR_MAX ?>" required aria-label="Nom du système" placeholder="Nommer ce système" />
            <?= Vue::boutonIcone(Icone::VALIDER, 'Nommer', false, Vue::BOUTON_TONAL) ?>
            <?= Vue::boutonIcone(Icone::FERMER, 'Garder le nom', false, Vue::BOUTON_TONAL, ' name="garder" value="1" formnovalidate') ?>
        </div>
    </form>
    <?php } ?>
</dialog>
