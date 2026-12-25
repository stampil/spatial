<section class="fenetre guichet">
    <h1 class="fenetre__titre">Connexion</h1>
    <div class="fenetre__ecran">
        <?php require 'inc/erreurRecue.php'; ?>
        <form class="guichet__formulaire" method="POST" action="index.php<?= Page::lien(Page::CONNECTER) ?>" data-navigation>
            <label class="saisie">Nom du joueur<input class="saisie__champ" type="text" id="nom" name="nom" autocomplete="username" required></label>
            <label class="saisie">Mot de passe<input class="saisie__champ" type="password" id="mdp" name="mdp" autocomplete="current-password" required></label>
            <div class="guichet__portes">
                <a class="plaque" href="<?= Page::lien(Page::INSCRIPTION) ?>">S'inscrire</a>
                <button type="submit" class="plaque plaque--forte" name="go">Se connecter</button>
            </div>
        </form>
    </div>
</section>
