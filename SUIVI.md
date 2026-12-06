# SUIVI

## À faire

- « gros debile ne fait pas de combat aerien si y a personne en fasse, et paril si une planete a été découverte, n'afiche pas de découvrte si un vaisseau d'exploratin y vient, putain gere les evidence merde » (06/12), capture d'un « Combat aérien sur Theta 2 » sans aucun vaisseau pirate. Causes et correction proposée :
  - combat : à l'arrivée sur une planète qui a encore un bouclier ou un canon mais aucun vaisseau en orbite, le jeu lance quand même un combat aérien contre une flotte vide. Proposé : pas de combat aérien ni de rapport dans ce cas ; l'espace est libre, les vaisseaux lourds passent directement au bombardement s'il y a une défense, sinon un simple message « Aucun vaisseau ennemi en orbite de Theta 2 : l'espace aérien est libre. » ;
  - découverte : chaque arrivée d'un vaisseau de reconnaissance ouvre la fenêtre « Planète analysée », même sur une planète déjà analysée. Proposé : la fenêtre ne s'ouvre qu'à la première analyse d'une planète ou à la découverte d'un système ; sinon la fiche est mise à jour en silence, avec un simple message « Theta 2 : fiche mise à jour. ».

- « ce n'est pas la presence du bombardier qui declenche un bombardement ! c une ction du joueur en action ccontextuel de la planete ! » (06/12), capture d'un « Bombardement de Theta 2 » lancé tout seul à l'arrivée. Proposé :
  - à l'arrivée d'une flotte, seul le combat aérien se lance tout seul, et seulement s'il y a des vaisseaux ennemis en orbite ;
  - le bombardement devient une action de la fiche de la planète, dans « Opérations » : bouton « Bombarder », présent quand vous avez sur place des vaisseaux qui bombardent (frégate, capital, Restrictor pour le canon ; Bombardier pour le bouclier), qu'aucun vaisseau ennemi n'est en orbite et qu'il reste une défense ; à côté, ce que chacun frappe et l'avertissement de riposte du canon ;
  - tutoriel, étape Bombardement : la flèche conduit à la fiche de la planète puis au bouton « Bombarder », pour la flotte puis pour le Bombardier ; textes de l'étape et de la fiche mis à jour.

- « dans le tuto le bombardier a detruit bouclier, j'ai pas vu d'image illustration et idem pour la fregate qui a detruit canon, sa s'illustre sa aussi ! » (06/12) : image `evenement-bouclier-detruit` en place ; prompt `evenement-canon-detruit` refait en vue au sol, sans vaisseau, à l'échelle (« k pour l bouclier, recupere, mais le canon c trop demesuré : fait que la vue terrestre sans vaisseau, faut que sa reste a l'echelle »), image à intégrer au « k ». Proposé au « k » : quand un bombardement fait tomber le bouclier à 0, ou le canon à 0, une fenêtre d'événement illustrée l'annonce (une par défense détruite), en plus du rapport de bombardement.

- « no propre bouclier et canon de nos planete seront illustrer si detruit par ia ou joueur » (06/12). Proposé, avec les deux mêmes images :
  - raid de l'IA sur une de vos planètes : quand il fait tomber votre bouclier ou votre canon à 0, la fenêtre illustrée s'ouvre chez vous (« Bouclier détruit sur X ») ;
  - attaque d'un autre joueur : le défenseur n'est pas forcément connecté ; la fenêtre lui est gardée en attente (nouvelle table `info_attente`, migration 040) et s'ouvre à sa prochaine visite ; elle reste aussi dans son journal ;
  - ce même mécanisme d'attente servira aux autres événements qui touchent un joueur absent.

## Questions en suspens

- « tu m'explique cette couleur orange que j'ai jamais demandé putain de merde » (06/12) : l'orange vient de ma proposition sur les barres de vie (vert au-dessus de 66 %, orange de 34 à 66 %, rouge en dessous), validée par « go recommandé » le 06/12. Que veux-tu à la place : vert jusqu'à 34 % puis rouge, sans orange ? Recommandé : oui, vert puis rouge.

## Mis en pause

« les prompt planete tu met tout en pose arrete d'en parler » (06/12) : textures à régénérer plus tard, soit tout le reste de la section « à reformuler » de tools/prompts-images.md, plus les 14 prompts jamais intégrés (planete-110b, 173, 182, 184, 189, 191, 197, 212, 226, 232, 242, 251, 256, 268).
