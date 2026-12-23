<?php
$officier = Officier::message($Joueur);
$recents = array_slice(Journal::page($Joueur->id, 1)['evenements'], 0, PASSERELLE_JOURNAL_LIGNES);
?>
<div class="vue" aria-hidden="true"></div>
<div class="passerelle" aria-hidden="true"></div>
<header class="barre">
    <span class="barre__joueur"><?= htmlspecialchars($Joueur->nom) ?><?php require 'inc/indicateurSante.php'; ?></span>
    <?php
    if($Joueur->etape_tuto >= Tuto::ETAPE_USINE){
        require 'inc/hud.php';
    }
    ?>
    <div class="barre__outils">
        <button type="button" class="barre__outil musique" aria-label="<?= MUSIQUE_LABEL ?>" aria-pressed="true">
            <span class="musique__son"><?= Icone::html(Icone::SON) ?></span>
            <span class="musique__muet"><?= Icone::html(Icone::MUET) ?></span>
        </button>
        <audio class="musique__piste" src="<?= MUSIQUE_FICHIER ?>" loop preload="none"></audio>
        <?php if($Joueur->peutReinitialiser()){ ?>
        <details class="md3-menu">
            <summary class="barre__outil" aria-label="<?= MENU_ICON_LABEL ?>"><?= Icone::html(Icone::MENU) ?></summary>
            <div class="md3-menu__liste"><?= Vue::boutonsReset() ?></div>
        </details>
        <?php } ?>
    </div>
</header>
<?php if(isset(Page::PARENTS[$pageAffichee])){ ?>
<a class="retour" href="<?= Page::lien($activePage) ?>" aria-label="Retour">&larr;</a>
<?php } ?>
<nav class="rail" aria-label="Navigation principale">
    <?php
    foreach(array_replace(Page::MENU_JOUEUR, Page::MENU_LIBELLES_COURTS) as $page => $libelle){
        require 'inc/onglet.php';
    }
    ?>
</nav>
<aside class="officier">
    <strong class="officier__nom"><?= Officier::NOMS[$Joueur->id_camp] ?></strong>
    <span><?= htmlspecialchars($officier['texte']) ?></span>
    <?php if($officier['action'] !== null){ ?>
    <a class="officier__action" href="<?= $officier['adresse'] ?>"><?= htmlspecialchars($officier['action']) ?></a>
    <?php } ?>
</aside>
<aside class="depeches" aria-label="<?= Page::MENU_JOUEUR[Page::JOURNAL] ?>">
    <?php foreach($recents as $evenement){ ?>
    <span class="depeches__ligne"><time class="depeches__heure"><?= date('H:i', strtotime($evenement->creato)) ?></time><?= htmlspecialchars($evenement->message) ?></span>
    <?php } ?>
</aside>
