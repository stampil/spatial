<?php
if(empty($_GET['id_joueur'])){
    exit('id_joueur needed');
}
$joueurVu = new Joueur((int) $_GET['id_joueur']);
$camp = $joueurVu->getCamp();
$classement = Classement::du($joueurVu->id);
?>
<p class="titre-vue"><?= Page::TITRES[Page::JOUEUR] ?></p>
<div class="page-perso">
<section class="panneau fiche-perso" style="--accent:<?= htmlspecialchars($camp->couleur) ?>">
    <div class="fiche__tete">
        <div class="avatar" style="--accent:<?= htmlspecialchars($camp->couleur) ?>"><?= $joueurVu->giveMainPerso()->visuel() ?></div>
        <div>
            <h1 class="fiche__nom"><?= htmlspecialchars($joueurVu->nom) ?></h1>
            <p><?= Camp::libelle($camp->id) ?></p>
        </div>
    </div>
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
<div class="chiffres-cles">
    <?= Vue::chiffreCle('Classement', Vue::rang($classement['position'])) ?>
    <?= Vue::chiffreCle('Planètes', $classement['planetes']) ?>
    <?= Vue::chiffreCle('Force de frappe', $classement['force']) ?>
    <?php
    if($joueurVu->id === $Joueur->id){
        echo Vue::chiffreCle('Crédits', Vue::nombre($joueurVu->credits));
    }
    ?>
</div>
</div>
