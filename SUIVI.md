# SUIVI

## À faire

### En cours, au premier plan

« limite attente integre et apres reprend au premier plan les travail des agents » (23/12) ; « tu fait
tout s'en t'arreter bordel ! » (23/12) : toute la liste s'enchaîne dans l'ordre, sans rendre la main entre deux étapes.

« evite les ache arriere plan mon pc a freeze » (23/12) : aucune tâche en arrière-plan. Un essai à la fois, une seule base et un seul navigateur,
arrêtés dès que l'essai est fini.

« ha non reinit a 16h42, redonne le moi a ce moment la , poursuit le reste avec tes propre génération » (23/12) : la limite de génération revient à
16h42, le prompt 116 est redonné à ce moment-là. D'ici là, je fais moi-même les images qui manquent et je continue la liste.

Ordre : l'IA par camp, puis tout le tuto rejoué dans les trois camps.

### Terrains et sprites des combats : les prompts d'abord

« fait moi faire les prompt terrain de combat et asset sprite du combat terrestre et extraplanetaire » (23/12) ; « il faudra dans les prompt de
sprite donner les image de reference en meme temps que le prompt » ; « pour l'instant c toi qui fait pour pas etre bloqué » (23/12)

Compris : 16 prompts, 116 à 131 (`tools/prompts-a-generer.md`), donnés un par un à chaque « k », avant ceux des unités, chacun avec son image à
joindre (`/home/sgd/Téléchargements/references-combat/`). 
- terrains au sol : désert, glace, volcan, prairie (116 à 119) ;
- terrains dans l'espace : espace, champ d'astéroïdes, nébuleuse (120 à 122) ;
- planches d'animation, 16 poses sur fond noir : bouclier touché, coque touchée, vaisseau détruit, tir au sol, véhicule ou bâtiment détruit, fumée,
  réparation (123 à 129) ;
- bâtiment abîmé et bâtiment en ruine (130 et 131) : un même prompt à passer sur chacun des 26 bâtiments.

Mes propres images sont déjà en place pour toute la liste, tirs au sol, astéroïdes et nébuleuse compris. Les tiennes les remplacent à l'arrivée.

### Pages hors jeu : tasse de café et publicité

« prévoi au design l'ajout d'une baniere pub au format google adsense, sa sera un free to play mas je doit recup qq sous pour maintenir le
serveur » ; « avant d'integrer fait une prop d'integration pour la baniere publicitaire et le buy me a cofee, que je valide ou non » ; « la pub
et café, on fait que sur lespage hors jeu, accueil, ecran login et inscription, on epure le jeu » ; « garde la tasse a caffé integré j'aime
l'idée, fait une animation de fumée chaude » (23/12)

« accueil seul » ; « garde juste la tasse et son effet on la rendra cliquable plus tard » (23/12)

Compris : rien dans le jeu. Reste, une fois tout le jeu bon (« met de coté on fera une fois tout ok ») : la bannière sur l'accueil seul, dans l'écran
du pupitre comme dans la maquette, avec le bandeau de consentement, et le lien sur la tasse.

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

« les revenus de l'IA pendant ton absence. Tes crédits montent même quand tu n'es pas là. Je recommande la même chose pour l'IA, sans qu'elle rejoue
les tours manqués. [...] => oui » (23/12) : les crédits de l'IA montent aussi pendant ton absence. Elle ne rejoue aucun tour manqué.

### Images à reprendre plus tard en haute qualité

« je suis limité en génération d'image donc tu fait toi et tu note les asset a reprendre et on les rempacera a ma demande » (23/12)

Faites par moi, à remplacer sur demande, prompts donnés à ce moment-là :

- passerelle, boîtier mobile (plaques, molette), touches, fenêtres, boutons : un jeu par camp ;
- volets blindés et holoprojecteur, un par camp ;
- ciel étoilé, vitre, traînées du saut, 9 planètes réalistes ;
- escouades au sol, montées à partir d'un soldat seul ; troupe d'assaut coupée aux tibias ;
- pages hors jeu : pupitre, tasse, vapeur.

