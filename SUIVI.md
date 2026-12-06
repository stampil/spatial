# SUIVI

## À faire

1. Boutons Embarquer et Débarquer grisés à zéro. Instruction (06/12) : « le btn pour embarrquer ou debarquer tu le grise quand c zero de selectionné ». Compris : dans les panneaux Embarquer et Débarquer d'un vaisseau (inc/vaisseauNomme.php), le bouton de validation est désactivé (style MD3 désactivé, déjà dans md3.css) tant que tous les curseurs du panneau sont à 0, et se réactive dès qu'un curseur dépasse 0. Rendu désactivé dès l'affichage (les curseurs partent de 0), puis suivi en direct par main.js, là où les curseurs mettent déjà à jour leur valeur. Les curseurs Construire et Produire partent de 1 : pas concernés. Attend « go ».

2. Flèche du tutoriel sur le curseur avant le bouton. Instruction (06/12) : « pour le choix des chassseur et vaisseau vu qu'il y en faut plusieur fait une fleche sur la barre a glisser avant d'aficher la fleche sur le bouton ». Compris : quand le tutoriel demande plusieurs unités par un curseur (produire les chasseurs et les troupes à la préparation de l'assaut ; embarquer les troupes sur la barge et les chasseurs sur la frégate à l'envoi), la flèche montre d'abord le curseur, tant qu'il n'est pas sur le nombre encore nécessaire (borné au maximum du curseur), puis le bouton Produire ou Embarquer. Le curseur porte ce nombre (attribut lu par js/tuto.js) ; s'il ne faut qu'une unité (frégate, barge), le curseur est déjà bon et la flèche va directement au bouton.
3. Nombre saisissable au clavier. Instruction (06/12) : « le nombre selectionné doit etre un champs editable number min max aussi pourqu'on saissie le chiffre au clavier, la barre se met auto sur le nb choisi ». Compris : à côté de chaque curseur (`Vue::curseur` : Construire, Produire, Embarquer, Débarquer), la valeur affichée devient un champ nombre avec les mêmes min et max ; taper un nombre place le curseur dessus, bouger le curseur met le champ à jour ; un nombre hors bornes est ramené au min ou au max.
   Attend « go » (avec le point 1).

## Questions en suspens

Aucune.

## Mis en pause

Textures à régénérer plus tard : le reste de la section « à reformuler » de tools/prompts-images.md.
