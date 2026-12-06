# SUIVI

## À faire

- « revoi l'affichage et la dispoitin, c pas sexy et en plus c suffisaement cassé pour qu'on voyent pas le chiffre » puis « c du au number qui prend la place pour les pagination interne » (06/12), captures des lignes de production : le champ nombre du curseur rétrécit quand la ligne manque de place, ses petites flèches de navigateur prennent toute la largeur et le chiffre disparaît ; le « / 12 » passe sous la barre. Proposé, pour tous les curseurs (production, construction, embarquement) :
  - le champ nombre ne rétrécit plus : largeur fixe pour 3 chiffres, chiffre centré ;
  - ses flèches de navigateur sont retirées : le curseur et le clavier suffisent, et un champ texte MD3 n'en a pas ;
  - « / 12 » reste collé au champ, sur une seule ligne ;
  - c'est la barre du curseur qui cède la place quand la ligne est étroite ; sur téléphone, le curseur passe sous le nom du vaisseau, sur toute la largeur, avec le champ et le bouton à droite.

- « y a du boulot la ! » (06/12), capture d'une production en cours : « Vaisseau de reconnaissance · 2 restants » s'étale sur trois lignes et passe sous la barre. Cause : toutes les jauges utilisent trois colonnes, dont une colonne de nom fixe de 6,5 rem, faite pour « Bouclier » ou « Canon », pas pour un nom de vaisseau. Proposé, pour les jauges de progression seulement (productions, constructions, réparations, trajets), comme un indicateur de progression linéaire MD3 :
  - ligne 1 : icône et nom à gauche (« Vaisseau de reconnaissance · 2 restants »), temps restant à droite, sur une seule ligne, le nom coupé par « … » s'il est trop long pour la place ;
  - ligne 2 : la barre sur toute la largeur ;
  - les jauges de défense (Bouclier, Canon, Garnison, Révolte) gardent leurs trois colonnes.

## Questions en suspens

- « je comprend pa a chaque reset ma planete de depart est different, je t'avais donner qqch de simple on incremente les planete avec un modulo, pkoi je vois pas toujours la 1.jpg ? » (06/12) : le modulo est bien là (texture = numéro de la planète modulo 165, plus 1), mais il porte sur le numéro de la planète dans tout l'univers. À chaque reset, les 16 systèmes de l'univers sont créés avant le tien, avec un nombre de planètes tiré au hasard ; ta planète de départ reçoit donc un numéro différent à chaque fois (et un reset solo lui en donne un nouveau, plus loin). Veux-tu que la planète de départ de chaque joueur ait toujours la texture 1.jpg (et les autres planètes gardent le modulo) ?

## Mis en pause

« les prompt planete tu met tout en pose arrete d'en parler » (06/12) : textures à régénérer plus tard, soit tout le reste de la section « à reformuler » de tools/prompts-images.md, plus les 14 prompts jamais intégrés (planete-110b, 173, 182, 184, 189, 191, 197, 212, 226, 232, 242, 251, 256, 268).
