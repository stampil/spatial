<?php if($perso->fin_mort !== null){ ?>
<p>Tué : réapparaît dans <?= Vue::decompte($perso->fin_mort) ?></p>
<?php } elseif($perso->isImprisoned()){ ?>
<p>Emprisonné : fin de peine dans <?= Vue::decompte($perso->fin_peine) ?> · évasion <?= Vue::pourcent($perso->chanceEvasion()) ?> par heure</p>
<?php } elseif($perso->arrivee !== null){ ?>
<p>En voyage vers <?= (new Planete($perso->id_destination))->nomPour($Joueur) ?> : arrivée dans <?= Vue::decompte($perso->arrivee) ?></p>
<?php } elseif($perso->embarque && $perso->id_vaisseau !== null){ ?>
<p>À bord de <?= htmlspecialchars(Vaisseau::ligne($perso->id_vaisseau)->nom) ?></p>
<?php } elseif($perso->embarque){ ?>
<p>Embarqué sur <?= $perso->sur_planete->getNom() ?> : il partira avec le prochain transport personnel.</p>
<?php
}
elseif($perso->action_diplomatie !== null){
    $reussi = $perso->diplomatie_reussie ? ' data-recit-reussi' : '';
?>
<p><?= Perso::LIBELLES_FIN_ACTION[$perso->action_diplomatie] ?> : <?= Vue::decompte($perso->fin_diplomatie) ?></p>
<?php if(isset(Perso::RECITS_MISSION[$perso->action_diplomatie])){ ?>
<p class="recit" data-recit-mission="<?= Perso::RECITS_MISSION[$perso->action_diplomatie] ?>" data-recit-nom="<?= htmlspecialchars($perso->nom) ?>"<?= $reussi ?> aria-hidden="true"></p>
<?php } else { ?>
<p class="recit" data-recit-diplomatie="<?= htmlspecialchars($perso->nom) ?>"<?= $reussi ?> aria-hidden="true"></p>
<?php } ?>
<?php } elseif($perso->etat() === Perso::ETAT_POSTE){ ?>
<p>Gouverneur de <?= $perso->sur_planete->getNom() ?></p>
<?php } else { ?>
<p>Libre<?= $perso->sur_planete === null ? '' : ' sur '.$perso->sur_planete->getNom() ?></p>
<?php } ?>
