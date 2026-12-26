<?php
require_once 'inc/header.php';
Installation::verifier();

if(!empty($_GET['d'])){
    session_destroy();
}

if(!empty($_GET['p'])){
    $pageAffichee = $_GET['p'];
}
else{
    $pageAffichee = Page::ACCUEIL_VISITEUR;
}
if(!is_string($pageAffichee) || !preg_match(Page::NOM_VALIDE, $pageAffichee)){
    $pageAffichee = Page::INTROUVABLE;
}

if(empty($_SESSION[SESSION_JOUEUR]) && !in_array($pageAffichee, Page::PUBLIQUES, true)){
    header('Location: '.Page::lien(Page::CONNEXION));
    exit();
}

// The shell keeps the music playing while the game pages change inside its frame.
if(!empty($_SESSION[SESSION_JOUEUR]) && ($_GET[CADRE_PARAMETRE] ?? null) === CADRE_ACTIF){
    require 'inc/cadre.php';
    exit();
}

if(!empty($_SESSION[SESSION_JOUEUR])){
    try{
        $Joueur = new Joueur($_SESSION[SESSION_JOUEUR]);
        Joueur::observer($Joueur);
    }
    catch(UnexpectedValueException $exception){
        session_destroy();
        header('Location: '.Page::lien(Page::CONNEXION));
        exit();
    }
    $Joueur->resolveEvents();
}

$titreDeLaPage = APP_TITLE;
if(isset(Page::TITRES[$pageAffichee])){
    $titreDeLaPage .= ' · '.Page::TITRES[$pageAffichee];
}
$decor = isset($Joueur)
    ? 'cabine--'.Camp::VISUELS[$Joueur->id_camp].' jeu jeu--'.$pageAffichee
    : 'cabine--neutre dehors dehors--'.$pageAffichee;
$feuilleDeLaPage = 'css/'.$pageAffichee.'.css';
$scriptDeLaPage = 'js/'.$pageAffichee.'.js';
// The arrow of the tutorial waits outside: a battle has its own orders.
$guide = isset($Joueur) && $Joueur->enTuto() && $pageAffichee !== Page::COMBAT;
$flecheDemandee = isset($Joueur) && !$Joueur->enTuto() && isset($_GET[Mission::PARAMETRE_FLECHE]);
$attributsFleche = '';
if($guide){
    $attributsFleche = Tuto::attributsFleche($Joueur, $pageAffichee);
}
elseif($flecheDemandee){
    $attributsFleche = Mission::attributsFleche($Joueur);
}

