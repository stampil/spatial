<?php

// Plays simulated battles with the current figures and prints who wins, as Markdown tables. No database.
// Usage, from the root of the game: php tools/mesurer-equilibre.php [battles per cell]

spl_autoload_register('chargerLaClasse');
require 'inc/const.php';
require 'inc/functions.php';

const BATAILLES_PAR_DEFAUT = 6;
const POURCENT = 100;
const CAMPS_MESURES = array(Camp::EMPIRE => 'Empire', Camp::REBELLION => 'Rébellion');
// Large enough for several of the biggest units, so that rounding to whole units does not decide the fight.
const BUDGET_ESPACE = 4800;
const BUDGET_SOL = 720;
const ESCADRES = array(
    Vaisseau::CHASSEUR, Vaisseau::INTERCEPTEUR, Vaisseau::TORPILLEUR, Vaisseau::CHASSEUR_LOURD, Vaisseau::CORVETTE,
    Vaisseau::CROISEUR_LEGER, Vaisseau::FREGATE, Vaisseau::BOMBARDIER, Vaisseau::CROISEUR_LOURD, Vaisseau::RESTRICTOR,
    Vaisseau::CAPITAL, Vaisseau::CUIRASSE, Vaisseau::SUPERCUIRASSE,
);
const TROUPES = array(
    Vaisseau::TROUPE, Vaisseau::GARDE, Vaisseau::ANDROIDE, Vaisseau::ELITE, Vaisseau::ANTICHAR, Vaisseau::COMMANDO,
    Vaisseau::VEHICULE_LEGER, Vaisseau::ANTIAERIEN, Vaisseau::CHAR_LOURD, Vaisseau::ARTILLERIE,
);
// The share of a budget each type takes in a mixed fleet.
const FLOTTES = array(
    'Raid' => array(Vaisseau::CHASSEUR => 40, Vaisseau::TORPILLEUR => 30, Vaisseau::CORVETTE => 30),
    'Escorte' => array(Vaisseau::CHASSEUR => 20, Vaisseau::CORVETTE => 25, Vaisseau::CROISEUR_LEGER => 25, Vaisseau::FREGATE => 30),
    'Ligne' => array(Vaisseau::CHASSEUR => 10, Vaisseau::CORVETTE => 15, Vaisseau::BOMBARDIER => 25, Vaisseau::CROISEUR_LOURD => 25, Vaisseau::CAPITAL => 25),
    'Amirauté' => array(Vaisseau::CHASSEUR => 10, Vaisseau::CORVETTE => 10, Vaisseau::CUIRASSE => 40, Vaisseau::SUPERCUIRASSE => 40),
);

function chargerLaClasse(string $classe): void {
    require 'inc/class/'.$classe.'.class.php';
}

function nomCourt(string $type): string {
    return Vaisseau::CATALOGUE[$type]['nom'];
}

function prixPaye(string $type, int $idCamp): int {
    return Camp::prixUnite(Modele::de($type, $idCamp)['prix'], $idCamp);
}

function flotteDuBudget(array $parts, int $idCamp, int $budget): array {
    $nombres = array();
    foreach($parts as $type => $part){
        $nombres[$type] = max(1, (int) round($budget * $part / POURCENT / prixPaye($type, $idCamp)));
    }
    return $nombres;
}

function resultatDe(CombatParTours $combat): array {
    while(!$combat->estFini()){
        $combat->jouerParIa();
    }
    return $combat->resultat();
}

// The share of the battles the first side wins, a draw counting for half.
function scoreEnEspace(array $flottes, array $camps, int $batailles): int {
    $points = 0;
    for($i = 0; $i < $batailles; $i++){
        $armees = array();
        foreach(array(Combat::ATTAQUANT, Combat::DEFENSEUR) as $rang => $cote){
            $armees[$cote] = Combat::armee($cote, $camps[$rang], Combat::flotteIA($flottes[$rang], $camps[$rang]), 0, array());
        }
        $vainqueur = resultatDe(CombatSpatial::engager('', $armees, Combat::ATTAQUANT, null))['vainqueur'];
        if($vainqueur === Combat::ATTAQUANT){
            $points += 1;
        }
        elseif($vainqueur === null){
            $points += 0.5;
        }
    }
    return (int) round($points * POURCENT / $batailles);
}

function scoreAuSol(array $armees, array $camps, int $batailles, bool $vaguesEgales = false): int {
    $victoires = 0;
    for($i = 0; $i < $batailles; $i++){
        $bataillons = array();
        foreach(array(Combat::ATTAQUANT, Combat::DEFENSEUR) as $rang => $cote){
            $unites = array();
            foreach($armees[$rang] as $type => $nombre){
                $unites = array_merge($unites, Assaut::unites($type, $camps[$rang], $nombre, Assaut::SOURCE_PASSAGERE));
            }
            $bataillons[$cote] = Assaut::bataillon($cote, $camps[$rang], $unites, array(), 0, array());
        }
        $combat = CombatAuSol::engager('', $bataillons, null, Assaut::SANS_BASE, array('raids' => 0, 'capitaux' => 0), false, $vaguesEgales);
        $victoires += resultatDe($combat)['conquete'] ? 1 : 0;
    }
    return (int) round($victoires * POURCENT / $batailles);
}

