<?php $joueurClasse = new Joueur($ligneJoueur['id']); ?>
<div class="joueur-camp">
    <div class="avatar" style="--accent:<?= htmlspecialchars($camp->couleur) ?>"><?= $joueurClasse->giveMainPerso()->visuel() ?></div>
    <div>
        <h3 class="fiche__nom"><a href="<?= Page::joueur($joueurClasse->id) ?>"><?= htmlspecialchars($joueurClasse->nom) ?></a></h3>
        <div class="pastilles">
            <?= Vue::pastille($rang === 0 ? '1er' : ($rang + 1).'e') ?>
            <?= Vue::pastille(quantite('planete', 'planetes', $ligneJoueur['planetes'])) ?>
        </div>
        <p class="md3-secondary">Flotte <?= $ligneJoueur['force'] ?></p>
    </div>
</div>
