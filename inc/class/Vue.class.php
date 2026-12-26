<?php

class Vue {

    const PERCENT = 100;
    const EMBLEME_TAILLE = 32;
    const EMBLEME_GRAND = 48;
    const EMBLEME_SECTEUR = 28;
    const EMBLEME_VUE = 48;
    const ICONE_VAISSEAU_TAILLE = 24;
    const ICONE_FLOTTE_TAILLE = 32;
    const ICONE_STRUCTURE_TAILLE = 28;
    const ICONE_CASE = 14;
    const ETOILE_VUE = 24;
    const ETOILE_DESSIN = 'M12 3l2.6 5.6 6.1.7-4.5 4.2 1.2 6L12 16.5 6.6 19.5l1.2-6L3.3 9.3l6.1-.7z';
    const ETOILE_MOITIE_DESSIN = 'M12 3L9.4 8.6 3.3 9.3 7.8 13.5 6.6 19.5 12 16.5z';
    const DOSSIER_IMAGES = 'img';
    const DOSSIER_ABIME = 'abime';
    const DOSSIER_RUINE = 'ruine';
    const VITRE_VAISSEAUX = 4;
    const AVATAR_PETIT = 'avatar--petit';
    const AVATAR_CASE = 'avatar--case';
    const AVATAR_GRAND = 'avatar--planete-grand';
    const BOUTON_DE_MENU = 'md3-menu__bouton';
    const BOUTON_TONAL = 'md3-button--tonal';
    // The character itself: an entity would show as text in a label that is escaped.
    const ESPACE_INSECABLE = "\u{00A0}";
    const PANNEAU_RENOMMER = 'renommer';
    const PANNEAU_DEMONTER = 'demonter';
    const PASTILLE_OK = 'ok';
    const PASTILLE_ALERTE = 'alerte';
    const EXTENSION_OBJET = 'webp';
    const EXTENSION_FOND = 'jpg';
    const REPLI_REDUIRE = 'Réduire';
    const EN_PAUSE = 'En pause';
    const JOUR_DU_JOURNAL = 'd/m/Y';
    const HEURE_DU_JOURNAL = 'H:i';
    const PERTES_DE_REVENU = array('blocus' => 'blocus', 'revolte' => 'révolte', 'vol' => 'contrebande et corruption ennemies');
    const GAINS_DE_REVENU = array(
        'contrebande' => 'contrebande',
        'routes' => 'routes commerciales',
        'corruption' => 'corruption',
        'bonus' => 'bonus',
    );
    const CURSEUR_ID_CRANS = 'curseur-crans-';
    // Like the combat report, a lone ship shows no count on its picture.
    const PILE_MINIMUM = 2;
    const EMBLEMES = array(
        Camp::EMPIRE => '<polygon points="24,3 43,14 43,34 24,45 5,34 5,14" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/><polygon points="24,13 34,29 14,29" fill="currentColor"/>',
        Camp::PIRATES => '<circle cx="24" cy="24" r="19" fill="none" stroke="currentColor" stroke-width="3"/><path d="M14 14L34 34M34 14L14 34" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>',
        Camp::REBELLION => '<polygon points="24,4 44,24 24,44 4,24" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/><circle cx="24" cy="24" r="7" fill="currentColor"/>',
    );

    public static function ressource(string $chemin): string {
        return $chemin.'?v='.filemtime($chemin);
    }

    // The class attribute of an element; the empty classes are left out.
    private static function classes(string ...$classes): string {
        $presentes = array();
        foreach($classes as $classe){
            if($classe !== ''){
                $presentes[] = $classe;
            }
        }
        return ' class="'.implode(' ', $presentes).'"';
    }

    public static function imageDeFond(string $chemin): string {
        return ' style="background-image:url('.$chemin.')"';
    }

    public static function fraction(int|string $valeur, int $maximum): string {
        return $valeur.ESPACE_INSECABLE.'/'.ESPACE_INSECABLE.$maximum;
    }

    public static function cheminVisuel(string $dossier, string $cle): string {
        return self::DOSSIER_IMAGES.'/'.$dossier.'/'.$cle.'.'.self::EXTENSION_OBJET;
    }

    public static function visuel(string $dossier, string $cle, ?string $iconeSecours = null): string {
        $chemin = self::cheminVisuel($dossier, $cle);
        if(is_file($chemin)){
            return '<span class="visuel visuel--image" style="background-image:url('.$chemin.')" aria-hidden="true"></span>';
        }
        if($iconeSecours === null){
            return '';
        }
        return '<span class="visuel visuel--attente">'.Icone::html($iconeSecours).'</span>';
    }

