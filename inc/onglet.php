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
    <span class="onglet__ecran onde-radio"><img class="onglet__portrait<?= $interlocuteur['perso'] ? ' onglet__portrait--perso' : '' ?>" src="<?= $interlocuteur['portrait'] ?>" alt=""></span>
    <?php } ?>
    <span class="onglet__indicateur"><?= Icone::html(Page::MENU_ICONES[$page]) ?></span>
    <span class="onglet__nom"><?= $libelle ?></span>
</a>
