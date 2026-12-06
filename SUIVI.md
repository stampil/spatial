# SUIVI

## À faire

1. Création de flotte : clic sur tout l'encart. Instruction (06/12), capture de l'encart « Barge 1 · Troupe d'assaut 0/10 » avec sa case à cocher : « creation flotte , quand on clique sur tout l'encart sa doit cocher ou decocher ! putain les label for de checkbox ou radio button sa existe depuis le debut merde ». Compris : en mode création de flotte, tout l'encart du vaisseau (image, nom, capacités) est le libellé de sa case : un clic n'importe où dans l'encart coche ou décoche (inc/vaisseauNomme.php, `label` relié à la case). Attend « go ».

2. Curseur trop long pour un petit maximum. Instruction (06/12) : « le drag est pourri quand la barre est longue avec petit chiffre ici max 3 l edebut du drag ne fait rien, faut continuer 1/3 de la barre hyper longue pour le 1, c pas intuitif, j'ai cru a un bug ». Constaté : la barre prend toute la largeur ; avec un maximum de 3, chaque cran fait un tiers de la barre et la valeur ne change qu'à mi-chemin entre deux crans. Proposé (curseur discret MD3, avec ses points d'arrêt) : la longueur de la barre suit le nombre de crans (environ 48 px par cran, jamais plus que la place disponible), et un point marque chaque valeur possible quand il y en a peu, pour voir où le curseur va s'arrêter. Attend « go ».

3. Voyage sur la carte : un clic sur la planète vaut validation. Instruction (06/12), capture de la feuille « Psi 1 · Libre · trajet : 00:52 » avec ses boutons Fiche et Voyager ici, la flèche du tutoriel sur Voyager ici : « tu me reuit sa, on est deja en mode voyage flotte, donc sur la vue carte, le curseur souris devient une target et la selection de la planete vaux pour validation ! ». Compris : en mode voyage (js/carte.js, `ordre` en cours), le pointeur devient une cible (crosshair) sur les planètes ; toucher une planète autre que celle de départ lance aussitôt le voyage (`confirmerOrdre`), sans feuille ni bouton « Voyager ici ». La durée du trajet, qui n'est plus lisible dans la feuille, s'affiche dans le bandeau du haut au survol de la planète (sur téléphone il n'y a pas de survol : le toucher part directement). La flèche du tutoriel montre alors la planète elle-même. Hors mode voyage, la feuille de la planète ne change pas. À savoir : plus de confirmation, un clic à côté envoie la flotte au mauvais endroit. Attend « go ».

## Questions en suspens

Aucune.

## Mis en pause

Textures à régénérer plus tard : le reste de la section « à reformuler » de tools/prompts-images.md.
