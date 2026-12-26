<?php

// The box of the bridge: the last perso who acted speaks there, then the officer tells what matters most.
class Officier {

    const NOMS = array(
        Camp::EMPIRE => 'Dorsay',
        Camp::REBELLION => 'Ravel',
        Camp::PIRATES => 'Thorne',
    );
    const REPOS = 'À vos ordres, amiral.';
    // How long a perso keeps the box after his report. During a mission he keeps it until the end.
    const PAROLE_D_UN_PERSO_SECONDS = 600;

    public static function portrait(int $idCamp): string {
        return 'img/cabine/officier-'.Camp::VISUELS[$idCamp].'.webp';
    }

    // Who speaks, his sentence, the page to open when there is one, and the end of his mission if it runs.
    public static function interlocuteur(Joueur $joueur): array {
        $perso = $joueur->enTuto() ? null : self::dernierPerso($joueur);
        if($perso !== null){
            return $perso;
        }
        $officier = array('nom' => self::NOMS[$joueur->id_camp], 'portrait' => self::portrait($joueur->id_camp), 'perso' => false, 'fin' => null, 'suivi' => null);
        return array_merge($officier, self::message($joueur));
    }

    private static function dernierPerso(Joueur $joueur): ?array {
        $compteRendu = Journal::dernierCompteRendu($joueur->id);
        if($compteRendu === null){
            return null;
        }
        $perso = new Perso((int) $compteRendu->id_perso);
        // A traitor now works for somebody else: what he does there stays unknown.
        $enMission = $perso->action_diplomatie !== null && $perso->joueur->id === $joueur->id;
        $vientDeParler = strtotime($compteRendu->creato) > time() - self::PAROLE_D_UN_PERSO_SECONDS;
        if(!$enMission && !$vientDeParler){
            return null;
        }
        // A mission held up by a battle has no end to count down to.
        $decompte = $enMission && !Tools::isFinCompteRebours($perso->fin_diplomatie);
        return array(
            'nom' => $perso->nom,
            'portrait' => $perso->portrait(),
            'perso' => true,
            'fin' => $decompte ? $perso->fin_diplomatie : null,
            'suivi' => null,
            'texte' => self::sansSonNom($perso->nom, $compteRendu->message),
            'action' => 'Voir',
            'adresse' => Page::perso($perso->id),
        );
    }

    // His name already stands above his words.
    private static function sansSonNom(string $nom, string $message): string {
        $sujet = $nom.' ';
        if(!str_starts_with($message, $sujet)){
            return $message;
        }
        $suite = mb_substr($message, mb_strlen($sujet));
        return mb_strtoupper(mb_substr($suite, 0, 1)).mb_substr($suite, 1);
    }

    private static function message(Joueur $joueur): array {
        foreach(Planete::listeGouvernees($joueur->id) as $ligne){
            $planete = new Planete((int) $ligne->id);
            if($planete->sousBlocus()){
                return array('texte' => $planete->nomComplet().' est sous blocus.', 'action' => 'Voir la planète', 'adresse' => Page::planete($planete->id));
            }
        }
        $lecons = Mission::lecons($joueur);
        $numero = $joueur->enTuto() ? null : Mission::leconEnCours($lecons);
        if($numero !== null){
            $objectifs = $lecons[$numero]['objectifs'];
            $cle = array_search(false, $objectifs, true);
            $infos = Mission::CATALOGUE[$cle];
            return array(
                'texte' => $infos['objectif'].' : +'.$infos['prime'].ESPACE_INSECABLE.'cr',
                'action' => 'Y aller',
                'adresse' => Mission::adresse($joueur, $cle),
                'suivi' => $lecons[$numero]['titre'].' '.count(array_filter($objectifs)).ESPACE_INSECABLE.'/'.ESPACE_INSECABLE.count($objectifs),
            );
        }
        return array('texte' => self::REPOS, 'action' => null, 'adresse' => null);
    }

}
