<?php
// A place that takes orders, a building or the station: what it is busy with, then all it makes, the chosen one at the bottom of the window.
$types = Vaisseau::typesPour($lieu, $Joueur->id_camp);
$rolesARecruter = Perso::rolesARecruter($planete, $lieu, $Joueur->id_camp);
$herosARecruter = $lieu === Batiment::ACADEMIE ? Heros::aRecruter($Joueur) : array();
$prixHeros = $planete->prixLocal($Joueur, $Joueur->prixRole(Perso::ROLE_HEROS));
$recherche = $lieu === Batiment::CENTRE_RECHERCHE;
if(!$recherche && $lieu === $planete->lieuDuPalier()){
    require 'inc/palier.php';
}
$file = $planete->fileDe($lieu);
$enFabrication = array_column($file, 'type');
?>
<div class="files">
<?php
foreach($file as $ligne){
    $complement = '';
    if($ligne['en_pause']){
        $complement = $planete->sousBlocus() ? ' · blocus' : ' · crédits insuffisants';
    }
?>
<div class="file-production">
    <?php if($ligne['reparation']){ ?>
    <?= Vue::reparation($ligne) ?>
    <?php } else { ?>
    <?= Vue::production($ligne, $complement) ?>
    <?= Vue::formulaire(Page::ANNULER_PRODUCTION, array('planete' => $planete->id, 'type' => $ligne['type']), '') ?>
        <?= Vue::boutonIcone(Icone::FERMER, 'Annuler', false, Vue::BOUTON_TONAL) ?>
    </form>
    <?php } ?>
</div>
<?php } ?>
</div>
<?php if($recherche){ ?>
<div data-pages="recherche">
    <?php
    require 'inc/palier.php';
    require 'inc/recherche.php';
    ?>
</div>
<?php
}
$nombreDeFamilles = count(array_filter(array($types, $herosARecruter, $rolesARecruter)));
if($nombreDeFamilles > 0){
?>
<div class="catalogue catalogue--large" data-rubriques="catalogue-<?= $lieu ?>">
    <nav class="catalogue__choix" data-pages="catalogue-<?= $lieu ?>" aria-label="À produire">
        <?php
        if(count($types) > 0){
            if($nombreDeFamilles > 1){
        ?>
        <h2 class="catalogue__famille">Unités</h2>
        <?php } ?>
        <div class="catalogue__cases">
            <?php
            foreach($types as $type){
                require 'inc/caseVaisseau.php';
            }
            ?>
        </div>
        <?php
        }
        if(count($herosARecruter) > 0){
        ?>
        <h2 class="catalogue__famille">Héros</h2>
        <div class="catalogue__cases">
            <?php
            foreach($herosARecruter as $cleHeros){
                $enCours = Commande::enCours($Joueur, Commande::HEROS, $cleHeros) !== null;
                $mention = $enCours ? 'En cours' : Vue::prix($prixHeros);
                echo Vue::caseDeCatalogue('heros-'.$cleHeros, Heros::portrait($cleHeros), Heros::CATALOGUE[$cleHeros]['nom'], $mention, 0, $prixHeros > $Joueur->credits);
            }
            ?>
        </div>
        <?php
        }
        if(count($rolesARecruter) > 0){
            if($nombreDeFamilles > 1){
        ?>
        <h2 class="catalogue__famille">Agents</h2>
        <?php } ?>
        <div class="catalogue__cases">
            <?php
            foreach($rolesARecruter as $role){
                $infosRole = Perso::ROLES[$role];
                $prixRole = $planete->prixLocal($Joueur, $Joueur->prixRole($role));
                $enCours = Commande::enCours($Joueur, Commande::PERSO, $role, $planete) !== null;
                $mention = $enCours ? 'En cours' : Vue::prix($prixRole);
                echo Vue::caseDeCatalogue(Perso::ANCRE_ROLE.$role, Vue::visuel('role', $role, $infosRole['icone']), $infosRole['nom'], $mention, 0, $prixRole > $Joueur->credits);
            }
            ?>
        </div>
        <?php } ?>
    </nav>
    <?php
    foreach($types as $type){
        require 'inc/tuileVaisseau.php';
    }
    foreach($herosARecruter as $cleHeros){
        require 'inc/tuileHeros.php';
    }
    foreach($rolesARecruter as $role){
        require 'inc/tuileRole.php';
    }
    ?>
</div>
<?php } ?>
