// Tells the server the player is here, and calls him to a battle that starts.
(function () {
    'use strict';

    const INTERVALLE = 6000;
    const appel = document.getElementById('appel');
    const enCours = document.getElementById('combat-en-cours');
    const minuteur = appel.querySelector('.appel__minuteur');
    const boutonPrendre = appel.querySelector('.appel__prendre');
    const boutonAuto = appel.querySelector('.appel__auto');
    const ACTION_COMMANDES = 'commandes';
    const ACTION_AUTO = 'auto';
    let combat = null;
    let echeance = 0;

    function adresseDuCombat() {
        return appel.dataset.page + '&id=' + combat.id;
    }

    function afficherCompte() {
        if (combat === null || !combat.attend) {
            return;
        }
        const secondes = Math.max(0, Math.ceil((echeance - Date.now()) / window.Duree.MILLISECONDES));
        minuteur.textContent = secondes + ' s';
        if (secondes === 0) {
            fermer();
        }
    }

    function fermer() {
        combat = null;
        appel.hidden = true;
    }

    function afficher() {
        const attend = combat !== null && combat.attend;
        const dejaOuvert = !appel.hidden;
        appel.hidden = !attend;
        enCours.hidden = combat === null || attend;
        if (combat === null) {
            return;
        }
        enCours.href = adresseDuCombat();
        if (attend) {
            appel.querySelector('.appel__lieu').textContent = combat.lieu;
            echeance = Date.now() + combat.secondes * window.Duree.MILLISECONDES;
            afficherCompte();
            if (!dejaOuvert) {
                boutonPrendre.focus();
            }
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
        setTimeout(demander, INTERVALLE);
    }

    async function repondre(action) {
        const corps = new URLSearchParams({[appel.dataset.cleJeton]: appel.dataset.jeton, action: action});
        await window.Requete.envoyer(appel.dataset.adresse + '?id=' + combat.id, corps);
    }

    boutonPrendre.addEventListener('click', async () => {
        const adresse = adresseDuCombat();
        try {
            await repondre(ACTION_COMMANDES);
            location.href = adresse;
        } catch (erreur) {
            window.Requete.signalerUnePanne();
        }
    });

    // Once both sides leave it to the AI the battle is over: the report waits on the next page.
    boutonAuto.addEventListener('click', async () => {
        try {
            await repondre(ACTION_AUTO);
            location.reload();
        } catch (erreur) {
            window.Requete.signalerUnePanne();
        }
    });

    setInterval(afficherCompte, window.Duree.MILLISECONDES);
    demander();
})();
