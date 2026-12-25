<div class="vue" aria-hidden="true"></div>
<div class="passerelle" aria-hidden="true"></div>
<header class="barre">
    <span class="barre__joueur"><?= htmlspecialchars($Joueur->nom) ?><?php require 'inc/indicateurSante.php'; ?></span>
    <?php
    if($Joueur->etape_tuto >= Tuto::ETAPE_USINE && $pageAffichee !== Page::COMBAT){
        require 'inc/hud.php';
    }
    ?>
    <div class="barre__outils">
        <button type="button" class="barre__outil musique" aria-label="<?= MUSIQUE_LABEL ?>" aria-pressed="true">
            <span class="musique__son"><?= Icone::html(Icone::SON) ?></span>
            <span class="musique__muet"><?= Icone::html(Icone::MUET) ?></span>
        </button>
        <audio class="musique__piste" src="<?= MUSIQUE_FICHIER ?>" loop preload="none"></audio>
        <?php if($Joueur->peutReinitialiser() || $Joueur->enTuto()){ ?>
        <details class="md3-menu">
            <summary class="barre__outil" aria-label="<?= MENU_ICON_LABEL ?>"><?= Icone::html(Icone::MENU) ?></summary>
            <div class="md3-menu__liste">
                <?php
                if($Joueur->enTuto()){
                    echo Vue::boutonAConfirmer(Page::QUITTER_TUTO, Tuto::QUITTER, Tuto::QUITTER_CONFIRMATION, Vue::BOUTON_DE_MENU);
                }
                if($Joueur->peutReinitialiser()){
                    echo Vue::boutonsReset();
                }
                ?>
            </div>
        </details>
        <?php } ?>
    </div>
</header>
<?php if(isset(Page::PARENTS[$pageAffichee])){ ?>
<a class="retour" href="<?= Page::lien($activePage) ?>" aria-label="Retour">&larr;</a>
<?php } ?>
<?php require $pageAffichee === Page::COMBAT ? 'inc/pupitreCombat.php' : 'inc/console.php';
