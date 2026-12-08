<?php $bulle = Tuto::bulle($Joueur, $p); ?>
<?php if($bulle !== null){ ?>
<div class="tuto-bulle" role="note">
    <p class="tuto-bulle__consigne"><?= htmlspecialchars(elider($bulle['consigne'])) ?></p>
    <?php if($bulle['detail'] !== null){ ?>
    <p class="tuto-bulle__detail"><?= htmlspecialchars(elider($bulle['detail'])) ?></p>
    <?php } ?>
    <?php if($bulle['bouton'] === Tuto::BOUTON_EXPLICATION){ ?>
    <form class="tuto-bulle__actions" method="POST" action="?p=tutoExplicationLue">
        <?= csrfField() ?>
        <button type="submit" class="md3-button md3-button--tonal"><?= Tuto::BOUTON_EXPLICATION ?></button>
    </form>
    <?php } elseif($bulle['bouton'] === Tuto::BOUTON_VALIDER){ ?>
    <form class="tuto-bulle__actions" method="POST" action="?p=tutoSuivant">
        <?= csrfField() ?>
        <button type="submit" class="md3-button md3-button--tonal" data-tuto="<?= Tuto::CLE_COMPRENDRE ?>"><?= Tuto::BOUTON_VALIDER ?></button>
    </form>
    <?php } ?>
</div>
<?php } ?>
<?php if(Tuto::iconesAMontrer($Joueur)){ ?>
<form class="tuto-icones" method="POST" action="?p=masquerAideIcones" hidden>
    <?= csrfField() ?>
</form>
<?php } ?>
