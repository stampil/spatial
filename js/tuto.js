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
    const SELECTEUR_BULLE_DE_LA_PAGE = 'main.md3-page .tuto-bulle';
    const SELECTEUR_NOMBRE = '.curseur__valeur';
    const APPUI_SOURIS = 'mousedown';
    const GESTES_DU_JOUEUR = ['wheel', 'touchmove', 'keydown', APPUI_SOURIS];
    // These elements act inside the page: the arrow moves on at once instead of waiting for a reload.
    const SELECTEUR_SANS_RECHARGEMENT = [
        '[data-bascule]', '[data-flotte-creer]', '[data-flotte-annuler]', SELECTEUR_NOMBRE, '.case-flotte input',
        '[data-tuto-decocher]', '#carte-retour', '.rapport__resoudre', '.rapport__fermer'
    ].join(', ');
    const SELECTEUR_RAPPORT = '.rapport';
    const SELECTEUR_PROJECTION = '#projection';
    const SELECTEUR_APPEL = '#appel';
    // While a report, a notice or a call to battle is open, the next step waits behind it.
    const SELECTEUR_BOUTONS_FENETRE = '.rapport__resoudre, .rapport__fermer, .appel__prendre';
    const CLASSE_FLECHE = 'tuto-fleche';
    const CLASSE_FLECHE_VERS_LE_HAUT = 'tuto-fleche--vers-le-haut';
    const CLASSE_FLECHE_SUR_RAPPORT = 'tuto-fleche--sur-rapport';
    const SELECTEUR_FENETRE_OUVERTE = 'dialog[open]';
    const ATTRIBUT_A_DECOCHER = 'data-tuto-decocher';
    const ATTRIBUT_DEPLIE = 'aria-expanded';
    const DEPLIE = 'true';
    // The arrow bounces along its axis: the gap keeps the bubble clear of its tail.
    const ECART_BULLE = 12;
    const MARGE_BULLE = 8;
    const CLASSE_BULLE = 'tuto-bulle';
    const CLASSE_BULLE_FLOTTANTE = 'tuto-bulle--flottante';
    // Inside the window of the page, the bubble would slide under the console: a popover stands above everything.
    const ATTRIBUT_PREMIER_PLAN = 'popover';
    const PREMIER_PLAN_MANUEL = 'manual';
    const LIBELLE_SUIVANT = 'Suivant';
    const LIBELLE_COMPRIS = 'Compris';
    const SELECTEUR_FORMULAIRES_ACTION = 'main.md3-page form[method="POST"]:not([data-navigation])';
    const SELECTEUR_HORS_VERROU = '.tuto-bulle, .tuto-icones';
    const SELECTEUR_LIENS_ORDRE = 'main.md3-page a[href*="ordre="]';
    const CLASSE_GRISE = 'tuto-grise';
    const CLE_INDICE_ICONE = 'tutoIndiceIcone';
    let rubriqueOuverte = null;
    let fleche = null;
    let cible = null;
    let bulle = null;
    let bulleIcone = null;
    let indiceIcone = Number(window.Memoire.deLOnglet.lire(CLE_INDICE_ICONE));
    let derniereCible = null;
    let defilementEnCours = false;
    let defilementLibre = false;
    let attenteRafraichissement = false;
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
            const cachee = chercherTout(selecteur).find((noeud) => noeud.closest('.rubrique[hidden]') !== null);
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
            return window.Rubriques.lien(rubrique);
        }
        if (rubrique !== null) {
            rubriqueOuverte = rubrique;
            window.Rubriques.ouvrir(rubrique);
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
        const basDeLaPage = document.querySelector(SELECTEUR_PAGE).getBoundingClientRect().bottom - MARGE_ECRAN;
        if (messages && messages.children.length > 0) {
            return Math.min(basDeLaPage, messages.getBoundingClientRect().top);
        }
        return basDeLaPage;
    }

    // The page scrolls inside its window, under its title bar.
    function hautVisible() {
        return document.querySelector(SELECTEUR_PAGE).getBoundingClientRect().top + HAUTEUR_TITRE;
    }

    function horsDeVue(rectangle) {
        return rectangle.bottom > basVisible() || rectangle.bottom < hautVisible();
    }

    function cibleDansLaBulle() {
        return bulle !== null && bulle.contains(cible);
    }

    function bulleFlottante() {
        return bulle !== null && !cibleDansLaBulle();
    }

    function poserBulleDansLaPage() {
        if (!bulle) {
            return;
        }
        bulle.classList.remove(CLASSE_BULLE_FLOTTANTE);
        bulle.removeAttribute(ATTRIBUT_PREMIER_PLAN);
        bulle.style.left = '';
        bulle.style.top = '';
    }

    function borner(valeur, minimum, maximum) {
        return Math.max(minimum, Math.min(valeur, maximum));
    }

    function placerBulle(versLeHaut) {
        if (!bulleFlottante()) {
            poserBulleDansLaPage();
            return;
        }
        const gauche = parseFloat(fleche.style.left);
        const haut = parseFloat(fleche.style.top);
        const largeur = bulle.offsetWidth;
        const hauteur = bulle.offsetHeight;
        const x = gauche + fleche.offsetWidth / 2 - largeur / 2;
        let y = haut - hauteur - ECART_BULLE;
        if (versLeHaut) {
            y = haut + fleche.offsetHeight + ECART_BULLE;
        }
        const ecran = document.documentElement;
        bulle.style.left = borner(x, MARGE_BULLE, ecran.clientWidth - largeur - MARGE_BULLE) + 'px';
        bulle.style.top = borner(y, MARGE_BULLE, ecran.clientHeight - hauteur - MARGE_BULLE) + 'px';
    }

    function placer() {
        if (!fleche || !cible) {
            return;
        }
        if (bulleFlottante() && !bulle.hasAttribute(ATTRIBUT_PREMIER_PLAN)) {
            bulle.classList.add(CLASSE_BULLE_FLOTTANTE);
            bulle.setAttribute(ATTRIBUT_PREMIER_PLAN, PREMIER_PLAN_MANUEL);
            bulle.showPopover();
        }
        const rectangle = cible.getBoundingClientRect();
        const hauteurFleche = fleche.offsetHeight;
        const hauteurBulle = bulleFlottante() ? bulle.offsetHeight + ECART_BULLE : 0;
        const sousLaCible = cibleDansLaBulle() || rectangle.top - hauteurBulle - hauteurFleche < 0;
        fleche.classList.toggle(CLASSE_FLECHE_VERS_LE_HAUT, sousLaCible);
        fleche.style.left = (rectangle.left + rectangle.width / 2 - fleche.offsetWidth / 2) + 'px';
        fleche.style.top = (sousLaCible ? rectangle.bottom : rectangle.top - hauteurFleche) + 'px';
        placerBulle(sousLaCible);
    }

    function allerALIcone(indice) {
        indiceIcone = indice;
        window.Memoire.deLOnglet.ecrire(CLE_INDICE_ICONE, indice);
    }

    function iconesAMontrer() {
        const page = document.querySelector(SELECTEUR_PAGE);
        if (!page || !page.hasAttribute('data-tuto-icones')) {
            return [];
        }
        return chercherTout('.barre [data-tuto-aide]').filter(visible);
    }

    function creerBulleIcone(icone, derniere) {
        const noeud = document.createElement('div');
        noeud.className = CLASSE_BULLE + ' ' + CLASSE_BULLE_FLOTTANTE;
        noeud.setAttribute('role', 'note');
        const texte = document.createElement('p');
        texte.className = 'tuto-bulle__consigne';
        texte.textContent = icone.dataset.tutoAide;
        const actions = document.createElement('div');
        actions.className = 'tuto-bulle__actions';
        const bouton = document.createElement('button');
        bouton.type = 'button';
        bouton.className = 'md3-button md3-button--tonal';
        bouton.textContent = derniere ? LIBELLE_COMPRIS : LIBELLE_SUIVANT;
        bouton.addEventListener('click', () => {
            if (derniere) {
                allerALIcone(0);
                document.querySelector('.tuto-icones').requestSubmit();
                return;
            }
            allerALIcone(indiceIcone + 1);
            afficher();
        });
        actions.appendChild(bouton);
        noeud.appendChild(texte);
        noeud.appendChild(actions);
        document.body.appendChild(noeud);
        return noeud;
    }

    function retirer() {
        if (fleche) {
            fleche.remove();
        }
        if (bulleIcone) {
            bulleIcone.remove();
        }
        poserBulleDansLaPage();
        fleche = null;
        cible = null;
        bulle = null;
        bulleIcone = null;
    }

    function porteUneCle(noeud, cles) {
        return (noeud.getAttribute('data-tuto') || '').split(' ').some((cle) => cles.includes(cle));
    }

    // During a step, the other actions of the page and the other destinations are locked.
    function griserHorsEtape() {
        const cles = clesDeLEtape();
        chercherTout(SELECTEUR_FORMULAIRES_ACTION).forEach((formulaire) => {
            const elements = Array.from(formulaire.elements);
            if (formulaire.closest(SELECTEUR_HORS_VERROU) || elements.some((element) => porteUneCle(element, cles))) {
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

    // What the arrow points at, and the bubble beside it: an open window first, then the icons, then the step itself.
    function choisirCible(fenetre, bulleDeLaPage) {
        if (document.querySelector(SELECTEUR_FENETRE_OUVERTE)) {
            return;
        }
        if (fenetre) {
            cible = chercherTout(SELECTEUR_BOUTONS_FENETRE, fenetre).find(visible) || null;
            return;
        }
        const icones = iconesAMontrer();
        if (indiceIcone < icones.length) {
            cible = icones[indiceIcone];
            bulleIcone = creerBulleIcone(cible, indiceIcone === icones.length - 1);
            bulle = bulleIcone;
            return;
        }
        cible = chercherCible();
        bulle = bulleDeLaPage;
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
        if (attenteRafraichissement) {
            return;
        }
        const bulleDeLaPage = document.querySelector(SELECTEUR_BULLE_DE_LA_PAGE);
        const fenetre = fenetreOuverte();
        choisirCible(fenetre, bulleDeLaPage);
        if (bulleDeLaPage) {
            bulleDeLaPage.hidden = bulle !== bulleDeLaPage;
        }
        if (!cible) {
            poserBulleDansLaPage();
            return;
        }
        fleche = creerFleche(fenetre !== undefined);
        if (cible !== derniereCible) {
            defilementLibre = false;
        }
        derniereCible = cible;
        placer();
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
            observateur = new MutationObserver((mutations) => {
                if (mutations.some((mutation) => !mutation.target.closest('.' + CLASSE_BULLE))) {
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
        attenteRafraichissement = false;
        surveiller();
        afficher();
    }

    document.addEventListener('click', (evenement) => {
        if (!cible || bulleIcone || !cible.contains(evenement.target)) {
            return;
        }
        if (cible.matches(SELECTEUR_SANS_RECHARGEMENT)) {
            reevaluer();
            return;
        }
        attenteRafraichissement = true;
        retirer();
    });

    // A reload must land on the arrow, not on the scroll position the browser remembers.
    history.scrollRestoration = RESTAURATION_MANUELLE;
    document.addEventListener('DOMContentLoaded', () => {
        relancer();
        window.requestAnimationFrame(suivre);
    });
    GESTES_DU_JOUEUR.forEach((geste) => document.addEventListener(geste, laisserDefiler, {passive: true}));
    document.addEventListener('input', reevaluer);
    // A form the browser refuses to send (empty required field) never reloads the page.
    document.addEventListener('invalid', relancer, true);
    document.addEventListener('page-rafraichie', relancer);
    document.addEventListener('sante-verifier', relancer);
    window.addEventListener('load', placer);
    window.addEventListener('resize', placer);
})();
