<?php
require_once 'inc/header.php';
Installation::verifier();

if(!empty($_GET['d'])){
    session_destroy();
}

if(!empty($_GET['p'])){
    $p = $_GET['p'];
}
else{
    $p = Page::ACCUEIL_VISITEUR;
}
if(!is_string($p) || !preg_match(Page::NOM_VALIDE, $p)){
    $p = Page::INTROUVABLE;
}

if(empty($_SESSION['Sid']) && !in_array($p, Page::PUBLIQUES, true)){
    header('Location: '.Page::lien(Page::CONNEXION));
    exit();
}

// The shell keeps the music playing while the game pages change inside its frame.
if(!empty($_SESSION['Sid']) && ($_GET[CADRE_PARAMETRE] ?? null) === CADRE_ACTIF){
    require 'inc/cadre.php';
    exit();
}

if(!empty($_SESSION['Sid'])){
        try{
            $Joueur= new Joueur($_SESSION['Sid']);
            Joueur::observer($Joueur);
        }
        catch(UnexpectedValueException $exception){
            session_destroy();
            header('Location: '.Page::lien(Page::CONNEXION));
            exit();
        }
        $Joueur->resolveEvents();
        $etape_tuto = $Joueur->etape_tuto;
        if($etape_tuto==0 && $p === Page::PERSOS){
            $etape_tuto=1;
            $Joueur->etape_tuto=$etape_tuto;
            $Joueur->save();
        }
        // The reset buttons show from the first step, so they must reach their page there too.
        elseif($etape_tuto==0 && !in_array($p, Page::RESETS, true)){
            $p = 'tuto_'.$Joueur->etape_tuto;
            $Perso = $Joueur->giveMainPerso();
        }
}

?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" href="favicon.ico" sizes="any">
        <link rel="apple-touch-icon" href="img/favicon-180.png">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto+Flex:wght@400;500&family=DM+Sans:wght@500&family=Literata:opsz,wght@7..72,700&display=swap">
        <link rel="stylesheet" href="<?= Vue::ressource('css/main.css') ?>" type="text/css">
        <link rel="stylesheet" href="<?= Vue::ressource('css/md3.css') ?>" type="text/css">
        <link rel="stylesheet" href="<?= Vue::ressource('css/jeu.css') ?>" type="text/css">
        <?php
        if(is_file('css/'.$p.'.css')){
        ?>
            <link rel="stylesheet" href="<?= Vue::ressource('css/'.$p.'.css') ?>" type="text/css">
        <?php } ?>
        
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
        <script src="<?= Vue::ressource('js/jquery.countdown.min.js') ?>"></script>
        <script src="<?= Vue::ressource('js/main.js') ?>"></script>
        <script src="<?= Vue::ressource('js/sante.js') ?>" data-adresse="<?= SANTE_ADRESSE ?>" defer></script>
        <script src="<?= Vue::ressource('js/rapport.js') ?>" defer></script>
        <script src="<?= Vue::ressource('js/infobulle.js') ?>" defer></script>
        <?php if(isset($Joueur)){ ?>
        <script src="<?= Vue::ressource('js/musique.js') ?>" defer></script>
        <?php if($Joueur->enTuto()){ ?>
        <script src="<?= Vue::ressource('js/tuto.js') ?>" defer></script>
        <?php } ?>
        <?php } else { ?>
        <script src="<?= Vue::ressource('js/autoconnexion.js') ?>" data-cle="<?= CONNEXION_CLE_STOCKAGE ?>" data-reconnexion="?p=<?= Page::RECONNECTER ?>" data-accueil="<?= htmlspecialchars(Page::ENTREE_JEU) ?>"></script>
        <?php } ?>
                <?php
        if(is_file('js/'.$p.'.js')){
        ?>
            <script src="<?= Vue::ressource('js/'.$p.'.js') ?>" defer></script>
        <?php } ?>
        <title><?= htmlspecialchars(APP_TITLE.(isset(Page::TITRES[$p]) ? ' · '.Page::TITRES[$p] : '')) ?></title>
    </head>
    <body<?= isset($Joueur) ? ' class="md3-avec-rail"' : '' ?>>
    <?php
    require 'inc/menu.php';
    echo '<div class="sante-bandeau" id="sante-bandeau" role="alert" hidden></div>';
    ?>
    <main class="md3-page" data-heure="<?= Tools::now() ?>"<?= isset($Joueur) ? Tuto::attributsFleche($Joueur, $p) : '' ?>>
    <?php
    if(isset($Joueur) && $Joueur->enTuto()){
        require 'inc/tuto.php';
    }
    $messages = Tools::takeMessages();
    if(count($messages) > 0){
        echo '<div class="messages" role="status" aria-live="polite">';
        foreach($messages as $message){
            Tools::show_info_html($message);
        }
        echo '</div>';
    }
    foreach(Tools::takeRapports() as $rapport){
        require 'inc/rapport.php';
    }
    foreach(Tools::takeInfos() as $info){
        require 'inc/info.php';
    }
    echo Vue::illustrationPage($p);

    try{
        $refusTuto = isset($Joueur) ? Tuto::refusAction($Joueur, $p) : null;
        if($refusTuto !== null){
            Tools::addMessage($refusTuto);
        }
        elseif(is_file('model/'.$p.'.php')){
            require 'model/'.$p.'.php';
        }
        else{
            require 'model/404.php';
        }
    }
    catch(UnexpectedValueException $exception){
        Tools::show_error_html($exception->getMessage());
    }
    ?>
    </main>

    </body>
</html>
