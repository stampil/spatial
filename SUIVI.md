# SUIVI

## À faire

### En cours, au premier plan

« limite attente integre et apres reprend au premier plan les travail des agents » (23/12)

Je reprends moi-même, dans cet ordre :

- nos propres chiffres et les places ;
- le moteur des combats au tour par tour, côté serveur, sans l'écran ;
- la maquette complète (gestion de flotte et toutes les fonctions manquantes).

Ensuite, quand la maquette est finie : les pages hors jeu, le nouveau rendu, l'écran des combats et les rapports en hologramme. L'IA par camp en dernier.

### Nos propres chiffres, et l'entretien simplifié

« par contre oui pour les stats tu adapte d'ailleur leur systeme de ressource maintenance etait pas forcement clair, c'est loccasion de
simplifier » (23/12)

Compris : refaire nous-mêmes les chiffres de toutes les unités, en gardant l'équilibre. Et rendre l'entretien lisible. Aujourd'hui il y a deux
choses qui se ressemblent : les bâtiments coûtent une « maintenance » en crédits par heure, et les unités remplissent un plafond « Entretien »,
de 1 à 600 points selon l'unité. Plafond dépassé, une unité est démontée toutes les 10 h.

La simplification, validée le 23/12 (« Go en recommandé ») : une seule monnaie, les crédits, et des « places ». Chaque unité prend de 1 à 10
places, les plus grosses davantage. Planètes, fermes et avant-postes donnent des places. Les bâtiments ne coûtent plus rien par heure : le revenu
affiché est celui que tu touches. Plus de place, plus de nouvelle unité, mais plus rien n'est démonté d'office ; démonter à la main reste.

### Refonte du rendu : mettre la maquette dans le jeu, au « go »

La maquette : https://claude.ai/artifact/BDNYasSGMsFhVuorAWKoCe (20 écrans, ordinateur et mobile).

« rework le rendu pour que sa reseemble a du starwars rebellion, mais avec les contrainte d'affichage mobile, on doit etre sur une ihm jeu
video [...] fait une maquette qui en jette et qui s'adapte sur mobile, quitte a faire 2 rendu totalement different » ; « je veux la mecanique
simple du jeu original avec une interface qui s'en inspire mais qui la calque aps a l'identique » ; « il ne faut pas pomper a 100% je veux
faire un jeu legit qui s'inspire, faut pas que sa soit un plagiat » (23/12)

« il faut jouer le plus possible qu'on est sur une vue vaiseau, donc ce qu'on y vois doit etre réaliste, pour les systeme faut une
representation réaliste, quand on affiches les planete du systeme, une sorte de zoom comme si le vaisseau se deplacais, pour les flottes, voir
le vaisseau comme si il etait derriere la vitre etc, bref le plus possible comme si on etait derriere la vitre de notre vaisseau » (23/12)

Compris : la vitre montre du réel, la cabine porte les commandes. Ordinateur : la passerelle. Mobile : le boîtier de commandement.

### Aucune fonction du jeu ne disparaît

« tu t'arrange que la maquette ne vire pas de fonctionnalité c inadmissible » (23/12)

Vérifié le 23/12, écran par écran : la maquette ne montre que les grandes scènes, et beaucoup de fonctions du jeu n'y ont pas de place.

Compris : compléter la maquette d'abord, ordinateur et mobile, avec tout ce qui suit. Un écran du jeu n'est remplacé que quand tout ce qu'il sait
faire est dans le nouveau. À la fin, chaque action du jeu actuel est refaite une par une dans le nouveau rendu.

À placer dans la maquette :

