<?php
$classes = 'onglet onglet--'.$page;
$attributs = '';
if($page === $activePage){
    $classes .= ' onglet--actif';
    $attributs = ' aria-current="page"';
}
if($page === Page::QUARTIER_GENERAL){
    $attributs .= Vue::imageDeFond(Officier::portrait($Joueur->id_camp));
}
?>
<a class="<?= $classes ?>" href="<?= Page::lien($page) ?>"<?= $attributs ?>>
    <span class="onglet__indicateur"><?= Icone::html(Page::MENU_ICONES[$page]) ?></span>
    <span class="onglet__nom"><?= $libelle ?></span>
</a>
