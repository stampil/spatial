<?php
require 'inc/erreurRecue.php';
$campBonus = Camp::moinsPeuple();
?>
<h1 class="titre-vue"><?= Icone::html(Icone::INSCRIPTION) ?>Inscription</h1>

<form method="POST" action="index.php<?= Page::lien(Page::INSCRIRE) ?>" data-navigation>
    <fieldset class="factions">
        <legend>Choisis ton camp *</legend>
        <?php
        foreach(Camp::listeJouables() as $ligne){
            $camp = new Camp($ligne->id);
            require 'inc/choixDuCamp.php';
        }
        ?>
    </fieldset>
    <div class="formulaire">
        <div class="md3-field"><label for="nom">Nom du joueur *</label><input type="text" id="nom" name="nom" required /></div>
        <div class="md3-field"><label for="mdp">Mot de passe *</label><input type="password" id="mdp" name="mdp" required/></div>
    </div>
    <input type="submit" class="md3-button md3-button--grand" value="S'inscrire" name="go" />
</form>
