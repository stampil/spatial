<?php
$defenses = array();
foreach(array(Batiment::BOUCLIER_PLANETAIRE, Batiment::CANON_ORBITAL) as $structure){
    if($colonie->nombre($structure) > 0){
        $defenses[] = Batiment::CATALOGUE[$structure]['court'];
    }
}
$productions = Vaisseau::enProduction($colonie->id);
$constructions = $colonie->constructionsEnCours();
$revenuColonie = $colonie->revenuNet();
$avatar = Vue::avatarPlanete($colonie, isset($herosSurPlanete[$colonie->id]), Vue::AVATAR_PETIT);
?>
<tr>
    <td>
        <a class="tableau__planete" href="<?= Page::planete($colonie->id) ?>"><?= $avatar.htmlspecialchars($colonie->nom) ?></a>
    </td>
    <td class="<?= Vue::classeDuRevenu($revenuColonie) ?>" data-nom="Revenu"><?= Vue::signe($revenuColonie) ?></td>
    <td data-nom="Emplacements"><?= $colonie->batimentsTotal() ?> / <?= $colonie->slot ?></td>
    <td data-nom="Défense"><?= count($defenses) === 0 ? '—' : implode(' · ', $defenses) ?></td>
    <td data-nom="En cours">
    <?php if(count($productions) > 0){ ?>
        <?= Vaisseau::CATALOGUE[$productions[0]->type]['nom'] ?> · <?= Vue::decompte($productions[0]->fin) ?>
    <?php } elseif(count($constructions) > 0){ ?>
        <?= Batiment::CATALOGUE[$constructions[0]->batiment]['court'] ?> · <?= Vue::decompte($constructions[0]->fin) ?>
    <?php } else { ?>
        <?= Vue::note('Rien') ?>
    <?php } ?>
    </td>
</tr>
