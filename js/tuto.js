(function () {
    'use strict';

    const MARGE_ECRAN = 96;
    const HAUT_ENTETE = 120;
    const DEFILEMENT_FLUIDE = 'smooth';
    const DEFILEMENT_IMMEDIAT = 'instant';
    const RESTAURATION_MANUELLE = 'manual';
    // Some embedded browsers drop long smooth scrolls: past this delay the page jumps to the target.
    const DELAI_DEFILEMENT_FLUIDE = 1000;
    const SELECTEUR_RAIL = '.rail';
    const SELECTEUR_PAGE = 'main.md3-page';
    const GESTES_DU_JOUEUR = ['wheel', 'touchmove', 'keydown', 'mousedown'];
    const DIRECTION_COLONNE = 'column';
    // The arrow is rotated around its centre: this offset puts its tip on the right edge of the rail entry.
    const DECALAGE_LATERAL = 8;
    const ATTRIBUTS_SANS_RECHARGEMENT = '[data-bascule], [data-flotte-creer], [data-flotte-annuler], .curseur__valeur, .case-flotte input, [data-tuto-decocher], #carte-retour, .rapport__resoudre, .rapport__fermer';
    const SELECTEUR_RAPPORT = '.md3-dialog';
    // While a report or a notice is open, the next step waits behind it.
    const SELECTEUR_BOUTONS_RAPPORT = '.rapport__resoudre, .rapport__fermer';
    const CLASSE_FLECHE_SUR_RAPPORT = 'tuto-fleche--sur-rapport';
    const SELECTEUR_FENETRE_OUVERTE = 'dialog.popin[open]';
    const ATTRIBUT_A_DECOCHER = 'data-tuto-decocher';
    const ATTRIBUT_DEPLIE = 'aria-expanded';
    const DEPLIE = 'true';
    // The arrow bounces along its axis: the gap keeps the bubble clear of its tail.
    const ECART_BULLE = 12;
    const MARGE_BULLE = 8;
    const CLASSE_BULLE = 'tuto-bulle';
    const CLASSE_BULLE_FLOTTANTE = 'tuto-bulle--flottante';
    const LIBELLE_SUIVANT = 'Suivant';
    const LIBELLE_COMPRIS = 'Compris';
    const SELECTEUR_FORMULAIRES_ACTION = 'main.md3-page form[method="POST"]:not([data-navigation])';
    const SELECTEUR_HORS_VERROU = '.tuto-bulle, .tuto-icones';
    const SELECTEUR_LIENS_ORDRE = 'main.md3-page a[href*="ordre="]';
    const CLASSE_GRISE = 'tuto-grise';
    const CLE_INDICE_ICONE = 'tutoIndiceIcone';
    let fleche = null;
    let cible = null;
    let bulle = null;
    let bulleIcone = null;
    let indiceIcone = lireIndiceIcone();
    let derniereCible = null;
    let defilementEnCours = false;
    let defilementLibre = false;
    let attenteRafraichissement = false;
    let miseAJourPrevue = false;
    let observateur = null;

    function visible(noeud) {
        const rectangle = noeud.getBoundingClientRect();
        return rectangle.width > 0 && rectangle.height > 0;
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

    function champAvantLeBouton(bouton) {
        if (!bouton.form) {
            return null;
        }
        const champs = [].slice.call(bouton.form.querySelectorAll('.curseur__valeur')).filter((champ) => visible(champ) && !champ.disabled && !champ.readOnly);
        return champs.find((champ) => Number(champ.value) === 0) || champs[0] || null;
    }

    function premierVisible(selecteurs) {
        for (const selecteur of selecteurs) {
            const trouve = [].slice.call(document.querySelectorAll(selecteur)).find((noeud) => visible(noeud) && !noeud.readOnly && !nombreAtteint(noeud) && !caseReglee(noeud));
            if (!trouve) {
                continue;
            }
            if (trouve.disabled) {
                const champ = champAvantLeBouton(trouve);
                if (champ) {
                    return champ;
                }
                continue;
            }
            return trouve;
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

    function chercherCible() {
        const page = document.querySelector(SELECTEUR_PAGE);
        if (!page) {
            return null;
        }
        let trouve = null;
        if (page.dataset.tutoCible) {
            ouvrirLesMenus(page.dataset.tutoCible.split(' '));
            trouve = premierVisible(page.dataset.tutoCible.split(' ').map((cle) => '[data-tuto~="' + cle + '"]'));
        }
        if (!trouve && page.dataset.tutoMenu) {
            trouve = lienDeMenu(page.dataset.tutoMenu);
        }
        return trouve;
    }

    function basVisible() {
        const messages = document.querySelector('.messages');
        if (messages && messages.children.length > 0) {
            return Math.min(window.innerHeight - MARGE_ECRAN, messages.getBoundingClientRect().top);
        }
        return window.innerHeight - MARGE_ECRAN;
    }

    function horsDeVue(rectangle) {
        return rectangle.bottom > basVisible() || rectangle.bottom < HAUT_ENTETE;
    }

    function dansLeRailVertical(noeud) {
        const rail = noeud.closest(SELECTEUR_RAIL);
        return rail !== null && getComputedStyle(rail).flexDirection === DIRECTION_COLONNE;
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
        bulle.style.left = '';
        bulle.style.top = '';
    }

    function borner(valeur, minimum, maximum) {
        return Math.max(minimum, Math.min(valeur, maximum));
    }

    function placerBulle(versLaGauche, versLeHaut) {
        if (!bulleFlottante()) {
            poserBulleDansLaPage();
            return;
        }
        const gauche = parseFloat(fleche.style.left);
        const haut = parseFloat(fleche.style.top);
        const largeur = bulle.offsetWidth;
        const hauteur = bulle.offsetHeight;
        let x = gauche + fleche.offsetWidth / 2 - largeur / 2;
        let y = haut - hauteur - ECART_BULLE;
        if (versLaGauche) {
            x = gauche + fleche.offsetWidth / 2 + fleche.offsetHeight / 2 + ECART_BULLE;
            y = haut + fleche.offsetHeight / 2 - hauteur / 2;
        } else if (versLeHaut) {
            y = haut + fleche.offsetHeight + ECART_BULLE;
        }
        const visible = document.documentElement;
        bulle.style.left = borner(x, MARGE_BULLE, visible.clientWidth - largeur - MARGE_BULLE) + 'px';
        bulle.style.top = borner(y, MARGE_BULLE, visible.clientHeight - hauteur - MARGE_BULLE) + 'px';
    }

    function placer() {
        if (!fleche || !cible) {
            return;
        }
        if (bulleFlottante()) {
            bulle.classList.add(CLASSE_BULLE_FLOTTANTE);
        }
        const rectangle = cible.getBoundingClientRect();
        const versLaGauche = dansLeRailVertical(cible);
        fleche.classList.toggle('tuto-fleche--vers-la-gauche', versLaGauche);
        if (versLaGauche) {
            fleche.classList.remove('tuto-fleche--vers-le-haut');
            fleche.style.left = (rectangle.right + DECALAGE_LATERAL) + 'px';
            fleche.style.top = (rectangle.top + rectangle.height / 2 - fleche.offsetHeight / 2) + 'px';
            placerBulle(true, false);
            return;
        }
        const hauteurFleche = fleche.offsetHeight;
        const hauteurBulle = bulleFlottante() ? bulle.offsetHeight + ECART_BULLE : 0;
        const sousLaCible = cibleDansLaBulle() || rectangle.top - hauteurBulle < HAUT_ENTETE;
        fleche.classList.toggle('tuto-fleche--vers-le-haut', sousLaCible);
        fleche.style.left = (rectangle.left + rectangle.width / 2 - fleche.offsetWidth / 2) + 'px';
        fleche.style.top = (sousLaCible ? rectangle.bottom : rectangle.top - hauteurFleche) + 'px';
        placerBulle(false, sousLaCible);
    }

    function lireIndiceIcone() {
        try {
            return Number(sessionStorage.getItem(CLE_INDICE_ICONE)) || 0;
        } catch (erreur) {
            return 0;
        }
    }

    function memoriserIndiceIcone() {
        try {
            sessionStorage.setItem(CLE_INDICE_ICONE, String(indiceIcone));
        } catch (erreur) {
            return;
        }
    }

    function iconesAMontrer() {
        const page = document.querySelector(SELECTEUR_PAGE);
        if (!page || !page.hasAttribute('data-tuto-icones')) {
            return [];
        }
        return [].slice.call(document.querySelectorAll('.hud [data-tuto-aide]')).filter(visible);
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
                indiceIcone = 0;
                memoriserIndiceIcone();
                document.querySelector('.tuto-icones').requestSubmit();
                return;
            }
            indiceIcone++;
            memoriserIndiceIcone();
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

    function griserHorsEtape() {
        const page = document.querySelector(SELECTEUR_PAGE);
        const cles = page && page.dataset.tutoCible ? page.dataset.tutoCible.split(' ') : [];
        document.querySelectorAll(SELECTEUR_FORMULAIRES_ACTION).forEach((formulaire) => {
            const elements = [].slice.call(formulaire.elements);
            if (formulaire.closest(SELECTEUR_HORS_VERROU) || elements.some((element) => porteUneCle(element, cles))) {
                return;
            }
            elements.forEach((element) => {
                if (element.type === 'submit' && !element.disabled) {
                    element.disabled = true;
                }
            });
        });
        document.querySelectorAll(SELECTEUR_LIENS_ORDRE).forEach((lien) => {
            if (!porteUneCle(lien, cles) && !lien.classList.contains(CLASSE_GRISE)) {
                lien.classList.add(CLASSE_GRISE);
                lien.setAttribute('aria-disabled', 'true');
            }
        });
    }

    function afficher() {
        retirer();
        griserHorsEtape();
        if (attenteRafraichissement) {
            return;
        }
        const icones = iconesAMontrer();
        const bulleDeLaPage = document.querySelector('main.md3-page .' + CLASSE_BULLE);
        const rapport = [].slice.call(document.querySelectorAll(SELECTEUR_RAPPORT)).find((noeud) => !noeud.hidden);
        if (document.querySelector(SELECTEUR_FENETRE_OUVERTE)) {
            cible = null;
            bulle = null;
        } else if (rapport) {
            cible = [].slice.call(rapport.querySelectorAll(SELECTEUR_BOUTONS_RAPPORT)).find(visible) || null;
            bulle = null;
        } else if (indiceIcone < icones.length) {
            cible = icones[indiceIcone];
            bulleIcone = creerBulleIcone(cible, indiceIcone === icones.length - 1);
            bulle = bulleIcone;
        } else {
            cible = chercherCible();
            bulle = bulleDeLaPage;
        }
        if (bulleDeLaPage) {
            bulleDeLaPage.hidden = bulle !== bulleDeLaPage;
        }
        if (!cible) {
            poserBulleDansLaPage();
            return;
        }
        fleche = document.createElement('div');
        fleche.className = 'tuto-fleche';
        if (rapport) {
            fleche.classList.add(CLASSE_FLECHE_SUR_RAPPORT);
        }
        fleche.setAttribute('aria-hidden', 'true');
        document.body.appendChild(fleche);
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
        if (defilementLibre || defilementEnCours || !cible.closest(SELECTEUR_PAGE) || !horsDeVue(cible.getBoundingClientRect())) {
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

    function laisserDefiler() {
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
            observateur.observe(page, {attributes: true, attributeFilter: ['hidden', 'class', 'disabled', 'open'], subtree: true});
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
        if (cible.matches(ATTRIBUTS_SANS_RECHARGEMENT)) {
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
