<?php
$objectifs = Tuto::objectifs($Joueur);
$enCours = array_search(false, $objectifs, true);
?>
<ol class="objectifs">
    <?php foreach($objectifs as $texte => $fait){ ?>
    <li class="objectif<?= $fait ? ' objectif--fait' : '' ?>"<?= $texte === $enCours ? ' aria-current="step"' : '' ?>><span class="objectif__case"></span><?= htmlspecialchars($texte) ?></li>
    <?php } ?>
</ol>