- pages : Colonies, Flottes, Persos et Camps (les touches ne font que filtrer la carte), Quartier général, journal complet ;
- carte : zoom, retour à la base, légende, liste des trajets en cours, routes commerciales, renommer un système ;
- planète : emplacements, zone, site, bonus, habitants, révolte, blocus, renommer, démolir, défense au sol (tours et tourelles) ;
- planète ennemie : fiche de reconnaissance, comparaison de ses forces avec nos flottes ;
- production : usines, file d'attente, annuler, académie (persos et héros), paliers, améliorations ;
- station spatiale : niveaux, modules, réparations ;
- opérations : attaquer l'orbite, bombarder, trois frappes (militaire, civile, générale), raid furtif, arme ultime (tirer, l'attaquer) ;
- flottes : créer, modifier, dissoudre, renommer, renflouer, réparer, charger troupes et chasseurs, démonter ;
- vaisseaux de reconnaissance : chercher un système, reconnaître une planète ;
- persos : fiche, caractéristiques, loyauté, prison et évasion, embarquer et descendre ;
- missions : assassiner, capturer, libérer, saboter le bouclier, voler un palier, corrompre, chasser la corruption, soulever, reconnaître,
  apaiser, envoyer un leurre (déjà là : diplomatie, sabotage, infiltration) ;
- ordres de bataille (ils guideront l'IA qui joue à ta place), entraînement ;
- corruption, marché noir, QG de la Rébellion à déplacer ;
- camps : contrôle de la galaxie, palmarès, objectifs, classement, fiche d'un joueur, envoyer des crédits ;
- partout : tutoriel et sa flèche, missions avec prime, musique, santé du serveur, Reset.

### Gestion de flotte, dans la maquette puis dans le jeu

« j'ai pas vu mais pour la gestion de flotte un truc comme sa tu a fait ? » (23/12, avec une capture du jeu d'origine : la liste des flottes à
gauche ; à droite la flotte choisie, quatre onglets, et les unités de l'onglet)

Pas fait : la maquette montre une seule flotte derrière la vitre, un vaisseau à la fois. Le jeu a une page Flottes, sans onglets.

Compris : le même principe, dessiné à notre façon. Les flottes présentes en liste, avec leur vaisseau de tête. La flotte choisie en quatre
onglets : gros vaisseaux, chasseurs, troupes, persos, avec le nombre et l'état de la coque. On touche des unités, puis « Transférer » vers une
autre flotte ou une nouvelle : le même geste à la souris et au doigt. Sur mobile, la liste d'abord, puis la flotte en plein écran.

### Combats JRPG, dans l'espace et au sol

« les combats spacal et terrestre doivent etre des JRPG classique (à la Final Fantasy) » ; « dans ce genre de combat les tir laser doit etre
animé et au "tout par tour" donc pas tous en meme temps, en temps reel, il faudra donc des effet de bouclier si le tir consume le bouclier, des
petits effet d'etinciel decrochage de metal si sa touche la coque » ; « les combat peuvent qd meme etre passé et donc auto resolu » ; « il
faudra generer des texture de sol pour les combat et surrement des sprites d'animation simple pour la prise de degat » (23/12)

Compris : chacun joue à son tour selon sa vitesse, un menu donne l'ordre (attaque, arme spéciale, défense, réparation), puis on désigne la
cible. « Passer » règle tout d'un coup avec les mêmes règles. Le combat est calculé par le serveur, jamais par la page.

« adeveraise pas connecté > géré par l'ia, et advesaire connecté une popin qui a un cooldown de 30 sec pour qu'il prenne la main, sinon géré par
ia, et lui ara le rapport de combat apres que l'autre joueur et joué. si un des 2 choisi resolution auto, sa passe en IA si les 2 choisisse reso
auto, sa resoud direct auto » (23/12)

Compris, pareil pour l'attaquant et pour le défenseur :

- pas connecté : l'IA joue son camp, il lit le rapport une fois le combat fini ;
- connecté : une fenêtre « Prendre les commandes » avec 30 s au compteur ; sans réponse, l'IA joue son camp et il lit le rapport à la fin ;
- un seul choisit la résolution auto : l'IA joue son camp, l'autre continue à la main ;
- les deux en auto, ou deux camps sans joueur : le combat se règle d'un coup ;
- 30 s par ordre, puis l'IA joue ce tour ; après deux tours manqués, elle garde la main jusqu'à ce que le joueur la reprenne (validé le 23/12).

« Connecté » : sa page du jeu est ouverte. Aujourd'hui elle ne parle au serveur que toutes les 30 s : il faudra la faire demander plus souvent,
sinon la fenêtre arriverait trop tard.

### Rapports illustrés en hologramme

« integre au design les rapport d'evenement illustré, genre la vitre du vaisseau est fermé et sa peut etre une sorte d'holoprojecteur qui projete
le rapport » (23/12)

Compris : les volets blindés se ferment, l'holoprojecteur affiche l'illustration du jeu, le texte et les chiffres. On feuillette les rapports,
on agit, ou on ferme et la vitre se rouvre.

### Pages hors jeu : tasse de café et publicité

« prévoi au design l'ajout d'une baniere pub au format google adsense, sa sera un free to play mas je doit recup qq sous pour maintenir le
serveur » ; « avant d'integrer fait une prop d'integration pour la baniere publicitaire et le buy me a cofee, que je valide ou non » ; « la pub
et café, on fait que sur lespage hors jeu, accueil, ecran login et inscription, on epure le jeu » ; « garde la tasse a caffé integré j'aime
l'idée, fait une animation de fumée chaude » (23/12)

« accueil seul » ; « garde juste la tasse et son effet on la rendra cliquable plus tard » (23/12)

Compris : rien dans le jeu. La bannière sur l'accueil seul, comme dans la maquette. La tasse fumante sur l'accueil, la connexion et l'inscription,
sans clic pour l'instant : à retirer aussi de la maquette, où elle répond encore au clic.

Règles de Google pour la bannière : pas d'annonce sur un écran sans contenu, ni juste à côté des boutons (150 px conseillés autour d'un jeu) ; seuls
libellés permis « Publicités » ou « Liens commerciaux » ; un bandeau de consentement certifié pour les annonces personnalisées en Europe.

