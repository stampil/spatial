<nav class="catalogue__choix" aria-label="Mes flottes"<?= count($flottes) + count($posees) === 1 ? ' hidden' : '' ?>>
    <div class="catalogue__cases">
        <?php
        foreach($flottes as $flotte){
            $composition = $flotte->composition();
            $visuelFlotte = Vue::visuelVaisseau(Vue::duPlusGros(array_keys($composition))[0], $Joueur->id_camp);
            $auRepos = $flotte->planeteAuRepos();
            $lieu = $auRepos === null ? 'En route' : htmlspecialchars((new Planete($auRepos))->nom);
            echo Vue::caseDeCatalogue(Flotte::ANCRE.$flotte->id, $visuelFlotte, $flotte->nom, $lieu, array_sum($composition), false);
        }
        foreach($posees as $idPlanete => $libres){
            $planete = new Planete($idPlanete);
            echo Vue::caseDeCatalogue(Page::ANCRE_PLANETE.$idPlanete, Vue::avatarPlanete($planete, false, Vue::AVATAR_CASE), $planete->nom, 'Sans flotte', array_sum($libres), false);
        }
        ?>
    </div>
</nav>
