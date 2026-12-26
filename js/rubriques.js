// A block split into sections shows one at a time, under its row of tabs.
window.Rubriques = (function () {
    'use strict';

    const SELECTEUR_BLOC = '[data-rubriques]';
    const SELECTEUR_NAVIGATION = '.onglets-fiche, .base__plan, .catalogue__choix, .camps__choix';
    const SELECTEUR_RUBRIQUE = SELECTEUR_BLOC + ' .rubrique';
    const SELECTEUR_FICHE = '.catalogue__fiche';
    const SELECTEUR_PANNEAU = '.panneau';
    const SELECTEUR_ATELIER = '.atelier';
    const SELECTEUR_FICHE_OUVERTE = SELECTEUR_FICHE + ':not([hidden])';
    const SELECTEUR_FENETRE = '.feuille';
    const ATTRIBUT_ACTIF = 'aria-current';
    const CLE_MEMOIRE = 'rubrique-';

    function rubriquesDe(bloc) {
        return Array.from(bloc.querySelectorAll(SELECTEUR_RUBRIQUE)).filter((rubrique) => rubrique.closest(SELECTEUR_BLOC) === bloc);
    }

    function contenant(noeud) {
        return noeud === null ? null : noeud.closest(SELECTEUR_RUBRIQUE);
    }

    function lien(rubrique) {
        const navigation = rubrique.closest(SELECTEUR_BLOC).querySelector(SELECTEUR_NAVIGATION);
        return navigation.querySelector('[data-rubrique="' + rubrique.dataset.rubrique + '"]');
    }

    function ouvrir(rubrique) {
        const bloc = rubrique.closest(SELECTEUR_BLOC);
        rubriquesDe(bloc).forEach((autre) => {
            autre.hidden = autre !== rubrique;
            lien(autre).toggleAttribute(ATTRIBUT_ACTIF, autre === rubrique);
        });
        window.Memoire.deLOnglet.ecrire(CLE_MEMOIRE + bloc.dataset.rubriques, rubrique.dataset.rubrique);
    }

    // A building stays under the row it was picked in, as long as its open sheet fits in the window.
    function amenerAtelier(atelier) {
        atelier.closest(SELECTEUR_BLOC).scrollIntoView({block: 'start'});
        const fiche = atelier.querySelector(SELECTEUR_FICHE_OUVERTE);
        if (fiche !== null) {
            fiche.scrollIntoView({block: 'nearest'});
        }
    }

    // The sheet of a catalogue comes up whole at the bottom of the window, a tab starts at its top,
    // and a panel stays under the row it was picked in. In a window nothing scrolls: the page of the choice shows.
    function amener(rubrique) {
        if (rubrique.closest(SELECTEUR_FENETRE) !== null) {
            window.Pages.amener(lien(rubrique));
        } else if (rubrique.matches(SELECTEUR_FICHE)) {
            rubrique.scrollIntoView({block: 'nearest'});
        } else if (rubrique.matches(SELECTEUR_ATELIER)) {
            amenerAtelier(rubrique);
        } else if (rubrique.matches(SELECTEUR_PANNEAU)) {
            rubrique.closest(SELECTEUR_BLOC).scrollIntoView({block: 'start'});
        } else if (rubrique.closest(SELECTEUR_PANNEAU) === null) {
            rubrique.scrollIntoView({block: 'start'});
        }
    }

    // A catalogue stands inside a tab: both have to open.
    function montrer(rubrique) {
        const parente = contenant(rubrique.closest(SELECTEUR_BLOC));
        if (parente !== null) {
            montrer(parente);
        }
        ouvrir(rubrique);
        amener(rubrique);
    }

    // The outermost closed section around an element, the one the player has to open first.
    function fermee(noeud) {
        let trouvee = null;
        for (let rubrique = contenant(noeud); rubrique !== null; rubrique = contenant(rubrique.parentElement)) {
            if (rubrique.hidden) {
                trouvee = rubrique;
            }
        }
        return trouvee;
    }

    // Two windows may hold the same names: a link opens what stands in its own window.
    function designeeParLAdresse(adresse, racine = document) {
        const nom = decodeURIComponent(adresse.slice(1));
        return nom === '' ? null : contenant(racine.querySelector('#' + CSS.escape(nom)));
    }

    function initialiser() {
        document.querySelectorAll(SELECTEUR_BLOC).forEach((bloc) => {
            const rubriques = rubriquesDe(bloc);
            const nomMemorise = window.Memoire.deLOnglet.lire(CLE_MEMOIRE + bloc.dataset.rubriques);
            const memorisee = rubriques.find((rubrique) => rubrique.dataset.rubrique === nomMemorise);
            ouvrir(memorisee || rubriques[0]);
        });
    }

    // The address names a section when the page opens; a refresh keeps the one the player has opened since.
    function ouvrirLaPage() {
        initialiser();
        const designee = designeeParLAdresse(location.hash);
        if (designee !== null) {
            montrer(designee);
        }
    }

    document.addEventListener('click', (evenement) => {
        const ancre = evenement.target.closest('a[href^="#"]');
        if (ancre === null) {
            return;
        }
        if (ancre.closest(SELECTEUR_NAVIGATION) !== null) {
            evenement.preventDefault();
            const choisie = rubriquesDe(ancre.closest(SELECTEUR_BLOC)).find((rubrique) => rubrique.dataset.rubrique === ancre.dataset.rubrique);
            ouvrir(choisie);
            amener(choisie);
            return;
        }
        const rubrique = designeeParLAdresse(ancre.hash, ancre.closest(SELECTEUR_FENETRE) || document);
        if (rubrique !== null) {
            montrer(rubrique);
        }
    });
    document.addEventListener('DOMContentLoaded', ouvrirLaPage);
    document.addEventListener('page-rafraichie', initialiser);
    document.addEventListener('contenu-ajoute', initialiser);

    return {contenant: contenant, fermee: fermee, lien: lien, montrer: montrer};
})();
