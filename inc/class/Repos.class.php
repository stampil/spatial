<?php

// The crews mend their ships at rest for free: a tenth of the hull every two hours beside a yard, every thirty hours anywhere else.
class Repos {

    const PARTS_DE_COQUE = 10;
    const HEURES_AU_CHANTIER = 2;
    const HEURES_AILLEURS = 30;

    public static function reparer(Joueur $joueur): void {
        if($joueur->repos_maj === null){
            $joueur->daterLeRepos(Tools::now());
            return;
        }
        $depuis = strtotime($joueur->repos_maj);
        $partsAuChantier = self::passages($depuis, self::HEURES_AU_CHANTIER);
        $partsAilleurs = self::passages($depuis, self::HEURES_AILLEURS);
        if($partsAuChantier < 1 || !$joueur->daterLeRepos(Tools::now())){
            return;
        }
        $colonies = array();
        foreach(Planete::coloniesDe($joueur->id) as $colonie){
            $colonies[$colonie->id] = $colonie;
        }
        foreach(self::abimes($joueur) as $vaisseau){
            $parts = $partsAilleurs;
            if(self::estAuChantier($vaisseau, $colonies[(int) $vaisseau->id_planete] ?? null)){
                $parts = $partsAuChantier;
            }
            if($parts > 0){
                $partDeCoque = (int) ceil(Vaisseau::vieMaxDe($vaisseau) / self::PARTS_DE_COQUE);
                Vaisseau::rendreDeLaCoque((int) $vaisseau->id, $parts * $partDeCoque);
            }
        }
    }

    // How many repairs went by: they fall at fixed moments, so visiting more often gives no more of them.
    private static function passages(int $depuis, int $heures): int {
        $periode = dureeDuJeu($heures * Planete::SECONDS_PER_HOUR);
        return intdiv(time(), $periode) - intdiv($depuis, $periode);
    }

    private static function abimes(Joueur $joueur): array {
        $query = "SELECT id, id_joueur, id_planete, type, degats
            FROM vaisseau
            WHERE id_joueur=? AND degats>0 AND arrivee IS NULL AND id NOT IN (SELECT id_vaisseau FROM production WHERE id_vaisseau IS NOT NULL)";
        return MyPDO::getInstance()->query($query,$joueur->id);
    }

    private static function estAuChantier(object $vaisseau, ?Planete $colonie): bool {
        return $colonie !== null && $colonie->nombre(Vaisseau::CATALOGUE[$vaisseau->type]['usine']) > 0;
    }

}
