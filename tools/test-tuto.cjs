#!/usr/bin/env node
// Usage: NODE_PATH=<dir holding playwright-core> node tools/test-tuto.cjs <base url> "<mysql command prefix>" [mobile] [vecu] [camp=<id>] [arret=<step>]
// Example: node tools/test-tuto.cjs http://127.0.0.1:19873/ "mysql -h127.0.0.1 -P19872 -uroot systeme" mobile vecu camp=2
// Signs up a new player and plays the whole tutorial by following the arrow only, in a muted headless browser.
'use strict';

const {chromium} = require('playwright-core');
const {execFileSync} = require('child_process');

const ETAPE_FIN = 20;
const ACTIONS_MAXIMUM = 400;
const AVANCES_SANS_FLECHE_MAXIMUM = 3;
const REPETITIONS_MAXIMUM = 4;
const ATTENTE_FLECHE_MS = 1500;
// Same value as DELAI_INACTIVITE in js/tuto.js.
const DELAI_INACTIVITE_MS = 5000;
const ATTENTE_STABLE_MS = 400;
const PAUSE_ENTRE_DEUX_POSITIONS_MS = 100;
const CONTEXTE_DETRUIT = 'Execution context was destroyed';
// The map reloads itself when ships arrive: a navigation started at that moment is aborted.
const NAVIGATION_INTERROMPUE = 'ERR_ABORTED';
const ERREUR_DELAI = 'TimeoutError';
const DELAI_CLIC_MS = 5000;
const APPEL_AU_COMBAT = '.appel__prendre';
const DUREE_MESSAGE_MS = 8000;
const ADRESSE_COMBAT = /p=combat/;
const CLE_BOMBARDER = 'bombarder';
const SCENE_DE_BOMBARDEMENT = '.bombardement-en-cours .bombardement';
const PAGINATION = '.hologramme__rang';
const ORDRES_DONNES = 2;
const ATTENTE_COMBAT_MS = 40000;
const MOT_DE_PASSE = 'secret1';
const NOM_RENOMMAGE = 'Robotia';
const FORMAT_MOBILE = 'mobile';
const MODE_VECU = 'vecu';
const OPTION_CAMP = 'camp=';
const OPTION_ARRET = 'arret=';
const HEURES_VECUES = 6;
const ECRAN_BUREAU = {width: 1400, height: 900};
const ECRAN_MOBILE = {width: 390, height: 844};
const ETAPE_EXPLORATION = 4;
const SELECTEUR_ACTION_LOCALE = '[data-bascule], [data-flotte-creer], [data-flotte-annuler], .curseur__valeur, .case-flotte input, [data-tuto-decocher], .carte__systeme, .carte__zone, #carte-retour';
const PLANETES_PAR_ETAPE = {
    7: ['cible'], 9: ['deux'], 10: ['deux'], 11: ['deux'], 12: ['mere'],
    13: ['deux'], 14: ['deux'], 17: ['deux'], 18: ['trois'], 19: ['deux', 'trois'],
};
const TYPES_PAR_ETAPE = {
    4: ['reconnaissance'],
    7: ['fregate', 'barge', 'troupe_assaut', 'chasseur'],
    9: ['reconnaissance'],
    10: ['chasseur'],
    11: ['fregate', 'barge', 'troupe_assaut', 'chasseur', 'bombardier'],
    12: ['fregate', 'barge', 'troupe_assaut', 'chasseur'],
    13: ['transport_perso'],
    14: ['transport_perso'],
    17: ['transport_perso'],
    18: ['restrictor'],
    19: ['barge', 'troupe_assaut'],
};

const [base, commandeSql, ...options] = process.argv.slice(2);
const arret = Number((options.find((option) => option.startsWith(OPTION_ARRET)) || OPTION_ARRET + ETAPE_FIN).slice(OPTION_ARRET.length));
if (!base || !commandeSql) {
    console.error('Usage: node tools/test-tuto.cjs <base url> "<mysql command prefix>" [' + FORMAT_MOBILE + '] [' + MODE_VECU + '] [camp=<id>] [arret=<step>]');
    process.exit(2);
}

