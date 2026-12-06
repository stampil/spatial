# SUIVI

## À faire

1. Infobulles instantanées. Instruction (06/12) : « tu me vire les title de merde qui mette 3 sec a apapraitre, sa devient des info bulle stylisé richtext qui apparaisse sans delais au survol ». Constaté : 7 infobulles natives `title` (boutons et liens à icône de Vue::bouton et Vue::lienIcone, barre de vie, croix « Ne plus afficher cette aide », pastille d'état du serveur, bouton retour de la carte, flèche des vaisseaux en route sur la carte). Proposé : plus aucun `title` ; à la place un attribut `data-infobulle` lu par un petit script commun à toutes les pages, qui affiche aussitôt au survol (et au focus clavier) une infobulle MD3 : simple (une ligne, fond « inverse-surface ») pour un bouton, riche (un titre en gras puis un texte) quand il y a plus à dire, par ex. la barre de vie « Vie » puis « 50 / 150 ». Elle se place au-dessus de l'élément, passe dessous s'il n'y a pas la place, reste dans l'écran, et disparaît en quittant l'élément ou en défilant. Les `aria-label` restent pour les lecteurs d'écran. Sur téléphone (pas de survol), rien ne change : un appui déclenche l'action. Attend « go ».

2. Page « L'univers ». Instruction (06/12) : « reprend l'univers de https://www.eckume2099.helioho.st/univers.php pour l'adapter au notre fait une presentation, reprend la timeline succinte et complete la, les hommes ont perdu la magie, mais on pu la reduire a des moteur de saut galactique, brode ta carte blanche. pour la partie 2099 renvoi sur le site en disant epoque jouable ici ». Compris et proposé : une nouvelle page publique « L'univers » (`?p=univers`), dans le menu des visiteurs et en lien depuis l'accueil, qui présente le monde puis déroule une frise courte : les cinq dates d'Eckume 2099 résumées (2081 le Déclin, 2091 la Fin nucléaire et la Nuit des Portails, 2097 l'arrivée des dragons, 2099 Eckume et les factions, avec « Époque jouable ici » vers le site d'Eckume 2099), puis la suite jusqu'en 3046 (la magie se retire, enfermée dans les moteurs de saut, l'exode, l'Empire, l'effondrement des routes, la Rébellion, aujourd'hui). Texte proposé dans la réponse du 06/12, à valider. Attend « go ».

## Questions en suspens

Aucune.

## Mis en pause

Textures à régénérer plus tard : le reste de la section « à reformuler » de tools/prompts-images.md.
