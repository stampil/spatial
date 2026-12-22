<?php

class Icone {

    const VUE = 24;
    const TRAIT = 2;
    const DOSSIER_IMAGES = 'icone';
    const DESSINS = array(
        'credits' => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="4"/>',
        'revenu' => '<polyline points="3 17 9 11 13 15 21 7"/><polyline points="15 7 21 7 21 13"/>',
        'planetes' => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18"/><path d="M12 3c3 3 3 15 0 18c-3-3-3-15 0-18"/>',
        'fusee' => '<path d="M12 3c3 2 5 6 5 10l-2 3H9l-2-3c0-4 2-8 5-10z"/><circle cx="12" cy="10" r="1.5"/><path d="M9 19l-1.5 3M15 19l1.5 3M12 19v3"/>',
        'menu' => '<path d="M4 6h16M4 12h16M4 18h16"/>',
        'son' => '<path d="M4 9v6h4l5 4V5L8 9z"/><path d="M16 9c1.5 1.5 1.5 4.5 0 6M19 6c3 3 3 9 0 12"/>',
        'muet' => '<path d="M4 9v6h4l5 4V5L8 9z"/><path d="M17 9l5 6M22 9l-5 6"/>',
        'carte' => '<path d="M3 6l6-2 6 2 6-2v14l-6 2-6-2-6 2z"/><path d="M9 4v14M15 6v14"/>',
        'persos' => '<circle cx="9" cy="8" r="3"/><path d="M3 20c0-3 2.5-5 6-5s6 2 6 5"/><circle cx="17" cy="9" r="2.5"/><path d="M17 14c2.5 0 4 1.5 4 4"/>',
        'mission' => '<path d="M5 21V4"/><path d="M5 4h12l-2 4 2 4H5"/>',
        'usine_legere' => '<path d="M3 20V10l6 3V10l6 3V6h6v14z"/>',
        'usine_moyenne' => '<circle cx="12" cy="12" r="3"/><path d="M12 3v3M12 18v3M3 12h3M18 12h3M5.6 5.6l2.1 2.1M16.3 16.3l2.1 2.1M18.4 5.6l-2.1 2.1M7.7 16.3l-2.1 2.1"/>',
        'usine_lourde' => '<path d="M3 21V9l9-6 9 6v12z"/><rect x="8" y="13" width="8" height="8"/>',
        'ferme' => '<path d="M12 21V9"/><path d="M12 13c-4 0-5-3-5-6 3 0 5 2 5 6z"/><path d="M12 11c4 0 5-3 5-6-3 0-5 2-5 6z"/>',
        'technologie' => '<rect x="6" y="6" width="12" height="12" rx="2"/><path d="M9 2v4M15 2v4M9 18v4M15 18v4M2 9h4M2 15h4M18 9h4M18 15h4"/>',
        'voler' => '<rect x="13" y="8" width="8" height="8" rx="1"/><path d="M10 12H2M5 9l-3 3 3 3"/>',
        'capturer' => '<circle cx="7" cy="15" r="4"/><circle cx="17" cy="15" r="4"/><path d="M7 11V7h10v4"/>',
        'academie' => '<path d="M2 9l10-5 10 5-10 5z"/><path d="M6 11v5c0 1.5 3 3 6 3s6-1.5 6-3v-5"/><path d="M22 9v6"/>',
        'bouclier' => '<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/>',
        'canon' => '<circle cx="12" cy="12" r="7"/><path d="M12 2v5M12 17v5M2 12h5M17 12h5"/>',
        'revolte' => '<path d="M12 3c1 4 5 5 5 10a5 5 0 0 1-10 0c0-2 1-3 2-4 0 2 1 3 2 3 0-3-1-6 1-9z"/>',
        'force' => '<path d="M6 8v8M18 8v8M3 10v4M21 10v4M6 12h12"/>',
        'endurance' => '<path d="M12 20s-8-5-8-11a4.5 4.5 0 0 1 8-2.5A4.5 4.5 0 0 1 20 9c0 6-8 11-8 11z"/>',
        'diplomatie' => '<path d="M12 4v16M6 20h12M4 8h16"/><path d="M4 8l-2 6a3 3 0 0 0 4 0z"/><path d="M20 8l-2 6a3 3 0 0 0 4 0z"/>',
        'heros' => '<path d="M12 3l2.6 5.4 5.9.9-4.3 4.1 1 5.8L12 16.5 6.8 19.2l1-5.8L3.5 9.3l5.9-.9z"/>',
        'assassin' => '<path d="M6 18L18 6"/><path d="M12 6l6 6"/><path d="M18 6l3-3"/>',
        'chasseur' => '<path d="M12 2l2 7 8 4v2l-8-2v5l3 2v1l-5-1-5 1v-1l3-2v-5l-8 2v-2l8-4z"/>',
        'reconnaissance' => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="4.5"/><path d="M12 12L18.4 5.6"/>',
        'transport' => '<path d="M3 16V8h12l5 5v3z"/><circle cx="7" cy="18" r="2"/><circle cx="17" cy="18" r="2"/>',
        'fregate' => '<path d="M3 12l5-4h9l4 4-4 4H8z"/><path d="M8 8v8"/>',
        'antichar' => '<path d="M3 17l12-9 3 4-12 9z"/><path d="M15 8l3-3 3 4-3 3"/><path d="M8 13l3 4"/>',
        'commando' => '<circle cx="12" cy="7" r="3"/><path d="M6 21v-5a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v5"/><path d="M8 7h8M4 12l4 3"/>',
        'vehicule_leger' => '<path d="M3 15l2-5h8l3 5z"/><path d="M9 10l7-4"/><circle cx="7" cy="18" r="2"/><circle cx="14" cy="18" r="2"/><path d="M16 15h5"/>',
        'antiaerien' => '<path d="M3 20h18M6 20v-4h9v4"/><path d="M9 16l3-12M13 16l3-12"/><circle cx="18" cy="15" r="2"/>',
        'char_lourd' => '<path d="M4 15h16l-2 5H6z"/><path d="M7 15v-4h8v4M15 12h7"/>',
        'artillerie' => '<path d="M4 19h12M6 19l3-6 5 2"/><path d="M8 14L19 4l2 2-10 11"/><circle cx="8" cy="19" r="2"/>',
        'caserne' => '<path d="M3 21V9l9-5 9 5v12z"/><path d="M9 21v-6h6v6M7 11h2M15 11h2"/>',
        'usine_vehicules' => '<path d="M3 21V11l6-4v4l6-4v4h6v10z"/><path d="M7 17h6M7 17l1-2h4l1 2"/>',
        'usine_chars' => '<path d="M3 21V9l6-4v5l6-4v5h6v10z"/><path d="M7 18h9l-1 2H8zM9 18v-2h4v2"/>',
        'generateur_energie' => '<path d="M6 21V8h12v13z"/><path d="M13 9l-3 5h4l-3 5"/><path d="M9 8V4h6v4"/>',
        'generateur_bouclier' => '<path d="M3 20a9 9 0 0 1 18 0"/><path d="M12 20v-5M9 20h6"/><circle cx="12" cy="13" r="2"/>',
        'tour_laser' => '<path d="M8 21l2-12h4l2 12z"/><path d="M7 9h10M12 9V6M14 6h7M9 5h5v3H9z"/>',
        'tourelle_infanterie' => '<path d="M6 21h12M8 21l1-6h6l1 6"/><path d="M9 15v-4h6v4M15 12h6M15 14h4"/>',
        'tourelle_char' => '<path d="M5 21h14M7 21l2-6h6l2 6"/><path d="M8 15v-4h7v4M15 11l7-2v3l-7 2"/>',
        'tourelle_air' => '<path d="M6 21h12M8 21l1-6h6l1 6"/><path d="M10 15l5-11M13 15l5-11"/>',
        'station_soin' => '<path d="M4 4h16v16H4z"/><path d="M12 8v8M8 12h8"/>',
        'atelier' => '<path d="M3 21V10l9-6 9 6v11z"/><path d="M14 12a2.5 2.5 0 0 0-4 2l-3 3 1.500 1.500 3-3a2.500 2.500 0 0 0 3-3l-1.500 1.500-1-1z"/>',
        'capteur' => '<path d="M12 21v-9"/><circle cx="12" cy="10" r="2"/><path d="M8 14a6 6 0 0 1 0-8M16 6a6 6 0 0 1 0 8M5 17a10 10 0 0 1 0-14M19 3a10 10 0 0 1 0 14"/>',
        'corvette' => '<path d="M3 13h5l4-4h6l3 3-3 3h-6l-3 3H5z"/><path d="M13 6v3M17 6v3"/>',
        'torpilleur' => '<path d="M4 12h9l6-3v6l-6-3"/><path d="M6 7h7M6 17h7"/>',
        'station' => '<circle cx="12" cy="12" r="4"/><path d="M12 2v6M12 16v6M2 12h6M16 12h6"/><path d="M9 2h6M9 22h6M2 9v6M22 9v6"/>',
        'canon_ions' => '<path d="M5 21h14M8 21l2-7h4l2 7"/><circle cx="12" cy="8" r="4"/><path d="M12 1v2"/>',
        'canon_hypervitesse' => '<path d="M5 21h14M8 21l1-5h6l1 5"/><path d="M11 16V3h2v13"/><path d="M8 6h8M8 10h8"/>',
        'barge' => '<path d="M3 8l9-5 9 5v8l-9 5-9-5z"/><path d="M3 8l9 5 9-5"/><path d="M12 13v8"/>',
        'troupe' => '<path d="M6 10l6-5 6 5M6 16l6-5 6 5"/>',
        'emplacements' => '<rect x="3" y="3" width="8" height="8"/><rect x="13" y="3" width="8" height="8"/><rect x="3" y="13" width="8" height="8"/><rect x="13" y="13" width="8" height="8"/>',
        'ajouter' => '<path d="M12 5v14M5 12h14"/>',
        'repli' => '<path class="repli__trait" d="M12 5v14"/><path d="M5 12h14"/>',
        'construire' => '<path d="M15 4a4 4 0 0 0-4 5l-7 7 3 3 7-7a4 4 0 0 0 5-4l-3 2-2-2 2-3z"/>',
        'saboter' => '<path d="M4 20l8-8"/><path d="M14 4l6 6-3 1-2 4-3-3 4-2z"/><path d="M3 6l3 3M6 3l3 3"/>',
        'restrictor' => '<circle cx="12" cy="12" r="4"/><circle cx="12" cy="12" r="9"/><path d="M12 3v5M12 16v5M3 12h5M16 12h5"/>',
        'attaque' => '<path d="M5 19l9-9"/><path d="M14 4l6 6-4 1-3-3z"/><path d="M8 14l-3 5"/>',
        'debarquement' => '<path d="M12 3v12M7 10l5 5 5-5"/><path d="M4 21h16"/>',
        'voyager' => '<path d="M5 19L19 5M9 5h10v10"/>',
        'chercher' => '<circle cx="11" cy="11" r="6"/><path d="M16 16l5 5"/>',
        'reconnaitre' => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="3"/><path d="M12 3v3M12 18v3"/>',
        'embarquer' => '<path d="M4 12h12M12 6l6 6-6 6"/><path d="M20 4v16"/>',
        'decharger' => '<path d="M20 12H8M12 6l-6 6 6 6"/><path d="M4 4v16"/>',
        'renommer' => '<path d="M4 20l4-1 11-11-3-3L5 16z"/><path d="M14 7l3 3"/>',
        'dissoudre' => '<path d="M6 6l12 12M18 6L6 18"/>',
        'flotte' => '<path d="M7 3c1.5 1.5 3 4 3 8v7H4v-7c0-4 1.5-6.5 3-8z"/><path d="M17 3c1.5 1.5 3 4 3 8v7h-6v-7c0-4 1.5-6.5 3-8z"/>',
        'route' => '<path d="M3 12h14M13 6l6 6-6 6"/>',
        'info' => '<circle cx="12" cy="12" r="9"/><path d="M12 11v6M12 7.5v.5"/>',
        'actions' => '<path d="M13 2L5 14h6l-1 8 8-12h-6z"/>',
        'quartier' => '<path d="M3 3h8v10H3zM13 3h8v6h-8zM13 11h8v10h-8zM3 15h8v6H3z"/>',
        'journal' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'connexion' => '<path d="M10 4h8a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-8M4 12h10M10 8l4 4-4 4"/>',
        'inscription' => '<circle cx="10" cy="8" r="4"/><path d="M3 20c0-4 3-6 7-6M18 8v6M15 11h6"/>',
        'negocier' => '<path d="M2 11l5-4 5 2 5-2 5 4"/><path d="M7 7l5 6 5-6M5 14l5 5 4-3 4 3"/>',
        'apaiser' => '<path d="M12 20s-7-4.5-7-10a4 4 0 0 1 7-2 4 4 0 0 1 7 2c0 5.5-7 10-7 10z"/>',
        'demolir' => '<path d="M4 20h16M6 20V10l6-5 6 5v10M9 13l6 5M15 13l-6 5"/>',
        'recruter' => '<circle cx="10" cy="8" r="4"/><path d="M3 20c0-4 3-6 7-6M18 8v6M15 11h6"/>',
        'produire' => '<path d="M3 20V9l6 4V9l6 4V5h6v15z"/>',
        'bombardier' => '<path d="M4 12h12l4-3v6l-4-3"/><path d="M9 12v5M13 12v5"/><circle cx="9" cy="19" r="1"/><circle cx="13" cy="19" r="1"/>',
        'reparer' => '<path d="M14.7 6.3a4 4 0 0 0-5.4 5.4L4 17l3 3 5.3-5.3a4 4 0 0 0 5.4-5.4l-2.6 2.6-2.4-.6-.6-2.4z"/>',
        'renflouer' => '<path d="M12 3v10M8 9l4 4 4-4"/><path d="M4 15v4h16v-4"/>',
        'resoudre' => '<path d="M8 5l11 7-11 7z"/>',
        'passer' => '<path d="M5 5l9 7-9 7zM17 5v14"/>',
        'creer_flotte' => '<path d="M5 19l4-9 4 9zM15 19l3-6 3 6zM17 3v6M14 6h6"/>',
        'fermer' => '<path d="M6 6l12 12M18 6L6 18"/>',
        'valider' => '<path d="M5 12l5 5 9-10"/>',
    );

    public static function html(string $nom, ?int $taille = null): string {
        if(!isset(self::DESSINS[$nom])){
            throw new UnexpectedValueException("Icône inconnue : ".$nom);
        }
        $chemin = Vue::DOSSIER_IMAGES.'/'.self::DOSSIER_IMAGES.'/'.$nom.'.'.Vue::EXTENSION_OBJET;
        if(is_file($chemin)){
            return '<span class="icone icone--image" style="width:'.($taille ?? self::VUE).'px;height:'.($taille ?? self::VUE).'px;-webkit-mask-image:url('.$chemin.');mask-image:url('.$chemin.')" aria-hidden="true"></span>';
        }
        $style = $taille === null ? '' : ' style="width:'.$taille.'px;height:'.$taille.'px"';
        return '<svg class="icone"'.$style.' width="'.self::VUE.'" height="'.self::VUE.'" viewBox="0 0 '.self::VUE.' '.self::VUE.'" fill="none" stroke="currentColor" stroke-width="'.self::TRAIT.'" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.self::DESSINS[$nom].'</svg>';
    }

}
