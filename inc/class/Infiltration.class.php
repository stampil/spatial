<?php

// An agent, and the decoy he may bring, against those who watch a planet over: its garrison and the fleet in its orbit.
class Infiltration {

    const DETECTION_DE_LA_GARNISON = 20;
    const DETECTION_DE_LA_FLOTTE = 12;
    const SCORE_DU_COMMANDANT = 100;
    const PART_DU_COMMANDANT_POURCENT = 35;
    const AVANTAGE_DE_L_AGENT = 1;

    private Perso $agent;
    private ?Perso $leurre;
    private array $gardes;

    public function __construct(Perso $agent, ?Perso $leurre, Planete $planete) {
        $this->agent = $agent;
        $this->leurre = $leurre;
        $this->gardes = self::gardes($agent->joueur, $planete);
    }

    private static function gardes(Joueur $joueur, Planete $planete): array {
        if(!self::estSurveillee($joueur, $planete)){
            return array();
        }
        $gouverneur = $planete->gouverneur === 0 ? null : new Joueur($planete->gouverneur);
        $gardes = array();
        if($planete->garnison() > 0){
            $commandee = $gouverneur !== null && Perso::commandeLesTroupes($gouverneur, $planete);
            $gardes[] = self::garde(self::DETECTION_DE_LA_GARNISON, $commandee);
        }
        if(array_sum(Combat::defenseurs($planete)) > 0){
            $commandee = $gouverneur !== null && Perso::commandeLaFlotte($gouverneur, $planete);
            $gardes[] = self::garde(self::DETECTION_DE_LA_FLOTTE, $commandee);
        }
        return $gardes;
    }

    // A free people watches nobody, and nobody is watched at home or among allies.
    private static function estSurveillee(Joueur $joueur, Planete $planete): bool {
        if($planete->id_camp === null && $planete->pnj_endurance === null){
            return false;
        }
        return !$planete->estAmieDe($joueur);
    }

    private static function garde(int $detection, bool $commandee): array {
        if($commandee){
            $detection += intdiv(self::SCORE_DU_COMMANDANT * self::PART_DU_COMMANDANT_POURCENT, Chance::MAX);
        }
        return array('detection' => $detection, 'commandee' => $commandee);
    }

    public function estGardee(): bool {
        return count($this->gardes) > 0;
    }

    private function chanceDEtreRepere(array $garde): int {
        return Chance::pourcent(Chance::REPERAGE, $this->agent->scoreDeForce() + self::AVANTAGE_DE_L_AGENT - $garde['detection']);
    }

    private function chanceDeDetourner(array $garde): int {
        if($this->leurre === null){
            return 0;
        }
        return Chance::pourcent(Chance::LEURRE, $this->leurre->scoreDeForce() - $garde['detection']);
    }

    // The decoy keeps drawing the guards away until one of them sees through him.
    public function chanceReperage(): int {
        $cacheParLeLeurre = 1.0;
        $aDecouvert = 0.0;
        foreach($this->gardes as $garde){
            $detournee = $this->chanceDeDetourner($garde) / Chance::MAX;
            $passe = 1 - $this->chanceDEtreRepere($garde) / Chance::MAX;
            $aDecouvert = ($aDecouvert + $cacheParLeLeurre * (1 - $detournee)) * $passe;
            $cacheParLeLeurre *= $detournee;
        }
        return (int) round((1 - $cacheParLeLeurre - $aDecouvert) * Chance::MAX);
    }

    // A disloyal agent only sells himself where there is an enemy to buy him.
    private function risqueDeTrahison(): int {
        return $this->estGardee() ? $this->agent->risqueDeTrahir() : 0;
    }

    // The odds of the mission itself, once past the guards and the temptation to betray.
    public function chanceReussite(int $chance): int {
        $fidele = (Chance::MAX - $this->risqueDeTrahison()) / Chance::MAX;
        $inapercu = (Chance::MAX - $this->chanceReperage()) / Chance::MAX;
        return (int) round($chance * $fidele * $inapercu);
    }

    public function chanceDeFuir(): int {
        $commandees = array_filter($this->gardes, fn($garde) => $garde['commandee']);
        $adversaire = count($commandees) > 0 ? self::SCORE_DU_COMMANDANT : 0;
        return Chance::pourcent(Chance::FUITE, $this->agent->scoreDeForce() - $adversaire);
    }

    public function tirer(int $chance): Issue {
        if(Chance::tirer($this->risqueDeTrahison())){
            return Issue::trahie();
        }
        $leurreEnPlace = $this->leurre !== null;
        $leurreRepere = false;
        foreach($this->gardes as $garde){
            if($leurreEnPlace && Chance::tirer($this->chanceDeDetourner($garde))){
                continue;
            }
            if($leurreEnPlace){
                $leurreEnPlace = false;
                $leurreRepere = true;
            }
            if(Chance::tirer($this->chanceDEtreRepere($garde))){
                return new Issue(false, true, $leurreRepere, false);
            }
        }
        return new Issue(Chance::tirer($chance), false, $leurreRepere, false);
    }

}
