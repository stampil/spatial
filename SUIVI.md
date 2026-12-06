# SUIVI

## À faire

- « on est dnas le tuto mais j'ai lancer d'autre reco  eux doivent avoir leur timing du jeu ! c evident, tout les timing raccourcis c pour le step de la demo pas plus tout debord c le jeu normal » (06/12). Aujourd'hui, pendant tout le tutoriel, toutes les durées du joueur sont divisées par 5 (productions, constructions, trajets, réparations) et toutes ses expéditions durent le temps court du tutoriel. Proposé :
  - par défaut, pendant le tutoriel, les durées normales du jeu ;
  - durée raccourcie seulement pour ce que demande la mission en cours, et dans la limite de la quantité demandée :
    - Usine : la première usine de vaisseaux légers ;
    - Reconnaissance : le premier vaisseau de reconnaissance ;
    - Exploration : la première expédition (celle qui découvre le système voisin) ;
    - Préparation : chasseurs, troupes, frégate et barge jusqu'aux quantités demandées ;
    - Envoi, Analyse, Orbite, Assassin, Conquête : les trajets vers les planètes du système voisin du tutoriel ;
    - Bombardement : le bombardier demandé ; Réparation : la réparation de la flotte ; Restrictor : le Restrictor ; Fermes : les fermes demandées ;
  - un second vaisseau de reconnaissance, une seconde expédition, un trajet ailleurs ou une construction hors mission suivent les durées normales, et l'affichage des durées (« 00:30 ») montre la durée réelle de chaque action.

## Questions en suspens

- « je comprend pa a chaque reset ma planete de depart est different, je t'avais donner qqch de simple on incremente les planete avec un modulo, pkoi je vois pas toujours la 1.jpg ? » (06/12) : le modulo est bien là (texture = numéro de la planète modulo 165, plus 1), mais il porte sur le numéro de la planète dans tout l'univers. À chaque reset, les 16 systèmes de l'univers sont créés avant le tien, avec un nombre de planètes tiré au hasard ; ta planète de départ reçoit donc un numéro différent à chaque fois (et un reset solo lui en donne un nouveau, plus loin). Veux-tu que la planète de départ de chaque joueur ait toujours la texture 1.jpg (et les autres planètes gardent le modulo) ?

## Mis en pause

« les prompt planete tu met tout en pose arrete d'en parler » (06/12) : textures à régénérer plus tard, soit tout le reste de la section « à reformuler » de tools/prompts-images.md, plus les 14 prompts jamais intégrés (planete-110b, 173, 182, 184, 189, 191, 197, 212, 226, 232, 242, 251, 256, 268).
