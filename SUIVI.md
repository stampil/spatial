# SUIVI

## À faire

1. « refait une passe tutoriel, mais cette fois si en essayant de pas suivre systematiquement ce qui est demandé, essaye deconstuire autre chose d'envoyer sur une autre planete, etc essaye de casser le flow attendu et voir si on retombe tjrs sur nos pates. que le tuto puisse tjrs aboutir » (08/12)
   Compris : je rejoue le tuto en entier dans le navigateur, sur un compte neuf, en joueur qui désobéit. À chaque étape, avant d'obéir, j'essaie de casser le flux : construire ou produire autre chose ou plus que demandé, envoyer vers une autre planète, renvoyer un vaisseau ailleurs, débarquer ou réembarquer, annuler une production, dissoudre ou modifier la flotte, recruter un autre perso, dépenser l'argent, quitter la page en plein compte à rebours, recharger, revenir en arrière. Pour chaque essai je note si le verrou le refuse proprement, ou si le tuto se rattrape (flèche juste, consigne juste), ou s'il se bloque. Le tuto doit toujours pouvoir aboutir.
   « 2 corrige au fil de l'eau » (08/12) : je corrige chaque défaut trouvé pendant la passe, puis je publie le lot.

2. « q1 un petit script qui tranforme le le de se etc en appostrophe si le prochain mot commence par une voyelle, bref pas une correction en dur mais generique », « Q2 cf Q1 » (08/12)
   Compris : une seule fonction générique d'élision, pas de phrase corrigée à la main. Devant un mot qui commence par une voyelle (accents compris), « le » et « la » deviennent « l' », « de » devient « d' », « je, me, te, se, ne » deviennent « j', m', t', s', n' », « que » devient « qu' », majuscule gardée (« De Eta 1 » → « D'Eta 1 »). Le « h » est exclu : on ne peut pas savoir s'il est muet, et « le héros » doit rester. Rien après un trait d'union (« prenez-le »). Elle s'applique aux textes composés avec un nom variable, à leurs points de sortie : bulles et consignes du tuto, messages, rapports, événements, journal, libellés de trajets sur la carte. Exemples : « Embarquer le assassin » → « Embarquer l'assassin », « Bombarder le canon de Upsilon 2 » → « Bombarder le canon d'Upsilon 2 ».

3. « Q3 ok » (08/12)
   Compris : message de fin du tuto « Revenu : +967 cr/h, versé chaque minute (environ 16 cr). » Le cas « moins d'un crédit par minute » ne peut plus arriver en fin de tuto (toutes les planètes du secteur sont couvertes de fermes) : je le vérifie dans le code et, si c'est confirmé, je retire cette branche.

4. « Q4 optimise recycle » (08/12)
   Compris : l'étape conquête réutilise d'abord ce que le joueur a déjà, et ne fait produire qu'en dernier recours. Ordre : une barge déjà chargée de troupes (même dans la flotte) part vers la cible ; sinon une barge vide se remplit avec des troupes libres ou déchargées d'un vaisseau (la frégate) ; sinon seulement, produire barge ou troupe.
   « 5 non on la fait sortir de la flotte » (08/12) : quand la barge chargée est dans la flotte, la consigne la fait d'abord sortir de la flotte (Modifier la flotte), puis l'envoie seule.

5. « on va traité E1 et E3, le reste hors scope avec notre univers » ; « 6 a: d'accord b: prend le meme ratio / coherence que pour empire atwar c: nouveau role pour le vol, d: pirate volent , e: le tuto donne le palier temporairement pour ce besoin specifique, mais a la fin du tuto, tu genere des event de sabottage qui detruit tout palier 2+ » (08/12) : E1, technologie.
   Compris :
   - 3 paliers par joueur : le 1 au départ (vaisseaux légers et moyens), le 2 débloque le vaisseau capital, le 3 le Restrictor.
   - Empire : achète chaque palier à l'Académie, comme dans Empire at War où l'on « purchase technology upgrades » sur la planète du centre de recherche.
   - Rébellion et Pirates : volent. Nouveau rôle recruté à l'Académie (nom proposé : Infiltrateur). Comme les droïdes d'Empire at War envoyés sur une planète ennemie, il vole le palier suivant de son joueur sur une planète d'un autre camp dont le gouverneur a déja ce palier. Pas de combat déclenché. Réussite selon ses étoiles, échec en prison comme les autres actions.
   - Prix (Empire) : je n'ai pas trouvé les prix d'Empire at War non modifié. Les seuls chiffres sourcés (mod Gold Pack, avant sa baisse) sont 2 000 / 4 000 / 6 000 / 8 000 cr pour les niveaux 2 à 5 : chaque niveau coûte une part de plus que le premier. Avec nos 3 paliers, cela donne palier 3 = 2 × palier 2. Base proposée : palier 2 = 1 000 cr, palier 3 = 2 000 cr (le capital coûte 400 cr, le Restrictor 500 cr).
   - Tuto : à l'étape Restrictor, le tuto donne le palier 3 pour ce seul besoin. À la fin du tuto, un événement « sabotage » détruit tout palier 2 et plus : le joueur repart au palier 1.
   Questions :
   - Base de prix : palier 2 = 1 000 cr et palier 3 = 2 000 cr, d'accord ?
   - Nom du rôle voleur : « Infiltrateur », d'accord ?