    public static function visuelVaisseau(string $type, ?int $idCamp, ?array $vie = null, int $nombre = 1, bool $heros = false): string {
        if($vie === null){
            return self::imageVaisseau($type, $idCamp);
        }
        $image = self::imageVaisseau($type, $idCamp, Vaisseau::estAbime($vie));
        $compteur = $nombre >= self::PILE_MINIMUM ? '<span class="combat__compteur">'.$nombre.'</span>' : '';
        $insigne = $heros ? self::insigneHeros($idCamp) : '';
        return '<span class="visuel-vaisseau">'.self::barreVie($vie['vie'], $vie['maximum']).$image.$compteur.$insigne.'</span>';
    }

    public static function avatarPlanete(Planete $planete, bool $heros, string $taille = ''): string {
        $classes = self::classes('avatar avatar--planete', $taille);
        $insigne = $heros ? self::insigneHeros(Joueur::observateur()->id_camp) : '';
        return '<span'.$classes.self::imageDeFond($planete->cheminTexture()).'>'.$insigne.'</span>';
    }

    // One icon however many heroes: it only tells that a hero is there.
    private static function insigneHeros(int $idCamp): string {
        $nom = Perso::ROLES[Perso::ROLE_HEROS]['nom'];
        $forme = Insigne::emblemeDuHeros($idCamp)['forme'];
        return '<span class="insigne-heros" role="img" aria-label="'.$nom.'">'.Insigne::dessin($forme, 'insigne-heros__dessin').'</span>';
    }

    // The heaviest first.
    public static function duPlusGros(array $types): array {
        usort($types, fn(string $un, string $deux): int => Effectif::places($deux) <=> Effectif::places($un));
        return $types;
    }

    // What the player can take and drop on another planet, with the order it stands for.
    public static function poignee(array $ordre): string {
        return ' data-glisser="'.$ordre['ordre'].'" data-ordre="'.htmlspecialchars(http_build_query($ordre)).'"';
    }

    // The ships seen through the glass.
    public static function vitre(array $types, int $idCamp, array $vies, string $attributs = ''): string {
        $images = '';
        foreach(array_slice(self::duPlusGros($types), 0, self::VITRE_VAISSEAUX) as $type){
            $images .= self::imageVaisseau($type, $idCamp, Vaisseau::estAbime($vies[$type]));
        }
        return '<div class="vitre" aria-hidden="true"'.$attributs.'>'.$images.'</div>';
    }

    public static function cheminVaisseau(string $type, int $idCamp, bool $abime = false): string {
        $dossier = self::DOSSIER_IMAGES.'/vaisseau/'.Camp::VISUELS[$idCamp];
        if($abime){
            $dossier .= '/'.self::DOSSIER_ABIME;
        }
        return $dossier.'/'.$type.'.'.self::EXTENSION_OBJET;
    }

    public static function cheminBatiment(string $icone): string {
        return self::DOSSIER_IMAGES.'/batiment/'.$icone.'.'.self::EXTENSION_OBJET;
    }

    public static function cheminSoleil(string $nom): string {
        return self::DOSSIER_IMAGES.'/soleil/'.$nom.'.'.self::EXTENSION_OBJET;
    }

    public static function imageVaisseau(string $type, ?int $idCamp, bool $abime = false): string {
        if($idCamp !== null && isset(Camp::VISUELS[$idCamp])){
            $chemin = self::cheminVaisseau($type, $idCamp, $abime);
            // The pictures of the newest units are still to come: their icon stands in until then.
            if(is_file($chemin)){
                return '<span class="visuel visuel--image" style="background-image:url('.$chemin.')" aria-hidden="true"></span>';
            }
        }
        return self::visuel('vaisseau', $type, Vaisseau::CATALOGUE[$type]['icone']);
    }

    public static function barreVie(int $vie, int $maximum): string {
        $part = intdiv($vie * self::PERCENT, $maximum);
        $mesures = ' role="meter" aria-label="Vie" aria-valuemin="0" aria-valuemax="'.$maximum.'" aria-valuenow="'.$vie.'"';
        $infobulle = ' data-infobulle-titre="Vie" data-infobulle="'.self::fraction($vie, $maximum).'"';
        return '<span class="vie"'.$mesures.$infobulle.'><span class="vie__remplissage" style="width:'.$part.'%"></span></span>';
    }

    public static function fichierBanniereCamp(int $idCamp): string {
        return self::DOSSIER_IMAGES.'/camp/'.Camp::VISUELS[$idCamp].'.'.self::EXTENSION_FOND;
    }

    public static function fichierFond(string $nom): ?string {
        $chemin = self::DOSSIER_IMAGES.'/'.$nom.'.'.self::EXTENSION_FOND;
        if(is_file($chemin)){
            return $chemin;
        }
        return null;
    }

