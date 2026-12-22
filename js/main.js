window.Occupation = (function() {
    function demarrer(noeud) {
        if (!noeud || noeud.dataset.occupe) {
            return;
        }
        var spinner = document.createElement('span');
        spinner.className = 'bouton__spinner';
        spinner.setAttribute('aria-hidden', 'true');
        spinner.style.color = getComputedStyle(noeud).color;
        noeud.dataset.occupe = '1';
        noeud.setAttribute('aria-busy', 'true');
        if (noeud.tagName === 'INPUT') {
            var enveloppe = document.createElement('span');
            enveloppe.className = 'bouton-attente';
            noeud.parentNode.insertBefore(enveloppe, noeud);
            enveloppe.appendChild(noeud);
            enveloppe.appendChild(spinner);
        } else {
            noeud.appendChild(spinner);
        }
        noeud.classList.add('bouton--attente');
    }

    function liberer(noeud) {
        if (!noeud || !noeud.dataset.occupe) {
            return;
        }
        var enveloppe = noeud.parentNode;
        if (noeud.tagName === 'INPUT') {
            enveloppe.parentNode.insertBefore(noeud, enveloppe);
            enveloppe.remove();
        } else {
            noeud.querySelector('.bouton__spinner').remove();
        }
        noeud.classList.remove('bouton--attente');
        noeud.removeAttribute('aria-busy');
        delete noeud.dataset.occupe;
    }

    return {demarrer: demarrer, liberer: liberer};
})();

window.Requete = (function() {
    var CAUSE_RESEAU = 'échec réseau';
    var CAUSE_STATUT = 'erreur HTTP ';
    var SEPARATEUR_ADRESSE = ' sur ';

    function adresseCourte(adresse) {
        var url = new URL(adresse, location.href);
        return url.pathname + url.search;
    }

    function demander(adresse, options) {
        return fetch(adresse, options).catch(function() {
            throw new Error(CAUSE_RESEAU + SEPARATEUR_ADRESSE + adresseCourte(adresse));
        }).then(function(reponse) {
            if (!reponse.ok) {
                throw new Error(CAUSE_STATUT + reponse.status + SEPARATEUR_ADRESSE + adresseCourte(reponse.url));
            }
            return reponse;
        });
    }

    return {demander: demander};
})();

window.Recit = (function() {
    var INTERVALLE_MS = 5000;
    var FONDU_MS = 300;
    var CLASSE_CACHE = 'recit--cache';
    var dernieres = new WeakMap();

    function auHasard(liste) {
        return liste[Math.floor(Math.random() * liste.length)];
    }

    // A favourable outcome never tells two setbacks in a row.
    function suivante(recit, tirer, favorable) {
        var precedente = dernieres.get(recit) || {texte: '', revers: false};
        var tiree = tirer(recit);
        while (tiree.texte === precedente.texte || (favorable(recit) && tiree.revers && precedente.revers)) {
            tiree = tirer(recit);
        }
        dernieres.set(recit, tiree);
        return tiree.texte;
    }

    function raconter(selecteur, tirer, favorable, avecFondu) {
        document.querySelectorAll(selecteur).forEach(function(recit) {
            var texte = suivante(recit, tirer, favorable);
            if (!avecFondu) {
                recit.textContent = texte;
                return;
            }
            recit.classList.add(CLASSE_CACHE);
            window.setTimeout(function() {
                recit.textContent = texte;
                recit.classList.remove(CLASSE_CACHE);
            }, FONDU_MS);
        });
    }

    function demarrer(selecteur, tirer, favorable) {
        raconter(selecteur, tirer, favorable, false);
        document.addEventListener('page-rafraichie', function() {
            raconter(selecteur, tirer, favorable, false);
        });
        window.setInterval(function() {
            raconter(selecteur, tirer, favorable, true);
        }, INTERVALLE_MS);
    }

    return {auHasard: auHasard, demarrer: demarrer};
})();

