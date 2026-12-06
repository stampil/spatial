(function () {
    'use strict';

    const SEUIL_VISIBLE = 0.15;
    const frise = document.querySelector('.frise');
    if (!frise || !('IntersectionObserver' in window)) {
        return;
    }
    frise.classList.add('frise--animee');
    const observateur = new IntersectionObserver((entrees) => {
        entrees.forEach((entree) => {
            if (entree.isIntersecting) {
                entree.target.classList.add('frise__etape--visible');
                observateur.unobserve(entree.target);
            }
        });
    }, {threshold: SEUIL_VISIBLE});
    frise.querySelectorAll('.frise__etape').forEach((etape) => {
        observateur.observe(etape);
    });
})();