    // The illustration of a report, in the colours of the projector; a news without one shows the emblem of its camp.
    public static function hologramme(?string $nom, ?int $idCamp): string {
        $classe = 'hologramme__vue';
        $chemin = $nom === null ? null : self::fichierFond($nom);
        if($chemin === null && $idCamp !== null){
            $classe .= ' hologramme__vue--embleme';
            $chemin = self::logo($idCamp);
        }
        if($chemin === null){
            return '';
        }
        return '<div class="hologramme__image" aria-hidden="true">'
            .'<div class="'.$classe.'"'.self::imageDeFond($chemin).'></div>'
            .'<div class="hologramme__teinte"></div>'
            .'<div class="hologramme__balayage"></div>'
            .'</div>';
    }

    // The place of a report among those that wait, with the way to the others.
    public static function rangDuRapport(int $rang, int $total): string {
        if($total === 1){
            return '';
        }
        return '<nav class="hologramme__rang" aria-label="Rapports">'
            .self::commandeIcone(Icone::PRECEDENT, 'Rapport précédent', 'hologramme__precedent', $rang === 1 ? ' disabled' : '')
            .'<span>'.self::fraction($rang, $total).'</span>'
            .self::commandeIcone(Icone::SUIVANT, 'Rapport suivant', 'hologramme__suivant', $rang === $total ? ' disabled' : '')
            .'</nav>';
    }

    public static function enteteDuRapport(?int $idCamp, string $creato): string {
        $camp = $idCamp === null ? '' : self::emblemeCamp($idCamp, self::ICONE_VAISSEAU_TAILLE).htmlspecialchars(Camp::nomDe($idCamp));
        return '<p class="hologramme__entete"><span class="hologramme__camp">'.$camp.'</span>'
            .'<time>'.date('H:i', strtotime($creato)).'</time></p>';
    }

    // A square key of the battle window; with a panel, it shows that panel and shows the picture again.
    public static function toucheDeBataille(string $dessin, string $libelle, string $classes = '', ?string $volet = null): string {
        $attributs = $volet === null ? '' : ' data-ouvre-volet="'.$volet.'" aria-pressed="false"';
        return '<button type="button"'.self::classes('fenetre-bataille__touche', $classes).$attributs.'>'
            .'<span class="fenetre-bataille__dessin">'.$dessin.'</span><span class="fenetre-bataille__nom">'.htmlspecialchars($libelle).'</span></button>';
    }

    public static function lienDuRapport(array $rapport): string {
        if($rapport['id_planete'] === null){
            return '';
        }
        return '<a class="lumiere" href="'.Page::planete($rapport['id_planete']).'">Voir la planète</a>';
    }

    // The page of the camps opens on their own pictures.
    public static function illustrationPage(string $page): string {
        $chemin = self::fichierFond('page/'.$page);
        if($chemin === null || $page === Page::CAMPS){
            return '';
        }
        return '<div class="illustration-page"'.self::imageDeFond($chemin).' aria-hidden="true"></div>';
    }

    public static function fond(string $nom): string {
        $chemin = self::DOSSIER_IMAGES.'/'.$nom.'.'.self::EXTENSION_FOND;
        if(!is_file($chemin)){
            return '';
        }
        return '<div class="fond"'.self::imageDeFond($chemin).' aria-hidden="true"></div>';
    }

    public static function boutonsReset(): string {
        return self::boutonAConfirmer(Page::RESET_SOLO, RESET_SOLO_LABEL, RESET_SOLO_CONFIRMATION, self::BOUTON_DE_MENU)
            .self::boutonAConfirmer(Page::RESET, RESET_LABEL, RESET_CONFIRMATION, self::BOUTON_DE_MENU);
    }

    public static function boutonAConfirmer(string $page, string $libelle, string $confirmation, string $classe): string {
        $question = htmlspecialchars(json_encode($confirmation, JSON_UNESCAPED_UNICODE), ENT_QUOTES);
        return '<form class="reset" method="POST" action="'.Page::lien($page).'" data-navigation onsubmit="return confirm('.$question.')">'
            .csrfField()
            .'<button type="submit" class="'.$classe.'">'.$libelle.'</button></form>';
    }

    public static function boutonRepli(string $cle): string {
        return '<button type="button" class="repli" data-repli="'.htmlspecialchars($cle).'"'
            .' aria-expanded="true" aria-label="'.self::REPLI_REDUIRE.'">'.Icone::html(Icone::REPLI).'</button>';
    }

    // The name of a player, a character, a planet or a system: a link to its sheet, then its camp.
    // On two lines, for the narrow places.
    public static function nomEtSysteme(Planete $planete): string {
        return '<span class="nom-et-systeme">'.htmlspecialchars($planete->nom).'<small>'.htmlspecialchars($planete->nomDuSysteme()).'</small></span>';
    }

    public static function nomAvecCamp(string $adresse, string $classe, string $nom, ?int $idCamp): string {
        return '<a href="'.$adresse.'" class="'.$classe.'">'.htmlspecialchars($nom).'</a> '.Camp::libelle($idCamp);
    }

