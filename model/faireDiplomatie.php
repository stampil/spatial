<?php
if(empty($_POST['perso'])){
    exit('perso needed');
}
Page::exigerJeton();
$id = (int) $_POST['perso'];

$o = new Perso($id);
if($Joueur->id != $o->joueur->id){//verification que le perso nous appartient bien:
 exit("Ce perso ne vous appartient pas");
}

$erreur = $o->startDiplomatie(Page::entierRecu('action'));
Page::terminerAction($erreur, Page::perso($id));
