<?php
$revenu = $Joueur->revenuDetaille();
$puissance = Vaisseau::puissanceDe($Joueur->id);
$systemes = array();
foreach($colonies as $colonie){
    $systemes[$colonie->id_systeme] = true;
}
?>
<div class="chiffres-cles">
    <div class="panneau">
        <span class="chiffres-cles__titre">Revenu net</span>
        <span class="chiffres-cles__valeur <?= Vue::classeDuRevenu($revenu['net']) ?>"><?= Vue::signe($revenu['net']) ?> cr/h</span>
        <?= Vue::note(Vue::detailDuRevenu($revenu)) ?>
    </div>
    <div class="panneau">
        <span class="chiffres-cles__titre">Colonies</span>
        <span class="chiffres-cles__valeur"><?= count($colonies) ?></span>
        <?= Vue::note('dans '.quantite('systeme', 'systemes', count($systemes))) ?>
    </div>
    <div class="panneau">
        <span class="chiffres-cles__titre">Force de frappe</span>
        <span class="chiffres-cles__valeur"><?= $puissance['force'] ?></span>
        <?= Vue::note(quantite('vaisseau', 'vaisseaux', $puissance['vaisseaux']).' · '.quantite('troupe', 'troupes', $puissance['troupes'])) ?>
    </div>
    <?php if(!$Joueur->enTuto()){ ?>
    <div class="panneau">
        <span class="chiffres-cles__titre">Entretien</span>
        <span class="chiffres-cles__valeur"><?= Effectif::occupe($Joueur) ?>&nbsp;/&nbsp;<?= Effectif::maximum($Joueur) ?></span>
    </div>
    <?php } ?>
</div>