let echecs = 0;

function sql(requete) {
    const morceaux = commandeSql.split(' ');
    return execFileSync(morceaux[0], morceaux.slice(1).concat(['-N', '-B', '-e', requete]), {encoding: 'utf8'}).trim();
}

function noter(etape, page, fleche, resultat) {
    if (resultat.startsWith('FAIL')) {
        echecs++;
    }
    console.log(String(etape).padStart(5) + ' | ' + page.padEnd(16) + ' | ' + fleche.padEnd(60) + ' | ' + resultat);
}

function planetesDuTuto(idJoueur) {
    const voisin = sql('SELECT id_systeme_voisin FROM joueur WHERE id=' + idJoueur);
    const planetes = {mere: sql('SELECT id FROM planete WHERE gouverneur=' + idJoueur + ' ORDER BY id LIMIT 1')};
    if (voisin !== 'NULL' && voisin !== '') {
        const duSysteme = sql('SELECT id FROM planete WHERE id_systeme=' + voisin + ' ORDER BY id').split('\n');
        planetes.cible = duSysteme[0];
        planetes.deux = duSysteme[1];
        planetes.trois = duSysteme[2] || duSysteme[1];
    }
    return planetes;
}

function trajetsEnCours(idJoueur) {
    const lignes = sql('SELECT id, type, IFNULL(id_destination, 0), exploration FROM vaisseau WHERE id_joueur=' + idJoueur + ' AND arrivee IS NOT NULL');
    const trajets = new Map();
    if (lignes === '') {
        return trajets;
    }
    for (const ligne of lignes.split('\n')) {
        const [id, type, destination, exploration] = ligne.split('\t');
        trajets.set(id, {type: type, destination: destination, exploration: exploration === '1'});
    }
    return trajets;
}

// Changes whenever an action moves the game forward; credits are left out because income alone changes them.
function empreinte(idJoueur) {
    return sql('SELECT CONCAT_WS("/",'
        + ' (SELECT COUNT(*) FROM construction WHERE id_joueur=' + idJoueur + '),'
        + ' (SELECT COUNT(*) FROM production WHERE id_joueur=' + idJoueur + '),'
        + ' (SELECT COUNT(*) FROM vaisseau WHERE id_joueur=' + idJoueur + '),'
        + ' (SELECT COUNT(*) FROM vaisseau WHERE id_joueur=' + idJoueur + ' AND id_hote IS NOT NULL),'
        + ' (SELECT COUNT(*) FROM vaisseau WHERE id_joueur=' + idJoueur + ' AND arrivee IS NOT NULL),'
        + ' (SELECT COUNT(*) FROM perso WHERE id_joueur=' + idJoueur + '),'
        + ' (SELECT SUM(nb_usine_vaiss_leger + nb_usine_ressource + nb_academie + station_niveau + (station_fin IS NOT NULL)) FROM planete WHERE gouverneur=' + idJoueur + '))');
}

function verifierNouveauxTrajets(etape, avant, apres, planetes) {
    for (const [id, trajet] of apres) {
        if (avant.has(id)) {
            continue;
        }
        const types = TYPES_PAR_ETAPE[etape] || [];
        if (!types.includes(trajet.type)) {
            noter(etape, 'trajet', trajet.type + ' #' + id, 'FAIL : type non attendu à cette étape');
            continue;
        }
        if (etape === ETAPE_EXPLORATION) {
            noter(etape, 'trajet', trajet.type + ' en exploration', trajet.exploration ? 'ok' : 'FAIL : pas une exploration');
            continue;
        }
        const attendues = (PLANETES_PAR_ETAPE[etape] || []).map((nom) => planetes[nom]);
        const nomTrouve = Object.keys(planetes).find((nom) => planetes[nom] === trajet.destination) || 'planète ' + trajet.destination;
        noter(etape, 'trajet', trajet.type + ' vers ' + nomTrouve, attendues.includes(trajet.destination) ? 'ok' : 'FAIL : attendu ' + PLANETES_PAR_ETAPE[etape].join(' ou '));
    }
}

