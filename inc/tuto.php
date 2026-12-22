<?php $bulle = Tuto::bulle($Joueur, $p); ?>
<?php if($bulle !== null){ ?>
<div class="tuto-bulle" role="note">
    <p class="tuto-bulle__consigne"><?= htmlspecialchars(elider($bulle['consigne'])) ?><?php if($bulle['echeance'] !== null){ ?> : <span data-countdown="<?= htmlspecialchars($bulle['echeance']) ?>"></span><?php } ?></p>
    <?php if($bulle['bouton'] === Tuto::BOUTON_EXPLICATION){ ?>
    <?= Vue::formulaire(Page::TUTO_EXPLICATION_LUE, array(), 'tuto-bulle__actions') ?>
        <button type="submit" class="md3-button md3-button--tonal"><?= Tuto::BOUTON_EXPLICATION ?></button>
    </form>
    <?php } elseif($bulle['bouton'] === Tuto::BOUTON_VALIDER){ ?>
    <?= Vue::formulaire(Page::TUTO_SUIVANT, array(), 'tuto-bulle__actions') ?>
        <button type="submit" class="md3-button md3-button--tonal" data-tuto="<?= Tuto::CLE_COMPRENDRE ?>"><?= Tuto::BOUTON_VALIDER ?></button>
    </form>
    <?php } ?>
</div>
<?php } ?>
<?php if(Tuto::iconesAMontrer($Joueur)){ ?>
<?= Vue::formulaire(Page::MASQUER_AIDE_ICONES, array(), 'tuto-icones', 'hidden') ?>
</form>
<?php } ?>
