# SUIVI

## À faire

- « cré nouveua perso : sabotteur fait generer prompt… » puis « ben me faut un prompt pour generer l'image du saboteur ! et y a deja des illustration de sabotage ??? » (06/12) : le rôle Saboteur est en place ; prompts `role-saboteur` et `evenement-sabotage` donnés. À intégrer au « k » : `img/role/saboteur.webp`, puis `img/evenement-sabotage.jpg`.
- Illustration de sabotage (suite de la même demande) : aucune n'existe ; un sabotage réussi ne s'annonce que par un message texte. Proposé : un sabotage réussi (bâtiment ou bouclier) s'annonce par la fenêtre d'événement illustrée, comme une découverte ou une conquête, avec l'image `evenement-sabotage`.

- « a l'inscription précoche le camps avec le moins de joueur et octrioi un bonus d'argent si le joueur prend se camps, si egalité pas de precoche ni bonus » (06/12). Proposé :
  - sur la page d'inscription, parmi les camps jouables (Empire, Rébellion), celui qui a strictement le moins de joueurs est coché d'avance, avec une pastille « Bonus +250 cr » ;
  - si le joueur s'inscrit dans ce camp, il reçoit ce bonus en plus de ses 500 crédits de départ ; le serveur recompte au moment de l'inscription, pour qu'un formulaire ancien ou forgé ne l'obtienne pas à tort ;
  - à égalité, rien n'est coché d'avance et il n'y a pas de bonus.

## Questions en suspens

- Bonus d'inscription dans le camp le moins peuplé : combien ? Recommandé : 250 cr, la moitié des crédits de départ.
- « je comprend pa a chaque reset ma planete de depart est different, je t'avais donner qqch de simple on incremente les planete avec un modulo, pkoi je vois pas toujours la 1.jpg ? » (06/12) : le modulo est bien là (texture = numéro de la planète modulo 165, plus 1), mais il porte sur le numéro de la planète dans tout l'univers. À chaque reset, les 16 systèmes de l'univers sont créés avant le tien, avec un nombre de planètes tiré au hasard ; ta planète de départ reçoit donc un numéro différent à chaque fois (et un reset solo lui en donne un nouveau, plus loin). Veux-tu que la planète de départ de chaque joueur ait toujours la texture 1.jpg (et les autres planètes gardent le modulo) ?

## Mis en pause

« les prompt planete tu met tout en pose arrete d'en parler » (06/12) : textures à régénérer plus tard, soit tout le reste de la section « à reformuler » de tools/prompts-images.md, plus les 14 prompts jamais intégrés (planete-110b, 173, 182, 184, 189, 191, 197, 212, 226, 232, 242, 251, 256, 268).
