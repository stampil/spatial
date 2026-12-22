<?php
// A phone keeps the tabs of MENU_BAS, in that order; the others only show on a computer.
$ordreCompact = array_search($page, Page::MENU_BAS, true);
$classes = 'onglet';
$attributs = '';
if($ordreCompact === false){
    $classes .= ' onglet--bureau';
}
else{
    $attributs .= ' style="--ordre-compact:'.$ordreCompact.'"';
}
if($page === $activePage){
    $classes .= ' onglet--actif';
    $attributs .= ' aria-current="page"';
}
$pictogramme = isset(Page::MENU_ICONES[$page])
    ? Icone::html(Page::MENU_ICONES[$page])
    : Vue::emblemeCamp($Joueur->id_camp, Vue::ICONE_VAISSEAU_TAILLE);
?>
<a class="<?= $classes ?>" href="<?= Page::lien($page) ?>"<?= $attributs ?>>
    <span class="onglet__indicateur"><?= $pictogramme ?></span>
    <?= $libelle ?>
</a>
