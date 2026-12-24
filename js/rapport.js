(function () {
    'use strict';

    const DELAI_ETAPE = 1400;
    // Each destroyed ship drains its bar, then leaves the count and joins the losses.
    const DUREE_DESTRUCTION = 600;
    const POURCENT = 100;
    const GROUPE_MINIMUM = 2;
    const ESPACE_INSECABLE = '\u00A0';
    const ISSUE_VICTOIRE = 'victoire';
    const ISSUES = {victoire: 'Victoire', defaite: 'Défaite', retraite: 'Retraite', egalite: 'Égalité'};
    const TOUCHE_ECHAP = 'Escape';
    const TITRE_PERTES = 'Pertes';
    const AUCUNE_PERTE = 'Aucune perte';
    const DETRUIT = 'Détruit';
    const SELECTEUR_VUES = '.rapport, .information';
    const SELECTEUR_INFORMATION = '.information';
    const SELECTEUR_ILLUSTRATION = '.hologramme__vue';
    const CLASSE_PROJECTION_OUVERTE = 'projection-ouverte';
    const CLASSE_SUITE = 'hologramme--suite';
    const CLASSE_EN_SCENE = 'rapport--en-scene';
    const CLASSE_SANS_TRANSITION = 'vie__remplissage--immediat';
    const CLASSE_DETRUIT = 'combat__issue combat__issue--defaite rapport__detruit';
    const CLASSE_GROUPE = 'visuel-vaisseau combat__groupe';
    const CLASSE_PERTE = CLASSE_GROUPE + ' combat__groupe--perdu';
    const CLASSE_COMPTEUR = 'combat__compteur';
    const CLASSE_VAISSEAUX = 'combat__vaisseaux';
    const CLASSE_CAMP = 'combat__camp';
    const CLASSE_CAMP_A_DROITE = CLASSE_CAMP + ' combat__camp--droite';
    const mouvementReduit = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function creer(nom, classe, texte) {
        const noeud = document.createElement(nom);
        noeud.className = classe;
        if (texte !== undefined) {
            noeud.textContent = texte;
        }
        return noeud;
    }

    function depuisHtml(html) {
        const modele = document.createElement('template');
        modele.innerHTML = html;
        return modele.content;
    }

    function largeur(valeur, maximum) {
        if (maximum === 0) {
            return '0%';
        }
        return (valeur / maximum) * POURCENT + '%';
    }

    // The ships of one type in one camp: their shield, their life and how many are left.
    class Groupe {
        constructor(camp, type) {
            // The reports from before the damaged pictures only hold the intact ones.
            const abimes = camp.visuelsAbimes || camp.visuels;
            this.intact = depuisHtml(camp.visuels[type]).firstElementChild;
            this.abime = depuisHtml(abimes[type]).firstElementChild;
            this.remplissageBouclier = creer('span', 'vie__remplissage');
            this.bouclier = creer('span', 'vie vie--bouclier');
            this.bouclier.append(this.remplissageBouclier);
            this.remplissageVie = creer('span', 'vie__remplissage');
            const vie = creer('span', 'vie');
            vie.append(this.remplissageVie);
            this.compteur = creer('span', CLASSE_COMPTEUR);
            this.noeud = creer('span', CLASSE_GROUPE);
            this.noeud.append(this.bouclier, vie, this.intact, this.abime, this.compteur);
        }

        compter(nombre) {
            this.nombre = nombre;
            this.compteur.textContent = nombre;
            this.compteur.hidden = nombre < GROUPE_MINIMUM;
        }

        montrer(etat) {
            this.remplissageVie.style.width = largeur(etat.vie, etat.maximum);
            const estAbime = window.Scene.estAbime(etat.vie, etat.maximum);
            this.intact.hidden = estAbime;
            this.abime.hidden = !estAbime;
            // Ground troops carry no shield at all.
            const sansBouclier = !etat.bouclierMaximum;
            this.bouclier.hidden = sansBouclier;
            if (!sansBouclier) {
                this.remplissageBouclier.style.width = largeur(etat.bouclier, etat.bouclierMaximum);
            }
            this.compter(etat.nombre);
        }

        viderLaVie() {
            this.remplissageVie.style.width = largeur(0, POURCENT);
        }

        remplirLaVieDUnCoup() {
            this.remplissageVie.classList.add(CLASSE_SANS_TRANSITION);
            this.remplissageVie.style.width = largeur(POURCENT, POURCENT);
            // Reading the layout applies the full bar now, before the transition is switched back on.
            this.remplissageVie.getBoundingClientRect();
            this.remplissageVie.classList.remove(CLASSE_SANS_TRANSITION);
        }
    }

    // The bar of a defence of the planet: its shield or its cannon.
    class Barre {
        constructor(barre) {
            this.maximum = barre.maximum;
            this.remplissage = creer('div', 'rapport__remplissage rapport__remplissage--' + barre.cle);
            this.valeur = creer('span', 'rapport__valeur');
            this.piste = creer('div', 'rapport__piste');
            this.piste.append(this.remplissage);
            this.noeud = creer('div', 'rapport__barre');
            this.noeud.append(creer('span', 'rapport__nom', barre.nom), this.piste, this.valeur);
            this.montrer(barre.maximum);
        }

        montrer(valeur) {
            this.remplissage.style.width = largeur(valeur, this.maximum);
            this.valeur.textContent = valeur + ESPACE_INSECABLE + '/' + ESPACE_INSECABLE + this.maximum;
        }

        tomber() {
            this.piste.remove();
            this.valeur.replaceWith(creer('span', CLASSE_DETRUIT, DETRUIT));
        }
    }

    // One column per camp, the player's own on the left; remplir() receives each camp and its column.
    function construireColonnes(combat, remplir) {
        const colonnes = creer('div', 'combat');
        const autresCamps = Object.keys(combat.camps).filter((camp) => camp !== combat.gauche);
        [combat.gauche].concat(autresCamps).forEach((camp, position) => {
            const aGauche = position === 0;
            if (!aGauche) {
                colonnes.append(creer('div', 'combat__separation'));
            }
            const colonne = creer('div', aGauche ? CLASSE_CAMP : CLASSE_CAMP_A_DROITE);
            colonne.append(creer('p', 'combat__nom', combat.camps[camp].nom));
            remplir(camp, colonne);
            colonnes.append(colonne);
        });
        return colonnes;
    }

    // The table of the losses: it grows during the battle, then gives the final figures.
    class Pertes {
        constructor(combat) {
            this.combat = combat;
            this.camps = {};
            const colonnes = construireColonnes(combat, (camp, colonne) => {
                const vaisseaux = creer('div', CLASSE_VAISSEAUX);
                const aucune = creer('span', 'combat__aucune', AUCUNE_PERTE);
                vaisseaux.append(aucune);
                colonne.append(vaisseaux);
                this.camps[camp] = {colonne: colonne, vaisseaux: vaisseaux, aucune: aucune, types: {}};
            });
            this.noeud = creer('div', 'rapport__pertes');
            this.noeud.append(creer('h3', 'rapport__pertes-titre', TITRE_PERTES), colonnes);
        }

        ajouter(camp, type, nombre) {
            const perdus = this.camps[camp];
            perdus.aucune.remove();
            if (!perdus.types[type]) {
                const compteur = creer('span', CLASSE_COMPTEUR);
                const noeud = creer('span', CLASSE_PERTE);
                noeud.append(depuisHtml(this.combat.camps[camp].visuels[type]), compteur);
                perdus.vaisseaux.append(noeud);
                perdus.types[type] = {compteur: compteur, nombre: 0};
            }
            const perte = perdus.types[type];
            perte.nombre += nombre;
            perte.compteur.textContent = perte.nombre;
        }

        ajouterLesTotaux(totaux) {
            Object.keys(this.camps).forEach((camp) => {
                Object.keys(totaux[camp]).forEach((type) => {
                    if (totaux[camp][type] > 0) {
                        this.ajouter(camp, type, totaux[camp][type]);
                    }
                });
            });
        }

        montrerLesEpaves(camp) {
            const credits = '+' + this.combat.epaves + ESPACE_INSECABLE + 'cr';
            this.camps[camp].colonne.append(creer('span', 'combat__epaves', credits));
        }
    }

    class Rapport {
        constructor(dialogue, apresFermeture) {
            this.dialogue = dialogue;
            this.apresFermeture = apresFermeture;
            this.donnees = JSON.parse(dialogue.querySelector('.rapport__donnees').textContent);
            this.combat = this.donnees.combat;
            this.conteneurBarres = dialogue.querySelector('.rapport__barres');
            this.journal = dialogue.querySelector('.rapport__journal');
            this.bilan = dialogue.querySelector('.rapport__bilan');
            this.boutonResoudre = dialogue.querySelector('.rapport__resoudre');
            this.boutonPasser = dialogue.querySelector('.rapport__passer');
            this.boutonFermer = dialogue.querySelector('.rapport__fermer');
            this.barres = {};
            this.camps = {};
            this.minuteurs = [];
            this.pertesEnDirect = null;
            this.scene = null;
            this.etapesMontrees = 0;
            this.demarre = false;
            this.termine = false;
            this.surTouche = this.surTouche.bind(this);
            this.boutonResoudre.addEventListener('click', () => this.demarrer());
            this.boutonPasser.addEventListener('click', () => this.conclure());
            this.boutonFermer.addEventListener('click', () => this.apresFermeture());
            this.construireLesBarres();
            if (this.combat) {
                this.construireLeCombat();
            }
        }

        construireLesBarres() {
            this.donnees.barres.forEach((donneesBarre) => {
                const barre = new Barre(donneesBarre);
                this.barres[donneesBarre.cle] = barre;
                this.conteneurBarres.append(barre.noeud);
            });
        }

        construireLeCombat() {
            const colonnes = construireColonnes(this.combat, (camp, colonne) => {
                const vaisseaux = creer('div', CLASSE_VAISSEAUX);
                colonne.append(this.construireLesHeros(camp), vaisseaux);
                this.camps[camp] = {
                    nom: colonne.querySelector('.combat__nom'),
                    vaisseaux: vaisseaux,
                    groupes: {},
                    pertesVues: {},
                };
                this.accueillir(camp, this.combat.initial[camp]);
            });
            this.conteneurBarres.before(colonnes);
            if (Object.keys(this.camps).length > 1) {
                this.conteneurBarres.remove();
                return;
            }
            // A bombing has no ship to face: the defences of the planet take the second column.
            const defense = creer('div', CLASSE_CAMP_A_DROITE);
            defense.append(this.conteneurBarres);
            colonnes.append(creer('div', 'combat__separation'), defense);
        }

        construireLesHeros(camp) {
            const heros = this.combat.camps[camp].heros;
            const liste = creer('div', 'combat__heros');
            liste.hidden = heros.length === 0;
            heros.forEach((meneur) => {
                const noeud = creer('span', 'combat__meneur');
                noeud.append(depuisHtml(meneur.visuel), creer('span', '', meneur.nom));
                liste.append(noeud);
            });
            return liste;
        }

        // Ships can join a battle under way, like the fighters a station launches.
        accueillir(camp, etat) {
            const groupes = this.camps[camp].groupes;
            Object.keys(etat).forEach((type) => {
                if (groupes[type]) {
                    return;
                }
                groupes[type] = new Groupe(this.combat.camps[camp], type);
                groupes[type].montrer(etat[type]);
                this.camps[camp].vaisseaux.append(groupes[type].noeud);
            });
        }

        montrerLeGroupe(camp, type, etat) {
            const groupes = this.camps[camp].groupes;
            if (etat === undefined) {
                groupes[type].noeud.remove();
                delete groupes[type];
                return;
            }
            groupes[type].montrer(etat);
        }

        montrerLesCamps(etats) {
            Object.keys(etats).forEach((camp) => {
                this.accueillir(camp, etats[camp]);
                Object.keys(this.camps[camp].groupes).forEach((type) => {
                    this.montrerLeGroupe(camp, type, etats[camp][type]);
                });
            });
        }

        ouvrir() {
            document.addEventListener('keydown', this.surTouche);
            this.dialogue.hidden = false;
            if (!this.demarre && (this.donnees.vu || this.donnees.scene)) {
                this.demarrer();
                return;
            }
            [this.boutonResoudre, this.boutonPasser, this.boutonFermer].find((bouton) => !bouton.hidden).focus();
        }

        cacher() {
            document.removeEventListener('keydown', this.surTouche);
            this.dialogue.hidden = true;
            this.quitterLaScene();
        }

        surTouche(evenement) {
            if (evenement.key !== TOUCHE_ECHAP) {
                return;
            }
            if (!this.demarre) {
                this.demarrer();
            } else if (!this.termine) {
                this.conclure();
            } else {
                this.apresFermeture();
            }
        }

        demarrer() {
            if (this.demarre) {
                return;
            }
            this.demarre = true;
            this.boutonResoudre.hidden = true;
            this.boutonPasser.hidden = false;
            this.boutonPasser.focus();
            if (this.donnees.scene) {
                this.jouerLaScene();
                return;
            }
            if (mouvementReduit || this.donnees.vu) {
                this.conclure();
                return;
            }
            if (this.combat) {
                this.pertesEnDirect = new Pertes(this.combat);
                this.bilan.before(this.pertesEnDirect.noeud);
            }
            this.derouler();
        }

        // A bombardment is played behind the glass before the report shows its outcome.
        async jouerLaScene() {
            this.scene = new window.Bombardement(this.donnees);
            this.dialogue.classList.add(CLASSE_EN_SCENE);
            await this.scene.jouer();
            this.conclure();
        }

        quitterLaScene() {
            if (this.scene === null) {
                return;
            }
            this.scene.arreter();
            this.scene = null;
            this.dialogue.classList.remove(CLASSE_EN_SCENE);
        }

        attendre(duree) {
            return new Promise((suite) => {
                this.minuteurs.push(setTimeout(suite, duree));
            });
        }

        async derouler() {
            for (const etape of this.donnees.etapes) {
                await this.attendre(DELAI_ETAPE);
                this.raconter(etape);
                if (this.combat) {
                    await this.animerLesCamps(etape);
                }
            }
            this.conclure();
        }

        // The text and the bars of a step: a battle shows its last step only, another report keeps them all.
        raconter(etape) {
            if (this.combat) {
                const lignes = [etape.phase].concat(etape.notes || []);
                this.journal.replaceChildren(...lignes.map((ligne) => creer('li', 'rapport__phase', ligne)));
            } else {
                this.journal.append(creer('li', '', etape.texte));
            }
            Object.keys(etape.valeurs).forEach((cle) => {
                this.barres[cle].montrer(etape.valeurs[cle]);
            });
            this.etapesMontrees++;
        }

        animerLesCamps(etape) {
            const animations = [];
            Object.keys(etape.etat).forEach((camp) => {
                this.accueillir(camp, etape.etat[camp]);
                const pertesVues = this.camps[camp].pertesVues;
                Object.keys(this.camps[camp].groupes).forEach((type) => {
                    const pertes = etape.pertes[camp][type];
                    const detruits = pertes - (pertesVues[type] || 0);
                    pertesVues[type] = pertes;
                    animations.push(this.animerLeGroupe(camp, type, etape.etat[camp][type], detruits));
                });
            });
            return Promise.all(animations);
        }

        async animerLeGroupe(camp, type, etat, detruits) {
            const groupe = this.camps[camp].groupes[type];
            for (let destruction = 0; destruction < detruits; destruction++) {
                groupe.viderLaVie();
                await this.attendre(DUREE_DESTRUCTION);
                groupe.compter(groupe.nombre - 1);
                this.pertesEnDirect.ajouter(camp, type, 1);
                if (groupe.nombre > 0) {
                    groupe.remplirLaVieDUnCoup();
                }
            }
            this.montrerLeGroupe(camp, type, etat);
        }

        // Ends the story at once: the steps left are told without their animation, then the outcome is shown.
        conclure() {
            if (this.termine) {
                return;
            }
            this.termine = true;
            this.quitterLaScene();
            this.minuteurs.forEach(clearTimeout);
            this.donnees.etapes.slice(this.etapesMontrees).forEach((etape) => this.raconter(etape));
            if (this.combat) {
                this.conclureLeCombat();
            } else {
                this.bilan.textContent = this.donnees.bilan;
                this.bilan.hidden = false;
            }
            this.montrerLeVainqueur();
            this.boutonPasser.hidden = true;
            this.boutonFermer.hidden = false;
            this.boutonFermer.focus();
        }

        conclureLeCombat() {
            const derniereEtape = this.donnees.etapes[this.donnees.etapes.length - 1];
            this.montrerLesCamps(derniereEtape.etat);
            this.journal.hidden = true;
            if (this.pertesEnDirect) {
                this.pertesEnDirect.noeud.remove();
            }
            const pertes = new Pertes(this.combat);
            pertes.ajouterLesTotaux(this.donnees.pertes);
            this.bilan.before(pertes.noeud);
            if (this.donnees.scene) {
                this.donnees.chutes.forEach((cle) => this.barres[cle].tomber());
            }
            const issues = this.combat.issue || {};
            Object.keys(issues).forEach((camp) => {
                const issue = issues[camp];
                this.camps[camp].nom.append(creer('span', 'combat__issue combat__issue--' + issue, ISSUES[issue]));
                if (issue === ISSUE_VICTOIRE && this.combat.epaves > 0) {
                    pertes.montrerLesEpaves(camp);
                }
            });
        }

        montrerLeVainqueur() {
            const camp = this.dialogue.querySelector('.rapport__camp');
            if (camp) {
                camp.hidden = false;
            }
            const illustration = this.donnees.illustration_finale;
            if (illustration) {
                this.dialogue.querySelector(SELECTEUR_ILLUSTRATION).style.backgroundImage = 'url(' + illustration + ')';
            }
        }
    }

    // A notice: the browser itself holds the window and closes it.
    class Information {
        constructor(dialogue, apresFermeture) {
            this.dialogue = dialogue;
            this.ouverte = false;
            dialogue.addEventListener('close', () => {
                if (this.ouverte) {
                    apresFermeture();
                }
            });
        }

        ouvrir() {
            this.ouverte = true;
            this.dialogue.showModal();
        }

        cacher() {
            this.ouverte = false;
            this.dialogue.close();
        }
    }

    // The shutters close, the reports are shown one at a time, and the glass opens again after the last one.
    class Projecteur {
        constructor(dialogues) {
            this.dialogues = dialogues;
            this.lus = dialogues.map(() => false);
            this.vues = dialogues.map((dialogue, rang) => {
                const Vue = dialogue.matches(SELECTEUR_INFORMATION) ? Information : Rapport;
                return new Vue(dialogue, () => this.lire(rang));
            });
            this.courant = null;
            dialogues.forEach((dialogue, rang) => {
                this.brancher(dialogue.querySelector('.hologramme__precedent'), rang - 1);
                this.brancher(dialogue.querySelector('.hologramme__suivant'), rang + 1);
            });
        }

        brancher(bouton, rang) {
            if (bouton !== null) {
                bouton.addEventListener('click', () => this.montrer(rang));
            }
        }

        montrer(rang) {
            if (this.courant !== null) {
                this.vues[this.courant].cacher();
                this.dialogues[rang].classList.add(CLASSE_SUITE);
            }
            this.courant = rang;
            document.body.classList.add(CLASSE_PROJECTION_OUVERTE);
            this.vues[rang].ouvrir();
        }

        lire(rang) {
            this.lus[rang] = true;
            const suivant = this.lus.indexOf(false);
            if (suivant !== -1) {
                this.montrer(suivant);
                return;
            }
            this.eteindre();
        }

        eteindre() {
            this.vues[this.courant].cacher();
            document.body.classList.remove(CLASSE_PROJECTION_OUVERTE);
        }
    }

    let projecteur = null;

    // A refreshed page brings its own reports: those of the page it replaces are gone.
    function lancer() {
        if (projecteur !== null) {
            projecteur.eteindre();
            projecteur = null;
        }
        const dialogues = Array.from(document.querySelectorAll(SELECTEUR_VUES));
        if (dialogues.length > 0) {
            projecteur = new Projecteur(dialogues);
            projecteur.montrer(0);
        }
    }

    document.addEventListener('page-rafraichie', lancer);
    lancer();
})();