    public static function filAriane(array $etapes): string {
        $html = '<nav class="fil" aria-label="Fil d\'Ariane"><ol>';
        foreach($etapes as list($libelle, $adresse)){
            if($adresse === null){
                $html .= '<li aria-current="page">'.htmlspecialchars($libelle).'</li>';
                continue;
            }
            $html .= '<li><a href="'.htmlspecialchars($adresse).'">'.htmlspecialchars($libelle).'</a></li>';
        }
        return $html.'</ol></nav>';
    }

    public static function erreur(string $texte): string {
        return '<div class="md3-alert md3-alert--error" role="alert"><strong>Attention :</strong> '.htmlspecialchars($texte).'</div>';
    }

    public static function information(string $texte): string {
        return '<div class="md3-alert md3-alert--info" role="status">'.Lieu::lier($texte).'</div>';
    }

    // The events of a journal day by day, the latest first.
    public static function journal(array $evenements): string {
        $jours = array();
        foreach($evenements as $evenement){
            $instant = strtotime($evenement->creato);
            $jour = date(self::JOUR_DU_JOURNAL, $instant);
            $heure = '<span class="journal__date">'.date(self::HEURE_DU_JOURNAL, $instant).'</span>';
            $jours[$jour][] = '<li>'.$heure.'<span>'.Lieu::lier($evenement->message).'</span></li>';
        }
        $html = '';
        foreach($jours as $jour => $lignes){
            $html .= '<h3 class="journal__jour">'.$jour.'</h3><ul class="journal">'.implode('', $lignes).'</ul>';
        }
        return $html;
    }

    public static function instant(string $date): string {
        return date(self::JOUR_DU_JOURNAL.' '.self::HEURE_DU_JOURNAL, strtotime($date));
    }

    public static function chiffreCle(string $titre, string $valeur, string $note = '', string $classe = ''): string {
        return '<div class="panneau"><span class="chiffres-cles__titre">'.$titre.'</span>'
            .'<span'.self::classes('chiffres-cles__valeur', $classe).'>'.$valeur.'</span>'.$note.'</div>';
    }

    public static function rang(int $position): string {
        return $position === 1 ? '1er' : $position.'e';
    }

    public static function nombre(int $nombre): string {
        return number_format($nombre, 0, ',', ' ');
    }

    public static function pastille(string $texte, string $variante = ''): string {
        $classeVariante = $variante === '' ? '' : 'pastille--'.$variante;
        return '<span'.self::classes('pastille', $classeVariante).'>'.htmlspecialchars($texte).'</span>';
    }

    // A row of tabs for the sections of the same block: name of the section => its label.
    public static function onglets(array $onglets, string $description, string $classes = ''): string {
        $liens = '';
        foreach($onglets as $rubrique => $libelle){
            $liens .= '<a href="#rubrique-'.$rubrique.'" data-rubrique="'.$rubrique.'">'.$libelle.'</a>';
        }
        return '<nav'.self::classes('onglets-fiche', $classes).' aria-label="'.$description.'">'.$liens.'</nav>';
    }

    // One thing to pick in a catalogue: the sheet it opens carries the same name.
    public static function caseDeCatalogue(string $fiche, string $visuel, string $nom, string $mention, int $nombre, bool $verrouillee, string $attributs = ''): string {
        $compte = $nombre > 0 ? '<span class="catalogue__nombre">×'.$nombre.'</span>' : '';
        return '<a'.self::classes('catalogue__case', $verrouillee ? 'catalogue__case--verrouillee' : '').' href="#'.$fiche.'" data-rubrique="'.$fiche.'"'.$attributs.'>'
            .$visuel.'<span class="catalogue__nom">'.htmlspecialchars($nom).'</span><span class="catalogue__mention">'.$mention.'</span>'.$compte.'</a>';
    }

    // A building slot under a planet of the map, as given by PlaneteSurLaCarte: it opens its building, or the building site.
    public static function caseDePlanete(array $case): string {
        $classes = self::classes('case', 'case--'.$case['etat'], $case['famille'] === '' ? '' : 'case--'.$case['famille']);
        $icone = $case['icone'] === null ? '' : Icone::html($case['icone'], self::ICONE_CASE);
        return '<button type="button"'.$classes.' data-ouvre="'.$case['ouvre'].'"'.self::nomDeLIcone($case['libelle']).'>'.$icone.'</button>';
    }

    public static function composition(array $nombres, ?int $idCamp = null, array $vies = array()): string {
        $html = '<div class="composition">';
        foreach($nombres as $type => $nombre){
            $visuel = self::visuelVaisseau($type, $idCamp, $vies[$type] ?? null);
            $nom = htmlspecialchars(Vaisseau::CATALOGUE[$type]['nom']);
            $html .= '<span class="composition__element">'.$visuel.$nombre.' × '.$nom.'</span>';
        }
        return $html.'</div>';
    }

