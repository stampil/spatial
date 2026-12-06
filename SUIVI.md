# SUIVI

## À faire

- « cré nouveua perso : sabotteur fait generer prompt, mais un assisin ne fait pas le sabottage ! » puis « go recommandé » (06/12). Retenu : un rôle Saboteur à l'académie ; les deux sabotages (bâtiment, bouclier planétaire) passent de l'assassin au saboteur, l'assassin ne garde que l'assassinat ; le tutoriel fait recruter un saboteur à l'étape du sabotage ; prompt `role-saboteur` donné, image à intégrer au « k ».
- « ne fait pas de la redondance, on voit bien qu'il y a zero bouclier orbital et canon pas besoin de l'ecrire en dessous » puis « go recommandé » (06/12). Retenu : la ligne « N bouclier planétaire · N canon orbital » disparaît sur tes planètes, où les jauges en tiennent lieu ; elle reste sur une planète ennemie analysée, où les jauges comptent aussi la défense de base et ne disent pas combien de structures il faut abattre.
- « tout les encart qui peuvent avoir bcp de donné doivent se réduire avec un X et s'afficher avec un + la croix et le plus s'anim par rotation » puis « go recommandé » (06/12). Retenu : un bouton dans le titre des encarts à longues listes (Construire, Académie, usines, flottes, production en cours, journal, classement des joueurs) ; ouvert il montre une croix, replié un plus, la même icône tournant de 45° ; chaque encart retient son état dans le navigateur ; pendant le tutoriel, pas de bouton, pour que la flèche trouve toujours sa cible.

## Questions en suspens

- « je comprend pa a chaque reset ma planete de depart est different, je t'avais donner qqch de simple on incremente les planete avec un modulo, pkoi je vois pas toujours la 1.jpg ? » (06/12) : le modulo est bien là (texture = numéro de la planète modulo 165, plus 1), mais il porte sur le numéro de la planète dans tout l'univers. À chaque reset, les 16 systèmes de l'univers sont créés avant le tien, avec un nombre de planètes tiré au hasard ; ta planète de départ reçoit donc un numéro différent à chaque fois (et un reset solo lui en donne un nouveau, plus loin). Veux-tu que la planète de départ de chaque joueur ait toujours la texture 1.jpg (et les autres planètes gardent le modulo) ?

## Mis en pause

« les prompt planete tu met tout en pose arrete d'en parler » (06/12) : textures à régénérer plus tard, soit tout le reste de la section « à reformuler » de tools/prompts-images.md, plus les 14 prompts jamais intégrés (planete-110b, 173, 182, 184, 189, 191, 197, 212, 226, 232, 242, 251, 256, 268).
