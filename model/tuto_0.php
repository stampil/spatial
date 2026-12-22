<section class="panneau">
    <h1 class="titre-vue"><?= Icone::html(Icone::MISSION) ?>Bienvenue</h1>
    <p>Bienvenue <?= $Joueur->getNom(); ?> : votre planète natale est <?= $Perso->sur_planete->getNom(); ?>, dans le système <?= $Perso->sur_systeme->getNom(); ?>.</p>
</section>
