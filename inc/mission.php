<?php
$mission = Mission::enCours($Joueur);
if($mission !== null){
    $infosMission = Mission::CATALOGUE[$mission['cle']];
?>
<section class="panneau mission" id="mission">
    <h2 class="panneau__titre"><?= Icone::html(Icone::MISSION) ?>Mission <?= $mission['rang'] ?>&nbsp;/&nbsp;<?= $mission['total'] ?></h2>
    <?= Vue::pastille('+'.$infosMission['prime'].ESPACE_INSECABLE.'cr', Vue::PASTILLE_OK) ?>
    <p><?= htmlspecialchars($infosMission['objectif']) ?></p>
    <?= Vue::lienTexte(Mission::adresse($Joueur, $mission['cle']), Icone::MISSION, 'Y aller', Vue::BOUTON_TONAL) ?>
</section>
<?php } ?>
