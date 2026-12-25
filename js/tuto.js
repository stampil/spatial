(function () {
    'use strict';

    const MARGE_ECRAN = 96;
    const HAUTEUR_TITRE = 60;
    const PART_AU_MILIEU = 0.5;
    const PART_SUR_UN_APPEL = 0.15;
    const ECART_FLECHE = 12;
    const DEFILEMENT_FLUIDE = 'smooth';
    const DEFILEMENT_IMMEDIAT = 'instant';
    const RESTAURATION_MANUELLE = 'manual';
    // Some embedded browsers drop long smooth scrolls: past this delay the page jumps to the target.
    const DELAI_DEFILEMENT_FLUIDE = 1000;
    const SELECTEUR_PAGE = 'main.md3-page';
    // A new order comes with its arrow; once the player acts, it only comes back if he then does nothing.
    const DELAI_INACTIVITE = 5000;
    const SELECTEUR_GUIDE = '.guide';
    const SELECTEUR_CONSIGNE = '.guide__consigne';
    const SELECTEUR_TEXTE = '.guide__texte';
    const SELECTEUR_BOUTONS_DU_GUIDE = '.guide button';
    const CLASSE_OFFICIER = 'jeu--officier';
    const CLE_CONSIGNE_ENTENDUE = 'tutoConsigneEntendue';
    const SELECTEUR_ICONES = '.guide__icones';
    const SELECTEUR_BOUTON_ICONES = '.guide__icones button';
    const SELECTEUR_CONSOLE = '.rail';
    // Over a key of the console, the point of the arrow goes into the key: higher, it would hide the words of the officer.
    const ENTREE_DANS_LA_TOUCHE = 20;
    const CLASSE_MONTRE = 'tuto-montre';
    const SELECTEUR_NOMBRE = '.curseur__valeur';
    const APPUI_SOURIS = 'mousedown';
    const DEFILEMENTS_DU_JOUEUR = ['wheel', 'touchmove'];
    const GESTES_DU_JOUEUR = [...DEFILEMENTS_DU_JOUEUR, 'keydown', APPUI_SOURIS];
    const ACTIONS_DU_JOUEUR = ['keydown', APPUI_SOURIS, 'input'];
    // The officer leaves once the click is over: earlier, the page would move under the finger.
    const DEPARTS_DE_L_OFFICIER = [...DEFILEMENTS_DU_JOUEUR, 'keydown', 'click', 'input'];
    const SELECTEUR_RAPPORT = '.rapport';
    const SELECTEUR_FICHE_COLLEE = '.catalogue__fiche';
    const SELECTEUR_PROJECTION = '#projection';
    const SELECTEUR_APPEL = '#appel';
    // While a report, a notice or a call to battle is open, the next step waits behind it.
    const SELECTEUR_BOUTONS_FENETRE = '.rapport__resoudre, .rapport__fermer, .appel__prendre';
    const CLASSE_FLECHE = 'tuto-fleche';
    const CLASSE_FLECHE_VERS_LE_HAUT = 'tuto-fleche--vers-le-haut';
    const CLASSE_FLECHE_VERS_LA_GAUCHE = 'tuto-fleche--vers-la-gauche';
    const CLASSE_FLECHE_SUR_RAPPORT = 'tuto-fleche--sur-rapport';
    const CLASSE_FLECHE_SUR_CONSOLE = 'tuto-fleche--sur-console';
    const SELECTEUR_FENETRE_OUVERTE = 'dialog[open]';
    const ATTRIBUT_A_DECOCHER = 'data-tuto-decocher';
    const ATTRIBUT_DEPLIE = 'aria-expanded';
    const DEPLIE = 'true';
    const LIBELLE_SUIVANT = 'Suivant';
    const LIBELLE_COMPRIS = 'Compris';
    const SELECTEUR_FORMULAIRES_ACTION = 'main.md3-page form[method="POST"]:not([data-navigation])';
    const SELECTEUR_LIENS_ORDRE = 'main.md3-page a[href*="ordre="]';
    const CLASSE_GRISE = 'tuto-grise';
    const CLE_INDICE_ICONE = 'tutoIndiceIcone';
    let rubriqueOuverte = null;
    let fleche = null;
    let cible = null;
    let joueurInactif = false;
    let attente = null;
    let consigneAffichee = '';
    let indiceIcone = Number(window.Memoire.deLOnglet.lire(CLE_INDICE_ICONE));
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

    // What the current step waits for: the elements that carry one of these keys.
    function clesDeLEtape() {
        const page = document.querySelector(SELECTEUR_PAGE);
        if (!page || !page.dataset.tutoCible) {
            return [];
        }
        return page.dataset.tutoCible.split(' ');
    }

    function nombreAtteint(noeud) {
        const page = document.querySelector(SELECTEUR_PAGE);
        if (noeud.type !== 'number' || !page || !page.dataset.tutoRequis) {
            return false;
        }
        return Number(noeud.value) === Math.min(Number(page.dataset.tutoRequis), Number(noeud.max));
    }

    function caseReglee(noeud) {
        return noeud.type === 'checkbox' && noeud.checked !== noeud.hasAttribute(ATTRIBUT_A_DECOCHER);
    }

    // A disabled button waits for a number: the arrow shows the first one still at zero.
    function champAvantLeBouton(bouton) {
        if (!bouton.form) {
            return null;
        }
        const champs = chercherTout(SELECTEUR_NOMBRE, bouton.form);
        const libres = champs.filter((champ) => visible(champ) && !champ.disabled && !champ.readOnly);
        return libres.find((champ) => Number(champ.value) === 0) || libres[0] || null;
    }

    function resteAFaire(noeud) {
        return visible(noeud) && !noeud.readOnly && !nombreAtteint(noeud) && !caseReglee(noeud);
    }

    function premierVisible(selecteurs) {
        for (const selecteur of selecteurs) {
            const trouve = chercherTout(selecteur).find(resteAFaire);
            if (trouve && !trouve.disabled) {
                return trouve;
            }
            const champ = trouve ? champAvantLeBouton(trouve) : null;
            if (champ !== null) {
                return champ;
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

    function ouvrirLesMenus(cles) {
        cles.forEach((cle) => {
            document.querySelectorAll('details:not([open]) [data-tuto~="' + cle + '"]').forEach((noeud) => {
                if (noeud.getAttribute(ATTRIBUT_DEPLIE) !== DEPLIE) {
                    noeud.closest('details').open = true;
                }
            });
        });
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
        const cles = clesDeLEtape();
        ouvrirLesMenus(cles);
        const selecteurs = cles.map((cle) => '[data-tuto~="' + cle + '"]');
        let trouve = premierVisible(selecteurs);
        const rubrique = trouve ? null : dansUneRubriqueFermee(selecteurs);
        if (rubrique !== null && rubrique === rubriqueOuverte) {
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
        return trouve;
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

    // In the middle of the button, the arrow would hide the countdown of the call to battle.
    function abscisse(rectangle) {
        const part = cible.closest(SELECTEUR_APPEL) ? PART_SUR_UN_APPEL : PART_AU_MILIEU;
        return rectangle.left + rectangle.width * part;
    }

    function placer() {
        if (!fleche || !cible) {
            return;
        }
        const rectangle = cible.getBoundingClientRect();
        const surLaConsole = cible.closest(SELECTEUR_CONSOLE) !== null;
        fleche.classList.toggle(CLASSE_FLECHE_SUR_CONSOLE, surLaConsole);
        const hauteurFleche = fleche.offsetHeight;
        // Above a button of the officer, the arrow would hide his words.
        const boutonDuGuide = cible.closest(SELECTEUR_GUIDE) !== null;
        const aDroite = boutonDuGuide && rectangle.bottom + hauteurFleche > window.innerHeight;
        fleche.classList.toggle(CLASSE_FLECHE_VERS_LA_GAUCHE, aDroite);
        if (aDroite) {
            const debord = (hauteurFleche - fleche.offsetWidth) / 2;
            fleche.style.left = (rectangle.right + debord + ECART_FLECHE) + 'px';
            fleche.style.top = ((rectangle.top + rectangle.bottom - hauteurFleche) / 2) + 'px';
            return;
        }
        const sousLaCible = boutonDuGuide || rectangle.top - hauteurFleche < 0;
        fleche.classList.toggle(CLASSE_FLECHE_VERS_LE_HAUT, sousLaCible);
        fleche.style.left = (abscisse(rectangle) - fleche.offsetWidth / 2) + 'px';
        const entree = surLaConsole ? ENTREE_DANS_LA_TOUCHE : 0;
        fleche.style.top = (sousLaCible ? rectangle.bottom : rectangle.top - hauteurFleche + entree) + 'px';
    }

    function allerALIcone(indice) {
        indiceIcone = indice;
        window.Memoire.deLOnglet.ecrire(CLE_INDICE_ICONE, indice);
    }

    function iconesAMontrer() {
        return chercherTout('.barre [data-tuto-aide]').filter(visible);
    }

    // The officer presents the icons one by one before he gives his order.
    function presenterLesIcones() {
        const formulaire = document.querySelector(SELECTEUR_ICONES);
        if (formulaire === null) {
            return;
        }
        const icones = iconesAMontrer();
        const enCours = indiceIcone < icones.length;
        document.querySelector(SELECTEUR_CONSIGNE).hidden = enCours;
        formulaire.hidden = !enCours;
        if (!enCours) {
            return;
        }
        const icone = icones[indiceIcone];
        const derniere = indiceIcone === icones.length - 1;
        icone.classList.add(CLASSE_MONTRE);
        formulaire.querySelector(SELECTEUR_TEXTE).textContent = icone.dataset.tutoAide;
        document.querySelector(SELECTEUR_BOUTON_ICONES).textContent = derniere ? LIBELLE_COMPRIS : LIBELLE_SUIVANT;
    }

    function passerALIconeSuivante() {
        if (indiceIcone === iconesAMontrer().length - 1) {
            document.querySelector(SELECTEUR_ICONES).requestSubmit();
            return;
        }
        allerALIcone(indiceIcone + 1);
        afficher();
    }

    // What the officer is talking about.
    function montrer() {
        const cle = document.querySelector(SELECTEUR_PAGE).dataset.tutoMontre;
        if (cle) {
            chercherTout('[data-tuto~="' + cle + '"]').forEach((noeud) => noeud.classList.add(CLASSE_MONTRE));
        }
    }

    function retirer() {
        if (fleche) {
            fleche.remove();
        }
        chercherTout('.' + CLASSE_MONTRE).forEach((noeud) => noeud.classList.remove(CLASSE_MONTRE));
        fleche = null;
        cible = null;
    }

    function porteUneCle(noeud, cles) {
        return (noeud.getAttribute('data-tuto') || '').split(' ').some((cle) => cles.includes(cle));
    }

    // During a step, the other actions of the page and the other destinations are locked.
    function griserHorsEtape() {
        const cles = clesDeLEtape();
        chercherTout(SELECTEUR_FORMULAIRES_ACTION).forEach((formulaire) => {
            const elements = Array.from(formulaire.elements);
            if (formulaire.closest(SELECTEUR_GUIDE) || elements.some((element) => porteUneCle(element, cles))) {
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

    // What the arrow points at: an open window first, then the words of the officer, then the step itself.
    function choisirCible(fenetre) {
        if (document.querySelector(SELECTEUR_FENETRE_OUVERTE)) {
            return null;
        }
        if (fenetre) {
            return chercherTout(SELECTEUR_BOUTONS_FENETRE, fenetre).find(visible) || null;
        }
        return chercherTout(SELECTEUR_BOUTON_ICONES).find(visible) || chercherCible();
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
        presenterLesIcones();
        montrer();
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
        const fiche = cible.closest(SELECTEUR_FICHE_COLLEE);
        if (fiche !== null) {
            window.Rubriques.amener(fiche);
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
            observateur = new MutationObserver((mutations) => {
                if (mutations.some((mutation) => !mutation.target.closest(SELECTEUR_GUIDE))) {
                    reevaluer();
                }
            });
            const changements = {attributes: true, attributeFilter: ['hidden', 'class', 'disabled', 'open'], subtree: true};
            observateur.observe(page, changements);
            observateur.observe(document.querySelector(SELECTEUR_PROJECTION), changements);
            observateur.observe(document.querySelector(SELECTEUR_APPEL), changements);
        }
    }

    function relancer() {
        const texte = document.querySelector(SELECTEUR_TEXTE)?.dataset.consigne ?? '';
        if (texte !== consigneAffichee) {
            consigneAffichee = texte;
            compterLInactivite();
        }
        if (texte !== window.Memoire.deLOnglet.lire(CLE_CONSIGNE_ENTENDUE)) {
            window.Memoire.deLOnglet.ecrire(CLE_CONSIGNE_ENTENDUE, texte);
            joueurInactif = true;
            appelerLOfficier();
        }
        if (document.querySelector(SELECTEUR_ICONES) === null) {
            allerALIcone(0);
        }
        surveiller();
        afficher();
    }

    document.addEventListener('click', (evenement) => {
        if (evenement.target.closest(SELECTEUR_BOUTON_ICONES)) {
            passerALIconeSuivante();
        }
    });

    // A reload must land on the arrow, not on the scroll position the browser remembers.
    history.scrollRestoration = RESTAURATION_MANUELLE;
    document.addEventListener('DOMContentLoaded', () => {
        relancer();
        window.requestAnimationFrame(suivre);
    });
    GESTES_DU_JOUEUR.forEach((geste) => document.addEventListener(geste, laisserDefiler, {passive: true}));
    DEFILEMENTS_DU_JOUEUR.forEach((geste) => document.addEventListener(geste, noterUnDefilement, {passive: true}));
    ACTIONS_DU_JOUEUR.forEach((action) => document.addEventListener(action, noterUneAction, {passive: true}));
    DEPARTS_DE_L_OFFICIER.forEach((geste) => document.addEventListener(geste, congedierLOfficier, {passive: true}));
    document.addEventListener('page-rafraichie', relancer);
    window.addEventListener('load', placer);
    window.addEventListener('resize', placer);
})();
