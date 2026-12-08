# SUIVI

## À faire

1. « refait uen repasse pour fluidifier les clic et les actions, propose des amelioration detaillé et illustré par capture d'ecran step par step avant et apres » (08/12)
   Compris : je parcours le jeu étape par étape et je propose des améliorations pour réduire les clics et fluidifier les actions. Chaque proposition est illustrée : capture d'écran « avant » (le jeu actuel) et « après » (maquette de la proposition). C'est une proposition à valider ; rien n'est codé avant ton « go ».

2. « une fois le tuto passé, implémente une ia qui fait des actions mais 4 fois plus lente qu'un joueur, les temps de trajet reste les meme, mais les decisions sont ralentie, il faut voir sur la carte tout les vaisseaux qui se déplacent IA comme autre joueur, l'ia construit au minimum et ne cherche pas a s'etendre, juste a récuperer ses planetes de départ pour les pirates, elle fera des attaques d'autres planetes  mais sans chercher a les conquerir. » (08/12)
   Compris : une vraie IA remplace les raids instantanés d'aujourd'hui (aujourd'hui, toutes les 12 h, un raid ou une menace pirate tombe sans vaisseau visible).
   - L'IA joue avec les mêmes règles qu'un joueur : elle produit de vrais vaisseaux et les envoie avec les mêmes temps de trajet.
   - Elle décide 4 fois moins souvent qu'un joueur.
   - Elle construit le minimum, ne colonise pas, cherche seulement à reprendre ses planètes de départ (celles des Pirates au début de la partie) et lance des attaques sur d'autres planètes sans débarquer.
   - Sur la carte, tout le monde voit tous les vaisseaux en route : ceux de l'IA et ceux des autres joueurs.
   - Elle ne vise que les joueurs sortis du tuto.

## Questions en suspens

- Q4 : quels camps sont joués par l'IA : les Pirates seuls, ou aussi l'Empire et la Rébellion non joueurs (l'Empire fait aussi des raids aujourd'hui) ?
- Q5 : « 4 fois plus lente » : quelle cadence ? Proposition : une décision par planète IA toutes les 40 min (un joueur actif décide environ toutes les 10 min).
- Q6 : les menaces pirates actuelles (Combattre / Laisser, vues dans le tuto) restent, ou l'IA les remplace par de vraies flottes qui arrivent ?
- Q7 : sur la carte, on voit les vaisseaux des autres seulement dans les systèmes qu'on connaît (proposition), ou partout ?
- Q8 : on garde la protection actuelle de 7 jours après la fin du tuto avant les premières attaques ?

## Mis en pause

« les prompt planete tu met tout en pose arrete d'en parler » (06/12) : textures à régénérer plus tard, soit tout le reste de la section « à reformuler » de tools/prompts-images.md, plus les 14 prompts jamais intégrés (planete-110b, 173, 182, 184, 189, 191, 197, 212, 226, 232, 242, 251, 256, 268).
