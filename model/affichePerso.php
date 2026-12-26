<?php
if(empty($_GET['id'])){
    exit('id needed');
}
$perso = new Perso((int) $_GET['id']);
$couleur = Camp::couleurDe($perso->joueur->id_camp);
?>
<p class="titre-vue"><?= Page::TITRES[Page::PERSO] ?></p>
<div class="page-perso">
<section class="panneau fiche-perso" style="--accent:<?= htmlspecialchars($couleur) ?>">
    <div class="fiche__tete">
        <div class="avatar" style="--accent:<?= htmlspecialchars($couleur) ?>"><?= $perso->visuel() ?></div>
        <div>
            <h1 class="fiche__nom"><?= htmlspecialchars($perso->nom) ?><?php require 'inc/titrePerso.php'; ?></h1>
            <div class="pastilles">
                <?= Vue::pastille($perso->getRole()) ?>
                <?= $perso->joueur->id === $Joueur->id && $perso->peutTrahir() ? Vue::pastille('Loyauté '.Vue::pourcent($perso->loyaute)) : '' ?>
            </div>
            <?php require 'inc/statutPerso.php'; ?>
        </div>
    </div>
    <?php
    if($perso->polyvalent()){
        echo Vue::caracteristiques($perso);
    }
    if($perso->heros !== null){
        $infosHeros = Heros::infos($perso->heros);
    ?>
    <p><?= $infosHeros['effet'] ?></p>
    <p><strong><?= $infosHeros['pouvoir'] ?></strong> : <?= $infosHeros['action'] ?></p>
    <?php } elseif(isset(Perso::ROLES[$perso->role]['effet'])){ ?>
    <p><?= Perso::ROLES[$perso->role]['effet'] ?></p>
    <?php } ?>
</section>

<?php if($perso->joueur->id === $Joueur->id){ ?>
<section class="panneau actions-perso" id="actions">
    <h2 class="panneau__titre"><?= Icone::html(Icone::ACTIONS) ?>Actions</h2>
    <?php require 'inc/actionsPerso.php'; ?>
</section>
<?php } ?>
</div>
