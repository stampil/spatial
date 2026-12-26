<?php

// What the window before a battle and the one after it show: a picture, a sentence, and the forces of each side.
class EcranDeBataille {

    const VOLET_FORCES = 'forces-';
    const VOLET_DEROULE = 'deroule';

    const ILLUSTRATIONS = array(
        Affrontement::ESPACE => 'combat',
        Affrontement::SOL => 'combat-terrestre',
    );
    const ARMEES = array(
        Affrontement::ESPACE => array('nom' => 'La flotte', 'affronte' => 'affronte la flotte', 'gagne' => 'est victorieuse'),
        Affrontement::SOL => array('nom' => 'Les troupes', 'affronte' => 'affrontent les troupes', 'gagne' => 'sont victorieuses'),
    );
    const ISSUES = array(
        Combat::ISSUE_VICTOIRE => 'Victoire',
        Combat::ISSUE_DEFAITE => 'Défaite',
        Combat::ISSUE_RETRAITE => 'Retraite',
        Combat::ISSUE_EGALITE => 'Égalité',
    );
    const PERCENT = 100;

    public string $titre;
    public string $image;
    public ?int $idCamp = null;
    public string $annonce;
    public string $recit;
    public bool $enAttente;
    public bool $simulee = false;
    public array $forces = array();
    public array $etapes = array();
    public ?int $idPlanete = null;

    private function __construct(string $titre, string $image, bool $enAttente) {
        $this->titre = $titre;
        $this->image = $image;
        $this->enAttente = $enAttente;
    }

    // Before the battle: both sides are whole, and the colour is the one of the enemy.
    public static function avant(string $titre, string $lieu, array $combat, bool $simulee): EcranDeBataille {
        $bataille = new EcranDeBataille($titre, Vue::fichierFond(self::ILLUSTRATIONS[$lieu]), true);
        $bataille->simulee = $simulee;
        $moi = $combat['gauche'];
        $adversaire = Combat::ADVERSAIRE[$moi];
        $bataille->idCamp = $combat['camps'][$adversaire]['id_camp'];
        $bataille->annonce = elider(self::armee($lieu, $combat, $moi).' '.self::ARMEES[$lieu]['affronte'].' '.self::possesseur($combat, $adversaire).'.');
        foreach(array($moi, $adversaire) as $cote){
            $bataille->forces[$cote] = self::forces($combat, $cote, $combat['initial'][$cote], array());
        }
        $bataille->recit = self::nombreDUnites($bataille->forces[$moi]).' contre '.self::nombreDUnites($bataille->forces[$adversaire]).'.';
        return $bataille;
    }

    // After it: the colour is the one of the winner, and each side shows what it lost.
    public static function apres(array $rapport): EcranDeBataille {
        $combat = $rapport['combat'];
        $lieu = $rapport['lieu'];
        $bataille = new EcranDeBataille($rapport['titre'], $rapport['illustration_finale'] ?? Vue::fichierFond(self::ILLUSTRATIONS[$lieu]), false);
        $bataille->simulee = $rapport['entrainement'];
        $bataille->recit = $rapport['bilan'];
        $bataille->etapes = self::raconter($rapport);
        $bataille->idPlanete = $rapport['id_planete'];
        $fin = end($rapport['etapes']);
        $moi = $combat['gauche'];
        $adversaire = Combat::ADVERSAIRE[$moi];
        $bataille->forces[$moi] = self::forces($combat, $moi, $fin['etat'][$moi], $rapport['pertes'][$moi]);
        if(isset($rapport['defense'])){
            $bataille->raconterLeBombardement($rapport['defense'], $fin['valeurs'], $combat['camps'][$moi]['id_camp']);
            return $bataille;
        }
        $bataille->forces[$adversaire] = self::forces($combat, $adversaire, $fin['etat'][$adversaire], $rapport['pertes'][$adversaire]);
        $bataille->annonce = 'Aucun vainqueur.';
        $vainqueur = array_search(Combat::ISSUE_VICTOIRE, $combat['issue'], true);
        if($vainqueur !== false){
            $bataille->idCamp = $combat['camps'][$vainqueur]['id_camp'];
            $bataille->annonce = elider(self::armee($lieu, $combat, $vainqueur).' '.self::ARMEES[$lieu]['gagne'].'.');
        }
        return $bataille;
    }

