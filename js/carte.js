(function () {
    'use strict';

    const racine = document.getElementById('carte');
    if (!racine) {
        return;
    }

    const DONNEES = JSON.parse(document.getElementById('carte-donnees').textContent);
    const JETON = racine.dataset.jeton;
    const SVG_NS = 'http://www.w3.org/2000/svg';
    const ECHELLE_MIN = 0.1;
    const ECHELLE_MAX = 4;
    const ECHELLE_AJUSTEMENT_MAX = 2;
    const ECHELLE_BASE = 1;
    const ECHELLE_LISIBLE = 0.6;
    const ECHELLE_DEPART = 0.8;
    const ECART_ENTRE_NOMS = 4;
    const DESCENTE_NOM = 4;
    const MARGE_AJUSTEMENT = 70;
    const MARGE_LATERALE_SYSTEME = 60;
    const ETENDUE_MIN = 300;
    const RAYON_TOUCHER = 24;
    const RAYON_SOLEIL = 15;
    const RAYON_SOLEIL_OUVERT = 18;
    // In radii of the sun: the pictures of the lava, then the tip of its flames.
    const RAPPORT_LAVE = 2.45;
    const RAPPORT_FLAMMES = 1.85;
    const RAYON_FLAMMES = RAYON_SOLEIL * RAPPORT_FLAMMES;
    const ECHELLE_SOLEIL_MIN = 0.4;
    const ANGLE_ENTRE_SOLEILS = 137;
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
    const ADRESSE_FLOTTES = '?p=listeVaisseau';
    const ADRESSE_CARTE = '?p=carte';
    const ADRESSE_DEPART = '?p=deplacer';
    const ADRESSE_PLANETE = '?p=affichePlanete&id_planete=';
    const ADRESSE_FENETRE = 'fenetre.php';
    const CLE_ETOILE = 'etoile';
    const CLE_RECHARGE = 'carteRecharge';
    const SYSTEME_INCONNU = 'un secteur inconnu';
    const CLASSE_CACHEE = 'carte__monde--cache';
    const CLASSE_SYSTEME_OUVERT = 'carte--systeme';
    const CLASSE_VOYAGE = 'carte--voyage';
    const CLASSE_SYSTEME_INTERDIT = 'carte__systeme--interdit';
    const MESSAGE_ESCADRONS_LOCAUX = 'Sans hyperespace : ces escadrons ne changent de système qu\'à bord d\'un vaisseau.';
    const CLASSE_BANDEAU_ERREUR = 'carte__bandeau--erreur';
    const PREFIXE_TUTO_SYSTEME = 'systeme-';
    const ECHELLE_SYSTEME_MAX = 3;
    const RAYON_LUMIERE = 300;
    const LUMIERE = [
        {decalage: 0, opacite: 0.3},
        {decalage: 0.37, opacite: 0.11},
        {decalage: 0.79, opacite: 0.03},
        {decalage: 1, opacite: 0}
    ];
    const RAYON_TOUCHER_PLANETE = 14;
    const ECART_ANNEAU = 4;
    const RAPPORT_TEXTURE = 2;
    const FORME_VAISSEAU = '0,-7 6,6 -6,6';
    const PREFIXE_DECOUPE = 'carte-decoupe-';
    const DEGRADE_OMBRE = 'carte-ombre';
    const PLACE_DE_L_OFFICIER = '--guide-place';
    const TAILLE_HEROS_EN_ROUTE = 18;
    const ECART_HEROS_EN_ROUTE = 4;
    // Around a planet, each kind of icon always keeps its corner.
    const PLACE_FLOTTES = 'flottes';
    const PLACE_HEROS = 'heros';
    const PLACE_MISSIONS = 'missions';
    const PLACES = {
        usines: {cote: -1, hauteur: -1},
        [PLACE_FLOTTES]: {cote: 1, hauteur: -1},
        defenses: {cote: -1, hauteur: 1},
        [PLACE_HEROS]: {cote: 1, hauteur: 1},
        [PLACE_MISSIONS]: {cote: 1, hauteur: 1}
    };
    const FORMES = DONNEES.formes;
    // How much the drawings are enlarged: the same around every planet, following the zoom between two limits.
    const GROSSISSEMENT_MIN = 0.58;
    const GROSSISSEMENT_MAX = 1.05;
    const GROSSISSEMENT_SUR_LA_CARTE = 1.22;
    // In the scale of the drawings: the height of a row of icons, and the same gap everywhere.
    const HAUTEUR_DE_RANGEE = 24;
    const ECART_INSIGNE = 6;
    // In screen pixels, what a finger can touch.
    const COTE_TOUCHER_INSIGNE = 40;
    // From the centre of the planet to the middle of a row, in radii.
    const DISTANCE_DES_RANGEES = 0.6;
    const DEGRADE_LUMIERE = 'carte-lumiere';
    const COULEUR_OMBRE = '#000000';
    const OMBRE_CENTRE_X = 0.68;
    const OMBRE_CENTRE_Y = 0.5;
    const OMBRE_RAYON = 0.72;
    const OMBRE_DEBUT = 0.45;
    const OMBRE_OPACITE = 0.92;
    const TOUCHES_DE_VALIDATION = ['Enter', ' '];
    const TOUCHE_ECHAP = 'Escape';
    const DEGRES_DEMI_TOUR = 180;
    const DECALAGE_ANGLE_FLECHE = 90;
    const TAILLE_POLICE_NOM = 13;
    const CONTOUR_NOM = 3;
    const DECALAGE_NOM = 17;
    const ECART_HALO = 6;
    const ECART_HALO_SOLEIL = 3;
    const RAYON_ARME = 20;
    const COTE_IMAGE_ARME = 60;
    const HAUTEUR_TEXTE_ARME = 27;
    const ECART_ARME = 28;
    // Further from a planet than from a sun: the fleets stand between the two.
    const ECART_ARME_PLANETE = 36;
    const PAS_ENTRE_ARMES = 46;
    const MARGE_ARME = 42;
    const POINTE_ARME = '0,-34 8,-24 -8,-24';
    const JAUGE_PLEINE = 100;
    const ECART_MIRE = 9;
    const DECOUPE_ARME = 'carte-decoupe-arme';
    const CLASSE_ARME_HORS_CHAMP = 'carte__arme--hors-champ';
    const RAYON_ETOILE_MIN = 0.6;
    const RAYON_ETOILE_VARIATION = 1.2;

    const decalage = DONNEES.maintenant * MILLISECONDES - Date.now();
    const svgRacine = racine.querySelector('.carte__svg');
    const feuille = document.getElementById('carte-feuille');
    const feuilleTitre = document.getElementById('carte-feuille-titre');
    const feuilleSousTitre = document.getElementById('carte-feuille-sous-titre');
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
    const noeudsPlanetes = {};
    const adaptables = [];
    const noms = [];
    const adaptablesPlanetes = [];
    const compteurs = [];
    const marqueurs = [];
    const marqueursDesAutres = [];
    const marqueursSysteme = [];
    const armes = [];
    let vue = {x: 0, y: 0, echelle: 1};
    let vueGalaxie = null;
    let echelleDesNoms = null;
    let systemeOuvert = null;
    let fenetre = null;
    let ordre = null;
    let envoiEnCours = false;
    const doigts = {};
    let geste = null;

    DONNEES.systemes.forEach((systeme) => {
        systemes[systeme.id] = systeme;
        positions[systeme.id] = {x: systeme.x, y: systeme.y};
    });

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
            location.replace(DONNEES.suivreLesVoyages ? ADRESSE_CARTE : ADRESSE_FLOTTES);
        } catch (erreur) {
            envoiEnCours = false;
            window.Requete.signalerUnePanne();
            bandeauTexte.textContent = 'Ordre non confirmé (' + erreur.message + ') : vérifiez la page Flottes avant de recommencer.';
            bandeau.classList.add(CLASSE_BANDEAU_ERREUR);
            bandeauSuite.hidden = true;
        }
    }

    // Two reloads never follow each other closely, and none starts if it cannot be remembered.
    function recharger() {
        const dernier = Number(window.Memoire.deLOnglet.lire(CLE_RECHARGE));
        if (Date.now() - dernier < DELAI_RECHARGE_MIN) {
            return;
        }
        if (window.Memoire.deLOnglet.ecrire(CLE_RECHARGE, Date.now())) {
            location.reload();
        }
    }

    function adapter(fonction, liste = adaptables) {
        liste.push(fonction);
        fonction(vue.echelle);
    }

    function appliquerVue() {
        const transformation = 'translate(' + vue.x + ' ' + vue.y + ') scale(' + vue.echelle + ')';
        monde.setAttribute('transform', transformation);
        calquePlanetes.setAttribute('transform', transformation);
        (systemeOuvert === null ? adaptables : adaptablesPlanetes).forEach((fonction) => {
            fonction(vue.echelle);
        });
        choisirLesNoms();
        placerMarqueurs();
    }

    function taille() {
        const rectangle = svgRacine.getBoundingClientRect();
        return {largeur: rectangle.width, hauteur: rectangle.height};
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

    function centrerSur(point, echelle, hauteurPrise = 0) {
        const dimensions = taille();
        vue.echelle = echelle;
        vue.x = dimensions.largeur / 2 - point.x * echelle;
        vue.y = (dimensions.hauteur - hauteurPrise) / 2 - point.y * echelle;
        appliquerVue();
    }

    // On a phone the officer of the tutorial comes over the bottom of the map: nothing to touch may lie there.
    function placeDeLOfficier() {
        const place = getComputedStyle(document.body).getPropertyValue(PLACE_DE_L_OFFICIER);
        return place === '' ? 0 : Number.parseFloat(place);
    }

    // The height that the legend, or the banner of an order, takes at the bottom of the map: none when both are hidden.
    function hauteurPriseEnBas() {
        const legende = racine.querySelector('.carte__legende');
        const visible = [legende, bandeau].find((element) => element.offsetParent !== null);
        if (visible === undefined) {
            return placeDeLOfficier();
        }
        return racine.clientHeight - visible.offsetTop;
    }

    function ajuster(points, echelleMax, margeLaterale = MARGE_AJUSTEMENT) {
        const dimensions = taille();
        const cadre = cadreDe(points);
        const largeur = Math.max(cadre.droite - cadre.gauche, ETENDUE_MIN);
        const hauteur = Math.max(cadre.bas - cadre.haut, ETENDUE_MIN);
        const hauteurPrise = hauteurPriseEnBas();
        const echelle = Math.min(
            (dimensions.largeur - 2 * margeLaterale) / largeur,
            (dimensions.hauteur - hauteurPrise - 2 * MARGE_AJUSTEMENT) / hauteur,
            echelleMax
        );
        const centre = {x: (cadre.gauche + cadre.droite) / 2, y: (cadre.haut + cadre.bas) / 2};
        centrerSur(centre, Math.max(ECHELLE_MIN, echelle), hauteurPrise);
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

    // The galaxy and the open system share the drawing: one of the two is always hidden.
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
    const calquePlanetes = creerSvg('g', {'class': CLASSE_CACHEE});
    const calqueRoutesDuSysteme = creerSvg('g');
    const calqueVaisseauxDuSysteme = creerSvg('g');
    // Drawn in screen pixels, above everything: the weapons keep their size and never leave the frame.
    const calqueArmes = creerSvg('g');
    svgRacine.append(monde, calquePlanetes, calqueArmes);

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

    function placerHerosEnRoute(heros, droite, bas, echelle) {
        const cote = TAILLE_HEROS_EN_ROUTE / echelle;
        heros.setAttribute('width', cote);
        heros.setAttribute('height', cote);
        heros.setAttribute('x', droite - cote);
        heros.setAttribute('y', bas - cote);
    }

    function creerInsigne(forme, couleur) {
        const dessin = creerSvg('svg', {'class': 'carte__insigne', viewBox: [0, 0, forme.largeur, forme.hauteur].join(' ')});
        dessin.append(creerSvg('path', {d: forme.trace, 'fill-rule': 'evenodd', style: '--camp:' + couleur}));
        return dessin;
    }

    // Two icons of the same corner stand side by side, the second one further out.
    function creerInsignes(planete) {
        const nombres = {};
        return planete.insignes.map((insigne) => {
            const place = PLACES[insigne.place];
            const coin = place.cote + '/' + place.hauteur;
            const rang = nombres[coin] || 0;
            nombres[coin] = rang + 1;
            const forme = FORMES[insigne.forme];
            const bouton = creerSvg('g', {
                'class': 'carte__bouton',
                'data-fenetre': insigne.place,
                'data-infobulle': insigne.libelle,
                role: 'button',
                tabindex: '0',
                'aria-label': planete.nom + ', ' + insigne.libelle
            });
            const zone = creerSvg('rect', {'class': 'carte__bouton-zone'});
            const dessin = creerInsigne(forme, insigne.couleur);
            bouton.append(zone, dessin);
            surValidation(bouton, () => toucherInsigne(planete, insigne.place));
            return {noeud: bouton, zone: zone, dessin: dessin, forme: forme, place: place, rang: rang};
        });
    }

    function grossissementDesInsignes(echelle) {
        return Math.min(GROSSISSEMENT_MAX, Math.max(GROSSISSEMENT_MIN, GROSSISSEMENT_SUR_LA_CARTE * echelle));
    }

    // Two rows and two columns around the planet, from its centre and in screen pixels: the gap to its edge is always the same.
    // Around a small planet, the two rows move apart so as not to touch.
    function rangementDesInsignes(rayon, echelle) {
        const grossissement = grossissementDesInsignes(echelle);
        const ecart = ECART_INSIGNE * grossissement;
        const demiRangee = HAUTEUR_DE_RANGEE * grossissement / 2;
        const rangee = Math.max(rayon * DISTANCE_DES_RANGEES, demiRangee + ecart / 2);
        const bordInterieur = Math.min(rayon, rangee - demiRangee);
        const colonne = Math.sqrt(rayon * rayon - bordInterieur * bordInterieur) + ecart;
        return {grossissement: grossissement, ecart: ecart, demiRangee: demiRangee, rangee: rangee, colonne: colonne};
    }

    function placerInsigne(insigne, centre, rangement, echelle) {
        const largeur = insigne.forme.largeur * rangement.grossissement;
        const hauteur = insigne.forme.hauteur * rangement.grossissement;
        const distance = rangement.colonne + insigne.rang * (largeur + rangement.ecart);
        const gauche = insigne.place.cote > 0 ? distance : -distance - largeur;
        const milieu = insigne.place.hauteur * rangement.rangee;
        placerRectangle(insigne.dessin, centre, {gauche: gauche, haut: milieu - hauteur / 2, largeur: largeur, hauteur: hauteur}, echelle);
        placerRectangle(insigne.zone, centre, zoneDeToucher(insigne.place, {gauche: gauche, milieu: milieu, largeur: largeur}, rangement.ecart), echelle);
    }

    // Larger than the drawing, away from the planet and from the other row: neither loses any room.
    function zoneDeToucher(place, dessin, ecart) {
        const largeur = Math.max(COTE_TOUCHER_INSIGNE, dessin.largeur + ecart);
        const bordInterieur = place.cote > 0 ? dessin.gauche - ecart / 2 : dessin.gauche + dessin.largeur + ecart / 2;
        const haut = dessin.milieu - COTE_TOUCHER_INSIGNE / 2;
        return {
            gauche: place.cote > 0 ? bordInterieur : bordInterieur - largeur,
            haut: place.hauteur > 0 ? Math.max(0, haut) : Math.min(-COTE_TOUCHER_INSIGNE, haut),
            largeur: largeur,
            hauteur: COTE_TOUCHER_INSIGNE
        };
    }

    // The rectangle is in screen pixels from the centre of the planet.
    function placerRectangle(noeud, centre, rectangle, echelle) {
        noeud.setAttribute('width', rectangle.largeur / echelle);
        noeud.setAttribute('height', rectangle.hauteur / echelle);
        noeud.setAttribute('x', centre.x + rectangle.gauche / echelle);
        noeud.setAttribute('y', centre.y + rectangle.haut / echelle);
    }

    // Under the planet, and under the lower row when it goes past a small one.
    function hauteurDuNom(insignes, rayon, rangement) {
        const sousLaPlanete = rayon + DECALAGE_NOM;
        if (!insignes.some((insigne) => insigne.place.hauteur > 0)) {
            return sousLaPlanete;
        }
        return Math.max(sousLaPlanete, rangement.rangee + rangement.demiRangee + TAILLE_POLICE_NOM);
    }

    // Zoomed out, the suns shrink with the map so that neighbours never cover each other.
    function reductionDesSoleils(echelle) {
        return Math.min(1, Math.max(ECHELLE_SOLEIL_MIN, echelle));
    }

    function creerImageCentree(adresse, cote) {
        return creerSvg('image', {href: adresse, x: -cote / 2, y: -cote / 2, width: cote, height: cote});
    }

    // Centred on (0, 0): two crowns of lava turn against each other behind the disc.
    function creerSoleil(systeme, rayon) {
        const images = DONNEES.soleils[systeme.etoile];
        const soleil = creerSvg('g', {'class': 'carte__soleil', transform: 'rotate(' + systeme.id * ANGLE_ENTRE_SOLEILS + ')'});
        images.laves.forEach((adresse) => {
            const lave = creerImageCentree(adresse, 2 * rayon * RAPPORT_LAVE);
            lave.classList.add('carte__lave');
            soleil.append(lave);
        });
        soleil.append(creerImageCentree(images.coeur, 2 * rayon));
        return soleil;
    }

    // A quarter of a circle under the sun, in the colour of the camp that holds the system.
    function creerArcDuCamp(rayon, couleur) {
        const bord = rayon * Math.SQRT1_2;
        const trace = ['M', -bord, bord, 'A', rayon, rayon, 0, 0, 0, bord, bord].join(' ');
        return creerSvg('path', {'class': 'carte__arc', d: trace, stroke: couleur});
    }

    function seRecouvrent(premier, second) {
        return premier.gauche < second.droite && second.gauche < premier.droite && premier.haut < second.bas && second.haut < premier.bas;
    }

    // The room a star takes on screen, and the room its name takes under it.
    function cadreDuSoleil(systeme, rayon) {
        const x = systeme.x * vue.echelle;
        const y = systeme.y * vue.echelle;
        return {id: systeme.id, gauche: x - rayon, droite: x + rayon, haut: y - rayon, bas: y + rayon};
    }

    function cadreDuNom(nom, decalage) {
        const x = nom.systeme.x * vue.echelle;
        const base = nom.systeme.y * vue.echelle + decalage;
        const demi = nom.largeur / 2 + ECART_ENTRE_NOMS;
        return {id: nom.systeme.id, decalage: decalage, gauche: x - demi, droite: x + demi, haut: base - TAILLE_POLICE_NOM, bas: base + DESCENTE_NOM};
    }

    // Every name that has room is shown, under its star or else above it, the systems of the player first.
    function choisirLesNoms() {
        if (systemeOuvert !== null || echelleDesNoms === vue.echelle) {
            return;
        }
        echelleDesNoms = vue.echelle;
        const rayon = RAYON_FLAMMES * reductionDesSoleils(vue.echelle);
        const occupes = DONNEES.systemes.map((systeme) => cadreDuSoleil(systeme, rayon));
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

    function dessinerSysteme(systeme) {
        const groupe = creerSvg('g', {
            'class': 'carte__systeme',
            'data-systeme': systeme.id,
            role: 'button',
            tabindex: '0',
            'aria-label': systeme.nom + ', ' + systeme.camp
        });
        const astre = creerSvg('g');
        astre.append(creerSoleil(systeme, RAYON_SOLEIL), creerSvg('circle', {'class': 'carte__halo', r: RAYON_FLAMMES + ECART_HALO_SOLEIL}));
        if (systeme.couleur !== null) {
            astre.append(creerArcDuCamp(RAYON_FLAMMES, systeme.couleur));
        }
        const zone = creerCercle('carte__zone', systeme, {'data-tuto': PREFIXE_TUTO_SYSTEME + systeme.id});
        const nom = creerSvg('text', {'class': 'carte__nom', x: systeme.x, 'text-anchor': 'middle'});
        nom.textContent = systeme.nom;
        groupe.append(astre, nom, zone);
        groupe.classList.toggle('carte__systeme--moi', Boolean(systeme.moi));
        surValidation(groupe, () => toucherSysteme(systeme.id));
        groupe.addEventListener('pointerenter', () => montrerChemin(systeme));
        groupe.addEventListener('focus', () => montrerChemin(systeme));
        groupe.addEventListener('pointerleave', cacherChemin);
        groupe.addEventListener('blur', cacherChemin);
        calqueSystemes.append(groupe);
        noeuds[systeme.id] = groupe;
        noms.push({systeme: systeme, noeud: nom, largeur: 0});
        adapter((echelle) => {
            const reduction = reductionDesSoleils(echelle);
            astre.setAttribute('transform', 'translate(' + systeme.x + ' ' + systeme.y + ') scale(' + reduction / echelle + ')');
            zone.setAttribute('r', Math.max(RAYON_TOUCHER, RAYON_FLAMMES * reduction) / echelle);
            dimensionnerNom(nom, echelle);
        });
    }

    function dessinerRouteCommerciale(route) {
        const classe = route.tenue ? 'carte__commerce carte__commerce--tenu' : 'carte__commerce';
        calqueLignes.append(creerLigne(classe, positions[route.de], positions[route.vers]));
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
            heros = creerInsigne(FORMES[PLACE_HEROS], trajet.heros);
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

    function dessinerTrajetsDuSysteme(systemeId) {
        marqueursSysteme.length = 0;
        calqueRoutesDuSysteme.replaceChildren();
        calqueVaisseauxDuSysteme.replaceChildren();
        DONNEES.enRoute.concat(DONNEES.autresTrajets).forEach((trajet) => {
            if (trajet.expedition || trajet.de !== systemeId || trajet.vers !== systemeId) {
                return;
            }
            const depart = positionsPlanetes[trajet.dePlanete];
            const arrivee = positionsPlanetes[trajet.versPlanete];
            if (!depart || !arrivee) {
                return;
            }
            tracerTrajet(trajet, [depart, arrivee], calqueRoutesDuSysteme, calqueVaisseauxDuSysteme, marqueursSysteme);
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

    // Puts a ship where its trip has brought it, nose towards the next star, with the time left below.
    function placerMarqueur(marqueur) {
        const trajet = marqueur.trajet;
        const point = pointDuChemin(marqueur.chemin, avancementDuTrajet(trajet));
        const x = point.x;
        const y = point.y;
        const angle = point.angle + DECALAGE_ANGLE_FLECHE;
        const taille = 1 / vue.echelle;
        marqueur.fleche.setAttribute('transform', 'translate(' + x + ' ' + y + ') rotate(' + angle + ') scale(' + taille + ')');
        marqueur.compte.textContent = window.Duree.formater(trajet.arrivee - maintenant());
        marqueur.compte.setAttribute('x', x);
        marqueur.compte.setAttribute('y', y + DECALAGE_NOM / vue.echelle);
        dimensionnerNom(marqueur.compte, vue.echelle);
        if (marqueur.heros !== null) {
            placerHerosEnRoute(marqueur.heros, x - ECART_HEROS_EN_ROUTE / vue.echelle, y, vue.echelle);
        }
    }

    function placerMarqueurs() {
        marqueurs.concat(marqueursDesAutres, marqueursSysteme).forEach(placerMarqueur);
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

    function dessinerArme(arme, rang) {
        const groupe = creerSvg('g', {
            'class': 'carte__arme',
            'data-arme': rang,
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
        armes.push(marque);
    }

    // Where the weapon is on the map shown now, or null when it has no place there.
    function pointDeLArme(arme) {
        if (systemeOuvert === null) {
            return pointDuChemin(arme.chemin, avancementDuTrajet(arme));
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
            const planete = systemes[systemeOuvert].planetes.find((candidate) => candidate.id === arme.versPlanete);
            ecart = ECART_ARME_PLANETE + planete.diametre / 2 * vue.echelle * Math.SQRT1_2;
        } else if (systemes[arme.vers]) {
            ecart += RAYON_SOLEIL * reductionDesSoleils(vue.echelle) * Math.SQRT1_2;
        }
        return {x: ecart + arme.rang * PAS_ENTRE_ARMES, y: -ecart};
    }

    function borner(valeur, longueur) {
        return Math.min(longueur - MARGE_ARME, Math.max(MARGE_ARME, valeur));
    }

    // Out of the frame, it holds to the edge and points to where it really is.
    function placerArme(marque) {
        marque.point = pointDeLArme(marque.arme);
        marque.groupe.classList.toggle(CLASSE_CACHEE, marque.point === null);
        if (marque.point === null) {
            return;
        }
        const ecart = decalageDeLArme(marque.arme);
        const dimensions = taille();
        const vraiX = marque.point.x * vue.echelle + vue.x + ecart.x;
        const vraiY = marque.point.y * vue.echelle + vue.y + ecart.y;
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
        const systemeId = marque.arme.vers;
        if (marque.groupe.classList.contains(CLASSE_ARME_HORS_CHAMP)) {
            centrerSur(marque.point, Math.max(vue.echelle, ECHELLE_LISIBLE));
        } else if (systemeOuvert !== null) {
            choisirPlanete(planeteOuverte(marque.arme.versPlanete));
        } else if (systemeId !== null) {
            toucherSysteme(systemeId);
        }
    }

    function viserLesPlanetesMenacees() {
        DONNEES.armes.filter((arme) => arme.tir !== null && arme.vers === systemeOuvert).forEach((arme) => {
            const planete = systemes[systemeOuvert].planetes.find((candidate) => candidate.id === arme.versPlanete);
            const mire = creerCercle('carte__mire', planete);
            calquePlanetes.append(mire);
            adapter((echelle) => {
                mire.setAttribute('r', planete.diametre / 2 + ECART_MIRE / echelle);
            }, adaptablesPlanetes);
        });
    }

    function stockDePlanete(planeteId) {
        return DONNEES.stocks.find((stock) => stock.planete === planeteId) || null;
    }

    function ouvrirFeuille(titre, sousTitre) {
        feuilleTitre.textContent = titre;
        feuilleSousTitre.textContent = sousTitre;
        feuilleCorps.textContent = '';
        feuille.hidden = false;
        feuilleCorps.scrollTop = 0;
    }

    function fermerFeuille() {
        feuille.hidden = true;
        fenetre = null;
        marquerSelection(ordre ? ordre.systeme : null);
        marquerPlanete(null);
    }

    // While a fleet waits for its destination, an icon stands for its planet.
    function toucherInsigne(planete, place) {
        if (ordre === null) {
            ouvrirFenetre(planete, place);
        } else {
            choisirPlanete(planete);
        }
    }

    function ouvrirFenetre(planete, place) {
        ouvrirFeuille(planete.nom, DONNEES.fenetres[place]);
        marquerPlanete(planete.id);
        fenetre = {planete: planete, place: place};
        feuille.focus({preventScroll: true});
        remplirLaFenetre();
    }

    async function remplirLaFenetre() {
        const demandee = fenetre;
        compteurs.length = 0;
        try {
            const reponse = await window.Requete.lire(ADRESSE_FENETRE + '?planete=' + demandee.planete.id + '&place=' + demandee.place);
            const contenu = await reponse.json();
            // The player may have closed it or opened another one meanwhile.
            if (fenetre === demandee) {
                feuilleCorps.innerHTML = contenu.html;
                suivreLesComptesDeLaFenetre();
                degagerLaPlanete(demandee.planete);
            }
        } catch (erreur) {
            window.Requete.signalerUnePanne();
            if (fenetre === demandee) {
                fermerFeuille();
            }
        }
    }

    function suivreLesComptesDeLaFenetre() {
        feuilleCorps.querySelectorAll('[data-fin]').forEach((noeud) => {
            const fin = Number(noeud.dataset.fin);
            compteurs.push({fin: fin, noeud: noeud, aSuivre: fin > maintenant()});
        });
        majCompteurs();
    }

    // The window never covers the planet it speaks of: it stands on the right on a computer, at the bottom on a phone.
    function degagerLaPlanete(planete) {
        const x = vue.x + planete.x * vue.echelle;
        const y = vue.y + planete.y * vue.echelle;
        if (feuille.offsetLeft > 0) {
            vue.x -= Math.max(0, x + MARGE_AJUSTEMENT - feuille.offsetLeft);
        } else {
            vue.y -= Math.max(0, y + MARGE_AJUSTEMENT - feuille.offsetTop);
        }
        appliquerVue();
    }

    // The order starts here, without leaving the system: the next planet or star touched is its destination.
    function partirDeLaFenetre(evenement) {
        const lien = evenement.target.closest('[data-voyage]');
        if (lien === null) {
            return;
        }
        const flotte = DONNEES.flottes.find((candidate) => candidate.id === Number(lien.dataset.voyage));
        if (flotte === undefined) {
            return;
        }
        evenement.preventDefault();
        commencerOrdre({
            planete: flotte.planete,
            systeme: flotte.systeme,
            stock: null,
            nombres: {},
            flottes: [flotte],
            vaisseau: null,
            libelle: flotte.nom
        });
    }

    function marquerSelection(systemeId) {
        Object.keys(noeuds).forEach((identifiant) => {
            noeuds[identifiant].classList.toggle('carte__systeme--choisi', Number(identifiant) === systemeId);
        });
    }

    function marquerPlanete(planeteId) {
        Object.keys(noeudsPlanetes).forEach((identifiant) => {
            noeudsPlanetes[identifiant].classList.toggle('carte__planete--choisie', Number(identifiant) === planeteId);
        });
    }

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

    function confirmerOrdre(planeteId) {
        const champs = {depart: ordre.planete, destination: planeteId, 'flotte[]': ordre.flottes.map((flotte) => flotte.id)};
        if (ordre.vaisseau) {
            champs.vaisseau = ordre.vaisseau;
        } else {
            Object.keys(ordre.nombres).forEach((type) => {
                if (ordre.nombres[type] > 0) {
                    champs['nombre[' + type + ']'] = ordre.nombres[type];
                }
            });
        }
        envoyer(ADRESSE_DEPART, champs);
    }

    function estDestination(planete) {
        return ordre !== null && planete.id !== ordre.planete;
    }

    // While an order is being sent, or after its failure, the banner keeps its message.
    function bandeauOccupe() {
        return envoiEnCours || bandeau.classList.contains(CLASSE_BANDEAU_ERREUR);
    }

    function secondesVers(planete, systeme) {
        if (systeme.id === ordre.systeme) {
            return secondesDeOrdre('secondesLocales', planete.id);
        }
        return secondesDeOrdre('secondes', systeme.id);
    }

    function annoncerTrajet(nom, secondes) {
        bandeauTexte.textContent = ordre.libelle + ' → ' + nom + ' · trajet : ' + window.Duree.formater(secondes);
        bandeauSuite.hidden = true;
    }

    function montrerTrajet(planete, systeme) {
        if (!estDestination(planete) || bandeauOccupe()) {
            return;
        }
        annoncerTrajet(planete.nom, secondesVers(planete, systeme));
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
        if (!estDestination(planete)) {
            location.href = ADRESSE_PLANETE + planete.id;
            return;
        }
        if (envoiEnCours) {
            return;
        }
        marquerPlanete(planete.id);
        bandeau.classList.remove(CLASSE_BANDEAU_ERREUR);
        bandeauTexte.textContent = ordre.libelle + ' : départ vers ' + planete.nom + '…';
        bandeauSuite.hidden = true;
        confirmerOrdre(planete.id);
    }

    function ordreLimiteAuSysteme() {
        return ordre !== null && DONNEES.sansHyperespace.some((type) => (ordre.nombres[type] || 0) > 0);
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
        if (ordreLimiteAuSysteme()) {
            ouvrirSysteme(ordre.systeme);
        }
    }

    function annulerOrdre() {
        cacherChemin();
        ordre = null;
        racine.classList.remove(CLASSE_VOYAGE);
        bandeau.hidden = true;
        fermerFeuille();
        marquerSystemesInterdits();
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
            ajuster([positions[systemeId], positions[systemeTuto]], ECHELLE_BASE);
        } else {
            centrerSur(positions[systemeId], ECHELLE_BASE);
        }
    }

    function reprendreOrdre(demande) {
        const stock = stockDePlanete(demande.planete);
        const flottesSurPlace = DONNEES.flottes.filter((flotte) => flotte.planete === demande.planete);
        const flottes = flottesSurPlace.filter((flotte) => demande.flottes.includes(flotte.id));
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
        const systemeId = stock ? stock.systeme : flottes[0].systeme;
        cadrerAvecLeTuto(systemeId);
        commencerOrdre({
            planete: demande.planete,
            systeme: systemeId,
            stock: stock,
            nombres: nombres,
            flottes: flottes,
            vaisseau: demande.vaisseau,
            libelle: demande.libelle
        });
    }

    function creerDegrade(identifiant, arrets, attributs) {
        const degrade = creerSvg('radialGradient', Object.assign({id: identifiant}, attributs));
        arrets.forEach((arret) => {
            degrade.append(creerSvg('stop', {
                offset: arret.decalage,
                'stop-color': arret.couleur,
                'stop-opacity': arret.opacite
            }));
        });
        return degrade;
    }

    function creerSphere(planete, definitions) {
        const rayon = planete.diametre / 2;
        const decoupe = creerSvg('clipPath', {id: PREFIXE_DECOUPE + planete.id});
        decoupe.append(creerSvg('circle', {cx: planete.x, cy: planete.y, r: rayon}));
        definitions.append(decoupe);
        const largeurTexture = planete.diametre * RAPPORT_TEXTURE;
        const rotation = creerSvg('g', {'class': 'carte__rotation', style: '--decalage:' + (-largeurTexture) + 'px'});
        [0, largeurTexture].forEach((decalageTexture) => {
            rotation.append(creerSvg('image', {
                href: planete.texture,
                x: planete.x - rayon + decalageTexture,
                y: planete.y - rayon,
                width: largeurTexture,
                height: planete.diametre
            }));
        });
        const sphere = creerSvg('g', {'clip-path': 'url(#' + PREFIXE_DECOUPE + planete.id + ')'});
        sphere.append(rotation);
        sphere.append(creerSvg('circle', {cx: planete.x, cy: planete.y, r: rayon, fill: 'url(#' + DEGRADE_OMBRE + ')'}));
        return sphere;
    }

    function dessinerPlanete(planete, systeme, definitions) {
        positionsPlanetes[planete.id] = {x: planete.x, y: planete.y};
        const rayon = planete.diametre / 2;
        const groupe = creerSvg('g', {
            'class': 'carte__planete',
            'data-planete': planete.id,
            role: 'button',
            tabindex: '0',
            'aria-label': [planete.nom, planete.statut, ...planete.insignes.map((insigne) => insigne.libelle)].join(', ')
        });
        const halo = creerCercle('carte__halo', planete);
        const anneau = creerCercle('carte__anneau', planete, {stroke: planete.couleur});
        const voile = creerCercle('carte__voile', planete, {r: rayon});
        const zone = creerCercle('carte__zone', planete, {'data-tuto': 'planete-' + planete.id});
        const nom = creerSvg('text', {'class': 'carte__nom', x: planete.x, 'text-anchor': 'middle'});
        nom.textContent = planete.nom;
        groupe.append(halo, anneau, creerSphere(planete, definitions), voile, nom, zone);
        groupe.classList.toggle('carte__planete--moi', Boolean(planete.moi));
        groupe.classList.toggle('carte__planete--inexploree', !planete.exploree);
        const insignes = creerInsignes(planete);
        const boutons = creerSvg('g', {'class': 'carte__boutons', 'data-planete': planete.id});
        boutons.append(...insignes.map((insigne) => insigne.noeud));
        surValidation(groupe, () => choisirPlanete(planete));
        groupe.addEventListener('pointerenter', () => montrerTrajet(planete, systeme));
        groupe.addEventListener('focus', () => montrerTrajet(planete, systeme));
        groupe.addEventListener('pointerleave', cacherTrajet);
        groupe.addEventListener('blur', cacherTrajet);
        calquePlanetes.append(groupe, boutons);
        noeudsPlanetes[planete.id] = groupe;
        adapter((echelle) => {
            halo.setAttribute('r', rayon + ECART_HALO / echelle);
            anneau.setAttribute('r', rayon + ECART_ANNEAU / echelle);
            zone.setAttribute('r', Math.max(rayon, RAYON_TOUCHER_PLANETE / echelle));
            const rangement = rangementDesInsignes(rayon * echelle, echelle);
            nom.setAttribute('y', planete.y + hauteurDuNom(insignes, rayon * echelle, rangement) / echelle);
            dimensionnerNom(nom, echelle);
            insignes.forEach((insigne) => placerInsigne(insigne, planete, rangement, echelle));
        }, adaptablesPlanetes);
    }

    function vider(table) {
        Object.keys(table).forEach((cle) => {
            delete table[cle];
        });
    }

    function creerDefinitions(couleurLumiere) {
        const definitions = creerSvg('defs');
        const ombre = [
            {decalage: OMBRE_DEBUT, couleur: COULEUR_OMBRE, opacite: 0},
            {decalage: 1, couleur: COULEUR_OMBRE, opacite: OMBRE_OPACITE}
        ];
        const lumiere = LUMIERE.map((palier) => ({decalage: palier.decalage, couleur: couleurLumiere, opacite: palier.opacite}));
        definitions.append(
            creerDegrade(DEGRADE_OMBRE, ombre, {cx: OMBRE_CENTRE_X, cy: OMBRE_CENTRE_Y, r: OMBRE_RAYON}),
            creerDegrade(DEGRADE_LUMIERE, lumiere, {})
        );
        return definitions;
    }

    // From back to front: the light, the orbits, the sun, the routes, the planets, then the ships.
    function dessinerSystemeOuvert(systeme) {
        const centre = {x: 0, y: 0};
        calquePlanetes.textContent = '';
        adaptablesPlanetes.length = 0;
        vider(positionsPlanetes);
        vider(noeudsPlanetes);
        positionsPlanetes[CLE_ETOILE] = centre;
        const definitions = creerDefinitions(DONNEES.soleils[systeme.etoile].lumiere);
        calquePlanetes.append(definitions, creerCercle('carte__lumiere', centre, {r: RAYON_LUMIERE, fill: 'url(#' + DEGRADE_LUMIERE + ')'}));
        systeme.planetes.forEach((planete) => {
            calquePlanetes.append(creerCercle('carte__orbite', centre, {r: Math.hypot(planete.x, planete.y)}));
        });
        calquePlanetes.append(creerSoleil(systeme, RAYON_SOLEIL_OUVERT), calqueRoutesDuSysteme);
        systeme.planetes.forEach((planete) => {
            dessinerPlanete(planete, systeme, definitions);
        });
        viserLesPlanetesMenacees();
        calquePlanetes.append(calqueVaisseauxDuSysteme);
        dessinerTrajetsDuSysteme(systeme.id);
    }

    // The sun, the planets, and the room that several fleets take beside a same planet.
    function pointsDuSysteme(systeme) {
        const points = Object.values(positionsPlanetes);
        systeme.planetes.forEach((planete) => {
            const flottes = planete.insignes.filter((insigne) => insigne.place === PLACE_FLOTTES);
            if (flottes.length > 1) {
                const pas = (FORMES[flottes[0].forme].largeur + ECART_INSIGNE) * GROSSISSEMENT_SUR_LA_CARTE;
                points.push({x: planete.x + (flottes.length - 1) * pas, y: planete.y});
            }
        });
        return points;
    }

    function ouvrirSysteme(systemeId) {
        vueGalaxie = {x: vue.x, y: vue.y, echelle: vue.echelle};
        fermerFeuille();
        cacherChemin();
        systemeOuvert = systemeId;
        dessinerSystemeOuvert(systemes[systemeId]);
        monde.classList.add(CLASSE_CACHEE);
        calquePlanetes.classList.remove(CLASSE_CACHEE);
        racine.classList.add(CLASSE_SYSTEME_OUVERT);
        boutonRetour.hidden = false;
        boutonRetour.dataset.infobulle = systemes[systemeId].nom;
        ajuster(pointsDuSysteme(systemes[systemeId]), ECHELLE_SYSTEME_MAX, MARGE_LATERALE_SYSTEME);
    }

    function fermerSysteme() {
        fermerFeuille();
        systemeOuvert = null;
        calquePlanetes.classList.add(CLASSE_CACHEE);
        monde.classList.remove(CLASSE_CACHEE);
        racine.classList.remove(CLASSE_SYSTEME_OUVERT);
        boutonRetour.hidden = true;
        vue = vueGalaxie;
        appliquerVue();
    }

    function toucherSysteme(systemeId) {
        if (!noeuds[systemeId].classList.contains(CLASSE_SYSTEME_INTERDIT)) {
            ouvrirSysteme(systemeId);
        }
    }

    function planeteOuverte(planeteId) {
        return systemes[systemeOuvert].planetes.find((planete) => planete.id === planeteId);
    }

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
        compteurs.length = 0;
        fenetre = null;
        marquerSelection(null);
        marquerPlanete(null);
        ouvrirFeuille('Flottes en route', DONNEES.enRouteLibelle);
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
            compteurs.push({fin: trajet.arrivee, noeud: duree, aSuivre: false});
        });
        majCompteurs();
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
            recharger();
        }
        if (compteurs.some((compteur) => compteur.aSuivre && compteur.fin + 1 <= maintenant())) {
            remplirLaFenetre();
        }
    }

    // Nothing is drawn again when nothing moved: the tooltip under the pointer stays.
    function montrerLesAutres(trajets) {
        if (JSON.stringify(trajets) === JSON.stringify(DONNEES.autresTrajets)) {
            return;
        }
        DONNEES.autresTrajets = trajets;
        dessinerTrajetsDesAutres();
        if (systemeOuvert !== null) {
            dessinerTrajetsDuSysteme(systemeOuvert);
        }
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
        const noeudPlanete = cible ? cible.closest('[data-planete]') : null;
        const noeudArme = cible ? cible.closest('[data-arme]') : null;
        const noeudInsigne = cible ? cible.closest('[data-fenetre]') : null;
        if (noeudInsigne !== null) {
            toucherInsigne(planeteOuverte(Number(noeudPlanete.dataset.planete)), noeudInsigne.dataset.fenetre);
        } else if (noeudArme !== null) {
            toucherArme(armes[Number(noeudArme.dataset.arme)]);
        } else if (noeudSysteme !== null) {
            toucherSysteme(Number(noeudSysteme.dataset.systeme));
        } else if (noeudPlanete !== null) {
            choisirPlanete(planeteOuverte(Number(noeudPlanete.dataset.planete)));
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
    }

    function baseConnue() {
        return DONNEES.base !== null && positions[DONNEES.base] !== undefined;
    }

    // ---- The buttons and the keyboard

    function revenirALaBase() {
        if (systemeOuvert !== null) {
            fermerSysteme();
        }
        if (baseConnue()) {
            centrerSur(positions[DONNEES.base], ECHELLE_BASE);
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
        } else if (systemeOuvert !== null) {
            fermerSysteme();
        } else if (ordre) {
            annulerOrdre();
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
        });
    }

    function brancherLesCommandes() {
        installerGestes();
        document.getElementById('carte-zoom-avant').addEventListener('click', () => zoomerAuCentre(PAS_ZOOM));
        document.getElementById('carte-zoom-arriere').addEventListener('click', () => zoomerAuCentre(1 / PAS_ZOOM));
        document.getElementById('carte-base').addEventListener('click', revenirALaBase);
        document.getElementById('carte-fermer').addEventListener('click', fermerFeuille);
        feuilleCorps.addEventListener('click', partirDeLaFenetre);
        document.getElementById('carte-annuler').addEventListener('click', annulerOrdre);
        boutonRetour.addEventListener('click', fermerSysteme);
        document.addEventListener('keydown', reculer);
        garderLeCentreAuRedimensionnement();
        if (DONNEES.enRoute.length > 0) {
            boutonTrajets.hidden = false;
            boutonTrajets.textContent = 'Flottes en route (' + DONNEES.enRoute.length + ')';
            boutonTrajets.addEventListener('click', ouvrirTrajets);
        }
    }

    // ---- The map when it appears

    function dessinerLaGalaxie() {
        dessinerEtoiles();
        DONNEES.routes.forEach(dessinerRouteCommerciale);
        DONNEES.enRoute.forEach((trajet) => {
            dessinerTrajet(trajet, calqueLignes, calqueMarqueurs, marqueurs);
        });
        dessinerTrajetsDesAutres();
        DONNEES.systemes.forEach(dessinerSysteme);
        noms.sort((premier, second) => Number(Boolean(second.systeme.moi)) - Number(Boolean(premier.systeme.moi)));
        dessinerArmes();
    }

    // The tutorial watches every trip: a trip inside one system is only drawn in that system's view.
    function suivreLeVoyageLocal() {
        const voyageLocal = DONNEES.enRoute.find((trajet) => !trajet.expedition && trajet.de === trajet.vers);
        if (voyageLocal) {
            ouvrirSysteme(voyageLocal.de);
        }
    }

    function cadrerAuDepart() {
        montrerToutesLesEtoiles();
        if (vue.echelle < ECHELLE_LISIBLE && baseConnue()) {
            centrerSur(positions[DONNEES.base], ECHELLE_DEPART);
        }
        if (DONNEES.ordre === null && baseConnue() && systemeDuTuto() !== null) {
            cadrerAvecLeTuto(DONNEES.base);
        }
        if (DONNEES.focus !== null && systemes[DONNEES.focus]) {
            centrerSur(positions[DONNEES.focus], ECHELLE_BASE);
            marquerSelection(DONNEES.focus);
        }
        if (DONNEES.ordre !== null) {
            reprendreOrdre(DONNEES.ordre);
        } else if (DONNEES.suivreLesVoyages) {
            suivreLeVoyageLocal();
        }
    }

    dessinerLaGalaxie();
    brancherLesCommandes();
    cadrerAuDepart();
    tic();
    setInterval(tic, MILLISECONDES);
    setTimeout(demanderLesAutres, INTERVALLE_DES_AUTRES);
})();
