(function () {
    'use strict';

    const MARGE_ECRAN = 96;
    const HAUT_ENTETE = 120;
    const DEFILEMENT_FLUIDE = 'smooth';
    const DEFILEMENT_IMMEDIAT = 'instant';
    const SELECTEUR_RAIL = '.rail';
    const DIRECTION_COLONNE = 'column';
    // The arrow is rotated around its centre: this offset puts its tip on the right edge of the rail entry.
    const DECALAGE_LATERAL = 8;
    const ATTRIBUTS_SANS_RECHARGEMENT = '[data-bascule], [data-flotte-creer], [data-flotte-annuler], .curseur__valeur, .case-flotte input';
    let fleche = null;
    let cible = null;
    let derniereCible = null;
    let attenteRafraichissement = false;
    let miseAJourPrevue = false;
    let explicationMontree = false;
    let observateur = null;

    function visible(noeud) {
        const rectangle = noeud.getBoundingClientRect();
        return rectangle.width > 0 && rectangle.height > 0;
    }

    function nombreAtteint(noeud) {
        const page = document.querySelector('main.md3-page');
        if (noeud.type !== 'number' || !page || !page.dataset.tutoRequis) {
            return false;
        }
        return Number(noeud.value) >= Math.min(Number(page.dataset.tutoRequis), Number(noeud.max));
    }

    function dejaCochee(noeud) {
        return noeud.type === 'checkbox' && noeud.checked;
    }

    function champAvantLeBouton(bouton) {
        if (!bouton.form) {
            return null;
        }
        const champs = [].slice.call(bouton.form.querySelectorAll('.curseur__valeur')).filter((champ) => visible(champ) && !champ.disabled);
        return champs.find((champ) => Number(champ.value) === 0) || champs[0] || null;
    }

    function premierVisible(selecteurs) {
        for (const selecteur of selecteurs) {
            const trouve = [].slice.call(document.querySelectorAll(selecteur)).find((noeud) => visible(noeud) && !nombreAtteint(noeud) && !dejaCochee(noeud));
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
        if (lien && lien.getAttribute('aria-current') === 'page') {
            return null;
        }
        return lien;
    }

    function chercherCible() {
        const page = document.querySelector('main.md3-page');
        if (!page) {
            return null;
        }
        let trouve = null;
        if (page.dataset.tutoCible) {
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

    function dansLeRailVertical(noeud) {
        const rail = noeud.closest(SELECTEUR_RAIL);
        return rail !== null && getComputedStyle(rail).flexDirection === DIRECTION_COLONNE;
    }

    function placer() {
        if (!fleche || !cible) {
            return;
        }
        const rectangle = cible.getBoundingClientRect();
        const versLaGauche = dansLeRailVertical(cible);
        fleche.classList.toggle('tuto-fleche--vers-la-gauche', versLaGauche);
        if (versLaGauche) {
            fleche.classList.remove('tuto-fleche--vers-le-haut');
            fleche.style.left = (rectangle.right + DECALAGE_LATERAL) + 'px';
            fleche.style.top = (rectangle.top + rectangle.height / 2 - fleche.offsetHeight / 2) + 'px';
            return;
        }
        const hauteurFleche = fleche.offsetHeight;
        const sousLaCible = rectangle.top < HAUT_ENTETE;
        fleche.classList.toggle('tuto-fleche--vers-le-haut', sousLaCible);
        fleche.style.left = (rectangle.left + rectangle.width / 2 - fleche.offsetWidth / 2) + 'px';
        fleche.style.top = (sousLaCible ? rectangle.bottom : rectangle.top - hauteurFleche) + 'px';
    }

    function retirer() {
        if (fleche) {
            fleche.remove();
        }
        fleche = null;
        cible = null;
    }

    function afficher() {
        retirer();
        if (attenteRafraichissement) {
            return;
        }
        cible = chercherCible();
        if (!cible) {
            return;
        }
        fleche = document.createElement('div');
        fleche.className = 'tuto-fleche';
        fleche.setAttribute('aria-hidden', 'true');
        document.body.appendChild(fleche);
        const rectangle = cible.getBoundingClientRect();
        if (cible !== derniereCible && (rectangle.bottom > basVisible() || rectangle.bottom < HAUT_ENTETE)) {
            cible.scrollIntoView({behavior: DEFILEMENT_FLUIDE, block: 'center'});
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

    function suivre() {
        if (fleche && cible) {
            if (document.body.contains(cible) && visible(cible)) {
                placer();
            } else {
                reevaluer();
            }
        }
        window.requestAnimationFrame(suivre);
    }

    function surveiller() {
        const page = document.querySelector('main.md3-page');
        if (observateur) {
            observateur.disconnect();
        }
        if (page) {
            observateur = new MutationObserver(reevaluer);
            observateur.observe(page, {attributes: true, attributeFilter: ['hidden', 'class', 'disabled'], subtree: true});
        }
    }

    function montrerExplication() {
        const bloc = document.querySelector('.mission[data-explication]');
        if (!bloc) {
            explicationMontree = false;
            return;
        }
        if (explicationMontree) {
            return;
        }
        explicationMontree = true;
        window.scrollTo({top: 0, behavior: DEFILEMENT_IMMEDIAT});
    }

    function relancer() {
        attenteRafraichissement = false;
        surveiller();
        montrerExplication();
        afficher();
    }

    document.addEventListener('click', (evenement) => {
        if (!cible || !cible.contains(evenement.target)) {
            return;
        }
        if (cible.matches(ATTRIBUTS_SANS_RECHARGEMENT)) {
            reevaluer();
            return;
        }
        attenteRafraichissement = true;
        retirer();
    });

    document.addEventListener('DOMContentLoaded', () => {
        relancer();
        window.requestAnimationFrame(suivre);
    });
    document.addEventListener('input', reevaluer);
    document.addEventListener('page-rafraichie', relancer);
    document.addEventListener('sante-verifier', relancer);
    window.addEventListener('load', placer);
    window.addEventListener('resize', placer);
})();
