(function () {
    'use strict';

    const INTERVALLE_MS = 5000;
    const FONDU_MS = 300;
    const PART_ACTIONS_PEUPLE = 0.2;
    const CLASSE_CACHE = 'recit-diplomatie--cache';
    const VERBES = [
        'rencontre', 'reçoit', 'soudoie', 'flatte', 'rassure', 'courtise', 'convainc', 'amadoue', 'sonde',
        'invite à dîner', 'menace à demi-mot', 'écoute longuement', 'félicite', 'consulte discrètement',
        'séduit', 'ménage', 'accueille', 'corrompt', 'cajole', 'persuade', 'interroge', 'complimente',
    ];
    const INTERLOCUTEURS = [
        'un haut fonctionnaire', 'une délégation de mineurs', 'le conseil planétaire', 'les chefs de guilde',
        'un vieux gouverneur de province', 'les syndics des docks', 'une prêtresse du culte local',
        'les marchands du spatioport', 'un général à la retraite', 'la rédactrice de la gazette locale',
        'les anciens du village minier', 'un banquier influent', 'la capitaine de la milice',
        'les contrebandiers du quartier bas', 'un juge réputé incorruptible', 'les ingénieurs de la centrale',
        'une famille de notables', 'le chef des douanes', 'les fermiers des plaines', 'un poète très écouté',
        'la cheffe des syndicats agricoles', 'les pilotes du port orbital', 'un archiviste du palais',
        'les vétérans de la milice', 'une architecte de la capitale',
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
    let dernierePhrase = '';

    function auHasard(liste) {
        return liste[Math.floor(Math.random() * liste.length)];
    }

    function phrase(nom) {
        if (Math.random() < PART_ACTIONS_PEUPLE) {
            return nom + ' ' + auHasard(ACTIONS_PEUPLE) + '.';
        }
        return nom + ' ' + auHasard(VERBES) + ' ' + auHasard(INTERLOCUTEURS) + ' ' + auHasard(CIRCONSTANCES) + '.';
    }

    function nouvellePhrase(nom) {
        let texte = phrase(nom);
        while (texte === dernierePhrase) {
            texte = phrase(nom);
        }
        dernierePhrase = texte;
        return texte;
    }

    function raconter(avecFondu) {
        document.querySelectorAll('[data-recit-diplomatie]').forEach((recit) => {
            const texte = nouvellePhrase(recit.dataset.recitDiplomatie);
            if (!avecFondu) {
                recit.textContent = texte;
                return;
            }
            recit.classList.add(CLASSE_CACHE);
            window.setTimeout(() => {
                recit.textContent = texte;
                recit.classList.remove(CLASSE_CACHE);
            }, FONDU_MS);
        });
    }

    raconter(false);
    document.addEventListener('page-rafraichie', () => {
        raconter(false);
    });
    window.setInterval(() => {
        raconter(true);
    }, INTERVALLE_MS);
})();
