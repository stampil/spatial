<?php
Page::exigerJeton();
$ordres = array();
foreach(array_keys(Ordres::champs()) as $cle){
    $ordres[$cle] = Page::texteRecu($cle);
}
$erreur = Ordres::donner($Joueur, $ordres);
Tools::addMessage($erreur ?? 'Ordres transmis à vos flottes et à vos troupes.');
Page::aller(Page::lien(Page::FLOTTES));
