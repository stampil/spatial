<?php
if(!empty($_GET['id_joueur'])){
    $id_joueur = (int) $_GET['id_joueur'];
}
else{
    exit('id_joueur needed');
}

$j = new Joueur($id_joueur);
$camp = $j->getCamp();
$ligne = null;
foreach(Classement::joueurs() as $rang => $candidat){
    if($candidat['id'] === $j->id){
        $ligne = $candidat;
        $position = $rang + 1;
    }
}
?>
<section class="panneau" style="--accent:<?= htmlspecialchars($camp->couleur) ?>">
    <div class="fiche__tete">
        <?= Vue::emblemeCamp($camp->id, 48) ?>
        <div>
            <h1 class="fiche__nom"><?= htmlspecialchars($j->nom) ?></h1>
            <?= Vue::pastille($camp->nom) ?>
        </div>
    </div>
    <p>Classement : <?= $position ?></p>
    <p><?= $ligne['planetes'] ?> <?= __('planete', 'planetes', $ligne['planetes']) ?> · flotte <?= $ligne['force'] ?></p>
    <?php if($j->id === $Joueur->id){ ?>
    <p>Crédits : <?= number_format($j->credits, 0, ',', ' ') ?></p>
    <?php } ?>
    <?php if(Don::raisonDeRefus($Joueur, $j) === null){ $montantMaximum = Don::restant($j); ?>
    <form class="action" method="POST" action="?p=envoyerCredits">
        <input type="hidden" name="receveur" value="<?= $j->id ?>" />
        <?= csrfField() ?>
        <input type="number" class="md3-number" name="montant" min="1" max="<?= $montantMaximum ?>" inputmode="numeric" aria-label="Crédits à envoyer" required />
        <?= Vue::boutonIcone('credits', 'Envoyer des crédits') ?>
        <span class="md3-secondary"><?= $montantMaximum ?>&nbsp;cr au plus sur 24 h</span>
    </form>
    <?php } ?>
</section>
