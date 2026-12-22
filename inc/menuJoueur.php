<?php
$camp = $Joueur->getCamp();
$pagesDuMenu = array_diff_key(Page::MENU_JOUEUR, array_flip(Page::MENU_BAS));
$administrateur = $Joueur->peutReinitialiser();
?>
<header class="barre">
    <?php if(isset(Page::PARENTS[$pageAffichee])){ ?>
    <a class="md3-icon-link" href="<?= Page::lien($activePage) ?>" aria-label="Retour">&larr;</a>
    <?php } ?>
    <a class="barre__marque" href="<?= Page::lien(Page::ACCUEIL_JOUEUR) ?>">
        <img src="<?= MARQUE_LOGO ?>" alt="<?= APP_TITLE ?>" width="32" height="32" decoding="async">
        <span class="barre__nom"><?= APP_TITLE ?></span>
    </a>
    <?php
    if($Joueur->etape_tuto >= Tuto::ETAPE_USINE){
        require 'inc/hud.php';
    }
    require 'inc/indicateurSante.php';
    ?>
    <span class="barre__joueur">
        <?= Camp::point($camp->couleur) ?>
        <span class="barre__nom"><?= htmlspecialchars($Joueur->nom) ?> · <?= htmlspecialchars($camp->nom) ?></span>
    </span>
    <button type="button" class="md3-icon-link musique" aria-label="<?= MUSIQUE_LABEL ?>" aria-pressed="true">
        <span class="musique__son"><?= Icone::html(Icone::SON) ?></span>
        <span class="musique__muet"><?= Icone::html(Icone::MUET) ?></span>
    </button>
    <audio class="musique__piste" src="<?= MUSIQUE_FICHIER ?>" loop preload="none"></audio>
    <details class="<?= $administrateur ? 'md3-menu' : 'md3-menu md3-menu--compact' ?>">
        <summary aria-label="<?= MENU_ICON_LABEL ?>"><?= Icone::html(Icone::MENU) ?></summary>
        <div class="md3-menu__liste">
            <?php foreach($pagesDuMenu as $page => $libelle){ ?>
            <a class="md3-menu__page" href="<?= Page::lien($page) ?>"><?= $libelle ?></a>
            <?php } ?>
            <?php
            if($administrateur){
                echo Vue::boutonsReset();
            }
            ?>
        </div>
    </details>
</header>
<nav class="rail" aria-label="Navigation principale">
    <?php
    foreach(array_replace(Page::MENU_JOUEUR, Page::MENU_LIBELLES_COURTS) as $page => $libelle){
        require 'inc/onglet.php';
    }
    ?>
</nav>
