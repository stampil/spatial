<?php
$officier = Officier::message($Joueur);
$recents = array_slice(Journal::page($Joueur->id, 1)['evenements'], 0, PASSERELLE_JOURNAL_LIGNES);
?>
<nav class="rail" aria-label="Navigation principale">
    <?php
    foreach(array_replace(Page::MENU_JOUEUR, Page::MENU_LIBELLES_COURTS) as $page => $libelle){
        require 'inc/onglet.php';
    }
    ?>
</nav>
<aside class="officier">
    <strong class="officier__nom"><?= Officier::NOMS[$Joueur->id_camp] ?></strong>
    <span><?= htmlspecialchars($officier['texte']) ?></span>
    <?php if($officier['action'] !== null){ ?>
    <a class="officier__action" href="<?= $officier['adresse'] ?>"><?= htmlspecialchars($officier['action']) ?></a>
    <?php } ?>
</aside>
<aside class="depeches" aria-label="<?= Page::MENU_JOUEUR[Page::JOURNAL] ?>">
    <?php foreach($recents as $evenement){ ?>
    <span class="depeches__ligne"><time class="depeches__heure"><?= date('H:i', strtotime($evenement->creato)) ?></time><span class="depeches__texte"><?= htmlspecialchars($evenement->message) ?></span></span>
    <?php } ?>
</aside>
