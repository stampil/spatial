# SUIVI

## À faire

- « refait une passe complete sur l'affichage c mal gerer » (06/12), capture de l'encart « Joueurs » du Classement, sans croix. Constat : le bouton de repli n'existe que sur 9 encarts (Construire, Académie, usines, flottes, stocks par planète, En route, Production en cours, Joueurs du classement), et il est masqué pendant tout le tutoriel. Proposé :
  - le bouton est présent aussi pendant le tutoriel ; seul l'encart qui contient la cible actuelle de la flèche s'ouvre tout seul et ne peut pas être replié ;
  - il est ajouté à tous les encarts qui peuvent s'allonger : Journal, Camps du classement, fiches de la page Camps, Colonies, Persos, Quartier général (événements récents), systèmes de la carte (fiche système), menaces pirates ;
  - les encarts courts et fixes (Défense, Emplacements, fiche du perso, statut) restent sans bouton.

- « cré nouveua perso : sabotteur fait generer prompt… » puis « ben me faut un prompt pour generer l'image du saboteur ! et y a deja des illustration de sabotage ??? » (06/12) : le rôle Saboteur est en place ; prompts `role-saboteur` et `evenement-sabotage` donnés. À intégrer au « k » : `img/role/saboteur.webp`, puis `img/evenement-sabotage.jpg`.

## Questions en suspens

- « je comprend pa a chaque reset ma planete de depart est different, je t'avais donner qqch de simple on incremente les planete avec un modulo, pkoi je vois pas toujours la 1.jpg ? » (06/12) : le modulo est bien là (texture = numéro de la planète modulo 165, plus 1), mais il porte sur le numéro de la planète dans tout l'univers. À chaque reset, les 16 systèmes de l'univers sont créés avant le tien, avec un nombre de planètes tiré au hasard ; ta planète de départ reçoit donc un numéro différent à chaque fois (et un reset solo lui en donne un nouveau, plus loin). Veux-tu que la planète de départ de chaque joueur ait toujours la texture 1.jpg (et les autres planètes gardent le modulo) ?

## Mis en pause

« les prompt planete tu met tout en pose arrete d'en parler » (06/12) : textures à régénérer plus tard, soit tout le reste de la section « à reformuler » de tools/prompts-images.md, plus les 14 prompts jamais intégrés (planete-110b, 173, 182, 184, 189, 191, 197, 212, 226, 232, 242, 251, 256, 268).
