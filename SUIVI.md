# SUIVI

## À faire

1. Création de flotte : clic sur tout l'encart. Instruction (06/12), capture de l'encart « Barge 1 · Troupe d'assaut 0/10 » avec sa case à cocher : « creation flotte , quand on clique sur tout l'encart sa doit cocher ou decocher ! putain les label for de checkbox ou radio button sa existe depuis le debut merde ». Compris : en mode création de flotte, tout l'encart du vaisseau (image, nom, capacités) est le libellé de sa case : un clic n'importe où dans l'encart coche ou décoche (inc/vaisseauNomme.php, `label` relié à la case). Attend « go ».

2. Curseur trop long pour un petit maximum. Instruction (06/12) : « le drag est pourri quand la barre est longue avec petit chiffre ici max 3 l edebut du drag ne fait rien, faut continuer 1/3 de la barre hyper longue pour le 1, c pas intuitif, j'ai cru a un bug ». Constaté : la barre prend toute la largeur ; avec un maximum de 3, chaque cran fait un tiers de la barre et la valeur ne change qu'à mi-chemin entre deux crans. Proposé (curseur discret MD3, avec ses points d'arrêt) : la longueur de la barre suit le nombre de crans (environ 48 px par cran, jamais plus que la place disponible), et un point marque chaque valeur possible quand il y en a peu, pour voir où le curseur va s'arrêter. Attend « go ».

3. Voyage sur la carte : un clic sur la planète vaut validation. Instruction (06/12), capture de la feuille « Psi 1 · Libre · trajet : 00:52 » avec ses boutons Fiche et Voyager ici, la flèche du tutoriel sur Voyager ici : « tu me reuit sa, on est deja en mode voyage flotte, donc sur la vue carte, le curseur souris devient une target et la selection de la planete vaux pour validation ! ». Compris : en mode voyage (js/carte.js, `ordre` en cours), le pointeur devient une cible (crosshair) sur les planètes ; toucher une planète autre que celle de départ lance aussitôt le voyage (`confirmerOrdre`), sans feuille ni bouton « Voyager ici ». La durée du trajet, qui n'est plus lisible dans la feuille, s'affiche dans le bandeau du haut au survol de la planète (sur téléphone il n'y a pas de survol : le toucher part directement). La flèche du tutoriel montre alors la planète elle-même. Hors mode voyage, la feuille de la planète ne change pas. À savoir : plus de confirmation, un clic à côté envoie la flotte au mauvais endroit. Attend « go ».

4. Combat aérien puis bombardement planétaire. Instructions (06/12), capture du rapport « Bataille sur Psi 1 » (bouclier 5/5, canon 5/5) : « detail que c un combat aerient et met tjrs les force aerienne en presence, en combat aerien le bouclier de la planete et le canon ne se reduit pas, il faut qu'on domine l'espace aeien pour que les gros vaisseaux fasse des bombardement planetaire. c'est tres risquer car tant que bouclier le canon n'est pas detruit et a chqua frappe le canon riposte et fait d'enorme degat », puis « tu le rajoutera en tuto mais pas pour la planete 1, la planete 1 tuto n'a ni canon ni bouclier, c un combat de flotte qu'on presente ». Existant (inc/class/Combat.class.php) : à l'arrivée, une bataille de flottes s'il y a des défenseurs, puis tous les types (chasseurs compris) frappent le bouclier et le canon ; le canon ne riposte qu'une fois, à la fin (pertes = sa valeur). Compris et proposé :
   a. Combat aérien : la bataille de flottes s'appelle « Combat aérien sur <planète> » et s'affiche toujours avec les deux forces aériennes en présence, même quand la planète n'a aucun vaisseau en orbite. Le bouclier et le canon n'y perdent rien.
   b. Bombardement : seulement si l'espace est dominé (plus aucun défenseur en orbite après le combat aérien), et seulement par les gros vaisseaux (frégate, capital, Restrictor ; les chasseurs ne bombardent pas). Rapport séparé « Bombardement de <planète> » avec les barres bouclier et canon. Une frappe par type, dans l'ordre frégate, capital, Restrictor ; après chaque frappe, tant que le canon n'est pas à 0, il riposte (voir Q1).
   c. Tutoriel, planète 1 (Lambda 1 de ta partie) : plus ni bouclier ni canon (aujourd'hui 5 et 5), mais une flotte pirate en orbite à battre (voir Q2) ; le combat aérien est gagné d'avance comme aujourd'hui, puis débarquement.
   d. Tutoriel, bombardement : une nouvelle étape sur la planète 2, qui a bouclier et canon (voir Q3).
   Attend les réponses puis « go ».

## Questions en suspens

Q1. Riposte du canon à chaque frappe : combien de dégâts ? Proposé : 3 fois la valeur restante du canon par frappe (aujourd'hui 1 fois, une seule fois à la fin). Un canon de 5 détruit alors à chaque frappe 15 points de force, soit une frégate entière (force 15).

Q2. Planète 1 du tutoriel : combien de chasseurs pirates en orbite ? Proposé : 2 (ta flotte : 1 frégate et 3 chasseurs embarqués).

Q3. Étape de bombardement du tutoriel, sur la planète 2 : proposé juste après « Dégager l'orbite » (les chasseurs gagnent le combat aérien), « Bombarder <planète 2> avec la frégate » ; gagné d'avance, mais la riposte du canon est montrée dans le rapport, sans détruire la frégate pendant le tutoriel. D'accord, ou ailleurs ?

## Mis en pause

Textures à régénérer plus tard : le reste de la section « à reformuler » de tools/prompts-images.md.
