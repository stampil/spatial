<?php $joueurClasse = new Joueur($ligneJoueur['id']); ?>
<a class="joueur-camp" href="<?= Page::joueur($joueurClasse->id) ?>">
    <span class="joueur-camp__rang"><?= Vue::rang($rang + 1) ?></span>
    <span class="avatar"><?= $joueurClasse->giveMainPerso()->visuel() ?></span>
    <span>
        <strong class="joueur-camp__nom"><?= htmlspecialchars($joueurClasse->nom) ?></strong>
        <span class="joueur-camp__chiffre"><?= quantite('planete', 'planetes', $ligneJoueur['planetes']) ?> · Flotte <?= $ligneJoueur['force'] ?></span>
    </span>
</a>
