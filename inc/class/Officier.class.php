<?php

// The officer on the bridge: he tells the player what matters most right now.
class Officier {

    const NOMS = array(
        Camp::EMPIRE => 'Dorsay',
        Camp::REBELLION => 'Ravel',
        Camp::PIRATES => 'Thorne',
    );
    const REPOS = 'À vos ordres, capitaine.';

    public static function portrait(int $idCamp): string {
        return 'img/cabine/officier-'.Camp::VISUELS[$idCamp].'.webp';
    }

    // The sentence, with the page to open when there is something to do.
    public static function message(Joueur $joueur): array {
        foreach(Planete::listeGouvernees($joueur->id) as $ligne){
            $planete = new Planete((int) $ligne->id);
            if($planete->sousBlocus()){
                return array('texte' => $planete->nom.' est sous blocus.', 'action' => 'Voir '.$planete->nom, 'adresse' => Page::lien(Page::PLANETE).'&id_planete='.$planete->id);
            }
        }
        $mission = Mission::enCours($joueur);
        if($mission !== null){
            $infos = Mission::CATALOGUE[$mission['cle']];
            return array('texte' => $infos['objectif'].' : +'.$infos['prime'].ESPACE_INSECABLE.'cr', 'action' => 'Y aller', 'adresse' => Page::lien($infos['page']));
        }
        return array('texte' => self::REPOS, 'action' => null, 'adresse' => null);
    }

}
