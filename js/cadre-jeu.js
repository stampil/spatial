(function () {
    'use strict';

    const ADRESSE_JEU = document.currentScript.dataset.jeu;
    const PARAMETRE_CADRE = document.currentScript.dataset.parametre;
    const CADRE_ACTIF = document.currentScript.dataset.actif;

    // Asked for from inside the game frame (a reconnection there), a shell would nest a second frame and a second track.
    if (window.frameElement !== null) {
        location.replace(ADRESSE_JEU);
        return;
    }

    const jeu = document.createElement('iframe');
    jeu.className = 'cadre-jeu__page';
    jeu.title = document.title;
    jeu.src = ADRESSE_JEU;
    jeu.addEventListener('load', function () {
        const page = jeu.contentDocument;
        // The error page of an unreachable server belongs to no origin and cannot be read.
        if (page === null) {
            return;
        }
        const adresse = new URL(page.location.href);
        adresse.searchParams.set(PARAMETRE_CADRE, CADRE_ACTIF);
        history.replaceState(null, '', adresse);
        document.title = page.title;
    });
    document.body.append(jeu);
})();
