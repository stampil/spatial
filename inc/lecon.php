<?php
$lecons = Mission::lecons($Joueur);
$numeroEnCours = Mission::leconEnCours($lecons);
$numeroMontre = (int) ($_GET[Mission::PARAMETRE_LECON] ?? $numeroEnCours);
if($Joueur->enTuto()){
?>
<section class="panneau lecon">
    <h2 class="panneau__titre"><?= Icone::html(Icone::MISSION).Tuto::TITRE ?></h2>
    <?php require 'inc/objectifsDuTuto.php'; ?>
</section>
<?php
}
elseif(isset($lecons[$numeroMontre])){
    $lecon = $lecons[$numeroMontre];
    $enCours = array_search(false, $lecon['objectifs'], true);
?>
<section class="panneau lecon">
    <h2 class="panneau__titre"><?= Icone::html(Icone::MISSION) ?>Leçon <?= $numeroMontre ?> · <?= $lecon['titre'] ?></h2>
    <nav class="lecon__choix" aria-label="Leçons">
        <?php foreach($lecons as $numero => $autre){ ?>
        <a class="lecon__case<?= $autre['finie'] ? ' lecon__case--finie' : '' ?>" href="<?= Page::lien(Page::QUARTIER_GENERAL, array(Mission::PARAMETRE_LECON => $numero)) ?>"
            data-infobulle="<?= $autre['titre'] ?>" aria-label="<?= $autre['titre'] ?>"<?= $numero === $numeroMontre ? ' aria-current="true"' : '' ?>><?= $numero ?></a>
        <?php } ?>
    </nav>
    <ol class="objectifs">
        <?php foreach($lecon['objectifs'] as $cle => $fait){
            $infosObjectif = Mission::CATALOGUE[$cle];
        ?>
        <li class="objectif<?= $fait ? ' objectif--fait' : '' ?>"<?= $cle === $enCours ? ' aria-current="step"' : '' ?>>
            <span class="objectif__case"></span>
            <?php if($fait){ ?>
            <?= htmlspecialchars($infosObjectif['objectif']) ?>
            <?php } else { ?>
            <a class="objectif__lien" href="<?= htmlspecialchars(Mission::adresse($Joueur, $cle)) ?>"><?= htmlspecialchars($infosObjectif['objectif']) ?></a>
            <span class="objectif__prime">+<?= $infosObjectif['prime'].ESPACE_INSECABLE ?>cr</span>
            <?php } ?>
        </li>
        <?php } ?>
    </ol>
</section>
<?php } ?>