function avancerLeTemps(idJoueur) {
    const passe = 'NOW() - INTERVAL 1 SECOND';
    sql('UPDATE construction SET fin=' + passe + ' WHERE id_joueur=' + idJoueur + ' AND fin > NOW()');
    sql('UPDATE production SET fin=' + passe + ' WHERE id_joueur=' + idJoueur + ' AND fin > NOW()');
    sql('UPDATE planete SET station_fin=' + passe + ' WHERE gouverneur=' + idJoueur + ' AND station_fin > NOW()');
    sql('UPDATE vaisseau SET arrivee=' + passe + ' WHERE id_joueur=' + idJoueur + ' AND arrivee > NOW()');
    sql('UPDATE perso SET arrivee=' + passe + ' WHERE id_joueur=' + idJoueur + ' AND arrivee > NOW()');
    sql('UPDATE perso SET fin_diplomatie=' + passe + ' WHERE id_joueur=' + idJoueur + ' AND fin_diplomatie > NOW()');
    sql('UPDATE perso SET fin_voyage_planetaire=' + passe + ' WHERE id_joueur=' + idJoueur + ' AND fin_voyage_planetaire > NOW()');
    sql('UPDATE perso SET fin_mort=' + passe + ' WHERE id_joueur=' + idJoueur + ' AND fin_mort > NOW()');
    sql('UPDATE perso SET fin_prison=' + passe + ' WHERE id_joueur=' + idJoueur + ' AND fin_prison > NOW()');
}

// A player who left the game for hours, after spending every credit elsewhere.
function vieillir(idJoueur) {
    sql('UPDATE joueur SET credits=0, credits_reste=0 WHERE id=' + idJoueur);
    sql('UPDATE planete SET revolte_maj=revolte_maj - INTERVAL ' + HEURES_VECUES + ' HOUR, defense_maj=defense_maj - INTERVAL ' + HEURES_VECUES + ' HOUR'
        + ' WHERE id_systeme IN (SELECT id_systeme FROM (SELECT id_systeme FROM planete WHERE gouverneur=' + idJoueur
        + ' UNION SELECT id_systeme_voisin FROM joueur WHERE id=' + idJoueur + ') AS secteur)');
}

async function stabiliser(page) {
    await page.waitForLoadState('networkidle').catch(() => {});
    await page.waitForTimeout(ATTENTE_STABLE_MS);
    await attendreLaFinDuDefilement(page);
}

// The arrow brings its target into view with a smooth scroll: it only points at it once the page has stopped.
async function attendreLaFinDuDefilement(page) {
    const lirePosition = () => page.evaluate(() => document.querySelector('main').scrollTop).catch(() => null);
    let avant = await lirePosition();
    for (;;) {
        await page.waitForTimeout(PAUSE_ENTRE_DEUX_POSITIONS_MS);
        const maintenant = await lirePosition();
        if (maintenant === avant) {
            return;
        }
        avant = maintenant;
    }
}

// A map click sends the order and then reloads the page, which can land in the middle of a read.
async function lireLaPage(page, lecture, argument) {
    for (;;) {
        try {
            return await page.evaluate(lecture, argument);
        } catch (erreur) {
            if (!erreur.message.includes(CONTEXTE_DETRUIT)) {
                throw erreur;
            }
            await stabiliser(page);
        }
    }
}

async function allerA(page, adresse) {
    for (;;) {
        try {
            await page.goto(adresse);
            return;
        } catch (erreur) {
            if (!erreur.message.includes(NAVIGATION_INTERROMPUE)) {
                throw erreur;
            }
            await stabiliser(page);
        }
    }
}

