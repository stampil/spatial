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

## Questions en suspens

- « 100 % acquise » : je comprends « pas occupée ». Dans le code, une planète prise par la force reste « occupée » (tenue par des troupes, production ralentie) pour toujours ; seule une planète obtenue par diplomatie ne l'est pas. Avec cette lecture, une planète conquise par la force ne pourrait jamais être renommée. Est-ce voulu, ou « 100 % acquise » veut dire autre chose ?
- Tutoriel : l'étape « Nommer » fait renommer une planète tout juste conquise par la force, donc occupée et pas forcément à 0 % de révolte. Recommandé : lever les conditions d'acquisition et de révolte pendant le tutoriel (le filtre d'insultes reste actif).
- Nom de joueur à l'inscription : il est vu de tous aussi. Recommandé : lui appliquer le même filtre.

## Mis en pause

« les prompt planete tu met tout en pose arrete d'en parler » (06/12) : textures à régénérer plus tard, soit tout le reste de la section « à reformuler » de tools/prompts-images.md, plus les 14 prompts jamais intégrés (planete-110b, 173, 182, 184, 189, 191, 197, 212, 226, 232, 242, 251, 256, 268).
