<?php

// Every page of the game: its name, how to link to it, and what an action page does before and after its work.
class Page {

    const CARTE = 'carte';
    const QUARTIER_GENERAL = 'tableauBord';
    const COLONIES = 'listePlanete';
    const FLOTTES = 'listeVaisseau';
    const PERSOS = 'listePerso';
    const CAMPS = 'listeCamp';
    const JOURNAL = 'journal';
    const SYSTEME = 'afficheSysteme';
    const PLANETE = 'affichePlanete';
    const PERSO = 'affichePerso';
    const JOUEUR = 'afficheJoueur';
    const COMBAT = 'combat';
    const ACCUEIL = 'welcome';
    const CONNEXION = 'connection';
    const INSCRIPTION = 'inscription';
    const INTROUVABLE = '404';
    const BIENVENUE = 'tuto_0';

    const ACHETER_EQUIPEMENT = 'acheterEquipement';
    const ACHETER_PALIER = 'acheterPalier';
    const ANNULER_PRODUCTION = 'annulerProduction';
    const ASSASSINER = 'assassiner';
    const ASSASSINER_GOUVERNEUR = 'assassinerGouverneur';
    const CAPTURER = 'capturer';
    const COMBATTRE = 'combattre';
    const CONNECTER = 'connecter';
    const CORROMPRE = 'corrompre';
    const CREER_FLOTTE = 'creerFlotte';
    const DEMONTER = 'demonter';
    const DEPLACER = 'deplacer';
    const DEPLACER_QUARTIER = 'deplacerQuartier';
    const DONNER_ORDRES = 'donnerOrdres';
    const EMBARQUER = 'embarquer';
    const EMBARQUER_PERSO = 'embarquerPerso';
    const ENVOYER_CREDITS = 'envoyerCredits';
    const ESCARMOUCHER = 'escarmoucher';
    const FAIRE_DIPLOMATIE = 'faireDiplomatie';
    const GERER_BATIMENT = 'gererBatiment';
    const GERER_FLOTTE = 'gererFlotte';
    const GERER_STATION = 'gererStation';
    const GUERIR = 'guerir';
    const INSCRIRE = 'inscrire';
    const MASQUER_AIDE_ICONES = 'masquerAideIcones';
    const NOMMER_SYSTEME = 'nommerSysteme';
    const PRODUIRE = 'produire';
    const RECHERCHER = 'rechercher';
    const RECONNAITRE = 'reconnaitre';
    const RECOMPOSER_FLOTTE = 'recomposerFlotte';
    const RECONNECTER = 'reconnecter';
    const RECRUTER = 'recruter';
    const RENOMMER_FLOTTE = 'renommerFlotte';
    const RENOMMER_PLANETE = 'renommerPlanete';
    const RENOMMER_VAISSEAU = 'renommerVaisseau';
    const REPARER = 'reparer';
    const REPARER_DEFENSE = 'reparerDefense';
    const RESET = 'reset';
    const RESET_SOLO = 'resetSolo';
    const SABOTER = 'saboter';
    const SABOTER_BOUCLIER = 'saboterBouclier';
    const SAUVER = 'sauver';
    const SOULEVER = 'soulever';
    const TUTO_EXPLICATION_LUE = 'tutoExplicationLue';
    const QUITTER_TUTO = 'quitterTuto';
    const VOLER = 'voler';
    const ANCRE_PLANETE = 'planete-';

