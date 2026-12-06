(function () {
    'use strict';

    const SEUIL_VISIBLE = 0.15;
    const PART_PARALLAXE_IMAGE = 30;
    const CENTRE_POURCENT = 50;
    const frise = document.querySelector('.frise');
    if (!frise || !('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }
    const couches = Array.from(document.querySelectorAll('.ciel [data-vitesse]'));
    const progression = frise.querySelector('.frise__progression');
    const images = Array.from(frise.querySelectorAll('.frise__image'));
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
        images.forEach((image) => {
            const cadre = image.getBoundingClientRect();
            if (cadre.bottom < 0 || cadre.top > window.innerHeight) {
                return;
            }
            const ecart = (cadre.top + cadre.height / 2 - window.innerHeight / 2) / window.innerHeight;
            const position = Math.min(100, Math.max(0, CENTRE_POURCENT + ecart * PART_PARALLAXE_IMAGE));
            image.style.backgroundPositionY = position + '%';
        });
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
