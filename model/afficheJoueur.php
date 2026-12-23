<?php
if(empty($_GET['id_joueur'])){
    exit('id_joueur needed');
}
$joueurVu = new Joueur((int) $_GET['id_joueur']);
$camp = $joueurVu->getCamp();
$classement = Classement::du($joueurVu->id);
?>
<p class="titre-vue"><?= Page::TITRES[Page::JOUEUR] ?></p>
<section class="panneau" style="--accent:<?= htmlspecialchars($camp->couleur) ?>">
    <div class="fiche__tete">
        <?= Vue::emblemeCamp($camp->id, Vue::EMBLEME_GRAND) ?>
        <div>
            <h1 class="fiche__nom"><?= htmlspecialchars($joueurVu->nom) ?></h1>
            <?= Vue::pastille($camp->nom) ?>
        </div>
    </div>
    <p>Classement : <?= $classement['position'] ?></p>
    <p><?= quantite('planete', 'planetes', $classement['planetes']) ?> · flotte <?= $classement['force'] ?></p>
    <?php if($joueurVu->id === $Joueur->id){ ?>
    <p>Crédits : <?= Vue::nombre($joueurVu->credits) ?></p>
    <?php } ?>
    <?php
    if(Don::raisonDeRefus($Joueur, $joueurVu) === null){
        $montantMaximum = Don::restant($joueurVu);
    ?>
    <?= Vue::formulaire(Page::ENVOYER_CREDITS, array('receveur' => $joueurVu->id)) ?>
        <input type="number" class="md3-number" name="montant" min="1" max="<?= $montantMaximum ?>" inputmode="numeric" aria-label="Crédits à envoyer" required />
        <?= Vue::boutonIcone(Icone::CREDITS, 'Envoyer des crédits') ?>
        <?= Vue::note(Vue::prix($montantMaximum).' au plus sur 24 h') ?>
    </form>
    <?php } ?>
</section>