    public static function jauge(string $nom, int $valeur, int $maximum, string $icone, string $variante = ''): string {
        $part = $maximum <= 0 ? 0 : min(self::PERCENT, intdiv($valeur * self::PERCENT, $maximum));
        $classeVariante = $variante === '' ? '' : 'jauge--'.$variante;
        $mesures = ' role="meter" aria-label="'.htmlspecialchars($nom).'" aria-valuemin="0" aria-valuemax="'.$maximum.'" aria-valuenow="'.$valeur.'"';
        return '<div'.self::classes('jauge', $classeVariante).$mesures.'>'
            .'<span class="jauge__nom">'.Icone::html($icone).' '.htmlspecialchars($nom).'</span>'
            .'<span class="jauge__piste"><span class="jauge__remplissage" style="width:'.$part.'%"></span></span>'
            .'<span class="jauge__valeur">'.self::fraction($valeur, $maximum).'</span>'
            .'</div>';
    }

    public static function jaugeInconnue(string $nom, string $icone): string {
        return '<div class="jauge jauge--inconnue">'
            .'<span class="jauge__nom">'.Icone::html($icone).' '.htmlspecialchars($nom).'</span>'
            .'<span class="jauge__piste"></span>'
            .'<span class="jauge__valeur" aria-label="inconnu">?</span>'
            .'</div>';
    }

    public static function etoiles(string $nom, int $demiEtoiles, int $maximum, string $icone): string {
        $rangee = '';
        for($rang = 1; $rang <= $maximum; $rang++){
            $rangee .= self::etoile($demiEtoiles, $rang * Perso::DEMIS_PAR_ETOILE);
        }
        $note = htmlspecialchars($nom).' : '.self::fraction(Perso::etoilesTexte($demiEtoiles), $maximum);
        return '<div class="etoiles" role="img" aria-label="'.$note.'">'
            .'<span class="jauge__nom">'.Icone::html($icone).' '.htmlspecialchars($nom).'</span>'
            .'<span class="etoiles__rangee">'.$rangee.'</span>'
            .'</div>';
    }

    // One star of the row: full, half full or empty.
    private static function etoile(int $demiEtoiles, int $demisDuRang): string {
        $classes = self::classes('etoile', $demiEtoiles >= $demisDuRang ? 'etoile--pleine' : '');
        $moitie = $demiEtoiles === $demisDuRang - 1 ? '<path class="etoile__moitie" d="'.self::ETOILE_MOITIE_DESSIN.'"/>' : '';
        $cote = self::ETOILE_VUE;
        return '<svg'.$classes.' width="'.$cote.'" height="'.$cote.'" viewBox="0 0 '.$cote.' '.$cote.'" aria-hidden="true">'
            .'<path d="'.self::ETOILE_DESSIN.'"/>'.$moitie.'</svg>';
    }

    public static function progression(string $nom, int $restant, int $duree, string $icone, bool $enPause = false): string {
        $restant = max(0, $restant);
        $part = self::PERCENT;
        if($duree > 0){
            $part = max(0, min(self::PERCENT, intdiv(($duree - $restant) * self::PERCENT, $duree)));
        }
        $suivi = ' data-restant="'.$restant.'" data-duree="'.$duree.'"';
        $valeur = $restant >= Tools::SECONDES_PAR_HEURE ? gmdate('G:i:s', $restant) : Tools::chrono($restant);
        if($enPause){
            $suivi = '';
            $valeur = self::EN_PAUSE;
        }
        return '<div class="jauge jauge--progression" role="progressbar" aria-label="'.htmlspecialchars($nom).'"'.$suivi.'>'
            .'<span class="jauge__nom">'.Icone::html($icone).'<span class="jauge__texte">'.htmlspecialchars($nom).'</span></span>'
            .'<span class="jauge__piste"><span class="jauge__remplissage" style="width:'.$part.'%"></span></span>'
            .'<span class="jauge__valeur">'.$valeur.'</span>'
            .'</div>';
    }

    public static function trajet(string $nom, string $depart, string $arrivee, string $icone): string {
        $fin = strtotime($arrivee);
        return self::progression($nom, $fin - time(), $fin - strtotime($depart), $icone);
    }

    // One line of the production queue of a planet, as given by Vaisseau::enFile().
    public static function production(array $ligne, string $complement = ''): string {
        $infos = Vaisseau::CATALOGUE[$ligne['type']];
        $nom = $infos['nom'].' · '.quantite('restant', 'restants', $ligne['restants']).$complement;
        return self::avancementDeFile($ligne, $nom, $infos['icone']);
    }

    // The same line for a ship under repair.
    public static function reparation(array $ligne): string {
        $nom = 'Réparation : '.Vaisseau::CATALOGUE[$ligne['type']]['nom'].' · '.quantite('restant', 'restants', $ligne['restants']);
        return self::avancementDeFile($ligne, $nom, Icone::REPARER);
    }

    private static function avancementDeFile(array $ligne, string $nom, string $icone): string {
        return self::progression($nom, strtotime($ligne['fin']) - time(), $ligne['duree'], $icone, $ligne['en_pause']);
    }

