<div class="forces" style="--camp:<?= Insigne::couleurDe($forces['id_camp']) ?>">
    <p class="forces__nom"><?= htmlspecialchars($forces['nom']) ?><?php if($forces['issue'] !== null){ ?><span class="forces__issue"><?= $forces['issue'] ?></span><?php } ?></p>
    <?php if(count($forces['heros']) > 0){ ?>
    <div class="forces__heros">
        <?php foreach($forces['heros'] as $heros){ ?>
        <span class="forces__meneur"><?= $heros['visuel'] ?><span><?= htmlspecialchars($heros['nom']) ?></span></span>
        <?php } ?>
    </div>
    <?php } ?>
    <div class="forces__unites">
        <?php
        foreach($forces['unites'] as $unite){
            require 'inc/uniteEnBataille.php';
        }
        ?>
    </div>
    <?php foreach($forces['barres'] as $barre){ ?>
    <div class="forces__barre">
        <span><?= $barre['nom'] ?></span>
        <span class="forces__piste"><span style="width:<?= intdiv($barre['valeur'] * EcranDeBataille::PERCENT, $barre['maximum']) ?>%"></span></span>
        <span class="forces__valeur"><?= $barre['valeur'] === 0 ? 'Détruit' : Vue::fraction($barre['valeur'], $barre['maximum']) ?></span>
    </div>
    <?php } ?>
</div>
