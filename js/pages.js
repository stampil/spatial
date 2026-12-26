// Nothing scrolls in a window: what does not fit goes on the next page, turned with two arrows.
window.Pages = (function () {
    'use strict';

    const SELECTEUR_ZONE = '.feuille [data-pages]';
    const SELECTEUR_FENETRE = '.feuille';
    const SELECTEUR_TITRE = 'h2';
    const CLASSE_BARRE = 'pages';
    const CLASSE_PAGE_UNIQUE = 'pages--unique';
    const LIBELLE_PRECEDENTE = 'Page précédente';
    const LIBELLE_SUIVANTE = 'Page suivante';
    const CHEVRON_PRECEDENT = '‹';
    const CHEVRON_SUIVANT = '›';
    // Widths are rounded to the pixel.
    const TOLERANCE = 2;
    const DELAI_MOLETTE = 300;

    const paginations = new WeakMap();
    // A refresh draws the content again: each part comes back at its page.
    const memoire = new Map();

    function cle(zone) {
        return zone.closest(SELECTEUR_FENETRE).dataset.fenetre + ' ' + zone.dataset.pages;
    }

    function creerFleche(libelle, chevron) {
        const bouton = document.createElement('button');
        bouton.type = 'button';
        bouton.className = 'pages__fleche';
        bouton.setAttribute('aria-label', libelle);
        const titre = document.createElement('span');
        titre.className = 'pages__titre';
        bouton.append(chevron, titre);
        return {bouton: bouton, titre: titre};
    }

    function creer(zone) {
        const barre = document.createElement('nav');
        barre.className = CLASSE_BARRE + ' ' + CLASSE_PAGE_UNIQUE;
        const precedente = creerFleche(LIBELLE_PRECEDENTE, CHEVRON_PRECEDENT);
        const suivante = creerFleche(LIBELLE_SUIVANTE, CHEVRON_SUIVANT);
        const courante = document.createElement('strong');
        courante.className = 'pages__courante';
        const rang = document.createElement('span');
        rang.className = 'pages__rang';
        const milieu = document.createElement('span');
        milieu.className = 'pages__milieu';
        milieu.append(courante, rang);
        barre.append(precedente.bouton, milieu, suivante.bouton);
        zone.after(barre);
        const pagination = {
            zone: zone,
            barre: barre,
            precedente: precedente,
            suivante: suivante,
            courante: courante,
            rang: rang,
            page: memoire.get(cle(zone)) || 0,
            nombre: 1,
            dernierTour: 0
        };
        precedente.bouton.addEventListener('click', () => aller(pagination, pagination.page - 1));
        suivante.bouton.addEventListener('click', () => aller(pagination, pagination.page + 1));
        zone.addEventListener('wheel', (evenement) => tournerALaMolette(pagination, evenement), {passive: false});
        zone.addEventListener('scrollend', () => redresser(pagination));
        paginations.set(zone, pagination);
        tailles.observe(zone);
        return pagination;
    }

    // From the start of a page to the start of the next one.
    function pas(zone) {
        return zone.clientWidth + parseFloat(getComputedStyle(zone).columnGap);
    }

    function compter(zone) {
        const ecart = pas(zone) - zone.clientWidth;
        return Math.ceil((zone.scrollWidth + ecart - TOLERANCE) / pas(zone));
    }

    function pageDe(zone, noeud) {
        const gauche = noeud.getBoundingClientRect().left - zone.getBoundingClientRect().left + zone.scrollLeft;
        return Math.floor((gauche + TOLERANCE) / pas(zone));
    }

    // A part longer than a page goes on under the title it started with.
    function titreDeLaPage(zone, page) {
        const titres = Array.from(zone.querySelectorAll(SELECTEUR_TITRE));
        const debut = titres.find((titre) => pageDe(zone, titre) === page);
        const titre = debut || titres.findLast((ancien) => pageDe(zone, ancien) < page);
        return titre === undefined ? '' : titre.textContent.trim();
    }

    function aller(pagination, page) {
        const zone = pagination.zone;
        pagination.page = page;
        memoire.set(cle(zone), page);
        zone.scrollLeft = page * pas(zone);
        pagination.rang.textContent = (page + 1) + ' / ' + pagination.nombre;
        pagination.precedente.bouton.disabled = page === 0;
        pagination.suivante.bouton.disabled = page === pagination.nombre - 1;
        const courant = titreDeLaPage(zone, page);
        pagination.courante.textContent = courant;
        annoncer(pagination.precedente, titreDeLaPage(zone, page - 1), courant);
        annoncer(pagination.suivante, titreDeLaPage(zone, page + 1), courant);
    }

    // An arrow names what it leads to, unless it is more of the same.
    function annoncer(fleche, titre, courant) {
        fleche.titre.textContent = titre === courant ? '' : titre;
    }

    // The bar takes room itself: the pages are counted again with it.
    function mesurer(pagination) {
        const zone = pagination.zone;
        pagination.barre.classList.add(CLASSE_PAGE_UNIQUE);
        if (zone.clientWidth === 0) {
            return;
        }
        pagination.nombre = compter(zone);
        if (pagination.nombre > 1) {
            pagination.barre.classList.remove(CLASSE_PAGE_UNIQUE);
            pagination.nombre = compter(zone);
        }
        aller(pagination, Math.min(pagination.page, pagination.nombre - 1));
    }

    function rafraichir() {
        document.querySelectorAll(SELECTEUR_ZONE).forEach((zone) => mesurer(paginations.get(zone) || creer(zone)));
    }

    // A swipe, or the focus of the keyboard, moves the content freely: it ends on a whole page.
    function redresser(pagination) {
        const page = Math.round(pagination.zone.scrollLeft / pas(pagination.zone));
        const auBout = pagination.zone.scrollLeft + pagination.zone.clientWidth >= pagination.zone.scrollWidth - TOLERANCE;
        aller(pagination, auBout ? pagination.nombre - 1 : page);
    }

    function tournerALaMolette(pagination, evenement) {
        if (pagination.nombre === 1) {
            return;
        }
        evenement.preventDefault();
        const page = pagination.page + Math.sign(evenement.deltaY);
        if (page < 0 || page >= pagination.nombre || evenement.timeStamp - pagination.dernierTour < DELAI_MOLETTE) {
            return;
        }
        pagination.dernierTour = evenement.timeStamp;
        aller(pagination, page);
    }

    function paginationAutour(noeud) {
        const zone = noeud.closest(SELECTEUR_ZONE);
        return zone === null ? undefined : paginations.get(zone);
    }

    function amener(noeud) {
        const pagination = paginationAutour(noeud);
        if (pagination !== undefined) {
            mesurer(pagination);
            aller(pagination, pageDe(pagination.zone, noeud));
        }
    }

    // What the player has to press to see an element: the arrow that leads to its page, or the element itself.
    function acces(noeud) {
        const pagination = paginationAutour(noeud);
        if (pagination === undefined) {
            return noeud;
        }
        const page = pageDe(pagination.zone, noeud);
        if (page > pagination.page) {
            return pagination.suivante.bouton;
        }
        return page < pagination.page ? pagination.precedente.bouton : noeud;
    }

    const tailles = new ResizeObserver((entrees) => entrees.forEach((entree) => mesurer(paginations.get(entree.target))));
    // A panel that opens or closes changes the number of pages.
    const ouvertures = new MutationObserver((changements) => {
        if (changements.some((changement) => changement.target.closest(SELECTEUR_ZONE) !== null)) {
            rafraichir();
        }
    });
    ouvertures.observe(document.body, {attributes: true, attributeFilter: ['hidden', 'open'], subtree: true});
    document.addEventListener('contenu-ajoute', rafraichir);

    return {rafraichir: rafraichir, amener: amener, acces: acces};
})();
