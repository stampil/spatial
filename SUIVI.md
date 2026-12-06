# SUIVI

## À faire

1. Images du vaisseau Bombardier. Instruction (06/12) : « il manque la vria image vaisseau du bombardier, c vraiment a moi de te dire ce qu'il te manuqe ? serieux ? ». Compris : les quatre images du vaisseau (`vaisseau-bombardier` générique, puis `vaisseau-pirates-bombardier`, `vaisseau-rebellion-bombardier`, `vaisseau-empire-bombardier`, prompts déjà dans tools/prompts-images.md) sont à générer ; je les donne une par une et les intègre au « k » dans img/vaisseau/ au même format que les autres vaisseaux. vaisseau-bombardier (générique) accepté (img/vaisseau/bombardier.png). vaisseau-pirates-bombardier accepté (img/vaisseau/pirates/bombardier.png). vaisseau-rebellion-bombardier accepté (img/vaisseau/rebellion/bombardier.png). En cours : vaisseau-empire-bombardier donné.

2. Infobulles instantanées. Instruction (06/12) : « tu me vire les title de merde qui mette 3 sec a apapraitre, sa devient des info bulle stylisé richtext qui apparaisse sans delais au survol ». Constaté : 7 infobulles natives `title` (boutons et liens à icône de Vue::bouton et Vue::lienIcone, barre de vie, croix « Ne plus afficher cette aide », pastille d'état du serveur, bouton retour de la carte, flèche des vaisseaux en route sur la carte). Proposé : plus aucun `title` ; à la place un attribut `data-infobulle` lu par un petit script commun à toutes les pages, qui affiche aussitôt au survol (et au focus clavier) une infobulle MD3 : simple (une ligne, fond « inverse-surface ») pour un bouton, riche (un titre en gras puis un texte) quand il y a plus à dire, par ex. la barre de vie « Vie » puis « 50 / 150 ». Elle se place au-dessus de l'élément, passe dessous s'il n'y a pas la place, reste dans l'écran, et disparaît en quittant l'élément ou en défilant. Les `aria-label` restent pour les lecteurs d'écran. Sur téléphone (pas de survol), rien ne change : un appui déclenche l'action. Attend « go ».

## Questions en suspens

Aucune.

## Mis en pause

Textures à régénérer plus tard : le reste de la section « à reformuler » de tools/prompts-images.md.
