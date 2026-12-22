<?php
Page::exigerJeton();
$ordres = array();
foreach(Ordres::champs() as $champs){
    foreach(array_keys($champs) as $cle){
        $ordres[$cle] = giveInputString($_POST, $cle);
    }
}
$erreur = Ordres::donner($Joueur, $ordres);
Tools::addMessage($erreur ?? 'Ordres transmis à vos flottes et à vos troupes.');
Page::aller(Page::lien(Page::FLOTTES));
