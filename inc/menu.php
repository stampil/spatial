<?php
$activePage = Page::PARENTS[$p] ?? $p;
if(!isset($Joueur)){
?>
<header class="md3-top-app-bar">
    <div class="md3-top-app-bar__lead">
        <a class="md3-top-app-bar__title marque" href="?p=<?= Page::ACCUEIL_VISITEUR ?>"><img class="marque__logo" src="<?= MARQUE_LOGO ?>" alt="" width="60" height="60" decoding="async"><span><?= MARQUE_NOM ?><small><?= MARQUE_SOUS_TITRE ?></small></span></a>
        <span class="sante" id="sante" role="status" aria-live="polite" hidden><span class="sante__point" aria-hidden="true"></span><span class="sante__texte"></span></span>
    </div>
    <nav class="md3-top-app-bar__nav" aria-label="Navigation principale">
        <?php foreach(Page::MENU_VISITEUR as $page => $label){ ?>
        <a class="md3-nav-link<?= $page === $activePage ? ' md3-nav-link--active' : '' ?>" href="?p=<?= $page ?>"<?= $page === $activePage ? ' aria-current="page"' : '' ?>><?= $label ?></a>
        <?php } ?>
    </nav>
</header>
<?php
}
else{
    $camp = new Camp($Joueur->id_camp);
    $libelles = array_replace(Page::MENU_JOUEUR, Page::MENU_LIBELLES_COURTS);
    $pagesDuMenu = array_diff_key(Page::MENU_JOUEUR, array_flip(Page::MENU_BAS));
    $administrateur = $Joueur->peutReinitialiser();
?>
<header class="barre">
    <?php if(isset(Page::PARENTS[$p])){ ?>
    <a class="md3-icon-link" href="?p=<?= Page::PARENTS[$p] ?>" aria-label="Retour">&larr;</a>
    <?php } ?>
    <a class="barre__marque" href="?p=<?= Page::ACCUEIL_JOUEUR ?>"><img src="<?= MARQUE_LOGO ?>" alt="<?= APP_TITLE ?>" width="32" height="32" decoding="async"><span class="barre__nom"><?= APP_TITLE ?></span></a>
    <?php if($Joueur->etape_tuto >= Tuto::ETAPE_USINE){ require 'inc/hud.php'; } ?>
    <span class="sante" id="sante" role="status" aria-live="polite" hidden><span class="sante__point" aria-hidden="true"></span><span class="sante__texte"></span></span>
    <span class="barre__joueur"><span class="md3-camp-dot" style="background:<?= htmlspecialchars($camp->couleur) ?>" aria-hidden="true"></span><span class="barre__nom"><?= htmlspecialchars($Joueur->nom) ?> · <?= htmlspecialchars($camp->nom) ?></span></span>
    <button type="button" class="md3-icon-link musique" aria-label="<?= MUSIQUE_LABEL ?>" aria-pressed="true"><span class="musique__son"><?= Icone::html(Icone::SON) ?></span><span class="musique__muet"><?= Icone::html(Icone::MUET) ?></span></button>
    <audio class="musique__piste" src="<?= MUSIQUE_FICHIER ?>" loop preload="none"></audio>
    <details class="md3-menu<?= $administrateur ? '' : ' md3-menu--compact' ?>">
        <summary aria-label="<?= MENU_ICON_LABEL ?>"><?= Icone::html(Icone::MENU) ?></summary>
        <div class="md3-menu__liste">
            <?php foreach($pagesDuMenu as $page => $label){ ?>
            <a class="md3-menu__page" href="?p=<?= $page ?>"><?= $label ?></a>
            <?php } ?>
            <?php if($administrateur){ echo Vue::boutonsReset(); } ?>
        </div>
    </details>
</header>
<nav class="rail" aria-label="Navigation principale">
    <?php foreach($libelles as $page => $label){ ?>
    <?php $ordreCompact = array_search($page, Page::MENU_BAS, true); ?>
    <a class="onglet<?= $ordreCompact === false ? ' onglet--bureau' : '' ?><?= $page === $activePage ? ' onglet--actif' : '' ?>" href="?p=<?= $page ?>"<?= $ordreCompact === false ? '' : ' style="--ordre-compact:'.$ordreCompact.'"' ?><?= $page === $activePage ? ' aria-current="page"' : '' ?>>
        <span class="onglet__indicateur"><?php if(isset(Page::MENU_ICONES[$page])){ echo Icone::html(Page::MENU_ICONES[$page]); } else { echo Vue::emblemeCamp($Joueur->id_camp, Vue::ICONE_VAISSEAU_TAILLE); } ?></span>
        <?= $label ?>
    </a>
    <?php } ?>
</nav>
<?php } ?>