    public static function decompte(string $fin): string {
        return '<span data-countdown="'.htmlspecialchars($fin).'"></span>';
    }

    // Green when the fleet is stronger than the defence, red when it is not.
    public static function forceComparee(int $force, int $adverse): string {
        return self::pastille((string) $force, $force > $adverse ? self::PASTILLE_OK : self::PASTILLE_ALERTE);
    }

    public static function note(string $html): string {
        return '<span class="md3-secondary">'.$html.'</span>';
    }

    // The ships, then the troops: they do not reload at the same place.
    public static function munitions(array $unites): string {
        $troupes = array_filter($unites, fn($unite) => in_array($unite->type, Vaisseau::AU_SOL, true));
        $vaisseaux = array_diff_key($unites, $troupes);
        $lignes = array(self::charge('Munitions', Vaisseau::munitions($vaisseaux)), self::charge('Munitions des troupes', Vaisseau::munitions($troupes)));
        return implode('<br>', array_filter($lignes));
    }

    // Nothing for a ship that has no weapon to load.
    public static function charge(string $libelle, array $munitions): string {
        if($munitions['maximum'] === 0){
            return '';
        }
        return self::note($libelle.' '.self::fraction($munitions['reste'], $munitions['maximum']));
    }

    // "+12" or "-3".
    public static function signe(int $nombre): string {
        return sprintf('%+d', $nombre);
    }

    public static function classeDuRevenu(int $revenu): string {
        return 'chiffres-cles__valeur--'.($revenu < 0 ? 'negatif' : 'positif');
    }

    // Where the income comes from; a loss or a gain only shows when there is one.
    public static function detailDuRevenu(array $revenu): string {
        $details = array(
            'Fermes '.self::signe($revenu['fermes']),
            'base '.self::signe($revenu['base']),
        );
        foreach(self::PERTES_DE_REVENU as $cle => $libelle){
            if($revenu[$cle] > 0){
                $details[] = $libelle.' −'.$revenu[$cle];
            }
        }
        foreach(self::GAINS_DE_REVENU as $cle => $libelle){
            if($revenu[$cle] > 0){
                $details[] = $libelle.' '.self::signe($revenu[$cle]);
            }
        }
        return implode(' · ', $details);
    }

    public static function jaugeDeRevolte(Planete $planete): string {
        return self::jauge('Révolte', $planete->perc_revolte, Planete::MAX_REVOLTE, Icone::REVOLTE, 'revolte');
    }

    // What keeps order on a colony: its troops, or a frozen revolt.
    public static function pastillesDeLOrdre(Planete $planete): string {
        $garnison = $planete->garnison();
        if($planete->revolteFigee()){
            return self::pastille('Garnison '.$garnison).self::pastille('Révolte figée', self::PASTILLE_OK);
        }
        return self::pastille('Garnison '.$garnison, $garnison > 0 ? self::PASTILLE_OK : self::PASTILLE_ALERTE);
    }

    public static function caracteristiques(Perso $perso): string {
        return self::etoiles('Force', $perso->FO, Perso::MAX_STARS, Icone::FORCE)
            .self::etoiles('Endurance', $perso->PV, Perso::MAX_STARS, Icone::ENDURANCE)
            .self::etoiles('Diplomatie', $perso->diplomatie, Perso::MAX_STARS, Icone::DIPLOMATIE);
    }

    public static function lienVersLaCarte(int $idSysteme): string {
        return self::lienIcone(Page::systemeSurLaCarte($idSysteme), Icone::CARTE, 'Voir sur la carte', false, self::BOUTON_TONAL);
    }

    public static function pourcent(int $valeur): string {
        return $valeur.self::ESPACE_INSECABLE.'%';
    }

    public static function prix(int $credits): string {
        return $credits.self::ESPACE_INSECABLE.'cr';
    }

    public static function prixEtDuree(int $credits, int $secondes): string {
        return self::prix($credits).' · '.Tools::chrono($secondes);
    }

    // The slider of an order: one at first, or locked at zero when nothing can be ordered.
    public static function curseurDeCommande(int $maximum, string $libelle): string {
        $depart = min(1, $maximum);
        return self::curseur('nombre', $depart, $maximum, $depart, $libelle);
    }