6. « 7: calle toi sur le jeu empireatwar pour la coherence » (08/12) : E3, chasseur de primes.
   Compris, d'après Empire at War (on y engage un chasseur de primes, on paie sa prime au moment du contrat, et il réussit toujours « as long as you have the credits » ; les héros neutralisés reviennent après un temps) :
   - Nouveau rôle recruté à l'Académie, pour l'Empire et les Pirates (Boba Fett est impérial, Bossk et IG-88 servent le Consortium criminel) ; pas pour la Rébellion.
   - Sur une planète, il cible un perso ennemi présent (héros compris) : on paie une prime égale au prix de recrutement du rôle visé, et la capture réussit toujours.
   - Le perso capturé part en prison pendant la durée de réapparition des persos tués (30 minutes), puis revient.
   Questions :
   - Prix de recrutement du chasseur de primes : je propose 200 cr (comme l'Assassin), d'accord ?
   - Images : prompts écrits (« fait moi générer les prompt d'immage immediatement », 08/12), section « Technologie et chasseur de primes » de tools/prompts-images.md : 2 portraits, 3 icônes, 4 événements. Tant qu'une image manque, le jeu affiche l'icône de secours.

7. « enrichie le tuto sur ces nouveau concept » (08/12)
   Compris : le tuto apprend aussi les paliers et le chasseur de primes, selon le camp du joueur.
   - Nouvelle étape « palier », juste avant l'étape Restrictor : l'Empire achète le palier 2 à l'Académie ; la Rébellion et les Pirates recrutent un Infiltrateur, l'envoient sur la planète voisine et y volent le palier 2 (dans le tuto, le vol vise cette planète même si son gouverneur n'a pas de palier, et il réussit comme les autres actions du tuto). Puis l'étape Restrictor donne le palier 3 pour ce seul besoin, et la fin du tuto détruit les paliers 2 et plus (item 5).
   - Nouvelle étape « chasseur de primes », juste après l'étape sabotage, pour l'Empire et les Pirates : un infiltrateur ennemi apparaît sur la planète mère ; le joueur recrute un chasseur de primes et le capture. La Rébellion n'a pas de chasseur de primes : elle saute cette étape.
   Questions :
   - Placement des deux étapes, d'accord ?
   - Phrases proposées (à valider) :
     - palier, Empire : consigne « Acheter le palier 2 », bulle « Le palier 2 débloque le vaisseau capital. »
     - palier, Rébellion et Pirates : « Recruter 1 × Infiltrateur », puis « Voler le palier 2 sur Upsilon 2 », bulle « L'infiltrateur vole la technologie ennemie. »
     - chasseur de primes : « Recruter 1 × Chasseur de primes », puis « Capturer l'infiltrateur ennemi », bulle « Payez la prime : la capture est sûre. »
     - fin du tuto : événement « Sabotage » : « Des saboteurs ont détruit vos plans : retour au palier 1. »

8. Constat en jouant (08/12) : moins d'une heure après la fin du tuto, l'IA pirate attaque pour reprendre sa planète de départ ; la garnison d'une troupe laissée par le tuto meurt en la repoussant et Nouvelle Aube redevient neutre ; Upsilon 1 est sous blocus.
   Question : on protège le secteur du tuto quelques heures après la fin (combien ?), en plus de la vraie garnison que donnera la conquête recyclée (item 4) ?

9. « tout evenement dot etre illustrer, une flotte qui arrive sur uneplanete sans généré de combat par contre pas de chevauchement si on pop combat car presence flotte adverse, inutuile d'illuster l'arrivée » (08/12)
   Compris : chaque fenêtre d'événement a son illustration. Nouveau : quand des vaisseaux arrivent sur une planète et qu'aucun combat ne part, une fenêtre « Arrivée » illustrée s'ouvre (une seule par planète, même si plusieurs types arrivent ensemble) ; si un combat part à l'arrivée, seul le rapport de combat s'affiche, pas de fenêtre d'arrivée. Audit des fenêtres existantes :
   - « Planète sous blocus » : image `evenement-blocus` générée et en place (08/12).
   - « Blocus levé » n'a pas d'illustration : image `evenement-blocus-leve` prête, à brancher.
   - Arrivée : image `evenement-arrivee` prête, à brancher.
   - « Une planète vous échappe » et « Planète reprise » reprennent l'image de la révolte ; « Attaque repoussée » reprend l'image du combat spatial.
   - Toutes les autres ont leur image.
   Questions :
   - L'arrivée concerne toute arrivée de vaisseaux (flotte ou vaisseau seul, transport compris), sauf la reconnaissance qui a déjà ses fenêtres (découverte, analyse, rien trouvé) ?
   - Les trois fenêtres qui reprennent une autre image en reçoivent une propre, ou on les garde ainsi ?

## Questions en suspens

- Les questions des items 5, 6, 7, 8 et 9 ci-dessus.

## Mis en pause

« les prompt planete tu met tout en pose arrete d'en parler » (06/12) : textures à régénérer plus tard, soit tout le reste de la section « à reformuler » de tools/prompts-images.md, plus les 14 prompts jamais intégrés (planete-110b, 173, 182, 184, 189, 191, 197, 212, 226, 232, 242, 251, 256, 268).