async function fermerFenetres(page, etape) {
    for (;;) {
        const titre = await lireLaPage(page, () => {
            const information = document.querySelector('dialog[open]');
            if (information) {
                const nommage = information.querySelector('input[name="nom"]');
                if (nommage) {
                    nommage.value = 'Robot ' + information.querySelector('input[name="systeme"]').value;
                    nommage.form.requestSubmit();
                    return information.getAttribute('aria-label') + ' (nommer ' + nommage.value + ')';
                }
                information.querySelector('form[method="dialog"] button').click();
                return information.getAttribute('aria-label') + ' (fermer)';
            }
            const fenetre = [...document.querySelectorAll('.rapport')].find((noeud) => !noeud.hidden);
            if (!fenetre) {
                return null;
            }
            for (const classe of ['.rapport__resoudre', '.rapport__passer', '.rapport__fermer']) {
                const bouton = fenetre.querySelector(classe);
                if (bouton && !bouton.hidden) {
                    bouton.click();
                    return fenetre.getAttribute('aria-label') + ' (' + classe.replace('.rapport__', '') + ')';
                }
            }
            return fenetre.getAttribute('aria-label') + ' (sans bouton)';
        });
        if (titre === null) {
            return;
        }
        if (titre.endsWith('(sans bouton)')) {
            noter(etape, 'fenêtre', titre, 'FAIL : fenêtre sans bouton pour la fermer');
            return;
        }
        if (titre.endsWith('(fermer)')) {
            noter(etape, 'fenêtre', titre.replace(' (fermer)', ''), 'vue');
        }
        if (titre.includes('(nommer ')) {
            noter(etape, 'fenêtre', titre, 'nommé');
        }
        await page.waitForTimeout(ATTENTE_STABLE_MS);
    }
}

// A battle calls the player: he takes command, gives his first orders, leaves the rest to the AI and reads the outcome.
async function combattre(page, etape) {
    const appel = page.locator(APPEL_AU_COMBAT);
    if (!await appel.isVisible()) {
        return false;
    }
    const lieu = await page.locator('.appel__lieu').textContent();
    await appel.click();
    await page.waitForURL(ADRESSE_COMBAT);
    const sortie = page.locator('.combat__fin a');
    const ordre = page.locator('.combat-ordres button:enabled').first();
    let donnes = 0;
    while (donnes < ORDRES_DONNES) {
        await ordre.or(sortie).first().waitFor({timeout: ATTENTE_COMBAT_MS});
        if (await sortie.isVisible()) {
            break;
        }
        await ordre.click();
        const visee = page.locator('.unite--visee').first();
        if (await visee.isVisible()) {
            await visee.click();
        }
        donnes++;
        await page.waitForTimeout(ATTENTE_STABLE_MS);
    }
    if (!await sortie.isVisible()) {
        await page.locator('.combat-commandes__passer').click();
        await sortie.waitFor({timeout: ATTENTE_COMBAT_MS});
    }
    noter(etape, 'combat', lieu + ' : ' + donnes + ' ordre(s) donné(s)', donnes > 0 ? 'ok' : 'FAIL : aucun ordre à donner');
    await sortie.click();
    await stabiliser(page);
    return true;
}

