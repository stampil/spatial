# SUIVI

## À faire

### Le combat et les unités calqués sur Star Wars: Rebellion (1998)

« recupere les mecanique de combat de stars wars rebellion pour le combat on se calquera sur ça, si starwars rebellion apporte d'autre
fonctionnalité, on les integres aussi » ; « va plus loin que le manuel il faut les site qu'i l'ont deja annalysé, sur ses cout d'unité, de
maintenance etc » ; « ce jeux est deja equilibré, on en profite » ; « calque leur unité sur les notres si faut en rajouter qu'on a pas
rajoute les et genere les prompt qui vont bien » (23/12)

**4. Tenir une planète.** Aujourd'hui une seule troupe suffit. Chez eux : 1 troupe par tranche de 10 points de révolte au-dessus de 40, le double en pleine
révolte. La contrebande y prend 25 % des revenus dès 60 de révolte, 50 % dès 70, 75 % dès 80.

**5. Blocus et bombardement.** Le blocus arrête aussi la production, et les troupes qui le forcent perdent 5 % par vaisseau et 2 % par escadron ennemi. Le bombardement propose militaire,
civil ou général ; toucher le civil fait monter la révolte.

**6. Les agents.** Réussite selon leurs tables au lieu d'un pourcentage fixe, agents en leurre pour détourner la garde, et trois missions qu'on n'a pas :
sauver un prisonnier, soulever une planète ennemie, reconnaissance.

**7. Le reste qu'on n'a pas.** Personnages secondaires qui peuvent trahir ; quartier général caché et déplaçable de la Rébellion, à trouver pour gagner ;
réparation gratuite et lente loin d'un chantier.

**8. À la fin.** Tuto rejoué en entier avec les nouveaux prix, flottes existantes converties.

### Images des 11 unités

33 images, une par unité et par camp : prompts 83 à 115 dans tools/prompts-a-generer.md.

### Questions en suspens

1. La machine n'a que des chasseurs. Avec leurs règles, un capital craint peu quelques chasseurs : les planètes de la machine seront faciles à
   prendre. Lui donner de gros vaisseaux selon la taille de la planète (recommandé), ou laisser ?

### Sources des chiffres

Données du jeu d'origine : github.com/davidadas/rebellion2 (unités, réglages), github.com/tdimino/open-rebellion (formules relevées dans le programme).
Recoupé avec le guide des vaisseaux impériaux de Sashanan (cheatbook.de) et le manuel (archive.org).

## Choix retenus

« Go en recommandé » (23/12), pour le plan calqué sur Star Wars: Rebellion :

- l'entretien est un plafond, pas des crédits par heure ;
- au sol, on garde nos tours avec véhicules et tourelles, avec leurs valeurs d'attaque et de défense ;
- les Pirates ont les mêmes valeurs que la Rébellion ;
- les deux bonus de camp (−20 % de l'Empire, bouclier des escadrons de la Rébellion) sont retirés ;
- le droit de Reset demande un code secret rangé dans inc/config.php, hors du dépôt.

« Oui, on garde » (22/12) : les combats se jouent seuls, d'après les ordres donnés avant. Pas de batailles pilotées en direct.

« Oui, ajoute » (22/12) : petit compte à rebours sur le recrutement (perso 10 s, héros 30 s), les améliorations (20, 40 et 60 s), les
paliers (30 à 75 s), les modules de station (30 s), la réparation de la station (20 s) et le marché noir (20 s). Un seul recrutement par
rôle à la fois sur une planète.

« debarquer les troupes [...] sa doit pas etre auto au clique de la planete dont on a gagner un combat, c a nous de choisir par action
context planete ou flotte » (22/12) : un clic sur une planète ouvre sa fiche, rien d'autre. Le débarquement part seulement du bouton
« Débarquer les troupes », sur la fiche de la planète ou sur la flotte, tuto compris.

## Mis en pause

« les prompt planete tu met tout en pose arrete d'en parler » (06/12) : textures à régénérer plus tard, soit tout le reste de la section « à reformuler » de tools/prompts-images.md, plus les 14 prompts jamais intégrés (planete-110b, 173, 182, 184, 189, 191, 197, 212, 226, 232, 242, 251, 256, 268).