### Étape suivante : une IA par camp, qui joue comme un joueur

« oui les neutres on laisse facile a prendre, apres une forte expension c dur a tout controler, maintenir des troupe, il faudra en next step qu'a
chaque fois qu'un joueur est connecté sa declenche des action ia sur totu l'univers avec les camps IA qui se developpe ) fait de l'IA pour chaque
camps commesa un joueur d'un camps aura tjrs de l'opposition » (23/12)

Aujourd'hui l'ordinateur agit déjà quand un joueur charge une page, mais planète par planète : il n'attaque que dans son propre système, ne
construit rien et ne prend aucune planète neuve.

Compris : les planètes de départ restent faciles à prendre. En plus, chaque camp a son IA, avec ses crédits, ses usines, ses flottes et ses persos.
Elle s'étend, se défend et attaque dans tout l'univers, y compris les deux autres IA. L'IA de ton camp est ton alliée, sauf chez les Pirates.

Garde-fous, validés le 23/12 (« Go en recommandé ») :

- un seul rythme pour tout l'univers : dix joueurs connectés ne font pas jouer l'IA dix fois plus vite ;
- personne de connecté, l'univers s'arrête, sans rattrapage au retour ;
- une IA chassée de la carte revient s'installer dans un système libre, sinon il n'y aurait plus d'opposition ;
- l'IA paie et attend comme un joueur, sans bonus caché ;
- joueur absent : au plus une planète perdue par absence, et jamais la dernière.

### Images à reprendre plus tard en haute qualité

« je suis limité en génération d'image donc tu fait toi et tu note les asset a reprendre et on les rempacera a ma demande » (23/12)

Faites par moi, à remplacer sur demande, prompts donnés à ce moment-là :

- passerelle, boîtier mobile (plaques, molette), touches, fenêtres, boutons : un jeu par camp ;
- volets blindés et holoprojecteur, un par camp ;
- ciel étoilé, vitre, traînées du saut, 9 planètes réalistes ;
- 4 champs de bataille (désert, glace, volcan, prairie) et leurs 4 textures de sol ;
- 5 planches d'animation : coque touchée, destruction, bouclier, soin, fumée ;
- escouades au sol, montées à partir d'un soldat seul ; troupe d'assaut coupée aux tibias ;
- pages hors jeu : pupitre, tasse, vapeur.

### Images des 11 unités : il en reste 14

