$(function () {
    'use strict';

    const DELAI_MESSAGE = 8000;
    const DELAI_RAFRAICHISSEMENT_MIN = 1000;
    const DELAI_AVANT_RECHARGEMENT = 3000;
    const CAUSE_PAGE = 'page illisible : ';
    const MILLISECONDES = window.Duree.MILLISECONDES;
    const MILLISECONDES_PAR_MINUTE = window.Duree.SECONDES_PAR_MINUTE * MILLISECONDES;
    const MINUTES_PAR_HEURE = 60;
    const POURCENT = 100;
    const FORMAT_COMPTE_A_REBOURS = '%H:%M:%S';
    const COMPTE_A_REBOURS_FINI = '00:00:00';
    const SELECTEUR_PAGE = 'main.md3-page';
    const SELECTEURS_REMPLACES = [SELECTEUR_PAGE, '.hud', '.compteurs', '.onglet__ecran', '.officier', '.depeches', '#consignes', '#projection'];
    const SELECTEUR_PROJECTION_EN_COURS = 'body.projection-ouverte';
    const SELECTEUR_PANNEAU = '.panneau';
    const SELECTEUR_PISTE = '.curseur__piste';
    const SELECTEUR_NOMBRE = '.curseur__valeur';
    const SELECTEUR_CASES_FLOTTE = '.case-flotte input';
    const CLASSE_REPLIE = 'panneau--replie';
    const CLASSE_CREATION_FLOTTE = 'flotte-creation';
    const ID_CARTE = 'carte';
    const SELECTEUR_DONNEES_DE_LA_CARTE = '#carte-donnees';
    const SELECTEUR_MESSAGES = '.messages';
    const ATTRIBUTS_DE_PAGE = ['data-heure', 'data-tuto-cible', 'data-tuto-menu'];
    const CLE_REPLI = 'repli:';
    const REPLI_FERME = '1';
    const REPLI_OUVERT = '0';
    const REPLI_AFFICHER = 'Afficher';
    const REPLI_REDUIRE = 'Réduire';
    let derniereMiseAJour = 0;
    let rafraichissementEnCours = null;

    // ---- The page when it appears

    // Countdowns follow the server's clock: on a phone set to another hour they would never end.
    function dateDuServeur(texte) {
        return new Date(texte.replace(/-/g, '/')).getTime();
    }

    function lancerLesComptesARebours() {
        const decalage = Date.now() - dateDuServeur($(SELECTEUR_PAGE).attr('data-heure'));
        $('[data-countdown]').each(function () {
            const compte = $(this);
            const fin = new Date(dateDuServeur(compte.attr('data-countdown')) + decalage);
            compte.countdown(fin, (evenement) => {
                const restant = evenement.strftime(FORMAT_COMPTE_A_REBOURS);
                compte.html(restant);
                if (restant === COMPTE_A_REBOURS_FINI) {
                    rafraichir();
                }
            });
        });
        $('.jauge[data-restant]').each(function () {
            if ($(this).data('debut') === undefined) {
                $(this).data('debut', Date.now());
            }
        });
    }

    function faireDisparaitre(message) {
        message.on('click', () => message.remove());
        setTimeout(() => message.remove(), DELAI_MESSAGE);
    }

    function initialiserPage() {
        lancerLesComptesARebours();
        $('.messages .md3-alert').each(function () {
            faireDisparaitre($(this));
        });
        restaurerReplis();
    }

    // ---- The panels that fold

    function appliquerRepli(bouton, replie) {
        $(bouton).closest(SELECTEUR_PANNEAU).toggleClass(CLASSE_REPLIE, replie);
        bouton.setAttribute('aria-expanded', String(!replie));
        bouton.setAttribute('aria-label', replie ? REPLI_AFFICHER : REPLI_REDUIRE);
    }

    function contientLaCibleDuTuto(panneau) {
        const cles = ($(SELECTEUR_PAGE).attr('data-tuto-cible') || '').split(' ');
        return cles.some((cle) => cle !== '' && panneau.find('[data-tuto~="' + cle + '"]').length > 0);
    }

    function restaurerReplis() {
        $('[data-repli]').each(function () {
            if (contientLaCibleDuTuto($(this).closest(SELECTEUR_PANNEAU))) {
                appliquerRepli(this, false);
                this.hidden = true;
                return;
            }
            const memoire = window.Memoire.durable.lire(CLE_REPLI + this.getAttribute('data-repli'));
            appliquerRepli(this, memoire === REPLI_FERME);
        });
    }

    $(document).on('click', '[data-repli]', function () {
        const replie = this.getAttribute('aria-expanded') === 'true';
        appliquerRepli(this, replie);
        window.Memoire.durable.ecrire(CLE_REPLI + this.getAttribute('data-repli'), replie ? REPLI_FERME : REPLI_OUVERT);
    });

    // ---- Refreshing the page without reloading it

    // Counted from the opening of the page: the planet keeps turning, and does not come closer again.
    function poursuivreLesAnimations() {
        document.querySelector(SELECTEUR_PAGE).getAnimations({subtree: true}).forEach((animation) => {
            animation.startTime = 0;
        });
    }

    function remplacer(selecteurs, page) {
        selecteurs.forEach((selecteur) => {
            const ancien = document.querySelector(selecteur);
            const nouveau = page.querySelector(selecteur);
            if (ancien && nouveau) {
                ancien.replaceWith(nouveau);
            }
        });
    }

    // The map draws itself from its data: it stays in place, with what the player has open on it, and only gets fresh data.
    function actualiserLaCarte(page) {
        const actuelle = document.querySelector(SELECTEUR_PAGE);
        const nouvelle = page.querySelector(SELECTEUR_PAGE);
        const messages = nouvelle.querySelector(SELECTEUR_MESSAGES);
        if (messages !== null) {
            $(actuelle).find(SELECTEUR_MESSAGES).remove();
            actuelle.prepend(messages);
        }
        ATTRIBUTS_DE_PAGE.forEach((attribut) => {
            if (nouvelle.hasAttribute(attribut)) {
                actuelle.setAttribute(attribut, nouvelle.getAttribute(attribut));
            } else {
                actuelle.removeAttribute(attribut);
            }
        });
        remplacer([...SELECTEURS_REMPLACES.filter((selecteur) => selecteur !== SELECTEUR_PAGE), SELECTEUR_DONNEES_DE_LA_CARTE], page);
    }

    function appliquerPage(html) {
        const page = new DOMParser().parseFromString(html, 'text/html');
        const surLaCarte = document.getElementById(ID_CARTE) !== null;
        // Another page came back, the sign-in one for example.
        if (surLaCarte && page.getElementById(ID_CARTE) === null) {
            location.reload();
            return;
        }
        const defilement = document.querySelector(SELECTEUR_PAGE).scrollTop;
        if (surLaCarte) {
            actualiserLaCarte(page);
        } else {
            remplacer(SELECTEURS_REMPLACES, page);
        }
        initialiserPage();
        document.querySelector(SELECTEUR_PAGE).scrollTop = defilement;
        poursuivreLesAnimations();
        document.dispatchEvent(new Event('page-rafraichie'));
    }

    function saisieEnCours() {
        const actif = document.activeElement;
        return actif !== null && actif.matches('main.md3-page input, main.md3-page select, main.md3-page textarea');
    }

    // A refresh replaces the page: it would wipe a battle report being played, or what the player is typing.
    function joueurOccupe() {
        return saisieEnCours() || document.querySelector(SELECTEUR_PROJECTION_EN_COURS) !== null;
    }

    // Gives null when the page is up to date, or the cause of the failure.
    async function chargerLaPage() {
        try {
            const reponse = await window.Requete.lire(location.href);
            const html = await reponse.text();
            try {
                appliquerPage(html);
            } catch (erreur) {
                throw new Error(CAUSE_PAGE + erreur.message);
            }
            return null;
        } catch (erreur) {
            window.Requete.signalerUnePanne();
            return erreur.message;
        } finally {
            rafraichissementEnCours = null;
            derniereMiseAJour = Date.now();
        }
    }

    function rafraichir(apresAction) {
        const attente = derniereMiseAJour + DELAI_RAFRAICHISSEMENT_MIN - Date.now();
        if (attente > 0) {
            setTimeout(rafraichir, attente);
            return Promise.resolve(null);
        }
        if (!apresAction && joueurOccupe()) {
            setTimeout(rafraichir, DELAI_RAFRAICHISSEMENT_MIN);
            return Promise.resolve(null);
        }
        if (rafraichissementEnCours === null) {
            rafraichissementEnCours = chargerLaPage();
        }
        return rafraichissementEnCours;
    }

    async function rafraichirMaintenant() {
        await rafraichissementEnCours;
        derniereMiseAJour = 0;
        return rafraichir(true);
    }

    // The action is done: a page that fails to come gets a second chance.
    async function rafraichirApresAction() {
        const cause = await rafraichirMaintenant();
        if (cause === null) {
            return null;
        }
        return rafraichirMaintenant();
    }

    // ---- The actions, sent without leaving the page

    function afficherErreur(texte) {
        let conteneur = $(SELECTEUR_MESSAGES);
        if (conteneur.length === 0) {
            conteneur = $('<div class="messages" role="status" aria-live="polite"></div>').appendTo(SELECTEUR_PAGE);
        }
        faireDisparaitre($('<div class="md3-alert md3-alert--error" role="alert"></div>').text(texte).appendTo(conteneur));
    }

    function annoncerUnEchec(cause) {
        afficherErreur('Action non confirmée (' + cause + ') : vérifiez le résultat avant de recommencer.');
    }

    function occuperFormulaire(formulaire, principal) {
        formulaire.dataset.occupe = '1';
        $(formulaire).data('principal', principal);
        $(formulaire).find(':submit').not(principal).prop('disabled', true);
        window.Occupation.demarrer(principal);
    }

    function libererFormulaire(formulaire) {
        $(formulaire).find(':submit').prop('disabled', false);
        if (formulaire.hasAttribute('data-curseurs-non-nuls')) {
            majCurseursNonNuls(formulaire);
        }
        if (formulaire.hasAttribute('data-curseurs-modifies')) {
            majCurseursModifies(formulaire);
        }
        window.Occupation.liberer($(formulaire).data('principal'));
        delete formulaire.dataset.occupe;
    }

    async function envoyerFormulaire(formulaire, corps) {
        try {
            await window.Requete.envoyer(formulaire.getAttribute('action'), corps);
        } catch (erreur) {
            window.Requete.signalerUnePanne();
            libererFormulaire(formulaire);
            annoncerUnEchec(erreur.message);
            return;
        }
        const cause = await rafraichirApresAction();
        if (cause !== null) {
            afficherErreur('Action effectuée, mais la page n\'a pas pu être rafraîchie (' + cause + ') : rechargement…');
            setTimeout(() => location.reload(), DELAI_AVANT_RECHARGEMENT);
        }
    }

    $(document).on('submit', 'main form[method="POST"]:not([data-navigation]), #consignes form:not([data-navigation])', function (evenement) {
        evenement.preventDefault();
        if (this.dataset.occupe) {
            return;
        }
        const corps = new FormData(this);
        const declencheur = evenement.originalEvent && evenement.originalEvent.submitter;
        if (declencheur && declencheur.name) {
            corps.append(declencheur.name, declencheur.value);
        }
        occuperFormulaire(this, declencheur || $(this).find(':submit').get(0));
        envoyerFormulaire(this, corps);
    });

    // ---- Gathering ships into a fleet

    function majCreationFlotte(panneau) {
        const pret = panneau.find(SELECTEUR_CASES_FLOTTE + ':checked').length >= panneau.data('minimum');
        panneau.find('[data-flotte-enregistrer]').prop('disabled', !pret);
    }

    function basculerCreationFlotte(bouton, active) {
        const panneau = $(bouton).closest(SELECTEUR_PANNEAU);
        panneau.toggleClass(CLASSE_CREATION_FLOTTE, active);
        panneau.find(SELECTEUR_CASES_FLOTTE).prop('checked', false);
        majCreationFlotte(panneau);
    }

    $(document).on('click', '[data-flotte-creer]', function () {
        basculerCreationFlotte(this, true);
    });
    $(document).on('click', '[data-flotte-annuler]', function () {
        basculerCreationFlotte(this, false);
    });
    $(document).on('change', SELECTEUR_CASES_FLOTTE, function () {
        majCreationFlotte($(this).closest(SELECTEUR_PANNEAU));
    });

    // ---- The menus and the windows

    $(document).on('click', '[data-bascule]', function () {
        $(this).closest('details.menu-plus').prop('open', false);
        const bloc = $(this).closest('[data-bloc]');
        const panneau = bloc.children('[data-panneau="' + $(this).data('bascule') + '"]');
        const ouvrir = panneau.prop('hidden');
        bloc.children('[data-panneau]').prop('hidden', true);
        bloc.find('[data-bascule]').attr('aria-expanded', 'false');
        panneau.prop('hidden', !ouvrir);
        $(this).attr('aria-expanded', String(ouvrir));
    });

    $(document).on('click', (evenement) => {
        $('details.menu-plus[open]').each(function () {
            if (!this.contains(evenement.target)) {
                this.open = false;
            }
        });
    });

    $(document).on('click', '[data-popin]', function () {
        document.getElementById($(this).data('popin')).showModal();
    });
    $(document).on('click', 'dialog.popin', function (evenement) {
        if (evenement.target === this) {
            this.close();
        }
    });

    // ---- The sliders and the number beside them

    function majCurseursNonNuls(formulaire) {
        const total = $(formulaire).find(SELECTEUR_PISTE).get().reduce((somme, piste) => somme + Number(piste.value), 0);
        $(formulaire).find(':submit').prop('disabled', total === 0);
    }

    function majCurseursModifies(formulaire) {
        const modifie = $(formulaire).find(SELECTEUR_PISTE).get().some((piste) => piste.value !== piste.defaultValue);
        $(formulaire).find(':submit').prop('disabled', !modifie);
    }

    function placerCurseur(saisie, valeur) {
        const piste = $(saisie).siblings(SELECTEUR_PISTE).get(0);
        piste.value = valeur;
        piste.dispatchEvent(new Event('input', {bubbles: true}));
    }

    $(document).on('input', SELECTEUR_PISTE, function () {
        $(this).siblings(SELECTEUR_NOMBRE).val(this.value);
    });
    $(document).on('input', 'form[data-curseurs-non-nuls] ' + SELECTEUR_PISTE, function () {
        majCurseursNonNuls(this.form);
    });
    $(document).on('input', 'form[data-curseurs-modifies] ' + SELECTEUR_PISTE, function () {
        majCurseursModifies(this.form);
    });

    // Typing replaces the count: appending to it ("3" then "0" gives 30) ends clamped back to the maximum.
    $(document).on('focus', SELECTEUR_NOMBRE, function () {
        this.select();
    });
    $(document).on('input', SELECTEUR_NOMBRE, function () {
        const valeur = Number(this.value);
        const permise = valeur >= Number(this.min) && valeur <= Number(this.max);
        if (this.value !== '' && Number.isInteger(valeur) && permise) {
            placerCurseur(this, valeur);
        }
    });
    $(document).on('change', SELECTEUR_NOMBRE, function () {
        let valeur = Math.round(Number(this.value));
        if (this.value === '' || Number.isNaN(valeur)) {
            valeur = Number(this.min);
        }
        valeur = Math.min(Number(this.max), Math.max(Number(this.min), valeur));
        this.value = valeur;
        placerCurseur(this, valeur);
    });

    // ---- The clock: every second, the credits and the gauges move without asking the server

    // Thousands are separated by a space: 12345 gives 12 345.
    function formaterNombre(valeur) {
        return String(valeur).replace(/\B(?=(\d{3})+(?!\d))/g, ' ');
    }

    // The server pays an hourly income minute by minute and keeps what does not make a whole credit.
    function verserUneMinute(compte) {
        const du = compte.revenu + compte.reste;
        const gain = Math.trunc(du / MINUTES_PAR_HEURE);
        compte.reste = du - gain * MINUTES_PAR_HEURE;
        compte.credits = Math.max(compte.credits + gain, 0);
        compte.prochain += MILLISECONDES_PAR_MINUTE;
    }

    function avancerCredits() {
        $('.hud__element[data-credits]').each(function () {
            const element = $(this);
            if (!element.data('prochain')) {
                element.data('prochain', Date.now() + Number(element.data('dans')) * MILLISECONDES);
            }
            if (Date.now() < element.data('prochain')) {
                return;
            }
            const compte = {
                credits: Number(element.data('credits')),
                reste: Number(element.data('reste')),
                revenu: Number(element.data('revenu')),
                prochain: element.data('prochain')
            };
            while (Date.now() >= compte.prochain) {
                verserUneMinute(compte);
            }
            element.data(compte);
            element.find('.hud__valeur').text(formaterNombre(compte.credits));
        });
    }

    function avancement(ecoule, duree) {
        if (duree <= 0) {
            return POURCENT;
        }
        return Math.min(POURCENT, Math.max(0, ecoule * POURCENT / duree));
    }

    function avancerJauges() {
        $('.jauge[data-restant]').each(function () {
            const jauge = $(this);
            const ecoule = Math.floor((Date.now() - jauge.data('debut')) / MILLISECONDES);
            const duree = Number(jauge.data('duree'));
            const restant = Math.max(0, Number(jauge.data('restant')) - ecoule);
            jauge.find('.jauge__remplissage').css('width', avancement(duree - restant, duree) + '%');
            jauge.find('.jauge__valeur').text(window.Duree.formater(restant));
            if (restant === 0 && !jauge.data('termine')) {
                jauge.data('termine', true);
                rafraichir();
            }
        });
    }

    setInterval(() => {
        avancerJauges();
        avancerCredits();
    }, MILLISECONDES);

    document.addEventListener('contenu-ajoute', () => {
        lancerLesComptesARebours();
        restaurerReplis();
    });
    document.addEventListener('page-a-rafraichir', () => rafraichir());
    document.addEventListener('action-faite', () => rafraichirApresAction());
    document.addEventListener('action-echouee', (evenement) => annoncerUnEchec(evenement.detail));
    initialiserPage();
});