// In training, both sides land by the same waves.
function scoreAuSolALEntrainement(array $armees, array $camps, int $batailles): int {
    return scoreAuSol($armees, $camps, $batailles, true);
}

function ligne(array $cellules): void {
    echo '| '.implode(' | ', $cellules)." |\n";
}

function entete(string $titre, array $colonnes): void {
    echo "\n### ".$titre."\n\n";
    ligne($colonnes);
    ligne(array_fill(0, count($colonnes), '---'));
}

function duelsParCamp(array $types, int $budget, callable $score, int $batailles): void {
    foreach(CAMPS_MESURES as $idCamp => $nomCamp){
        entete($nomCamp.' : victoires (%) de la ligne contre la colonne, à prix égal', array_merge(array(''), array_map('nomCourt', $types)));
        foreach($types as $type){
            $cellules = array(nomCourt($type));
            foreach($types as $cible){
                if($type === $cible){
                    $cellules[] = '·';
                    continue;
                }
                $armees = array(flotteDuBudget(array($type => POURCENT), $idCamp, $budget), flotteDuBudget(array($cible => POURCENT), $idCamp, $budget));
                $cellules[] = $score($armees, array($idCamp, $idCamp), $batailles);
            }
            ligne($cellules);
        }
    }
}

function duelsEntreCamps(array $types, int $budget, callable $score, int $batailles): void {
    entete('Empire contre Rébellion, même type : victoires (%) de l\'Empire', array('', 'Prix E / R', 'À prix égal'));
    foreach($types as $type){
        $armees = array(flotteDuBudget(array($type => POURCENT), Camp::EMPIRE, $budget), flotteDuBudget(array($type => POURCENT), Camp::REBELLION, $budget));
        $prix = prixPaye($type, Camp::EMPIRE).' / '.prixPaye($type, Camp::REBELLION);
        ligne(array(nomCourt($type), $prix, $score($armees, array(Camp::EMPIRE, Camp::REBELLION), $batailles)));
    }
}

function flottesMelees(int $batailles): void {
    entete('Flottes mêlées à prix égal : victoires (%) de l\'Empire (ligne) contre la Rébellion (colonne)', array_merge(array(''), array_keys(FLOTTES)));
    foreach(FLOTTES as $nom => $parts){
        $cellules = array($nom);
        foreach(FLOTTES as $partsAdverses){
            $armees = array(flotteDuBudget($parts, Camp::EMPIRE, BUDGET_ESPACE), flotteDuBudget($partsAdverses, Camp::REBELLION, BUDGET_ESPACE));
            $cellules[] = scoreEnEspace($armees, array(Camp::EMPIRE, Camp::REBELLION), $batailles);
        }
        ligne($cellules);
    }
}

function entrainements(int $batailles): void {
    $rencontres = array('Empire contre Rébellion' => array(Camp::EMPIRE, Camp::REBELLION), 'Empire contre Pirates' => array(Camp::EMPIRE, Camp::PIRATES), 'Rébellion contre Pirates' => array(Camp::REBELLION, Camp::PIRATES));
    entete('Armées d\'entraînement, mêmes unités : victoires (%) du premier camp en attaque, puis en défense', array_merge(array(''), array_keys($rencontres)));
    foreach(Escarmouche::ARMEES as $armee){
        $score = $armee['lieu'] === Escarmouche::ESPACE ? 'scoreEnEspace' : 'scoreAuSolALEntrainement';
        $cellules = array($armee['nom']);
        foreach($rencontres as $camps){
            $armees = array($armee['unites'], $armee['unites']);
            $cellules[] = $score($armees, $camps, $batailles).' / '.(POURCENT - $score($armees, array_reverse($camps), $batailles));
        }
        ligne($cellules);
    }
}

function couts(): void {
    entete('Coût contre force et temps de fabrication', array('', 'Prix E / R', 'Places', 'Fabrication (s)', 'Crédits par seconde E / R'));
    foreach(Vaisseau::CATALOGUE as $type => $infos){
        if($type === Vaisseau::STATION){
            continue;
        }
        $prixEmpire = prixPaye($type, Camp::EMPIRE);
        $prixRebellion = prixPaye($type, Camp::REBELLION);
        $rythme = round($prixEmpire / $infos['duree'], 2).' / '.round($prixRebellion / $infos['duree'], 2);
        ligne(array($infos['nom'], $prixEmpire.' / '.$prixRebellion, $infos['places'], $infos['duree'], $rythme));
    }
}

$batailles = (int) ($argv[1] ?? BATAILLES_PAR_DEFAUT);
echo '## Espace, budget '.BUDGET_ESPACE.' crédits, '.$batailles." batailles par case\n";
duelsParCamp(ESCADRES, BUDGET_ESPACE, 'scoreEnEspace', $batailles);
duelsEntreCamps(ESCADRES, BUDGET_ESPACE, 'scoreEnEspace', $batailles);
flottesMelees($batailles);
echo "\n## Sol, budget ".BUDGET_SOL." crédits\n";
duelsParCamp(TROUPES, BUDGET_SOL, 'scoreAuSol', $batailles);
duelsEntreCamps(TROUPES, BUDGET_SOL, 'scoreAuSol', $batailles);
echo "\n## Mêmes unités de part et d'autre\n";
entrainements($batailles);
echo "\n## Coûts\n";
couts();
