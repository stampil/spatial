(function () {
    'use strict';

    const DELAI_ETAPE = 1400;
    // Each destroyed ship drains its bar, then leaves the count and joins the losses.
    const DUREE_DESTRUCTION = 600;
    const CLASSE_SANS_TRANSITION = 'vie__remplissage--immediat';
    const VIE_PLEINE = 100;
    const POURCENT = 100;
    const GROUPE_MINIMUM = 2;
    const ESPACE_INSECABLE = '\u00A0';
    const ISSUES = {victoire: 'Victoire', defaite: 'Défaite', retraite: 'Retraite'};
    const TOUCHE_ECHAP = 'Escape';
    const CLASSE_PERDU = 'combat__groupe--perdu';
    const TITRE_PERTES = 'Pertes';
    let dialogues = [];
    const mouvementReduit = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function creer(nom, classe, texte) {
        const noeud = document.createElement(nom);
        noeud.className = classe || '';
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

    function creerGroupe(visuel) {
        const groupe = creer('span', 'visuel-vaisseau combat__groupe');
        const vie = creer('span', 'vie');
        const bouclier = creer('span', 'vie vie--bouclier');
        const remplissageBouclier = creer('span', 'vie__remplissage');
        bouclier.appendChild(remplissageBouclier);
        const remplissage = creer('span', 'vie__remplissage');
        const compteur = creer('span', 'combat__compteur');
        vie.appendChild(remplissage);
        groupe.appendChild(bouclier);
        groupe.appendChild(vie);
        groupe.appendChild(depuisHtml(visuel));
        groupe.appendChild(compteur);
        return {noeud: groupe, vie: vie, bouclier: bouclier, remplissageBouclier: remplissageBouclier, remplissage: remplissage, compteur: compteur};
    }

    function compter(groupe, nombre) {
        groupe.compteur.textContent = nombre;
        groupe.compteur.hidden = nombre < GROUPE_MINIMUM;
    }

    function majGroupe(groupe, etat) {
        const part = (etat.vie / etat.maximum) * POURCENT;
        groupe.remplissage.style.width = part + '%';
        // Ground troops carry no shield at all.
        const bouclierMaximum = etat.bouclierMaximum || 0;
        groupe.bouclier.hidden = bouclierMaximum === 0;
        if (bouclierMaximum > 0) {
            groupe.remplissageBouclier.style.width = (etat.bouclier / bouclierMaximum) * POURCENT + '%';
        }
        compter(groupe, etat.nombre);
    }

    function remplirSansTransition(groupe) {
        groupe.remplissage.classList.add(CLASSE_SANS_TRANSITION);
        groupe.remplissage.style.width = VIE_PLEINE + '%';
        // Reading the layout applies the full bar now, before the transition is switched back on.
        groupe.remplissage.getBoundingClientRect();
        groupe.remplissage.classList.remove(CLASSE_SANS_TRANSITION);
    }

    function construireHeros(heros) {
        const liste = creer('div', 'combat__heros');
        heros.forEach((meneur) => {
            const noeud = creer('span', 'combat__meneur');
            noeud.appendChild(depuisHtml(meneur.visuel));
            noeud.appendChild(creer('span', '', meneur.nom));
            liste.appendChild(noeud);
        });
        liste.hidden = heros.length === 0;
        return liste;
    }

    function construireCombat(combat, conteneurBarres) {
        const vue = creer('div', 'combat');
        conteneurBarres.before(vue);
        const groupes = {};
        const noms = {};
        const rangees = {};
        const camps = Object.keys(combat.camps);
        const ordre = [combat.gauche].concat(camps.filter((camp) => camp !== combat.gauche));
        ordre.forEach((camp, position) => {
            if (position > 0) {
                vue.appendChild(creer('div', 'combat__separation'));
            }
            const colonne = creer('div', position === 0 ? 'combat__camp' : 'combat__camp combat__camp--droite');
            noms[camp] = creer('p', 'combat__nom', combat.camps[camp].nom);
            colonne.appendChild(noms[camp]);
            colonne.appendChild(construireHeros(combat.camps[camp].heros));
            const vaisseaux = creer('div', 'combat__vaisseaux');
            groupes[camp] = {};
            Object.keys(combat.initial[camp]).forEach((type) => {
                const groupe = creerGroupe(combat.camps[camp].visuels[type]);
                majGroupe(groupe, combat.initial[camp][type]);
                vaisseaux.appendChild(groupe.noeud);
                groupes[camp][type] = groupe;
            });
            rangees[camp] = vaisseaux;
            colonne.appendChild(vaisseaux);
            vue.appendChild(colonne);
        });
        if (ordre.length === 1) {
            vue.appendChild(creer('div', 'combat__separation'));
            const defense = creer('div', 'combat__camp combat__camp--droite');
            defense.appendChild(conteneurBarres);
            vue.appendChild(defense);
        } else {
            conteneurBarres.remove();
        }
        return {groupes: groupes, noms: noms, rangees: rangees};
    }

    function jouer(indice) {
        if (indice >= dialogues.length) {
            document.body.classList.remove('md3-dialog-ouvert');
            document.dispatchEvent(new Event('rapports-termines'));
            return;
        }
        const dialogue = dialogues[indice];
        const rapport = JSON.parse(dialogue.querySelector('.rapport__donnees').textContent);
        const conteneurBarres = dialogue.querySelector('.rapport__barres');
        const journal = dialogue.querySelector('.rapport__journal');
        const bilan = dialogue.querySelector('.rapport__bilan');
        const passer = dialogue.querySelector('.rapport__passer');
        const resoudre = dialogue.querySelector('.rapport__resoudre');
        const fermer = dialogue.querySelector('.rapport__fermer');
        const barres = {};
        const minuteurs = [];
        let termine = false;
        let demarre = false;
        let montrees = 0;
        let pertesVivantes = null;

        rapport.barres.forEach((barre) => {
            const remplissage = creer('div', 'rapport__remplissage rapport__remplissage--' + barre.cle);
            const valeur = creer('span', 'rapport__valeur');
            const ligne = creer('div', 'rapport__barre');
            const piste = creer('div', 'rapport__piste');
            piste.appendChild(remplissage);
            ligne.appendChild(creer('span', 'rapport__nom', barre.nom));
            ligne.appendChild(piste);
            ligne.appendChild(valeur);
            conteneurBarres.appendChild(ligne);
            barres[barre.cle] = {maximum: barre.maximum, remplissage: remplissage, valeur: valeur};
            appliquer(barre.cle, barre.maximum);
        });
        const vueCombat = rapport.combat ? construireCombat(rapport.combat, conteneurBarres) : {groupes: {}, noms: {}, rangees: {}};
        const groupes = vueCombat.groupes;
        const pertesVues = {};
        Object.keys(groupes).forEach((camp) => {
            pertesVues[camp] = {};
            Object.keys(groupes[camp]).forEach((type) => {
                pertesVues[camp][type] = 0;
            });
        });

        // Ships can join a battle under way, like the fighters a station launches.
        function accueillir(camp, etat) {
            Object.keys(etat).forEach((type) => {
                if (groupes[camp][type]) {
                    return;
                }
                const groupe = creerGroupe(rapport.combat.camps[camp].visuels[type]);
                vueCombat.rangees[camp].appendChild(groupe.noeud);
                groupes[camp][type] = groupe;
                if (pertesVues[camp][type] === undefined) {
                    pertesVues[camp][type] = 0;
                }
                majGroupe(groupe, etat[type]);
            });
        }

        function majCamp(camp, etat) {
            accueillir(camp, etat);
            Object.keys(groupes[camp]).forEach((type) => {
                if (etat[type] === undefined) {
                    groupes[camp][type].noeud.remove();
                    delete groupes[camp][type];
                    return;
                }
                majGroupe(groupes[camp][type], etat[type]);
            });
        }

        function montrerIssues() {
            if (!rapport.combat.issue) {
                return;
            }
            Object.keys(rapport.combat.issue).forEach((camp) => {
                const issue = rapport.combat.issue[camp];
                vueCombat.noms[camp].appendChild(creer('span', 'combat__issue combat__issue--' + issue, ISSUES[issue]));
            });
        }

        function colonnePertes(camp, droite) {
            const colonne = creer('div', droite ? 'combat__camp combat__camp--droite' : 'combat__camp');
            colonne.appendChild(creer('p', 'combat__nom', rapport.combat.camps[camp].nom));
            const issue = rapport.combat.issue ? rapport.combat.issue[camp] : undefined;
            const vaisseaux = creer('div', 'combat__vaisseaux');
            Object.keys(rapport.pertes[camp]).forEach((type) => {
                const nombre = rapport.pertes[camp][type];
                if (nombre === 0) {
                    return;
                }
                const perte = creer('span', 'visuel-vaisseau combat__groupe ' + CLASSE_PERDU);
                perte.appendChild(depuisHtml(rapport.combat.camps[camp].visuels[type]));
                perte.appendChild(creer('span', 'combat__compteur', String(nombre)));
                vaisseaux.appendChild(perte);
            });
            if (vaisseaux.children.length === 0) {
                vaisseaux.appendChild(creer('span', 'combat__aucune', 'Aucune perte'));
            }
            colonne.appendChild(vaisseaux);
            if (issue === 'victoire' && rapport.combat.epaves > 0) {
                colonne.appendChild(creer('span', 'combat__epaves', '+' + rapport.combat.epaves + ESPACE_INSECABLE + 'cr'));
            }
            return colonne;
        }

        function montrerPertes() {
            const bloc = creer('div', 'rapport__pertes');
            bloc.appendChild(creer('h3', 'rapport__pertes-titre', TITRE_PERTES));
            const grille = creer('div', 'combat');
            const camps = Object.keys(rapport.combat.camps);
            const ordre = [rapport.combat.gauche].concat(camps.filter((camp) => camp !== rapport.combat.gauche));
            ordre.forEach((camp, position) => {
                if (position > 0) {
                    grille.appendChild(creer('div', 'combat__separation'));
                }
                grille.appendChild(colonnePertes(camp, position > 0));
            });
            bloc.appendChild(grille);
            bilan.before(bloc);
        }

        function construirePertesVivantes() {
            const bloc = creer('div', 'rapport__pertes');
            bloc.appendChild(creer('h3', 'rapport__pertes-titre', TITRE_PERTES));
            const grille = creer('div', 'combat');
            const colonnes = {};
            const camps = Object.keys(rapport.combat.camps);
            const ordre = [rapport.combat.gauche].concat(camps.filter((camp) => camp !== rapport.combat.gauche));
            ordre.forEach((camp, position) => {
                if (position > 0) {
                    grille.appendChild(creer('div', 'combat__separation'));
                }
                const colonne = creer('div', position > 0 ? 'combat__camp combat__camp--droite' : 'combat__camp');
                colonne.appendChild(creer('p', 'combat__nom', rapport.combat.camps[camp].nom));
                const vaisseaux = creer('div', 'combat__vaisseaux');
                const aucune = creer('span', 'combat__aucune', 'Aucune perte');
                vaisseaux.appendChild(aucune);
                colonne.appendChild(vaisseaux);
                grille.appendChild(colonne);
                colonnes[camp] = {vaisseaux: vaisseaux, aucune: aucune, types: {}};
            });
            bloc.appendChild(grille);
            bilan.before(bloc);
            return {bloc: bloc, colonnes: colonnes};
        }

        function ajouterPerte(camp, type) {
            const colonne = pertesVivantes.colonnes[camp];
            colonne.aucune.remove();
            if (!colonne.types[type]) {
                const perte = creer('span', 'visuel-vaisseau combat__groupe ' + CLASSE_PERDU);
                perte.appendChild(depuisHtml(rapport.combat.camps[camp].visuels[type]));
                const compteur = creer('span', 'combat__compteur');
                perte.appendChild(compteur);
                colonne.vaisseaux.appendChild(perte);
                colonne.types[type] = {compteur: compteur, nombre: 0};
            }
            colonne.types[type].nombre++;
            colonne.types[type].compteur.textContent = colonne.types[type].nombre;
        }

        function attendre(duree) {
            return new Promise((suite) => {
                minuteurs.push(setTimeout(suite, duree));
            });
        }

        async function animerGroupe(camp, type, etat, detruits) {
            const groupe = groupes[camp][type];
            let restants = Number(groupe.compteur.textContent);
            for (let destruction = 0; destruction < detruits; destruction++) {
                groupe.remplissage.style.width = '0%';
                await attendre(DUREE_DESTRUCTION);
                restants--;
                compter(groupe, restants);
                ajouterPerte(camp, type);
                if (restants > 0) {
                    remplirSansTransition(groupe);
                }
            }
            if (etat === undefined) {
                groupe.noeud.remove();
                delete groupes[camp][type];
                return;
            }
            majGroupe(groupe, etat);
        }

        function animerEtape(etape) {
            journal.replaceChildren(...lignesDEtape(etape));
            montrees++;
            Object.keys(etape.valeurs).forEach((cle) => {
                appliquer(cle, etape.valeurs[cle]);
            });
            const animations = [];
            Object.keys(etape.etat).forEach((camp) => {
                accueillir(camp, etape.etat[camp]);
                Object.keys(groupes[camp]).forEach((type) => {
                    const detruits = etape.pertes[camp][type] - pertesVues[camp][type];
                    pertesVues[camp][type] = etape.pertes[camp][type];
                    animations.push(animerGroupe(camp, type, etape.etat[camp][type], detruits));
                });
            });
            return Promise.all(animations);
        }

        async function derouler() {
            for (const etape of rapport.etapes) {
                await attendre(DELAI_ETAPE);
                if (rapport.combat) {
                    await animerEtape(etape);
                } else {
                    montrerEtape(etape);
                }
            }
            conclure();
        }

        function lignesDEtape(etape) {
            const lignes = [creer('li', 'rapport__phase', etape.phase)];
            (etape.notes || []).forEach((note) => {
                lignes.push(creer('li', 'rapport__phase', note));
            });
            return lignes;
        }

        function appliquer(cle, valeur) {
            const barre = barres[cle];
            const part = barre.maximum === 0 ? 0 : (valeur / barre.maximum) * POURCENT;
            barre.remplissage.style.width = part + '%';
            barre.valeur.textContent = valeur + ESPACE_INSECABLE + '/' + ESPACE_INSECABLE + barre.maximum;
        }

        function montrerEtape(etape) {
            if (rapport.combat) {
                journal.replaceChildren(...lignesDEtape(etape));
            } else {
                journal.appendChild(creer('li', '', etape.texte));
            }
            montrees++;
            Object.keys(etape.valeurs).forEach((cle) => {
                appliquer(cle, etape.valeurs[cle]);
            });
            if (etape.etat) {
                Object.keys(etape.etat).forEach((camp) => {
                    majCamp(camp, etape.etat[camp]);
                });
            }
        }

        function conclure() {
            if (termine) {
                return;
            }
            termine = true;
            minuteurs.forEach(clearTimeout);
            while (montrees < rapport.etapes.length) {
                montrerEtape(rapport.etapes[montrees]);
            }
            if (rapport.combat) {
                const derniere = rapport.etapes[rapport.etapes.length - 1];
                Object.keys(derniere.etat).forEach((camp) => {
                    majCamp(camp, derniere.etat[camp]);
                });
                if (pertesVivantes) {
                    pertesVivantes.bloc.remove();
                }
                journal.hidden = true;
                montrerIssues();
                montrerPertes();
            } else {
                bilan.textContent = rapport.bilan;
                bilan.hidden = false;
            }
            const camp = dialogue.querySelector('.rapport__camp');
            if (camp) {
                camp.hidden = false;
            }
            if (rapport.illustration_finale) {
                dialogue.querySelector('.datapad__ecran, .bandeau').style.backgroundImage = 'url(' + rapport.illustration_finale + ')';
            }
            passer.hidden = true;
            fermer.hidden = false;
            fermer.focus();
        }

        function fermerDialogue() {
            dialogue.hidden = true;
            document.removeEventListener('keydown', surTouche);
            jouer(indice + 1);
        }

        function demarrer() {
            if (demarre) {
                return;
            }
            demarre = true;
            resoudre.hidden = true;
            passer.hidden = false;
            passer.focus();
            if (mouvementReduit) {
                conclure();
                return;
            }
            if (rapport.combat) {
                pertesVivantes = construirePertesVivantes();
            }
            derouler();
        }

        function surTouche(evenement) {
            if (evenement.key === TOUCHE_ECHAP) {
                if (!demarre) {
                    demarrer();
                } else if (termine) {
                    fermerDialogue();
                } else {
                    conclure();
                }
            }
        }

        resoudre.addEventListener('click', demarrer);
        passer.addEventListener('click', conclure);
        fermer.addEventListener('click', fermerDialogue);
        document.addEventListener('keydown', surTouche);
        dialogue.hidden = false;
        document.body.classList.add('md3-dialog-ouvert');
        resoudre.focus();
    }

    function lancer() {
        dialogues = Array.from(document.querySelectorAll('.md3-dialog'));
        if (dialogues.length > 0) {
            jouer(0);
        }
    }

    document.addEventListener('page-rafraichie', lancer);
    lancer();
})();
