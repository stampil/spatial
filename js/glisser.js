// Drag and drop, with the mouse or the finger: what the player takes follows the pointer to the planet that lights up under it.
window.Glisser = (function () {
    'use strict';

    const SEUIL = 8;
    const BOUTON_PRINCIPAL = 0;
    const SELECTEUR_POIGNEE = '[data-glisser]';
    const SELECTEUR_CIBLE = '[data-planete]';
    const CLASSE_FANTOME = 'fantome';
    const CLASSE_TEXTE = 'fantome__texte';
    const CLASSE_REFUS = 'fantome__texte--refus';
    const CLASSE_VISEE = 'visee';
    const CLASSE_EN_COURS = 'glisser';
    const meneurs = [];
    let prise = null;

    // A leader says what he takes in charge, whether it may leave, and what to do over a planet and on the drop.
    function confier(meneur) {
        meneurs.push(meneur);
    }

    function prendre(evenement) {
        const poignee = evenement.target.closest(SELECTEUR_POIGNEE);
        if (poignee === null || prise !== null || evenement.button !== BOUTON_PRINCIPAL) {
            return;
        }
        const meneur = meneurs.find((candidat) => poignee.matches(candidat.selecteur));
        if (!meneur.libre()) {
            return;
        }
        prise = {
            poignee: poignee,
            meneur: meneur,
            depart: Number(poignee.dataset.glisser),
            pointeur: evenement.pointerId,
            x: evenement.clientX,
            y: evenement.clientY,
            fantome: null,
            cible: null
        };
        document.addEventListener('pointermove', tirer);
        document.addEventListener('pointerup', poser);
        document.addEventListener('pointercancel', lacher);
    }

    function creerLeFantome() {
        prise.fantome = document.createElement('div');
        prise.fantome.className = CLASSE_FANTOME;
        const texte = document.createElement('span');
        texte.className = CLASSE_TEXTE;
        prise.fantome.append(prise.poignee.firstElementChild.cloneNode(true), texte);
        document.body.append(prise.fantome);
        document.body.classList.add(CLASSE_EN_COURS);
    }

    // What the ghost says beside the pointer; an answer that comes once it has left the planet is lost.
    function dire(cible, texte, refus) {
        if (prise === null || prise.cible !== cible) {
            return;
        }
        const etiquette = prise.fantome.querySelector('.' + CLASSE_TEXTE);
        etiquette.textContent = texte;
        etiquette.classList.toggle(CLASSE_REFUS, refus);
    }

    // The planet it leaves is not a destination, whatever shows it.
    function cibleSous(evenement) {
        const element = document.elementFromPoint(evenement.clientX, evenement.clientY);
        const cible = element === null ? null : element.closest(SELECTEUR_CIBLE);
        return cible === null || Number(cible.dataset.planete) === prise.depart ? null : cible;
    }

    function viser(cible) {
        if (cible === prise.cible) {
            return;
        }
        if (prise.cible !== null) {
            prise.cible.classList.remove(CLASSE_VISEE);
        }
        prise.cible = cible;
        dire(cible, '', false);
        if (cible !== null) {
            cible.classList.add(CLASSE_VISEE);
            prise.meneur.survoler(prise.poignee, cible, (texte, refus) => dire(cible, texte, refus));
        }
    }

    function tirer(evenement) {
        if (evenement.pointerId !== prise.pointeur) {
            return;
        }
        if (prise.fantome === null) {
            if (Math.hypot(evenement.clientX - prise.x, evenement.clientY - prise.y) <= SEUIL) {
                return;
            }
            creerLeFantome();
        }
        prise.fantome.style.left = evenement.clientX + 'px';
        prise.fantome.style.top = evenement.clientY + 'px';
        viser(cibleSous(evenement));
    }

    function poser(evenement) {
        if (evenement.pointerId !== prise.pointeur) {
            return;
        }
        const posee = prise;
        lacher();
        if (posee.fantome === null) {
            return;
        }
        ignorerLeProchainClic();
        posee.meneur.poser(posee.poignee, posee.cible);
    }

    function lacher() {
        document.removeEventListener('pointermove', tirer);
        document.removeEventListener('pointerup', poser);
        document.removeEventListener('pointercancel', lacher);
        if (prise.fantome !== null) {
            prise.fantome.remove();
        }
        if (prise.cible !== null) {
            prise.cible.classList.remove(CLASSE_VISEE);
        }
        document.body.classList.remove(CLASSE_EN_COURS);
        prise = null;
    }

    // The browser sends a click after the drag when it ends where it began.
    function ignorerLeProchainClic() {
        const ignorer = (evenement) => {
            evenement.preventDefault();
            evenement.stopPropagation();
        };
        document.addEventListener('click', ignorer, {capture: true, once: true});
        setTimeout(() => document.removeEventListener('click', ignorer, {capture: true}), 0);
    }

    document.addEventListener('pointerdown', prendre);
    // The browser would drag the picture or the link by itself.
    document.addEventListener('dragstart', (evenement) => {
        if (evenement.target.closest(SELECTEUR_POIGNEE) !== null) {
            evenement.preventDefault();
        }
    });

    return {confier: confier};
})();
