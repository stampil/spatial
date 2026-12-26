// The tools shared by the scripts of the pages.

// The browser may refuse its storage (private window): the game then does without it.
window.Memoire = (function () {
    'use strict';

    function creer(nomDuStockage) {
        return {
            lire: function (cle) {
                try {
                    return window[nomDuStockage].getItem(cle);
                } catch (erreur) {
                    return null;
                }
            },
            // Tells whether the value has been kept.
            ecrire: function (cle, valeur) {
                try {
                    window[nomDuStockage].setItem(cle, String(valeur));
                    return true;
                } catch (erreur) {
                    return false;
                }
            }
        };
    }

    return {durable: creer('localStorage'), deLOnglet: creer('sessionStorage')};
})();

window.Duree = (function () {
    'use strict';

    const MILLISECONDES = 1000;
    const SECONDES_PAR_MINUTE = 60;
    const SECONDES_PAR_HEURE = 3600;

    function deuxChiffres(nombre) {
        return String(nombre).padStart(2, '0');
    }

    // 75 gives 01:15, 3675 gives 1:01:15.
    function formater(duree) {
        const secondes = Math.max(0, Math.round(duree));
        const heures = Math.floor(secondes / SECONDES_PAR_HEURE);
        const minutes = Math.floor((secondes % SECONDES_PAR_HEURE) / SECONDES_PAR_MINUTE);
        const minutesEtSecondes = deuxChiffres(minutes) + ':' + deuxChiffres(secondes % SECONDES_PAR_MINUTE);
        if (heures === 0) {
            return minutesEtSecondes;
        }
        return heures + ':' + minutesEtSecondes;
    }

    return {MILLISECONDES: MILLISECONDES, SECONDES_PAR_MINUTE: SECONDES_PAR_MINUTE, formater: formater};
})();

// The spinner of a button whose action is on its way.
window.Occupation = (function () {
    'use strict';

    const CLASSE_ATTENTE = 'bouton--attente';
    const CLASSE_ENVELOPPE = 'bouton-attente';
    const CLASSE_SPINNER = 'bouton__spinner';
    const BALISE_SAISIE = 'INPUT';

    // An input holds no child: the spinner goes beside it, in a wrapper.
    function envelopper(saisie, spinner) {
        const enveloppe = document.createElement('span');
        enveloppe.className = CLASSE_ENVELOPPE;
        saisie.before(enveloppe);
        enveloppe.append(saisie, spinner);
    }

    function demarrer(noeud) {
        if (!noeud || noeud.dataset.occupe) {
            return;
        }
        const spinner = document.createElement('span');
        spinner.className = CLASSE_SPINNER;
        spinner.setAttribute('aria-hidden', 'true');
        spinner.style.color = getComputedStyle(noeud).color;
        noeud.dataset.occupe = '1';
        noeud.setAttribute('aria-busy', 'true');
        if (noeud.tagName === BALISE_SAISIE) {
            envelopper(noeud, spinner);
        } else {
            noeud.append(spinner);
        }
        noeud.classList.add(CLASSE_ATTENTE);
    }

    function liberer(noeud) {
        if (!noeud || !noeud.dataset.occupe) {
            return;
        }
        if (noeud.tagName === BALISE_SAISIE) {
            noeud.parentNode.replaceWith(noeud);
        } else {
            noeud.querySelector('.' + CLASSE_SPINNER).remove();
        }
        noeud.classList.remove(CLASSE_ATTENTE);
        noeud.removeAttribute('aria-busy');
        delete noeud.dataset.occupe;
    }

    return {demarrer: demarrer, liberer: liberer};
})();

// The requests to the game's server; a failure says what went wrong and where.
window.Requete = (function () {
    'use strict';

    const CAUSE_RESEAU = 'échec réseau';
    const CAUSE_STATUT = 'erreur HTTP ';
    const AVEC_LA_SESSION = 'same-origin';

    function echec(cause, adresse) {
        const url = new URL(adresse, location.href);
        return new Error(cause + ' sur ' + url.pathname + url.search);
    }

    async function demander(adresse, options) {
        let reponse;
        try {
            reponse = await fetch(adresse, options);
        } catch (erreur) {
            throw echec(CAUSE_RESEAU, adresse);
        }
        if (!reponse.ok) {
            throw echec(CAUSE_STATUT + reponse.status, reponse.url);
        }
        return reponse;
    }

    function lire(adresse) {
        return demander(adresse, {credentials: AVEC_LA_SESSION});
    }

    function envoyer(adresse, corps) {
        return demander(adresse, {method: 'POST', body: corps, credentials: AVEC_LA_SESSION});
    }

    // Asks the health light to check the server at once.
    function signalerUnePanne() {
        document.dispatchEvent(new Event('sante-verifier'));
    }

    return {lire: lire, envoyer: envoyer, signalerUnePanne: signalerUnePanne};
})();

// The sentences that keep the player company during a mission or an expedition.
window.Recit = (function () {
    'use strict';

    const INTERVALLE = 5000;
    const DUREE_FONDU = 300;
    const CLASSE_CACHE = 'recit--cache';
    const AUCUNE = {texte: '', revers: false};
    const dernieres = new WeakMap();

    function auHasard(liste) {
        return liste[Math.floor(Math.random() * liste.length)];
    }

    // Never the same sentence twice; a favourable outcome never tells two setbacks in a row.
    function suivante(recit, tirer, favorable) {
        const precedente = dernieres.get(recit) || AUCUNE;
        let phrase = tirer(recit);
        while (phrase.texte === precedente.texte || (favorable(recit) && phrase.revers && precedente.revers)) {
            phrase = tirer(recit);
        }
        dernieres.set(recit, phrase);
        return phrase.texte;
    }

    function ecrireEnFondu(recit, texte) {
        recit.classList.add(CLASSE_CACHE);
        window.setTimeout(() => {
            recit.textContent = texte;
            recit.classList.remove(CLASSE_CACHE);
        }, DUREE_FONDU);
    }

    function demarrer(selecteur, tirer, favorable) {
        function ecrireTout() {
            document.querySelectorAll(selecteur).forEach((recit) => {
                recit.textContent = suivante(recit, tirer, favorable);
            });
        }
        ecrireTout();
        document.addEventListener('page-rafraichie', ecrireTout);
        window.setInterval(() => {
            document.querySelectorAll(selecteur).forEach((recit) => {
                ecrireEnFondu(recit, suivante(recit, tirer, favorable));
            });
        }, INTERVALLE);
    }

    return {auHasard: auHasard, demarrer: demarrer};
})();
