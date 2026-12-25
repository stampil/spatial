<div class="defilant">
    <table class="tableau">
        <thead><tr><th>Forces</th><th>Espace</th><th>Sol</th></tr></thead>
        <tbody>
            <tr>
                <td>Défense</td>
                <td><?= $forces['espace'] ?></td>
                <td><?= $forces['sol'] ?? 'inconnue' ?></td>
            </tr>
            <?php
            foreach(Flotte::flottesDe($Joueur->id) as $flotteComparee){
            ?>
            <tr>
                <td><?= htmlspecialchars($flotteComparee->nom) ?></td>
                <?php foreach($flotteComparee->forces() as $theatre => $force){ ?>
                <td><?= Vue::forceComparee($force, $forces[$theatre]) ?></td>
                <?php } ?>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