    public static function curseur(string $nom, int $minimum, int $maximum, int $valeur, string $libelle): string {
        $crans = $maximum - $minimum;
        $nomDuChamp = ' name="'.htmlspecialchars($nom).'"';
        $nomLu = ' aria-label="'.htmlspecialchars($libelle).'"';
        $bornes = ' min="'.$minimum.'" max="'.$maximum.'" step="1" value="'.$valeur.'"'.($maximum === 0 ? ' disabled' : '');
        $verrou = '';
        // A single possible value gets no track: browsers draw it with the thumb on the left, as if at zero.
        if($crans === 0 && $maximum > 0){
            $piste = '<input type="hidden" class="curseur__piste"'.$nomDuChamp.' value="'.$valeur.'" />';
            $verrou = ' readonly';
        }
        else{
            $piste = self::pisteDuCurseur($nomDuChamp.$bornes, $nomLu, $minimum, $maximum);
        }
        return '<span class="curseur" style="--crans:'.$crans.'">'
            .$piste
            .'<input type="number" class="md3-number curseur__valeur"'.$bornes.$verrou.' inputmode="numeric"'.$nomLu.' />'
            .'<span class="curseur__maximum">/'.ESPACE_INSECABLE.$maximum.'</span>'
            .'</span>';
    }

    // The track and its marks, one per possible value; a locked track has none.
    private static function pisteDuCurseur(string $champ, string $nomLu, int $minimum, int $maximum): string {
        static $numero = 0;
        if($minimum === $maximum){
            return '<input type="range" class="curseur__piste"'.$champ.$nomLu.' />';
        }
        $numero++;
        $idDesCrans = self::CURSEUR_ID_CRANS.$numero;
        $marques = '';
        for($cran = $minimum; $cran <= $maximum; $cran++){
            $marques .= '<option value="'.$cran.'"></option>';
        }
        return '<input type="range" class="curseur__piste"'.$champ.' list="'.$idDesCrans.'"'.$nomLu.' />'
            .'<datalist id="'.$idDesCrans.'">'.$marques.'</datalist>';
    }

    private static function classesIcone(bool $flotte, string $classes): string {
        return self::classes('md3-button md3-button--icone', $flotte ? 'md3-button--icone-flotte' : '', $classes);
    }

    // An icon has no visible name: it is read aloud and shown in a bubble.
    private static function nomDeLIcone(string $libelle): string {
        $libelleSur = htmlspecialchars($libelle);
        return ' data-infobulle="'.$libelleSur.'" aria-label="'.$libelleSur.'"';
    }

    private static function glyphe(string $icone, bool $flotte): string {
        return Icone::html($icone, $flotte ? self::ICONE_FLOTTE_TAILLE : self::ICONE_VAISSEAU_TAILLE);
    }

    private static function bouton(string $type, string $icone, string $libelle, bool $flotte, string $classes, string $attributs): string {
        return '<button type="'.$type.'"'.self::classesIcone($flotte, $classes).self::nomDeLIcone($libelle).$attributs.'>'
            .self::glyphe($icone, $flotte)
            .'</button>';
    }

    // Opens a form that posts to an action page; the caller closes it.
    public static function formulaire(string $page, array $champs = array(), string $classe = 'action', string $attributs = ''): string {
        $classes = $classe === '' ? '' : self::classes($classe);
        $complement = $attributs === '' ? '' : ' '.$attributs;
        $html = '<form'.$classes.' method="POST" action="'.Page::lien($page).'"'.$complement.'>';
        foreach($champs as $nom => $valeur){
            $html .= '<input type="hidden" name="'.$nom.'" value="'.htmlspecialchars((string) $valeur).'" />';
        }
        return $html.csrfField();
    }

    // A form made of one button and what it costs or risks, written beside it.
    public static function action(string $page, array $champs, string $bouton, string $detail): string {
        return self::formulaire($page, $champs).$bouton.self::note($detail).'</form>';
    }

    // A filter chip that leads to the same page, seen another way.
    public static function puce(string $lien, string $libelle, bool $active): string {
        $classe = $active ? 'puce puce--active' : 'puce';
        $etat = $active ? ' aria-current="true"' : '';
        return '<a class="'.$classe.'" href="'.htmlspecialchars($lien).'"'.$etat.'>'.htmlspecialchars($libelle).'</a>';
    }

    // The hidden panel that a "Renommer" button opens.
    public static function panneauRenommer(string $page, array $champs, string $nom, int $longueurMaximale, string $libelleDuChamp, string $libelleDuBouton, string $cible = ''): string {
        return '<div class="panneau-action" data-panneau="'.self::PANNEAU_RENOMMER.'" hidden>'
            .self::formulaireRenommer($page, $champs, $nom, $longueurMaximale, $libelleDuChamp, $libelleDuBouton, $cible)
            .'</div>';
    }

    // The hidden panel that a "Démonter" button opens.
    public static function panneauDemonter(array $champs, int $nombre, string $nom, int $creditsParUnite): string {
        $curseur = $nombre > 1 ? self::curseur('nombre', 1, $nombre, 1, 'Nombre à démonter : '.$nom) : '<input type="hidden" name="nombre" value="1" />';
        $valeur = '+'.self::prix($creditsParUnite).($nombre > 1 ? ' l\'unité' : '');
        return '<div class="panneau-action hors-creation" data-panneau="'.self::PANNEAU_DEMONTER.'" hidden>'
            .self::formulaire(Page::DEMONTER, $champs)
            .$curseur
            .self::boutonIcone(Icone::DEMOLIR, 'Démonter', false, self::BOUTON_TONAL)
            .'<span class="md3-secondary action__valeur">'.$valeur.'</span>'
            .'</form></div>';
    }

