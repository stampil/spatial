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
    <?php
    if($perso->canAct()){
        $perso->prendrePourLeurre((int) ($_GET[ActionPerso::CHAMP_LEURRE] ?? 0));
        $actionsPerso = new ActionPerso($perso, $Joueur);
        $actions = $actionsPerso->possibles();
        echo $actionsPerso->choixDuLeurre();
        if(count($actions) === 0){
            echo '<p class="md3-secondary">Aucune mission possible sur '.$perso->sur_planete->getNom().'.</p>';
        }
        echo '<div class="actions-perso__grille">'.implode('', $actions).implode('', $actionsPerso->embarquements()).'</div>';
    }
    elseif($perso->peutDescendre()){
        $libelle = $perso->id_vaisseau === null ? 'Descendre du transport' : 'Descendre du vaisseau';
    ?>
    <div class="actions-icones">
        <?php if(!$Joueur->enTuto()){ ?>
        <?= Vue::lienTexte($perso->lienDuVoyage(), Icone::VOYAGER, 'Voyager') ?>
        <?php } ?>
        <?= Vue::formulaire(Page::EMBARQUER_PERSO, array('perso' => $perso->id, 'action' => Perso::ACTION_DESCENDRE), '') ?>
            <?= Vue::boutonTexte(Icone::DECHARGER, $libelle, Vue::BOUTON_TONAL) ?>
        </form>
    </div>
    <?php } else { ?>
    <p class="md3-secondary">Aucune action possible pour l'instant.</p>
    <?php } ?>
</section>
<?php } ?>
</div>
