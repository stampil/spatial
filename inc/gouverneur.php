<?php $gouverneurEnPoste = Perso::gouverneurDe($Joueur, $planete); ?>
<p>Gouverneur : <?= $gouverneurEnPoste === null ? 'aucun' : $gouverneurEnPoste->getNom() ?></p>
<?php
foreach(Perso::aTerreSur($Joueur, $planete) as $perso){
    if($perso->peutEtreAffecte()){
        echo Vue::action(Page::AFFECTER_GOUVERNEUR, array('perso' => $perso->id), Vue::boutonTexte(Icone::PLANETES, 'Affecter', Vue::BOUTON_TONAL), $perso->getNom());
    }
}
