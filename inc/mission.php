<?php
$mission = Mission::enCours($Joueur);
if($mission !== null){
    $infosMission = Mission::CATALOGUE[$mission['cle']];
?>
<section class="panneau" id="mission">
    <h2 class="panneau__titre"><?= Icone::html(Icone::MISSION) ?>Mission <?= $mission['rang'] ?>&nbsp;/&nbsp;<?= $mission['total'] ?></h2>
    <p><?= htmlspecialchars($infosMission['objectif']) ?></p>
    <div class="pastilles"><?= Vue::pastille('+'.$infosMission['prime'].ESPACE_INSECABLE.'cr', 'ok') ?></div>
    <div class="md3-actions"><?= Vue::lienTexte('?p='.$infosMission['page'], 'mission', 'Y aller', 'md3-button--tonal') ?></div>
</section>
<?php } ?>
