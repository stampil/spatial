<?php $camp = $Joueur->getCamp(); ?>
<section class="panneau" style="--accent:<?= htmlspecialchars($camp->couleur) ?>">
    <?= Vue::banniereCamp($camp->id) ?>
    <div class="fiche__tete">
        <?= Vue::emblemeCamp($camp->id, Vue::EMBLEME_GRAND) ?>
        <h2 class="fiche__nom" style="--accent:<?= htmlspecialchars($camp->couleur) ?>"><?= htmlspecialchars($camp->nom) ?></h2>
    </div>
    <p class="md3-secondary"><?= htmlspecialchars($camp->histoire) ?></p>
    <p><strong>Avantage :</strong> <?= htmlspecialchars($camp->avantage()) ?></p>
    <a href="<?= Page::lien(Page::CAMPS) ?>">Voir les camps</a>
</section>
