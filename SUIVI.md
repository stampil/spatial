# SUIVI

## À faire

1. « j'aime pas qd tu fiat sa, met le dans le claude generale, n'explique pas sur les ui ce que sa fait comme si c'est moi qui t'avais decrit un prompt. c chiant, sa pu l'ia c pas naturel de raconter sa vie et d'epliquer comme cela », « vire A l'arrivé.. l'info principal suffit », « go » (11/12)
   Fait : la règle est dans le CLAUDE.md général, la phrase « À l'arrivée, le combat part seul. » est retirée de la bulle.
   Les autres sous-textes des bulles du tuto expliquent eux aussi : « Il vous faut une planète. », « La diplomatie rallie une planète. », « L'usine produit vos vaisseaux légers. », « Il explore l'inconnu. », « Il revient avec ce qu'il trouve. », « Frégate : défense. Barge : troupes. », « Une flotte voyage d'un bloc. », « Les troupes tiennent la planète. », « Elle révèle défenses et gouverneur. », « Les chasseurs suffisent ici. », « Canon : gros vaisseaux. Bouclier : Bombardier. », « La réparation coûte selon les dégâts. », « Un gouverneur bloque la conquête. », « Le bouclier bloque le débarquement. », « Payez la prime : la capture est sûre. », « Il renforce combats et diplomatie. », « Le palier 2 débloque le vaisseau capital. », « L'infiltrateur vole la technologie ennemie. », « La flotte battue ne fuit plus. », « Prenez-les avant les Pirates. », « Un perso sur place permet de renommer. », « Une ferme : +25 cr/h. »
   Question : je les retire tous (la bulle ne garde que la consigne) ?

2. « pour chaque vaisseau qui peut embarquer/debarquer affiche direct son curseur […] », « go » (11/12)
   Fait : un curseur par type, à la valeur à bord, et un seul bouton à droite qui embarque ou débarque la différence, sur les vaisseaux et les groupes ; le tuto et son robot suivent.
   Question : `model/debarquer.php` n'est plus appelé par l'interface mais existe déjà sur la branche publiée. Je le supprime, avec sa clé du tuto ?

3. « bug d'affichage du curseur qui fait croire qu'il est sur le zero » (11/12, capture : curseur « 3 / 3 », poignée à gauche, piste très courte)
   Constaté : quand un curseur n'a qu'une seule valeur possible (minimum = maximum : les 3 chasseurs imposés par le tuto, une pile d'un seul vaisseau, une production limitée à 1), le navigateur dessine une piste d'un cran avec la poignée à gauche.
   Proposition : dans ce cas, plus de piste ; le champ affiche la valeur, non modifiable (« 3 / 3 »), et la valeur part quand même avec le formulaire.

4. « ameliore ton affichage, c indigne de toi et de tes skill » (11/12, capture : fiche planète sur grand écran, planète et nom centrés, description, pastilles, gouverneur et bouton collés à gauche)
   Constaté : la marge automatique de la description est écrasée par une règle plus forte du panneau ; le bloc part à gauche sous un en-tête centré.
   Proposition (MD3, mise en page adaptative) : à partir de 840 px de large, l'en-tête passe en deux colonnes. À gauche, la planète. À droite, alignés à gauche : le nom, le système, la description (65 caractères par ligne au plus), les pastilles, le gouverneur et le bouton renommer. Sous 840 px, la planète, le nom et le système restent centrés, puis la description et le reste s'alignent à gauche sur toute la largeur.

## Questions en suspens

- Item 1 : retirer tous les autres sous-textes des bulles du tuto ?
- Item 2 : supprimer `model/debarquer.php`, devenu inutile ?
- Item 3 : go pour le curseur sans piste quand il n'a qu'une valeur ?
- Item 4 : go pour l'en-tête en deux colonnes sur grand écran ?

## Mis en pause

« les prompt planete tu met tout en pose arrete d'en parler » (06/12) : textures à régénérer plus tard, soit tout le reste de la section « à reformuler » de tools/prompts-images.md, plus les 14 prompts jamais intégrés (planete-110b, 173, 182, 184, 189, 191, 197, 212, 226, 232, 242, 251, 256, 268).
