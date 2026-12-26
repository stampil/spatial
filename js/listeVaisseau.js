(function () {
    'use strict';

    const ISSUE_PERDU = 'perdu';
    // The outcome is drawn at launch: a find tells mostly leads, nothing mostly emptiness, a loss mostly damage.
    const PARTS = {
        trouve: {piste: 0.6, avarie: 0.1},
        rien: {piste: 0.15, avarie: 0.1},
        perdu: {piste: 0.1, avarie: 0.6},
    };
    const INSTRUMENTS = [
        'Le radar longue portée', 'Le spectromètre', 'L\'antenne principale', 'L\'ordinateur de bord',
        'Le télescope de bord', 'Le capteur gravimétrique', 'La sonde larguée', 'Le pilote',
        'Le magnétomètre', 'L\'officier des transmissions',
    ];
    const PISTES = [
        'repère une signature stellaire', 'capte une balise automatique', 'mesure une anomalie gravitationnelle',
        'aperçoit la lueur d\'une étoile jaune', 'relève un champ magnétique planétaire',
        'suit une traînée de gaz chaud', 'capte une émission radio régulière',
        'repère l\'ombre d\'une planète devant son étoile', 'localise une ceinture de débris',
        'détecte de la vapeur d\'eau', 'repère une orbite stable', 'capte l\'écho d\'un monde rocheux',
    ];
    const VIDES = [
        'ne relève que du bruit', 'prend un nuage de poussière pour une planète', 'suit un écho qui s\'évanouit',
        'ne trouve qu\'un astéroïde solitaire', 'ne capte rien', 'perd la trace d\'une balise fantôme',
        'ne mesure que du vide', 'ne voit qu\'une étoile morte', 'tombe sur une épave sans intérêt',
        'confond un reflet avec une lune',
    ];
    const LIEUX = [
        'au-delà de la nébuleuse', 'dans un secteur jamais cartographié', 'aux confins du bras galactique',
        'près d\'une naine brune', 'au bord d\'un champ d\'astéroïdes', 'dans le sillage d\'une comète',
        'derrière un nuage de gaz', 'loin de toute route connue', 'au milieu d\'un vide silencieux',
        'près d\'un ancien champ de bataille', 'dans la lumière d\'une géante rouge', 'sous une pluie de micrométéorites',
    ];
    const AVARIES = [
        'Une tempête ionique secoue la coque.', 'Le moteur principal tousse.', 'Le signal de la base faiblit.',
        'Un micrométéorite raye le hublot avant.', 'Le bouclier avant clignote.', 'La liaison grésille puis revient.',
        'Un réservoir perd de la pression.', 'Le gyroscope s\'emballe un instant.', 'Une alarme retentit dans la soute.',
        'Les panneaux solaires givrent.', 'Le système de survie passe en mode réduit.', 'La coque craque sous la pression.',
    ];
    const auHasard = window.Recit.auHasard;

    function phrase(issue) {
        const parts = PARTS[issue];
        const tirage = Math.random();
        if (tirage < parts.avarie) {
            return {texte: auHasard(AVARIES), revers: true};
        }
        const constats = tirage < parts.avarie + parts.piste ? PISTES : VIDES;
        return {texte: auHasard(INSTRUMENTS) + ' ' + auHasard(constats) + ' ' + auHasard(LIEUX) + '.', revers: false};
    }

    window.Recit.demarrer(
        '[data-recit-exploration]',
        (recit) => phrase(recit.dataset.recitExploration),
        (recit) => recit.dataset.recitExploration !== ISSUE_PERDU
    );
})();

// The orders already given have nothing to send. Until the first ones are given, the button stays lit.
(function () {
    'use strict';

    const SELECTEUR_ORDRES = '#ordres form';
    const SELECTEUR_CHOIX = '.bataille';
    const LIBELLE_A_DONNER = 'Donner ces ordres';
    const LIBELLE_DONNES = 'Ordres donnés';
    const choisis = new Map();

    function majBouton() {
        const formulaire = document.querySelector(SELECTEUR_ORDRES);
        if (!formulaire) {
            return;
        }
        const touches = Array.from(formulaire.querySelectorAll('[type="radio"]'));
        const modifies = touches.some((touche) => touche.checked !== touche.defaultChecked);
        const dejaDonnes = formulaire.hasAttribute('data-donnes') && !modifies;
        const bouton = formulaire.querySelector('[type="submit"]');
        bouton.disabled = dejaDonnes;
        bouton.textContent = dejaDonnes ? LIBELLE_DONNES : LIBELLE_A_DONNER;
    }

    // A refresh brings back the choices of the server: those of the player are put back over them, unless his opponent has left.
    function remettreLesChoix() {
        choisis.forEach((valeur, champ) => {
            const touche = document.querySelector(SELECTEUR_CHOIX + ' [name="' + champ + '"][value="' + valeur + '"]');
            if (touche !== null) {
                touche.checked = true;
            }
        });
        majBouton();
    }

    document.addEventListener('change', (evenement) => {
        if (evenement.target.closest(SELECTEUR_CHOIX)) {
            choisis.set(evenement.target.name, evenement.target.value);
            majBouton();
        }
    });
    document.addEventListener('page-rafraichie', remettreLesChoix);
    majBouton();
})();
