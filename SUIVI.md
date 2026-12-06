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

## Questions en suspens

- 14 prompts de textures de la section principale n'ont jamais été intégrés (planete-110b, 173, 182, 184, 189, 191, 197, 212, 226, 232, 242, 251, 256, 268) : les ajouter à la pause des textures, ou les redonner un par un ?

## Mis en pause

Textures à régénérer plus tard : le reste de la section « à reformuler » de tools/prompts-images.md.
