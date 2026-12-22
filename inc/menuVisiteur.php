<header class="md3-top-app-bar">
    <div class="md3-top-app-bar__lead">
        <a class="md3-top-app-bar__title marque" href="<?= Page::lien(Page::ACCUEIL_VISITEUR) ?>">
            <img class="marque__logo" src="<?= MARQUE_LOGO ?>" alt="" width="60" height="60" decoding="async">
            <span><?= MARQUE_NOM ?><small><?= MARQUE_SOUS_TITRE ?></small></span>
        </a>
        <?php require 'inc/indicateurSante.php'; ?>
    </div>
    <nav class="md3-top-app-bar__nav" aria-label="Navigation principale">
        <?php foreach(Page::MENU_VISITEUR as $page => $libelle){ ?>
        <?php if($page === $activePage){ ?>
        <a class="md3-nav-link md3-nav-link--active" href="<?= Page::lien($page) ?>" aria-current="page"><?= $libelle ?></a>
        <?php } else { ?>
        <a class="md3-nav-link" href="<?= Page::lien($page) ?>"><?= $libelle ?></a>
        <?php } ?>
        <?php } ?>
    </nav>
</header>
