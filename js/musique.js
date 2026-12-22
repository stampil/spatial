(function () {
    'use strict';

    const CLE_MUET = 'musique_muet';
    const CLE_POSITION = 'musique_position';
    const MUET = '1';
    const ACTIF = '0';
    const VOLUME = 0.4;
    const HAVE_METADATA = 1;
    const bouton = document.querySelector('.musique');
    // In the shell, the track plays in the top document so that changing page does not stop it.
    const documentDeLaPiste = window.frameElement === null ? document : window.parent.document;
    const piste = documentDeLaPiste.querySelector('.musique__piste');
    const memoire = window.Memoire.durable;
    let voulue = memoire.lire(CLE_MUET) !== MUET;

    function afficher() {
        bouton.setAttribute('aria-pressed', String(voulue));
    }

    function attendreInteraction() {
        function reprendre(evenement) {
            if (bouton.contains(evenement.target)) {
                return;
            }
            document.removeEventListener('pointerdown', reprendre);
            document.removeEventListener('keydown', reprendre);
            demarrer();
        }
        document.addEventListener('pointerdown', reprendre);
        document.addEventListener('keydown', reprendre);
    }

    function demarrer() {
        if (!voulue) {
            return;
        }
        piste.play().catch(attendreInteraction);
    }

    piste.volume = VOLUME;
    const position = parseFloat(memoire.lire(CLE_POSITION));
    if (piste.played.length === 0 && Number.isFinite(position)) {
        if (piste.readyState >= HAVE_METADATA) {
            piste.currentTime = position;
        } else {
            piste.addEventListener('loadedmetadata', function () {
                piste.currentTime = position;
            }, {once: true});
        }
    }

    bouton.addEventListener('click', function () {
        if (voulue && piste.paused) {
            demarrer();
            return;
        }
        voulue = !voulue;
        memoire.ecrire(CLE_MUET, voulue ? ACTIF : MUET);
        afficher();
        if (voulue) {
            demarrer();
        } else {
            piste.pause();
        }
    });

    window.addEventListener('pagehide', function () {
        memoire.ecrire(CLE_POSITION, piste.currentTime);
    });

    afficher();
    demarrer();
})();
