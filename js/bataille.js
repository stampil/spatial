// The square keys of a battle window: each one shows its panel over the picture, or the picture again.
(function () {
    'use strict';

    const SELECTEUR_BATAILLE = '.fenetre-bataille';
    const SELECTEUR_TOUCHE = '[data-ouvre-volet]';
    const SELECTEUR_VOLET = '[data-volet]';
    const ENFONCEE = 'aria-pressed';

    document.addEventListener('click', (evenement) => {
        const touche = evenement.target.closest(SELECTEUR_BATAILLE + ' ' + SELECTEUR_TOUCHE);
        if (touche === null) {
            return;
        }
        const bataille = touche.closest(SELECTEUR_BATAILLE);
        const estOuvert = touche.getAttribute(ENFONCEE) === 'true';
        const voletVoulu = estOuvert ? null : touche.dataset.ouvreVolet;
        bataille.querySelectorAll(SELECTEUR_VOLET).forEach((volet) => {
            volet.hidden = volet.dataset.volet !== voletVoulu;
        });
        bataille.querySelectorAll(SELECTEUR_TOUCHE).forEach((autre) => {
            autre.setAttribute(ENFONCEE, String(autre.dataset.ouvreVolet === voletVoulu));
        });
        bataille.querySelector('.fenetre-bataille__vue').hidden = voletVoulu !== null;
    });
})();
