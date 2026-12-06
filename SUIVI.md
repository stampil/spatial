# SUIVI

## À faire

1. Bouton Reset caché. Instruction (06/12) : « cache le reset, il doit s'activé que si dans localstorage une valeur reset et a 1, tu la met a 0 ». Compris : le bouton « Reset 2 » du menu est caché par défaut ; il n'apparaît que si le localStorage du navigateur contient la clé `reset` à « 1 ». Le jeu crée cette clé à « 0 » si elle n'existe pas (pour qu'on la trouve dans les outils du navigateur et la passe à 1 à la main), et la remet à « 0 » dès qu'un reset est lancé, pour qu'il ne serve qu'une fois. Attend « go ».

2. Accueil avec l'univers. Instruction (06/12) : « toute la time line et presentaion de l'univer tu le met dans l'accueil, et tu retire les 3 icone de camps dans l'accueil sa apportre rien, la connexion ou l'inscription, tu la met mmoins en valeur, en haut a droite comme usuellement ». Compris : la page d'accueil (model/welcome.php) garde son titre et sa devise, puis montre directement l'introduction, la frise et la phrase finale de « L'univers » ; les trois emblèmes de camps disparaissent ; les gros boutons Inscription et Connexion du centre disparaissent, il ne reste que les liens Inscription et Connexion en haut à droite de la barre, en simples liens (Connexion) et un bouton tonal discret (Inscription). La page séparée « L'univers », son entrée de menu « Univers » et le bouton « L'univers » de l'accueil sont retirés, puisque tout est sur l'accueil. Attend « go ».

## Questions en suspens

Aucune.

## Mis en pause

Textures à régénérer plus tard : le reste de la section « à reformuler » de tools/prompts-images.md.
