# SUIVI

## À faire

1. « j'ai tjrs des boucles quand l tuto a un peu vecus, assure toi que toutes les etapes, permette de les réaliser ( regain de l'argent necessaire si cramé ailleur ,  blocage d'une planete conquise pour pas qu'elle se re-revolte ou reparre ses bouclier etc... le mode tuto doit etre carré. » (08/12)
   Compris : tant que le joueur est en tuto, chaque étape doit rester faisable quoi qu'il ait fait entre-temps (argent dépensé ailleurs, heures ou jours d'absence, unités perdues ou déplacées). Garde-fous proposés, tous silencieux (rien ne s'affiche) :
   - Argent : si les crédits ne suffisent pas pour l'action que la flèche montre (bâtiment, unité, recrue, réparation), ils sont complétés juste à ce montant.
   - Planètes du secteur du tuto (système natal et système voisin) : la révolte des planètes prises n'augmente plus, elles ne redeviennent pas neutres, aucun gouverneur ne revient ; les défenses détruites (bouclier, canon, flotte pirate, garnison) ne se régénèrent plus ; aucune flotte pirate ne s'y enfuit.
   - Persos : assassinat et sabotage réussissent pendant le tuto (comme la diplomatie aujourd'hui), donc ni prison ni mort qui ferait attendre 30 min.
   - Unités perdues ou parties ailleurs : chaque étape revérifie ce qui manque et refait produire ou revenir l'unité, au lieu de tourner en rond.
   - Preuve : le robot du tuto rejoue tout le parcours en mode « vécu » : avant chaque action il vide les crédits et avance le temps de plusieurs heures. Il doit finir sans boucle, en bureau et en mobile.
   + « peut etre lock tout les autres mecanisme hors step ( si on demande de construire 1 vaisseau d'explo ) tu empeche 2 et tant qu'on est dans le tuto on construit pas  ce qui n'est pas demandé » (08/12)
   Compris : pendant le tuto, seule l'action demandée par l'étape est possible, dans la quantité demandée. Exemple : l'étape demande 1 vaisseau de reconnaissance → le curseur s'arrête à 1, et aucun autre bâtiment, vaisseau, recrue, voyage, démolition ou action de perso n'est possible. Le blocage se fait côté serveur (une action hors étape est refusée) et à l'écran. La recharge d'argent reste en filet de sécurité.

2. « le clique d'une planete systeme doit etre smart et ne pas proposer une fenetre avec 2 actions possible » (08/12)
   Compris : sur la carte, le clic sur une planète ouvre aujourd'hui une fenêtre avec « Fiche » et, si possible, « Débarquer ». Proposition : si on peut débarquer, la fenêtre ne propose que « Débarquer » ; sinon le clic ouvre directement la fiche de la planète, sans fenêtre.

3. « refait uen repasse pour fluidifier les clic et les actions, propose des amelioration detaillé et illustré par capture d'ecran step par step avant et apres » (08/12)
   Compris : après les points 1 et 2, je parcours le jeu étape par étape et je propose des améliorations pour réduire les clics et fluidifier les actions. Chaque proposition est illustrée : capture d'écran « avant » (le jeu actuel) et « après » (maquette de la proposition). C'est une proposition à valider ; rien n'est codé avant ton « go ».

4. « une fois le tuto passé, implémente une ia qui fait des actions mais 4 fois plus lente qu'un joueur, les temps de trajet reste les meme, mais les decisions sont ralentie, il faut voir sur la carte tout les vaisseaux qui se déplacent IA comme autre joueur, l'ia construit au minimum et ne cherche pas a s'etendre, juste a récuperer ses planetes de départ pour les pirates, elle fera des attaques d'autres planetes  mais sans chercher a les conquerir. » (08/12)
   Compris : une fois les points 1 à 3 finis, une vraie IA remplace les raids instantanés d'aujourd'hui (aujourd'hui, toutes les 12 h, un raid ou une menace pirate tombe sans vaisseau visible).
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
