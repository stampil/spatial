# SUIVI

## À faire

- « cré nouveua perso : sabotteur fait generer prompt, mais un assisin ne fait pas le sabottage ! » puis « go recommandé » (06/12). Retenu : un rôle Saboteur à l'académie ; les deux sabotages (bâtiment, bouclier planétaire) passent de l'assassin au saboteur, l'assassin ne garde que l'assassinat ; le tutoriel fait recruter un saboteur à l'étape du sabotage ; prompt `role-saboteur` donné, image à intégrer au « k ».

- « pkoi je vois renommer planete alors qu'il y a de la revolte, j'ai dit 100% acquise mere ! » (06/12), capture de Lambda 1 à 15 % de révolte, pendant le tutoriel. Cause : sur ma recommandation validée, les conditions de renommage sont levées pendant tout le tutoriel. Proposé, comme pour les durées : elles ne sont levées qu'à l'étape « Nommer », et seulement pour la planète que la mission fait renommer ; partout ailleurs, il faut une planète pleinement acquise et à 0 % de révolte.

- « si aucun joueur de l'empire n'est aller sur une planete rebel n'affiche aucune info, ils usurpe le camps "neutre" jusqu'a la découverte » (06/12), capture de la carte où Rho-3953 est vert. Aujourd'hui, un système découvert par exploration montre tout de suite le camp de ses planètes. Proposé :
  - pour un joueur de l'Empire, une planète rebelle se montre neutre (gris, « Neutre », aucune info) tant qu'aucun joueur de l'Empire n'y est allé : arrivée d'une flotte ou d'un vaisseau de reconnaissance, ce qui enregistre déjà une analyse de la planète ;
  - dès qu'un joueur de l'Empire y est allé, elle apparaît rebelle pour tous les joueurs de l'Empire ;
  - la couleur d'un système sur la carte se calcule sur ces camps apparents ; les joueurs rebelles voient toujours leurs planètes rebelles ;
  - partout où le camp d'une planète s'affiche (carte, système, fiche planète, listes, rapports), le camp apparent remplace le vrai.

## Questions en suspens

- « je comprend pa a chaque reset ma planete de depart est different, je t'avais donner qqch de simple on incremente les planete avec un modulo, pkoi je vois pas toujours la 1.jpg ? » (06/12) : le modulo est bien là (texture = numéro de la planète modulo 165, plus 1), mais il porte sur le numéro de la planète dans tout l'univers. À chaque reset, les 16 systèmes de l'univers sont créés avant le tien, avec un nombre de planètes tiré au hasard ; ta planète de départ reçoit donc un numéro différent à chaque fois (et un reset solo lui en donne un nouveau, plus loin). Veux-tu que la planète de départ de chaque joueur ait toujours la texture 1.jpg (et les autres planètes gardent le modulo) ?

## Mis en pause

« les prompt planete tu met tout en pose arrete d'en parler » (06/12) : textures à régénérer plus tard, soit tout le reste de la section « à reformuler » de tools/prompts-images.md, plus les 14 prompts jamais intégrés (planete-110b, 173, 182, 184, 189, 191, 197, 212, 226, 232, 242, 251, 256, 268).