// Takes the element right under the arrow tip, as a player would, then checks it is what the page asks for.
async function lireFleche(page) {
    return lireLaPage(page, (selecteurLocal) => {
        const principale = document.querySelector('main.md3-page');
        const fleche = document.querySelector('.tuto-fleche');
        if (!principale || !fleche) {
            return null;
        }
        const rectangle = fleche.getBoundingClientRect();
        const versLeHaut = fleche.classList.contains('tuto-fleche--vers-le-haut');
        const x = rectangle.left + rectangle.width / 2;
        const y = versLeHaut ? rectangle.top - 4 : rectangle.bottom + 4;
        const touche = document.elementsFromPoint(x, y).find((noeud) => !noeud.classList.contains('tuto-fleche'));
        if (!touche) {
            return {erreur: 'la pointe de la flèche ne touche rien'};
        }
        if (touche.closest('.messages')) {
            return {masquee: 'message temporaire'};
        }
        if (touche.closest('.rapport, .appel, dialog')) {
            return {fenetre: true};
        }
        const cible = touche.closest('[data-tuto], a[href], button, input');
        if (!cible) {
            return {erreur: 'la flèche vise ' + touche.tagName.toLowerCase() + '.' + touche.className + ', rien de cliquable'};
        }
        const cles = (principale.dataset.tutoCible || '').split(' ').filter((cle) => cle !== '');
        const clesCible = (cible.getAttribute('data-tuto') || '').split(' ');
        const lienDuMenu = principale.dataset.tutoMenu && cible.getAttribute('href') === '?p=' + principale.dataset.tutoMenu;
        let champDuBouton = false;
        if (cible.matches('.curseur__valeur') && cible.form) {
            for (const noeud of cible.form.querySelectorAll('[data-tuto]')) {
                if (noeud.getAttribute('data-tuto').split(' ').some((cle) => cles.includes(cle))) {
                    champDuBouton = true;
                }
            }
        }
        const attendue = lienDuMenu || champDuBouton || clesCible.some((cle) => cles.includes(cle));
        cible.setAttribute('data-robot-cible', '1');
        return {
            description: cible.tagName.toLowerCase() + ' ' + (cible.getAttribute('data-tuto') || cible.getAttribute('href') || cible.getAttribute('name') || '') + (cible.disabled ? ' (grisé)' : ''),
            attendue: attendue,
            nombre: cible.type === 'number',
            requis: principale.dataset.tutoRequis ? Number(principale.dataset.tutoRequis) : null,
            maximum: cible.type === 'number' ? Number(cible.max) : null,
            grise: cible.disabled,
            locale: cible.matches(selecteurLocal),
        };
    }, SELECTEUR_ACTION_LOCALE);
}

// Read under a message or while the page refreshes, a wrong arrow only counts when it stays wrong.
function douteuse(fleche) {
    return fleche !== null && !fleche.fenetre && !fleche.attendue;
}

// A bubble with a button (icon tour, explanation, rule to acknowledge) is read and closed like a player would.
async function lireBulle(page) {
    return lireLaPage(page, () => {
        const visible = (noeud) => noeud.getBoundingClientRect().width > 0;
        const bouton = [...document.querySelectorAll('.guide button:not(.guide__quitter)')].find(visible);
        if (!bouton) {
            return null;
        }
        bouton.setAttribute('data-robot-bulle', '1');
        return [...document.querySelectorAll('.guide__texte')].find(visible).textContent.trim().slice(0, 40) + ' [' + bouton.textContent.trim() + ']';
    });
}

// Every order of the officer is written down once: it must stay whole, and he only stands over the window of the page on a phone.
async function ecouterLOfficier(page, etape, entendues) {
    const parole = await lireLaPage(page, () => {
        const texte = [...document.querySelectorAll('.guide__texte')].find((noeud) => noeud.getBoundingClientRect().width > 0);
        if (!texte) {
            return null;
        }
        const bulle = document.querySelector('.guide__bulle').getBoundingClientRect();
        const fenetre = document.querySelector('main').getBoundingClientRect();
        const surTelephone = window.matchMedia('(max-width: 799px)').matches;
        const aSaPlace = surTelephone || bulle.right <= fenetre.left || bulle.top >= fenetre.bottom;
        const guide = document.querySelector('.guide');
        const entier = guide.scrollHeight <= guide.clientHeight;
        return {texte: texte.textContent.trim(), lisible: aSaPlace && bulle.top > fenetre.top && entier};
    });
    if (parole === null || entendues.has(parole.texte)) {
        return;
    }
    entendues.add(parole.texte);
    noter(etape, 'officier', parole.texte, parole.lisible ? 'ok' : 'FAIL : la bulle déborde');
}

async function agir(page, fleche) {
    const cible = page.locator('[data-robot-cible="1"]').first();
    try {
        await agirSurLaCible(cible, fleche);
    } catch (erreur) {
        // The target is gone when an order reloaded the map, and covered when a battle called just before the click.
        const appele = await page.locator(APPEL_AU_COMBAT).isVisible();
        if (erreur.name !== ERREUR_DELAI || (await cible.count() > 0 && !appele)) {
            throw erreur;
        }
    }
    await lireLaPage(page, () => {
        const marque = document.querySelector('[data-robot-cible]');
        if (marque) {
            marque.removeAttribute('data-robot-cible');
        }
    });
    await stabiliser(page);
}

