<?php
$couleur = Insigne::couleurDe($bataille->idCamp);
?>
<section class="fenetre fenetre-bataille<?= $bataille->simulee ? ' fenetre-bataille--simulee' : '' ?>" style="--camp:<?= $couleur ?>" aria-label="<?= htmlspecialchars($bataille->titre) ?>">
    <h2 class="fenetre__titre fenetre-bataille__titre"><?= htmlspecialchars($bataille->titre) ?></h2>
    <div class="fenetre-bataille__ecran">
        <div class="fenetre-bataille__image"<?= Vue::imageDeFond($bataille->image) ?>></div>
        <div class="fenetre-bataille__vue">
            <div class="fenetre-bataille__forces">
                <?php
                foreach($bataille->forces as $forces){
                    require 'inc/forcesEnBataille.php';
                }
                ?>
            </div>
            <div class="fenetre-bataille__recit">
                <p class="fenetre-bataille__annonce"><?= htmlspecialchars($bataille->annonce) ?></p>
                <p><?= Lieu::lier($bataille->recit) ?></p>
            </div>
        </div>
        <?php foreach($bataille->forces as $cote => $forces){ ?>
        <div class="fenetre-bataille__volet" data-volet="<?= EcranDeBataille::VOLET_FORCES.$cote ?>" hidden>
            <?php require 'inc/detailDesForces.php'; ?>
        </div>
        <?php } ?>
        <?php if(!$bataille->enAttente){ ?>
        <ol class="fenetre-bataille__volet fenetre-bataille__deroule" data-volet="<?= EcranDeBataille::VOLET_DEROULE ?>" hidden>
            <?php foreach($bataille->etapes as $etape){ ?>
            <li>
                <strong><?= htmlspecialchars($etape['phase']) ?></strong>
                <?php foreach($etape['notes'] as $note){ ?>
                <span><?= htmlspecialchars($note) ?></span>
                <?php } ?>
            </li>
            <?php } ?>
        </ol>
        <?php } else { ?>
        <div class="fenetre-bataille__compte" role="timer">
            <span class="fenetre-bataille__sablier"><span class="fenetre-bataille__reste"></span></span>
            <span class="fenetre-bataille__secondes"></span>
        </div>
        <?php } ?>
    </div>
    <div class="fenetre-bataille__boutons">
        <?php
        if($bataille->enAttente){
            echo Vue::toucheDeBataille(Icone::html(Icone::ATTAQUE), 'Commander', 'fenetre-bataille__touche--forte appel__prendre');
            echo Vue::toucheDeBataille(Icone::html(Icone::RESOUDRE), 'Résoudre', 'appel__resoudre');
        }
        else{
            echo Vue::toucheDeBataille(Icone::html(Icone::VALIDER), 'Fermer', 'fenetre-bataille__touche--forte rapport__fermer');
            echo Vue::toucheDeBataille(Icone::html(Icone::JOURNAL), 'Déroulé', '', EcranDeBataille::VOLET_DEROULE);
        }
        foreach($bataille->forces as $cote => $forces){
            $embleme = $forces['id_camp'] === null ? Icone::html(Icone::PERSOS) : Vue::emblemeCamp($forces['id_camp']);
            echo Vue::toucheDeBataille($embleme, Camp::nomDe($forces['id_camp']), '', EcranDeBataille::VOLET_FORCES.$cote);
        }
        if($bataille->idPlanete !== null && !$Joueur->enTuto()){
        ?>
        <a class="fenetre-bataille__touche" href="<?= Page::planete($bataille->idPlanete) ?>"><span class="fenetre-bataille__dessin"><?= Icone::html(Icone::PLANETES) ?></span><span class="fenetre-bataille__nom">Planète</span></a>
        <?php } ?>
    </div>
</section>
