<div class="defilant">
    <table class="tableau">
        <thead><tr><th>Forces</th><th>Espace</th><th>Sol</th></tr></thead>
        <tbody>
            <tr>
                <td>Défense</td>
                <td><?= $forces['espace'] ?></td>
                <td><?= $forces['sol'] ?? 'inconnue' ?></td>
            </tr>
            <?php foreach(Flotte::liste($Joueur->id) as $ligneFlotte){ $flotteComparee = new Flotte($ligneFlotte->id); $forcesFlotte = $flotteComparee->forces(); ?>
            <tr>
                <td><?= htmlspecialchars($flotteComparee->nom) ?></td>
                <?php foreach($forcesFlotte as $theatre => $force){ ?>
                <td><?= $forces[$theatre] === null ? $force : Vue::pastille((string) $force, $force > $forces[$theatre] ? 'ok' : 'alerte') ?></td>
                <?php } ?>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
