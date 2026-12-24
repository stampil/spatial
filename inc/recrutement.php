<?php
$aUneAcademie = $planete->nombre(Batiment::ACADEMIE) > 0;
$herosARecruter = $aUneAcademie ? Heros::aRecruter($Joueur) : array();
$prixHeros = $planete->prixLocal($Joueur, $Joueur->prixRole(Perso::ROLE_HEROS));
$rolesARecruter = Perso::rolesARecruter($planete, $Joueur->id_camp);
?>
<div class="rubrique" id="rubrique-academie" data-rubrique="academie">
<section class="panneau" id="academie">
    <?php
    if($aUneAcademie && $planete->nombre(Batiment::CENTRE_RECHERCHE) === 0){
        require 'inc/palier.php';
    }
    ?>
    <div class="catalogue catalogue--large" data-rubriques="catalogue-persos">
        <nav class="catalogue__choix" aria-label="Persos à recruter">
            <?php if(count($herosARecruter) > 0){ ?>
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
            <?php } ?>
            <h2 class="catalogue__famille">Agents</h2>
            <div class="catalogue__cases">
                <?php
                foreach($rolesARecruter as $role){
                    $infosRole = Perso::ROLES[$role];
                    $prixRole = $planete->prixLocal($Joueur, $Joueur->prixRole($role));
                    $enCours = Commande::enCours($Joueur, Commande::PERSO, $role, $planete) !== null;
                    $mention = $enCours ? 'En cours' : Vue::prix($prixRole);
                    echo Vue::caseDeCatalogue('role-'.$role, Vue::visuel('role', $role, $infosRole['icone']), $infosRole['nom'], $mention, 0, $prixRole > $Joueur->credits);
                }
                ?>
            </div>
        </nav>
        <?php
        foreach($herosARecruter as $cleHeros){
            require 'inc/tuileHeros.php';
        }
        foreach($rolesARecruter as $role){
            require 'inc/tuileRole.php';
        }
        ?>
    </div>
</section>
</div>
