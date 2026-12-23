<?php
$campBonus = Camp::moinsPeuple();
?>
<section class="fenetre guichet guichet--large">
    <h1 class="fenetre__titre" id="choix-du-camp">Choisis ton camp</h1>
    <div class="fenetre__ecran">
        <?php require 'inc/erreurRecue.php'; ?>
        <form class="guichet__formulaire" method="POST" action="index.php<?= Page::lien(Page::INSCRIRE) ?>" data-navigation>
            <div class="camps" role="radiogroup" aria-labelledby="choix-du-camp">
                <?php
                foreach(Camp::listeJouables() as $ligne){
                    $camp = new Camp($ligne->id);
                    require 'inc/choixDuCamp.php';
                }
                ?>
            </div>
            <div class="guichet__champs">
                <label class="saisie">Nom du joueur<input class="saisie__champ" type="text" id="nom" name="nom" autocomplete="username" required></label>
                <label class="saisie">Mot de passe<input class="saisie__champ" type="password" id="mdp" name="mdp" autocomplete="new-password" required></label>
            </div>
            <div class="guichet__portes">
                <a class="plaque" href="<?= Page::lien(Page::CONNEXION) ?>">Se connecter</a>
                <button type="submit" class="plaque plaque--forte" name="go">S'inscrire</button>
            </div>
        </form>
    </div>
</section>
