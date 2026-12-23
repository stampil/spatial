<?php
if(empty($_GET['id'])){
    exit('id needed');
}
$perso = new Perso((int) $_GET['id']);
$couleur = Camp::couleurDe($perso->joueur->id_camp);
$etat = Perso::ETATS[$perso->etat()];
?>
<p class="titre-vue"><?= Page::TITRES[Page::PERSO] ?></p>
<section class="panneau" style="--accent:<?= htmlspecialchars($couleur) ?>">
    <div class="fiche__tete">
        <div class="avatar" style="--accent:<?= htmlspecialchars($couleur) ?>"><?= $perso->visuel() ?></div>
        <div>
            <h1 class="fiche__nom"><?= htmlspecialchars($perso->nom) ?><?php require 'inc/titrePerso.php'; ?></h1>
            <div class="pastilles">
                <?= Vue::pastille($perso->getRole()) ?>
                <?= Vue::pastille($etat['libelle'], $etat['variante']) ?>
                <?= $perso->joueur->id === $Joueur->id && $perso->peutTrahir() ? Vue::pastille('Loyauté '.Vue::pourcent($perso->loyaute)) : '' ?>
            </div>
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

<section class="panneau">
    <h2 class="panneau__titre"><?= Icone::html(Icone::INFO) ?>Statut</h2>
    <?php require 'inc/statutPerso.php'; ?>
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
            echo 'Aucune action possible sur '.$perso->sur_planete->getNom().'.';
        }
        echo implode('', $actions);
        echo implode('', $actionsPerso->embarquements());
    }
    elseif($perso->peutDescendre()){
        $libelle = $perso->id_vaisseau === null ? 'Descendre du transport' : 'Descendre du vaisseau';
    ?>
    <?= Vue::formulaire(Page::EMBARQUER_PERSO, array('perso' => $perso->id, 'action' => Perso::ACTION_DESCENDRE), '') ?>
        <?= Vue::boutonTexte(Icone::DECHARGER, $libelle, Vue::BOUTON_TONAL) ?>
    </form>
    <?php } else { ?>
    <p class="md3-secondary">Aucune action possible pour l'instant.</p>
    <?php } ?>
</section>
<?php } ?>
