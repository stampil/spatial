<?php
foreach($persos as $perso){
    $etat = Perso::ETATS[$perso->etat()]['libelle'];
    if($perso->etat() === Perso::ETAT_MISSION){
        $etat = Perso::LIBELLES_FIN_ACTION[$perso->action_diplomatie].' · '.Vue::decompteDeFenetre($perso->fin_diplomatie);
    }
    echo Vue::ligneDeFenetre(Page::perso($perso->id), '<span class="avatar">'.$perso->visuel().'</span>', $perso->nom, htmlspecialchars($perso->getRole()).' · '.$etat);
}
