<?php

class Icone {

    const VUE = 24;
    const TRAIT = 2;
    const DOSSIER_IMAGES = 'icone';

    const CREDITS = 'credits';
    const REVENU = 'revenu';
    const PLANETES = 'planetes';
    const FUSEE = 'fusee';
    const MENU = 'menu';
    const SON = 'son';
    const MUET = 'muet';
    const CARTE = 'carte';
    const PERSOS = 'persos';
    const MISSION = 'mission';
    const USINE_LEGERE = 'usine_legere';
    const USINE_MOYENNE = 'usine_moyenne';
    const USINE_LOURDE = 'usine_lourde';
    const FERME = 'ferme';
    const TECHNOLOGIE = 'technologie';
    const VOLER = 'voler';
    const CAPTURER = 'capturer';
    const ACADEMIE = 'academie';
    const BOUCLIER = 'bouclier';
    const CANON = 'canon';
    const REVOLTE = 'revolte';
    const FORCE = 'force';
    const ENDURANCE = 'endurance';
    const DIPLOMATIE = 'diplomatie';
    const HEROS = 'heros';
    const ASSASSIN = 'assassin';
    const CHASSEUR = 'chasseur';
    const RECONNAISSANCE = 'reconnaissance';
    const TRANSPORT = 'transport';
    const FREGATE = 'fregate';
    const ANTICHAR = 'antichar';
    const COMMANDO = 'commando';
    const VEHICULE_LEGER = 'vehicule_leger';
    const ANTIAERIEN = 'antiaerien';
    const CHAR_LOURD = 'char_lourd';
    const ARTILLERIE = 'artillerie';
    const CASERNE = 'caserne';
    const USINE_VEHICULES = 'usine_vehicules';
    const USINE_CHARS = 'usine_chars';
    const GENERATEUR_ENERGIE = 'generateur_energie';
    const GENERATEUR_BOUCLIER = 'generateur_bouclier';
    const TOUR_LASER = 'tour_laser';
    const TOURELLE_INFANTERIE = 'tourelle_infanterie';
    const TOURELLE_CHAR = 'tourelle_char';
    const TOURELLE_AIR = 'tourelle_air';
    const STATION_SOIN = 'station_soin';
    const ATELIER = 'atelier';
    const CAPTEUR = 'capteur';
    const ROUTE_COMMERCIALE = 'route_commerciale';
    const CORROMPRE = 'corrompre';
    const GUERIR = 'guerir';
    const FURTIF = 'furtif';
    const CONTREBANDIER = 'contrebandier';
    const CENTRE_RECHERCHE = 'centre_recherche';
    const AVANT_POSTE = 'avant_poste';
    const POSTE_ECOUTE = 'poste_ecoute';
    const CANTINA = 'cantina';
    const PALAIS = 'palais';
    const CORVETTE = 'corvette';
    const TORPILLEUR = 'torpilleur';
    const STATION = 'station';
    const CANON_IONS = 'canon_ions';
    const CANON_HYPERVITESSE = 'canon_hypervitesse';
    const BARGE = 'barge';
    const TROUPE = 'troupe';
    const EMPLACEMENTS = 'emplacements';
    const AJOUTER = 'ajouter';
    const REPLI = 'repli';
    const CONSTRUIRE = 'construire';
    const SABOTER = 'saboter';
    const RESTRICTOR = 'restrictor';
    const ARME_ULTIME = 'arme_ultime';
    const ATTAQUE = 'attaque';
    const DEBARQUEMENT = 'debarquement';
    const VOYAGER = 'voyager';
    const CHERCHER = 'chercher';
    const RECONNAITRE = 'reconnaitre';
    const EMBARQUER = 'embarquer';
    const DECHARGER = 'decharger';
    const RENOMMER = 'renommer';
    const DISSOUDRE = 'dissoudre';
    const FLOTTE = 'flotte';
    const ROUTE = 'route';
    const INFO = 'info';
    const ACTIONS = 'actions';
    const QUARTIER = 'quartier';
    const JOURNAL = 'journal';
    const CONNEXION = 'connexion';
    const INSCRIPTION = 'inscription';
    const NEGOCIER = 'negocier';
    const APAISER = 'apaiser';
    const DEMOLIR = 'demolir';
    const RECRUTER = 'recruter';
    const PRODUIRE = 'produire';
    const BOMBARDIER = 'bombardier';
    const REPARER = 'reparer';
    const RENFLOUER = 'renflouer';
    const RESOUDRE = 'resoudre';
    const PASSER = 'passer';
    const CREER_FLOTTE = 'creer_flotte';
    const FERMER = 'fermer';
    const VALIDER = 'valider';
    const PRECEDENT = 'precedent';
    const SUIVANT = 'suivant';
    const ELAN = 'elan';
    const COUVERT = 'couvert';

