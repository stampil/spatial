# SUIVI

## À faire

- « faut arreter avec les imagee fit content, sa gere mal le rendu final » (06/12), capture de la page Persos sur grand écran : le bandeau de page fait 140 px de haut sur toute la largeur et remplit le cadre en recadrant l'image (`background-size: cover`). Sur 1 900 px de large, il ne reste qu'une fine bande du milieu de l'image, agrandie et floue. Même principe pour les bannières des fiches de camp (120 px de haut), le fond de l'accueil et les images de la frise (16:7, recadrées pour la parallaxe). Proposé, pour toutes les illustrations : affichées entières, à leur format 16:9, jamais recadrées ni étirées ;
  - bandeau de page : image entière, centrée, de 360 px de haut au plus (640 px de large) sur grand écran, et sur toute la largeur sur téléphone ;
  - bannière des fiches de camp : image entière sur la largeur de la fiche ;
  - frise : images entières en 16:9 ; le léger défilement de l'image dans son cadre disparaît, puisqu'il n'y a plus rien à recadrer ;
  - fond de l'accueil : image entière derrière le titre, le cadre prenant la hauteur de l'image.

- « réparer la défense... y a pas de défense ! t con ou quoi ? » (06/12), capture d'une planète à 0 bouclier planétaire et 0 canon orbital qui propose « 24 points · 120 cr ». Cause : le maximum de défense d'une planète compte une défense de base liée à ses emplacements (2 points de bouclier et 1 de canon par emplacement, soit 16 + 8 pour 8 emplacements), en plus des structures. Cette base sert aux planètes neutres et à celles de l'IA ; une planète conquise repart à 0 et la réparation propose de la remonter jusqu'à cette base. Proposé : pour une planète gouvernée par un joueur, la défense maximale ne vient que de ses structures (boucliers planétaires, canons orbitaux). Sans structure, la jauge affiche 0 / 0 et le bouton Réparer n'apparaît pas. Les planètes neutres et de l'IA gardent leur défense de base.

## Questions en suspens

- « je comprend pa a chaque reset ma planete de depart est different, je t'avais donner qqch de simple on incremente les planete avec un modulo, pkoi je vois pas toujours la 1.jpg ? » (06/12) : le modulo est bien là (texture = numéro de la planète modulo 165, plus 1), mais il porte sur le numéro de la planète dans tout l'univers. À chaque reset, les 16 systèmes de l'univers sont créés avant le tien, avec un nombre de planètes tiré au hasard ; ta planète de départ reçoit donc un numéro différent à chaque fois (et un reset solo lui en donne un nouveau, plus loin). Veux-tu que la planète de départ de chaque joueur ait toujours la texture 1.jpg (et les autres planètes gardent le modulo) ?

## Mis en pause

« les prompt planete tu met tout en pose arrete d'en parler » (06/12) : textures à régénérer plus tard, soit tout le reste de la section « à reformuler » de tools/prompts-images.md, plus les 14 prompts jamais intégrés (planete-110b, 173, 182, 184, 189, 191, 197, 212, 226, 232, 242, 251, 256, 268).
