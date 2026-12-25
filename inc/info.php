<dialog class="information hologramme" aria-label="<?= htmlspecialchars($info['titre']) ?>">
    <div class="hologramme__gauche">
        <?= Vue::hologramme($info['illustration'], $info['id_camp']) ?>
        <?= Vue::rangDuRapport($rang, $nombreDeRapports) ?>
    </div>
    <div class="hologramme__droite">
        <div class="hologramme__recit">
            <?= Vue::enteteDuRapport($info['id_camp'], $info['creato']) ?>
            <h3><?= htmlspecialchars($info['titre']) ?></h3>
            <p><?= htmlspecialchars($info['texte']) ?></p>
        </div>
        <?php if($info['nommage'] === null){ ?>
        <form method="dialog" class="hologramme__actions">
            <?= $Joueur->enTuto() ? '' : Vue::lienDuRapport($info) ?>
            <button class="contour" autofocus>Fermer</button>
        </form>
        <?php } else { ?>
        <?= Vue::formulaire(Page::NOMMER_SYSTEME, array('systeme' => $info['nommage']), 'hologramme__actions', 'data-navigation') ?>
            <input type="text" class="md3-text" name="nom" maxlength="<?= Planete::NOM_LONGUEUR_MAX ?>" required aria-label="Nom du système" placeholder="Nommer ce système" />
            <button class="lumiere">Nommer</button>
            <button class="contour" name="garder" value="1" formnovalidate>Garder le nom</button>
        </form>
        <?php } ?>
    </div>
</dialog>
