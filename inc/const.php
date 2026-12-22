<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

const SANTE_ADRESSE = 'sante.php';
const CONNEXION_CLE_STOCKAGE = 'connexion';
const CSRF_KEY = 'csrf_token';
const MESSAGES_KEY = 'messages';
const RAPPORTS_KEY = 'rapports';
const INFOS_KEY = 'infos';
const NOMMAGES_KEY = 'nommages';
const CSRF_TOKEN_BYTES = 32;
const CADRE_PARAMETRE = 'cadre';
const CADRE_ACTIF = '1';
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
const CARTE_TITRE = 'Carte galactique';
const CARTE_JOURNAL_LIGNES = 2;
const CARTE_LEGENDE_VOUS = ' (vous)';
const CARTE_LEGENDE_TRAJET = 'Trajet';
const CARTE_LEGENDE_ROUTE = 'Route commerciale';
const CARTE_JOURNAL_TOUT = 'Tout le journal';
const MENU_ICON_LABEL = 'Menu';
const RESET_NUMERO = 3;
const RESET_LABEL = 'Reset all '.RESET_NUMERO;
const RESET_CONFIRMATION = 'Supprimer tous les comptes, planètes, vaisseaux et persos, et recréer l\'univers ?';
const RESET_SOLO_LABEL = 'Reset solo';
const RESET_SOLO_CONFIRMATION = 'Repartir de zéro avec ce compte ? Ses planètes, vaisseaux et persos sont perdus, le tutoriel recommence. Les autres comptes ne sont pas touchés.';
const RESET_NOMS_AUTORISES = array('detrios', 'stampil', 'lord vartus');
const RESET_REFUSE = 'Reset réservé aux administrateurs';
const MUSIQUE_LABEL = 'Musique d\'ambiance';
const MUSIQUE_FICHIER = 'audio/conquete-spatiale.mp3';
