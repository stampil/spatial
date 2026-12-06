# SUIVI

## À faire

- « il faut des phrase relatif a des echec de diplomatie aussi.  par ex qu'une delegation refuse de voir nom du joueur ec » (06/12). Proposé, dans le générateur déjà en ligne :
  - des revers, environ une phrase sur cinq : l'interlocuteur devient le sujet, par exemple « Une délégation de mineurs refuse de recevoir Vexa au marché central. », « Les chefs de guilde font attendre Vexa des heures dans les salons du palais. », « Le conseil planétaire rejette les offres de Vexa lors d'une audience privée. » ;
  - chaque interlocuteur est marqué singulier ou pluriel, et chaque revers a ses deux formes (« refuse » / « refusent »), pour que l'accord soit toujours juste ; une quinzaine de revers (refuse de recevoir, fait attendre des heures, claque la porte au nez de, se moque ouvertement de, rejette les offres de, accuse de corruption, exige toujours plus de…) ;
  - des revers face au peuple : « La foule siffle Vexa. », « Des œufs pourris volent vers Vexa au marché. »… ;
  - ce ne sont que des phrases d'ambiance : le résultat réel de la diplomatie reste celui du serveur ;
  - répartition : 3 phrases sur 5 de démarches, 1 pour le peuple, 1 de revers.

- « fait un filtre de reconnaissnce d'insulte en anglais et francais et empeche les renommage d'etre grossier, ou tendancieux. a partir d'une planete 100% acquise 0 revolte et un gouverneur en place, on peut renommer la planete visible pour tout les joueur » (06/12). Proposé :
  - filtre : une classe `Moderation` avec des listes de mots français et anglais (insultes, sexuel, haine et racisme, nazisme et terrorisme). Le nom est d'abord normalisé : minuscules, accents retirés, chiffres et symboles ramenés aux lettres (0→o, 1→i, 3→e, 4→a, 5→s, @→a, $→s), lettres répétées réduites, séparateurs ignorés (« c.o.n », « c o n »). Les mots courts ne sont bloqués qu'en mot entier, pour ne pas refuser « Conseil » ou « Scunthorpe » ; les mots longs et sans ambiguïté sont bloqués même collés à d'autres lettres ;
  - appliqué à tous les renommages : planète, flotte, vaisseau ; message « Ce nom n'est pas accepté. » ;
  - planète : le renommage, visible de tous, n'est possible que si le joueur gouverne la planète, qu'elle est à 0 % de révolte, qu'elle est « 100 % acquise » (voir question) et qu'un de ses persos est sur place (règle actuelle conservée) ; le bouton Renommer n'apparaît que dans ce cas, avec une info-bulle qui dit ce qui manque sinon.

- « dans la page camps  affiche le nb de joueur dans chaque camps et le top 5 des joueurs de ces camps avec leur pastille de joueur » (06/12), avec une capture de la carte d'un perso (portrait rond, nom, pastilles). Proposé, sur chaque fiche de camp jouable (Empire, Rébellion) :
  - « N joueurs » sous l'avantage du camp ;
  - le top 5 de ses joueurs, dans l'ordre du Classement (planètes gouvernées, puis force de flotte), chacun en carte comme sur la capture : portrait rond du perso principal du joueur, nom du joueur (lien vers sa fiche), pastilles « 1er », « 2e »… et « 3 planètes », puis « Flotte 120 » en dessous ;
  - les Pirates, pilotés par l'IA, n'ont pas de joueurs : rien de plus sur leur fiche.