    public static function basculeDemonter(): string {
        return self::basculeIcone(self::PANNEAU_DEMONTER, Icone::DEMOLIR, 'Démonter', false, self::BOUTON_TONAL);
    }

    public static function formulaireRenommer(string $page, array $champs, string $nom, int $longueurMaximale, string $libelleDuChamp, string $libelleDuBouton, string $cible = ''): string {
        $champDuNom = '<input type="text" class="md3-text" name="nom" maxlength="'.$longueurMaximale.'" value="'.htmlspecialchars($nom).'"'
            .' required aria-label="'.htmlspecialchars($libelleDuChamp).'" />';
        return self::formulaire($page, $champs, 'systeme-details__corps')
            .'<div class="ligne-jeu">'
            .$champDuNom
            .self::boutonIcone(Icone::VALIDER, $libelleDuBouton, false, self::BOUTON_TONAL, $cible)
            .'</div></form>';
    }

    public static function boutonIcone(string $icone, string $libelle, bool $flotte = false, string $classes = '', string $attributs = ''): string {
        return self::bouton('submit', $icone, $libelle, $flotte, $classes, $attributs);
    }

    public static function commandeIcone(string $icone, string $libelle, string $classes = '', string $attributs = ''): string {
        return self::bouton('button', $icone, $libelle, false, $classes, $attributs);
    }

    public static function lienIcone(string $adresse, string $icone, string $libelle, bool $flotte = false, string $classes = '', string $attributs = ''): string {
        return '<a'.self::classesIcone($flotte, $classes).' href="'.htmlspecialchars($adresse).'"'.self::nomDeLIcone($libelle).$attributs.'>'
            .self::glyphe($icone, $flotte)
            .'</a>';
    }

    // An icon followed by its name.
    private static function iconeEtTexte(string $icone, string $libelle): string {
        return Icone::html($icone).'<span>'.htmlspecialchars($libelle).'</span>';
    }

    public static function lienTexte(string $adresse, string $icone, string $libelle, string $classes = '', string $attributs = ''): string {
        return '<a'.self::classes('md3-button', $classes).' href="'.htmlspecialchars($adresse).'"'.$attributs.'>'
            .self::iconeEtTexte($icone, $libelle)
            .'</a>';
    }

    public static function boutonTexte(string $icone, string $libelle, string $classes = '', string $attributs = ''): string {
        return '<button type="submit"'.self::classes('md3-button', $classes).$attributs.'>'.self::iconeEtTexte($icone, $libelle).'</button>';
    }

    public static function basculeTexte(string $panneau, string $icone, string $libelle): string {
        return '<button type="button" class="md3-button '.self::BOUTON_TONAL.'" data-bascule="'.$panneau.'" aria-expanded="false">'
            .self::iconeEtTexte($icone, $libelle).'</button>';
    }

    public static function entreeMenu(string $type, string $icone, string $libelle, string $attributs = ''): string {
        return '<button type="'.$type.'" class="menu-plus__entree" role="menuitem"'.$attributs.'>'.self::iconeEtTexte($icone, $libelle).'</button>';
    }

    public static function lienMenu(string $adresse, string $icone, string $libelle): string {
        return '<a class="menu-plus__entree" role="menuitem" href="'.htmlspecialchars($adresse).'">'.self::iconeEtTexte($icone, $libelle).'</a>';
    }

    public static function basculeIcone(string $panneau, string $icone, string $libelle, bool $flotte = false, string $classes = '', string $attributs = ''): string {
        return self::bouton('button', $icone, $libelle, $flotte, $classes, ' data-bascule="'.htmlspecialchars($panneau).'" aria-expanded="false"'.$attributs);
    }

    private static function logo(int $idCamp): string {
        return self::DOSSIER_IMAGES.'/logo/'.Camp::VISUELS[$idCamp].'.'.self::EXTENSION_OBJET;
    }

    public static function emblemeCamp(?int $idCamp, int $taille = self::EMBLEME_TAILLE): string {
        if($idCamp === null || !isset(self::EMBLEMES[$idCamp])){
            return '';
        }
        $dimensions = ' width="'.$taille.'" height="'.$taille.'"';
        $logo = self::logo($idCamp);
        if(is_file($logo)){
            return '<img class="embleme embleme--image" src="'.$logo.'"'.$dimensions.' alt="">';
        }
        $vue = '0 0 '.self::EMBLEME_VUE.' '.self::EMBLEME_VUE;
        return '<svg class="embleme"'.$dimensions.' viewBox="'.$vue.'" aria-hidden="true">'.self::EMBLEMES[$idCamp].'</svg>';
    }

}
