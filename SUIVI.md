# SUIVI

## À faire

- « refait la serie complete de test verifie les coherence, que la fleche pointe tjrs au bo endroit, que les vaisseaux sont envoyer sur les bone planete pour les bonne action » (06/12). Reste : le robot `tools/test-tuto.cjs` passe les étapes 0 à 7 jusqu'à « Envoyer la flotte » ; sur la carte, la pointe de la flèche ne touche aucun élément (cause à trouver), puis finir les étapes 8 à 22. Mis en pause sur « c trop long abrege » (06/12).

- « dans le camps utilise toute la place qui t'es imparti tu peut faire du margin mais tu centre deja » (06/12). Compris : la page Camps prend toute la largeur de la zone de contenu (avec ses marges), au lieu d'un bloc étroit centré.

- « il manqeu des cran la fait pas ta feignasse » (06/12, capture des usines). Compris : les curseurs n'ont de crans que jusqu'à 10 valeurs (Vue::CURSEUR_CRANS_MARQUES_MAX) ; Frégate /17, Bombardier /12, Barge /13 n'en ont aucun. On retire cette limite : chaque curseur a un cran par valeur.

- « arrete de tout mettre sur une ligne, fait des tile de construction et alignes les entre elles » (06/12, capture de l'Académie sur la fiche planète). Compris : dans les usines et l'Académie de la fiche planète, chaque vaisseau ou perso à produire devient une tuile (image, nom, prix et durée, curseur, bouton) ; les tuiles se rangent en grille, alignées entre elles, plusieurs par ligne selon la largeur.

## Questions en suspens

Aucune.

## Mis en pause

« les prompt planete tu met tout en pose arrete d'en parler » (06/12) : textures à régénérer plus tard, soit tout le reste de la section « à reformuler » de tools/prompts-images.md, plus les 14 prompts jamais intégrés (planete-110b, 173, 182, 184, 189, 191, 197, 212, 226, 232, 242, 251, 256, 268).
