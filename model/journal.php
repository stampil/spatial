<?php
$numero = max(1, (int) giveInputString($_GET, 'page'));
$page = Journal::page($Joueur->id, $numero);
?>
<h1 class="titre-vue"><?= Icone::html(Icone::JOURNAL) ?>Journal</h1>
<section class="panneau">
    <h2 class="panneau__titre"><?= Icone::html(Icone::JOURNAL) ?>Événements<?= Vue::boutonRepli('journal') ?></h2>
    <?php if(count($page['evenements']) === 0){ ?>
    <p class="md3-secondary">Rien à signaler pour l'instant.</p>
    <?php } ?>
    <ul class="journal">
        <?php foreach($page['evenements'] as $evenement){ ?>
        <li><span class="journal__date"><?= htmlspecialchars($evenement->creato) ?></span><?= htmlspecialchars($evenement->message) ?></li>
        <?php } ?>
    </ul>
    <div class="md3-actions">
        <?php if($numero > 1){ ?>
        <a class="md3-button md3-button--tonal" href="?p=journal&amp;page=<?= $numero - 1 ?>">Plus récents</a>
        <?php } ?>
        <?php if($page['suite']){ ?>
        <a class="md3-button md3-button--tonal" href="?p=journal&amp;page=<?= $numero + 1 ?>">Plus anciens</a>
        <?php } ?>
    </div>
</section>
