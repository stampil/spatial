<p class="ligne-jeu__info">
    <?= Icone::html(Icone::ROUTE_COMMERCIALE) ?>Route commerciale : <a href="<?= Page::systeme($voisin->id) ?>"><?= htmlspecialchars($voisin->nom) ?></a>
    <?php
    if(Route::estTenue($Joueur, $systeme->id, $voisin->id)){
        $avantages = '+'.Route::REVENU.ESPACE_INSECABLE.'cr/h, trajets -'.Route::REDUCTION_POURCENT.ESPACE_INSECABLE.'%';
        echo Vue::pastille($avantages, Vue::PASTILLE_OK);
    }
    ?>
</p>
