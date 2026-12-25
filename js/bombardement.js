// The bombardment of a planet: each type of ship strikes in turn, and the cannon answers while it stands.
window.Bombardement = (function () {
    'use strict';

    const Scene = window.Scene;
    const Sons = window.Sons;
    const creer = Scene.creer;
    const COTE = 'attaquant';
    const BOUCLIER = 'bouclier';
    const CANON = 'canon';
    const RIPOSTE = 'Riposte du canon';
    const SELECTEUR_PROJECTION = '.projection';
    const CLASSE_EN_COURS = 'bombardement-en-cours';
    const CLASSE_AVANCE = 'unite--avance';
    const CLASSE_FEU = 'bombardement__canon--feu';
    const CLASSE_CANON_DETRUIT = 'bombardement__canon--detruit';
    const CLASSE_BOUCLIER_TOUCHE = 'bombardement__bouclier--touche';
    const CLASSE_BOUCLIER_TOMBE = 'bombardement__bouclier--tombe';

    const DUREE_ARRIVEE = 1000;
    const DUREE_AVANCE = 300;
    const DUREE_CHOC = 800;
    const DUREE_FINALE = 900;
    const DUREE_VOLETS = 600;

    const SALVES_MAXIMUM = 3;
    // Where each salvo lands: on the edge of the shield, then around the cannon, in parts of the planet's width.
    const ANGLES_DES_SALVES = [-0.1, -0.45, 0.25];
    const ECARTS_DES_SALVES = [0, -0.05, 0.05];
    const TAILLE_IMPACT_BOUCLIER = 0.55;
    const TAILLE_IMPACT_CANON = 0.3;
    const TAILLE_DESTRUCTION_CANON = 0.55;
    const HAUTEUR_DU_NOMBRE = 0.12;

    class Bombardement {
        constructor(rapport) {
            this.etapes = rapport.etapes;
            this.minuteurs = [];
            this.niveaux = {};
            this.defense = {};
            this.construire(rapport.scene);
            rapport.barres.forEach((barre) => this.ajouterUneDefense(barre));
            this.aligner(rapport.combat);
        }

        // ---- The planet and the ships

        construire(planete) {
            this.noeud = creer('div', 'bombardement');
            this.noeud.setAttribute('aria-hidden', 'true');
            this.monde = creer('div', 'bombardement__monde');
            const sol = creer('div', 'bombardement__sol');
            sol.style.backgroundImage = 'url(' + planete.texture + ')';
            this.canon = creer('span', 'bombardement__canon');
            this.canon.append(creer('span', 'fumee'));
            this.bouclier = creer('div', 'bombardement__bouclier');
            this.monde.append(sol, this.canon, this.bouclier);
            this.jauges = creer('div', 'bombardement__defense');
            this.jauges.append(creer('strong', 'unite__nom', planete.nom));
            this.plateau = creer('div', 'bombardement__plateau');
            this.calque = creer('div', 'bombardement__effets');
            this.annonce = creer('p', 'annonce bombardement__annonce');
            this.annonce.hidden = true;
            this.noeud.append(this.monde, this.jauges, this.plateau, this.calque, this.annonce);
            this.scene = new Scene(this.plateau, this.calque, false);
            this.scene.monCote = COTE;
        }

        ajouterUneDefense(barre) {
            const niveau = creer('span', 'unite__niveau');
            const jauge = creer('span', 'unite__jauge bombardement__jauge--' + barre.cle);
            const valeur = creer('span', '');
            jauge.append(niveau);
            this.jauges.append(creer('span', '', barre.nom), jauge, valeur);
            this.niveaux[barre.cle] = {niveau: niveau, valeur: valeur, maximum: barre.maximum};
            this.montrerUneDefense(barre.cle, barre.maximum);
        }

        montrerUneDefense(cle, valeur) {
            const ligne = this.niveaux[cle];
            this.defense[cle] = valeur;
            ligne.niveau.style.width = Scene.part(valeur, ligne.maximum) + '%';
            ligne.valeur.textContent = valeur;
            if (cle === CANON) {
                this.canon.hidden = ligne.maximum === 0;
            } else {
                this.bouclier.hidden = ligne.maximum === 0;
            }
        }

        aligner(combat) {
            const camp = combat.camps[COTE];
            const etats = combat.initial[COTE];
            // The reports from before the damaged pictures only hold the intact ones.
            const abimes = camp.visuelsAbimes || camp.visuels;
            Object.keys(etats).forEach((type) => {
                const etat = etats[type];
                this.scene.creerUnite({
                    id: type,
                    cote: COTE,
                    nom: combat.noms[type],
                    visuel: camp.visuels[type],
                    visuelAbime: abimes[type],
                    impact: Scene.EFFET_COQUE,
                    vie: etat.vie,
                    vieMax: etat.maximum,
                    bouclier: etat.bouclier,
                    bouclierMax: etat.bouclierMaximum,
                    nombre: etat.nombre,
                    taille: etat.maximum,
                    garde: false,
                    sonne: false,
                    arrete: false,
                    present: true
                });
            });
        }

        // ---- The story

        attendre(duree) {
            return new Promise((suite) => {
                this.minuteurs.push(setTimeout(suite, duree));
            });
        }

        async jouer() {
            document.querySelector(SELECTEUR_PROJECTION).prepend(this.noeud);
            document.body.classList.add(CLASSE_EN_COURS);
            this.scene.placerLesCamps();
            await this.attendre(DUREE_ARRIVEE);
            for (const etape of this.etapes) {
                await this.jouerLEtape(etape);
            }
            await this.attendre(DUREE_FINALE);
        }

        // The shutters close over the scene before it goes.
        arreter() {
            this.minuteurs.forEach(clearTimeout);
            document.body.classList.remove(CLASSE_EN_COURS);
            setTimeout(() => this.noeud.remove(), DUREE_VOLETS);
        }

        annoncer(texte) {
            this.annonce.textContent = texte;
            this.annonce.hidden = false;
        }

        async jouerLEtape(etape) {
            const frappe = etape.frappe;
            const unite = this.scene.unites.get(frappe.type);
            this.annoncer(etape.phase);
            unite.element.classList.add(CLASSE_AVANCE);
            await this.attendre(DUREE_AVANCE);
            await this.frapper(frappe, unite.donnees.nombre);
            this.montrerUneDefense(frappe.cible, etape.valeurs[frappe.cible]);
            await this.attendre(DUREE_CHOC);
            if (frappe.bouclier + frappe.coque > 0) {
                await this.riposter(frappe, etape.etat[COTE][frappe.type]);
            }
            await this.abattre(frappe.cible);
            unite.element.classList.remove(CLASSE_AVANCE);
            this.annonce.hidden = true;
        }

        async frapper(frappe, nombre) {
            const surLeBouclier = frappe.cible === BOUCLIER;
            const salves = Math.min(nombre, SALVES_MAXIMUM);
            for (let salve = 0; salve < salves; salve++) {
                const depart = this.scene.centre(frappe.type);
                const impact = surLeBouclier ? this.pointDuBouclier(salve) : this.pointDuCanon(salve);
                this.scene.tirer(depart, impact, false, surLeBouclier);
                Sons.jouer(surLeBouclier ? Sons.TIR_LOURD : Sons.TIR_LASER);
                await this.attendre(Scene.DUREE_VOL);
                if (surLeBouclier) {
                    this.toucherLeBouclier(impact, depart);
                } else {
                    this.scene.poserEffet(Scene.EFFET_COQUE, impact.x, impact.y, this.largeur() * TAILLE_IMPACT_CANON);
                    Sons.jouer(Sons.IMPACT_COQUE);
                }
            }
            const lieu = surLeBouclier ? this.pointDuBouclier(0) : this.pointDuCanon(0);
            const classe = surLeBouclier ? 'degats--bouclier' : 'degats--coque';
            this.scene.poserNombre(frappe.degats, classe, lieu.x, lieu.y - this.largeur() * HAUTEUR_DU_NOMBRE);
        }

        async riposter(frappe, etat) {
            const depart = this.pointDuCanon(0);
            this.annoncer(RIPOSTE);
            this.rejouer(this.canon, CLASSE_FEU);
            this.scene.tirer(depart, this.scene.centre(frappe.type), true, false);
            Sons.jouer(Sons.TIR_LOURD);
            await this.attendre(Scene.DUREE_VOL);
            const coup = {cible: frappe.type, bouclier: frappe.bouclier, coque: frappe.coque, detruit: etat === undefined};
            this.scene.montrerLeCoup(coup, depart);
            this.scene.appliquerLeCoup({
                cible: frappe.type,
                detruit: coup.detruit,
                vie: coup.detruit ? 0 : etat.vie,
                bouclierRestant: coup.detruit ? 0 : etat.bouclier,
                nombre: coup.detruit ? 0 : etat.nombre
            });
            await this.attendre(DUREE_CHOC);
        }

        // What the strike has brought to zero falls once the cannon has fired its last shot.
        async abattre(cible) {
            if (this.defense[cible] > 0) {
                return;
            }
            if (cible === BOUCLIER) {
                this.bouclier.classList.add(CLASSE_BOUCLIER_TOMBE);
                Sons.jouer(Sons.BOUCLIER_TOMBE);
            } else {
                const lieu = this.pointDuCanon(0);
                this.scene.poserEffet(this.scene.effetDeDestruction, lieu.x, lieu.y, this.largeur() * TAILLE_DESTRUCTION_CANON);
                this.canon.classList.add(CLASSE_CANON_DETRUIT);
                Sons.jouer(Sons.EXPLOSION_ESPACE);
            }
            await this.attendre(DUREE_CHOC);
        }

        // ---- Where the shots land

        largeur() {
            return this.monde.getBoundingClientRect().width;
        }

        pointDuBouclier(salve) {
            const centre = this.scene.milieu(this.bouclier);
            const rayon = centre.largeur / 2;
            const angle = ANGLES_DES_SALVES[salve];
            return {x: centre.x - rayon * Math.cos(angle), y: centre.y + rayon * Math.sin(angle), largeur: 0};
        }

        pointDuCanon(salve) {
            const centre = this.scene.milieu(this.canon);
            const ecart = this.largeur() * ECARTS_DES_SALVES[salve];
            return {x: centre.x + ecart, y: centre.y + ecart, largeur: centre.largeur};
        }

        toucherLeBouclier(impact, source) {
            this.scene.poserBouclier(impact, source, this.largeur() * TAILLE_IMPACT_BOUCLIER);
            this.rejouer(this.bouclier, CLASSE_BOUCLIER_TOUCHE);
            Sons.jouer(Sons.IMPACT_BOUCLIER);
        }

        // Plays an animation from its start, even when the last one is not over.
        rejouer(element, classe) {
            element.classList.remove(classe);
            // Reading the layout makes the browser see the class go before it comes back.
            element.getBoundingClientRect();
            element.classList.add(classe);
        }
    }

    return Bombardement;
})();
