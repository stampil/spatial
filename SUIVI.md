# SUIVI

## À faire

- « un deplacement de chasseur affiche par défaut le systeme, puisque les chasseur nepeut pas voyager hors systeme, et donc si on affiche la carte on empeche de selectionner d'autre systeme dans se mode. » (06/12). Aujourd'hui, Voyager sur des chasseurs ouvre la carte générale, et c'est le serveur qui refuse ensuite un autre système (« Les chasseurs ne changent de système qu'embarqués »). Proposé : quand l'ordre de voyage contient des chasseurs, la carte s'ouvre directement sur le système de départ ; en revenant à la carte générale dans ce mode, les autres systèmes sont grisés et ne se sélectionnent pas, avec une info-bulle qui dit pourquoi.
- « dans le tuto pour débarquer les chasseur, la fleche pointe tjrs sur le btn grisé, faut qu'elle pointe sur le champs du nb de chasseur avant ! » (06/12). Proposé : à cette étape, tant que le nombre de chasseurs à débarquer est à 0, la flèche pointe le champ du nombre ; dès qu'il est au-dessus de 0, et que le bouton Débarquer n'est plus grisé, elle passe sur le bouton. Même règle pour l'étape d'embarquement des troupes et des chasseurs.

- « dans la vue flotte pour chaque flotte si il y a plusieurs vaisseau de meme type, tu met un multiplicateur a coté integré a l'image et du fait le ratio des caacité, tu fait une icone loupe pour afficher la totalité des vaisseau de se type avec leur nom pour les renomer » (06/12). Proposé, dans chaque flotte :
  - une seule carte par type de vaisseau ; si la flotte en a plusieurs, l'image porte une pastille « ×3 » dans son coin, et les capacités s'additionnent (« Troupe d'assaut 4/30 », « Chasseur 2/9 ») ;
  - la barre de vie de la carte est celle du vaisseau le plus abîmé du groupe, comme dans le rapport de combat ;
  - Embarquer et Débarquer agissent sur le groupe : le curseur va jusqu'à la place libre totale, et les vaisseaux sont remplis dans l'ordre ;
  - un bouton loupe déplie, dans la carte, la liste des vaisseaux du groupe avec leur nom, leur barre de vie et leurs chargements, chacun avec son bouton Renommer ;
  - un type présent en un seul exemplaire garde sa carte actuelle, sans pastille ni loupe.

## Questions en suspens

- Groupes de vaisseaux : même regroupement dans le stock d'une planète (vaisseaux hors flotte), ou seulement dans les flottes comme tu l'as écrit ? Recommandé : les deux, pour un affichage uniforme.

## Mis en pause

« les prompt planete tu met tout en pose arrete d'en parler » (06/12) : textures à régénérer plus tard, soit tout le reste de la section « à reformuler » de tools/prompts-images.md, plus les 14 prompts jamais intégrés (planete-110b, 173, 182, 184, 189, 191, 197, 212, 226, 232, 242, 251, 256, 268).
