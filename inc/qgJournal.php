<?php $evenements = Journal::derniers($Joueur->id); ?>
<section class="panneau">
    <h2 class="panneau__titre"><?= Icone::html(Icone::JOURNAL) ?>Journal<a class="panneau__lien" href="<?= Page::lien(Page::JOURNAL) ?>">Tout le journal</a></h2>
    <?php if(count($evenements) === 0){ ?>
    <p class="md3-secondary">Rien à signaler pour l'instant.</p>
    <?php } ?>
    <?= Vue::journal($evenements) ?>
</section>
