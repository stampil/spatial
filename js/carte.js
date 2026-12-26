(function () {
    'use strict';

    const racine = document.getElementById('carte');
    if (!racine) {
        return;
    }

    const JETON = racine.dataset.jeton;
    const SVG_NS = 'http://www.w3.org/2000/svg';
    const ECHELLE_MIN = 0.1;
    const ECHELLE_MAX = 4;
    const ECHELLE_AJUSTEMENT_MAX = 2.2;
    const ECHELLE_BASE = 1;
    const ECHELLE_DE_MES_SYSTEMES_MAX = 1.15;
    const ECHELLE_LISIBLE = 0.42;
    const ECHELLE_DEPART = 0.8;
    const HAUTEUR_DE_REFERENCE = 700;
    const ECART_ENTRE_NOMS = 4;
    const DESCENTE_NOM = 4;
    const MARGE_AJUSTEMENT = 24;
    const VERRE_LIBRE = {haut: 0, bas: 0};
    const ETENDUE_MIN = 300;
    const RAYON_TOUCHER = 24;
    // The planets of a system stand together like seeds in a flower: the more there are, the smaller they get.
    const RAYON_GRAPPE = 40;
    const PART_DES_GLOBES = 0.88;
    const ANGLE_ENTRE_GLOBES = 2.399963;
    const DEBUT_DE_LA_GRAPPE = 0.5;
    const ECART_ANNEAU_DU_GLOBE = 1.2;
    const RAPPORT_LUMIERE = 1.75;
    const RAPPORT_HALO = 1.08;
    const PREFIXE_LUMIERE = 'carte-lumiere-';
    const LUMIERE = [
        {decalage: 0, opacite: 0.42},
        {decalage: 0.5, opacite: 0.16},
        {decalage: 1, opacite: 0}
    ];
    const REDUCTION_MIN = 0.4;
    const REDUCTION_MAX = 1.5;
    const SEUIL_GLISSER = 8;
    const PAS_ZOOM = 1.3;
    const NB_ETOILES = 160;
    const MARGE_ETOILES = 300;
    const GRAINE_ETOILES = 20221219;
    const MULTIPLICATEUR_ALEATOIRE = 1103515245;
    const INCREMENT_ALEATOIRE = 12345;
    const MODULE_ALEATOIRE = 2147483648;
    const DELAI_RECHARGE_MIN = 5000;
    const INTERVALLE_DES_AUTRES = 6000;
    const MILLISECONDES = window.Duree.MILLISECONDES;
    const ADRESSE_DES_AUTRES = 'trajets.php';
    const ADRESSE_CARTE = '?p=carte';
    const PARAMETRE_FLECHE = 'fleche';
    const ADRESSE_DEPART = '?p=deplacer';
    const ADRESSE_FENETRE = 'fenetre.php?planete=';
    const ADRESSE_SECTEUR = 'secteur.php?systeme=';
    const ADRESSE_ORDRE = 'ordre.php';
    const ID_DONNEES = 'carte-donnees';
    const BLOC_FENETRE = 'fenetre';
    const EVENEMENT_A_RAFRAICHIR = 'page-a-rafraichir';
    const EVENEMENT_ACTION_FAITE = 'action-faite';
    const EVENEMENT_CONTENU_AJOUTE = 'contenu-ajoute';
    const SYSTEME_INCONNU = 'un secteur inconnu';
    const CLASSE_CACHEE = 'carte__monde--cache';
    const CLASSE_SYSTEME_OUVERT = 'carte--systeme';
    const CLASSE_FENETRE_OUVERTE = 'carte--fenetre';
    const CLASSE_VOYAGE = 'carte--voyage';
    const CLASSE_FILTRE_ACTIF = 'carte--filtre';
    const CLASSE_RETENU = 'retenu';
    const CLASSE_SYSTEME_INTERDIT = 'carte__systeme--interdit';
    const CLASSE_ASTRE_CHOISI = 'astre--choisi';
    const CLASSE_ASTRE_VISE = 'astre--vise';
    const CLASSE_ASTRE_MENACE = 'astre--menace';
    const CLASSE_FANTOME = 'carte__fantome';
    const MESSAGE_ESCADRONS_LOCAUX = 'Sans hyperespace : ces escadrons ne changent de système qu\'à bord d\'un vaisseau.';
    const CLASSE_BANDEAU_ERREUR = 'carte__bandeau--erreur';
    const PREFIXE_TUTO_SYSTEME = 'systeme-';
    const FORME_VAISSEAU = '0,-7 6,6 -6,6';
    const TAILLE_HEROS_EN_ROUTE = 18;
    const ECART_HEROS_EN_ROUTE = 4;
    // The cards of the open system are drawn in units: the largest one with which they all fit is kept.
    const UNITE_DE_MESURE = 20;
    const UNITE_MIN = 11;
    const UNITE_MAX = 48;
    const LARGEUR_D_UN_ASTRE = 11.4;
    const ECART_DES_RANGEES = 0.5;
    const TOUCHES_DE_VALIDATION = ['Enter', ' '];
    const TOUCHE_ECHAP = 'Escape';
    const DEGRES_DEMI_TOUR = 180;
    const DECALAGE_ANGLE_FLECHE = 90;
    const TAILLE_POLICE_NOM = 15;
    const CONTOUR_NOM = 3;
    const DECALAGE_NOM = 19;
    const RAYON_ARME = 20;
    const COTE_IMAGE_ARME = 60;
    const HAUTEUR_TEXTE_ARME = 27;
    const ECART_ARME = 28;
    const PAS_ENTRE_ARMES = 46;
    const MARGE_ARME = 42;
    const POINTE_ARME = '0,-34 8,-24 -8,-24';
    const JAUGE_PLEINE = 100;
    const DECOUPE_ARME = 'carte-decoupe-arme';
    const CLASSE_ARME_HORS_CHAMP = 'carte__arme--hors-champ';
    const RAYON_ETOILE_MIN = 0.6;
    const RAYON_ETOILE_VARIATION = 1.2;

    const svgRacine = racine.querySelector('.carte__svg');
    const svgVols = racine.querySelector('.carte__vols');
    const secteur = document.getElementById('carte-secteur');
    const filtres = document.getElementById('carte-filtres');
    const feuille = document.getElementById('carte-feuille');
    const feuilleTitre = document.getElementById('carte-feuille-titre');
    const feuilleCorps = document.getElementById('carte-feuille-corps');
    const bandeau = document.getElementById('carte-bandeau');
    const bandeauTexte = document.getElementById('carte-bandeau-texte');
    const bandeauSuite = document.getElementById('carte-bandeau-suite');
    const boutonTrajets = document.getElementById('carte-trajets');
    const boutonRetour = document.getElementById('carte-retour');

    const systemes = {};
    const positions = {};
    const positionsPlanetes = {};
    const noeuds = {};
    const adaptables = [];
    const noms = [];
    const compteurs = [];
    const marqueurs = [];
    const marqueursDesAutres = [];
    const marqueursSysteme = [];
    const armes = [];
    const doigts = {};
    let DONNEES = null;
    let decalage = 0;
    let vue = {x: 0, y: 0, echelle: 1};
    let echelleDesNoms = null;
    let systemeDemande = null;
    let systemeOuvert = null;
    let filtreActif = null;
    let fenetre = null;
    let ordre = null;
    let envoiEnCours = false;
    let derniereDemande = 0;
    let geste = null;
    let prise = null;

    function lireLesDonnees() {
        DONNEES = JSON.parse(document.getElementById(ID_DONNEES).textContent);
        decalage = DONNEES.maintenant * MILLISECONDES - Date.now();
        DONNEES.systemes.forEach((systeme) => {
            systemes[systeme.id] = systeme;
            positions[systeme.id] = {x: systeme.x, y: systeme.y};
        });
    }

    function maintenant() {
        return (Date.now() + decalage) / MILLISECONDES;
    }

    function creer(nom, classe, texte) {
        const noeud = document.createElement(nom);
        noeud.className = classe;
        noeud.textContent = texte;
        return noeud;
    }

    function creerSvg(nom, attributs = {}) {
        const noeud = document.createElementNS(SVG_NS, nom);
        Object.keys(attributs).forEach((cle) => {
            noeud.setAttribute(cle, attributs[cle]);
        });
        return noeud;
    }

    function creerLigne(classe, depart, arrivee) {
        return creerSvg('line', {'class': classe, x1: depart.x, y1: depart.y, x2: arrivee.x, y2: arrivee.y});
    }

    // A line broken at each star of the way, with a dot on the stars the map does not show.
    function creerChemin(classe, chemin) {
        const groupe = creerSvg('g', {'class': classe});
        const points = chemin.map((etape) => etape.x + ',' + etape.y).join(' ');
        groupe.append(creerSvg('polyline', {'class': 'carte__route', points: points}));
        chemin.filter((etape) => etape.connue === false).forEach((etape) => {
            groupe.append(creerLigne('carte__escale', etape, etape));
        });
        return groupe;
    }

    function creerCercle(classe, centre, attributs = {}) {
        return creerSvg('circle', Object.assign({'class': classe, cx: centre.x, cy: centre.y}, attributs));
    }

    // Names keep the same size on screen whatever the zoom.
    function dimensionnerNom(nom, echelle) {
        nom.setAttribute('font-size', TAILLE_POLICE_NOM / echelle);
        nom.setAttribute('stroke-width', CONTOUR_NOM / echelle);
    }

    function surValidation(noeud, action) {
        noeud.addEventListener('keydown', (evenement) => {
            if (TOUCHES_DE_VALIDATION.includes(evenement.key)) {
                evenement.preventDefault();
                action();
            }
        });
    }

    async function envoyer(adresse, champs) {
        envoiEnCours = true;
        const corps = new URLSearchParams();
        corps.append('csrf_token', JETON);
        Object.keys(champs).forEach((cle) => {
            [].concat(champs[cle]).forEach((valeur) => {
                corps.append(cle, valeur);
            });
        });
        try {
            await window.Requete.envoyer(adresse, corps);
        } catch (erreur) {
            window.Requete.signalerUnePanne();
            bandeauTexte.textContent = 'Ordre non confirmé (' + erreur.message + ') : vérifiez vos flottes avant de recommencer.';
            bandeau.classList.add(CLASSE_BANDEAU_ERREUR);
            bandeauSuite.hidden = true;
            return;
        } finally {
            envoiEnCours = false;
        }
        lacherOrdre();
        document.dispatchEvent(new Event(EVENEMENT_ACTION_FAITE));
    }

    // Two updates never follow each other closely, even when a trip seems to end again and again.
    function demanderUneMiseAJour() {
        if (Date.now() - derniereDemande < DELAI_RECHARGE_MIN) {
            return;
        }
        derniereDemande = Date.now();
        document.dispatchEvent(new Event(EVENEMENT_A_RAFRAICHIR));
    }

    function adapter(fonction) {
        adaptables.push(fonction);
        fonction(vue.echelle);
    }

    function appliquerVue() {
        monde.setAttribute('transform', 'translate(' + vue.x + ' ' + vue.y + ') scale(' + vue.echelle + ')');
        adaptables.forEach((fonction) => {
            fonction(vue.echelle);
        });
        choisirLesNoms();
        placerMarqueurs();
    }

    function taille() {
        const rectangle = svgRacine.getBoundingClientRect();
        return {largeur: rectangle.width, hauteur: rectangle.height};
    }

    // A tall screen opens the map closer: its systems keep the same share of the glass.
    function aLaTailleDuVerre(echelle) {
        return echelle * Math.max(1, racine.clientHeight / HAUTEUR_DE_REFERENCE);
    }

    // The smallest rectangle that holds every point.
    function cadreDe(points) {
        const abscisses = points.map((point) => point.x);
        const ordonnees = points.map((point) => point.y);
        return {
            gauche: Math.min(...abscisses),
            droite: Math.max(...abscisses),
            haut: Math.min(...ordonnees),
            bas: Math.max(...ordonnees)
        };
    }

    function centrerSur(point, echelle, prise = VERRE_LIBRE) {
        const dimensions = taille();
        vue.echelle = echelle;
        vue.x = dimensions.largeur / 2 - point.x * echelle;
        vue.y = (dimensions.hauteur + prise.haut - prise.bas) / 2 - point.y * echelle;
        appliquerVue();
    }

    // The height taken over the map: by the legend at the top, by the banner of an order or the filters at the bottom.
    function hauteurPrise() {
        const legende = racine.querySelector('.carte__legende');
        const premier = [bandeau, filtres].find((element) => element.offsetParent !== null);
        return {
            haut: legende.offsetParent === null ? 0 : legende.offsetTop + legende.offsetHeight,
            bas: racine.clientHeight - premier.offsetTop
        };
    }

    // The systems grow with the scale, so their own room counts with the distances.
    function ajuster(points, echelleMax) {
        const dimensions = taille();
        const cadre = cadreDe(points);
        const largeur = Math.max(cadre.droite - cadre.gauche, ETENDUE_MIN) + 2 * RAYON_GRAPPE;
        const hauteur = Math.max(cadre.bas - cadre.haut, ETENDUE_MIN) + 2 * RAYON_GRAPPE;
        const prise = hauteurPrise();
        const echelle = Math.min(
            (dimensions.largeur - 2 * MARGE_AJUSTEMENT) / largeur,
            (dimensions.hauteur - prise.haut - prise.bas - 2 * MARGE_AJUSTEMENT) / hauteur,
            echelleMax
        );
        const centre = {x: (cadre.gauche + cadre.droite) / 2, y: (cadre.haut + cadre.bas) / 2};
        centrerSur(centre, Math.max(ECHELLE_MIN, echelle), prise);
    }

    function zoomer(facteur, centreX, centreY) {
        const nouvelle = Math.min(ECHELLE_MAX, Math.max(ECHELLE_MIN, vue.echelle * facteur));
        const rapport = nouvelle / vue.echelle;
        vue.x = centreX - (centreX - vue.x) * rapport;
        vue.y = centreY - (centreY - vue.y) * rapport;
        vue.echelle = nouvelle;
        appliquerVue();
    }

    function zoomerAuCentre(facteur) {
        const dimensions = taille();
        zoomer(facteur, dimensions.largeur / 2, dimensions.hauteur / 2);
    }

    function aleatoire(graine) {
        let etat = graine;
        return () => {
            etat = (etat * MULTIPLICATEUR_ALEATOIRE + INCREMENT_ALEATOIRE) % MODULE_ALEATOIRE;
            return etat / MODULE_ALEATOIRE;
        };
    }

    const monde = creerSvg('g');
    const calqueEtoiles = creerSvg('g');
    const calqueLignes = creerSvg('g');
    const calqueSystemes = creerSvg('g');
    const calqueMarqueurs = creerSvg('g');
    // The trips of the others change while the map is open: they have layers of their own.
    const calqueLignesDesAutres = creerSvg('g');
    const calqueApercu = creerSvg('g');
    const calqueMarqueursDesAutres = creerSvg('g');
    monde.append(calqueEtoiles, calqueLignes, calqueLignesDesAutres, calqueApercu, calqueSystemes, calqueMarqueursDesAutres, calqueMarqueurs);
    svgRacine.append(monde);
    // Drawn in screen pixels, above the open system: its trips, then the weapons, which never leave the frame.
    const calqueRoutesDuSysteme = creerSvg('g');
    const calqueVaisseauxDuSysteme = creerSvg('g');
    const calqueArmes = creerSvg('g');
    svgVols.append(calqueRoutesDuSysteme, calqueVaisseauxDuSysteme, calqueArmes);

    function dessinerEtoiles() {
        const cadre = cadreDe(Object.values(positions));
        const largeur = cadre.droite - cadre.gauche + 2 * MARGE_ETOILES;
        const hauteur = cadre.bas - cadre.haut + 2 * MARGE_ETOILES;
        const hasard = aleatoire(GRAINE_ETOILES);
        for (let i = 0; i < NB_ETOILES; i++) {
            const etoile = creerSvg('circle', {
                'class': 'carte__etoile',
                cx: cadre.gauche - MARGE_ETOILES + hasard() * largeur,
                cy: cadre.haut - MARGE_ETOILES + hasard() * hauteur
            });
            const rayon = RAYON_ETOILE_MIN + hasard() * RAYON_ETOILE_VARIATION;
            calqueEtoiles.append(etoile);
            adapter((echelle) => {
                etoile.setAttribute('r', rayon / echelle);
            });
        }
    }

    // Zoomed out, the systems shrink with the map so that neighbours never cover each other.
    function reductionDesSystemes(echelle) {
        return Math.min(REDUCTION_MAX, Math.max(REDUCTION_MIN, echelle));
    }

    function seRecouvrent(premier, second) {
        return premier.gauche < second.droite && second.gauche < premier.droite && premier.haut < second.bas && second.haut < premier.bas;
    }

    // The room a system takes on screen, and the room its name takes under it.
    function cadreDeLaGrappe(systeme, rayon) {
        const x = systeme.x * vue.echelle;
        const y = systeme.y * vue.echelle;
        return {id: systeme.id, gauche: x - rayon, droite: x + rayon, haut: y - rayon, bas: y + rayon};
    }

    function cadreDuNom(nom, decalageDuNom) {
        const x = nom.systeme.x * vue.echelle;
        const base = nom.systeme.y * vue.echelle + decalageDuNom;
        const demi = nom.largeur / 2 + ECART_ENTRE_NOMS;
        return {
            id: nom.systeme.id,
            decalage: decalageDuNom,
            gauche: x - demi,
            droite: x + demi,
            haut: base - TAILLE_POLICE_NOM,
            bas: base + DESCENTE_NOM
        };
    }

    // Every name that has room is shown, under its system or else above it, those of the player first.
    function choisirLesNoms() {
        if (systemeOuvert !== null || echelleDesNoms === vue.echelle) {
            return;
        }
        echelleDesNoms = vue.echelle;
        const rayon = RAYON_GRAPPE * reductionDesSystemes(vue.echelle);
        const occupes = DONNEES.systemes.map((systeme) => cadreDeLaGrappe(systeme, rayon));
        noms.forEach((nom) => {
            nom.noeud.style.display = '';
            if (nom.largeur === 0) {
                nom.largeur = nom.noeud.getComputedTextLength() * vue.echelle;
            }
            const cadres = [cadreDuNom(nom, rayon + DECALAGE_NOM), cadreDuNom(nom, -rayon - DESCENTE_NOM)];
            const libre = cadres.find((cadre) => !occupes.some((autre) => autre.id !== cadre.id && seRecouvrent(autre, cadre)));
            if (libre === undefined && !nom.systeme.moi) {
                nom.noeud.style.display = 'none';
                return;
            }
            const retenu = libre || cadres[0];
            occupes.push(retenu);
            nom.noeud.setAttribute('y', nom.systeme.y + retenu.decalage / vue.echelle);
        });
    }

    function dessinerLesLumieres() {
        const definitions = creerSvg('defs');
        Object.keys(DONNEES.lumieres).forEach((etoile) => {
            const degrade = creerSvg('radialGradient', {id: PREFIXE_LUMIERE + etoile});
            LUMIERE.forEach((palier) => {
                degrade.append(creerSvg('stop', {offset: palier.decalage, 'stop-color': DONNEES.lumieres[etoile], 'stop-opacity': palier.opacite}));
            });
            definitions.append(degrade);
        });
        calqueEtoiles.append(definitions);
    }

    function creerGlobe(planete, rang, nombre) {
        const distance = RAYON_GRAPPE * Math.sqrt((rang + DEBUT_DE_LA_GRAPPE) / nombre);
        const angle = rang * ANGLE_ENTRE_GLOBES;
        const rayon = RAYON_GRAPPE * PART_DES_GLOBES / Math.sqrt(nombre) / Math.SQRT2;
        const globe = creerSvg('g', {
            'class': 'globe',
            transform: 'translate(' + distance * Math.cos(angle) + ' ' + distance * Math.sin(angle) + ')'
        });
        globe.dataset.filtres = planete.filtres.join(' ');
        globe.classList.toggle('globe--inexplore', !planete.exploree);
        globe.append(creerSvg('image', {href: planete.miniature, x: -rayon, y: -rayon, width: 2 * rayon, height: 2 * rayon}));
        if (planete.couleur !== null) {
            globe.append(creerSvg('circle', {'class': 'globe__camp', r: rayon + ECART_ANNEAU_DU_GLOBE, stroke: planete.couleur}));
        }
        return globe;
    }

    // Centred on (0, 0): its planets around the light of its star.
    function creerGrappe(systeme) {
        const grappe = creerSvg('g', {'class': 'grappe'});
        const nombre = systeme.planetes.length;
        grappe.append(
            creerSvg('circle', {'class': 'grappe__lumiere', r: RAYON_GRAPPE * RAPPORT_LUMIERE, fill: 'url(#' + PREFIXE_LUMIERE + systeme.etoile + ')'}),
            creerSvg('circle', {'class': 'carte__halo', r: RAYON_GRAPPE * RAPPORT_HALO}),
            ...systeme.planetes.map((planete, rang) => creerGlobe(planete, rang, nombre))
        );
        return grappe;
    }

    function dessinerSysteme(systeme) {
        const groupe = creerSvg('g', {
            'class': 'carte__systeme',
            'data-systeme': systeme.id,
            role: 'button',
            tabindex: '0',
            'aria-label': systeme.nom + ', ' + systeme.camp
        });
        const grappe = creerGrappe(systeme);
        const zone = creerCercle('carte__zone', systeme, {'data-tuto': PREFIXE_TUTO_SYSTEME + systeme.id});
        const nom = creerSvg('text', {'class': 'carte__nom', x: systeme.x, 'text-anchor': 'middle'});
        nom.textContent = systeme.nom;
        if (systeme.couleur !== null) {
            nom.classList.add('carte__nom--camp');
            nom.style.setProperty('--camp', systeme.couleur);
        }
        groupe.append(grappe, nom, zone);
        surValidation(groupe, () => toucherSysteme(systeme.id));
        groupe.addEventListener('pointerenter', () => montrerChemin(systeme));
        groupe.addEventListener('focus', () => montrerChemin(systeme));
        groupe.addEventListener('pointerleave', cacherChemin);
        groupe.addEventListener('blur', cacherChemin);
        calqueSystemes.append(groupe);
        noeuds[systeme.id] = groupe;
        noms.push({systeme: systeme, noeud: nom, largeur: 0});
        adapter((echelle) => {
            const reduction = reductionDesSystemes(echelle);
            grappe.setAttribute('transform', 'translate(' + systeme.x + ' ' + systeme.y + ') scale(' + reduction / echelle + ')');
            zone.setAttribute('r', Math.max(RAYON_TOUCHER, RAYON_GRAPPE * reduction) / echelle);
            dimensionnerNom(nom, echelle);
        });
    }

    function dessinerRouteCommerciale(route) {
        const classe = route.tenue ? 'carte__commerce carte__commerce--tenu' : 'carte__commerce';
        calqueLignes.append(creerLigne(classe, positions[route.de], positions[route.vers]));
    }

    function creerEmbleme(heros) {
        const dessin = creerSvg('svg', {'class': 'carte__insigne', viewBox: [0, 0, heros.forme.largeur, heros.forme.hauteur].join(' ')});
        dessin.append(creerSvg('path', {d: heros.forme.trace, 'fill-rule': 'evenodd', style: '--camp:' + heros.couleur}));
        return dessin;
    }

    function tracerTrajet(trajet, chemin, calqueRoutes, calqueVaisseaux, liste) {
        calqueRoutes.append(creerChemin('carte__chemin', chemin));
        if (trajet.depart === null) {
            return;
        }
        const fleche = creerSvg('polygon', {'class': 'carte__vaisseau', points: FORME_VAISSEAU, 'data-infobulle': trajet.libelle});
        const compte = creerSvg('text', {'class': 'carte__nom', 'text-anchor': 'middle'});
        calqueVaisseaux.append(fleche, compte);
        let heros = null;
        if (trajet.heros !== null) {
            heros = creerEmbleme(trajet.heros);
            calqueVaisseaux.append(heros);
        }
        liste.push({trajet: trajet, fleche: fleche, compte: compte, heros: heros, chemin: chemin});
    }

    function dessinerTrajet(trajet, calqueRoutes, calqueVaisseaux, liste) {
        if (trajet.expedition || trajet.vers === trajet.de) {
            return;
        }
        tracerTrajet(trajet, trajet.chemin, calqueRoutes, calqueVaisseaux, liste);
    }

    function dessinerTrajetsDesAutres() {
        marqueursDesAutres.length = 0;
        calqueLignesDesAutres.replaceChildren();
        calqueMarqueursDesAutres.replaceChildren();
        DONNEES.autresTrajets.forEach((trajet) => {
            dessinerTrajet(trajet, calqueLignesDesAutres, calqueMarqueursDesAutres, marqueursDesAutres);
        });
    }

    function dessinerTrajetsDuSysteme() {
        marqueursSysteme.length = 0;
        calqueRoutesDuSysteme.replaceChildren();
        calqueVaisseauxDuSysteme.replaceChildren();
        if (systemeOuvert === null) {
            return;
        }
        DONNEES.enRoute.concat(DONNEES.autresTrajets).forEach((trajet) => {
            if (trajet.expedition || trajet.de !== systemeOuvert || trajet.vers !== systemeOuvert) {
                return;
            }
            const depart = positionsPlanetes[trajet.dePlanete];
            const arrivee = positionsPlanetes[trajet.versPlanete];
            if (depart && arrivee) {
                tracerTrajet(trajet, [depart, arrivee], calqueRoutesDuSysteme, calqueVaisseauxDuSysteme, marqueursSysteme);
            }
        });
    }

    // From 0 to 1 between two moments.
    function part(debut, fin) {
        return Math.min(1, Math.max(0, (maintenant() - debut) / (fin - debut)));
    }

    function avancementDuTrajet(trajet) {
        return trajet.arrivee === null ? 0 : part(trajet.depart, trajet.arrivee);
    }

    function ecartEntre(depart, arrivee) {
        return Math.hypot(arrivee.x - depart.x, arrivee.y - depart.y);
    }

    // Where a share of the way leads, and the direction followed there.
    function pointDuChemin(chemin, avancement) {
        let longueurTotale = 0;
        for (let i = 1; i < chemin.length; i += 1) {
            longueurTotale += ecartEntre(chemin[i - 1], chemin[i]);
        }
        let reste = longueurTotale * avancement;
        let angle = 0;
        for (let i = 1; i < chemin.length; i += 1) {
            const depart = chemin[i - 1];
            const arrivee = chemin[i];
            const longueur = ecartEntre(depart, arrivee);
            angle = Math.atan2(arrivee.y - depart.y, arrivee.x - depart.x) * DEGRES_DEMI_TOUR / Math.PI;
            if (reste < longueur) {
                const parcouru = reste / longueur;
                return {x: depart.x + (arrivee.x - depart.x) * parcouru, y: depart.y + (arrivee.y - depart.y) * parcouru, angle: angle};
            }
            reste -= longueur;
        }
        const fin = chemin[chemin.length - 1];
        return {x: fin.x, y: fin.y, angle: angle};
    }

    function placerHerosEnRoute(heros, droite, bas, echelle) {
        const cote = TAILLE_HEROS_EN_ROUTE / echelle;
        heros.setAttribute('width', cote);
        heros.setAttribute('height', cote);
        heros.setAttribute('x', droite - cote);
        heros.setAttribute('y', bas - cote);
    }

    // Puts a ship where its trip has brought it, nose towards the next star, with the time left below.
    function placerMarqueur(marqueur, echelle) {
        const trajet = marqueur.trajet;
        const point = pointDuChemin(marqueur.chemin, avancementDuTrajet(trajet));
        const x = point.x;
        const y = point.y;
        const angle = point.angle + DECALAGE_ANGLE_FLECHE;
        marqueur.fleche.setAttribute('transform', 'translate(' + x + ' ' + y + ') rotate(' + angle + ') scale(' + 1 / echelle + ')');
        marqueur.compte.textContent = window.Duree.formater(trajet.arrivee - maintenant());
        marqueur.compte.setAttribute('x', x);
        marqueur.compte.setAttribute('y', y + DECALAGE_NOM / echelle);
        dimensionnerNom(marqueur.compte, echelle);
        if (marqueur.heros !== null) {
            placerHerosEnRoute(marqueur.heros, x - ECART_HEROS_EN_ROUTE / echelle, y, echelle);
        }
    }

    function placerMarqueurs() {
        marqueurs.concat(marqueursDesAutres).forEach((marqueur) => placerMarqueur(marqueur, vue.echelle));
        marqueursSysteme.forEach((marqueur) => placerMarqueur(marqueur, 1));
        armes.forEach(placerArme);
    }

    // ---- The ultimate weapons, that every player sees wherever he looks

    function dessinerArmes() {
        const definitions = creerSvg('defs');
        const decoupe = creerSvg('clipPath', {id: DECOUPE_ARME});
        decoupe.append(creerSvg('circle', {r: RAYON_ARME}));
        definitions.append(decoupe);
        calqueArmes.append(definitions);
        DONNEES.armes.forEach(dessinerArme);
    }

    function dessinerArme(arme) {
        const groupe = creerSvg('g', {
            'class': 'carte__arme',
            'data-infobulle': arme.libelle,
            role: 'button',
            tabindex: '0',
            'aria-label': arme.libelle
        });
        const pointe = creerSvg('polygon', {'class': 'carte__arme-pointe', points: POINTE_ARME});
        const image = creerSvg('image', {
            href: DONNEES.portraitArme,
            x: -COTE_IMAGE_ARME / 2,
            y: -COTE_IMAGE_ARME / 2,
            width: COTE_IMAGE_ARME,
            height: COTE_IMAGE_ARME,
            'clip-path': 'url(#' + DECOUPE_ARME + ')'
        });
        const jauge = creerSvg('circle', {'class': 'carte__arme-jauge', r: RAYON_ARME, pathLength: JAUGE_PLEINE, transform: 'rotate(-90)'});
        const texte = creerSvg('text', {'class': 'carte__nom', y: -HAUTEUR_TEXTE_ARME, 'text-anchor': 'middle'});
        dimensionnerNom(texte, 1);
        groupe.append(pointe, creerSvg('circle', {'class': 'carte__arme-fond', r: RAYON_ARME}), image, jauge, texte);
        groupe.classList.toggle('carte__arme--en-charge', arme.tir !== null);
        calqueArmes.append(groupe);
        const marque = {arme: arme, groupe: groupe, pointe: pointe, jauge: jauge, texte: texte, point: null};
        surValidation(groupe, () => toucherArme(marque));
        groupe.addEventListener('click', () => toucherArme(marque));
        armes.push(marque);
    }

    function surLaGalaxie(point) {
        return {x: point.x * vue.echelle + vue.x, y: point.y * vue.echelle + vue.y};
    }

    // Where the weapon is on screen, or null when it has no place in what is shown.
    function pointDeLArme(arme) {
        if (systemeOuvert === null) {
            return surLaGalaxie(pointDuChemin(arme.chemin, avancementDuTrajet(arme)));
        }
        const depart = positionsPlanetes[arme.dePlanete];
        const arrivee = positionsPlanetes[arme.versPlanete];
        if (!depart || !arrivee) {
            return null;
        }
        return pointDuChemin([depart, arrivee], avancementDuTrajet(arme));
    }

    // At rest it stands beside its system or its planet, so as not to hide it.
    function decalageDeLArme(arme) {
        if (arme.arrivee !== null) {
            return {x: 0, y: 0};
        }
        let ecart = ECART_ARME;
        if (systemeOuvert !== null) {
            ecart = positionsPlanetes[arme.versPlanete].rayon;
        } else if (systemes[arme.vers]) {
            ecart += RAYON_GRAPPE * reductionDesSystemes(vue.echelle) * Math.SQRT1_2;
        }
        return {x: ecart + arme.rang * PAS_ENTRE_ARMES, y: -ecart};
    }

    function borner(valeur, longueur) {
        return Math.min(longueur - MARGE_ARME, Math.max(MARGE_ARME, valeur));
    }

    // Out of the frame, it holds to the edge and points to where it really is.
    function placerArme(marque) {
        const point = pointDeLArme(marque.arme);
        marque.groupe.classList.toggle(CLASSE_CACHEE, point === null);
        if (point === null) {
            return;
        }
        const ecart = decalageDeLArme(marque.arme);
        const dimensions = taille();
        const vraiX = point.x + ecart.x;
        const vraiY = point.y + ecart.y;
        const x = borner(vraiX, dimensions.largeur);
        const y = borner(vraiY, dimensions.hauteur);
        const angle = Math.atan2(vraiY - y, vraiX - x) * DEGRES_DEMI_TOUR / Math.PI + DECALAGE_ANGLE_FLECHE;
        marque.groupe.classList.toggle(CLASSE_ARME_HORS_CHAMP, vraiX !== x || vraiY !== y);
        marque.groupe.setAttribute('transform', 'translate(' + x + ' ' + y + ')');
        marque.pointe.setAttribute('transform', 'rotate(' + angle + ')');
        ecrireLeTir(marque);
    }

    // While it charges, its ring closes and the time left replaces the name of its owner.
    function ecrireLeTir(marque) {
        const tir = marque.arme.tir;
        if (tir === null) {
            marque.texte.textContent = marque.arme.joueur;
            return;
        }
        marque.texte.textContent = window.Duree.formater(Math.max(0, tir.fin - maintenant()));
        marque.jauge.setAttribute('stroke-dasharray', part(tir.debut, tir.fin) * JAUGE_PLEINE + ' ' + JAUGE_PLEINE);
    }

    function toucherArme(marque) {
        const arme = marque.arme;
        if (systemeOuvert !== null) {
            toucherPlanete(astreDe(arme.versPlanete));
        } else if (marque.groupe.classList.contains(CLASSE_ARME_HORS_CHAMP)) {
            centrerSur(pointDuChemin(arme.chemin, avancementDuTrajet(arme)), Math.max(vue.echelle, ECHELLE_LISIBLE));
        } else if (arme.vers !== null) {
            toucherSysteme(arme.vers);
        }
    }

    // ---- The open system: one card per planet, drawn by the server

    function astres() {
        return Array.from(secteur.querySelectorAll('.astre'));
    }

    function astreDe(planeteId) {
        return astres().find((astre) => Number(astre.dataset.planete) === planeteId);
    }

    function planeteDe(astre) {
        return {id: Number(astre.dataset.planete), nom: astre.dataset.nom};
    }

    // The galaxy stays until the answer comes: no empty screen between the two.
    async function ouvrirSysteme(systemeId) {
        systemeDemande = systemeId;
        cacherChemin();
        marquerSelection(systemeId);
        try {
            const reponse = await window.Requete.lire(ADRESSE_SECTEUR + systemeId);
            const contenu = await reponse.json();
            if (systemeDemande === systemeId) {
                montrerLeSecteur(systemeId, contenu.html);
            }
        } catch (erreur) {
            window.Requete.signalerUnePanne();
        }
    }

    function montrerLeSecteur(systemeId, html) {
        if (systemeOuvert !== systemeId) {
            fermerFeuille();
            secteur.scrollTop = 0;
        }
        systemeOuvert = systemeId;
        monde.classList.add(CLASSE_CACHEE);
        racine.classList.add(CLASSE_SYSTEME_OUVERT);
        secteur.hidden = false;
        boutonRetour.hidden = false;
        // The same planets: nothing moves under the pointer.
        if (secteur.dataset.html !== html) {
            secteur.innerHTML = html;
            secteur.dataset.html = html;
            poursuivreLesRotations();
        }
        agencerLeSecteur();
        appliquerLeFiltre();
        marquerPlanete(fenetre === null ? null : fenetre.planete.id);
        annoncerLeContenu();
    }

    function poursuivreLesRotations() {
        secteur.getAnimations({subtree: true}).forEach((animation) => {
            animation.startTime = 0;
        });
    }

    function annoncerLeContenu() {
        document.dispatchEvent(new Event(EVENEMENT_CONTENU_AJOUTE));
    }

    // With this many columns, the unit that fills the width or the height, whichever comes first.
    function uniteAvec(colonnes, hauteurs, place) {
        let total = 0;
        for (let i = 0; i < hauteurs.length; i += colonnes) {
            total += Math.max(...hauteurs.slice(i, i + colonnes)) + ECART_DES_RANGEES;
        }
        return Math.min(place.largeur / (colonnes * LARGEUR_D_UN_ASTRE), place.hauteur / total);
    }

    // Phone, laptop or very long screen: the number of columns that shows the planets largest.
    function agencerLeSecteur() {
        if (systemeOuvert === null) {
            return;
        }
        const grille = secteur.querySelector('.secteur__grille');
        grille.style.fontSize = UNITE_DE_MESURE + 'px';
        const hauteurs = astres().map((astre) => astre.offsetHeight / UNITE_DE_MESURE);
        const place = {largeur: grille.clientWidth, hauteur: secteur.clientHeight - secteur.querySelector('.secteur__tete').offsetHeight};
        let colonnes = hauteurs.length;
        for (let rangees = 2; rangees <= hauteurs.length; rangees += 1) {
            const essai = Math.ceil(hauteurs.length / rangees);
            if (uniteAvec(essai, hauteurs, place) > uniteAvec(colonnes, hauteurs, place)) {
                colonnes = essai;
            }
        }
        const unite = Math.min(UNITE_MAX, Math.max(UNITE_MIN, uniteAvec(colonnes, hauteurs, place)));
        // At the smallest unit the planets no longer all fit: fewer columns, and the view scrolls.
        if (unite === UNITE_MIN) {
            colonnes = Math.min(colonnes, Math.max(1, Math.floor(place.largeur / (unite * LARGEUR_D_UN_ASTRE))));
        }
        grille.style.fontSize = unite + 'px';
        grille.style.setProperty('--colonnes', colonnes);
        releverLesPlanetes();
    }

    // Where the globes stand on screen, for the trips and the weapons drawn above them.
    function releverLesPlanetes() {
        const cadre = racine.getBoundingClientRect();
        Object.keys(positionsPlanetes).forEach((planeteId) => {
            delete positionsPlanetes[planeteId];
        });
        astres().forEach((astre) => {
            const globe = astre.querySelector('.astre__globe').getBoundingClientRect();
            positionsPlanetes[astre.dataset.planete] = {
                x: globe.left + globe.width / 2 - cadre.left,
                y: globe.top + globe.height / 2 - cadre.top,
                rayon: globe.width / 2
            };
            const menacee = DONNEES.armes.some((arme) => arme.tir !== null && arme.versPlanete === Number(astre.dataset.planete));
            astre.classList.toggle(CLASSE_ASTRE_MENACE, menacee);
        });
        dessinerTrajetsDuSysteme();
        placerMarqueurs();
    }

    function fermerSysteme() {
        systemeDemande = null;
        fermerFeuille();
        systemeOuvert = null;
        secteur.hidden = true;
        monde.classList.remove(CLASSE_CACHEE);
        racine.classList.remove(CLASSE_SYSTEME_OUVERT);
        boutonRetour.hidden = true;
        dessinerTrajetsDuSysteme();
        appliquerLeFiltre();
        // The banner of the order may cover the star the officer points at.
        if (ordre !== null && systemeDuTuto() !== null) {
            cadrerAvecLeTuto(ordre.systeme);
        } else {
            appliquerVue();
        }
    }

    function toucherSysteme(systemeId) {
        if (!noeuds[systemeId].classList.contains(CLASSE_SYSTEME_INTERDIT)) {
            ouvrirSysteme(systemeId);
        }
    }

    // While a fleet waits for its destination, everything on a planet stands for the planet.
    function toucherPlanete(astre, rubrique = astre.querySelector('.astre__globe').dataset.ouvre) {
        const planete = planeteDe(astre);
        if (estDestination(planete)) {
            choisirPlanete(planete);
        } else {
            ouvrirFenetre(planete, rubrique);
        }
    }

    function toucherLeSecteur(evenement) {
        const voisin = evenement.target.closest('[data-vers]');
        const astre = evenement.target.closest('.astre');
        const bouton = evenement.target.closest('[data-ouvre]');
        if (voisin !== null) {
            toucherSysteme(Number(voisin.dataset.vers));
        } else if (astre !== null && bouton !== null) {
            toucherPlanete(astre, bouton.dataset.ouvre);
        } else if (astre !== null) {
            toucherPlanete(astre);
        } else if (evenement.target.closest('.secteur__tete') === null) {
            fermerFeuille();
        }
    }

    // ---- The filters: they light the planets that have what the player looks for

    function planetesVisibles() {
        const montres = systemeOuvert === null ? DONNEES.systemes : [systemes[systemeOuvert]];
        return montres.flatMap((systeme) => systeme.planetes);
    }

    function appliquerLeFiltre() {
        const planetes = planetesVisibles();
        filtres.querySelectorAll('[data-filtre]').forEach((bouton) => {
            const nombre = planetes.filter((planete) => planete.filtres.includes(bouton.dataset.filtre)).length;
            bouton.querySelector('.filtre__nombre').textContent = nombre;
            bouton.classList.toggle('filtre--vide', nombre === 0);
            bouton.setAttribute('aria-pressed', String(bouton.dataset.filtre === filtreActif));
        });
        racine.classList.toggle(CLASSE_FILTRE_ACTIF, filtreActif !== null);
        racine.querySelectorAll('[data-filtres]').forEach((planete) => {
            planete.classList.toggle(CLASSE_RETENU, planete.dataset.filtres.split(' ').includes(filtreActif));
        });
    }

    function choisirLeFiltre(evenement) {
        const bouton = evenement.target.closest('[data-filtre]');
        if (bouton === null) {
            return;
        }
        filtreActif = bouton.dataset.filtre === filtreActif ? null : bouton.dataset.filtre;
        appliquerLeFiltre();
    }

    // ---- The window of a planet: its buildings, its fleets, its defence and its characters

    function ouvrirFeuille(titre) {
        feuilleTitre.textContent = titre;
        feuilleCorps.replaceChildren();
        feuilleCorps.dataset.html = '';
        compteurs.length = 0;
        feuille.hidden = false;
        racine.classList.add(CLASSE_FENETRE_OUVERTE);
        agencerLeSecteur();
    }

    function fermerFeuille() {
        feuille.hidden = true;
        fenetre = null;
        racine.classList.remove(CLASSE_FENETRE_OUVERTE);
        marquerSelection(ordre ? ordre.systeme : null);
        marquerPlanete(null);
        agencerLeSecteur();
    }

    // The same window goes from one planet to the next without closing.
    function ouvrirFenetre(planete, rubrique) {
        if (fenetre === null || fenetre.planete.id !== planete.id) {
            ouvrirFeuille(planete.nom);
        }
        fenetre = {planete: planete, rubrique: rubrique};
        marquerPlanete(planete.id);
        feuille.focus({preventScroll: true});
        remplirLaFenetre();
    }

    async function remplirLaFenetre() {
        const demandee = fenetre;
        try {
            const reponse = await window.Requete.lire(ADRESSE_FENETRE + demandee.planete.id);
            const contenu = await reponse.json();
            // The player may have closed it or opened another one meanwhile.
            if (fenetre === demandee) {
                montrerLaFenetre(contenu);
            }
        } catch (erreur) {
            window.Requete.signalerUnePanne();
            if (fenetre === demandee) {
                fermerFeuille();
            }
        }
    }

    function montrerLaFenetre(contenu) {
        feuilleTitre.textContent = contenu.titre;
        if (feuilleCorps.dataset.html !== contenu.html) {
            const defilement = feuilleCorps.scrollTop;
            feuilleCorps.innerHTML = contenu.html;
            feuilleCorps.dataset.html = contenu.html;
            annoncerLeContenu();
            feuilleCorps.scrollTop = defilement;
        }
        const rubrique = fenetre.rubrique === null ? null : window.Rubriques.contenant(document.getElementById(fenetre.rubrique));
        if (rubrique !== null) {
            window.Rubriques.montrer(rubrique);
            if (rubrique.parentElement.dataset.rubriques === BLOC_FENETRE) {
                feuilleCorps.scrollTop = 0;
            }
        }
        // Once opened, what the player opens in it by himself stays, whatever is refreshed.
        fenetre.rubrique = null;
    }

    function marquerPlanete(planeteId) {
        astres().forEach((astre) => {
            astre.classList.toggle(CLASSE_ASTRE_CHOISI, Number(astre.dataset.planete) === planeteId);
        });
    }

    // A link "Voyager" of the window starts its order here: the next planet touched is the destination.
    async function partirDeLaFenetre(evenement) {
        const lien = evenement.target.closest('a[href*="ordre="]');
        if (lien === null || lien.getAttribute('aria-disabled') === 'true') {
            return;
        }
        evenement.preventDefault();
        try {
            const reponse = await window.Requete.lire(ADRESSE_ORDRE + new URL(lien.href).search);
            history.replaceState(null, '', lien.href);
            reprendreOrdre(await reponse.json());
            if (DONNEES.suivreLesVoyages) {
                demanderUneMiseAJour();
            }
        } catch (erreur) {
            window.Requete.signalerUnePanne();
        }
    }

    function marquerSelection(systemeId) {
        Object.keys(noeuds).forEach((identifiant) => {
            noeuds[identifiant].classList.toggle('carte__systeme--choisi', Number(identifiant) === systemeId);
        });
    }

    // ---- The orders: a fleet in hand waits for its destination

    function secondesDeOrdre(durees, destinationId) {
        let secondes = 0;
        const vaisseaux = ordre.stock ? ordre.stock.vaisseaux : [];
        vaisseaux.forEach((vaisseau) => {
            if (ordre.nombres[vaisseau.type]) {
                secondes = Math.max(secondes, vaisseau[durees][destinationId]);
            }
        });
        ordre.flottes.forEach((flotte) => {
            secondes = Math.max(secondes, flotte[durees][destinationId]);
        });
        return secondes;
    }

    // The ships that have a name leave by their number, the others by how many there are of each type.
    function confirmerOrdre(planeteId) {
        const champs = {
            depart: ordre.planete,
            destination: planeteId,
            'flotte[]': ordre.flottes.map((flotte) => flotte.id),
            'vaisseau[]': ordre.vaisseaux
        };
        const vaisseaux = ordre.stock ? ordre.stock.vaisseaux : [];
        vaisseaux.forEach((vaisseau) => {
            if (!vaisseau.nomme && ordre.nombres[vaisseau.type] > 0) {
                champs['nombre[' + vaisseau.type + ']'] = ordre.nombres[vaisseau.type];
            }
        });
        envoyer(ADRESSE_DEPART, champs);
    }

    function estDestination(planete) {
        return ordre !== null && planete.id !== ordre.planete;
    }

    // While an order is being sent, or after its failure, the banner keeps its message.
    function bandeauOccupe() {
        return envoiEnCours || bandeau.classList.contains(CLASSE_BANDEAU_ERREUR);
    }

    function secondesVers(planete) {
        if (systemeOuvert === ordre.systeme) {
            return secondesDeOrdre('secondesLocales', planete.id);
        }
        return secondesDeOrdre('secondes', systemeOuvert);
    }

    function annoncerTrajet(nom, secondes) {
        bandeauTexte.textContent = ordre.libelle + ' → ' + nom + ' · ' + window.Duree.formater(secondes);
        bandeauSuite.hidden = true;
    }

    function montrerTrajet(planete) {
        if (estDestination(planete) && !bandeauOccupe()) {
            annoncerTrajet(planete.nom, secondesVers(planete));
        }
    }

    // While a fleet waits for its destination, the star pointed at shows the way there.
    function montrerChemin(systeme) {
        if (ordre === null || systeme.id === ordre.systeme || ordreLimiteAuSysteme() || bandeauOccupe()) {
            return;
        }
        calqueApercu.replaceChildren(creerChemin('carte__chemin carte__chemin--apercu', DONNEES.chemins[ordre.systeme][systeme.id]));
        annoncerTrajet(systeme.nom, secondesDeOrdre('secondes', systeme.id));
    }

    function cacherChemin() {
        calqueApercu.replaceChildren();
        cacherTrajet();
    }

    function cacherTrajet() {
        if (ordre === null || bandeauOccupe()) {
            return;
        }
        bandeauTexte.textContent = ordre.libelle;
        bandeauSuite.hidden = false;
    }

    function choisirPlanete(planete) {
        if (envoiEnCours) {
            return;
        }
        marquerPlanete(planete.id);
        bandeau.classList.remove(CLASSE_BANDEAU_ERREUR);
        bandeauTexte.textContent = ordre.libelle + ' → ' + planete.nom + '…';
        bandeauSuite.hidden = true;
        confirmerOrdre(planete.id);
    }

    function estSansHyperespace(type) {
        return DONNEES.sansHyperespace.includes(type);
    }

    function ordreLimiteAuSysteme() {
        return ordre !== null && Object.keys(ordre.nombres).some((type) => ordre.nombres[type] > 0 && estSansHyperespace(type));
    }

    function marquerSystemesInterdits() {
        const limite = ordreLimiteAuSysteme();
        Object.keys(noeuds).forEach((identifiant) => {
            const interdit = limite && Number(identifiant) !== ordre.systeme;
            noeuds[identifiant].classList.toggle(CLASSE_SYSTEME_INTERDIT, interdit);
            if (interdit) {
                noeuds[identifiant].setAttribute('data-infobulle', MESSAGE_ESCADRONS_LOCAUX);
            } else {
                noeuds[identifiant].removeAttribute('data-infobulle');
            }
        });
    }

    function commencerOrdre(nouvelOrdre) {
        ordre = nouvelOrdre;
        racine.classList.add(CLASSE_VOYAGE);
        fermerFeuille();
        bandeauTexte.textContent = ordre.libelle;
        bandeauSuite.hidden = false;
        bandeau.classList.remove(CLASSE_BANDEAU_ERREUR);
        bandeau.hidden = false;
        marquerSystemesInterdits();
        if (ordreLimiteAuSysteme() && systemeOuvert !== ordre.systeme) {
            ouvrirSysteme(ordre.systeme);
        }
    }

    // The address loses the order as well: opening the page again must not start it a second time.
    function lacherOrdre() {
        ordre = null;
        calqueApercu.replaceChildren();
        racine.classList.remove(CLASSE_VOYAGE);
        bandeau.hidden = true;
        fermerFeuille();
        marquerSystemesInterdits();
        history.replaceState(null, '', ADRESSE_CARTE);
    }

    function annulerOrdre() {
        lacherOrdre();
        if (DONNEES.suivreLesVoyages) {
            demanderUneMiseAJour();
        }
    }

    function stockDePlanete(planeteId) {
        return DONNEES.stocks.find((stock) => stock.planete === planeteId) || null;
    }

    function flottesDePlanete(planeteId) {
        return DONNEES.flottes.filter((flotte) => flotte.planete === planeteId);
    }

    function systemeDuTuto() {
        const page = document.querySelector('main.md3-page');
        if (!page || !page.dataset.tutoCible) {
            return null;
        }
        const cle = page.dataset.tutoCible.split(' ').find((cleTuto) => cleTuto.startsWith(PREFIXE_TUTO_SYSTEME));
        if (!cle) {
            return null;
        }
        const identifiant = Number(cle.slice(PREFIXE_TUTO_SYSTEME.length));
        if (positions[identifiant] === undefined) {
            return null;
        }
        return identifiant;
    }

    function cadrerAvecLeTuto(systemeId) {
        const systemeTuto = systemeDuTuto();
        if (systemeTuto !== null && systemeTuto !== systemeId) {
            ajuster([positions[systemeId], positions[systemeTuto]], aLaTailleDuVerre(ECHELLE_BASE));
        } else {
            centrerSur(positions[systemeId], aLaTailleDuVerre(ECHELLE_BASE));
        }
    }

    function reprendreOrdre(demande) {
        const stock = stockDePlanete(demande.planete);
        const flottes = flottesDePlanete(demande.planete).filter((flotte) => demande.flottes.includes(flotte.id));
        const nombres = {};
        let total = flottes.length;
        if (stock) {
            stock.vaisseaux.forEach((vaisseau) => {
                nombres[vaisseau.type] = Math.min(vaisseau.nombre, demande.nombres[vaisseau.type] || 0);
                total += nombres[vaisseau.type];
            });
        }
        if (total === 0) {
            return;
        }
        commencerOrdre({
            planete: demande.planete,
            systeme: stock ? stock.systeme : flottes[0].systeme,
            stock: stock,
            nombres: nombres,
            flottes: flottes,
            vaisseaux: demande.vaisseau === null ? [] : [demande.vaisseau],
            libelle: demande.libelle
        });
    }

    // Everything the player has in orbit there; what has no hyperdrive only follows inside the system.
    function toutEnvoyer(planeteId, dansLeSysteme) {
        const stock = stockDePlanete(planeteId);
        const flottes = flottesDePlanete(planeteId);
        const nombres = {};
        let total = flottes.reduce((somme, flotte) => somme + flotte.nombre, 0);
        let nommes = [];
        if (stock) {
            stock.vaisseaux.filter((vaisseau) => vaisseau.voyage && (dansLeSysteme || !estSansHyperespace(vaisseau.type))).forEach((vaisseau) => {
                nombres[vaisseau.type] = vaisseau.nombre;
                total += vaisseau.nombre;
            });
            nommes = stock.nommes;
        }
        if (total === 0) {
            return null;
        }
        return {
            planete: planeteId,
            systeme: systemeOuvert,
            stock: stock,
            nombres: nombres,
            flottes: flottes,
            vaisseaux: nommes,
            libelle: total === 1 ? '1 vaisseau' : total + ' vaisseaux'
        };
    }

    // ---- The fleets on their way, those of the player and those of the others

    function nomDuSysteme(systemeId) {
        return systemes[systemeId] ? systemes[systemeId].nom : SYSTEME_INCONNU;
    }

    function itineraire(trajet) {
        if (trajet.expedition) {
            return 'en expédition dans l’inconnu depuis ' + nomDuSysteme(trajet.de);
        }
        return 'de ' + nomDuSysteme(trajet.de) + ' vers ' + nomDuSysteme(trajet.vers);
    }

    function ouvrirTrajets() {
        fenetre = null;
        marquerPlanete(null);
        ouvrirFeuille('Flottes en route');
        DONNEES.enRoute.forEach((trajet) => {
            const description = document.createElement('div');
            description.append(
                creer('strong', '', trajet.libelle),
                document.createElement('br'),
                creer('span', 'md3-secondary', itineraire(trajet))
            );
            const duree = creer('span', 'carte__valeur', '');
            const ligne = creer('div', 'md3-row carte__ligne', '');
            ligne.append(description, duree);
            feuilleCorps.append(ligne);
            compteurs.push({fin: trajet.arrivee, noeud: duree});
        });
        majCompteurs();
    }

    function annoncerLesTrajets() {
        boutonTrajets.hidden = DONNEES.enRoute.length === 0;
        boutonTrajets.textContent = 'Flottes en route (' + DONNEES.enRoute.length + ')';
    }

    function majCompteurs() {
        compteurs.forEach((compteur) => {
            compteur.noeud.textContent = window.Duree.formater(compteur.fin - maintenant());
        });
    }

    function tic() {
        placerMarqueurs();
        majCompteurs();
        // One second of margin: the server must have counted the arrival before the page asks for it.
        if (DONNEES.enRoute.some((trajet) => trajet.arrivee + 1 <= maintenant())) {
            demanderUneMiseAJour();
        }
    }

    // Nothing is drawn again when nothing moved: the tooltip under the pointer stays.
    function montrerLesAutres(trajets) {
        if (JSON.stringify(trajets) === JSON.stringify(DONNEES.autresTrajets)) {
            return;
        }
        DONNEES.autresTrajets = trajets;
        dessinerTrajetsDesAutres();
        dessinerTrajetsDuSysteme();
        placerMarqueurs();
    }

    async function demanderLesAutres() {
        try {
            const reponse = await window.Requete.lire(ADRESSE_DES_AUTRES);
            montrerLesAutres(await reponse.json());
        } catch (erreur) {
            window.Requete.signalerUnePanne();
        }
        setTimeout(demanderLesAutres, INTERVALLE_DES_AUTRES);
    }

    // ---- A fleet dragged from its planet to another one leaves at once

    function prendreLaFlotte(evenement) {
        const insigne = evenement.target.closest('[data-glisser]');
        if (insigne === null || prise !== null || ordre !== null || evenement.button !== 0) {
            return;
        }
        prise = {insigne: insigne, pointeur: evenement.pointerId, x: evenement.clientX, y: evenement.clientY, fantome: null};
        document.addEventListener('pointermove', tirerLaFlotte);
        document.addEventListener('pointerup', poserLaFlotte);
        document.addEventListener('pointercancel', lacherLaFlotte);
    }

    function astreSous(evenement) {
        const element = document.elementFromPoint(evenement.clientX, evenement.clientY);
        const astre = element === null ? null : element.closest('.astre');
        return astre === null || astre.contains(prise.insigne) ? null : astre;
    }

    function tirerLaFlotte(evenement) {
        if (evenement.pointerId !== prise.pointeur) {
            return;
        }
        if (prise.fantome === null) {
            if (Math.hypot(evenement.clientX - prise.x, evenement.clientY - prise.y) <= SEUIL_GLISSER) {
                return;
            }
            prise.fantome = prise.insigne.cloneNode(true);
            prise.fantome.className = CLASSE_FANTOME;
            document.body.append(prise.fantome);
        }
        prise.fantome.style.left = evenement.clientX + 'px';
        prise.fantome.style.top = evenement.clientY + 'px';
        const vise = astreSous(evenement);
        astres().forEach((astre) => {
            astre.classList.toggle(CLASSE_ASTRE_VISE, astre === vise);
        });
    }

    // On a planet, the fleet leaves; anywhere else it stays in hand, to go and look for another system.
    function poserLaFlotte(evenement) {
        if (evenement.pointerId !== prise.pointeur) {
            return;
        }
        const glissee = prise.fantome !== null;
        const vise = astreSous(evenement);
        const depart = Number(prise.insigne.dataset.glisser);
        lacherLaFlotte();
        if (!glissee) {
            return;
        }
        ignorerLeProchainClic();
        const envoi = toutEnvoyer(depart, vise !== null);
        if (envoi === null) {
            return;
        }
        commencerOrdre(envoi);
        if (vise !== null) {
            choisirPlanete(planeteDe(vise));
        }
    }

    function lacherLaFlotte() {
        document.removeEventListener('pointermove', tirerLaFlotte);
        document.removeEventListener('pointerup', poserLaFlotte);
        document.removeEventListener('pointercancel', lacherLaFlotte);
        if (prise.fantome !== null) {
            prise.fantome.remove();
        }
        prise = null;
        astres().forEach((astre) => {
            astre.classList.remove(CLASSE_ASTRE_VISE);
        });
    }

    // The browser sends a click after the drag when it ends where it began.
    function ignorerLeProchainClic() {
        const ignorer = (evenement) => evenement.stopPropagation();
        document.addEventListener('click', ignorer, {capture: true, once: true});
        setTimeout(() => document.removeEventListener('click', ignorer, {capture: true}), 0);
    }

    // ---- The gestures: one finger drags the map, two fingers zoom, a tap opens what is under it

    function doigtsPoses() {
        return Object.values(doigts);
    }

    function positionDansLaCarte(point) {
        const rectangle = svgRacine.getBoundingClientRect();
        return {x: point.x - rectangle.left, y: point.y - rectangle.top};
    }

    function ecartEntreLesDoigts() {
        const [premier, second] = doigtsPoses();
        return Math.hypot(premier.x - second.x, premier.y - second.y);
    }

    function milieuDesDoigts() {
        const [premier, second] = doigtsPoses();
        return positionDansLaCarte({x: (premier.x + second.x) / 2, y: (premier.y + second.y) / 2});
    }

    function poserDoigt(evenement) {
        svgRacine.setPointerCapture(evenement.pointerId);
        doigts[evenement.pointerId] = {x: evenement.clientX, y: evenement.clientY};
        const nombre = doigtsPoses().length;
        if (nombre === 1) {
            geste = {x: evenement.clientX, y: evenement.clientY, vueX: vue.x, vueY: vue.y, deplace: false};
        } else if (nombre === 2) {
            geste = {pincement: true, ecart: ecartEntreLesDoigts(), deplace: true};
        }
    }

    function bougerDoigt(evenement) {
        if (!doigts[evenement.pointerId] || geste === null) {
            return;
        }
        doigts[evenement.pointerId] = {x: evenement.clientX, y: evenement.clientY};
        if (geste.pincement) {
            pincer();
        } else {
            glisser(evenement.clientX - geste.x, evenement.clientY - geste.y);
        }
    }

    function pincer() {
        if (doigtsPoses().length !== 2) {
            return;
        }
        const ecart = ecartEntreLesDoigts();
        const milieu = milieuDesDoigts();
        zoomer(ecart / geste.ecart, milieu.x, milieu.y);
        geste.ecart = ecart;
    }

    function glisser(deltaX, deltaY) {
        if (Math.hypot(deltaX, deltaY) > SEUIL_GLISSER) {
            geste.deplace = true;
        }
        if (geste.deplace) {
            vue.x = geste.vueX + deltaX;
            vue.y = geste.vueY + deltaY;
            appliquerVue();
        }
    }

    function leverDoigt(evenement) {
        if (!doigts[evenement.pointerId]) {
            return;
        }
        const dernierDoigt = doigtsPoses().length === 1;
        const toucher = dernierDoigt && evenement.type === 'pointerup' && geste !== null && !geste.deplace;
        delete doigts[evenement.pointerId];
        if (dernierDoigt) {
            geste = null;
        }
        if (toucher) {
            toucherLaCarte(document.elementFromPoint(evenement.clientX, evenement.clientY));
        }
    }

    function toucherLaCarte(cible) {
        const noeudSysteme = cible ? cible.closest('[data-systeme]') : null;
        if (noeudSysteme !== null) {
            toucherSysteme(Number(noeudSysteme.dataset.systeme));
        } else {
            fermerFeuille();
        }
    }

    function tournerLaMolette(evenement) {
        evenement.preventDefault();
        const position = positionDansLaCarte({x: evenement.clientX, y: evenement.clientY});
        zoomer(evenement.deltaY < 0 ? PAS_ZOOM : 1 / PAS_ZOOM, position.x, position.y);
    }

    function installerGestes() {
        svgRacine.addEventListener('pointerdown', poserDoigt);
        svgRacine.addEventListener('pointermove', bougerDoigt);
        svgRacine.addEventListener('pointerup', leverDoigt);
        svgRacine.addEventListener('pointercancel', leverDoigt);
        svgRacine.addEventListener('wheel', tournerLaMolette, {passive: false});
        secteur.addEventListener('pointerdown', prendreLaFlotte);
        secteur.addEventListener('click', toucherLeSecteur);
        secteur.addEventListener('scroll', releverLesPlanetes, {passive: true});
        secteur.addEventListener('pointerover', (evenement) => {
            const astre = evenement.target.closest('.astre');
            if (astre === null) {
                cacherTrajet();
            } else {
                montrerTrajet(planeteDe(astre));
            }
        });
    }

    // ---- The buttons and the keyboard

    function baseConnue() {
        return DONNEES.base !== null && positions[DONNEES.base] !== undefined;
    }

    function revenirALaBase() {
        if (systemeOuvert !== null && baseConnue()) {
            toucherSysteme(DONNEES.base);
        } else if (baseConnue()) {
            centrerSur(positions[DONNEES.base], aLaTailleDuVerre(ECHELLE_BASE));
        } else {
            montrerToutesLesEtoiles();
        }
    }

    function montrerToutesLesEtoiles() {
        ajuster(Object.values(positions), ECHELLE_AJUSTEMENT_MAX);
    }

    // Escape closes one thing at a time, the topmost first.
    function reculer(evenement) {
        if (evenement.key !== TOUCHE_ECHAP) {
            return;
        }
        if (!feuille.hidden) {
            fermerFeuille();
        } else if (ordre !== null) {
            annulerOrdre();
        } else if (systemeOuvert !== null) {
            fermerSysteme();
        }
    }

    function garderLeCentreAuRedimensionnement() {
        let precedentes = taille();
        window.addEventListener('resize', () => {
            const dimensions = taille();
            vue.x += (dimensions.largeur - precedentes.largeur) / 2;
            vue.y += (dimensions.hauteur - precedentes.hauteur) / 2;
            precedentes = dimensions;
            appliquerVue();
            agencerLeSecteur();
        });
    }

    function brancherLesCommandes() {
        installerGestes();
        document.getElementById('carte-zoom-avant').addEventListener('click', () => zoomerAuCentre(PAS_ZOOM));
        document.getElementById('carte-zoom-arriere').addEventListener('click', () => zoomerAuCentre(1 / PAS_ZOOM));
        document.getElementById('carte-base').addEventListener('click', revenirALaBase);
        document.getElementById('carte-fermer').addEventListener('click', fermerFeuille);
        document.getElementById('carte-annuler').addEventListener('click', annulerOrdre);
        filtres.addEventListener('click', choisirLeFiltre);
        feuilleCorps.addEventListener('click', partirDeLaFenetre);
        boutonTrajets.addEventListener('click', ouvrirTrajets);
        boutonRetour.addEventListener('click', fermerSysteme);
        document.addEventListener('keydown', reculer);
        document.addEventListener('page-rafraichie', toutRedessiner);
        garderLeCentreAuRedimensionnement();
    }

    // ---- The map when it appears, and each time the server has news

    function dessinerLaGalaxie() {
        [adaptables, noms, marqueurs, armes].forEach((liste) => {
            liste.length = 0;
        });
        [calqueEtoiles, calqueLignes, calqueSystemes, calqueMarqueurs, calqueArmes].forEach((calque) => calque.replaceChildren());
        echelleDesNoms = null;
        dessinerEtoiles();
        dessinerLesLumieres();
        DONNEES.routes.forEach(dessinerRouteCommerciale);
        DONNEES.enRoute.forEach((trajet) => {
            dessinerTrajet(trajet, calqueLignes, calqueMarqueurs, marqueurs);
        });
        dessinerTrajetsDesAutres();
        DONNEES.systemes.forEach(dessinerSysteme);
        noms.sort((premier, second) => Number(second.systeme.moi) - Number(premier.systeme.moi));
        dessinerArmes();
        annoncerLesTrajets();
        appliquerLeFiltre();
    }

    // The system and the window the player has open stay open, up to date.
    function toutRedessiner() {
        lireLesDonnees();
        dessinerLaGalaxie();
        marquerSystemesInterdits();
        appliquerVue();
        if (fenetre !== null) {
            remplirLaFenetre();
        }
        if (systemeOuvert !== null) {
            ouvrirSysteme(systemeOuvert);
        } else if (DONNEES.suivreLesVoyages && ordre === null) {
            suivreLeVoyageLocal();
        }
    }

    // The tutorial watches every trip: a trip inside one system is only drawn in that system's view.
    function suivreLeVoyageLocal() {
        const voyageLocal = DONNEES.enRoute.find((trajet) => !trajet.expedition && trajet.de === trajet.vers);
        if (voyageLocal) {
            ouvrirSysteme(voyageLocal.de);
        }
    }

    function montrerMesSystemes() {
        const miens = DONNEES.systemes.filter((systeme) => systeme.moi).map((systeme) => positions[systeme.id]);
        ajuster([positions[DONNEES.base], ...miens], aLaTailleDuVerre(ECHELLE_DE_MES_SYSTEMES_MAX));
        if (vue.echelle < ECHELLE_DEPART) {
            centrerSur(positions[DONNEES.base], ECHELLE_DEPART);
        }
    }

    // The address only keeps the objective the arrow points at: opening the page again must not open the window a second time.
    async function montrerLaDemande(focus) {
        const objectif = new URLSearchParams(location.search).get(PARAMETRE_FLECHE);
        history.replaceState(null, '', objectif === null ? ADRESSE_CARTE : ADRESSE_CARTE + '&' + PARAMETRE_FLECHE + '=' + objectif);
        centrerSur(positions[focus.systeme], aLaTailleDuVerre(ECHELLE_BASE));
        await ouvrirSysteme(focus.systeme);
        const astre = secteur.querySelector('[data-planete="' + focus.planete + '"]');
        if (astre === null) {
            return;
        }
        if (focus.rubrique === null) {
            toucherPlanete(astre);
        } else {
            toucherPlanete(astre, focus.rubrique);
        }
    }

    function cadrerAuDepart() {
        montrerToutesLesEtoiles();
        if (vue.echelle < ECHELLE_LISIBLE && baseConnue()) {
            montrerMesSystemes();
        }
        if (baseConnue() && systemeDuTuto() !== null) {
            cadrerAvecLeTuto(DONNEES.base);
        }
        if (DONNEES.ordre !== null) {
            reprendreOrdre(DONNEES.ordre);
        } else if (systemes[DONNEES.focus.systeme]) {
            montrerLaDemande(DONNEES.focus);
        } else if (DONNEES.suivreLesVoyages) {
            suivreLeVoyageLocal();
        }
    }

    lireLesDonnees();
    dessinerLaGalaxie();
    brancherLesCommandes();
    cadrerAuDepart();
    tic();
    setInterval(tic, MILLISECONDES);
    setTimeout(demanderLesAutres, INTERVALLE_DES_AUTRES);
})();