    const NOM_VALIDE = '/^[A-Za-z0-9_]+$/';
    const ACCUEIL_JOUEUR = self::CARTE;
    const ACCUEIL_VISITEUR = self::ACCUEIL;
    const ENTREE_JEU = '?p='.self::ACCUEIL_JOUEUR.'&'.CADRE_PARAMETRE.'='.CADRE_ACTIF;
    const PUBLIQUES = array(self::ACCUEIL, self::CONNEXION, self::CONNECTER, self::INSCRIPTION, self::INSCRIRE, self::RECONNECTER, self::INTROUVABLE);
    // What a new player can still ask for while the welcome page waits.
    const SORTIES_DE_LA_BIENVENUE = array(self::RESET, self::RESET_SOLO, self::QUITTER_TUTO);
    const MENU_JOUEUR = array(
        self::CARTE => 'Carte',
        self::QUARTIER_GENERAL => 'Quartier général',
        self::COLONIES => 'Colonies',
        self::FLOTTES => 'Flottes',
        self::PERSOS => 'Persos',
        self::CAMPS => 'Camps',
        self::JOURNAL => 'Journal',
    );
    const MENU_ICONES = array(
        self::CARTE => Icone::CARTE,
        self::QUARTIER_GENERAL => Icone::QUARTIER,
        self::COLONIES => Icone::PLANETES,
        self::FLOTTES => Icone::FUSEE,
        self::PERSOS => Icone::PERSOS,
        self::CAMPS => Icone::MISSION,
        self::JOURNAL => Icone::JOURNAL,
    );
    const MENU_LIBELLES_COURTS = array(
        self::QUARTIER_GENERAL => 'QG',
    );
    const PARENTS = array(
        self::SYSTEME => self::CARTE,
        self::PERSO => self::PERSOS,
        self::PLANETE => self::COLONIES,
        self::JOUEUR => self::CAMPS,
    );
    const TITRES = self::MENU_JOUEUR + array(
        self::ACCUEIL => 'Accueil',
        self::CONNEXION => 'Connexion',
        self::INSCRIPTION => 'Inscription',
        self::SYSTEME => 'Système',
        self::PLANETE => 'Planète',
        self::PERSO => 'Perso',
        self::JOUEUR => 'Joueur',
        self::COMBAT => 'Combat',
        self::BIENVENUE => 'Bienvenue',
    );
    // The pages that change something in the game: the tutorial checks each of them against its arrow.
    const ACTIONS = array(
        self::ACHETER_PALIER,
        self::ANNULER_PRODUCTION,
        self::ASSASSINER,
        self::CAPTURER,
        self::ASSASSINER_GOUVERNEUR,
        self::ACHETER_EQUIPEMENT,
        self::COMBATTRE,
        self::CORROMPRE,
        self::CREER_FLOTTE,
        self::GUERIR,
        self::DEMONTER,
        self::DEPLACER,
        self::DEPLACER_QUARTIER,
        self::EMBARQUER,
        self::EMBARQUER_PERSO,
        self::ENVOYER_CREDITS,
        self::ESCARMOUCHER,
        self::FAIRE_DIPLOMATIE,
        self::GERER_BATIMENT,
        self::GERER_FLOTTE,
        self::GERER_STATION,
        self::PRODUIRE,
        self::RECOMPOSER_FLOTTE,
        self::RECRUTER,
        self::RENOMMER_FLOTTE,
        self::RENOMMER_PLANETE,
        self::RENOMMER_VAISSEAU,
        self::RECHERCHER,
        self::RECONNAITRE,
        self::REPARER,
        self::REPARER_DEFENSE,
        self::SABOTER,
        self::SABOTER_BOUCLIER,
        self::SAUVER,
        self::SOULEVER,
        self::VOLER,
    );

    public static function lien(string $page, array $parametres = array()): string {
        $lien = '?p='.$page;
        foreach($parametres as $nom => $valeur){
            $lien .= '&'.$nom.'='.$valeur;
        }
        return $lien;
    }

    public static function planete(int $idPlanete): string {
        return self::lien(self::PLANETE, array('id_planete' => $idPlanete));
    }

    public static function perso(int $idPerso): string {
        return self::lien(self::PERSO, array('id' => $idPerso));
    }

    public static function systeme(int $idSysteme): string {
        return self::lien(self::SYSTEME, array('id_systeme' => $idSysteme));
    }

    public static function systemeSurLaCarte(int $idSysteme): string {
        return self::lien(self::CARTE, array('systeme' => $idSysteme));
    }

    public static function flottesSur(int $idPlanete): string {
        return self::lien(self::FLOTTES).'#'.self::ANCRE_PLANETE.$idPlanete;
    }

    public static function joueur(int $idJoueur): string {
        return self::lien(self::JOUEUR, array('id_joueur' => $idJoueur));
    }

    // Every action page starts here: the form must come from the game itself.
    // Every order is posted, and the page that answers it is never looked at.
    public static function estUnOrdre(): bool {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    public static function exigerJeton(): void {
        if(!Tools::isValidCsrfToken($_POST[CSRF_KEY] ?? null)){
            exit('Jeton invalide');
        }
    }

    public static function texteRecu(string $champ): string {
        return giveInputString($_POST, $champ);
    }

    public static function entierRecu(string $champ): int {
        return (int) self::texteRecu($champ);
    }

    public static function listeRecue(string $champ): array {
        $liste = $_POST[$champ] ?? null;
        return is_array($liste) ? $liste : array();
    }

    public static function planeteRecue(): Planete {
        return new Planete(self::entierRecu('planete'));
    }

    public static function persoRecu(Joueur $joueur): Perso {
        $perso = new Perso(self::entierRecu('perso'));
        if($joueur->id !== $perso->joueur->id){
            exit('Ce perso ne vous appartient pas');
        }
        return $perso;
    }

    public static function agentRecu(Joueur $joueur): Perso {
        $agent = self::persoRecu($joueur);
        $agent->prendrePourLeurre(self::entierRecu(ActionPerso::CHAMP_LEURRE));
        return $agent;
    }

    // The page header is already sent when an action runs, hence a script rather than a Location header.
    public static function aller(string $lien): void {
        echo '<script>location.href=\''.$lien.'\';</script>';
    }

    public static function terminerAction(?string $erreur, string $lien): void {
        if($erreur !== null){
            Tools::addMessage($erreur);
        }
        self::aller($lien);
    }

}