    // No ship faces the bombers: the other side is the defence of the planet, and their shields stay down.
    private function raconterLeBombardement(array $defense, array $restant, int $idCampAttaquant): void {
        foreach(array_keys($this->forces[Combat::ATTAQUANT]['unites']) as $rang){
            $this->forces[Combat::ATTAQUANT]['unites'][$rang]['bouclier'] = null;
        }
        $barres = array();
        foreach($defense['barres'] as $barre){
            if($barre['maximum'] > 0){
                $barres[] = array('nom' => $barre['nom'], 'valeur' => $restant[$barre['cle']], 'maximum' => $barre['maximum']);
            }
        }
        $this->forces[Combat::DEFENSEUR] = array('nom' => $defense['nom'], 'id_camp' => $defense['id_camp'], 'issue' => null, 'heros' => array(), 'unites' => array(), 'barres' => $barres);
        $detruite = array_sum($restant) === 0;
        $this->idCamp = $detruite ? $idCampAttaquant : $defense['id_camp'];
        $this->annonce = $detruite ? 'La défense est détruite.' : 'La défense tient encore.';
    }

    // The turns that changed something: what broke down, then what each side lost.
    private static function raconter(array $rapport): array {
        $recit = array();
        $dejaPerdues = array();
        foreach($rapport['etapes'] as $etape){
            $notes = $etape['notes'] ?? array($etape['texte']);
            if(isset($etape['notes'])){
                foreach($etape['pertes'] as $cote => $pertes){
                    $chutes = self::nouvellesPertes($rapport['combat']['noms'], $pertes, $dejaPerdues[$cote] ?? array());
                    if($chutes !== ''){
                        $notes[] = $rapport['combat']['camps'][$cote]['nom'].' : '.$chutes;
                    }
                }
                $dejaPerdues = $etape['pertes'];
            }
            if(count($notes) > 0){
                $recit[] = array('phase' => $etape['phase'], 'notes' => $notes);
            }
        }
        return $recit;
    }

    private static function nouvellesPertes(array $noms, array $pertes, array $dejaPerdues): string {
        $chutes = array();
        foreach($pertes as $type => $nombre){
            $nouvelles = $nombre - ($dejaPerdues[$type] ?? 0);
            if($nouvelles > 0){
                $chutes[] = $noms[$type].' −'.$nouvelles;
            }
        }
        return implode(', ', $chutes);
    }

    private static function armee(string $lieu, array $combat, string $cote): string {
        return self::ARMEES[$lieu]['nom'].' '.self::possesseur($combat, $cote);
    }

    // Two pirates can fight each other: only their names tell them apart.
    private static function possesseur(array $combat, string $cote): string {
        $camp = $combat['camps'][$cote];
        if($camp['id_camp'] === $combat['camps'][Combat::ADVERSAIRE[$cote]]['id_camp']){
            return 'de '.$camp['nom'];
        }
        return Camp::du($camp['id_camp']);
    }

    private static function nombreDUnites(array $forces): string {
        return quantite('unite', 'unites', array_sum(array_column($forces['unites'], 'reste')));
    }

    private static function forces(array $combat, string $cote, array $etat, array $pertes): array {
        $camp = $combat['camps'][$cote];
        $unites = array();
        foreach($camp['visuels'] as $type => $visuel){
            $reste = $etat[$type]['nombre'] ?? 0;
            $perdues = $pertes[$type] ?? 0;
            $engagees = max($combat['initial'][$cote][$type]['nombre'] ?? 0, $reste + $perdues);
            if($engagees === 0){
                continue;
            }
            $abimee = $reste > 0 && Vaisseau::estAbime($etat[$type]);
            $unites[] = array(
                'nom' => $combat['noms'][$type],
                'visuel' => $abimee ? $camp['visuelsAbimes'][$type] : $visuel,
                'reste' => $reste,
                'perdues' => $perdues,
                'parties' => $engagees - $reste - $perdues,
                'vie' => $reste > 0 ? self::part($etat[$type]['vie'], $etat[$type]['maximum']) : 0,
                'bouclier' => $reste > 0 && isset($etat[$type]['bouclier']) ? self::part($etat[$type]['bouclier'], $etat[$type]['bouclierMaximum']) : null,
            );
        }
        $issue = $combat['issue'][$cote] ?? null;
        return array('nom' => $camp['nom'], 'id_camp' => $camp['id_camp'], 'issue' => $issue === null ? null : self::ISSUES[$issue], 'heros' => $camp['heros'], 'unites' => $unites, 'barres' => array());
    }

    // Null for the units that never had any: ground troops carry no shield.
    private static function part(int $valeur, int $maximum): ?int {
        return $maximum === 0 ? null : intdiv($valeur * self::PERCENT, $maximum);
    }

}
