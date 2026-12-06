# SUIVI

## À faire

1. Icônes des nouvelles actions. Instruction (06/12) : « si il y a besoin de nvele icone pour ses nvelle action, fait générer les prompt pour ia ». Compris : les nouvelles actions et le nouveau vaisseau n'ont qu'une icône dessinée en traits ; leurs prompts d'images rejoignent la section « Icônes de l'interface » de tools/prompts-images.md (même bloc DUOTONE et même fond magenta que les autres) : `icone-reparer` (Réparer, Réparer la défense), `icone-renflouer` (Renflouer la flotte), `icone-bombardier`. « Saboter le bouclier » réutilise l'icône du bouclier, qui a déjà son image. Prompts donnés un par un, j'intègre au « k » (img/icone/<clé>.png, 128 px, comme le script le fait pour les autres). icone-reparer et icone-renflouer acceptés (img/icone/). icone-bombardier refusé (06/12) : « revoi le prompt du bombardier la on dirait un avion ! c un jeu de vasiseaux spatial scfy ! » ; prompt réécrit en vaisseau spatial sans ailes ni dérive (et de même pour les quatre prompts du vaisseau Bombardier), redonné.

2. Infobulles instantanées. Instruction (06/12) : « tu me vire les title de merde qui mette 3 sec a apapraitre, sa devient des info bulle stylisé richtext qui apparaisse sans delais au survol ». Constaté : 7 infobulles natives `title` (boutons et liens à icône de Vue::bouton et Vue::lienIcone, barre de vie, croix « Ne plus afficher cette aide », pastille d'état du serveur, bouton retour de la carte, flèche des vaisseaux en route sur la carte). Proposé : plus aucun `title` ; à la place un attribut `data-infobulle` lu par un petit script commun à toutes les pages, qui affiche aussitôt au survol (et au focus clavier) une infobulle MD3 : simple (une ligne, fond « inverse-surface ») pour un bouton, riche (un titre en gras puis un texte) quand il y a plus à dire, par ex. la barre de vie « Vie » puis « 50 / 150 ». Elle se place au-dessus de l'élément, passe dessous s'il n'y a pas la place, reste dans l'écran, et disparaît en quittant l'élément ou en défilant. Les `aria-label` restent pour les lecteurs d'écran. Sur téléphone (pas de survol), rien ne change : un appui déclenche l'action. Attend « go ».

## Questions en suspens

Aucune.

## Mis en pause

Textures à régénérer plus tard : le reste de la section « à reformuler » de tools/prompts-images.md.
