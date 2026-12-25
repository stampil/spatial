// The sounds of the battles, cut by the same button as the music.
window.Sons = (function () {
    'use strict';

    const CLE_MUET = 'musique_muet';
    const MUET = '1';
    const ACTIF = '0';
    const DOSSIER = 'audio/combat/';
    const EXTENSION = '.mp3';
    const VOLUME = 0.6;
    // Milliseconds: a line hit at once makes one sound, not one per target.
    const ECART_DU_MEME_SON = 50;
    const EN_MARCHE = 'running';
    const NOMS = {
        TIR_LASER: 'tir-laser',
        TIR_LOURD: 'tir-lourd',
        MISSILE: 'missile',
        IMPACT_BOUCLIER: 'impact-bouclier',
        IMPACT_COQUE: 'impact-coque',
        BOUCLIER_TOMBE: 'bouclier-tombe',
        EXPLOSION_ESPACE: 'explosion-espace',
        TIR_FUSIL: 'tir-fusil',
        TIR_OBUS: 'tir-obus',
        IMPACT_SOL: 'impact-sol',
        EXPLOSION_SOL: 'explosion-sol',
        BATIMENT_RUINE: 'batiment-ruine',
        REPARATION: 'reparation',
        DEFENSE: 'defense',
        TOUR: 'tour',
        VICTOIRE: 'victoire',
        DEFAITE: 'defaite'
    };
    const memoire = window.Memoire.durable;
    const enregistrements = new Map();
    const derniersJoues = new Map();
    let coupes = memoire.lire(CLE_MUET) === MUET;
    let contexte = null;
    let volume = null;

    function sontCoupes() {
        return coupes;
    }

    function reglerLeVolume() {
        volume.gain.value = coupes ? 0 : VOLUME;
    }

    function couper(voulu) {
        coupes = voulu;
        memoire.ecrire(CLE_MUET, coupes ? MUET : ACTIF);
        if (volume !== null) {
            reglerLeVolume();
        }
    }

    async function charger(nom) {
        const reponse = await fetch(DOSSIER + nom + EXTENSION);
        enregistrements.set(nom, await contexte.decodeAudioData(await reponse.arrayBuffer()));
    }

    // The browser keeps the sound off until the player touches the page.
    function reveiller() {
        contexte.resume();
    }

    function preparer() {
        if (contexte !== null) {
            return;
        }
        contexte = new AudioContext();
        volume = contexte.createGain();
        volume.connect(contexte.destination);
        reglerLeVolume();
        document.addEventListener('pointerdown', reveiller);
        document.addEventListener('keydown', reveiller);
        Object.values(NOMS).forEach(function (nom) {
            // A sound that cannot be loaded stays silent.
            charger(nom).catch(function () {});
        });
    }

    // A sound asked for while the browser keeps them off is lost: played later, it would no longer match the scene.
    function jouer(nom) {
        if (contexte.state !== EN_MARCHE || !enregistrements.has(nom)) {
            return;
        }
        const maintenant = Date.now();
        if (derniersJoues.has(nom) && maintenant - derniersJoues.get(nom) < ECART_DU_MEME_SON) {
            return;
        }
        derniersJoues.set(nom, maintenant);
        const lecteur = contexte.createBufferSource();
        lecteur.buffer = enregistrements.get(nom);
        lecteur.connect(volume);
        lecteur.start();
    }

    return {...NOMS, sontCoupes: sontCoupes, couper: couper, preparer: preparer, jouer: jouer};
})();
