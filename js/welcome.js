(function () {
    'use strict';

    const defile = document.querySelector('.frise__defile');
    if (!defile) {
        return;
    }
    const avant = document.querySelector('.frise__fleche--avant');
    const apres = document.querySelector('.frise__fleche--apres');

    function montrerLesFleches() {
        const reste = defile.scrollWidth - defile.clientWidth - defile.scrollLeft;
        avant.hidden = defile.scrollLeft < 1;
        apres.hidden = reste < 1;
    }

    function avancer(sens) {
        const doux = !window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        defile.scrollBy({left: sens * defile.clientWidth, behavior: doux ? 'smooth' : 'auto'});
    }

    avant.addEventListener('click', () => {
        avancer(-1);
    });
    apres.addEventListener('click', () => {
        avancer(1);
    });
    defile.addEventListener('scroll', montrerLesFleches, {passive: true});
    window.addEventListener('resize', montrerLesFleches);
    montrerLesFleches();
})();

(function () {
    'use strict';

    const DUREE_D_UNE_RECLAME = 6000;
    const CLASSE_VISIBLE = 'reclame--visible';
    const CLASSE_SORTANTE = 'reclame--sortante';
    const ecran = document.querySelector('.reclames');
    if (!ecran) {
        return;
    }
    const reclames = Array.from(ecran.querySelectorAll('.reclame'));
    let rang = 0;

    function estLue() {
        return ecran.matches(':hover') || ecran.querySelector(':focus-visible') !== null;
    }

    function passerALaSuivante() {
        if (estLue()) {
            return;
        }
        const suivante = (rang + 1) % reclames.length;
        reclames.forEach((reclame, i) => {
            reclame.classList.toggle(CLASSE_SORTANTE, i === rang);
            reclame.classList.toggle(CLASSE_VISIBLE, i === suivante);
        });
        rang = suivante;
    }

    window.setInterval(passerALaSuivante, DUREE_D_UNE_RECLAME);
})();
