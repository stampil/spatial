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
