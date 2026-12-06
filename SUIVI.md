# SUIVI

## À faire

1. Reset 2 : repartir de zéro, comptes compris. Instruction (06/12) : « passe en reset 2, ce reset detruira les comptes, un vrai truncate de table pour repartir de zero ». Compris : le bouton du menu passe de « Reset 1 » à « Reset 2 » (`RESET_NUMERO`, inc/const.php) ; il vide toutes les tables de jeu par TRUNCATE, comptes compris (joueur, jeton_connexion, perso, planete, systeme, production, vaisseau, flotte, decouverte, journal, menace, analyse_planete, construction, defi), garde seulement les camps et la liste des migrations, recrée l'univers, et renvoie à l'inscription. Le message de confirmation dit que les comptes seront supprimés. Attend « go ».

2. Vue graphique du combat. Instruction (06/12) : « non fait plus graphique tu met les icones de tout les vaisseau y compris chasseur avec barre de vie, séparé par une barre verticale, notre camps a gauche les force de l'autre camps a droite. et tu fait dérouler le combat de perte de vie ». Compris : dans le rapport de combat aérien (inc/rapport.php, js/rapport.js), à la place des deux barres de force : chaque vaisseau en présence a son icône (l'image de son camp, comme dans les flottes) avec sa barre de vie au-dessus ; une barre verticale sépare les deux camps, votre camp à gauche (attaquant ou défenseur selon le cas, par ex. la menace pirate), l'autre à droite ; beaucoup de vaisseaux passent à la ligne. « Résoudre » déroule le combat phase par phase : les barres de vie baissent, un vaisseau détruit s'éteint. Le journal texte reste dessous. Même présentation pour le bombardement : vos gros vaisseaux à gauche, à droite la planète avec ses barres de bouclier et de canon, et la riposte du canon fait baisser la vie de vos vaisseaux.
3. Ciblage des chasseurs. Instruction (06/12) : « les chasseur doivent privilegier les autre chasseur au 3/4 mais il fauttjrs 1/4 d'attaque de vaisseau lourd par des chasseur. si plus de chasseur en fasse sa passe a 100% d'attaque de vaisseau lourd ». Compris : les dégâts des chasseurs vont pour 3/4 aux chasseurs adverses et pour 1/4 aux vaisseaux lourds (frégate, capital, Restrictor) ; s'il n'y a plus de chasseur en face, 100 % vont aux vaisseaux lourds (et, à l'inverse, s'il n'y a plus de vaisseau lourd en face, 100 % aux chasseurs). Le bonus actuel des chasseurs contre les capitaux (+100 %) reste. Vaisseaux lourds, réponse (06/12) : « qui vise les vaisseau lourd ? ben les chasseur au 1/4 et les autres gros vaisseau au 3/4 entre eux et 1/4 sur les chasseur mais avec chance de toucher reduite » : les dégâts des vaisseaux lourds vont pour 3/4 aux vaisseaux lourds adverses et pour 1/4 aux chasseurs, avec une chance de toucher réduite (voir Q2) ; même bascule à 100 % s'il n'y a plus de cible d'un côté. Dans chaque catégorie, le vaisseau le plus abîmé est visé d'abord.
   Maquette du rendu envoyée le 06/12. Attend la réponse à Q2, ton avis sur la maquette, puis « go » (points 2 et 3).

## Questions en suspens

Q2. « Chance de toucher réduite » des vaisseaux lourds sur les chasseurs : de combien ? Proposé : la moitié touche (le quart visant les chasseurs ne fait que la moitié de ses dégâts).

## Mis en pause

Textures à régénérer plus tard : le reste de la section « à reformuler » de tools/prompts-images.md.
