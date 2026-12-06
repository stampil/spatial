(function () {
    'use strict';

    const SEUIL_VISIBLE = 0.15;
    const frise = document.querySelector('.frise');
    if (!frise || !('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }
    const couches = Array.from(document.querySelectorAll('.ciel [data-vitesse]'));
    const progression = frise.querySelector('.frise__progression');
    let prevu = false;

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

    function animer() {
        prevu = false;
        const defilement = window.scrollY;
        couches.forEach((couche) => {
            couche.style.backgroundPositionY = (-defilement * Number(couche.dataset.vitesse)) + 'px';
        });
        const zone = frise.getBoundingClientRect();
        const parcouru = Math.min(zone.height, Math.max(0, window.innerHeight / 2 - zone.top));
        progression.style.height = parcouru + 'px';
    }

    function demander() {
        if (prevu) {
            return;
        }
        prevu = true;
        window.requestAnimationFrame(animer);
    }

    window.addEventListener('scroll', demander, {passive: true});
    window.addEventListener('resize', demander);
    animer();
})();