$(function(){

    var DELAI_MESSAGE = 8000;
    var DELAI_RAFRAICHISSEMENT_MIN = 3000;
    var DELAI_AVANT_RECHARGEMENT = 3000;
    var CAUSE_PAGE = 'page illisible : ';
    var MESSAGE_ECHEC_ACTION_AVANT = 'Action non confirmée (';
    var MESSAGE_ECHEC_ACTION_APRES = ') : vérifiez le résultat avant de recommencer.';
    var MESSAGE_PAGE_NON_RAFRAICHIE_AVANT = 'Action effectuée, mais la page n\'a pas pu être rafraîchie (';
    var MESSAGE_PAGE_NON_RAFRAICHIE_APRES = ') : rechargement…';
    var MILLISECONDES = 1000;
    var SECONDES_MINUTE = 60;
    var MINUTES_HEURE = 60;
    var SECONDES_HEURE = 3600;
    var POURCENT = 100;
    var SELECTEURS_REMPLACES = ['main.md3-page', '.hud'];
    var SELECTEUR_RAPPORT = '.md3-dialog';
    var ID_CARTE = 'carte';
    var derniereMiseAJour = 0;
    var rafraichissementEnCours = null;

    // Countdowns follow the server's clock: on a phone set to another hour they would never end.
    function dateDuServeur(texte) {
        return new Date(texte.replace(/-/g, '/')).getTime();
    }

    function initialiserPage() {
        var decalage = Date.now() - dateDuServeur($('main.md3-page').attr('data-heure'));
        $('[data-countdown]').each(function() {
            var $this = $(this), finalDate = new Date(dateDuServeur($this.attr('data-countdown')) + decalage);
            $this.countdown(finalDate, function(event) {
                $this.html(event.strftime('%H:%M:%S'));
                if (event.strftime('%H:%M:%S') == '00:00:00') {
                    rafraichir();
                }
            });
        });
        $('.messages .md3-alert').each(function() {
            var message = $(this);
            message.on('click', function() {
                message.remove();
            });
            setTimeout(function() {
                message.remove();
            }, DELAI_MESSAGE);
        });
        $('.jauge[data-restant]').each(function() {
            $(this).data('debut', Date.now());
        });
        if (document.querySelector(SELECTEUR_RAPPORT) === null) {
            ouvrirEvenements();
        }
        restaurerReplis();
    }

    function ouvrirEvenements() {
        $('dialog[data-auto]').each(function() {
            if (!this.open) {
                this.showModal();
            }
        });
    }

    var CLE_REPLI = 'repli:';
    var REPLI_FERME = '1';
    var REPLI_OUVERT = '0';
    var REPLI_AFFICHER = 'Afficher';
    var REPLI_REDUIRE = 'Réduire';

    function appliquerRepli(bouton, replie) {
        $(bouton).closest('.panneau').toggleClass('panneau--replie', replie);
        bouton.setAttribute('aria-expanded', replie ? 'false' : 'true');
        bouton.setAttribute('aria-label', replie ? REPLI_AFFICHER : REPLI_REDUIRE);
    }

    function contientLaCibleDuTuto(panneau) {
        var cles = ($('main.md3-page').attr('data-tuto-cible') || '').split(' ');
        for (var i = 0; i < cles.length; i++) {
            if (cles[i] !== '' && panneau.find('[data-tuto~="' + cles[i] + '"]').length > 0) {
                return true;
            }
        }
        return false;
    }

    function restaurerReplis() {
        $('[data-repli]').each(function() {
            if (contientLaCibleDuTuto($(this).closest('.panneau'))) {
                appliquerRepli(this, false);
                this.hidden = true;
                return;
            }
            var replie = false;
            try {
                replie = localStorage.getItem(CLE_REPLI + this.getAttribute('data-repli')) === REPLI_FERME;
            } catch (erreur) {
            }
            appliquerRepli(this, replie);
        });
    }

    $(document).on('click', '[data-repli]', function() {
        var replie = this.getAttribute('aria-expanded') === 'true';
        appliquerRepli(this, replie);
        try {
            localStorage.setItem(CLE_REPLI + this.getAttribute('data-repli'), replie ? REPLI_FERME : REPLI_OUVERT);
        } catch (erreur) {
        }
    });

    function appliquerPage(html) {
        // The map draws itself once from its data: swapping its page in would leave it blank.
        if (document.getElementById(ID_CARTE)) {
            location.reload();
            return;
        }
        var page = new DOMParser().parseFromString(html, 'text/html');
        SELECTEURS_REMPLACES.forEach(function(selecteur) {
            var ancien = document.querySelector(selecteur);
            var nouveau = page.querySelector(selecteur);
            if (ancien && nouveau) {
                ancien.replaceWith(nouveau);
            }
        });
        initialiserPage();
        document.dispatchEvent(new Event('page-rafraichie'));
    }

    function saisieEnCours() {
        var actif = document.activeElement;
        return actif !== null && actif.matches('main.md3-page input, main.md3-page select, main.md3-page textarea');
    }

    function rafraichir(apresAction) {
        var attente = derniereMiseAJour + DELAI_RAFRAICHISSEMENT_MIN - Date.now();
        if (attente > 0) {
            setTimeout(rafraichir, attente);
            return Promise.resolve(null);
        }
        if (!apresAction && saisieEnCours()) {
            setTimeout(rafraichir, DELAI_RAFRAICHISSEMENT_MIN);
            return Promise.resolve(null);
        }
        if (rafraichissementEnCours) {
            return rafraichissementEnCours;
        }
        rafraichissementEnCours = window.Requete.demander(location.href, {credentials: 'same-origin'}).then(function(reponse) {
            return reponse.text();
        }).then(function(html) {
            try {
                appliquerPage(html);
            } catch (erreur) {
                throw new Error(CAUSE_PAGE + erreur.message);
            }
            return null;
        }).catch(function(erreur) {
            document.dispatchEvent(new Event('sante-verifier'));
            return erreur.message;
        }).finally(function() {
            rafraichissementEnCours = null;
            derniereMiseAJour = Date.now();
        });
        return rafraichissementEnCours;
    }

    function rafraichirMaintenant() {
        return (rafraichissementEnCours || Promise.resolve()).then(function() {
            derniereMiseAJour = 0;
            return rafraichir(true);
        });
    }

    function rafraichirApresAction() {
        return rafraichirMaintenant().then(function(cause) {
            if (cause === null) {
                return null;
            }
            return rafraichirMaintenant();
        });
    }

    function majCurseursNonNuls(formulaire) {
        var total = 0;
        $(formulaire).find('.curseur__piste').each(function() {
            total += Number(this.value);
        });
        $(formulaire).find(':submit').prop('disabled', total === 0);
    }

    function majCurseursModifies(formulaire) {
        var modifie = false;
        $(formulaire).find('.curseur__piste').each(function() {
            if (this.value !== this.defaultValue) {
                modifie = true;
            }
        });
        $(formulaire).find(':submit').prop('disabled', !modifie);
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

    function afficherErreur(texte) {
        var conteneur = $('.messages');
        if (conteneur.length === 0) {
            conteneur = $('<div class="messages" role="status" aria-live="polite"></div>').appendTo('main.md3-page');
        }
        var message = $('<div class="md3-alert md3-alert--error" role="alert"></div>').text(texte).appendTo(conteneur);
        message.on('click', function() {
            message.remove();
        });
        setTimeout(function() {
            message.remove();
        }, DELAI_MESSAGE);
    }

    function signalerEchecAction(formulaire, cause) {
        libererFormulaire(formulaire);
        afficherErreur(MESSAGE_ECHEC_ACTION_AVANT + cause + MESSAGE_ECHEC_ACTION_APRES);
    }

    function signalerPageNonRafraichie(cause) {
        afficherErreur(MESSAGE_PAGE_NON_RAFRAICHIE_AVANT + cause + MESSAGE_PAGE_NON_RAFRAICHIE_APRES);
        setTimeout(function() {
            location.reload();
        }, DELAI_AVANT_RECHARGEMENT);
    }

    $(document).on('submit', 'main form[method="POST"]:not([data-navigation])', function(evenement) {
        evenement.preventDefault();
        var formulaire = this;
        if (formulaire.dataset.occupe) {
            return;
        }
        var corps = new FormData(formulaire);
        var declencheur = evenement.originalEvent && evenement.originalEvent.submitter;
        if (declencheur && declencheur.name) {
            corps.append(declencheur.name, declencheur.value);
        }
        var principal = declencheur || $(formulaire).find(':submit').get(0);
        formulaire.dataset.occupe = '1';
        $(formulaire).data('principal', principal);
        $(formulaire).find(':submit').not(principal).prop('disabled', true);
        window.Occupation.demarrer(principal);
        window.Requete.demander(formulaire.getAttribute('action'), {method: 'POST', body: corps, credentials: 'same-origin'}).then(function() {
            return rafraichirApresAction();
        }).then(function(cause) {
            if (cause !== null) {
                signalerPageNonRafraichie(cause);
            }
        }).catch(function(erreur) {
            document.dispatchEvent(new Event('sante-verifier'));
            signalerEchecAction(formulaire, erreur.message);
        });
    });

    function majCreationFlotte(section) {
        var pret = section.find('.case-flotte input:checked').length >= section.data('minimum');
        section.find('[data-flotte-enregistrer]').prop('disabled', !pret);
    }

    $(document).on('click', '[data-flotte-creer]', function() {
        var section = $(this).closest('.panneau');
        section.addClass('flotte-creation').find('.case-flotte input').prop('checked', false);
        majCreationFlotte(section);
    });
    $(document).on('click', '[data-flotte-annuler]', function() {
        var section = $(this).closest('.panneau');
        section.removeClass('flotte-creation').find('.case-flotte input').prop('checked', false);
        majCreationFlotte(section);
    });
    $(document).on('change', '.case-flotte input', function() {
        majCreationFlotte($(this).closest('.panneau'));
    });

    $(document).on('click', '[data-bascule]', function() {
        $(this).closest('details.menu-plus').prop('open', false);
        var bloc = $(this).closest('[data-bloc]');
        var panneau = bloc.children('[data-panneau="' + $(this).data('bascule') + '"]');
        var ouvrir = panneau.prop('hidden');
        bloc.children('[data-panneau]').prop('hidden', true);
        bloc.find('[data-bascule]').attr('aria-expanded', 'false');
        panneau.prop('hidden', !ouvrir);
        $(this).attr('aria-expanded', ouvrir ? 'true' : 'false');
    });

    $(document).on('click', function(evenement) {
        $('details.menu-plus[open]').each(function() {
            if (!this.contains(evenement.target)) {
                this.open = false;
            }
        });
    });

    $(document).on('input', '.curseur__piste', function() {
        $(this).siblings('.curseur__valeur').val(this.value);
    });
    $(document).on('input', 'form[data-curseurs-non-nuls] .curseur__piste', function() {
        majCurseursNonNuls(this.form);
    });
    $(document).on('input', 'form[data-curseurs-modifies] .curseur__piste', function() {
        majCurseursModifies(this.form);
    });

    function placerCurseur(saisie, valeur) {
        var piste = $(saisie).siblings('.curseur__piste').get(0);
        piste.value = valeur;
        piste.dispatchEvent(new Event('input', {bubbles: true}));
    }

    // Typing replaces the count: appending to it ("3" then "0" gives 30) ends clamped back to the maximum.
    $(document).on('focus', '.curseur__valeur', function() {
        this.select();
    });
    $(document).on('input', '.curseur__valeur', function() {
        var valeur = Number(this.value);
        if (this.value !== '' && Number.isInteger(valeur) && valeur >= Number(this.min) && valeur <= Number(this.max)) {
            placerCurseur(this, valeur);
        }
    });
    $(document).on('change', '.curseur__valeur', function() {
        var valeur = Math.round(Number(this.value));
        if (this.value === '' || Number.isNaN(valeur)) {
            valeur = Number(this.min);
        }
        valeur = Math.min(Number(this.max), Math.max(Number(this.min), valeur));
        this.value = valeur;
        placerCurseur(this, valeur);
    });

    $(document).on('click', '[data-popin]', function() {
        document.getElementById($(this).data('popin')).showModal();
    });
    $(document).on('click', 'dialog.popin', function(evenement) {
        if (evenement.target === this) {
            this.close();
        }
    });

    function deuxChiffres(valeur) {
        return (valeur < 10 ? '0' : '') + valeur;
    }

    function formaterNombre(valeur) {
        return (valeur < 0 ? '-' : '') + String(Math.abs(valeur)).replace(/\B(?=(\d{3})+(?!\d))/g, ' ');
    }

    function avancerCredits() {
        $('.hud__element[data-credits]').each(function() {
            var element = $(this);
            if (!element.data('prochain')) {
                element.data('prochain', Date.now() + Number(element.data('dans')) * MILLISECONDES);
            }
            var prochain = element.data('prochain');
            if (Date.now() < prochain) {
                return;
            }
            var credits = Number(element.data('credits'));
            var reste = Number(element.data('reste'));
            var revenu = Number(element.data('revenu'));
            while (Date.now() >= prochain) {
                var total = revenu + reste;
                var gain = Math.trunc(total / MINUTES_HEURE);
                reste = total - gain * MINUTES_HEURE;
                credits = Math.max(credits + gain, 0);
                prochain += SECONDES_MINUTE * MILLISECONDES;
            }
            element.data({prochain: prochain, credits: credits, reste: reste});
            element.find('.hud__valeur').text(formaterNombre(credits));
            element.find('.hud__nom').text(credits > 1 ? element.data('plusieurs') : element.data('un'));
        });
    }

    function formaterDuree(secondes) {
        var heures = Math.floor(secondes / SECONDES_HEURE);
        var minutes = Math.floor((secondes % SECONDES_HEURE) / SECONDES_MINUTE);
        var reste = secondes % SECONDES_MINUTE;
        return (heures > 0 ? heures + ':' : '') + deuxChiffres(minutes) + ':' + deuxChiffres(reste);
    }

    setInterval(function() {
        $('.jauge[data-restant]').each(function() {
            var jauge = $(this);
            var ecoule = Math.floor((Date.now() - jauge.data('debut')) / MILLISECONDES);
            var duree = Number(jauge.data('duree'));
            var restant = Math.max(0, Number(jauge.data('restant')) - ecoule);
            var avancement = duree > 0 ? Math.min(POURCENT, Math.max(0, (duree - restant) * POURCENT / duree)) : POURCENT;
            jauge.find('.jauge__remplissage').css('width', avancement + '%');
            jauge.find('.jauge__valeur').text(formaterDuree(restant));
            if (restant === 0 && !jauge.data('termine')) {
                jauge.data('termine', true);
                rafraichir();
            }
        });
        avancerCredits();
    }, MILLISECONDES);

    document.addEventListener('rapports-termines', ouvrirEvenements);
    initialiserPage();

});