« en parallee fait moi faire les prompt, refait avec le magenta uni sans degradé, car j'utilise plusieurs générateur pour avoir plus de limite » ;
« prompt 1 par 1 en priorité, dedie un agent pour cela » ; « l'agent prompt c peut etre pas une bonne idée, je les vois pas ses prompt a copier
coller, gere le plutot mais e ntache prio » ; « limite attente integre et apres reprend au premier plan les travail des agents » (23/12)

Compris : je donne moi-même un prompt à la fois, à chaque « k », fond magenta uni #FF00FF. Limite de génération atteinte : la suite reprend à la 102
(`tools/prompts-a-generer.md`, 102 à 115). Les unités sans image montrent leur icône.

### Sons des combats

« a faire apres : generer des prompt pour des son ( laser impact etc ) pour les partie rpg » (23/12)

Compris : après les travaux en cours, j'écris un prompt par son, à coller dans un générateur de sons, donnés un par un comme les images : tir de laser,
tir lourd, missile, impact sur bouclier, impact sur coque, bouclier qui tombe, explosion, réparation, défense, tour qui commence, victoire, défaite,
dans l'espace et au sol. Puis j'intègre les sons reçus aux combats.

### Sources des chiffres

Données du jeu d'origine : github.com/davidadas/rebellion2 (unités, réglages), github.com/tdimino/open-rebellion (formules relevées dans le programme).
Recoupé avec le guide des vaisseaux impériaux de Sashanan (cheatbook.de) et le manuel (archive.org).

## Choix retenus

« Go en recommandé » (23/12), pour le plan calqué sur Star Wars: Rebellion :

- les noms des camps restent : « empire et rebelle sa reste du terme generique, sa on garde » (23/12) ;
- au sol, on garde nos tours avec véhicules et tourelles, avec leurs valeurs d'attaque et de défense ;
- les Pirates ont les mêmes valeurs que la Rébellion ;
- les deux bonus de camp (−20 % de l'Empire, bouclier des escadrons de la Rébellion) sont retirés ;
- le Reset reste sans code : « moi j'ai juste demander que le reset all supprime aussi le joueur, tu l'a deja fait », « y a que moi sur le site
  pour l'instant » (23/12).

« Oui, ajoute » (22/12) : petit compte à rebours sur le recrutement (perso 10 s, héros 30 s), les améliorations (20, 40 et 60 s), les
paliers (30 à 75 s), les modules de station (30 s), la réparation de la station (20 s) et le marché noir (20 s). Un seul recrutement par
rôle à la fois sur une planète.

« debarquer les troupes [...] sa doit pas etre auto au clique de la planete dont on a gagner un combat, c a nous de choisir par action
context planete ou flotte » (22/12) : un clic sur une planète ouvre sa fiche, rien d'autre. Le débarquement part seulement du bouton
« Débarquer les troupes », sur la fiche de la planète ou sur la flotte, tuto compris.

## Mis en pause

Don : « met de coté on fera une fois tout ok, garde juste la tasse et son effet on la rendra cliquable plus tard » (23/12)

« etudie quels api possible de buy me a coffee, je veux pas donnée mes info personnel, j'ai par ex un compte paypal avec email secondaire » (23/12)

Étudié : Buy Me a Coffee ne paie que par Stripe, avec pièce d'identité, et prend 5 %. Ko-fi accepte PayPal, sans vrai nom, 0 % sur les dons
uniques avec l'offre gratuite. Un compte PayPal personnel montre le nom et l'adresse au donateur, même secondaire ; un compte PayPal Business
montre un nom de marque et l'adresse choisie. Aucune API à coder : la tasse sera un lien. Recommandé : Ko-fi relié à un compte PayPal
Business avec l'adresse secondaire. À vérifier avant avec PayPal : ses conditions françaises demandent à un professionnel une société enregistrée
en France.

« les prompt planete tu met tout en pose arrete d'en parler » (06/12) : textures à régénérer plus tard, soit tout le reste de la section « à reformuler » de tools/prompts-images.md, plus les 14 prompts jamais intégrés (planete-110b, 173, 182, 184, 189, 191, 197, 212, 226, 232, 242, 251, 256, 268).
