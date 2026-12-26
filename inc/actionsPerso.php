<?php
if($perso->canAct()){
    $perso->prendrePourLeurre((int) ($_GET[ActionPerso::CHAMP_LEURRE] ?? 0));
    $actionsPerso = new ActionPerso($perso, $Joueur);
    $actions = $actionsPerso->possibles();
    echo $actionsPerso->choixDuLeurre();
    if(count($actions) === 0){
        echo '<p class="md3-secondary">Aucune mission possible sur '.$perso->sur_planete->getNom().'.</p>';
    }
    echo '<div data-pages="missions"><div class="actions-perso__grille">'.implode('', $actions).implode('', $actionsPerso->embarquements()).'</div></div>';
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
