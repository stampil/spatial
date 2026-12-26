<nav class="panneau mes-colonies" aria-label="Mes colonies">
    <?php
    foreach(Planete::coloniesDe($Joueur->id) as $colonie){
        $revenuColonie = $colonie->revenuNet();
        $classeColonie = 'colonie';
        $pageCourante = '';
        if($colonie->id === $planete->id){
            $classeColonie = 'colonie colonie--active';
            $pageCourante = ' aria-current="page"';
        }
    ?>
    <a class="<?= $classeColonie ?>" href="<?= Page::fichePlanete($colonie->id) ?>"<?= $pageCourante ?>>
        <?= Vue::avatarPlanete($colonie, isset($herosSurPlanete[$colonie->id]), Vue::AVATAR_PETIT) ?>
        <span class="colonie__nom"><?= htmlspecialchars($colonie->nom) ?></span>
        <span class="<?= Vue::classeDuRevenu($revenuColonie) ?>"><?= Vue::signe($revenuColonie) ?></span>
    </a>
    <?php } ?>
</nav>
