<?php foreach(ArmeUltime::tirsAutourDe($planete) as $tir){ ?>
<section class="panneau">
    <h2 class="panneau__titre"><?= Icone::html(Icone::ARME_ULTIME) ?>Arme ultime</h2>
    <p>Position : <?= (new Planete((int) $tir->id_depart))->getNom() ?></p>
    <p>Cible : <?= (new Planete((int) $tir->id_cible))->getNom() ?></p>
    <p>Tir : <span data-countdown="<?= htmlspecialchars($tir->fin) ?>"></span></p>
</section>
<?php } ?>
