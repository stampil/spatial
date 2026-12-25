<?php
$palmares = Victoire::palmares();
if(count($palmares) > 0){
?>
<section class="panneau camps__palmares">
    <h2 class="panneau__titre"><?= Icone::html(Icone::MISSION) ?>Palmarès<?= Vue::boutonRepli('palmares') ?></h2>
    <ul class="journal">
        <?php foreach($palmares as $victoire){ ?>
        <li>
            <span class="journal__date"><?= date(Vue::JOUR_DU_JOURNAL, strtotime($victoire->creato)) ?></span>
            <span><?= Camp::libelle((int) $victoire->id_camp) ?> · <?= htmlspecialchars(Victoire::resume($victoire)) ?></span>
        </li>
        <?php } ?>
    </ul>
</section>
<?php } ?>
