<?php
$corrompues = Corruption::corrompues($Joueur);
if(count($corrompues) > 0){
?>
<section class="panneau">
    <h2 class="panneau__titre"><?= Icone::html(Icone::CORROMPRE) ?>Corruption</h2>
    <?php
    foreach($corrompues as $ligne){
        $corrompue = new Planete((int) $ligne->id);
        $part = Corruption::part($corrompue);
        $gain = $part > 0 ? ' · +'.$part.ESPACE_INSECABLE.'cr/h' : '';
    ?>
    <p><?= $corrompue->getNom() ?> · <?= Corruption::nom($corrompue->corruption).$gain ?></p>
    <?php } ?>
</section>
<?php } ?>
