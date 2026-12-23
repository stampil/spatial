// The battle screen: it shows, one after the other, what the server says has been played, and sends the player's orders.
(function () {
    'use strict';

    const racine = document.getElementById('combat');
    const scene = racine.querySelector('.combat__scene');
    const calque = racine.querySelector('.combat__effets');
    const file = racine.querySelector('.combat__file');
    const annonce = racine.querySelector('.combat__annonce');
    const viseur = racine.querySelector('.combat__viseur');
    const batiments = [...racine.querySelectorAll('.batiment')];
    const fin = racine.querySelector('.combat__fin');
    const avis = document.querySelector('.combat-recit__avis');
    const recit = document.querySelector('.combat-recit__lignes');
    const boutonsOrdres = document.querySelector('.combat-ordres');
    const equipe = document.querySelector('.combat-equipe');
    const boutonRetraite = document.querySelector('.combat-commandes__retraite');
    const boutonAuto = document.querySelector('.combat-commandes__auto');
    const boutonPasser = document.querySelector('.combat-commandes__passer');

    const CLASSE_SOL = 'combat--sol';
    const CLASSE_CHEZ_MOI = 'combat--chez-moi';
    const AU_SOL = racine.classList.contains(CLASSE_SOL);
    const DEFENSEUR = 'defenseur';
    const GENRE_ORDRE = 'ordre';
    const GENRE_RENFORT = 'renfort';
    const ORDRE_ATTAQUE = 'attaque';
    const ORDRE_SPECIAL = 'special';
    const ORDRE_RETRAITE = 'retraite';
    const ACTION_COMMANDES = 'commandes';
    const ACTION_AUTO = 'auto';
    const ACTION_ORDRE = 'ordre';
    const COMMANDE_JOUEUR = 'joueur';
    const EFFET_BOUCLIER = 'bouclier';
    const EFFET_COQUE = 'coque';
    const EFFET_DESTRUCTION = AU_SOL ? 'destruction-sol' : 'destruction';
    const EFFET_IMPACT_SOL = 'impact-sol';
    const EFFET_SOIN = 'soin';
    const TITRES = {victoire: 'Victoire', defaite: 'Défaite', retraite: 'Retraite', egalite: 'Égalité'};
    const ICONES = {
        attaque: 'M12 2v5M12 17v5M2 12h5M17 12h5M12 7a5 5 0 1 0 0 10a5 5 0 0 0 0-10',
        special: 'M12 1.5l2.4 6.3L20.5 5l-2.8 6 4.8 3-5.8 1L17 21l-5-4-5 4 .3-6-5.8-1 4.8-3-2.8-6 6.1 2.8z',
        defense: 'M12 2.5l8 3v6c0 5-3.4 8.4-8 10c-4.6-1.6-8-5-8-10v-6z',
        reparation: AU_SOL
            ? 'M9 3h6v6h6v6h-6v6H9v-6H3V9h6z'
            : 'M20.5 7.5a5 5 0 0 1-6.6 5L6.8 19.6a2.2 2.2 0 0 1-3.1-3.1l7.1-7.1a5 5 0 0 1 6.3-6.3l-3 3 .7 2.7 2.7.7z'
    };

    // Milliseconds; a whole event must stay under the two seconds the server grants it.
    const DUREE_AVANCE = 260;
    const DUREE_VOL = 380;
    const DUREE_CHOC = 900;
    const DUREE_ENTRE_COUPS = 140;
    const DUREE_ENTRE_TRAITS = 60;
    const DUREE_PAUSE = 160;
    const DUREE_ARRIVEE = 700;
    const ATTENTE_ADVERSAIRE = 1500;
    const ATTENTE_PANNE = 4000;
    const MARGE_ECHEANCE = 500;

    const EVENEMENTS_REJOUES = 12;
    const PLACES_DE_LA_FILE = 7;
    const LIGNES_DU_RECIT = 2;
    const TRAITS_PAR_TIR = 3;
    const ECART_DES_TRAITS = 5;
    const LIGNES_EN_LARGEUR = 4;
    const LIGNES_EN_HAUTEUR = 5;
    const ECART_DES_NOMBRES = 30;
    const DEPASSEMENT_DU_RATE = AU_SOL ? 1.1 : 1.7;
    const TAILLE_MINIMUM = 0.45;
    const PART_CRITIQUE = 0.35;
    const PERCENT = 100;
    const DEGRES_PAR_RADIAN = 180 / Math.PI;

    const unites = new Map();
    let dernierEvenement = 0;
    let premierAffichage = true;
    let passe = false;
    let monCote = null;
    let ecran = null;
    let ordreEnCours = null;
    let prochainEnvoi = null;
    let reveiller = null;
    let finDuTour = null;

    function creer(nom, classe, texte) {
        const element = document.createElement(nom);
        element.className = classe;
        if (texte !== undefined) {
            element.textContent = texte;
        }
        return element;
    }

    function pause(duree) {
        if (passe) {
            return Promise.resolve();
        }
        return new Promise((resoudre) => {
            setTimeout(resoudre, duree);
        });
    }

    function part(valeur, maximum) {
        return maximum === 0 ? 0 : Math.max(0, valeur) * PERCENT / maximum;
    }

    // ---- The units on the scene

    function creerUnite(combattant) {
        const element = creer('button', 'unite');
        element.type = 'button';
        element.disabled = true;
        element.classList.add(combattant.cote === monCote ? 'unite--moi' : 'unite--adverse');
        const corps = creer('span', 'unite__corps');
        corps.innerHTML = combattant.visuel;
        corps.append(creer('span', 'unite__fumee'));
        const etiquette = creer('span', 'unite__etiquette');
        const nom = creer('span', 'unite__nom');
        const bouclier = creer('span', 'unite__jauge unite__jauge--bouclier');
        const coque = creer('span', 'unite__jauge unite__jauge--coque');
        bouclier.append(creer('span', 'unite__niveau'));
        coque.append(creer('span', 'unite__niveau'));
        bouclier.hidden = combattant.bouclierMax === 0;
        etiquette.append(nom, bouclier, coque);
        element.append(corps, etiquette);
        element.addEventListener('click', () => viser(combattant.id));
        scene.append(element);
        const unite = {element: element, corps: corps, donnees: combattant};
        unites.set(combattant.id, unite);
        return unite;
    }

    function afficherUnite(unite) {
        const donnees = unite.donnees;
        const nom = donnees.nombre > 1 ? donnees.nom + ' ×' + donnees.nombre : donnees.nom;
        unite.element.setAttribute('aria-label', nom);
        unite.element.querySelector('.unite__nom').textContent = nom;
        unite.element.querySelector('.unite__jauge--bouclier .unite__niveau').style.width = part(donnees.bouclier, donnees.bouclierMax) + '%';
        unite.element.querySelector('.unite__jauge--coque .unite__niveau').style.width = part(donnees.vie, donnees.vieMax) + '%';
        unite.element.classList.toggle('unite--abimee', donnees.present && donnees.vie < donnees.vieMax * PART_CRITIQUE);
        unite.element.classList.toggle('unite--garde', donnees.garde);
        unite.element.classList.toggle('unite--absente', !donnees.present);
    }

    // The big ones stand at the back, the small ones in front, in staggered columns.
    function placer(cote) {
        const camp = [...unites.values()].filter((unite) => unite.donnees.cote === cote && unite.donnees.present);
        camp.sort((une, autre) => autre.donnees.taille - une.donnees.taille);
        const lignesPossibles = scene.clientHeight > scene.clientWidth ? LIGNES_EN_HAUTEUR : LIGNES_EN_LARGEUR;
        const colonnes = Math.max(1, Math.ceil(camp.length / lignesPossibles));
        const lignes = Math.ceil(camp.length / colonnes);
        const plusGrande = camp.length === 0 ? 1 : Math.log(1 + camp[0].donnees.taille);
        camp.forEach((unite, rang) => {
            const colonne = Math.floor(rang / lignes);
            const ligne = rang % lignes;
            const taille = TAILLE_MINIMUM + (1 - TAILLE_MINIMUM) * Math.log(1 + unite.donnees.taille) / plusGrande;
            const style = unite.element.style;
            style.setProperty('--colonnes', colonnes);
            style.setProperty('--lignes', lignes);
            style.setProperty('--colonne', colonne);
            style.setProperty('--ligne', ligne);
            style.setProperty('--decalage', ligne % 2);
            style.setProperty('--taille', taille);
            style.setProperty('--profondeur', ligne + 1);
        });
    }

    function placerLesCamps() {
        const cotes = new Set([...unites.values()].map((unite) => unite.donnees.cote));
        cotes.forEach(placer);
    }

    // ---- What an event shows

    function milieu(element) {
        const zone = calque.getBoundingClientRect();
        const cadre = element.getBoundingClientRect();
        return {
            x: cadre.left - zone.left + cadre.width / 2,
            y: cadre.top - zone.top + cadre.height / 2,
            largeur: cadre.width
        };
    }

    function centre(id) {
        return milieu(unites.get(id).corps);
    }

    // A missed shot goes on to the building it ends on, lands behind its target, or is lost in space.
    function arriveeDuTir(depart, coup, batiment) {
        const cible = centre(coup.cible);
        if (!coup.manque) {
            return cible;
        }
        if (batiment !== null) {
            return milieu(batiments[batiment.rang]);
        }
        return {
            x: depart.x + (cible.x - depart.x) * DEPASSEMENT_DU_RATE,
            y: AU_SOL ? cible.y : depart.y + (cible.y - depart.y) * DEPASSEMENT_DU_RATE
        };
    }

    function poserEffet(nom, x, y, taille) {
        const effet = creer('span', 'effet effet--' + nom);
        effet.style.left = x + 'px';
        effet.style.top = y + 'px';
        effet.style.width = taille + 'px';
        effet.style.height = taille + 'px';
        effet.addEventListener('animationend', () => effet.remove());
        calque.append(effet);
        return effet;
    }

    function poserNombre(texte, classe, x, y) {
        const nombre = creer('span', 'degats ' + classe, texte);
        nombre.style.left = x + 'px';
        nombre.style.top = y + 'px';
        nombre.addEventListener('animationend', () => nombre.remove());
        calque.append(nombre);
    }

    function tirer(acteur, coup, batiment, special) {
        const depart = centre(acteur);
        const arrivee = arriveeDuTir(depart, coup, batiment);
        const angle = Math.atan2(arrivee.y - depart.y, arrivee.x - depart.x);
        const distance = Math.hypot(arrivee.x - depart.x, arrivee.y - depart.y);
        const adverse = unites.get(acteur).donnees.cote !== monCote;
        const traits = special ? 1 : TRAITS_PAR_TIR;
        for (let rang = 0; rang < traits; rang++) {
            const trait = creer('span', 'trait');
            trait.classList.toggle('trait--adverse', adverse);
            trait.classList.toggle('trait--special', special);
            trait.style.left = depart.x + 'px';
            trait.style.top = depart.y + (rang - (traits - 1) / 2) * ECART_DES_TRAITS + 'px';
            calque.append(trait);
            const oriente = 'rotate(' + angle * DEGRES_PAR_RADIAN + 'deg) translateX(';
            const vol = trait.animate(
                [{transform: oriente + depart.largeur / 3 + 'px)'}, {transform: oriente + distance + 'px)'}],
                {duration: DUREE_VOL, delay: rang * DUREE_ENTRE_TRAITS, fill: 'backwards'}
            );
            vol.addEventListener('finish', () => trait.remove());
        }
    }

    function montrerLeCoup(coup, acteur, batiment) {
        const lieu = centre(coup.cible);
        const corps = unites.get(coup.cible).corps;
        const haut = lieu.y - lieu.largeur / 4;
        if (coup.manque) {
            poserNombre('Raté', 'degats--manque', lieu.x, haut);
            if (AU_SOL && batiment === null) {
                const chute = arriveeDuTir(centre(acteur), coup, batiment);
                poserEffet(EFFET_IMPACT_SOL, chute.x, chute.y, lieu.largeur * 1.2);
            }
            return;
        }
        if (coup.bouclier > 0 || coup.rendu > 0) {
            const bulle = poserEffet(EFFET_BOUCLIER, lieu.x, lieu.y, lieu.largeur * 1.2);
            if (acteur !== null && acteur !== coup.cible) {
                const tireur = centre(acteur);
                bulle.style.rotate = Math.atan2(tireur.y - lieu.y, tireur.x - lieu.x) * DEGRES_PAR_RADIAN + 'deg';
            }
        }
        if (coup.detruit) {
            poserEffet(EFFET_DESTRUCTION, lieu.x, lieu.y, lieu.largeur * 1.8);
        } else if (coup.coque > 0) {
            poserEffet(EFFET_COQUE, lieu.x, lieu.y, lieu.largeur * 1.5);
        }
        if (coup.coque > 0) {
            corps.classList.add('unite__corps--touche');
            corps.addEventListener('animationend', () => corps.classList.remove('unite__corps--touche'), {once: true});
        }
        if (coup.soin > 0) {
            poserEffet(EFFET_SOIN, lieu.x, lieu.y, lieu.largeur * 1.2);
        }
        const ecart = coup.coque > 0 && coup.bouclier > 0 ? Math.max(ECART_DES_NOMBRES, lieu.largeur / 5) : 0;
        if (coup.bouclier > 0) {
            poserNombre(coup.bouclier, 'degats--bouclier', lieu.x - ecart, haut);
        }
        if (coup.coque > 0) {
            poserNombre(coup.coque, coup.critique ? 'degats--critique' : 'degats--coque', lieu.x + ecart, haut);
        }
        if (coup.rendu > 0) {
            poserNombre('+' + coup.rendu, 'degats--bouclier', lieu.x, haut);
        }
        if (coup.soin > 0) {
            poserNombre('+' + coup.soin, 'degats--soin', lieu.x, haut);
        }
    }

    function appliquerLeCoup(coup) {
        const unite = unites.get(coup.cible);
        Object.assign(unite.donnees, {
            vie: coup.vie,
            bouclier: coup.bouclierRestant,
            nombre: coup.nombre,
            present: unite.donnees.present && !coup.detruit
        });
        afficherUnite(unite);
    }

    function toucherLeBatiment(touche) {
        const batiment = batiments[touche.rang];
        batiment.dataset.touches++;
        noter(touche.nom + ' : ' + (touche.detruit ? 'en ruine' : 'dégâts'));
        if (passe) {
            return;
        }
        const lieu = milieu(batiment);
        poserEffet(touche.detruit ? EFFET_DESTRUCTION : EFFET_COQUE, lieu.x, lieu.y, lieu.largeur * 1.4);
    }

    function raconter(coup) {
        const nom = unites.get(coup.cible).donnees.nom;
        if (coup.manque) {
            return nom + ' : raté';
        }
        if (coup.detruit) {
            return nom + ' : hors de combat';
        }
        if (coup.soin > 0) {
            return nom + ' : +' + coup.soin;
        }
        if (coup.coque > 0) {
            return nom + ' : ' + coup.vie;
        }
        return nom + ' : bouclier à ' + coup.bouclierRestant;
    }

    function noter(texte) {
        recit.prepend(creer('li', '', texte));
        while (recit.children.length > LIGNES_DU_RECIT) {
            recit.lastElementChild.remove();
        }
    }

    function annoncer(texte) {
        annonce.textContent = texte;
        annonce.hidden = false;
    }

    async function jouerLesCoups(evenement, acteur) {
        const tire = evenement.ordre === ORDRE_ATTAQUE || evenement.ordre === ORDRE_SPECIAL;
        for (const coup of evenement.coups) {
            if (tire && !passe) {
                tirer(acteur, coup, evenement.batiment, evenement.ordre === ORDRE_SPECIAL && evenement.coups.length === 1);
                await pause(DUREE_VOL);
            }
            if (!passe) {
                montrerLeCoup(coup, acteur, evenement.batiment);
            }
            appliquerLeCoup(coup);
            noter(raconter(coup));
            await pause(DUREE_ENTRE_COUPS);
        }
    }

    async function jouerEvenement(evenement, combattants) {
        if (evenement.genre === GENRE_ORDRE) {
            const acteur = unites.get(evenement.acteur);
            acteur.element.classList.add('unite--avance');
            annoncer(evenement.nom);
            await pause(DUREE_AVANCE);
            await jouerLesCoups(evenement, evenement.acteur);
            if (evenement.batiment !== null) {
                toucherLeBatiment(evenement.batiment);
            }
            await pause(DUREE_CHOC);
            acteur.donnees.energie = evenement.energie;
            acteur.element.classList.remove('unite--avance');
        } else if (evenement.genre === GENRE_RENFORT) {
            annoncer(evenement.nom);
            evenement.coups.forEach((coup) => {
                if (!unites.has(coup.cible)) {
                    creerUnite(combattants.get(coup.cible));
                }
                unites.get(coup.cible).donnees.present = true;
                appliquerLeCoup(coup);
            });
            placerLesCamps();
            await pause(DUREE_ARRIVEE);
        } else if (evenement.coups !== undefined) {
            annoncer(evenement.nom);
            await jouerLesCoups(evenement, null);
            await pause(DUREE_CHOC);
        }
        annonce.hidden = true;
        afficherEquipe();
        await pause(DUREE_PAUSE);
    }

    // ---- What the server says

    // The scene opens on what came before the events still to be shown.
    function ouvrirLaScene(recu) {
        const premiers = new Map();
        const attendus = new Set();
        const touches = [...recu.touches];
        racine.classList.toggle(CLASSE_CHEZ_MOI, recu.cote === DEFENSEUR);
        recu.evenements.forEach((evenement) => {
            if (evenement.genre === GENRE_ORDRE && evenement.batiment !== null) {
                touches[evenement.batiment.rang]--;
            }
            (evenement.coups || []).forEach((coup) => {
                if (premiers.has(coup.cible)) {
                    return;
                }
                premiers.set(coup.cible, coup);
                if (evenement.genre === GENRE_RENFORT) {
                    attendus.add(coup.cible);
                }
            });
        });
        recu.combattants.forEach((combattant) => {
            if (attendus.has(combattant.id)) {
                return;
            }
            const coup = premiers.get(combattant.id);
            const avant = {...combattant};
            if (coup !== undefined) {
                avant.vie = coup.vie + coup.coque - coup.soin;
                avant.bouclier = coup.bouclierRestant + coup.bouclier - coup.rendu;
                avant.nombre = coup.nombre + coup.pertes;
                avant.present = true;
            }
            creerUnite(avant);
            afficherUnite(unites.get(combattant.id));
        });
        batiments.forEach((batiment, rang) => {
            batiment.dataset.touches = touches[rang];
        });
        placerLesCamps();
    }

    function afficherCombattants(combattants) {
        let nouveaux = false;
        combattants.forEach((combattant) => {
            if (!unites.has(combattant.id)) {
                creerUnite(combattant);
                nouveaux = true;
            }
            const unite = unites.get(combattant.id);
            unite.donnees = combattant;
            afficherUnite(unite);
        });
        if (nouveaux) {
            placerLesCamps();
        }
    }

    function afficherFile() {
        const prochains = ecran.file.slice(0, PLACES_DE_LA_FILE);
        file.replaceChildren(creer('strong', 'combat__tour', 'Tour ' + ecran.tour), ...prochains.map((id) => {
            const donnees = unites.get(id).donnees;
            const place = creer('span', 'combat__place');
            place.classList.add(donnees.cote === monCote ? 'combat__place--moi' : 'combat__place--adverse');
            place.innerHTML = donnees.visuel;
            return place;
        }));
        const actif = ecran.fini ? null : ecran.file[0];
        unites.forEach((unite, id) => unite.element.classList.toggle('unite--active', id === actif));
    }

    function afficherEquipe() {
        const entete = creer('div', 'combat-equipe__ligne combat-equipe__ligne--titres');
        const aDesBoucliers = [...unites.values()].some((unite) => unite.donnees.bouclierMax > 0);
        entete.append(creer('span', ''), creer('span', '', 'Vie'), creer('span', '', aDesBoucliers ? 'Bouclier' : ''), creer('span', '', 'Énergie'));
        const lignes = [];
        unites.forEach((unite, id) => {
            const donnees = unite.donnees;
            if (donnees.cote !== monCote || !donnees.present) {
                return;
            }
            const ligne = creer('div', 'combat-equipe__ligne');
            ligne.classList.toggle('combat-equipe__ligne--active', ecran !== null && !ecran.fini && ecran.file[0] === id);
            const bouclier = creer('span', donnees.bouclierMax === 0 ? '' : 'unite__jauge unite__jauge--bouclier');
            const niveau = creer('span', 'unite__niveau');
            niveau.style.width = part(donnees.bouclier, donnees.bouclierMax) + '%';
            bouclier.append(niveau);
            ligne.append(
                creer('span', 'combat-equipe__nom', donnees.nom),
                creer('span', 'combat-equipe__vie', donnees.vie + ' / ' + donnees.vieMax),
                bouclier,
                creer('span', 'combat-equipe__energie', donnees.energie)
            );
            lignes.push(ligne);
        });
        equipe.replaceChildren(entete, ...lignes);
    }

    function afficherOrdres() {
        const ordres = ecran.ordres.filter((ordre) => ordre.cle !== ORDRE_RETRAITE);
        boutonsOrdres.replaceChildren(...ordres.map((ordre) => {
            const bouton = creer('button', 'combat-ordre plaque');
            bouton.type = 'button';
            bouton.disabled = !ordre.possible;
            bouton.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" stroke-linecap="round" aria-hidden="true"><path d="'
                + ICONES[ordre.cle] + '"></path></svg>';
            bouton.append(creer('span', 'combat-ordre__nom', ordre.nom));
            if (ordre.cout > 0) {
                bouton.append(creer('span', 'combat-ordre__cout', ordre.cout));
            }
            bouton.addEventListener('click', () => choisir(ordre));
            return bouton;
        }));
        const retraite = ecran.ordres.find((ordre) => ordre.cle === ORDRE_RETRAITE);
        boutonRetraite.disabled = retraite === undefined || !retraite.possible;
        delete boutonRetraite.dataset.confirmer;
        boutonRetraite.textContent = 'Retraite';
    }

    function afficherEcran() {
        afficherCombattants(ecran.combattants);
        afficherFile();
        afficherEquipe();
        afficherOrdres();
        finDuTour = ecran.fini ? null : Date.now() + ecran.secondes * window.Duree.MILLISECONDES;
        afficherCompte();
        const enMain = ecran.commande === COMMANDE_JOUEUR;
        boutonAuto.setAttribute('aria-pressed', String(!enMain));
        boutonAuto.disabled = ecran.fini;
        boutonPasser.disabled = ecran.fini;
    }

    function secondesRestantes() {
        return Math.max(0, Math.ceil((finDuTour - Date.now()) / window.Duree.MILLISECONDES));
    }

    function afficherCompte() {
        if (ecran === null || finDuTour === null) {
            avis.textContent = '';
            return;
        }
        if (ecran.ordres.length > 0) {
            avis.textContent = 'À vous : ' + secondesRestantes() + ' s';
        } else if (ecran.attente) {
            avis.textContent = 'En attente de l’adversaire : ' + secondesRestantes() + ' s';
        } else {
            avis.textContent = '';
        }
    }

    // ---- The player's choices

    function figerLesOrdres() {
        annulerLaVisee();
        boutonsOrdres.querySelectorAll('button').forEach((bouton) => {
            bouton.disabled = true;
        });
        boutonRetraite.disabled = true;
    }

    function envoyer(action, champs) {
        figerLesOrdres();
        prochainEnvoi = new URLSearchParams({[racine.dataset.cleJeton]: racine.dataset.jeton, action: action, ...champs});
        if (reveiller !== null) {
            reveiller();
        }
    }

    function donner(ordre, cible) {
        envoyer(ACTION_ORDRE, {coup: ecran.coup, ordre: ordre, cible: cible});
    }

    function choisir(ordre) {
        annulerLaVisee();
        if (ordre.cibles === null) {
            donner(ordre.cle, '');
            return;
        }
        if (ordre.cibles.length === 1) {
            donner(ordre.cle, ordre.cibles[0]);
            return;
        }
        ordreEnCours = ordre;
        viseur.hidden = false;
        ordre.cibles.forEach((id) => {
            unites.get(id).element.disabled = false;
            unites.get(id).element.classList.add('unite--visee');
        });
    }

    function annulerLaVisee() {
        ordreEnCours = null;
        viseur.hidden = true;
        unites.forEach((unite) => {
            unite.element.disabled = true;
            unite.element.classList.remove('unite--visee');
        });
    }

    function viser(id) {
        donner(ordreEnCours.cle, id);
    }

    racine.querySelector('.combat__annuler').addEventListener('click', annulerLaVisee);
    boutonRetraite.addEventListener('click', () => {
        if (boutonRetraite.dataset.confirmer === undefined) {
            boutonRetraite.dataset.confirmer = '1';
            boutonRetraite.textContent = 'Confirmer';
            return;
        }
        donner(ORDRE_RETRAITE, '');
    });
    boutonAuto.addEventListener('click', () => {
        const enMain = boutonAuto.getAttribute('aria-pressed') === 'false';
        boutonAuto.setAttribute('aria-pressed', String(enMain));
        passe = false;
        envoyer(enMain ? ACTION_AUTO : ACTION_COMMANDES, {});
    });
    boutonPasser.addEventListener('click', () => {
        passe = true;
        calque.replaceChildren();
        envoyer(ACTION_AUTO, {});
    });

    // ---- The battle, from one answer of the server to the next

    function attendre(duree) {
        return new Promise((resoudre) => {
            const minuteur = setTimeout(resoudre, duree);
            reveiller = () => {
                clearTimeout(minuteur);
                resoudre();
            };
        }).then(() => {
            reveiller = null;
        });
    }

    async function demander() {
        const adresse = racine.dataset.adresse + '?id=' + racine.dataset.id + '&depuis=' + dernierEvenement;
        const envoi = prochainEnvoi;
        const reponse = await (envoi === null ? window.Requete.lire(adresse) : window.Requete.envoyer(adresse, envoi));
        const recu = await reponse.json();
        if (prochainEnvoi === envoi) {
            prochainEnvoi = null;
        }
        return recu;
    }

    function montrerLaFin() {
        passe = false;
        const debout = {moi: 0, adverse: 0};
        const total = {moi: 0, adverse: 0};
        unites.forEach((unite) => {
            const camp = unite.donnees.cote === monCote ? 'moi' : 'adverse';
            total[camp]++;
            if (unite.donnees.nombre > 0) {
                debout[camp]++;
            }
        });
        const autreCote = Object.keys(ecran.noms).find((cote) => cote !== monCote);
        fin.querySelector('.fenetre__titre').textContent = TITRES[ecran.issue];
        fin.querySelector('.combat__bilan').replaceChildren(
            creer('dt', '', ecran.noms[monCote]), creer('dd', '', debout.moi + ' / ' + total.moi),
            creer('dt', '', ecran.noms[autreCote]), creer('dd', '', debout.adverse + ' / ' + total.adverse)
        );
        fin.hidden = false;
        fin.querySelector('a').focus();
    }

    async function recevoir(recu) {
        ecran = null;
        figerLesOrdres();
        if (premierAffichage) {
            premierAffichage = false;
            monCote = recu.cote;
            if (recu.evenements.length > EVENEMENTS_REJOUES) {
                recu.evenements = [];
            }
            ouvrirLaScene(recu);
        }
        dernierEvenement = recu.dernierEvenement;
        const combattants = new Map(recu.combattants.map((combattant) => [combattant.id, combattant]));
        for (const evenement of recu.evenements) {
            await jouerEvenement(evenement, combattants);
        }
        ecran = recu;
        afficherEcran();
    }

    async function vivre() {
        while (ecran === null || !ecran.fini) {
            try {
                const recu = await demander();
                if (recu.ecran === null) {
                    location.href = racine.dataset.sortie;
                    return;
                }
                if (recu.erreur !== null) {
                    noter(recu.erreur);
                }
                await recevoir(recu.ecran);
            } catch (erreur) {
                window.Requete.signalerUnePanne();
                await attendre(ATTENTE_PANNE);
                continue;
            }
            if (!ecran.fini && prochainEnvoi === null) {
                const aMoi = ecran.ordres.length > 0;
                await attendre(aMoi ? finDuTour - Date.now() + MARGE_ECHEANCE : ATTENTE_ADVERSAIRE);
            }
        }
        montrerLaFin();
    }

    setInterval(afficherCompte, window.Duree.MILLISECONDES);
    vivre();
})();
