// What a battle and a bombardment draw behind the glass: the units in their places, their shots and the hits.
window.Scene = (function () {
    'use strict';

    const Sons = window.Sons;
    const DUREE_ENTRE_TRAITS = 60;
    const TRAITS_PAR_TIR = 3;
    const ECART_DES_TRAITS = 5;
    const LIGNES_DANS_L_ESPACE = 4;
    const LIGNES_AU_SOL = 3;
    const LIGNES_EN_HAUTEUR = 5;
    const ECART_DES_NOMBRES = 42;
    const TAILLE_MINIMUM = 0.45;
    const PART_CRITIQUE = 0.35;
    const PERCENT = 100;
    const DEGRES_PAR_RADIAN = 180 / Math.PI;
    const EFFET_BOUCLIER = 'bouclier';
    const EFFET_DESTRUCTION = 'destruction';
    const EFFET_DESTRUCTION_AU_SOL = 'destruction-sol';
    const EFFET_SOIN = 'soin';

    function angle(depart, arrivee) {
        return Math.atan2(arrivee.y - depart.y, arrivee.x - depart.x) * DEGRES_PAR_RADIAN;
    }

    class Scene {
        static DUREE_VOL = 380;
        static EFFET_COQUE = 'coque';

        static creer(nom, classe, texte) {
            const element = document.createElement(nom);
            element.className = classe;
            if (texte !== undefined) {
                element.textContent = texte;
            }
            return element;
        }

        static part(valeur, maximum) {
            return maximum === 0 ? 0 : Math.max(0, valeur) * PERCENT / maximum;
        }

        // The units stand in the first element, their shots fly in the second one, laid over it.
        constructor(plateau, calque, auSol) {
            this.plateau = plateau;
            this.calque = calque;
            this.auSol = auSol;
            this.effetDeDestruction = auSol ? EFFET_DESTRUCTION_AU_SOL : EFFET_DESTRUCTION;
            this.lignesEnLargeur = auSol ? LIGNES_AU_SOL : LIGNES_DANS_L_ESPACE;
            this.unites = new Map();
            this.monCote = null;
            Sons.preparer();
        }

        // ---- The units

        creerUnite(combattant) {
            const element = Scene.creer('button', 'unite');
            element.type = 'button';
            element.disabled = true;
            element.classList.add(combattant.cote === this.monCote ? 'unite--moi' : 'unite--adverse');
            const corps = Scene.creer('span', 'unite__corps');
            corps.innerHTML = combattant.visuel;
            corps.append(Scene.creer('span', 'fumee'));
            const etiquette = Scene.creer('span', 'unite__etiquette');
            const nom = Scene.creer('span', 'unite__nom');
            const bouclier = Scene.creer('span', 'unite__jauge unite__jauge--bouclier');
            const coque = Scene.creer('span', 'unite__jauge unite__jauge--coque');
            bouclier.append(Scene.creer('span', 'unite__niveau'));
            coque.append(Scene.creer('span', 'unite__niveau'));
            bouclier.hidden = combattant.bouclierMax === 0;
            etiquette.append(nom, bouclier, coque);
            element.append(corps, etiquette);
            this.plateau.append(element);
            const unite = {element: element, corps: corps, donnees: combattant};
            this.unites.set(combattant.id, unite);
            this.afficherUnite(unite);
            return unite;
        }

        afficherUnite(unite) {
            const donnees = unite.donnees;
            const nom = donnees.nombre > 1 ? donnees.nom + ' ×' + donnees.nombre : donnees.nom;
            unite.element.setAttribute('aria-label', nom);
            unite.element.querySelector('.unite__nom').textContent = nom;
            unite.element.querySelector('.unite__jauge--bouclier .unite__niveau').style.width = Scene.part(donnees.bouclier, donnees.bouclierMax) + '%';
            unite.element.querySelector('.unite__jauge--coque .unite__niveau').style.width = Scene.part(donnees.vie, donnees.vieMax) + '%';
            unite.element.classList.toggle('unite--abimee', donnees.present && donnees.vie < donnees.vieMax * PART_CRITIQUE);
            unite.element.classList.toggle('unite--garde', donnees.garde);
            unite.element.classList.toggle('unite--absente', !donnees.present);
        }

        presentes(cote) {
            return [...this.unites.values()].filter((unite) => unite.donnees.cote === cote && unite.donnees.present);
        }

        grille(nombre) {
            const lignesPossibles = this.plateau.clientHeight > this.plateau.clientWidth ? LIGNES_EN_HAUTEUR : this.lignesEnLargeur;
            const colonnes = Math.max(1, Math.ceil(nombre / lignesPossibles));
            return {colonnes: colonnes, lignes: Math.ceil(nombre / colonnes)};
        }

        // The big ones stand at the back, the small ones in front, in staggered columns.
        placer(camp, grille, proportion) {
            camp.sort((une, autre) => autre.donnees.taille - une.donnees.taille);
            camp.forEach((unite, rang) => {
                const colonne = Math.floor(rang / grille.lignes);
                const ligne = rang % grille.lignes;
                const dansLaColonne = Math.min(grille.lignes, camp.length - colonne * grille.lignes);
                const hauteur = ligne + (grille.lignes - dansLaColonne) / 2;
                const style = unite.element.style;
                style.setProperty('--colonnes', grille.colonnes);
                style.setProperty('--lignes', grille.lignes);
                style.setProperty('--colonne', colonne);
                style.setProperty('--ligne', hauteur);
                style.setProperty('--decalage', ligne % 2);
                style.setProperty('--taille', proportion(unite.donnees.taille));
                style.setProperty('--profondeur', Math.ceil(hauteur) + 1);
            });
        }

        // In space each camp fills its side of the glass.
        placerDansLEspace(camps) {
            camps.forEach((camp) => {
                const plusGrande = Math.log(1 + Math.max(...camp.map((unite) => unite.donnees.taille)));
                this.placer(camp, this.grille(camp.length), (taille) => TAILLE_MINIMUM + (1 - TAILLE_MINIMUM) * Math.log(1 + taille) / plusGrande);
            });
        }

        // On the ground a man is as tall in both camps.
        placerAuSol(camps) {
            const grille = this.grille(Math.max(...camps.map((camp) => camp.length)));
            const plusGrande = Math.max(...camps.flat().map((unite) => unite.donnees.taille));
            camps.forEach((camp) => this.placer(camp, grille, (taille) => taille / plusGrande));
        }

        placerLesCamps() {
            const cotes = new Set([...this.unites.values()].map((unite) => unite.donnees.cote));
            const camps = [...cotes].map((cote) => this.presentes(cote));
            if (this.auSol) {
                this.placerAuSol(camps);
            } else {
                this.placerDansLEspace(camps);
            }
        }

        // ---- The shots and the hits

        milieu(element) {
            const zone = this.calque.getBoundingClientRect();
            const cadre = element.getBoundingClientRect();
            return {
                x: cadre.left - zone.left + cadre.width / 2,
                y: cadre.top - zone.top + cadre.height / 2,
                largeur: cadre.width
            };
        }

        // A unit is as wide as its picture is drawn: a square that fits in its box.
        centre(id) {
            const visuel = this.unites.get(id).corps.querySelector('.visuel');
            const image = visuel.getBoundingClientRect();
            return {...this.milieu(visuel), largeur: Math.min(image.width, image.height)};
        }

        poserEffet(nom, x, y, taille) {
            const effet = Scene.creer('span', 'effet effet--' + nom);
            effet.style.left = x + 'px';
            effet.style.top = y + 'px';
            effet.style.width = taille + 'px';
            effet.style.height = taille + 'px';
            effet.addEventListener('animationend', () => effet.remove());
            this.calque.append(effet);
            return effet;
        }

        // The shield glows on the side the shot came from.
        poserBouclier(lieu, source, taille) {
            const bulle = this.poserEffet(EFFET_BOUCLIER, lieu.x, lieu.y, taille);
            if (source !== null) {
                bulle.style.rotate = angle(lieu, source) + 'deg';
            }
        }

        poserNombre(texte, classe, x, y) {
            const nombre = Scene.creer('span', 'degats ' + classe, texte);
            nombre.style.left = x + 'px';
            nombre.style.top = y + 'px';
            nombre.addEventListener('animationend', () => nombre.remove());
            this.calque.append(nombre);
        }

        tirer(depart, arrivee, adverse, special) {
            const distance = Math.hypot(arrivee.x - depart.x, arrivee.y - depart.y);
            const traits = special ? 1 : TRAITS_PAR_TIR;
            const oriente = 'rotate(' + angle(depart, arrivee) + 'deg) translateX(';
            for (let rang = 0; rang < traits; rang++) {
                const trait = Scene.creer('span', 'trait');
                trait.classList.toggle('trait--adverse', adverse);
                trait.classList.toggle('trait--special', special);
                trait.style.left = depart.x + 'px';
                trait.style.top = depart.y + (rang - (traits - 1) / 2) * ECART_DES_TRAITS + 'px';
                this.calque.append(trait);
                const vol = trait.animate(
                    [{transform: oriente + depart.largeur / 4 + 'px)'}, {transform: oriente + distance + 'px)'}],
                    {duration: Scene.DUREE_VOL, delay: rang * DUREE_ENTRE_TRAITS, fill: 'backwards'}
                );
                vol.addEventListener('finish', () => trait.remove());
            }
        }

        jouerLeSonDuCoup(coup) {
            if (coup.detruit) {
                Sons.jouer(this.auSol ? Sons.EXPLOSION_SOL : Sons.EXPLOSION_ESPACE);
            } else if (coup.bouclier > 0 && coup.bouclierRestant === 0) {
                Sons.jouer(Sons.BOUCLIER_TOMBE);
            } else if (coup.coque > 0) {
                Sons.jouer(Sons.IMPACT_COQUE);
            } else if (coup.bouclier > 0) {
                Sons.jouer(Sons.IMPACT_BOUCLIER);
            } else if (coup.soin > 0) {
                Sons.jouer(Sons.REPARATION);
            }
        }

        // The source is the point the shot came from, or null when nothing was shot.
        montrerLeCoup(coup, source) {
            this.jouerLeSonDuCoup(coup);
            const lieu = this.centre(coup.cible);
            const corps = this.unites.get(coup.cible).corps;
            const haut = lieu.y - lieu.largeur / 5;
            if (coup.bouclier > 0 || coup.rendu > 0) {
                this.poserBouclier(lieu, source, lieu.largeur);
            }
            if (coup.detruit) {
                this.poserEffet(this.effetDeDestruction, lieu.x, lieu.y, lieu.largeur * 1.4);
            } else if (coup.coque > 0) {
                this.poserEffet(Scene.EFFET_COQUE, lieu.x, lieu.y, lieu.largeur * 1.1);
            }
            if (coup.coque > 0) {
                corps.classList.add('unite__corps--touche');
                corps.addEventListener('animationend', () => corps.classList.remove('unite__corps--touche'), {once: true});
            }
            if (coup.soin > 0) {
                this.poserEffet(EFFET_SOIN, lieu.x, lieu.y, lieu.largeur);
            }
            const ecart = coup.coque > 0 && coup.bouclier > 0 ? Math.max(ECART_DES_NOMBRES, lieu.largeur / 7) : 0;
            if (coup.bouclier > 0) {
                this.poserNombre(coup.bouclier, 'degats--bouclier', lieu.x - ecart, haut);
            }
            if (coup.coque > 0) {
                this.poserNombre(coup.coque, coup.critique ? 'degats--critique' : 'degats--coque', lieu.x + ecart, haut);
            }
            if (coup.rendu > 0) {
                this.poserNombre('+' + coup.rendu, 'degats--bouclier', lieu.x, haut);
            }
            if (coup.soin > 0) {
                this.poserNombre('+' + coup.soin, 'degats--soin', lieu.x, haut);
            }
        }

        appliquerLeCoup(coup) {
            const unite = this.unites.get(coup.cible);
            Object.assign(unite.donnees, {
                vie: coup.vie,
                bouclier: coup.bouclierRestant,
                nombre: coup.nombre,
                present: unite.donnees.present && !coup.detruit
            });
            this.afficherUnite(unite);
        }
    }

    return Scene;
})();
