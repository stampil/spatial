<?php
$revenu = $Joueur->revenuDetaille();
$puissance = Vaisseau::puissanceDe($Joueur->id);
$systemes = array();
foreach($colonies as $colonie){
    $systemes[$colonie->id_systeme] = true;
}
?>
<div class="chiffres-cles">
    <?php
    echo Vue::chiffreCle('Revenu net', Vue::signe($revenu['net']).' cr/h', Vue::note(Vue::detailDuRevenu($revenu)), Vue::classeDuRevenu($revenu['net']));
    echo Vue::chiffreCle('Colonies', count($colonies), Vue::note('dans '.quantite('systeme', 'systemes', count($systemes))));
    $effectifs = quantite('vaisseau', 'vaisseaux', $puissance['vaisseaux']).' · '.quantite('troupe', 'troupes', $puissance['troupes']);
    echo Vue::chiffreCle('Force de frappe', $puissance['force'], Vue::note($effectifs));
    if(!$Joueur->enTuto()){
        echo Vue::chiffreCle('Places', Vue::fraction(Effectif::occupe($Joueur), Effectif::maximum($Joueur)));
    }
    ?>
</div>
