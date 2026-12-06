# SUIVI

## À faire

1. Reset 2 : repartir de zéro, comptes compris. Instruction (06/12) : « passe en reset 2, ce reset detruira les comptes, un vrai truncate de table pour repartir de zero ». Compris : le bouton du menu passe de « Reset 1 » à « Reset 2 » (`RESET_NUMERO`, inc/const.php) ; il vide toutes les tables de jeu par TRUNCATE, comptes compris (joueur, jeton_connexion, perso, planete, systeme, production, vaisseau, flotte, decouverte, journal, menace, analyse_planete, construction, defi), garde seulement les camps et la liste des migrations, recrée l'univers, et renvoie à l'inscription. Le message de confirmation dit que les comptes seront supprimés. Attend « go ».

2. Vue graphique du combat. Instruction (06/12) : « non fait plus graphique tu met les icones de tout les vaisseau y compris chasseur avec barre de vie, séparé par une barre verticale, notre camps a gauche les force de l'autre camps a droite. et tu fait dérouler le combat de perte de vie ». Compris : dans le rapport de combat aérien (inc/rapport.php, js/rapport.js), à la place des deux barres de force : chaque vaisseau en présence a son icône (l'image de son camp, comme dans les flottes) avec sa barre de vie au-dessus ; une barre verticale sépare les deux camps, votre camp à gauche (attaquant ou défenseur selon le cas, par ex. la menace pirate), l'autre à droite ; beaucoup de vaisseaux passent à la ligne. « Résoudre » déroule le combat phase par phase : les barres de vie baissent, un vaisseau détruit s'éteint. Le journal texte reste dessous. Même présentation pour le bombardement : vos gros vaisseaux à gauche, à droite la planète avec ses barres de bouclier et de canon, et la riposte du canon fait baisser la vie de vos vaisseaux.
3. Ciblage des chasseurs. Instruction (06/12) : « les chasseur doivent privilegier les autre chasseur au 3/4 mais il fauttjrs 1/4 d'attaque de vaisseau lourd par des chasseur. si plus de chasseur en fasse sa passe a 100% d'attaque de vaisseau lourd ». Compris : les dégâts des chasseurs vont pour 3/4 aux chasseurs adverses et pour 1/4 aux vaisseaux lourds (frégate, capital, Restrictor) ; s'il n'y a plus de chasseur en face, 100 % vont aux vaisseaux lourds (et, à l'inverse, s'il n'y a plus de vaisseau lourd en face, 100 % aux chasseurs). Le bonus actuel des chasseurs contre les capitaux (+100 %) reste. Voir Q1 pour les vaisseaux lourds.
   Attend la réponse à Q1 puis « go » (points 2 et 3).

## Questions en suspens

Q1. Les vaisseaux lourds (frégate, capital, Restrictor) : qui visent-ils ? Proposé : comme aujourd'hui, d'abord les chasseurs, puis les frégates, les capitaux et les Restrictors, le plus abîmé d'abord dans chaque type.

## Mis en pause

Textures à régénérer plus tard : le reste de la section « à reformuler » de tools/prompts-images.md.
