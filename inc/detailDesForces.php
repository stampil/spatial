<h3 class="fenetre-bataille__sous-titre" style="--camp:<?= Insigne::couleurDe($forces['id_camp']) ?>"><?= htmlspecialchars($forces['nom']) ?></h3>
<ul class="detail-forces">
    <?php foreach($forces['heros'] as $heros){ ?>
    <li class="detail-forces__ligne detail-forces__ligne--meneur"><?= $heros['visuel'] ?><span class="detail-forces__nom"><?= htmlspecialchars($heros['nom']) ?></span><span><?= Heros::ARCHETYPES[$heros['archetype']]['nom'] ?></span></li>
    <?php } ?>
    <?php foreach($forces['unites'] as $unite){ ?>
    <li class="detail-forces__ligne">
        <?= $unite['visuel'] ?>
        <span class="detail-forces__nom"><?= htmlspecialchars($unite['nom']) ?></span>
        <span><?= $unite['reste'] ?></span>
        <?php if($unite['perdues'] > 0){ ?>
        <span class="detail-forces__pertes">−<?= $unite['perdues'] ?></span>
        <?php } ?>
        <?php if($unite['parties'] > 0){ ?>
        <span><?= $unite['parties'] ?> en repli</span>
        <?php } ?>
    </li>
    <?php } ?>
    <?php foreach($forces['barres'] as $barre){ ?>
    <li class="detail-forces__ligne"><span class="detail-forces__nom"><?= $barre['nom'] ?></span><span><?= Vue::fraction($barre['valeur'], $barre['maximum']) ?></span></li>
    <?php } ?>
</ul>