?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" href="favicon.ico" sizes="any">
        <link rel="apple-touch-icon" href="img/favicon-180.png">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto+Flex:wght@400;500&family=DM+Sans:wght@500&family=Literata:opsz,wght@7..72,700&family=B612:wght@400;700&family=Saira+Condensed:wght@500;600;700&family=Cinzel:wght@700&family=Saira+Stencil+One&display=swap">
        <link rel="stylesheet" href="<?= Vue::ressource('css/main.css') ?>" type="text/css">
        <link rel="stylesheet" href="<?= Vue::ressource('css/md3.css') ?>" type="text/css">
        <link rel="stylesheet" href="<?= Vue::ressource('css/jeu.css') ?>" type="text/css">
        <link rel="stylesheet" href="<?= Vue::ressource('css/cabine.css') ?>" type="text/css">
        <link rel="stylesheet" href="<?= Vue::ressource(isset($Joueur) ? 'css/passerelle.css' : 'css/dehors.css') ?>" type="text/css">
        <?php if(isset($Joueur)){ ?>
        <link rel="stylesheet" href="<?= Vue::ressource('css/hologramme.css') ?>" type="text/css">
        <link rel="stylesheet" href="<?= Vue::ressource('css/scene.css') ?>" type="text/css">
        <link rel="stylesheet" href="<?= Vue::ressource('css/bombardement.css') ?>" type="text/css">
        <link rel="stylesheet" href="<?= Vue::ressource('css/bataille.css') ?>" type="text/css">
        <link rel="stylesheet" href="<?= Vue::ressource('css/fenetres.css') ?>" type="text/css">
        <?php } ?>
        <?php if(is_file($feuilleDeLaPage)){ ?>
        <link rel="stylesheet" href="<?= Vue::ressource($feuilleDeLaPage) ?>" type="text/css">
        <?php } ?>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
        <script src="<?= Vue::ressource('js/jquery.countdown.min.js') ?>"></script>
        <script src="<?= Vue::ressource('js/outils.js') ?>"></script>
        <script src="<?= Vue::ressource('js/main.js') ?>"></script>
        <script src="<?= Vue::ressource('js/sante.js') ?>" data-adresse="<?= SANTE_ADRESSE ?>" defer></script>
        <?php if(isset($Joueur)){ ?>
        <script src="<?= Vue::ressource('js/sons.js') ?>" defer></script>
        <script src="<?= Vue::ressource('js/scene.js') ?>" defer></script>
        <script src="<?= Vue::ressource('js/bombardement.js') ?>" defer></script>
        <?php } ?>
        <script src="<?= Vue::ressource('js/bataille.js') ?>" defer></script>
        <script src="<?= Vue::ressource('js/rapport.js') ?>" defer></script>
        <script src="<?= Vue::ressource('js/infobulle.js') ?>" defer></script>
        <?php if(isset($Joueur)){ ?>
        <script src="<?= Vue::ressource('js/musique.js') ?>" defer></script>
        <script src="<?= Vue::ressource('js/rubriques.js') ?>" defer></script>
        <script src="<?= Vue::ressource('js/pages.js') ?>" defer></script>
        <?php if($pageAffichee !== Page::COMBAT){ ?>
        <script src="<?= Vue::ressource('js/appel.js') ?>" defer></script>
        <script src="<?= Vue::ressource('js/glisser.js') ?>" defer></script>
        <script src="<?= Vue::ressource('js/fenetres.js') ?>" defer></script>
        <?php } ?>
        <?php if($guide || $flecheDemandee){ ?>
        <script src="<?= Vue::ressource('js/tuto.js') ?>" defer></script>
        <?php } ?>
        <?php } else { ?>
        <script src="<?= Vue::ressource('js/autoconnexion.js') ?>"
            data-cle="<?= CONNEXION_CLE_STOCKAGE ?>"
            data-reconnexion="<?= Page::lien(Page::RECONNECTER) ?>"
            data-accueil="<?= htmlspecialchars(Page::ENTREE_JEU) ?>"></script>
        <?php } ?>
        <?php if(is_file($scriptDeLaPage)){ ?>
        <script src="<?= Vue::ressource($scriptDeLaPage) ?>" defer></script>
        <?php } ?>
        <title><?= htmlspecialchars($titreDeLaPage) ?></title>
    </head>
    <body class="cabine <?= $decor ?>">
    <?php
    require 'inc/menu.php';
    echo '<div class="sante-bandeau" id="sante-bandeau" role="alert" hidden></div>';
    ?>
    <?php
    if(isset($Joueur) && $pageAffichee !== Page::COMBAT){
        require 'inc/appelAuCombat.php';
    }
    ?>
    <?php if(isset($Joueur)){ ?>
    <div id="consignes"><?php if($guide){ require 'inc/tuto.php'; } ?></div>
    <?php } ?>
    <main class="md3-page" data-heure="<?= Tools::now() ?>" data-jeton="<?= htmlspecialchars($_SESSION[CSRF_KEY]) ?>"<?= $attributsFleche ?>>
    <?php
    $messages = Tools::takeMessages();
    if(count($messages) > 0){
        echo '<div class="messages" role="status" aria-live="polite">';
        foreach($messages as $message){
            echo Vue::information($message);
        }
        echo '</div>';
    }
    if(isset($Joueur)){
        echo Vue::illustrationPage($pageAffichee);
    }

    try{
        $refusTuto = isset($Joueur) ? Tuto::refusAction($Joueur, $pageAffichee) : null;
        if($refusTuto !== null){
            Tools::addMessage($refusTuto);
        }
        elseif(is_file('model/'.$pageAffichee.'.php')){
            require 'model/'.$pageAffichee.'.php';
        }
        else{
            require 'model/404.php';
        }
    }
    catch(UnexpectedValueException $exception){
        echo Vue::erreur($exception->getMessage());
    }
    ?>
    </main>
    <?php
    if(!isset($Joueur)){
        // The welcome page lays the desk itself, at the foot of its first screen.
        if($pageAffichee !== Page::ACCUEIL){
            require 'inc/pupitre.php';
        }
    }
    // A battle being played keeps the glass, and an order has no page of its own: the reports wait for the next page.
    elseif($pageAffichee !== Page::COMBAT && !Page::estUnOrdre()){
        require 'inc/projection.php';
    }
    ?>
    </body>
</html>
