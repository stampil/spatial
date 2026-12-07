# SUIVI

## À faire

- « refait la serie complete de test verifie les coherence, que la fleche pointe tjrs au bo endroit, que les vaisseaux sont envoyer sur les bone planete pour les bonne action » (06/12). Repris sur « go poursuis le suivi » (07/12). Le robot passe les étapes 0 à 19 (correctifs commités, non poussés). Reste : l'étape 20 bloque, voir Q4, puis finir les étapes 20 à 22.

- « pour le design v2 je valide tout sauf la carte, qui ne doit pas montrer un ssysteme, la vue systeme est la pour ça. gere le pb de fit content pour les perso, fait un top en position a afficher » (07/12), dans `maquette/index.html`, puis publication :
  - Carte : retirer le panneau « Système sélectionné » (étoile, statut, planètes) ; la carte ne montre que la galaxie. Suite : voir Q1.
  - Persos : les portraits (images carrées 512 × 512) sont rognés par le cadre large de 180 px de haut (`object-fit: cover`), têtes coupées. Proposition : le portrait garde son format carré, en entier. Voir Q2.
  - « Top » : voir Q3.

## Questions en suspens

- Q1. Un clic sur un système de la carte ouvre une nouvelle vue « Système » dans la maquette (ses planètes, retour à la carte), comme `afficheSysteme` dans le jeu ? Ou la carte reste sans clic ?
- Q2. Portrait des persos : A) carré entier en haut de la fiche (fiche plus haute) ; B) carré entier à gauche de la fiche, infos à droite (comme la maquette mobile du canvas) ?
- Q3. « fait un top en position a afficher » : A) dans la vue Camps, le classement des 5 meilleurs joueurs de chaque camp avec leur rang (comme `listeCamp` du jeu, `CAMP_TOP_JOUEURS`) ; B) autre chose (préciser) ?
- Q4. Tuto, étape 20 (« Prendre les deux planètes restantes ») bloquée : à l'étape 12, « Renflouer » remplit la barge de la flotte de 10 troupes, l'académie de la mère (10 places) est pleine, et l'étape 20 demande de produire une troupe sur la mère : bouton grisé, le joueur est coincé. Correctif :
  - A) étape 20 : si la flotte rentrée porte des troupes, l'envoyer elle-même sur la planète 2 et débarquer, puis le renfort habituel pour la planète 3 (consigne adaptée) ;
  - B) étape 20 : faire d'abord débarquer 1 troupe de la barge de la flotte, puis l'embarquer dans la nouvelle barge (consigne adaptée) ;
  - C) étape 12 : « Renflouer » ne remet pas de troupes dans la barge pendant le tuto (consigne inchangée).

## Mis en pause

« les prompt planete tu met tout en pose arrete d'en parler » (06/12) : textures à régénérer plus tard, soit tout le reste de la section « à reformuler » de tools/prompts-images.md, plus les 14 prompts jamais intégrés (planete-110b, 173, 182, 184, 189, 191, 197, 212, 226, 232, 242, 251, 256, 268).
