# SUIVI

## À faire

### Nettoyage du code

« refait une apsse en enelevant toute dette tecnhique du code, factorisze, aucune magic string ou magic number, laisse le lisible par un
humais, ne fait pas des ternaires dans un ternaire par ex, faut presque que sa soit du code tuto » (22/12) : tout le code du jeu, sans
changer le jeu. Ce qui se répète passe dans une fonction, chaque valeur a un nom, les longues fonctions et les longues lignes sont coupées,
plus aucun ternaire dans un ternaire.

### Images à faire générer

« refait les prompt atomic et tu me les donne 1 par 1, gemini gere la transparence fait lui faire direct en fond transparent quand c
pertinent » (22/12) : un bloc court et complet par image, donné dans la conversation, le suivant dès que tu dis « k ». Fond transparent
pour les objets et les portraits, plein cadre pour les scènes. Que des hommes (« arrete avec tes gonzesse », 08/12).

« les vehicule leger et lourd sont trop comptemporain, pas sc fi ultra futur » (22/12) : véhicules des trois camps refaits en engins à
antigravité, armes à énergie, sans roues ni chenilles.

« k ( reprend prio prompt generation img ) » puis « enchaine les prompt 1 par 1 et tu integre apres » (22/12) : les images passent avant
le nettoyage du code. À chaque « k », le prompt suivant tout de suite ; les images s'intègrent ensuite, en lot, dans l'ordre des téléchargements.

« verifie mais pas assez futuriste a mon gout » (22/12) : les soldats qui restent (31, 39, 40) sont décrits en tenue de 3046.

« limite atteinte, integre les images et pour les manquante met des placeholder, le jeu doitetre jouable entierement, juste on mettra les
images des qu'on les a » (22/12) : reçues et intégrées jusqu'à la 30. Reprise au commando de l'Empire (31) quand la limite Gemini est levée.

« tu es un nouveau model essaye de generer toi meme la 31 » (22/12) : essai d'un commando de l'Empire sculpté en 3D par le code, rendu
détouré, à comparer aux images de Gemini avant de le garder.

52 images dans tools/prompts-a-generer.md : 14 vaisseaux et troupes de l'Empire et de la Rébellion, 21 bâtiments, 11 bonus, 5 événements,
la planète détruite. En attendant : le même engin en gris pour les vaisseaux et les troupes, l'icône pour les bâtiments et les bonus, une
scène voisine pour les événements, la planète assombrie pour la planète détruite.

## Choix retenus

« Oui, on garde » (22/12) : les combats se jouent seuls, d'après les ordres donnés avant. Pas de batailles pilotées en direct.

« Oui, ajoute » (22/12) : petit compte à rebours sur le recrutement (perso 10 s, héros 30 s), les améliorations (20, 40 et 60 s), les
paliers (30 à 75 s), les modules de station (30 s), la réparation de la station (20 s) et le marché noir (20 s). Un seul recrutement par
rôle à la fois sur une planète.

## Mis en pause

« les prompt planete tu met tout en pose arrete d'en parler » (06/12) : textures à régénérer plus tard, soit tout le reste de la section « à reformuler » de tools/prompts-images.md, plus les 14 prompts jamais intégrés (planete-110b, 173, 182, 184, 189, 191, 197, 212, 226, 232, 242, 251, 256, 268).
