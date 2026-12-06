# SUIVI

## À faire

- « revoit tes illustration de portail, deja ils doivent pas etre au meme endroit, et la l'ogive est pas avalé mais en sort ! , donc tu en illustre 1 qui absorve plusieurs ogives » (06/12) : le prompt `univers-portails` est réécrit (un seul portail, quatre missiles qui y plongent, rien n'en sort). À intégrer en `img/univers/portails.jpg` au « k ».
- « l'option reset ne s'affiche que une fois connecté pour le compte developpeurntic@gmail.com » puis « ha ya plus de mail, donc que pour les nom ( insensible casse ) Detrios, Stampil, et Lord Vartus » (06/12). Proposé :
  - le bouton Reset n'apparaît que si le joueur connecté s'appelle Detrios, Stampil ou Lord Vartus, sans tenir compte de la casse ;
  - `model/reset.php` refuse aussi tout autre joueur côté serveur, pour qu'un formulaire forgé ne passe pas ;
  - le drapeau `reset` du stockage local (js/main.js) disparaît, puisque le nom suffit.
- « rebranche le reset soft, plus de suppression de compte » (06/12) : on revient au reset d'avant le Reset 2. Proposé :
  - les comptes et leurs jetons de connexion sont conservés ;
  - tout le reste est vidé, l'univers est recréé, puis chaque compte repart du début du tutoriel avec ses crédits de départ et un nouveau système ;
  - le joueur reste connecté et revient à l'accueil avec le message « Univers réinitialisé : les comptes sont conservés, le tutoriel recommence. » ;
  - le bouton devient « Reset 3 » et la confirmation redevient « Supprimer toutes les planètes, vaisseaux et persos, recréer l'univers et relancer le tutoriel de chaque compte ? Les comptes sont conservés. »

- « pour notre accueil reprend police de caractere et logo de ECKUME 2099 · JEU DE RÔLE EN LIGNE et pour nous c ECKUME 3046 · JEU DE GESTION 4X » puis « go pour tout » (06/12) : dans la barre du haut de l'accueil (pages visiteur), le titre devient le logo du site 2099, puis « ECKUME » en Literata gras et, en dessous, « 3046 · JEU DE GESTION 4X » en petit DM Sans, aux tailles du site 2099.

## Questions en suspens

Aucune.

## Mis en pause

« les prompt planete tu met tout en pose arrete d'en parler » (06/12) : textures à régénérer plus tard, soit tout le reste de la section « à reformuler » de tools/prompts-images.md, plus les 14 prompts jamais intégrés (planete-110b, 173, 182, 184, 189, 191, 197, 212, 226, 232, 242, 251, 256, 268).
