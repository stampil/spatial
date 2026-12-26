<?php
$interlocuteur = Officier::interlocuteur($Joueur);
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
    <strong class="officier__nom"><?= htmlspecialchars($interlocuteur['nom']) ?></strong>
    <span class="officier__texte"><?= htmlspecialchars($interlocuteur['texte']) ?></span>
    <?php if($interlocuteur['action'] !== null){ ?>
    <div class="officier__pied">
        <a class="officier__action" href="<?= $interlocuteur['adresse'] ?>"><?= htmlspecialchars($interlocuteur['action']) ?></a>
        <?php if($interlocuteur['suivi'] !== null){ ?>
        <span class="officier__compte"><?= htmlspecialchars($interlocuteur['suivi']) ?></span>
        <?php } ?>
        <?php if($interlocuteur['fin'] !== null){ ?>
        <span class="officier__compte"><?= Vue::decompte($interlocuteur['fin']) ?></span>
        <?php } ?>
    </div>
    <?php } ?>
</aside>
<?php if($Joueur->enTuto()){ ?>
<aside class="depeches" aria-label="Objectifs">
    <?php require 'inc/objectifsDuTuto.php'; ?>
</aside>
<?php } else { ?>
<aside class="depeches" aria-label="<?= Page::MENU_JOUEUR[Page::JOURNAL] ?>">
    <?php foreach($recents as $evenement){ ?>
    <span class="depeches__ligne"><time class="depeches__heure"><?= date('H:i', strtotime($evenement->creato)) ?></time><span class="depeches__texte"><?= htmlspecialchars($evenement->message) ?></span></span>
    <?php } ?>
</aside>
<?php } ?>