### Images des 11 unités : il en reste 14

« en parallee fait moi faire les prompt, refait avec le magenta uni sans degradé, car j'utilise plusieurs générateur pour avoir plus de limite » ;
« prompt 1 par 1 en priorité, dedie un agent pour cela » ; « l'agent prompt c peut etre pas une bonne idée, je les vois pas ses prompt a copier
coller, gere le plutot mais e ntache prio » ; « limite attente integre et apres reprend au premier plan les travail des agents » (23/12)

Compris : je donne moi-même un prompt à la fois, à chaque « k », fond magenta uni #FF00FF. Limite de génération atteinte : la suite reprend à la 102
après les terrains et sprites (`tools/prompts-a-generer.md`, 94 et 102 à 115). Les unités sans image montrent leur icône.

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

« pour les stats tu adapte d'ailleur leur systeme de ressource maintenance etait pas forcement clair, c'est loccasion de simplifier » (23/12) :
nos propres chiffres pour toutes les unités ; une seule monnaie, les crédits, et des « places » (1 à 10 par unité ; planète 20, ferme 20,
avant-poste 40, Métropole +40). Les bâtiments ne coûtent rien par heure. Plus de place, plus de nouvelle unité, et rien n'est démonté d'office.

« Oui, ajoute » (22/12) : petit compte à rebours sur le recrutement (perso 10 s, héros 30 s), les améliorations (20, 40 et 60 s), les
paliers (30 à 75 s), les modules de station (30 s), la réparation de la station (20 s) et le marché noir (20 s). Un seul recrutement par
rôle à la fois sur une planète.

« debarquer les troupes [...] sa doit pas etre auto au clique de la planete dont on a gagner un combat, c a nous de choisir par action
context planete ou flotte » (22/12) : un clic sur une planète ouvre sa fiche, rien d'autre. Le débarquement part seulement du bouton
« Débarquer les troupes », sur la fiche de la planète ou sur la flotte, tuto compris.

« pour les terrain de combat planetaire, le fond doit etre dynamique et afficher les batiments présent, des raté de tir peut toucher et abimer
voir detruire des batiments » (23/12) : au sol, un tir sur dix rate, des deux côtés. Ceux de l'attaquant finissent sur un bâtiment de la planète :
abîmé au premier, détruit au deuxième. Un bâtiment abîmé se remet après le combat, un bâtiment détruit est perdu et n'aide plus la défense.
Rien n'est abîmé à l'entraînement.

## Mis en pause

Don : « met de coté on fera une fois tout ok, garde juste la tasse et son effet on la rendra cliquable plus tard » (23/12)

« etudie quels api possible de buy me a coffee, je veux pas donnée mes info personnel, j'ai par ex un compte paypal avec email secondaire » (23/12)

Étudié : Buy Me a Coffee ne paie que par Stripe, avec pièce d'identité, et prend 5 %. Ko-fi accepte PayPal, sans vrai nom, 0 % sur les dons
uniques avec l'offre gratuite. Un compte PayPal personnel montre le nom et l'adresse au donateur, même secondaire ; un compte PayPal Business
montre un nom de marque et l'adresse choisie. Aucune API à coder : la tasse sera un lien. Recommandé : Ko-fi relié à un compte PayPal
Business avec l'adresse secondaire. À vérifier avant avec PayPal : ses conditions françaises demandent à un professionnel une société enregistrée
en France.

« les prompt planete tu met tout en pose arrete d'en parler » (06/12) : textures à régénérer plus tard, soit tout le reste de la section « à reformuler » de tools/prompts-images.md, plus les 14 prompts jamais intégrés (planete-110b, 173, 182, 184, 189, 191, 197, 212, 226, 232, 242, 251, 256, 268).
