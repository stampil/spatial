# SUIVI

## À faire

### En cours, au premier plan

« limite attente integre et apres reprend au premier plan les travail des agents » (23/12) ; « tu fait
tout s'en t'arreter bordel ! » (23/12) : toute la liste s'enchaîne dans l'ordre, sans rendre la main entre deux étapes.

« evite les ache arriere plan mon pc a freeze » (23/12) : aucune tâche en arrière-plan. Un essai à la fois, une seule base et un seul navigateur,
arrêtés dès que l'essai est fini.

### Images de l'interface : les prompts en premier

« donne moi les prompt on est bon là » ; « commence par ceux de l'interface » (23/12)

Compris : 12 prompts, 132 à 143 (`tools/prompts-a-generer.md`), donnés un par un à chaque « k », avant tous les autres, chacun avec son image à
joindre (`/home/sgd/Téléchargements/references-interface/`). Un jeu par camp, dans l'ordre Empire, Rébellion, Pirates :

- passerelle de l'écran d'ordinateur (132 à 134) ;
- boîtier mobile : plaques et molette (135 à 137) ;
- fenêtre, touches, boutons, projecteur (138 à 140) ;
- volets blindés (141 à 143).

À chaque image reçue, je la découpe et je remplace la mienne.

### IA de l'Empire : crédits qui s'entassent

Vu dans ma simulation de 32 h (23/12) : l'IA de l'Empire garde 22 planètes, reste au palier 1 et laisse dormir plus de 10 000 cr sans rien acheter.
Cause pas encore trouvée. Je refais la simulation longue en affichant ce qu'elle veut acheter et ce qui l'en empêche, puis je corrige.

### Question en suspens : l'animation du bombardement

« tuto bobmardé j'ai pas cru voir le rapport, ni l'animatio de bombardement, verifie » (23/12)

Le rapport est revenu, avec son animation : les vaisseaux frappent l'un après l'autre, les barres du bouclier et du canon descendent. Est-ce que
ça suffit, ou est-ce que je fais une vraie scène, la planète derrière la vitre, les tirs de chaque vaisseau, le bouclier qui s'illumine et les
impacts, avec les effets des combats au tour par tour ? Recommandé : la vraie scène.

### Terrains et sprites des combats

« fait moi faire les prompt terrain de combat et asset sprite du combat terrestre et extraplanetaire » (23/12) ; « il faudra dans les prompt de
sprite donner les image de reference en meme temps que le prompt » ; « pour l'instant c toi qui fait pour pas etre bloqué » (23/12)

Compris : 16 prompts, 116 à 131 (`tools/prompts-a-generer.md`), donnés un par un à chaque « k », après l'interface et avant les unités, chacun avec
son image à joindre (`/home/sgd/Téléchargements/references-combat/`).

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

### Images à reprendre plus tard en haute qualité

« je suis limité en génération d'image donc tu fait toi et tu note les asset a reprendre et on les rempacera a ma demande » (23/12)

Faites par moi, à remplacer sur demande, prompts donnés à ce moment-là :

- fenêtre et boutons neutres, hors jeu ;
- ciel étoilé, vitre, traînées du saut, 9 planètes réalistes ;
- escouades au sol, montées à partir d'un soldat seul ; troupe d'assaut coupée aux tibias ;
- pages hors jeu : pupitre, tasse, vapeur ;
- six soleils et leurs couronnes de lave.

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

« fait de l'IA pour chaque camps commesa un joueur d'un camps aura tjrs de l'opposition » ; « Go en recommandé » (23/12) : chaque camp a son IA, un
compte « <camp> (IA) » qui paie et attend comme un joueur, sans bonus caché. Elle s'étend, se défend et attaque partout, y compris les deux autres IA ;
elle est l'alliée de son camp, sauf chez les Pirates. Un seul rythme pour l'univers, un tour par minute et par camp, seulement quand un joueur est
connecté. Chassée de la carte, elle se réinstalle dans un système neuf. Ses crédits montent aussi pendant l'absence, sans tour rejoué.
Joueur absent : au plus une planète perdue face à l'ordinateur, et jamais la dernière.

« l'arme ultime n'est que pour les joueur, et sur l'info planete sa affichera detruit par  ... » (23/12) : seul un joueur construit l'arme ultime et
tire avec. L'ordinateur ne tire plus, et ses tirs en cours sont arrêtés. Une planète détruite affiche « Détruite par » et le nom du joueur.

« la vue carte galaxye je n'aime pas la representation des ssyteme en pastille bleu, represente putot les soleil avec leur couleur et des halo de
lave, avec 3 type de taille » ; « repercue ses etoiles dans la vue systeme solaire » ; « Go » ; « au final dans la vue carte galactique affiche les
etoiles de la meme taille » ; « dans la vue systeme planetaire le soleil est trop gros c pas lui qui est mis en valeur » ; « peut etre fait une
taille fix qui sot bien integré a cette vue au final » (23/12) : chaque système est un soleil de sa couleur d'étoile, à couronne de lave animée.
Une seule taille sur la carte galaxie, une seule taille au centre de la vue système, plus discrète que les planètes. Le camp se lit à l'arc sous
le soleil, ton système au cercle clair autour.

« dans la carte systeme ne fait le détour bleu de la planaete qu'au survol souris » (23/12) : dans la vue système, le contour d'une planète (couleur du
camp, cercle clair des tiennes) n'apparaît qu'au survol, à la sélection ou au clavier.

« dans le tuto débarquement sur planete j'ai eu le choix que de résoudre c expres tuto ? il faut avoir le combat jrpg » (23/12) : les combats du tuto
se jouent au tour par tour comme les autres, dans l'espace et au sol, avec « Résolution auto » au choix. Chaque planète à prendre garde un
défenseur, et la victoire y reste garantie.

« ben oui » (23/12) : après un combat joué, le bouton « Rapport » ouvre le rapport directement sur le bilan. « Résoudre » reste pour un combat réglé
sans toi, en résolution auto ou pendant ton absence.

« tout le monde peut voir les armes ultimes sur les cartes, trouve un moyen intelligent de l'afficher » (23/12) : un marqueur rouge à son image, vu
de tous, même dans un système inconnu, dont rien d'autre n'est révélé. Il glisse sur sa route ; hors du cadre, il reste collé au bord et pointe
vers elle, un clic y amène. Pendant la charge, un anneau se referme avec le compte à rebours et la planète visée porte une mire.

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
