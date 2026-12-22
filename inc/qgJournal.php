<?php $evenements = Journal::depuisHier($Joueur->id); ?>
<section class="panneau">
    <h2 class="panneau__titre"><?= Icone::html(Icone::JOURNAL) ?>Journal<?= Vue::boutonRepli('tableau-journal') ?></h2>
    <?php if(count($evenements) === 0){ ?>
    <p class="md3-secondary">Rien à signaler depuis hier.</p>
    <?php } ?>
    <ul class="journal">
        <?php foreach($evenements as $evenement){ ?>
        <li><span class="journal__date"><?= htmlspecialchars($evenement->creato) ?></span><?= htmlspecialchars($evenement->message) ?></li>
        <?php } ?>
    </ul>
    <a href="<?= Page::lien(Page::JOURNAL) ?>">Tout le journal</a>
</section>