    const DESSINS = array(
        self::CREDITS => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="4"/>',
        self::REVENU => '<polyline points="3 17 9 11 13 15 21 7"/><polyline points="15 7 21 7 21 13"/>',
        self::PLANETES => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18"/><path d="M12 3c3 3 3 15 0 18c-3-3-3-15 0-18"/>',
        self::FUSEE => '<path d="M12 3c3 2 5 6 5 10l-2 3H9l-2-3c0-4 2-8 5-10z"/><circle cx="12" cy="10" r="1.5"/><path d="M9 19l-1.5 3M15 19l1.5 3M12 19v3"/>',
        self::MENU => '<path d="M4 6h16M4 12h16M4 18h16"/>',
        self::SON => '<path d="M4 9v6h4l5 4V5L8 9z"/><path d="M16 9c1.5 1.5 1.5 4.5 0 6M19 6c3 3 3 9 0 12"/>',
        self::MUET => '<path d="M4 9v6h4l5 4V5L8 9z"/><path d="M17 9l5 6M22 9l-5 6"/>',
        self::CARTE => '<path d="M3 6l6-2 6 2 6-2v14l-6 2-6-2-6 2z"/><path d="M9 4v14M15 6v14"/>',
        self::PERSOS => '<circle cx="9" cy="8" r="3"/><path d="M3 20c0-3 2.5-5 6-5s6 2 6 5"/><circle cx="17" cy="9" r="2.5"/><path d="M17 14c2.5 0 4 1.5 4 4"/>',
        self::MISSION => '<path d="M5 21V4"/><path d="M5 4h12l-2 4 2 4H5"/>',
        self::USINE_LEGERE => '<path d="M3 20V10l6 3V10l6 3V6h6v14z"/>',
        self::USINE_MOYENNE => '<circle cx="12" cy="12" r="3"/><path d="M12 3v3M12 18v3M3 12h3M18 12h3M5.6 5.6l2.1 2.1M16.3 16.3l2.1 2.1M18.4 5.6l-2.1 2.1M7.7 16.3l-2.1 2.1"/>',
        self::USINE_LOURDE => '<path d="M3 21V9l9-6 9 6v12z"/><rect x="8" y="13" width="8" height="8"/>',
        self::FERME => '<path d="M12 21V9"/><path d="M12 13c-4 0-5-3-5-6 3 0 5 2 5 6z"/><path d="M12 11c4 0 5-3 5-6-3 0-5 2-5 6z"/>',
        self::TECHNOLOGIE => '<rect x="6" y="6" width="12" height="12" rx="2"/><path d="M9 2v4M15 2v4M9 18v4M15 18v4M2 9h4M2 15h4M18 9h4M18 15h4"/>',
        self::VOLER => '<rect x="13" y="8" width="8" height="8" rx="1"/><path d="M10 12H2M5 9l-3 3 3 3"/>',
        self::CAPTURER => '<circle cx="7" cy="15" r="4"/><circle cx="17" cy="15" r="4"/><path d="M7 11V7h10v4"/>',
        self::ACADEMIE => '<path d="M2 9l10-5 10 5-10 5z"/><path d="M6 11v5c0 1.5 3 3 6 3s6-1.5 6-3v-5"/><path d="M22 9v6"/>',
        self::BOUCLIER => '<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/>',
        self::CANON => '<circle cx="12" cy="12" r="7"/><path d="M12 2v5M12 17v5M2 12h5M17 12h5"/>',
        self::REVOLTE => '<path d="M12 3c1 4 5 5 5 10a5 5 0 0 1-10 0c0-2 1-3 2-4 0 2 1 3 2 3 0-3-1-6 1-9z"/>',
        self::FORCE => '<path d="M6 8v8M18 8v8M3 10v4M21 10v4M6 12h12"/>',
        self::ENDURANCE => '<path d="M12 20s-8-5-8-11a4.5 4.5 0 0 1 8-2.5A4.5 4.5 0 0 1 20 9c0 6-8 11-8 11z"/>',
        self::DIPLOMATIE => '<path d="M12 4v16M6 20h12M4 8h16"/><path d="M4 8l-2 6a3 3 0 0 0 4 0z"/><path d="M20 8l-2 6a3 3 0 0 0 4 0z"/>',
        self::HEROS => '<path d="M12 3l2.6 5.4 5.9.9-4.3 4.1 1 5.8L12 16.5 6.8 19.2l1-5.8L3.5 9.3l5.9-.9z"/>',
        self::ASSASSIN => '<path d="M6 18L18 6"/><path d="M12 6l6 6"/><path d="M18 6l3-3"/>',
        self::CHASSEUR => '<path d="M12 2l2 7 8 4v2l-8-2v5l3 2v1l-5-1-5 1v-1l3-2v-5l-8 2v-2l8-4z"/>',
        self::RECONNAISSANCE => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="4.5"/><path d="M12 12L18.4 5.6"/>',
        self::TRANSPORT => '<path d="M3 16V8h12l5 5v3z"/><circle cx="7" cy="18" r="2"/><circle cx="17" cy="18" r="2"/>',
        self::FREGATE => '<path d="M3 12l5-4h9l4 4-4 4H8z"/><path d="M8 8v8"/>',
        self::ANTICHAR => '<path d="M3 17l12-9 3 4-12 9z"/><path d="M15 8l3-3 3 4-3 3"/><path d="M8 13l3 4"/>',
        self::COMMANDO => '<circle cx="12" cy="7" r="3"/><path d="M6 21v-5a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v5"/><path d="M8 7h8M4 12l4 3"/>',
        self::VEHICULE_LEGER => '<path d="M3 15l2-5h8l3 5z"/><path d="M9 10l7-4"/><circle cx="7" cy="18" r="2"/><circle cx="14" cy="18" r="2"/><path d="M16 15h5"/>',
        self::ANTIAERIEN => '<path d="M3 20h18M6 20v-4h9v4"/><path d="M9 16l3-12M13 16l3-12"/><circle cx="18" cy="15" r="2"/>',
        self::CHAR_LOURD => '<path d="M4 15h16l-2 5H6z"/><path d="M7 15v-4h8v4M15 12h7"/>',
        self::ARTILLERIE => '<path d="M4 19h12M6 19l3-6 5 2"/><path d="M8 14L19 4l2 2-10 11"/><circle cx="8" cy="19" r="2"/>',
        self::CASERNE => '<path d="M3 21V9l9-5 9 5v12z"/><path d="M9 21v-6h6v6M7 11h2M15 11h2"/>',
        self::USINE_VEHICULES => '<path d="M3 21V11l6-4v4l6-4v4h6v10z"/><path d="M7 17h6M7 17l1-2h4l1 2"/>',
        self::USINE_CHARS => '<path d="M3 21V9l6-4v5l6-4v5h6v10z"/><path d="M7 18h9l-1 2H8zM9 18v-2h4v2"/>',
        self::GENERATEUR_ENERGIE => '<path d="M6 21V8h12v13z"/><path d="M13 9l-3 5h4l-3 5"/><path d="M9 8V4h6v4"/>',
        self::GENERATEUR_BOUCLIER => '<path d="M3 20a9 9 0 0 1 18 0"/><path d="M12 20v-5M9 20h6"/><circle cx="12" cy="13" r="2"/>',
        self::TOUR_LASER => '<path d="M8 21l2-12h4l2 12z"/><path d="M7 9h10M12 9V6M14 6h7M9 5h5v3H9z"/>',
        self::TOURELLE_INFANTERIE => '<path d="M6 21h12M8 21l1-6h6l1 6"/><path d="M9 15v-4h6v4M15 12h6M15 14h4"/>',
        self::TOURELLE_CHAR => '<path d="M5 21h14M7 21l2-6h6l2 6"/><path d="M8 15v-4h7v4M15 11l7-2v3l-7 2"/>',
        self::TOURELLE_AIR => '<path d="M6 21h12M8 21l1-6h6l1 6"/><path d="M10 15l5-11M13 15l5-11"/>',
        self::STATION_SOIN => '<path d="M4 4h16v16H4z"/><path d="M12 8v8M8 12h8"/>',
        self::ATELIER => '<path d="M3 21V10l9-6 9 6v11z"/><path d="M14 12a2.5 2.5 0 0 0-4 2l-3 3 1.500 1.500 3-3a2.500 2.500 0 0 0 3-3l-1.500 1.500-1-1z"/>',
        self::CAPTEUR => '<path d="M12 21v-9"/><circle cx="12" cy="10" r="2"/><path d="M8 14a6 6 0 0 1 0-8M16 6a6 6 0 0 1 0 8M5 17a10 10 0 0 1 0-14M19 3a10 10 0 0 1 0 14"/>',
        self::ROUTE_COMMERCIALE => '<circle cx="5" cy="18" r="2"/><circle cx="19" cy="6" r="2"/><path d="M7 17c6-1 4-9 10-10"/>',
        self::CORROMPRE => '<path d="M12 3l8 4v5c0 5-3.500 8-8 9-4.500-1-8-4-8-9V7z"/><path d="M15 9.500c-.6-1-1.700-1.500-3-1.500-1.700 0-3 .8-3 2s1.300 1.700 3 2 3 .8 3 2-1.300 2-3 2c-1.300 0-2.400-.5-3-1.500M12 6.500V8M12 16v1.500"/>',
        self::GUERIR => '<path d="M12 3l8 4v5c0 5-3.500 8-8 9-4.500-1-8-4-8-9V7z"/><path d="M12 8.500v7M8.500 12h7"/>',
        self::FURTIF => '<path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/><path d="M4 4l16 16"/>',
        self::CONTREBANDIER => '<path d="M4 9l8-4 8 4v8l-8 4-8-4z"/><path d="M4 9l8 4 8-4M12 13v8"/>',
        self::CENTRE_RECHERCHE => '<path d="M9 3h6M10 3v6l-5 9a2 2 0 0 0 2 3h10a2 2 0 0 0 2-3l-5-9V3"/><path d="M8 15h8"/>',
        self::AVANT_POSTE => '<path d="M5 21V8l7-4 7 4v13z"/><path d="M12 4V1M12 1h5l-1.500 1.500L17 4h-5M9 21v-6h6v6"/>',
        self::POSTE_ECOUTE => '<path d="M4 13a9 9 0 0 0 9 7l-2-7z"/><path d="M11 13l5-5M14 4a6 6 0 0 1 6 6M9 20v2"/>',
        self::CANTINA => '<path d="M6 4h12l-6 8z"/><path d="M12 12v7M8 20h8"/>',
        self::PALAIS => '<path d="M3 21h18M5 21V11h14v10"/><path d="M5 11a7 7 0 0 1 14 0M12 4V2M10 21v-5h4v5"/>',
        self::CORVETTE => '<path d="M3 13h5l4-4h6l3 3-3 3h-6l-3 3H5z"/><path d="M13 6v3M17 6v3"/>',
        self::TORPILLEUR => '<path d="M4 12h9l6-3v6l-6-3"/><path d="M6 7h7M6 17h7"/>',
        self::STATION => '<circle cx="12" cy="12" r="4"/><path d="M12 2v6M12 16v6M2 12h6M16 12h6"/><path d="M9 2h6M9 22h6M2 9v6M22 9v6"/>',
        self::CANON_IONS => '<path d="M5 21h14M8 21l2-7h4l2 7"/><circle cx="12" cy="8" r="4"/><path d="M12 1v2"/>',
        self::CANON_HYPERVITESSE => '<path d="M5 21h14M8 21l1-5h6l1 5"/><path d="M11 16V3h2v13"/><path d="M8 6h8M8 10h8"/>',
        self::BARGE => '<path d="M3 8l9-5 9 5v8l-9 5-9-5z"/><path d="M3 8l9 5 9-5"/><path d="M12 13v8"/>',
        self::TROUPE => '<path d="M6 10l6-5 6 5M6 16l6-5 6 5"/>',
        self::EMPLACEMENTS => '<rect x="3" y="3" width="8" height="8"/><rect x="13" y="3" width="8" height="8"/><rect x="3" y="13" width="8" height="8"/><rect x="13" y="13" width="8" height="8"/>',
        self::AJOUTER => '<path d="M12 5v14M5 12h14"/>',
        self::REPLI => '<path class="repli__trait" d="M12 5v14"/><path d="M5 12h14"/>',
        self::CONSTRUIRE => '<path d="M15 4a4 4 0 0 0-4 5l-7 7 3 3 7-7a4 4 0 0 0 5-4l-3 2-2-2 2-3z"/>',
        self::SABOTER => '<path d="M4 20l8-8"/><path d="M14 4l6 6-3 1-2 4-3-3 4-2z"/><path d="M3 6l3 3M6 3l3 3"/>',
        self::RESTRICTOR => '<circle cx="12" cy="12" r="4"/><circle cx="12" cy="12" r="9"/><path d="M12 3v5M12 16v5M3 12h5M16 12h5"/>',
        self::ARME_ULTIME => '<path d="M2 12h14"/><path d="M5 8v8M9 5v14M13 8v8"/><path d="M19 12h3M18 9l3-3M18 15l3 3"/>',
        self::ATTAQUE => '<path d="M5 19l9-9"/><path d="M14 4l6 6-4 1-3-3z"/><path d="M8 14l-3 5"/>',
        self::DEBARQUEMENT => '<path d="M12 3v12M7 10l5 5 5-5"/><path d="M4 21h16"/>',
        self::VOYAGER => '<path d="M5 19L19 5M9 5h10v10"/>',
        self::CHERCHER => '<circle cx="11" cy="11" r="6"/><path d="M16 16l5 5"/>',
        self::RECONNAITRE => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="3"/><path d="M12 3v3M12 18v3"/>',
        self::EMBARQUER => '<path d="M4 12h12M12 6l6 6-6 6"/><path d="M20 4v16"/>',
        self::DECHARGER => '<path d="M20 12H8M12 6l-6 6 6 6"/><path d="M4 4v16"/>',
        self::RENOMMER => '<path d="M4 20l4-1 11-11-3-3L5 16z"/><path d="M14 7l3 3"/>',
        self::DISSOUDRE => '<path d="M6 6l12 12M18 6L6 18"/>',
        self::FLOTTE => '<path d="M7 3c1.5 1.5 3 4 3 8v7H4v-7c0-4 1.5-6.5 3-8z"/><path d="M17 3c1.5 1.5 3 4 3 8v7h-6v-7c0-4 1.5-6.5 3-8z"/>',
        self::ROUTE => '<path d="M3 12h14M13 6l6 6-6 6"/>',
        self::INFO => '<circle cx="12" cy="12" r="9"/><path d="M12 11v6M12 7.5v.5"/>',
        self::ACTIONS => '<path d="M13 2L5 14h6l-1 8 8-12h-6z"/>',
        self::QUARTIER => '<path d="M3 3h8v10H3zM13 3h8v6h-8zM13 11h8v10h-8zM3 15h8v6H3z"/>',
        self::JOURNAL => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        self::CONNEXION => '<path d="M10 4h8a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-8M4 12h10M10 8l4 4-4 4"/>',
        self::INSCRIPTION => '<circle cx="10" cy="8" r="4"/><path d="M3 20c0-4 3-6 7-6M18 8v6M15 11h6"/>',
        self::NEGOCIER => '<path d="M2 11l5-4 5 2 5-2 5 4"/><path d="M7 7l5 6 5-6M5 14l5 5 4-3 4 3"/>',
        self::APAISER => '<path d="M12 20s-7-4.5-7-10a4 4 0 0 1 7-2 4 4 0 0 1 7 2c0 5.5-7 10-7 10z"/>',
        self::DEMOLIR => '<path d="M4 20h16M6 20V10l6-5 6 5v10M9 13l6 5M15 13l-6 5"/>',
        self::RECRUTER => '<circle cx="10" cy="8" r="4"/><path d="M3 20c0-4 3-6 7-6M18 8v6M15 11h6"/>',
        self::PRODUIRE => '<path d="M3 20V9l6 4V9l6 4V5h6v15z"/>',
        self::BOMBARDIER => '<path d="M4 12h12l4-3v6l-4-3"/><path d="M9 12v5M13 12v5"/><circle cx="9" cy="19" r="1"/><circle cx="13" cy="19" r="1"/>',
        self::REPARER => '<path d="M14.7 6.3a4 4 0 0 0-5.4 5.4L4 17l3 3 5.3-5.3a4 4 0 0 0 5.4-5.4l-2.6 2.6-2.4-.6-.6-2.4z"/>',
        self::RENFLOUER => '<path d="M12 3v10M8 9l4 4 4-4"/><path d="M4 15v4h16v-4"/>',
        self::RESOUDRE => '<path d="M8 5l11 7-11 7z"/>',
        self::PASSER => '<path d="M5 5l9 7-9 7zM17 5v14"/>',
        self::CREER_FLOTTE => '<path d="M5 19l4-9 4 9zM15 19l3-6 3 6zM17 3v6M14 6h6"/>',
        self::FERMER => '<path d="M6 6l12 12M18 6L6 18"/>',
        self::VALIDER => '<path d="M5 12l5 5 9-10"/>',
        self::PRECEDENT => '<path d="M15 5l-7 7 7 7"/>',
        self::SUIVANT => '<path d="M9 5l7 7-7 7"/>',
        self::ELAN => '<path d="M4 5l7 7-7 7M12 5l7 7-7 7"/>',
        self::COUVERT => '<path d="M3 20h18M4 20v-8h5v4h6v-4h5v8M12 4v6M9.5 7.5L12 10l2.5-2.5"/>',
    );

