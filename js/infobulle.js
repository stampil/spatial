(function () {
    'use strict';

    const MARGE = 8;
    const ECART = 8;
    const POINTEUR_TACTILE = 'touch';
    const bulle = document.createElement('div');
    bulle.className = 'infobulle';
    bulle.setAttribute('role', 'tooltip');
    bulle.hidden = true;
    let cible = null;

    function porteur(noeud) {
        return noeud instanceof Element ? noeud.closest('[data-infobulle]') : null;
    }

    function remplir(element) {
        bulle.replaceChildren();
        const titre = element.getAttribute('data-infobulle-titre');
        bulle.classList.toggle('infobulle--riche', titre !== null);
        if (titre !== null) {
            const tete = document.createElement('strong');
            tete.className = 'infobulle__titre';
            tete.textContent = titre;
            bulle.appendChild(tete);
        }
        bulle.appendChild(document.createTextNode(element.getAttribute('data-infobulle')));
    }

    function placer(element) {
        const zone = element.getBoundingClientRect();
        const largeur = bulle.offsetWidth;
        const hauteur = bulle.offsetHeight;
        let haut = zone.top - hauteur - ECART;
        if (haut < MARGE) {
            haut = zone.bottom + ECART;
        }
        let gauche = zone.left + zone.width / 2 - largeur / 2;
        gauche = Math.max(MARGE, Math.min(gauche, window.innerWidth - largeur - MARGE));
        bulle.style.left = gauche + 'px';
        bulle.style.top = haut + 'px';
    }

    function montrer(element) {
        if (!element.getAttribute('data-infobulle')) {
            return;
        }
        cible = element;
        remplir(element);
        bulle.hidden = false;
        placer(element);
    }

    function cacher() {
        cible = null;
        bulle.hidden = true;
    }

    document.addEventListener('pointerover', (evenement) => {
        const element = porteur(evenement.target);
        if (evenement.pointerType === POINTEUR_TACTILE || element === cible) {
            return;
        }
        if (element === null) {
            cacher();
            return;
        }
        montrer(element);
    });
    document.addEventListener('pointerout', (evenement) => {
        if (cible !== null && !cible.contains(evenement.relatedTarget)) {
            cacher();
        }
    });
    document.addEventListener('focusin', (evenement) => {
        const element = porteur(evenement.target);
        if (element !== null) {
            montrer(element);
        }
    });
    document.addEventListener('focusout', cacher);
    document.addEventListener('pointerdown', cacher);
    window.addEventListener('scroll', cacher, true);
    window.addEventListener('resize', cacher);
    document.addEventListener('page-rafraichie', cacher);
    document.addEventListener('DOMContentLoaded', () => {
        document.body.appendChild(bulle);
    });
})();
