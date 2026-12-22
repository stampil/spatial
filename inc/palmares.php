<?php
$palmares = Victoire::palmares();
if(count($palmares) > 0){
?>
<section class="panneau">
    <h2 class="panneau__titre"><?= Icone::html(Icone::MISSION) ?>Palmarès<?= Vue::boutonRepli('palmares') ?></h2>
    <ul class="journal">
        <?php foreach($palmares as $victoire){ ?>
        <li>
            <span class="journal__date"><?= htmlspecialchars($victoire->creato) ?></span>
            <span><?= Camp::libelle((int) $victoire->id_camp) ?> · <?= htmlspecialchars(Victoire::resume($victoire)) ?></span>
        </li>
        <?php } ?>
    </ul>
</section>
<?php } ?>
