<?php
$classes = 'onglet onglet--'.$page;
$attributs = '';
if($page === $activePage){
    $classes .= ' onglet--actif';
    $attributs = ' aria-current="page"';
}
?>
<a class="<?= $classes ?>" href="<?= Page::lien($page) ?>"<?= $attributs ?>>
    <?php if($page === Page::QUARTIER_GENERAL){ ?>
    <?php require 'inc/ecranOfficier.php'; ?>
    <?php } ?>
    <span class="onglet__indicateur"><?= Icone::html(Page::MENU_ICONES[$page]) ?></span>
    <span class="onglet__nom"><?= $libelle ?></span>
</a>
