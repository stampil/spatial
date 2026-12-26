// The reports that wait for the player, shown one at a time: the battles in their window, the news on the holo-projector.
(function () {
    'use strict';

    const TOUCHE_ECHAP = 'Escape';
    const SELECTEUR_VUES = '.rapport, .information';
    const SELECTEUR_INFORMATION = '.information';
    const CLASSE_PROJECTION_OUVERTE = 'projection-ouverte';
    const CLASSE_SUITE = 'hologramme--suite';
    const CLASSE_EN_SCENE = 'rapport--en-scene';

    class Rapport {
        constructor(dialogue, apresFermeture) {
            this.dialogue = dialogue;
            this.apresFermeture = apresFermeture;
            this.boutonFermer = dialogue.querySelector('.rapport__fermer');
            this.boutonPasser = dialogue.querySelector('.rapport__passer');
            this.scene = null;
            this.surTouche = this.surTouche.bind(this);
            this.boutonFermer.addEventListener('click', () => this.apresFermeture());
            if (this.boutonPasser !== null) {
                this.boutonPasser.addEventListener('click', () => this.passerLaScene());
            }
        }

        ouvrir() {
            document.addEventListener('keydown', this.surTouche);
            this.dialogue.hidden = false;
            // A bombardment is played behind the glass, once, before its outcome shows.
            if (this.boutonPasser !== null && this.scene === null) {
                this.jouerLaScene();
                return;
            }
            this.boutonFermer.focus();
        }

        cacher() {
            document.removeEventListener('keydown', this.surTouche);
            this.dialogue.hidden = true;
            if (this.scene !== null) {
                this.scene.retirer();
            }
        }

        surTouche(evenement) {
            if (evenement.key !== TOUCHE_ECHAP) {
                return;
            }
            if (this.dialogue.classList.contains(CLASSE_EN_SCENE)) {
                this.passerLaScene();
            } else {
                this.apresFermeture();
            }
        }

        async jouerLaScene() {
            const donnees = JSON.parse(this.dialogue.querySelector('.rapport__scene').textContent);
            this.scene = new window.Bombardement(donnees);
            this.dialogue.classList.add(CLASSE_EN_SCENE);
            this.boutonPasser.focus();
            await this.scene.jouer();
            this.montrerLIssue();
        }

        passerLaScene() {
            this.scene.figer();
            this.montrerLIssue();
        }

        montrerLIssue() {
            this.dialogue.classList.remove(CLASSE_EN_SCENE);
            this.boutonFermer.focus();
        }
    }

    // A notice: the shutters close behind it, the browser itself holds the window and closes it.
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
            document.body.classList.add(CLASSE_PROJECTION_OUVERTE);
            this.dialogue.showModal();
        }

        cacher() {
            this.ouverte = false;
            document.body.classList.remove(CLASSE_PROJECTION_OUVERTE);
            this.dialogue.close();
        }
    }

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
