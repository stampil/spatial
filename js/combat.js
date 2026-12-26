// The battle screen: it shows, one after the other, what the server says has been played, and sends the player's orders.
(function () {
    'use strict';

    const racine = document.getElementById('combat');
    const calque = racine.querySelector('.combat__effets');
    const file = racine.querySelector('.combat__file');
    const annonce = racine.querySelector('.combat__annonce');
    const viseur = racine.querySelector('.combat__viseur');
    const batiments = [...racine.querySelectorAll('.batiment')];
    const avis = document.querySelector('.combat-recit__avis');
    const recit = document.querySelector('.combat-recit__lignes');
    const boutonsOrdres = document.querySelector('.combat-ordres');
    const equipe = document.querySelector('.combat-equipe');
    const boutonRetraite = document.querySelector('.combat-commandes__retraite');
    const boutonAuto = document.querySelector('.combat-commandes__auto');
    const boutonPasser = document.querySelector('.combat-commandes__passer');

    const CLASSE_SOL = 'combat--sol';
    const CLASSE_CHEZ_MOI = 'combat--chez-moi';
    const CLASSE_VAGUES = 'combat--vagues';
    const CLASSE_REPRISE = 'combat-ordre--reprise';
    const CLASSE_PRET = 'combat-ordre--pret';
    const CLASSE_AVANCE = 'unite--avance';
    const JAUGE_PLEINE = 100;
    const AU_SOL = racine.classList.contains(CLASSE_SOL);
    const {creer, part, estAbime, DUREE_VOL, EFFET_COQUE, EFFET_IMPACT_AU_SOL} = window.Scene;
    const Sons = window.Sons;
    const DEFENSEUR = 'defenseur';
    const GENRE_ORDRE = 'ordre';
    const GENRE_RENFORT = 'renfort';
    const ORDRE_ATTAQUE = 'attaque';
    const ORDRE_SPECIAL = 'special';
    const ORDRE_ASSAUT = 'assaut';
    const ORDRE_RELEVE = 'releve';
    const ORDRE_RETRAITE = 'retraite';
    const EFFET_VAGUE = 'vague';
    const ARME_ECLATS = 'eclats';
    const ARME_ZONE = 'zone';
    const ARMES_A_ONDE = ['brouillage', 'iem'];
    const ACTION_COMMANDES = 'commandes';
    const ACTION_AUTO = 'auto';
    const ACTION_RESOUDRE = 'resoudre';
    const ACTION_ORDRE = 'ordre';
    const COMMANDE_JOUEUR = 'joueur';
    const TITRES = {victoire: 'Victoire', defaite: 'Défaite', retraite: 'Retraite', egalite: 'Égalité'};
    const SONS_DE_FIN = {victoire: Sons.VICTOIRE, defaite: Sons.DEFAITE};
    // The no-break space keeps the colon on the line of the name.
    const DEUX_POINTS = '\u00A0: ';
    const ICONES = {
        attaque: 'M12 2v5M12 17v5M2 12h5M17 12h5M12 7a5 5 0 1 0 0 10a5 5 0 0 0 0-10',
        direct: 'M12 1.5l2.4 6.3L20.5 5l-2.8 6 4.8 3-5.8 1L17 21l-5-4-5 4 .3-6-5.8-1 4.8-3-2.8-6 6.1 2.8z',
        perce: 'M12 2.5l8 3v6c0 5-3.4 8.4-8 10c-4.6-1.6-8-5-8-10v-6zM1 12h14M11.5 8.5L15 12l-3.5 3.5',
        eclats: 'M12 9.5V2.5M9 5.5l3-3 3 3M10 13.5L4 17.5M8.2 18.2L4 17.5l.7-4.2M14 13.5l6 4M19.3 13.3l.7 4.2-4.2.7M12 11.2v1.6',
        zone: 'M3 5h17M16.5 2L20 5l-3.5 3M3 12h17M16.5 9l3.5 3-3.5 3M3 19h17M16.5 16l3.5 3-3.5 3',
        entrave: 'M6 2.5h12M6 21.5h12M7.5 2.5v4L16.5 17v4.5M16.5 2.5v4L7.5 17v4.5',
        brouillage: 'M12 12v9.5M12 9a1.5 1.5 0 1 0 0 3a1.5 1.5 0 0 0 0-3M8 14.5a5.7 5.7 0 0 1 0-8M16 6.5a5.7 5.7 0 0 1 0 8M5 17.5a10 10 0 0 1 0-14M19 3.5a10 10 0 0 1 0 14',
        iem: 'M13.5 2L5 13.5h6L10 22l9-12h-6.5z',
        reparation: 'M20.5 7.5a5 5 0 0 1-6.6 5L6.8 19.6a2.2 2.2 0 0 1-3.1-3.1l7.1-7.1a5 5 0 0 1 6.3-6.3l-3 3 .7 2.7 2.7.7z',
        soin: 'M9 3h6v6h6v6h-6v6H9v-6H3V9h6z',
        assaut: 'M3 5l6 7-6 7M9 5l6 7-6 7M15 5l6 7-6 7',
        releve: 'M3 8h16M14.5 3.5L19 8l-4.5 4.5M21 16H5M9.5 11.5L5 16l4.5 4.5',
        reprise: 'M12 12V2.8M12 12l-8 4.6M12 12l8 4.6M12 2.5a9.5 9.5 0 1 0 0 19a9.5 9.5 0 0 0 0-19M12 9.8a2.2 2.2 0 1 0 0 4.4a2.2 2.2 0 0 0 0-4.4'
    };

    // Milliseconds; a whole event must stay under the two seconds the server grants it.
    const DUREE_AVANCE = 260;
    const DUREE_CHOC = 900;
    const DUREE_ENTRE_COUPS = 140;
    const DUREE_PAUSE = 160;
    const DUREE_ARRIVEE = 700;
    const DUREE_VAGUE = 1500;
    const DUREE_FIN = 1800;
    const ATTENTE_ADVERSAIRE = 1500;
    const ATTENTE_PANNE = 4000;
    const MARGE_ECHEANCE = 500;

    const EVENEMENTS_REJOUES = 12;
    const PLACES_DE_LA_FILE = 7;
    const LIGNES_DU_RECIT = 2;
    const DEPASSEMENT_DU_RATE = AU_SOL ? 1.1 : 1.7;

    const scene = new window.Scene(racine.querySelector('.combat__scene'), calque, AU_SOL);
    const unites = scene.unites;
    let dernierEvenement = 0;
    let premierAffichage = true;
    let passe = false;
    let ecran = null;
    let ordreEnCours = null;
    let prochainEnvoi = null;
    let reveiller = null;
    let finDuTour = null;

    function pause(duree) {
        if (passe) {
            return Promise.resolve();
        }
        return new Promise((resoudre) => {
            setTimeout(resoudre, duree);
        });
    }

    function creerUnite(combattant) {
        const unite = scene.creerUnite(combattant);
        unite.element.addEventListener('click', () => viser(combattant.id));
    }

    // ---- What an event shows

    // A missed shot goes on to the building it ends on, lands behind its target, or is lost in space.
    function arriveeDuTir(depart, coup, batiment) {
        const cible = scene.centre(coup.cible);
        if (!coup.manque) {
            return cible;
        }
        if (batiment !== null) {
            return scene.milieu(batiments[batiment.rang]);
        }
        return {
            x: depart.x + (cible.x - depart.x) * DEPASSEMENT_DU_RATE,
            y: AU_SOL ? cible.y : depart.y + (cible.y - depart.y) * DEPASSEMENT_DU_RATE
        };
    }

    function tirer(acteur, coup, batiment, special) {
        const depart = scene.centre(acteur);
        const adverse = unites.get(acteur).donnees.cote !== scene.monCote;
        scene.tirer(depart, arriveeDuTir(depart, coup, batiment), adverse, special);
    }

    function montrerLeRate(coup, acteur, batiment) {
        const lieu = scene.centre(coup.cible);
        scene.poserNombre('Raté', 'degats--manque', lieu.x, lieu.y - lieu.largeur / 5);
        if (AU_SOL && batiment === null) {
            const chute = arriveeDuTir(scene.centre(acteur), coup, batiment);
            scene.poserEffet(EFFET_IMPACT_AU_SOL, chute.x, chute.y, lieu.largeur);
            Sons.jouer(Sons.IMPACT_SOL);
        }
    }

    function montrerLeCoup(coup, acteur, batiment) {
        if (coup.manque) {
            montrerLeRate(coup, acteur, batiment);
            return;
        }
        const sansTireur = acteur === null || acteur === coup.cible;
        scene.montrerLeCoup(coup, sansTireur ? null : scene.centre(acteur));
    }

    function toucherLeBatiment(touche) {
        const batiment = batiments[touche.rang];
        batiment.dataset.touches++;
        noter(touche.nom + DEUX_POINTS + (touche.detruit ? 'en ruine' : 'dégâts'));
        if (passe) {
            return;
        }
        const lieu = scene.milieu(batiment);
        scene.poserEffet(touche.detruit ? scene.effetDeDestruction : EFFET_COQUE, lieu.x, lieu.y, lieu.largeur * 1.4);
        Sons.jouer(touche.detruit ? Sons.BATIMENT_RUINE : Sons.IMPACT_SOL);
    }

    function raconter(coup) {
        const nom = unites.get(coup.cible).donnees.nom;
        if (coup.manque) {
            return nom + DEUX_POINTS + 'raté';
        }
        if (coup.detruit) {
            return nom + DEUX_POINTS + 'hors de combat';
        }
        if (coup.soin > 0) {
            return nom + DEUX_POINTS + '+' + coup.soin;
        }
        if (coup.sonne) {
            return nom + DEUX_POINTS + window.Scene.TOUR_PERDU;
        }
        if (coup.coque > 0) {
            return nom + DEUX_POINTS + coup.vie;
        }
        return nom + DEUX_POINTS + 'bouclier à ' + coup.bouclierRestant;
    }

    function noter(texte) {
        recit.prepend(creer('li', '', texte));
        while (recit.children.length > LIGNES_DU_RECIT) {
            recit.lastElementChild.remove();
        }
    }

    function annoncer(texte, vague) {
        annonce.classList.toggle('combat__annonce--vague', vague);
        annonce.textContent = texte;
        annonce.hidden = false;
    }

    function appliquer(coup, source, batiment) {
        if (!passe) {
            montrerLeCoup(coup, source, batiment);
        }
        scene.appliquerLeCoup(coup);
        noter(raconter(coup));
    }

    // What a wave, a salvo or a burst does, it does to everyone at the same time.
    async function toucherEnsemble(evenement, acteur) {
        const parEclats = evenement.effet === ARME_ECLATS;
        const [premier, ...voisins] = evenement.coups;
        if (!passe) {
            if (ARMES_A_ONDE.includes(evenement.effet)) {
                scene.poserOnde(acteur);
            } else if (parEclats) {
                tirer(acteur, premier, evenement.batiment, true);
            } else {
                evenement.coups.forEach((coup) => tirer(acteur, coup, evenement.batiment, false));
            }
            Sons.jouer(evenement.son);
            await pause(DUREE_VOL);
        }
        appliquer(premier, acteur, evenement.batiment);
        voisins.forEach((coup) => appliquer(coup, parEclats ? premier.cible : acteur, evenement.batiment));
        await pause(DUREE_ENTRE_COUPS);
    }

    // The whole line steps forward and fires, one ship close behind the other.
    async function donnerLAssaut(evenement) {
        const tireurs = evenement.coups.map((coup) => unites.get(coup.tireur).element);
        tireurs.forEach((element) => element.classList.add(CLASSE_AVANCE));
        await pause(DUREE_AVANCE);
        await Promise.all(evenement.coups.map(async (coup, rang) => {
            await pause(rang * DUREE_ENTRE_COUPS);
            if (!passe) {
                tirer(coup.tireur, coup, evenement.batiment, false);
                Sons.jouer(evenement.son);
            }
            await pause(DUREE_VOL);
            appliquer(coup, coup.tireur, evenement.batiment);
        }));
        tireurs.forEach((element) => element.classList.remove(CLASSE_AVANCE));
    }

    async function jouerLesCoups(evenement, acteur) {
        if (evenement.ordre === ORDRE_ASSAUT) {
            await donnerLAssaut(evenement);
            return;
        }
        if ([ARME_ECLATS, ARME_ZONE, ...ARMES_A_ONDE].includes(evenement.effet)) {
            await toucherEnsemble(evenement, acteur);
            return;
        }
        const tire = evenement.ordre === ORDRE_ATTAQUE || evenement.ordre === ORDRE_SPECIAL;
        for (const coup of evenement.coups) {
            if (tire && !passe) {
                tirer(acteur, coup, evenement.batiment, evenement.ordre === ORDRE_SPECIAL && evenement.coups.length === 1);
                Sons.jouer(evenement.son);
                await pause(DUREE_VOL);
            }
            appliquer(coup, acteur, evenement.batiment);
            await pause(DUREE_ENTRE_COUPS);
        }
    }

    // Those who are relieved step back behind their line, all together.
    async function quitterLaLigne(evenement) {
        const relevees = evenement.releves.map((coup) => unites.get(coup.cible));
        annoncer(evenement.nom, false);
        noter(relevees[0].donnees.nom + DEUX_POINTS + 'relève');
        relevees.forEach((unite) => {
            unite.element.classList.add('unite--recule');
            unite.donnees.present = false;
            scene.afficherUnite(unite);
        });
        await pause(DUREE_ARRIVEE);
    }

    async function jouerEvenement(evenement, combattants) {
        if (evenement.ordre === ORDRE_RELEVE) {
            await quitterLaLigne(evenement);
        } else if (evenement.genre === GENRE_ORDRE) {
            const acteur = unites.get(evenement.acteur);
            acteur.element.classList.add(CLASSE_AVANCE);
            annoncer(evenement.nom, false);
            await pause(DUREE_AVANCE);
            await jouerLesCoups(evenement, evenement.acteur);
            if (evenement.batiment !== null) {
                toucherLeBatiment(evenement.batiment);
            }
            await pause(DUREE_CHOC);
            acteur.donnees.munitions = evenement.munitions;
            acteur.element.classList.remove(CLASSE_AVANCE);
        } else if (evenement.genre === GENRE_RENFORT) {
            const nouvelleVague = evenement.cle === EFFET_VAGUE;
            annoncer(evenement.nom, nouvelleVague);
            if (evenement.vague) {
                afficherVague(evenement.cote, evenement.vague);
            }
            evenement.coups.forEach((coup) => {
                if (!unites.has(coup.cible)) {
                    creerUnite(combattants.get(coup.cible));
                }
                unites.get(coup.cible).donnees.present = true;
                scene.appliquerLeCoup(coup);
            });
            scene.placerLesCamps();
            afficherEquipe();
            await pause(nouvelleVague ? DUREE_VAGUE : DUREE_ARRIVEE);
        } else if (evenement.coups !== undefined) {
            annoncer(evenement.nom, false);
            await jouerLesCoups(evenement, null);
            // Told by its words alone, it needs the time to be read.
            await pause(evenement.coups.length === 0 ? DUREE_VAGUE : DUREE_CHOC);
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
            [...(evenement.coups || []), ...(evenement.releves || [])].forEach((coup) => {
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
                avant.bouclier = coup.bouclierRestant + coup.bouclier;
                avant.nombre = coup.nombre + coup.pertes;
                avant.present = true;
            }
            creerUnite(avant);
        });
        batiments.forEach((batiment, rang) => {
            batiment.dataset.touches = touches[rang];
        });
        scene.placerLesCamps();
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
            scene.afficherUnite(unite);
        });
        if (nouveaux) {
            scene.placerLesCamps();
        }
    }

    function creerPlace(cote, visuel) {
        const place = creer('span', 'combat__place');
        place.classList.add(cote === scene.monCote ? 'combat__place--moi' : 'combat__place--adverse');
        place.innerHTML = visuel;
        return place;
    }

    // The wave that fights, and those who wait behind it. Nothing for a side that came in one go.
    function afficherVague(cote, vague) {
        const cadre = racine.querySelector(cote === scene.monCote ? '.combat__vague--moi' : '.combat__vague--adverse');
        const titre = 'Vague ' + vague.numero + ' / ' + vague.total;
        const attente = creer('div', 'combat__attente');
        attente.append(...vague.attente.map((groupe) => {
            const reserve = creer('span', 'combat__reserve');
            reserve.append(creerPlace(cote, groupe.visuel), '×' + groupe.nombre);
            return reserve;
        }));
        cadre.replaceChildren(creer('strong', '', titre), attente);
        cadre.setAttribute('aria-label', [titre, ...vague.attente.map((groupe) => groupe.nom + ' ×' + groupe.nombre)].join(', '));
        cadre.hidden = vague.total < 2;
    }

    function afficherVagues(vagues) {
        racine.classList.toggle(CLASSE_VAGUES, Object.values(vagues).some((vague) => vague.total > 1));
        Object.entries(vagues).forEach(([cote, vague]) => afficherVague(cote, vague));
    }

    function afficherFile() {
        const prochains = ecran.file.slice(0, PLACES_DE_LA_FILE);
        file.replaceChildren(creer('strong', 'combat__tour', 'Tour ' + ecran.tour), ...prochains.map((id) => {
            const donnees = unites.get(id).donnees;
            return creerPlace(donnees.cote, estAbime(donnees.vie, donnees.vieMax) ? donnees.visuelAbime : donnees.visuel);
        }));
        const actif = ecran.fini ? null : ecran.file[0];
        unites.forEach((unite, id) => unite.element.classList.toggle('unite--active', id === actif));
    }

    function afficherEquipe() {
        const entete = creer('div', 'combat-equipe__ligne combat-equipe__ligne--titres');
        const aDesBoucliers = [...unites.values()].some((unite) => unite.donnees.bouclierMax > 0);
        entete.append(creer('span', ''), creer('span', '', 'Vie'), creer('span', '', aDesBoucliers ? 'Bouclier' : ''), creer('span', '', 'Munitions'));
        const lignes = [];
        unites.forEach((unite, id) => {
            const donnees = unite.donnees;
            if (donnees.cote !== scene.monCote || !donnees.present) {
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
                creer('span', 'combat-equipe__munitions', donnees.munitions)
            );
            lignes.push(ligne);
        });
        equipe.replaceChildren(entete, ...lignes);
        const active = equipe.querySelector('.combat-equipe__ligne--active');
        if (active !== null) {
            active.scrollIntoView({block: 'nearest'});
        }
    }

    function creerBouton(icone, nom) {
        const bouton = creer('button', 'combat-ordre plaque');
        bouton.type = 'button';
        bouton.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" stroke-linecap="round" aria-hidden="true"><path d="'
            + ICONES[icone] + '"></path></svg>';
        bouton.append(creer('span', 'combat-ordre__nom', nom));
        return bouton;
    }

    // While the AI plays for him, the player can take over at any time, even in the middle of a shot.
    function afficherReprise() {
        boutonAuto.setAttribute('aria-pressed', 'true');
        const pose = boutonsOrdres.querySelector('.' + CLASSE_REPRISE);
        if (pose !== null) {
            pose.disabled = prochainEnvoi !== null;
            return;
        }
        const bouton = creerBouton('reprise', 'Reprendre la main');
        bouton.classList.add(CLASSE_REPRISE);
        bouton.addEventListener('click', () => {
            bouton.disabled = true;
            reprendre();
        });
        boutonsOrdres.replaceChildren(bouton);
    }

    function afficherOrdres() {
        const ordres = ecran.ordres.filter((ordre) => ordre.cle !== ORDRE_RETRAITE);
        boutonsOrdres.replaceChildren(...ordres.map((ordre) => {
            const bouton = creerBouton(ordre.icone, ordre.nom);
            bouton.disabled = !ordre.possible;
            if (ordre.effet !== null) {
                bouton.append(creer('span', 'combat-ordre__effet', ordre.effet));
            }
            if (ordre.reste !== null) {
                bouton.append(creer('span', 'combat-ordre__reste', '×' + ordre.reste));
            }
            if (ordre.jauge !== null) {
                const jauge = creer('span', 'combat-ordre__jauge');
                jauge.style.setProperty('--part', ordre.jauge + '%');
                bouton.append(jauge);
                bouton.classList.toggle(CLASSE_PRET, ordre.jauge === JAUGE_PLEINE && ordre.possible);
            }
            bouton.addEventListener('click', () => choisir(ordre));
            return bouton;
        }));
    }

    function afficherRetraite() {
        const retraite = ecran.ordres.find((ordre) => ordre.cle === ORDRE_RETRAITE);
        boutonRetraite.disabled = retraite === undefined || !retraite.possible;
        delete boutonRetraite.dataset.confirmer;
        boutonRetraite.textContent = 'Retraite';
    }

    function afficherEcran() {
        afficherCombattants(ecran.combattants);
        afficherVagues(ecran.vagues);
        afficherFile();
        afficherEquipe();
        const enMain = ecran.commande === COMMANDE_JOUEUR;
        if (enMain) {
            afficherOrdres();
        }
        afficherRetraite();
        afficherCompte();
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
        boutonsOrdres.querySelectorAll('button:not(.' + CLASSE_REPRISE + ')').forEach((bouton) => {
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

    // What is still being shown is cut short: the player waits for nothing.
    function reprendre() {
        passe = true;
        calque.replaceChildren();
        boutonAuto.setAttribute('aria-pressed', 'false');
        envoyer(ACTION_COMMANDES, {});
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
        if (boutonAuto.getAttribute('aria-pressed') === 'true') {
            reprendre();
            return;
        }
        boutonAuto.setAttribute('aria-pressed', 'true');
        envoyer(ACTION_AUTO, {});
    });
    boutonPasser.addEventListener('click', () => {
        passe = true;
        calque.replaceChildren();
        envoyer(ACTION_RESOUDRE, {});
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

    // The window of the outcome opens on the next page.
    async function finir() {
        passe = false;
        annoncer(TITRES[ecran.issue], true);
        if (ecran.issue in SONS_DE_FIN) {
            Sons.jouer(SONS_DE_FIN[ecran.issue]);
        }
        await attendre(DUREE_FIN);
        location.href = racine.dataset.sortie;
    }

    async function recevoir(recu) {
        // The time left runs from the answer, not from the end of what it shows.
        const limite = Date.now() + recu.secondes * window.Duree.MILLISECONDES;
        ecran = null;
        if (recu.commande === COMMANDE_JOUEUR) {
            passe = false;
        }
        figerLesOrdres();
        afficherCompte();
        if (recu.fini) {
            boutonsOrdres.replaceChildren();
        } else if (recu.commande !== COMMANDE_JOUEUR) {
            afficherReprise();
        }
        if (premierAffichage) {
            premierAffichage = false;
            scene.monCote = recu.cote;
            if (recu.evenements.length > EVENEMENTS_REJOUES) {
                recu.evenements = [];
            }
            afficherVagues(recu.vagues);
            ouvrirLaScene(recu);
        }
        dernierEvenement = recu.dernierEvenement;
        const combattants = new Map(recu.combattants.map((combattant) => [combattant.id, combattant]));
        for (const evenement of recu.evenements) {
            await jouerEvenement(evenement, combattants);
        }
        ecran = recu;
        finDuTour = ecran.fini ? null : limite;
        afficherEcran();
        if (ecran.ordres.length > 0) {
            Sons.jouer(Sons.TOUR);
        }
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
                const reste = Math.max(0, finDuTour - Date.now());
                await attendre(ecran.ordres.length > 0 ? reste + MARGE_ECHEANCE : Math.min(reste, ATTENTE_ADVERSAIRE));
            }
        }
        await finir();
    }

    setInterval(afficherCompte, window.Duree.MILLISECONDES);
    vivre();
})();