- « faut arreter avec les imagee fit content, sa gere mal le rendu final » (06/12), capture de la page Persos sur grand écran : le bandeau de page fait 140 px de haut sur toute la largeur et remplit le cadre en recadrant l'image (`background-size: cover`). Sur 1 900 px de large, il ne reste qu'une fine bande du milieu de l'image, agrandie et floue. Même principe pour les bannières des fiches de camp (120 px de haut), le fond de l'accueil et les images de la frise (16:7, recadrées pour la parallaxe). Proposé, pour toutes les illustrations : affichées entières, à leur format 16:9, jamais recadrées ni étirées ;
  - bandeau de page : image entière, centrée, de 360 px de haut au plus (640 px de large) sur grand écran, et sur toute la largeur sur téléphone ;
  - bannière des fiches de camp : image entière sur la largeur de la fiche ;
  - frise : images entières en 16:9 ; le léger défilement de l'image dans son cadre disparaît, puisqu'il n'y a plus rien à recadrer ;
  - fond de l'accueil : image entière derrière le titre, le cadre prenant la hauteur de l'image.

- « réparer la défense... y a pas de défense ! t con ou quoi ? » (06/12), capture d'une planète à 0 bouclier planétaire et 0 canon orbital qui propose « 24 points · 120 cr ». Cause : le maximum de défense d'une planète compte une défense de base liée à ses emplacements (2 points de bouclier et 1 de canon par emplacement, soit 16 + 8 pour 8 emplacements), en plus des structures. Cette base sert aux planètes neutres et à celles de l'IA ; une planète conquise repart à 0 et la réparation propose de la remonter jusqu'à cette base. Proposé : pour une planète gouvernée par un joueur, la défense maximale ne vient que de ses structures (boucliers planétaires, canons orbitaux). Sans structure, la jauge affiche 0 / 0 et le bouton Réparer n'apparaît pas. Les planètes neutres et de l'IA gardent leur défense de base.

## Questions en suspens

- « je comprend pa a chaque reset ma planete de depart est different, je t'avais donner qqch de simple on incremente les planete avec un modulo, pkoi je vois pas toujours la 1.jpg ? » (06/12) : le modulo est bien là (texture = numéro de la planète modulo 165, plus 1), mais il porte sur le numéro de la planète dans tout l'univers. À chaque reset, les 16 systèmes de l'univers sont créés avant le tien, avec un nombre de planètes tiré au hasard ; ta planète de départ reçoit donc un numéro différent à chaque fois (et un reset solo lui en donne un nouveau, plus loin). Veux-tu que la planète de départ de chaque joueur ait toujours la texture 1.jpg (et les autres planètes gardent le modulo) ?
- « non une planete prise par la force a un malus en diplomatie, mais arrivé a 0% de revolte c'est considéré comme 100% acqkuise et on peut retirer ses troupes » (06/12). Aujourd'hui dans le code, une planète prise par la force démarre à 50 % de révolte et reste « occupée » pour toujours : production 20 % plus lente, et elle redevient neutre dès que la garnison part. Le seul malus est sur la production, il n'y en a aucun en diplomatie. Proposé :
  - dès que la révolte d'une planète occupée tombe à 0 % (apaisements du diplomate), elle devient pleinement acquise : fin du malus de production, et les troupes peuvent partir sans qu'elle redevienne neutre ; message « X est désormais pleinement acquise : vos troupes peuvent la quitter. » ;
  - c'est ce même état (pas occupée, 0 % de révolte, gouvernée par le joueur, avec un de ses persos sur place) qui permet de la renommer ;
  - le texte du tutoriel sur la garnison est mis à jour en conséquence.
  Question : faut-il en plus un malus de diplomatie sur une planète occupée (par exemple apaisement moins efficace), et de combien ? Recommandé : non, le malus de production suffit.
- Tutoriel : l'étape « Nommer » fait renommer une planète tout juste conquise par la force, donc occupée et pas forcément à 0 % de révolte. Recommandé : lever les conditions d'acquisition et de révolte pendant le tutoriel (le filtre d'insultes reste actif).
- Nom de joueur à l'inscription : il est vu de tous aussi. Recommandé : lui appliquer le même filtre.

## Mis en pause

« les prompt planete tu met tout en pose arrete d'en parler » (06/12) : textures à régénérer plus tard, soit tout le reste de la section « à reformuler » de tools/prompts-images.md, plus les 14 prompts jamais intégrés (planete-110b, 173, 182, 184, 189, 191, 197, 212, 226, 232, 242, 251, 256, 268).