    public static function html(string $nom, ?int $taille = null): string {
        if(!isset(self::DESSINS[$nom])){
            throw new UnexpectedValueException("Icône inconnue : ".$nom);
        }
        $chemin = Vue::DOSSIER_IMAGES.'/'.self::DOSSIER_IMAGES.'/'.$nom.'.'.Vue::EXTENSION_OBJET;
        if(is_file($chemin)){
            $style = self::dimensions($taille ?? self::VUE).';-webkit-mask-image:url('.$chemin.');mask-image:url('.$chemin.')';
            return '<span class="icone icone--image" style="'.$style.'" aria-hidden="true"></span>';
        }
        $style = $taille === null ? '' : ' style="'.self::dimensions($taille).'"';
        $cadre = ' width="'.self::VUE.'" height="'.self::VUE.'" viewBox="0 0 '.self::VUE.' '.self::VUE.'"';
        $trait = ' fill="none" stroke="currentColor" stroke-width="'.self::TRAIT.'" stroke-linecap="round" stroke-linejoin="round"';
        return '<svg class="icone"'.$style.$cadre.$trait.' aria-hidden="true">'.self::DESSINS[$nom].'</svg>';
    }

    private static function dimensions(int $taille): string {
        return 'width:'.$taille.'px;height:'.$taille.'px';
    }

}
