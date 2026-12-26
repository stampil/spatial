(function () {
    'use strict';

    const MARGE_ECRAN = 96;
    const HAUTEUR_TITRE = 60;
    const DEFILEMENT_FLUIDE = 'smooth';
    const DEFILEMENT_IMMEDIAT = 'instant';
    const RESTAURATION_MANUELLE = 'manual';
    // Some embedded browsers drop long smooth scrolls: past this delay the page jumps to the target.
    const DELAI_DEFILEMENT_FLUIDE = 1000;
    const SELECTEUR_PAGE = 'main.md3-page';
    // A new order comes with its arrow; once the player acts, it only comes back if he then does nothing.
    const DELAI_INACTIVITE = 5000;
    const SELECTEUR_GUIDE = '.guide';
    const SELECTEUR_TEXTE = '.guide__texte';
    const SELECTEUR_BOUTONS_DU_GUIDE = '.guide button';
    const CLASSE_OFFICIER = 'jeu--officier';
    const CLE_CONSIGNE_ENTENDUE = 'tutoConsigneEntendue';
    const SELECTEUR_CONSOLE = '.rail';
    // Over a key of the console, the point of the arrow goes into the key: higher, it would hide the words of the officer.
    const ENTREE_DANS_LA_TOUCHE = 20;
    const APPUI_SOURIS = 'mousedown';
    const DEFILEMENTS_DU_JOUEUR = ['wheel', 'touchmove'];
    const GESTES_DU_JOUEUR = [...DEFILEMENTS_DU_JOUEUR, 'keydown', APPUI_SOURIS];
    const ACTIONS_DU_JOUEUR = ['keydown', APPUI_SOURIS, 'input'];
    // The officer leaves once the click is over: earlier, the page would move under the finger.
    const DEPARTS_DE_L_OFFICIER = [...DEFILEMENTS_DU_JOUEUR, 'keydown', 'click', 'input'];
    const SELECTEUR_RAPPORT = '.rapport';
    const SELECTEUR_PROJECTION = '#projection';
    const SELECTEUR_APPEL = '#appel';
    // While a report, a notice or a call to battle is open, the next step waits behind it.
    const SELECTEUR_BOUTONS_FENETRE = '.rapport__fermer, .appel__prendre';
    const CLASSE_FLECHE = 'tuto-fleche';
    const CLASSE_FLECHE_VERS_LE_HAUT = 'tuto-fleche--vers-le-haut';
    const CLASSE_FLECHE_SUR_RAPPORT = 'tuto-fleche--sur-rapport';
    const CLASSE_FLECHE_SUR_CONSOLE = 'tuto-fleche--sur-console';
    const SELECTEUR_FENETRE_OUVERTE = 'dialog[open]';
    const SELECTEUR_FORMULAIRES_ACTION = 'main.md3-page form[method="POST"]:not([data-navigation])';
    const SELECTEUR_LIENS_ORDRE = 'main.md3-page a[href*="ordre="]';
    const CLASSE_GRISE = 'tuto-grise';
    let rubriqueOuverte = null;
    let fleche = null;
    let cible = null;
    let joueurInactif = false;
    let attente = null;
    let consigneAffichee = '';
    let derniereCible = null;
    let defilementEnCours = false;
    let defilementLibre = false;
    let miseAJourPrevue = false;
    let observateur = null;

    function chercherTout(selecteur, racine = document) {
        return Array.from(racine.querySelectorAll(selecteur));
    }

    function visible(noeud) {
        const rectangle = noeud.getBoundingClientRect();
        return rectangle.width > 0 && rectangle.height > 0;
    }

    function enTutoriel() {
        return document.querySelector(SELECTEUR_GUIDE) !== null;
    }

    // What the current step waits for: the elements that carry one of these keys.
    function clesDeLEtape() {
        const page = document.querySelector(SELECTEUR_PAGE);
        if (!page || !page.dataset.tutoCible) {
            return [];
        }
        return page.dataset.tutoCible.split(' ');
    }

    function premierVisible(selecteurs) {
        for (const selecteur of selecteurs) {
            const trouve = chercherTout(selecteur).find(visible);
            if (trouve) {
                return trouve;
            }
        }
        return null;
    }

    function lienDeMenu(page) {
        const adresse = '[href="?p=' + page + '"]';
        const lien = premierVisible(['.rail .onglet' + adresse]);
        if (lien && new URLSearchParams(location.search).get('p') === page) {
            return null;
        }
        return lien;
    }

    // Shown once by itself; if the player leaves the tab, the arrow points at it.
    function dansUneRubriqueFermee(selecteurs) {
        for (const selecteur of selecteurs) {
            const cachee = chercherTout(selecteur).find((noeud) => window.Rubriques.fermee(noeud) !== null);
            if (cachee) {
                return window.Rubriques.contenant(cachee);
            }
        }
        return null;
    }

    function chercherCible() {
        const selecteurs = clesDeLEtape().map((cle) => '[data-tuto~="' + cle + '"]');
        let trouve = premierVisible(selecteurs);
        const rubrique = trouve ? null : dansUneRubriqueFermee(selecteurs);
        // Once he plays freely, the player opens the tabs himself.
        if (rubrique !== null && (rubrique === rubriqueOuverte || !enTutoriel())) {
            return window.Rubriques.lien(window.Rubriques.fermee(rubrique));
        }
        if (rubrique !== null) {
            rubriqueOuverte = rubrique;
            window.Rubriques.montrer(rubrique);
            trouve = premierVisible(selecteurs);
        }
        const page = document.querySelector(SELECTEUR_PAGE);
        if (trouve === null && page && page.dataset.tutoMenu) {
            return lienDeMenu(page.dataset.tutoMenu);
        }
        return trouve === null ? null : window.Pages.acces(trouve);
    }

    function basVisible() {
        const messages = document.querySelector('.messages');
        const basDeLaFenetre = document.querySelector(SELECTEUR_PAGE).getBoundingClientRect().bottom;
        const officier = chercherTout(SELECTEUR_GUIDE).find(visible);
        const hautDeLOfficier = officier ? officier.getBoundingClientRect().top : basDeLaFenetre;
        const basDeLaPage = Math.min(basDeLaFenetre, hautDeLOfficier) - MARGE_ECRAN;
        const hautDesMessages = messages && messages.children.length > 0 ? messages.getBoundingClientRect().top : basDeLaPage;
        // Messages above the middle of the screen hide the top of the page, not its bottom.
        return hautDesMessages > window.innerHeight / 2 ? Math.min(basDeLaPage, hautDesMessages) : basDeLaPage;
    }

    // The page scrolls inside its window, under its title bar.
    function hautVisible() {
        return document.querySelector(SELECTEUR_PAGE).getBoundingClientRect().top + HAUTEUR_TITRE;
    }

    function horsDeVue(rectangle) {
        return rectangle.bottom > basVisible() || rectangle.top < hautVisible();
    }

    function placer() {
        if (!fleche || !cible) {
            return;
        }
        const rectangle = cible.getBoundingClientRect();
        const surLaConsole = cible.closest(SELECTEUR_CONSOLE) !== null;
        fleche.classList.toggle(CLASSE_FLECHE_SUR_CONSOLE, surLaConsole);
        const hauteurFleche = fleche.offsetHeight;
        const sousLaCible = rectangle.top - hauteurFleche < 0;
        fleche.classList.toggle(CLASSE_FLECHE_VERS_LE_HAUT, sousLaCible);
        fleche.style.left = (rectangle.left + (rectangle.width - fleche.offsetWidth) / 2) + 'px';
        const entree = surLaConsole ? ENTREE_DANS_LA_TOUCHE : 0;
        fleche.style.top = (sousLaCible ? rectangle.bottom : rectangle.top - hauteurFleche + entree) + 'px';
    }

    function retirer() {
        if (fleche) {
            fleche.remove();
        }
        fleche = null;
        cible = null;
    }

    function porteUneCle(noeud, cles) {
        return (noeud.getAttribute('data-tuto') || '').split(' ').some((cle) => cles.includes(cle));
    }

    // During a step of the tutorial, the other actions of the page and the other destinations are locked.
    function griserHorsEtape() {
        if (!enTutoriel()) {
            return;
        }
        const cles = clesDeLEtape();
        chercherTout(SELECTEUR_FORMULAIRES_ACTION).forEach((formulaire) => {
            const elements = Array.from(formulaire.elements);
            if (elements.some((element) => porteUneCle(element, cles))) {
                return;
            }
            elements.filter((element) => element.type === 'submit' && !element.disabled).forEach((bouton) => {
                bouton.disabled = true;
            });
        });
        chercherTout(SELECTEUR_LIENS_ORDRE).forEach((lien) => {
            if (!porteUneCle(lien, cles) && !lien.classList.contains(CLASSE_GRISE)) {
                lien.classList.add(CLASSE_GRISE);
                lien.setAttribute('aria-disabled', 'true');
            }
        });
    }

    // What the arrow points at: an open window first, then the step itself.
    function choisirCible(fenetre) {
        if (document.querySelector(SELECTEUR_FENETRE_OUVERTE)) {
            return null;
        }
        if (fenetre) {
            return chercherTout(SELECTEUR_BOUTONS_FENETRE, fenetre).find(visible) || null;
        }
        return chercherCible();
    }

    function creerFleche(surUneFenetre) {
        const noeud = document.createElement('div');
        noeud.className = CLASSE_FLECHE;
        noeud.classList.toggle(CLASSE_FLECHE_SUR_RAPPORT, surUneFenetre);
        noeud.setAttribute('aria-hidden', 'true');
        document.body.appendChild(noeud);
        return noeud;
    }

    // A report covers the call to battle that waits under it.
    function fenetreOuverte() {
        const fenetres = [...chercherTout(SELECTEUR_RAPPORT), document.querySelector(SELECTEUR_APPEL)];
        return fenetres.find((noeud) => !noeud.hidden);
    }

    function afficher() {
        retirer();
        griserHorsEtape();
        if (!joueurInactif) {
            return;
        }
        const fenetre = fenetreOuverte();
        cible = choisirCible(fenetre);
        if (!cible) {
            return;
        }
        fleche = creerFleche(fenetre !== undefined);
        if (cible !== derniereCible) {
            defilementLibre = false;
        }
        derniereCible = cible;
        placer();
    }

    // On a phone the officer takes a part of the screen: he only stands there while the player does nothing.
    function appelerLOfficier() {
        document.body.classList.add(CLASSE_OFFICIER);
    }

    function congedierLOfficier(evenement) {
        if (!evenement.target.closest(SELECTEUR_BOUTONS_DU_GUIDE)) {
            document.body.classList.remove(CLASSE_OFFICIER);
        }
    }

    function compterLInactivite() {
        window.clearTimeout(attente);
        attente = window.setTimeout(() => {
            joueurInactif = true;
            appelerLOfficier();
            afficher();
        }, DELAI_INACTIVITE);
    }

    function noterUneAction() {
        joueurInactif = false;
        compterLInactivite();
        if (fleche !== null) {
            afficher();
        }
    }

    // Scrolling delays the arrow, so the page is not pulled away from a reader, but never hides it.
    function noterUnDefilement() {
        if (fleche === null) {
            joueurInactif = false;
        }
        compterLInactivite();
    }

    function reevaluer() {
        if (miseAJourPrevue) {
            return;
        }
        miseAJourPrevue = true;
        window.requestAnimationFrame(() => {
            miseAJourPrevue = false;
            afficher();
        });
    }

    // Panels open and close above the target: it is brought back until the player scrolls or clicks.
    function garderEnVue() {
        if (defilementLibre || defilementEnCours) {
            return;
        }
        if (!cible.closest(SELECTEUR_PAGE) || !horsDeVue(cible.getBoundingClientRect())) {
            return;
        }
        const aMontrer = cible;
        defilementEnCours = true;
        aMontrer.scrollIntoView({behavior: DEFILEMENT_FLUIDE, block: 'center'});
        window.setTimeout(() => {
            defilementEnCours = false;
            if (defilementLibre || aMontrer !== cible || !horsDeVue(aMontrer.getBoundingClientRect())) {
                return;
            }
            aMontrer.scrollIntoView({behavior: DEFILEMENT_IMMEDIAT, block: 'center'});
            // Still out of sight: the page cannot scroll any further, no use trying again.
            defilementLibre = horsDeVue(aMontrer.getBoundingClientRect());
        }, DELAI_DEFILEMENT_FLUIDE);
    }

    // A click made while the page is still on its way to the target does not leave it there.
    function laisserDefiler(evenement) {
        if (evenement.type === APPUI_SOURIS && defilementEnCours) {
            return;
        }
        defilementLibre = true;
    }

    function suivre() {
        if (fleche && cible) {
            if (document.body.contains(cible) && visible(cible)) {
                placer();
                garderEnVue();
            } else {
                reevaluer();
            }
        }
        window.requestAnimationFrame(suivre);
    }

    function surveiller() {
        const page = document.querySelector(SELECTEUR_PAGE);
        if (observateur) {
            observateur.disconnect();
        }
        if (page) {
            observateur = new MutationObserver(reevaluer);
            const changements = {attributes: true, attributeFilter: ['hidden', 'class', 'disabled', 'open'], subtree: true};
            observateur.observe(page, changements);
            observateur.observe(document.querySelector(SELECTEUR_PROJECTION), changements);
            observateur.observe(document.querySelector(SELECTEUR_APPEL), changements);
        }
    }

    // After the tutorial nobody speaks: a new target stands for a new order.
    function consigneEnCours() {
        const texte = document.querySelector(SELECTEUR_TEXTE);
        return texte === null ? clesDeLEtape().join(' ') : texte.dataset.consigne;
    }

    function relancer() {
        const texte = consigneEnCours();
        if (texte !== consigneAffichee) {
            consigneAffichee = texte;
            compterLInactivite();
        }
        if (texte !== window.Memoire.deLOnglet.lire(CLE_CONSIGNE_ENTENDUE)) {
            window.Memoire.deLOnglet.ecrire(CLE_CONSIGNE_ENTENDUE, texte);
            joueurInactif = true;
            appelerLOfficier();
        }
        surveiller();
        afficher();
    }

    // A reload must land on the arrow, not on the scroll position the browser remembers.
    history.scrollRestoration = RESTAURATION_MANUELLE;
    document.addEventListener('DOMContentLoaded', () => {
        // The player has just asked for this arrow.
        joueurInactif = !enTutoriel();
        relancer();
        window.requestAnimationFrame(suivre);
    });
    GESTES_DU_JOUEUR.forEach((geste) => document.addEventListener(geste, laisserDefiler, {passive: true}));
    DEFILEMENTS_DU_JOUEUR.forEach((geste) => document.addEventListener(geste, noterUnDefilement, {passive: true}));
    ACTIONS_DU_JOUEUR.forEach((action) => document.addEventListener(action, noterUneAction, {passive: true}));
    DEPARTS_DE_L_OFFICIER.forEach((geste) => document.addEventListener(geste, congedierLOfficier, {passive: true}));
    document.addEventListener('page-rafraichie', relancer);
    document.addEventListener('contenu-ajoute', reevaluer);
    window.addEventListener('load', placer);
    window.addEventListener('resize', placer);
})();
