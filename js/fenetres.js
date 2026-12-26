// The windows of the planets and of the systems: their names open them in place on every page, two at a time,
// and what the player drags out of one of them leaves for the planet he drops it on.
window.Fenetres = (function () {
    'use strict';

    const NOMBRE_MAX = 2;
    const SELECTEUR_PAGE = 'main.md3-page';
    const SELECTEUR_LIEN = 'a[href^="?p=carte&"]';
    const SELECTEUR_NOM = '.lieu';
    // What covers the page keeps its plain links: a window would open behind it.
    const SELECTEUR_PAR_DESSUS = '#projection, #appel, dialog';
    const SELECTEUR_PAR_DESSUS_OUVERT = '.projection-ouverte, dialog[open]';
    const PARAMETRE_FLECHE = 'fleche';
    const PARAMETRE_ORDRE = 'ordre';
    const PARAMETRE_DESTINATION = 'destination';
    const PLANETE = 'planete';
    const SYSTEME = 'systeme';
    const ADRESSE_CONTENU = 'fenetre.php?';
    const ADRESSE_APERCU = 'ordre.php?';
    const ADRESSE_DEPART = '?p=deplacer';
    const CLASSE_DERRIERE = 'feuille--derriere';
    const CLASSE_OUVERTE = 'jeu--fenetre';
    const CLASSE_DEUX_OUVERTES = 'jeu--deux-fenetres';
    const EVENEMENT_CHANGEMENT = 'fenetres-changees';
    const EVENEMENT_ACTION_FAITE = 'action-faite';
    const EVENEMENT_ACTION_ECHOUEE = 'action-echouee';
    const EVENEMENT_CONTENU_AJOUTE = 'contenu-ajoute';
    const TOUCHE_ECHAP = 'Escape';
    const LIBELLE_FERMER = 'Fermer';
    const CROIX = '×';
    const NOM_DE_LA_LISTE = 'liste';
    // On a phone the windows cover the whole glass.
    const TELEPHONE = window.matchMedia('(max-width: 799px)');

    const conteneur = document.createElement('div');
    conteneur.className = 'feuilles';
    // The one the player used last comes last.
    const fenetres = [];

    // ---- Opening, closing

    function creer(cle) {
        const noeud = document.createElement('aside');
        noeud.className = 'feuille';
        noeud.tabIndex = -1;
        noeud.setAttribute('role', 'dialog');
        const tete = document.createElement('header');
        tete.className = 'feuille__tete';
        const nom = document.createElement('h2');
        nom.className = 'feuille__titre';
        const outils = document.createElement('div');
        outils.className = 'feuille__outils';
        outils.dataset.bloc = '';
        const bouton = document.createElement('button');
        bouton.type = 'button';
        bouton.className = 'feuille__fermer';
        bouton.setAttribute('aria-label', LIBELLE_FERMER);
        bouton.textContent = CROIX;
        tete.append(nom, outils, bouton);
        const corps = document.createElement('div');
        corps.className = 'feuille__corps';
        noeud.append(tete, corps);
        noeud.dataset.fenetre = cle;
        const fenetre = {cle: cle, planete: null, adresse: null, rubrique: null, noeud: noeud, titre: nom, outils: outils, corps: corps, contenu: null};
        bouton.addEventListener('click', () => fermer(fenetre));
        noeud.addEventListener('pointerdown', () => passerDevant(fenetre));
        return fenetre;
    }

    // A third window takes the place of the one its name was clicked in, or of the one left aside the longest.
    function installer(fenetre, origine) {
        if (fenetres.length === NOMBRE_MAX) {
            const remplacee = origine === undefined ? fenetres[0] : origine;
            fenetres.splice(fenetres.indexOf(remplacee), 1);
            remplacee.noeud.replaceWith(fenetre.noeud);
        } else {
            conteneur.append(fenetre.noeud);
        }
        fenetres.push(fenetre);
    }

    function passerDevant(fenetre) {
        if (!fenetres.includes(fenetre)) {
            return;
        }
        fenetres.splice(fenetres.indexOf(fenetre), 1);
        fenetres.push(fenetre);
        fenetres.forEach((autre) => {
            autre.noeud.classList.toggle(CLASSE_DERRIERE, autre !== fenetre);
        });
    }

    function annoncer() {
        document.body.classList.toggle(CLASSE_OUVERTE, fenetres.length > 0);
        document.body.classList.toggle(CLASSE_DEUX_OUVERTES, fenetres.length === NOMBRE_MAX);
        document.dispatchEvent(new Event(EVENEMENT_CHANGEMENT));
    }

    function obtenir(cle, origine) {
        let fenetre = fenetres.find((ouverte) => ouverte.cle === cle);
        if (fenetre === undefined) {
            fenetre = creer(cle);
            installer(fenetre, origine);
        }
        passerDevant(fenetre);
        annoncer();
        fenetre.noeud.focus({preventScroll: true});
        return fenetre;
    }

    function ouvrirLieu(genre, id, rubrique, origine) {
        const fenetre = obtenir(genre + '-' + id, origine);
        fenetre.adresse = ADRESSE_CONTENU + genre + '=' + id;
        fenetre.rubrique = rubrique;
        if (genre === PLANETE) {
            fenetre.planete = id;
        }
        remplir(fenetre);
    }

    function ouvrirPlanete(id, rubrique) {
        ouvrirLieu(PLANETE, id, rubrique);
    }

    function nommer(fenetre, nom, titre) {
        fenetre.titre.innerHTML = titre;
        fenetre.noeud.setAttribute('aria-label', nom);
    }

    // A list that the page itself keeps up to date.
    function ouvrirListe(cle, titre, lignes) {
        const fenetre = obtenir(cle);
        nommer(fenetre, titre, titre);
        const liste = document.createElement('div');
        liste.dataset.pages = NOM_DE_LA_LISTE;
        liste.append(...lignes);
        fenetre.corps.replaceChildren(liste);
        window.Pages.rafraichir();
    }

    function fermer(fenetre) {
        fenetres.splice(fenetres.indexOf(fenetre), 1);
        fenetre.noeud.remove();
        if (fenetres.length > 0) {
            passerDevant(fenetres[fenetres.length - 1]);
        }
        annoncer();
    }

    function fermerTout() {
        if (fenetres.length === 0) {
            return;
        }
        fenetres.splice(0).forEach((fenetre) => fenetre.noeud.remove());
        annoncer();
    }

    function planetesOuvertes() {
        return fenetres.filter((fenetre) => fenetre.planete !== null).map((fenetre) => fenetre.planete);
    }

    // The width they take at the right of the page.
    function largeurPrise() {
        if (fenetres.length === 0 || TELEPHONE.matches) {
            return 0;
        }
        return window.innerWidth - Math.min(...fenetres.map((fenetre) => fenetre.noeud.getBoundingClientRect().left));
    }

    // ---- What they hold, drawn by the server

    async function remplir(fenetre) {
        try {
            const reponse = await window.Requete.lire(fenetre.adresse);
            const contenu = await reponse.json();
            if (fenetres.includes(fenetre)) {
                montrer(fenetre, contenu);
            }
        } catch (erreur) {
            window.Requete.signalerUnePanne();
            if (fenetres.includes(fenetre)) {
                fermer(fenetre);
            }
        }
    }

    function montrer(fenetre, contenu) {
        nommer(fenetre, contenu.nom, contenu.titre);
        // From now on it shows a planet, where a unit can be dropped.
        if (fenetre.planete !== null) {
            fenetre.noeud.dataset.planete = fenetre.planete;
            fenetre.noeud.dataset.nom = contenu.nom;
        }
        // The same content: nothing moves under the pointer.
        const recu = contenu.outils + contenu.html;
        if (fenetre.contenu !== recu) {
            fenetre.outils.innerHTML = contenu.outils;
            fenetre.corps.innerHTML = contenu.html;
            fenetre.contenu = recu;
            document.dispatchEvent(new Event(EVENEMENT_CONTENU_AJOUTE));
        }
        ouvrirLaRubrique(fenetre);
    }

    // Once opened, what the player opens in it by himself stays, whatever is refreshed.
    function ouvrirLaRubrique(fenetre) {
        const cherchee = fenetre.rubrique;
        fenetre.rubrique = null;
        const noeud = cherchee === null ? null : fenetre.corps.querySelector('#' + CSS.escape(cherchee));
        const rubrique = window.Rubriques.contenant(noeud);
        if (rubrique !== null) {
            window.Rubriques.montrer(rubrique);
        }
    }

    // A refresh replaces the page around the windows.
    function rafraichir() {
        const page = document.querySelector(SELECTEUR_PAGE);
        if (conteneur.parentElement !== page) {
            page.append(conteneur);
            // Out of the document for a moment, each part lost its page.
            window.Pages.rafraichir();
        }
        fenetres.filter((fenetre) => fenetre.adresse !== null).forEach(remplir);
    }

    // ---- The names of the places, wherever they are written

    function suivreLeLien(evenement) {
        const lien = evenement.target.closest(SELECTEUR_LIEN);
        const autreOnglet = evenement.ctrlKey || evenement.metaKey || evenement.shiftKey;
        if (lien === null || autreOnglet || evenement.defaultPrevented || lien.closest(SELECTEUR_PAR_DESSUS) !== null) {
            return;
        }
        const parametres = new URLSearchParams(lien.search);
        if (parametres.has(PARAMETRE_FLECHE) || parametres.has(PARAMETRE_ORDRE)) {
            return;
        }
        const origine = fenetres.find((fenetre) => fenetre.noeud.contains(lien));
        if (parametres.has(PLANETE)) {
            evenement.preventDefault();
            ouvrirLieu(PLANETE, Number(parametres.get(PLANETE)), parametres.get('rubrique'), origine);
        } else if (parametres.has(SYSTEME) && lien.matches(SELECTEUR_NOM)) {
            evenement.preventDefault();
            ouvrirLieu(SYSTEME, Number(parametres.get(SYSTEME)), null, origine);
        }
    }

    // ---- A unit dragged from its planet to another one leaves at once

    // A pile leaves with the number that its slider shows.
    function ordreDe(poignee) {
        const ordre = new URLSearchParams(poignee.dataset.ordre);
        const formulaire = poignee.closest('form');
        const nombre = formulaire === null ? null : new FormData(formulaire).get('nombre');
        if (nombre !== null) {
            ordre.set('nombre', nombre);
        }
        return ordre;
    }

    async function annoncerLeTrajet(poignee, cible, dire) {
        const ordre = ordreDe(poignee);
        ordre.set(PARAMETRE_DESTINATION, cible.dataset.planete);
        dire(cible.dataset.nom, false);
        try {
            const reponse = await window.Requete.lire(ADRESSE_APERCU + ordre);
            const trajet = await reponse.json();
            if (trajet.refus) {
                dire(trajet.refus, true);
            } else {
                dire(cible.dataset.nom + ' · ' + window.Duree.formater(trajet.secondes), false);
            }
        } catch (erreur) {
            window.Requete.signalerUnePanne();
        }
    }

    async function envoyer(poignee, cible) {
        if (cible === null) {
            return;
        }
        const corps = ordreDe(poignee);
        corps.set('csrf_token', document.querySelector(SELECTEUR_PAGE).dataset.jeton);
        corps.set(PARAMETRE_DESTINATION, cible.dataset.planete);
        try {
            await window.Requete.envoyer(ADRESSE_DEPART, corps);
        } catch (erreur) {
            window.Requete.signalerUnePanne();
            document.dispatchEvent(new CustomEvent(EVENEMENT_ACTION_ECHOUEE, {detail: erreur.message}));
            return;
        }
        document.dispatchEvent(new Event(EVENEMENT_ACTION_FAITE));
    }

    window.Glisser.confier({selecteur: '[data-ordre]', libre: () => true, survoler: annoncerLeTrajet, poser: envoyer});
    document.addEventListener('click', suivreLeLien);
    // Escape closes one thing at a time: a window before what the page would close.
    document.addEventListener('keydown', (evenement) => {
        if (evenement.key === TOUCHE_ECHAP && fenetres.length > 0 && document.querySelector(SELECTEUR_PAR_DESSUS_OUVERT) === null) {
            evenement.stopImmediatePropagation();
            fermer(fenetres[fenetres.length - 1]);
        }
    });
    document.addEventListener('page-rafraichie', rafraichir);
    document.querySelector(SELECTEUR_PAGE).append(conteneur);

    return {
        ouvrirPlanete: ouvrirPlanete,
        ouvrirListe: ouvrirListe,
        fermerTout: fermerTout,
        planetesOuvertes: planetesOuvertes,
        largeurPrise: largeurPrise
    };
})();
