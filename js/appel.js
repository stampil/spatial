// Tells the server the player is here, and calls him to a battle that starts.
(function () {
    'use strict';

    const INTERVALLE = 6000;
    const appel = document.getElementById('appel');
    const enCours = document.getElementById('combat-en-cours');
    const SELECTEUR_PRENDRE = '.appel__prendre';
    const SELECTEUR_RESOUDRE = '.appel__resoudre';
    const POURCENT = 100;
    const ACTION_COMMANDES = 'commandes';
    const ACTION_RESOUDRE = 'resoudre';
    let combat = null;
    let echeance = 0;
    let delai = 0;
    let idMontre = null;
    let prochaineDemande = null;

    function adresseDuCombat() {
        return appel.dataset.page + '&id=' + combat.id;
    }

    function afficherCompte() {
        if (combat === null || !combat.attend) {
            return;
        }
        const secondes = Math.max(0, Math.ceil((echeance - Date.now()) / window.Duree.MILLISECONDES));
        appel.querySelector('.fenetre-bataille__secondes').textContent = secondes + ' s';
        appel.querySelector('.fenetre-bataille__reste').style.width = secondes / delai * POURCENT + '%';
        if (secondes === 0) {
            fermer();
        }
    }

    function fermer() {
        combat = null;
        appel.hidden = true;
    }

    // The same battle keeps its window, with the panel the player has opened in it.
    function montrerLaBataille() {
        if (combat.id === idMontre) {
            return;
        }
        idMontre = combat.id;
        delai = Math.max(1, combat.secondes);
        appel.innerHTML = combat.html;
        appel.querySelector(SELECTEUR_PRENDRE).focus();
    }

    function afficher() {
        const attend = combat !== null && combat.attend;
        appel.hidden = !attend;
        enCours.hidden = combat === null || attend;
        if (combat === null) {
            return;
        }
        enCours.href = adresseDuCombat();
        if (attend) {
            montrerLaBataille();
            echeance = Date.now() + combat.secondes * window.Duree.MILLISECONDES;
            afficherCompte();
        }
    }

    async function demander() {
        try {
            const reponse = await window.Requete.lire(appel.dataset.adresse);
            combat = (await reponse.json()).appel;
            afficher();
        } catch (erreur) {
            window.Requete.signalerUnePanne();
        }
        clearTimeout(prochaineDemande);
        prochaineDemande = setTimeout(demander, INTERVALLE);
    }

    async function repondre(action) {
        const corps = new URLSearchParams({[appel.dataset.cleJeton]: appel.dataset.jeton, action: action});
        await window.Requete.envoyer(appel.dataset.adresse + '?id=' + combat.id, corps);
    }

    async function prendre() {
        const adresse = adresseDuCombat();
        try {
            await repondre(ACTION_COMMANDES);
            location.href = adresse;
        } catch (erreur) {
            window.Requete.signalerUnePanne();
        }
    }

    // Once both sides leave it to the AI the battle is over: the report waits on the next page.
    async function resoudre() {
        try {
            await repondre(ACTION_RESOUDRE);
            location.reload();
        } catch (erreur) {
            window.Requete.signalerUnePanne();
        }
    }

    appel.addEventListener('click', (evenement) => {
        if (evenement.target.closest(SELECTEUR_PRENDRE)) {
            prendre();
        } else if (evenement.target.closest(SELECTEUR_RESOUDRE)) {
            resoudre();
        }
    });

    // An order may have started a battle: its window does not wait for the next round.
    document.addEventListener('page-rafraichie', demander);
    setInterval(afficherCompte, window.Duree.MILLISECONDES);
    demander();
})();
