<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

const PAGE_NAME_PATTERN = '/^[A-Za-z0-9_]+$/';
const SANTE_ADRESSE = 'sante.php';
const RECONNEXION_PAGE = 'reconnecter';
const CONNEXION_CLE_STOCKAGE = 'connexion';
const PUBLIC_PAGES = array('welcome', 'connection', 'connecter', 'inscription', 'inscrire', RECONNEXION_PAGE, '404');
const CSRF_KEY = 'csrf_token';
const MESSAGES_KEY = 'messages';
const RAPPORTS_KEY = 'rapports';
const INFOS_KEY = 'infos';
const NOMMAGES_KEY = 'nommages';
const CSRF_TOKEN_BYTES = 32;
const HOME_PAGE = 'carte';
const CADRE_PARAMETRE = 'cadre';
const CADRE_ACTIF = '1';
const ENTREE_JEU = '?p='.HOME_PAGE.'&'.CADRE_PARAMETRE.'='.CADRE_ACTIF;
const GUEST_HOME_PAGE = 'welcome';
const MENU_GUEST = array('welcome' => 'Accueil', 'connection' => 'Connexion', 'inscription' => 'Inscription');
const PAGE_INSCRIPTION = 'inscription';
const UNIVERS_ADRESSE_2099 = 'https://www.eckume2099.helioho.st/';
const UNIVERS_ANNEE_2099 = '2099';
const UNIVERS_ANNEE_JEU = '3046';
const MARQUE_LOGO = 'img/logo-eckume.webp';
const MARQUE_NOM = 'ECKUME';
const APP_TITLE = MARQUE_NOM.' '.UNIVERS_ANNEE_JEU;
const CAMP_TOP_JOUEURS = 5;
const ESPACE_INSECABLE = "\u{00A0}";
const ELISION_MOTIF = '/(?<![\p{L}\'’-])(le|la|de|je|me|te|se|ne|que) +(?=[aeiouàâäéèêëîïôöùûü])/iu';
// Every waiting time of the game (builds, trips, missions, AI) is divided by this pace; hourly rates are not.
const VITESSE_JEU = 4;
const MARQUE_SOUS_TITRE = UNIVERS_ANNEE_JEU.' · JEU DE GESTION 4X';
const MENU_PLAYER = array('carte' => 'Carte', 'tableauBord' => 'Quartier général', 'listePlanete' => 'Colonies', 'listeVaisseau' => 'Flottes', 'listePerso' => 'Persos', 'listeCamp' => 'Camps', 'journal' => 'Journal');
const PAGES_TITRES = MENU_PLAYER + MENU_GUEST + array('afficheSysteme' => 'Système', 'affichePlanete' => 'Planète', 'affichePerso' => 'Perso', 'afficheJoueur' => 'Joueur', 'tuto_0' => 'Bienvenue');
const MENU_BAS = array('carte', 'listePlanete', 'listeVaisseau', 'listePerso', 'tableauBord');
const MENU_ICONES = array('carte' => 'carte', 'tableauBord' => 'quartier', 'listePlanete' => 'planetes', 'listeVaisseau' => 'fusee', 'listePerso' => 'persos', 'journal' => 'journal');
const MENU_LIBELLES_COURTS = array('tableauBord' => 'QG');
const CARTE_TITRE = 'Carte galactique';
const CARTE_JOURNAL_LIGNES = 2;
const CARTE_LEGENDE_VOUS = ' (vous)';
const CARTE_LEGENDE_TRAJET = 'Trajet';
const CARTE_LEGENDE_ROUTE = 'Route commerciale';
const CARTE_JOURNAL_TOUT = 'Tout le journal';
const MENU_ICON_LABEL = 'Menu';
const RESET_PAGE = 'reset';
const RESET_NUMERO = 3;
const RESET_LABEL = 'Reset all '.RESET_NUMERO;
const RESET_CONFIRMATION = 'Supprimer tous les comptes, planètes, vaisseaux et persos, et recréer l\'univers ?';
const RESET_SOLO_PAGE = 'resetSolo';
const RESET_PAGES = array(RESET_PAGE, RESET_SOLO_PAGE);
const RESET_SOLO_LABEL = 'Reset solo';
const RESET_SOLO_CONFIRMATION = 'Repartir de zéro avec ce compte ? Ses planètes, vaisseaux et persos sont perdus, le tutoriel recommence. Les autres comptes ne sont pas touchés.';
const RESET_NOMS_AUTORISES = array('detrios', 'stampil', 'lord vartus');
const RESET_REFUSE = 'Reset réservé aux administrateurs';
const MUSIQUE_LABEL = 'Musique d\'ambiance';
const MUSIQUE_FICHIER = 'audio/conquete-spatiale.mp3';
const PAGE_PARENTS = array('afficheSysteme' => 'carte', 'affichePerso' => 'listePerso', 'affichePlanete' => 'listePlanete', 'afficheJoueur' => 'listeCamp');
