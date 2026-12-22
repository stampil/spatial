<?php
$numero = max(1, (int) giveInputString($_GET, 'page'));
$journal = Journal::page($Joueur->id, $numero);
?>
<h1 class="titre-vue"><?= Icone::html(Icone::JOURNAL) ?>Journal</h1>
<section class="panneau">
    <h2 class="panneau__titre"><?= Icone::html(Icone::JOURNAL) ?>Événements<?= Vue::boutonRepli('journal') ?></h2>
    <?php if(count($journal['evenements']) === 0){ ?>
    <p class="md3-secondary">Rien à signaler pour l'instant.</p>
    <?php } ?>
    <?= Vue::journal($journal['evenements']) ?>
    <div class="md3-actions">
        <?php if($numero > 1){ ?>
        <a class="md3-button <?= Vue::BOUTON_TONAL ?>" href="<?= Page::lien(Page::JOURNAL, array('page' => $numero - 1)) ?>">Plus récents</a>
        <?php } ?>
        <?php if($journal['suite']){ ?>
        <a class="md3-button <?= Vue::BOUTON_TONAL ?>" href="<?= Page::lien(Page::JOURNAL, array('page' => $numero + 1)) ?>">Plus anciens</a>
        <?php } ?>
    </div>
</section>
