<?php
$activePage = Page::PARENTS[$pageAffichee] ?? $pageAffichee;
require isset($Joueur) ? 'inc/menuJoueur.php' : 'inc/menuVisiteur.php';
