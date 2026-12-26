<nav class="catalogue__choix" aria-label="Mes flottes"<?= count($flottes) + count($posees) === 1 ? ' hidden' : '' ?>>
    <div class="catalogue__cases">
        <?php
        foreach($flottes as $flotte){
            $composition = $flotte->composition();
            $plusGros = Vue::duPlusGros(array_keys($composition))[0];
            $vies = Vaisseau::viesParType($flotte->vaisseaux());
            $visuelFlotte = Vue::imageVaisseau($plusGros, $Joueur->id_camp, Vaisseau::estAbime($vies[$plusGros]));
            $auRepos = $flotte->planeteAuRepos();
            $lieu = $auRepos === null ? 'En route' : Vue::nomEtSysteme(new Planete($auRepos));
            echo Vue::caseDeCatalogue(Flotte::ANCRE.$flotte->id, $visuelFlotte, $flotte->nom, $lieu, array_sum($composition), false);
        }
        foreach($posees as $idPlanete => $libres){
            $planete = new Planete($idPlanete);
            echo Vue::caseDeCatalogue(Page::ANCRE_PLANETE.$idPlanete, Vue::avatarPlanete($planete, false, Vue::AVATAR_CASE), $planete->nom, htmlspecialchars($planete->nomDuSysteme()), array_sum($libres), false);
        }
        ?>
    </div>
</nav>
