// A block split into sections shows one at a time, under its row of tabs.
window.Rubriques = (function () {
    'use strict';

    const SELECTEUR_BLOC = '[data-rubriques]';
    const SELECTEUR_NAVIGATION = '.onglets-fiche';
    const SELECTEUR_RUBRIQUE = '.rubrique';
    const ATTRIBUT_ACTIF = 'aria-current';
    const CLE_MEMOIRE = 'rubrique-';

    function rubriquesDe(bloc) {
        return Array.from(bloc.querySelectorAll(SELECTEUR_RUBRIQUE));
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

    function designeeParLAdresse(adresse) {
        return contenant(document.getElementById(decodeURIComponent(adresse.slice(1))));
    }

    function initialiser() {
        document.querySelectorAll(SELECTEUR_BLOC).forEach((bloc) => {
            const rubriques = rubriquesDe(bloc);
            const nomMemorise = window.Memoire.deLOnglet.lire(CLE_MEMOIRE + bloc.dataset.rubriques);
            const memorisee = rubriques.find((rubrique) => rubrique.dataset.rubrique === nomMemorise);
            ouvrir(memorisee || rubriques[0]);
        });
        const designee = designeeParLAdresse(location.hash);
        if (designee !== null) {
            ouvrir(designee);
        }
    }

    document.addEventListener('click', (evenement) => {
        const ancre = evenement.target.closest('a[href^="#"]');
        if (ancre === null) {
            return;
        }
        if (ancre.closest(SELECTEUR_NAVIGATION) !== null) {
            evenement.preventDefault();
            ouvrir(rubriquesDe(ancre.closest(SELECTEUR_BLOC)).find((rubrique) => rubrique.dataset.rubrique === ancre.dataset.rubrique));
            return;
        }
        const rubrique = designeeParLAdresse(ancre.hash);
        if (rubrique !== null) {
            ouvrir(rubrique);
        }
    });
    document.addEventListener('DOMContentLoaded', initialiser);
    document.addEventListener('page-rafraichie', initialiser);

    return {contenant: contenant, lien: lien, ouvrir: ouvrir};
})();
