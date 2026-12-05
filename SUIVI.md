# SUIVI

## À faire

1. Planètes grisées en tutoriel. Instruction (05/12), deux captures (carte de Lambda-9643, fiche de Lambda 5 « analysée le 2026-11-26 22:42:33 ») : « en tuto ma flotte est arrivé sur la planete, sa aurait du la degrisé, et une autre planete est deja degisé check tout cela, j'ai respecter le tuto je suis jamais aller sur lamdba 5 ». Constaté dans le code :
   a. Une planète n'est dégrisée sur la carte (`exploree`, Carte.class.php:96) que si elle est à toi ou analysée ; l'analyse n'est enregistrée qu'à l'arrivée d'un vaisseau de reconnaissance (Vaisseau.class.php:489). L'arrivée de la flotte de combat ne l'enregistre pas : la planète cible reste grise. À corriger : enregistrer l'analyse à l'arrivée d'une flotte armée, après le combat (voir Q1).
   b. Lambda 5 dégrisée sans y être allé : la réinitialisation de l'univers (`Installation::reinitialiser`) vide planete, systeme… par TRUNCATE, qui remet les numéros à 1, mais ne vide pas `analyse_planete`. Une analyse de l'ancien univers (26/11) retombe sur une planète neuve qui a reçu le même numéro. Même défaut pour `construction` (une construction en cours de l'ancien univers s'achèverait sur une planète neuve). À corriger : ajouter `analyse_planete` et `construction` aux tables vidées, et une migration qui nettoie la base publiée : supprimer les analyses antérieures à la création de leur planète (`analyse_le < planete.creato`) ou sans planète, et les constructions sur une planète qui n'est pas gouvernée par leur joueur.
   Attend la réponse à Q1 puis « go ».

2. Menu Journal. Instruction (05/12) : « rajoute un menu journal qui log tout les evenement du joueur dont les premiere découverte de planete, par vaisseua explorateur ou par une flotte ». Existant : la table `journal` enregistre déjà chaque message et chaque info du joueur (`Tools::addMessage` / `addInfo`, Tools.class.php:34 et 57), mais seuls les 15 derniers s'affichent, dans le Quartier général. Compris et proposé :
   a. une page « Journal » dans le menu principal (`MENU_PLAYER`, après « Quartier général » ; pas dans la barre du bas, déjà à 5 entrées), avec tous les événements du joueur, du plus récent au plus ancien, par pages de 100 avec un lien « Plus anciens » ;
   b. une ligne dédiée à la première découverte d'une planète, écrite une seule fois, quand elle sort du gris : « Planète découverte : <planète> (système <système>), par votre vaisseau de reconnaissance » ou « …, par votre flotte » (la flotte dépend du point 1a) ;
   c. Précision (05/12) : « laisse le journal dans le camps, mais c le log du jour et de la veille seulement ». Compris : le panneau Journal reste où il est, dans le Quartier général, mais n'affiche plus les 15 dernières lignes : seulement les événements d'aujourd'hui et d'hier (depuis hier 0 h, heure du serveur), avec un lien vers la page Journal pour le reste (voir Q2).
   Attend « go » (avec le point 1).

## Questions en suspens

Q1. L'arrivée d'une flotte armée dégrise la planète (fiche relevée après le combat) : pour tous les joueurs, ou seulement en tutoriel ? Ma proposition : pour tous, une flotte qui combat sur place voit forcément la défense ; le vaisseau de reconnaissance reste le seul moyen de voir sans combattre.

Q2. « dans le camps » : je lis le Quartier général (où est le panneau aujourd'hui), pas la page « Camps » du menu. Exact ?

## Mis en pause

Textures à régénérer plus tard : le reste de la section « à reformuler » de tools/prompts-images.md.