async function agirSurLaCible(cible, fleche) {
    if (fleche.nombre) {
        const valeur = fleche.requis === null ? fleche.maximum : Math.min(fleche.requis, fleche.maximum);
        await cible.fill(String(valeur));
        await cible.dispatchEvent('input');
        await cible.dispatchEvent('change');
    } else {
        const champNom = await cible.evaluate((noeud) => {
            const champ = noeud.form ? noeud.form.querySelector('input.md3-text[name="nom"]') : null;
            return champ !== null && champ.closest('[data-panneau]') !== null;
        });
        if (champNom) {
            await cible.evaluate((noeud, nom) => {
                noeud.form.querySelector('input.md3-text[name="nom"]').value = nom;
            }, NOM_RENOMMAGE);
        }
        await cible.click({timeout: DELAI_CLIC_MS});
    }
}

async function main() {
    const navigateur = await chromium.launch({channel: 'chrome', args: ['--mute-audio']});
    const ecran = options.includes(FORMAT_MOBILE) ? ECRAN_MOBILE : ECRAN_BUREAU;
    const contexte = await navigateur.newContext({viewport: ecran, reducedMotion: 'reduce'});
    await contexte.addInitScript(() => {
        localStorage.setItem('musique_muet', '1');
    });
    // The robot does not wait for the arrow as long as a player who does nothing.
    await contexte.addInitScript((delai) => {
        const attendre = window.setTimeout;
        window.setTimeout = (action, duree, ...suite) => {
            const pourLaFleche = duree === delai && new Error().stack.includes('js/tuto.js');
            return attendre(action, pourLaFleche ? 0 : duree, ...suite);
        };
    }, DELAI_INACTIVITE_MS);
    const page = await contexte.newPage();
    page.on('pageerror', (erreur) => noter('-', 'js', erreur.message.slice(0, 60), 'FAIL : erreur JS'));
    page.on('response', (reponse) => {
        if (reponse.status() >= 500) {
            noter('-', 'http', reponse.url().replace(base, '').slice(0, 60), 'FAIL : HTTP ' + reponse.status());
        }
    });

    const nom = 'Robot' + Date.now().toString().slice(-6);
    await page.goto(base + '?p=inscription');
    await page.fill('#nom', nom);
    await page.fill('#mdp', MOT_DE_PASSE);
    const campChoisi = (options.find((option) => option.startsWith(OPTION_CAMP)) || '').slice(OPTION_CAMP.length);
    await (campChoisi === '' ? page.locator('input[name="camp"]').first() : page.locator('input[name="camp"][value="' + campChoisi + '"]')).check();
    await page.locator('form[action="index.php?p=inscrire"] [type="submit"]').click();
    await stabiliser(page);
    const idJoueur = sql("SELECT id FROM joueur WHERE nom='" + nom + "'");
    if (idJoueur === '') {
        console.error('Inscription impossible pour ' + nom);
        process.exit(1);
    }
    console.log('joueur ' + nom + ' (#' + idJoueur + ')');
    console.log('étape | page             | flèche' + ' '.repeat(54) + ' | résultat');
    await page.goto(base + '?p=tableauBord');
    await stabiliser(page);

    let sansFleche = 0;
    let actionLocale = false;
    const repetitions = new Map();
    const entendues = new Set();
    for (let action = 0; action < ACTIONS_MAXIMUM; action++) {
        const etape = Number(sql('SELECT etape_tuto FROM joueur WHERE id=' + idJoueur));
        if (etape >= arret) {
            noter(etape, 'fin', arret === ETAPE_FIN ? 'tutoriel terminé' : 'arrêt demandé', 'ok');
            break;
        }
        if (options.includes(MODE_VECU) && !actionLocale) {
            vieillir(idJoueur);
            await page.reload();
            await stabiliser(page);
        }
        await fermerFenetres(page, etape);
        if (await combattre(page, etape)) {
            continue;
        }
        await page.waitForSelector('.tuto-fleche', {timeout: ATTENTE_FLECHE_MS}).catch(() => {});
        await attendreLaFinDuDefilement(page);
        await ecouterLOfficier(page, etape, entendues);
        const bulle = await lireBulle(page);
        if (bulle !== null) {
            const pageBulle = new URL(page.url()).searchParams.get('p') || 'accueil';
            const cle = etape + '|' + pageBulle + '|' + bulle;
            repetitions.set(cle, (repetitions.get(cle) || 0) + 1);
            if (repetitions.get(cle) > REPETITIONS_MAXIMUM) {
                noter(etape, pageBulle, 'bulle : ' + bulle, 'FAIL : même bulle répétée sans progrès');
                break;
            }
            noter(etape, pageBulle, 'bulle : ' + bulle, 'ok');
            await page.locator('[data-robot-bulle="1"]').first().click();
            await stabiliser(page);
            continue;
        }
        let fleche = await lireFleche(page);
        if (douteuse(fleche)) {
            await page.waitForTimeout(DUREE_MESSAGE_MS);
            fleche = await lireFleche(page);
        }
        if (fleche !== null && fleche.fenetre) {
            continue;
        }
        const nomPage = new URL(page.url()).searchParams.get('p') || 'accueil';
        if (fleche === null) {
            sansFleche++;
            if (sansFleche > AVANCES_SANS_FLECHE_MAXIMUM) {
                noter(etape, nomPage, 'aucune flèche', 'FAIL : tuto bloqué, plus rien à suivre');
                break;
            }
            avancerLeTemps(idJoueur);
            await allerA(page, base + '?p=tableauBord');
            await stabiliser(page);
            continue;
        }
        sansFleche = 0;
        if (fleche.erreur) {
            noter(etape, nomPage, '?', 'FAIL : ' + fleche.erreur);
            break;
        }
        if (fleche.masquee) {
            noter(etape, nomPage, '?', 'FAIL : cible encore sous un ' + fleche.masquee);
            break;
        }
        let resultat = 'ok';
        if (fleche.grise) {
            resultat = 'FAIL : la flèche vise un élément grisé';
        } else if (!fleche.attendue) {
            resultat = 'FAIL : la flèche vise un élément que l\'étape ne demande pas';
        }
        const action = etape + '|' + nomPage + '|' + fleche.description;
        repetitions.set(action, (repetitions.get(action) || 0) + 1);
        if (repetitions.get(action) > REPETITIONS_MAXIMUM) {
            resultat = 'FAIL : même action répétée sans progrès, le tuto tourne en boucle';
        }
        noter(etape, nomPage, fleche.description, resultat);
        if (resultat !== 'ok') {
            break;
        }
        const planetes = planetesDuTuto(idJoueur);
        const avant = trajetsEnCours(idJoueur);
        const empreinteAvant = empreinte(idJoueur);
        await agir(page, fleche);
        if (fleche.description.includes(CLE_BOMBARDER)) {
            if (!await page.locator(SCENE_DE_BOMBARDEMENT).isVisible()) {
                noter(etape, nomPage, 'bombardement', 'FAIL : la scène ne se joue pas');
            }
            if (await page.locator(PAGINATION).count() > 0) {
                noter(etape, nomPage, 'bombardement', 'FAIL : plus d\'une fenêtre pour un bombardement');
            }
        }
        actionLocale = fleche.locale;
        verifierNouveauxTrajets(etape, avant, trajetsEnCours(idJoueur), planetes);
        if (empreinte(idJoueur) !== empreinteAvant) {
            repetitions.clear();
        }
    }
    const etapeFinale = Number(sql('SELECT etape_tuto FROM joueur WHERE id=' + idJoueur));
    if (etapeFinale < arret) {
        noter(etapeFinale, '-', 'parcours interrompu', 'FAIL : tutoriel non terminé');
    }
    await navigateur.close();
    console.log(echecs + ' échec(s)');
    process.exit(echecs === 0 ? 0 : 1);
}

main();
