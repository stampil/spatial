# SUIVI

## À faire

« enrichi le jeu avec toutes les fonctionnalité de star wars empire at war, le fait qu'un hero peut monter a bord d'un vaisseau
j'aurai pas du te le dire » (22/12) : Empire at War (et son extension Forces of Corruption) devient la référence du jeu. Tout ce
qu'il sait faire et que nous n'avons pas est listé ici, sans attendre que ce soit demandé point par point.

« ne t'arrete pas » (22/12) : les lots s'enchaînent sans attendre un go entre deux.

Dans chaque lot : l'IA se sert aussi de la nouveauté, une mission d'après tuto la montre (lot 9), et les images manquantes ont leur
prompt dans tools/prompts-images.md. Les nombres repris d'Empire at War sont notés (EaW) ; les autres se règlent au moment du lot.

« Go en recommandé » (22/12), les choix retenus :
- combats : ordres donnés avant, puis le combat se joue tout seul ;
- noms : inventés pour l'univers 3046, aucun nom ni image de Star Wars ;
- corruption : donnée aux Pirates ;
- arme ultime : jamais sur la dernière planète d'un joueur, ni sur un joueur encore protégé ;
- victoire : annoncée et gardée au palmarès, l'univers continue ;
- même camp : alliés, on ne s'attaque plus, sauf chez les Pirates : « tu rend les pirates jouables et eux s'attaque qand meem si meme
  camps, pas d'alliance de pirate » (22/12) ;
- ordre : lots 1 à 10, un à la fois, chacun jouable avant le suivant.

### Images à faire générer

« si il manque des asset au pirates, fait les moi généré maintenant, top prio » (22/12) : les Pirates ont leurs 9 vaisseaux, leur
bannière et leur logo. Il leur manque 14 images, prompts prêts à coller dans tools/prompts-pirates.md : 4 héros, corvette,
torpilleur, station, 6 troupes au sol, corrupteur. À la réception : `detourer-magenta.py`, puis intégration.

### Lots 2 et 3 : station spatiale et combat spatial (en cours)

7. Une station en orbite par planète, de niveau 1 à 5. Elle se bat avec la défense et lance des chasseurs.
8. Son niveau ouvre les vaisseaux : les petits au niveau 1, le Restrictor au niveau 4 (EaW), l'arme ultime au niveau 5 (EaW).
9. Des points vitaux sur la station : générateur de bouclier, hangar, armes. Ils se détruisent et se réparent un par un.
10. Deux modules d'orbite : puits de gravité, qui empêche la fuite sans Restrictor, et scanner longue portée, qui voit les flottes
    en route.

11. Des points vitaux sur les gros vaisseaux : moteurs, boucliers, armes, hangar. Hangar détruit : plus de chasseurs.
12. Un vrai bouclier par vaisseau, qui encaisse avant la coque et se recharge.
13. La corvette, anti-chasseurs, absente du jeu. Et des chasseurs bombardiers en escadrille, contre les gros vaisseaux.
14. Un pouvoir par type de vaisseau : vitesse, boucliers ou armes poussés à fond, rayon tracteur, brouilleur de missiles.
15. Des zones de combat : champ d'astéroïdes (abîme les gros vaisseaux), nébuleuse (coupe boucliers et pouvoirs).
16. Un nombre limité de vaisseaux engagés à la fois, le reste arrive en renfort quand une place se libère.
17. Le canon à ions (coupe les boucliers) et le canon hypervitesse (perce les boucliers) tirent depuis le sol pendant le combat
    spatial. Un seul par planète (EaW).
18. La retraite décidée par le joueur. Aujourd'hui la flotte ne fuit que seule, à 55 % de pertes.

### Lot 4 : combat au sol

19. Plusieurs troupes au lieu d'une : infanterie, antichar, véhicule léger, char lourd, artillerie, antiaérien, commando.
20. Les bâtiments qui les produisent : caserne, usine de véhicules légers, usine lourde. En défense, chacun fournit une garnison.
21. La base : générateur de bouclier, générateur d'énergie qui l'alimente, tours laser. Énergie coupée : bouclier et tours tombent.
22. Des emplacements à construire : tourelle anti-infanterie, antichar ou antiaérienne, station de soin, atelier, capteur.
23. Des points de renfort : chaque point pris permet d'engager plus de troupes.
24. L'appui depuis l'orbite pendant l'assaut : bombardiers, et tir des vaisseaux capitaux.
25. Les habitants de la planète prennent parti pour un camp et se battent.
26. Le terrain et la météo de la planète : blizzard qui ralentit, terrain réservé à l'infanterie.

### Lot 5 : économie et carte

27. Des routes commerciales : tenir les deux bouts rapporte et accélère les trajets.
28. Un bonus différent par planète. Il n'y en a que 5 sortes, et certaines planètes n'en ont aucun.
29. Une limite d'unités, relevée par chaque planète et par l'avant-poste.
30. Le poste d'écoute, qui montre ce qui se passe sur les planètes voisines.
31. Bâtiments propres à certaines planètes : cantina (contrebandiers), palais (chasseurs de primes).
32. Le contrebandier : posé chez l'ennemi, il détourne une part du revenu.
33. Recherche sur 5 niveaux au lieu de 3, dans un centre de recherche, avec des améliorations d'unités.

### Lot 6 : pirates et corruption

34. L'avantage affiché des Pirates, « Détourne les ressources des planètes sans les conquérir », n'existe plus dans le code depuis
    le retrait du détournement (7ddd4b9). Ce lot le rend vrai.
35. La corruption d'une planète ennemie par un corrupteur : enlèvement (gros gain, ouvre le pot-de-vin), pot-de-vin (la garnison ne
    se renouvelle plus), piraterie (ouvre le marché noir et l'esclavage), esclavage (les habitants se battent pour vous sur
    d'autres planètes), intimidation (coupe le bonus de la planète, ouvre le racket), racket (revenu), milice corrompue (les
    habitants s'allient à vous).
36. Le marché noir : des équipements interdits aux autres camps.
37. La guérison : l'adversaire amène un héros et paie pour retirer la corruption.

### Lot 7 : raid furtif

38. Une petite troupe rebelle, 3 unités au plus, débarque sans avoir à gagner l'orbite. Des héros en garnison peuvent l'arrêter.

### Lot 8 : arme ultime

39. Une station mobile de l'Empire, chère et lente, qui détruit une planète. Il faut une station de niveau 5.
40. Son point faible : seule une escadrille menée par un héros rebelle peut la détruire.
41. Une planète détruite devient un champ d'astéroïdes.

### Lot 9 : victoire et missions

42. Des objectifs de camp : éliminer le dirigeant ennemi, détruire ou protéger l'arme ultime, chasser l'autre camp de la carte.
43. Des missions à la suite, avec récompense, après le tuto.
44. L'entraide dans un camp : les vaisseaux posés chez un allié défendent sa planète.

### Lot 10 : escarmouche

45. Un combat d'entraînement sans risque, contre l'IA ou un autre joueur, sur terre ou dans l'espace.

## Questions en suspens

Aucune.

## Mis en pause

« les prompt planete tu met tout en pose arrete d'en parler » (06/12) : textures à régénérer plus tard, soit tout le reste de la section « à reformuler » de tools/prompts-images.md, plus les 14 prompts jamais intégrés (planete-110b, 173, 182, 184, 189, 191, 197, 212, 226, 232, 242, 251, 256, 268).
