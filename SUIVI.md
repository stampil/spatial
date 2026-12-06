# SUIVI

## À faire

- « ne propose pas de déconnexion, c un compte c tout, stocké a vie en local storage a chaqu connexion de device, pas possible de se deco apres ( sauf si on vide le localstorage ) » (06/12). Aujourd'hui : lien « Déconnexion » dans le menu, page `deconnection` qui oublie le jeton, et jeton de connexion valable 90 jours. Proposé :
  - le lien « Déconnexion » disparaît des deux menus, et la page `deconnection` n'existe plus ;
  - le jeton enregistré dans le navigateur à chaque connexion n'expire plus : il reste valable tant qu'il est dans le stockage local de l'appareil ; vider ce stockage est la seule façon de se déconnecter ;
  - le reset solo et le Reset all gardent le joueur connecté, comme aujourd'hui.

- « cré nouveua perso : sabotteur fait generer prompt… » puis « ben me faut un prompt pour generer l'image du saboteur ! et y a deja des illustration de sabotage ??? » (06/12) : le rôle Saboteur est en place ; prompts `role-saboteur` et `evenement-sabotage` donnés. À intégrer au « k » : `img/role/saboteur.webp`, puis `img/evenement-sabotage.jpg`.

## Questions en suspens

Aucune.

## Mis en pause

« les prompt planete tu met tout en pose arrete d'en parler » (06/12) : textures à régénérer plus tard, soit tout le reste de la section « à reformuler » de tools/prompts-images.md, plus les 14 prompts jamais intégrés (planete-110b, 173, 182, 184, 189, 191, 197, 212, 226, 232, 242, 251, 256, 268).
