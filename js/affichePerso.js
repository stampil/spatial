(function () {
    'use strict';

    // The outcome is drawn at launch: a success tells few setbacks, a failure mostly setbacks.
    const PARTS_REUSSITE = {peuple: 0.2, revers: 0.1};
    const PARTS_ECHEC = {peuple: 0.1, revers: 0.6};
    const PART_REVERS_MISSION_REUSSIE = 0.1;
    const PART_REVERS_MISSION_RATEE = 0.6;
    const ATTRIBUT_REUSSITE = 'data-recit-reussi';
    const PART_REVERS_PEUPLE = 0.3;
    const SINGULIER = 0;
    const PLURIEL = 1;
    const VOYELLES = 'aeiouyàâäéèêëîïôöùûüAEIOUYÀÂÄÉÈÊËÎÏÔÖÙÛÜ';
    const VERBES = [
        'rencontre', 'reçoit', 'soudoie', 'flatte', 'rassure', 'courtise', 'convainc', 'amadoue', 'sonde',
        'invite à dîner', 'menace à demi-mot', 'écoute longuement', 'félicite', 'consulte discrètement',
        'séduit', 'ménage', 'accueille', 'corrompt', 'cajole', 'persuade', 'interroge', 'complimente',
    ];
    const INTERLOCUTEURS = [
        {texte: 'un haut fonctionnaire', pluriel: false},
        {texte: 'une délégation de mineurs', pluriel: false},
        {texte: 'le conseil planétaire', pluriel: false},
        {texte: 'les chefs de guilde', pluriel: true},
        {texte: 'un vieux gouverneur de province', pluriel: false},
        {texte: 'les syndics des docks', pluriel: true},
        {texte: 'une prêtresse du culte local', pluriel: false},
        {texte: 'les marchands du spatioport', pluriel: true},
        {texte: 'un général à la retraite', pluriel: false},
        {texte: 'la rédactrice de la gazette locale', pluriel: false},
        {texte: 'les anciens du village minier', pluriel: true},
        {texte: 'un banquier influent', pluriel: false},
        {texte: 'la capitaine de la milice', pluriel: false},
        {texte: 'les contrebandiers du quartier bas', pluriel: true},
        {texte: 'un juge réputé incorruptible', pluriel: false},
        {texte: 'les ingénieurs de la centrale', pluriel: true},
        {texte: 'une famille de notables', pluriel: false},
        {texte: 'le chef des douanes', pluriel: false},
        {texte: 'les fermiers des plaines', pluriel: true},
        {texte: 'un poète très écouté', pluriel: false},
        {texte: 'la cheffe des syndicats agricoles', pluriel: false},
        {texte: 'les pilotes du port orbital', pluriel: true},
        {texte: 'un archiviste du palais', pluriel: false},
        {texte: 'les vétérans de la milice', pluriel: true},
        {texte: 'une architecte de la capitale', pluriel: false},
    ];
    const CIRCONSTANCES = [
        'dans les salons du palais', 'à l\'abri des regards', 'au marché central', 'devant la foule',
        'au cours d\'un banquet', 'dans un bar du spatioport', 'lors d\'une audience privée',
        'sous l\'œil des caméras', 'sur les quais du port orbital', 'dans une serre du jardin botanique',
        'au bord du lac de la capitale', 'pendant une partie de cartes', 'dans un wagon du train de nuit',
        'au sommet de la tour des communications', 'lors d\'une réception officielle',
        'dans les coulisses du théâtre', 'autour d\'un feu de camp', 'en marge d\'une cérémonie',
        'dans une cantine ouvrière', 'au fond d\'une mine désaffectée',
    ];
    const ACTIONS_PEUPLE = [
        'offre du pain au peuple', 'distribue des rations dans les quartiers pauvres',
        'fait un discours sur la place centrale', 'serre des mains au marché', 'inaugure un dispensaire',
        'promet de baisser les taxes portuaires', 'finance la réparation de l\'aqueduc',
        'fait livrer des vivres aux mineurs', 'visite une école et écoute les enfants',
        'fait réparer les lampadaires du vieux quartier', 'paie une tournée générale au spatioport',
        'organise un concert gratuit', 'fait distribuer des couvertures avant l\'hiver',
        'promet des routes commerciales sûres', 'écoute les doléances des habitants',
        'goûte la cuisine locale devant la foule', 'fait pavoiser la ville aux couleurs du camp',
        'assiste à un match de la ligue locale', 'fait rouvrir le marché de nuit', 'plante un arbre devant la mairie',
    ];
    const REVERS = [
        ['refuse de recevoir {nom}', 'refusent de recevoir {nom}'],
        ['fait attendre {nom} des heures', 'font attendre {nom} des heures'],
        ['claque la porte au nez {de_nom}', 'claquent la porte au nez {de_nom}'],
        ['se moque ouvertement {de_nom}', 'se moquent ouvertement {de_nom}'],
        ['rejette les offres {de_nom}', 'rejettent les offres {de_nom}'],
        ['accuse {nom} de corruption', 'accusent {nom} de corruption'],
        ['réclame toujours plus à {nom}', 'réclament toujours plus à {nom}'],
        ['ignore les promesses {de_nom}', 'ignorent les promesses {de_nom}'],
        ['renvoie {nom} sans un mot', 'renvoient {nom} sans un mot'],
        ['fait fouiller {nom} par la garde', 'font fouiller {nom} par la garde'],
        ['soupçonne {nom} de travailler pour l\'ennemi', 'soupçonnent {nom} de travailler pour l\'ennemi'],
        ['rit au nez {de_nom}', 'rient au nez {de_nom}'],
        ['coupe court à l\'entretien avec {nom}', 'coupent court à l\'entretien avec {nom}'],
        ['menace de dénoncer {nom}', 'menacent de dénoncer {nom}'],
        ['oublie le rendez-vous avec {nom}', 'oublient le rendez-vous avec {nom}'],
    ];
    const REVERS_PEUPLE = [
        'La foule siffle {nom}.', 'Des œufs pourris volent vers {nom} au marché.',
        'Une émeute éclate pendant le discours {de_nom}.', 'Les tracts {de_nom} finissent dans le caniveau.',
        'Personne ne vient au rassemblement organisé par {nom}.',
        'Un journaliste ridiculise {nom} à la une de la gazette.', 'Les dockers se mettent en grève contre {nom}.',
        'Un vieux mineur crache aux pieds {de_nom}.', 'Les enfants imitent {nom} en se moquant.',
        'Une banderole hostile à {nom} pend sur la façade du palais.',
    ];
    const auHasard = window.Recit.auHasard;

    function majuscule(texte) {
        return texte.charAt(0).toUpperCase() + texte.slice(1);
    }

    function deNom(nom) {
        if (VOYELLES.includes(nom.charAt(0))) {
            return 'd\'' + nom;
        }
        return 'de ' + nom;
    }

    function remplir(modele, nom) {
        return modele.replace('{de_nom}', () => deNom(nom)).replace('{nom}', () => nom);
    }

    function demarche(nom) {
        return nom + ' ' + auHasard(VERBES) + ' ' + auHasard(INTERLOCUTEURS).texte + ' ' + auHasard(CIRCONSTANCES) + '.';
    }

    function revers(nom) {
        if (Math.random() < PART_REVERS_PEUPLE) {
            return remplir(auHasard(REVERS_PEUPLE), nom);
        }
        const interlocuteur = auHasard(INTERLOCUTEURS);
        const formes = auHasard(REVERS);
        const forme = interlocuteur.pluriel ? formes[PLURIEL] : formes[SINGULIER];
        return majuscule(interlocuteur.texte) + ' ' + remplir(forme, nom) + ' ' + auHasard(CIRCONSTANCES) + '.';
    }

    function phrase(nom, reussie) {
        const parts = reussie ? PARTS_REUSSITE : PARTS_ECHEC;
        const tirage = Math.random();
        if (tirage < parts.peuple) {
            return {texte: nom + ' ' + auHasard(ACTIONS_PEUPLE) + '.', revers: false};
        }
        if (tirage < parts.peuple + parts.revers) {
            return {texte: revers(nom), revers: true};
        }
        return {texte: demarche(nom), revers: false};
    }

    const DEMARCHES_MISSION = {
        assassinat: [
            'repère les habitudes de sa cible', 'soudoie un garde du palais', 'se fait passer pour un livreur',
            'étudie les plans des égouts', 'loue une chambre face à la résidence', 'graisse la patte d\'un domestique',
            'attend dans l\'ombre d\'une ruelle', 'affûte sa lame', 'suit l\'escorte à bonne distance',
            'repère une faille dans la ronde des gardes', 'prépare un poison à effet lent', 'se glisse dans la foule',
            'vole un uniforme de la garde', 'mémorise les visages de l\'escorte',
        ],
        sabotage: [
            'repère les conduites d\'énergie', 'se fait embaucher comme technicien', 'vole un badge d\'accès',
            'pose une charge sur un pylône', 'trafique les relais de puissance', 'coupe une alimentation de secours',
            'étudie les plans de la centrale', 'corrompt un ingénieur', 'cache des explosifs dans une caisse d\'outils',
            'règle la minuterie de la charge', 'desserre les boulons d\'un générateur', 'brouille les capteurs de sécurité',
            'remplace un fusible par une pièce piégée', 'repère les horaires de maintenance',
        ],
        traque: [
            'suit une piste fraîche', 'interroge un indicateur', 'consulte le registre du spatioport',
            'achète une adresse à un receleur', 'pose un traceur sur une navette', 'montre un portrait aux barmen',
            'relève des empreintes', 'recoupe des témoignages', 'guette la sortie d\'une cantina',
            'fouille une planque abandonnée', 'prépare ses entraves', 'resserre le filet', 'charge son paralyseur',
            'remonte la trace d\'un paiement',
        ],
        corruption: [
            'glisse une enveloppe à un douanier', 'invite un ministre à une partie de cartes truquée', 'rachète les dettes d\'un juge',
            'promet une villa à un colonel', 'fait chanter un comptable', 'offre des bijoux à une conseillère',
            'recrute les gros bras du port', 'falsifie un registre de cargaisons', 'compromet un officier de la garde',
            'ouvre un compte au nom d\'un notable', 'fait disparaître un dossier gênant', 'loue un entrepôt sans poser de questions',
        ],
        enquete: [
            'interroge un douanier trop bien habillé', 'épluche les comptes du palais', 'fait perquisitionner un entrepôt',
            'protège un témoin', 'remplace le chef de la garde', 'suit une mallette de crédits', 'fait arrêter un intermédiaire',
            'rallume les caméras du port', 'promet l\'amnistie à un comptable', 'démasque une société écran',
        ],
        infiltration: [
            'photographie une salle de contrôle', 'copie un registre codé', 'compte les patrouilles', 'se glisse par un conduit',
            'emprunte le badge d\'un lieutenant', 'relève la position des batteries', 'écoute aux portes de l\'état-major',
            'se mêle aux dockers', 'dessine le plan des hangars', 'intercepte une transmission', 'fouille un bureau vide',
            'note les numéros de coque des vaisseaux', 'désactive une caméra', 'mémorise les codes du jour',
        ],
        sauvetage: [
            'repère la cellule du prisonnier', 'étudie les rondes des geôliers', 'vole un uniforme de gardien', 'crochète une grille',
            'fait passer un message au prisonnier', 'trafique le verrou du bloc de détention', 'neutralise une sentinelle',
            'prépare un glisseur pour la fuite', 'soudoie le cuisinier de la prison', 'coupe l\'alarme du mirador',
            'creuse sous le mur d\'enceinte', 'falsifie un ordre de transfert',
        ],
        soulevement: [
            'harangue une foule', 'distribue des tracts', 'réunit les mécontents dans une cave', 'peint des slogans sur le palais',
            'pousse les dockers à la grève', 'fait circuler une rumeur', 'pirate la radio locale', 'arme un groupe d\'étudiants',
            'dresse une barricade', 'fait chanter l\'hymne interdit', 'recueille les plaintes des fermiers', 'rallie un sergent de la milice',
        ],
        diversion: [
            'déclenche une fausse alarme', 'provoque une bagarre dans une cantina', 'met le feu à un tas de caisses',
            'se fait poursuivre par une patrouille', 'joue les touristes égarés', 'bloque un carrefour avec un cargo en panne',
            'appelle la garde pour un vol imaginaire', 'lâche un troupeau dans l\'avenue', 'discute les papiers d\'un douanier',
            'fait sauter un transformateur vide', 'demande son chemin à chaque sentinelle',
        ],
    };
    const LIEUX_MISSION = [
        'dans les bas quartiers', 'près du palais', 'sous une pluie acide', 'à la tombée de la nuit', 'dans les égouts',
        'au marché couvert', 'sur les toits', 'au spatioport', 'dans un entrepôt désert', 'derrière la centrale',
        'au milieu d\'une foule en fête', 'pendant le changement de garde',
    ];
    const REVERS_MISSION = {
        assassinat: [
            'Une patrouille contrôle les papiers {de_nom}.', 'Un garde remarque {nom} et donne l\'alerte.',
            'La cible change d\'itinéraire au dernier moment.', 'Un informateur vend {nom} à la milice.',
            'L\'escorte est doublée cette nuit.', 'Un chien flaire {nom} dans la ruelle.', 'La milice boucle le quartier.',
            'Un complice {de_nom} prend peur et disparaît.', 'La cible annule toutes ses sorties.',
        ],
        sabotage: [
            'Une ronde de sécurité oblige {nom} à décrocher.', 'Un capteur de mouvement repère {nom}.',
            'Le badge {de_nom} est désactivé.', 'Les plans {de_nom} se révèlent faux.',
            'Une équipe de maintenance arrive plus tôt que prévu.', 'Un chien de garde flaire {nom}.',
            'La charge {de_nom} prend l\'humidité.', 'Les accès sont verrouillés pour la nuit.',
            'Un ingénieur soupçonne {nom} et prévient la sécurité.',
        ],
        traque: [
            'La piste {de_nom} se refroidit.', 'Un indicateur ment à {nom}.', 'La cible change de planque.',
            'Un concurrent vise la même prime que {nom}.', 'La milice demande sa licence à {nom}.',
            'Un faux signalement envoie {nom} à l\'autre bout de la ville.', 'La cible brouille ses traces.',
        ],
        corruption: [
            'Un juge refuse l\'enveloppe {de_nom}.', 'Un journaliste photographie {nom} au mauvais moment.',
            'Le ministre exige le double à {nom}.', 'Un rival surenchérit sur l\'offre {de_nom}.',
            'La garde fouille la chambre {de_nom}.', 'Un complice {de_nom} parle trop au comptoir.',
            'Le comptable prend la fuite avec l\'argent {de_nom}.',
        ],
        enquete: [
            'Un témoin change de version devant {nom}.', 'Des archives brûlent avant l\'arrivée {de_nom}.',
            'Un garde prévient les corrompus du passage {de_nom}.', 'Une fausse piste fait perdre du temps à {nom}.',
        ],
        infiltration: [
            'Une sentinelle réclame le mot de passe à {nom}.', 'Les codes {de_nom} ont été changés ce matin.', 'Un projecteur balaie la cachette {de_nom}.',
            'Un droïde de garde scanne {nom}.', 'Le registre visé est vide.', 'Des bottes approchent, {nom} retient son souffle.',
            'Un officier s\'étonne de croiser {nom} ici.',
        ],
        sauvetage: [
            'Le prisonnier a changé de cellule.', 'La relève surprend {nom} dans le couloir.', 'La serrure résiste à {nom}.',
            'Un détenu crie en voyant {nom}.', 'L\'uniforme {de_nom} ne trompe personne.', 'La porte du bloc se referme devant {nom}.',
        ],
        soulevement: [
            'La foule se disperse avant l\'arrivée {de_nom}.', 'La milice arrache les tracts {de_nom}.', 'Un mouchard donne le nom {de_nom}.',
            'La radio coupe la parole à {nom}.', 'Les dockers reprennent le travail malgré {nom}.', 'Une patrouille renverse la barricade {de_nom}.',
        ],
        diversion: [
            'La garde ignore les cris {de_nom}.', 'Un sergent flaire le manège {de_nom}.', 'La fausse alarme {de_nom} est coupée aussitôt.',
            'Une patrouille cerne {nom}.', 'Le glisseur {de_nom} refuse de démarrer.',
        ],
    };

    function reussie(recit) {
        return recit.hasAttribute(ATTRIBUT_REUSSITE);
    }

    function phraseMission(recit) {
        const nature = recit.dataset.recitMission;
        const nom = recit.dataset.recitNom;
        const partRevers = reussie(recit) ? PART_REVERS_MISSION_REUSSIE : PART_REVERS_MISSION_RATEE;
        if (Math.random() < partRevers) {
            return {texte: remplir(auHasard(REVERS_MISSION[nature]), nom), revers: true};
        }
        const etape = auHasard(DEMARCHES_MISSION[nature]) + ' ' + auHasard(LIEUX_MISSION);
        return {texte: nom + ' ' + etape + '.', revers: false};
    }

    function phraseDiplomatie(recit) {
        return phrase(recit.dataset.recitDiplomatie, reussie(recit));
    }

    window.Recit.demarrer('[data-recit-mission]', phraseMission, reussie);
    window.Recit.demarrer('[data-recit-diplomatie]', phraseDiplomatie, reussie);
})();
