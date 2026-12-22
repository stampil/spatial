(function () {
    'use strict';

    const ADRESSE = document.currentScript.dataset.adresse;
    const INTERVALLE = 30000;
    const INTERVALLE_INJOIGNABLE = 5000;
    const SEUIL_LENT = 3000;
    const DELAI_MAX = 10000;
    const DUREE_RETABLI = 4000;
    const ETAT_OK = 'ok';
    const ETAT_LENT = 'lent';
    const ETAT_INJOIGNABLE = 'injoignable';
    const ETAT_INDETERMINE = 'indetermine';
    const STATUT_ERREUR_SERVEUR = 500;
    const MARQUE_OK = /"ok"\s*:\s*true/;
    const LIBELLES = {
        [ETAT_OK]: 'Serveur OK',
        [ETAT_LENT]: 'Serveur lent',
        [ETAT_INJOIGNABLE]: 'Serveur injoignable',
        [ETAT_INDETERMINE]: 'Santé indéterminée'
    };
    const ERREUR_DELAI = 'AbortError';
    const CAUSE_DELAI = 'délai de ' + (DELAI_MAX / window.Duree.MILLISECONDES) + ' s dépassé';
    const CAUSE_RESEAU = 'erreur réseau';
    const CAUSE_INATTENDUE = 'réponse inattendue (page intermédiaire de l’hébergeur ?)';
    const TEXTE_RETABLI = 'Connexion rétablie';

    const pastille = document.getElementById('sante');
    const bandeau = document.getElementById('sante-bandeau');
    let etat = null;
    let minuteur = null;
    let minuteurBandeau = null;
    let enCours = false;

    function afficher(nouvelEtat, cause) {
        const precedent = etat;
        etat = nouvelEtat;
        pastille.hidden = false;
        pastille.dataset.etat = nouvelEtat;
        if (cause) {
            pastille.dataset.infobulle = cause;
        } else {
            delete pastille.dataset.infobulle;
        }
        pastille.querySelector('.sante__texte').textContent = LIBELLES[nouvelEtat];
        clearTimeout(minuteurBandeau);
        if (nouvelEtat === ETAT_INJOIGNABLE) {
            annoncer('Le serveur ne répond plus (' + cause + '), nouvelle tentative…');
        } else if (precedent === ETAT_INJOIGNABLE) {
            annoncer(TEXTE_RETABLI);
            minuteurBandeau = setTimeout(() => {
                bandeau.hidden = true;
            }, DUREE_RETABLI);
        }
    }

    function annoncer(texte) {
        bandeau.textContent = texte;
        bandeau.hidden = false;
    }

    function programmer() {
        clearTimeout(minuteur);
        minuteur = setTimeout(mesurer, etat === ETAT_INJOIGNABLE ? INTERVALLE_INJOIGNABLE : INTERVALLE);
    }

    function juger(reponse, texte, duree) {
        if (reponse.status >= STATUT_ERREUR_SERVEUR) {
            afficher(ETAT_INJOIGNABLE, 'erreur serveur HTTP ' + reponse.status);
        } else if (!reponse.ok || !MARQUE_OK.test(texte)) {
            afficher(ETAT_INDETERMINE, CAUSE_INATTENDUE + ' : HTTP ' + reponse.status);
        } else if (duree > SEUIL_LENT) {
            afficher(ETAT_LENT);
        } else {
            afficher(ETAT_OK);
        }
    }

    async function interroger() {
        const debut = performance.now();
        const controle = new AbortController();
        const delai = setTimeout(() => controle.abort(), DELAI_MAX);
        try {
            const reponse = await fetch(ADRESSE, {cache: 'no-store', credentials: 'same-origin', signal: controle.signal});
            const texte = await reponse.text();
            juger(reponse, texte, performance.now() - debut);
        } catch (erreur) {
            afficher(ETAT_INJOIGNABLE, erreur.name === ERREUR_DELAI ? CAUSE_DELAI : CAUSE_RESEAU);
        } finally {
            clearTimeout(delai);
        }
    }

    async function mesurer() {
        clearTimeout(minuteur);
        if (enCours) {
            return;
        }
        if (!document.hidden) {
            enCours = true;
            await interroger();
            enCours = false;
        }
        programmer();
    }

    document.addEventListener('sante-verifier', mesurer);
    document.addEventListener('visibilitychange', () => {
        if (!document.hidden) {
            mesurer();
        }
    });
    mesurer();
})();
