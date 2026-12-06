(function () {
    'use strict';

    const DELAI_ETAPE = 1400;
    const POURCENT = 100;
    const VIE_FAIBLE_POURCENT = 34;
    const GROUPE_MINIMUM = 2;
    const TOUCHE_ECHAP = 'Escape';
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
        const remplissage = creer('span', 'vie__remplissage');
        const compteur = creer('span', 'combat__compteur');
        vie.appendChild(remplissage);
        groupe.appendChild(vie);
        groupe.appendChild(depuisHtml(visuel));
        groupe.appendChild(compteur);
        return {noeud: groupe, vie: vie, remplissage: remplissage, compteur: compteur};
    }

    function majGroupe(groupe, etat) {
        const part = (etat.vie / etat.maximum) * POURCENT;
        groupe.remplissage.style.width = part + '%';
        groupe.vie.classList.toggle('vie--faible', part < VIE_FAIBLE_POURCENT);
        groupe.compteur.textContent = etat.nombre;
        groupe.compteur.hidden = etat.nombre < GROUPE_MINIMUM;
    }

    function construireCombat(combat, conteneurBarres) {
        const vue = creer('div', 'combat');
        conteneurBarres.before(vue);
        const groupes = {};
        const camps = Object.keys(combat.camps);
        const ordre = [combat.gauche].concat(camps.filter((camp) => camp !== combat.gauche));
        ordre.forEach((camp, position) => {
            if (position > 0) {
                vue.appendChild(creer('div', 'combat__separation'));
            }
            const colonne = creer('div', position === 0 ? 'combat__camp' : 'combat__camp combat__camp--droite');
            colonne.appendChild(creer('p', 'combat__nom', combat.camps[camp].nom));
            const vaisseaux = creer('div', 'combat__vaisseaux');
            groupes[camp] = {};
            Object.keys(combat.initial[camp]).forEach((type) => {
                const groupe = creerGroupe(combat.camps[camp].visuels[type]);
                majGroupe(groupe, combat.initial[camp][type]);
                vaisseaux.appendChild(groupe.noeud);
                groupes[camp][type] = groupe;
            });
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
        return groupes;
    }

    function jouer(indice) {
        if (indice >= dialogues.length) {
            document.body.classList.remove('md3-dialog-ouvert');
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
        const groupes = rapport.combat ? construireCombat(rapport.combat, conteneurBarres) : {};

        function majCamp(camp, etat) {
            Object.keys(groupes[camp]).forEach((type) => {
                if (etat[type] === undefined) {
                    groupes[camp][type].noeud.remove();
                    delete groupes[camp][type];
                    return;
                }
                majGroupe(groupes[camp][type], etat[type]);
            });
        }

        function montrerPertes() {
            const liste = creer('ul', 'rapport__pertes');
            Object.keys(rapport.combat.camps).forEach((camp) => {
                const ligne = creer('li', '', rapport.combat.camps[camp].nom + ' perd : ');
                let total = 0;
                Object.keys(rapport.pertes[camp]).forEach((type) => {
                    const nombre = rapport.pertes[camp][type];
                    if (nombre === 0) {
                        return;
                    }
                    total += nombre;
                    const perte = creer('span', 'rapport__perte');
                    perte.appendChild(depuisHtml(rapport.combat.camps[camp].visuels[type]));
                    perte.appendChild(document.createTextNode(nombre + ' × ' + rapport.combat.noms[type]));
                    ligne.appendChild(perte);
                });
                if (total === 0) {
                    ligne.appendChild(document.createTextNode('aucun vaisseau'));
                }
                liste.appendChild(ligne);
            });
            bilan.before(liste);
        }

        function appliquer(cle, valeur) {
            const barre = barres[cle];
            const part = barre.maximum === 0 ? 0 : (valeur / barre.maximum) * POURCENT;
            barre.remplissage.style.width = part + '%';
            barre.valeur.textContent = valeur + ' / ' + barre.maximum;
        }

        function montrerEtape(etape) {
            journal.appendChild(creer('li', '', etape.texte));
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
            while (journal.children.length < rapport.etapes.length) {
                montrerEtape(rapport.etapes[journal.children.length]);
            }
            if (rapport.combat) {
                montrerPertes();
            }
            bilan.textContent = rapport.bilan;
            bilan.hidden = false;
            const camp = dialogue.querySelector('.rapport__camp');
            if (camp) {
                camp.hidden = false;
            }
            if (rapport.illustration_finale) {
                dialogue.querySelector('.bandeau').style.backgroundImage = 'url(' + rapport.illustration_finale + ')';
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
            rapport.etapes.forEach((etape, position) => {
                minuteurs.push(setTimeout(() => montrerEtape(etape), DELAI_ETAPE * (position + 1)));
            });
            minuteurs.push(setTimeout(conclure, DELAI_ETAPE * (rapport.etapes.length + 1)));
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
