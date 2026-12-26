(function () {
    'use strict';

    const SEUIL_VISIBLE = 0.15;
    // The same tile as the sparks in welcome.css: moved by a whole tile, they look the same.
    const COTE_DES_ETINCELLES = 560;
    const CLASSE_ANIMEE = 'frise--animee';
    const CLASSE_ETAPE_VISIBLE = 'frise__etape--visible';
    const CLASSE_DECOR_VISIBLE = 'decor--visible';
    const CLASSE_IMAGE_VISIBLE = 'decor__image--visible';
    const frise = document.querySelector('.frise');
    if (!frise || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }
    const fil = frise.querySelector('.frise__fil');
    const progression = frise.querySelector('.frise__progression');
    const annee = frise.querySelector('.frise__annee');
    const etapesDuFil = Array.from(fil.querySelectorAll('.frise__etape'));
    const etapes = Array.from(frise.querySelectorAll('.frise__etape'));
    const decor = document.querySelector('.decor');
    const etincelles = Array.from(decor.querySelectorAll('[data-vitesse]'));
    let imageDevant = decor.querySelector('.decor__image');
    let imageDerriere = decor.querySelector('.decor__image:nth-child(2)');
    let etapeMontree = null;
    let prevu = false;

    function anneeEn(parcouru, hauteurDuFil) {
        const reperes = etapesDuFil.map((etape) => {
            const noeud = etape.querySelector('.frise__noeud');
            return {place: etape.offsetTop + noeud.offsetTop, annee: Number(etape.dataset.annee)};
        });
        reperes.push({place: hauteurDuFil, annee: Number(fil.dataset.fin)});
        if (parcouru <= reperes[0].place) {
            return reperes[0].annee;
        }
        const rang = reperes.findIndex((repere) => repere.place >= parcouru);
        const avant = reperes[rang - 1];
        const apres = reperes[rang];
        const part = (parcouru - avant.place) / (apres.place - avant.place);
        return Math.round(avant.annee + part * (apres.annee - avant.annee));
    }

    function montrerLeDecor(etape) {
        decor.classList.toggle(CLASSE_DECOR_VISIBLE, etape !== null);
        if (etape === null || etape === etapeMontree) {
            return;
        }
        etapeMontree = etape;
        decor.dataset.ere = etape.dataset.ere;
        fil.dataset.ere = etape.dataset.ere;
        imageDerriere.style.backgroundImage = 'url("' + etape.querySelector('.frise__image').src + '")';
        imageDerriere.classList.add(CLASSE_IMAGE_VISIBLE);
        imageDevant.classList.remove(CLASSE_IMAGE_VISIBLE);
        [imageDevant, imageDerriere] = [imageDerriere, imageDevant];
    }

    function etapeRegardee() {
        const milieu = window.innerHeight / 2;
        const passees = etapes.filter((etape) => etape.getBoundingClientRect().top <= milieu);
        return passees.length > 0 ? passees[passees.length - 1] : null;
    }

    function animer() {
        prevu = false;
        const zone = fil.getBoundingClientRect();
        const parcouru = Math.min(zone.height, Math.max(0, window.innerHeight / 2 - zone.top));
        const anneeAtteinte = anneeEn(parcouru, zone.height);
        const etape = etapeRegardee();
        progression.style.height = parcouru + 'px';
        annee.textContent = anneeAtteinte;
        etincelles.forEach((couche) => {
            const decalage = (window.scrollY * Number(couche.dataset.vitesse)) % COTE_DES_ETINCELLES;
            couche.style.transform = 'translateY(' + (-decalage) + 'px)';
        });
        montrerLeDecor(etape);
    }

    function demander() {
        if (prevu) {
            return;
        }
        prevu = true;
        window.requestAnimationFrame(animer);
    }

    const observateur = new IntersectionObserver((entrees) => {
        entrees.forEach((entree) => {
            if (entree.isIntersecting) {
                entree.target.classList.add(CLASSE_ETAPE_VISIBLE);
                observateur.unobserve(entree.target);
            }
        });
    }, {threshold: SEUIL_VISIBLE});

    frise.classList.add(CLASSE_ANIMEE);
    etapes.forEach((etape) => {
        observateur.observe(etape);
    });
    window.addEventListener('scroll', demander, {passive: true});
    window.addEventListener('resize', demander);
    animer();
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
