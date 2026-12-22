<?php

// What a free character can do where he stands: one form per possible action.
class ActionPerso {

    private Perso $perso;
    private Joueur $joueur;
    private Planete $lieu;

    public function __construct(Perso $perso, Joueur $joueur) {
        $this->perso = $perso;
        $this->joueur = $joueur;
        $this->lieu = $perso->sur_planete;
    }

    public function possibles(): array {
        return array_merge(
            $this->assassinats(),
            $this->sabotages(),
            $this->vols(),
            $this->captures(),
            $this->corruptions(),
            $this->guerisons(),
            $this->diplomaties()
        );
    }

    // The ships he can board.
    public function embarquements(): array {
        $actions = array();
        if(Perso::placesLibres($this->joueur, $this->lieu) > 0){
            $bouton = $this->boutonEmbarquer('Monter dans un transport', Tuto::CLE_EMBARQUER_PERSO);
            $actions[] = $this->action(Page::EMBARQUER_PERSO, array('action' => Perso::ACTION_EMBARQUER), $bouton, 'sur '.$this->lieu->getNom());
        }
        if(in_array($this->perso->role, Perso::ROLES_A_BORD, true)){
            foreach(Vaisseau::porteursDePersos($this->lieu->id, $this->joueur->id) as $porteur){
                $champs = array('action' => Perso::ACTION_MONTER_A_BORD, 'vaisseau' => $porteur->id);
                $bouton = $this->boutonEmbarquer('Monter à bord', Tuto::CLE_MONTER.$porteur->type);
                $actions[] = $this->action(Page::EMBARQUER_PERSO, $champs, $bouton, htmlspecialchars($porteur->nom));
            }
        }
        return $actions;
    }

    private function boutonEmbarquer(string $libelle, string $cleTuto): string {
        return Vue::boutonIcone(Icone::EMBARQUER, $libelle, false, Vue::BOUTON_TONAL.' '.Vue::BOUTON_PLUS, Tuto::cible($cleTuto));
    }

    private function action(string $page, array $champs, string $bouton, string $detail): string {
        return Vue::action($page, array('perso' => $this->perso->id) + $champs, $bouton, $detail);
    }

    private function assassinats(): array {
        if(!$this->perso->peut(Perso::ROLE_ASSASSIN)){
            return array();
        }
        $actions = array();
        if($this->lieu->pnj_endurance !== null){
            $actions[] = $this->assassinatDuGouverneur();
        }
        foreach($this->ennemis() as $cible){
            $detail = $this->nomEtJoueur($cible)
                .' (chance de réussite '.Vue::pourcent($this->perso->chanceAssassinat($cible)).', en cas d\'échec : prison ou mort)';
            $bouton = Vue::boutonIcone(Icone::ASSASSIN, 'Assassiner');
            $actions[] = $this->action(Page::ASSASSINER, array('cible' => $cible->id), $bouton, $detail);
        }
        return $actions;
    }

    private function assassinatDuGouverneur(): string {
        $endurance = quantite('etoile', 'etoiles', $this->lieu->pnj_endurance);
        $reussite = Vue::pourcent($this->perso->chanceAssassinatGouverneur($this->lieu));
        $detail = 'Gouverneur de '.htmlspecialchars($this->lieu->nom).' ('.$endurance.') · réussite '.$reussite
            .', orbite gardée : −'.Vue::pourcent($this->lieu->penaliteOrbite());
        $bouton = Vue::boutonIcone(Icone::ASSASSIN, 'Assassiner', false, '', Tuto::cible(Tuto::CLE_ASSASSIN));
        return $this->action(Page::ASSASSINER_GOUVERNEUR, array(), $bouton, $detail);
    }

    private function ennemis(): array {
        $ennemis = array();
        foreach(Perso::ennemis($this->joueur, $this->lieu) as $ligne){
            $ennemis[] = new Perso($ligne->id);
        }
        return $ennemis;
    }

    private function nomEtJoueur(Perso $cible): string {
        return $cible->getNom().' de '.htmlspecialchars($cible->joueur->nom);
    }

    private function sabotages(): array {
        if(!$this->perso->peut(Perso::ROLE_SABOTEUR) || $this->lieu->raisonInattaquable($this->joueur) !== null){
            return array();
        }
        $actions = array();
        if($this->lieu->bouclier > 0){
            $actions[] = $this->sabotageDuBouclier();
        }
        foreach(Batiment::CATALOGUE as $batiment => $infos){
            $nombre = $this->lieu->nombre($batiment);
            if($nombre === 0){
                continue;
            }
            $detail = htmlspecialchars($infos['nom'].' × '.$nombre).' · réussite '.Vue::pourcent($this->perso->chanceSabotage($this->lieu));
            $bouton = Vue::boutonIcone(Icone::SABOTER, 'Saboter', false, '', Tuto::cible(Tuto::CLE_SABOTER));
            $actions[] = $this->action(Page::SABOTER, array('batiment' => $batiment), $bouton, $detail);
        }
        return $actions;
    }

    private function sabotageDuBouclier(): string {
        $detail = 'Bouclier '.$this->lieu->bouclier.' · '.Tools::dureeLisible(Perso::dureeSabotageBouclier())
            .' · réussite '.Vue::pourcent($this->perso->chanceSabotageBouclier($this->lieu)).', échec : capture';
        $bouton = Vue::boutonIcone(Icone::BOUCLIER, 'Saboter le bouclier', false, '', Tuto::cible(Tuto::CLE_SABOTER_BOUCLIER));
        return $this->action(Page::SABOTER_BOUCLIER, array(), $bouton, $detail);
    }

    private function vols(): array {
        $espion = $this->perso->peut(Perso::ROLE_INFILTRATEUR) && Technologie::vole($this->joueur);
        if(!$espion || $this->joueur->palier >= Technologie::PALIER_MAX || !$this->perso->volPossible($this->lieu)){
            return array();
        }
        $palier = $this->joueur->palier + 1;
        $detail = 'Palier '.$palier.' · réussite '.Vue::pourcent($this->perso->chanceVol($this->lieu)).', échec : prison ou mort';
        $bouton = Vue::boutonIcone(Icone::VOLER, 'Voler le palier '.$palier, false, '', Tuto::cible(Tuto::CLE_VOLER));
        return array($this->action(Page::VOLER, array(), $bouton, $detail));
    }

    private function captures(): array {
        if(!$this->perso->peutChasser()){
            return array();
        }
        $actions = array();
        if($this->joueur->tuto_agent === $this->lieu->id){
            $bouton = Vue::boutonIcone(Icone::CAPTURER, 'Capturer', false, '', Tuto::cible(Tuto::CLE_CAPTURER));
            $detail = 'Infiltrateur ennemi · prime '.Vue::prix(Perso::ROLES[Perso::ROLE_INFILTRATEUR]['prix']);
            $actions[] = $this->action(Page::CAPTURER, array('cible' => Perso::CIBLE_AGENT), $bouton, $detail);
        }
        foreach($this->ennemis() as $cible){
            if($cible->isImprisoned()){
                continue;
            }
            $detail = $this->nomEtJoueur($cible).' · prime '.Vue::prix(Perso::primeDe($cible)).', capture sûre';
            $bouton = Vue::boutonIcone(Icone::CAPTURER, 'Capturer');
            $actions[] = $this->action(Page::CAPTURER, array('cible' => $cible->id), $bouton, $detail);
        }
        return $actions;
    }

    private function corruptions(): array {
        if(!$this->perso->peut(Perso::ROLE_CORRUPTEUR)){
            return array();
        }
        $actions = array();
        foreach(Corruption::possibles($this->joueur, $this->lieu) as $genre){
            $actions[] = $this->corruption($genre);
        }
        return $actions;
    }

    private function corruption(string $genre): string {
        $infos = Corruption::CATALOGUE[$genre];
        $verrou = '';
        $condition = 'réussite '.$this->perso->chanceCorruption($this->lieu).ESPACE_INSECABLE.'%';
        if(!Corruption::estOuverte($this->joueur, $genre)){
            $verrou = ' disabled';
            $condition = 'requiert : '.Corruption::nom($infos['requiert']);
        }
        $detail = $infos['nom'].' · '.$infos['effet'].' '.Vue::prix($infos['prix']).' · '.$condition;
        $bouton = Vue::boutonIcone(Icone::CORROMPRE, $infos['nom'], false, '', $verrou);
        return $this->action(Page::CORROMPRE, array('genre' => $genre), $bouton, $detail);
    }

    private function guerisons(): array {
        if(!$this->perso->peutGuerir($this->lieu)){
            return array();
        }
        $detail = Corruption::nom($this->lieu->corruption).' · '.Vue::prix(Corruption::PRIX_GUERISON);
        return array($this->action(Page::GUERIR, array(), Vue::boutonIcone(Icone::GUERIR, 'Chasser la corruption'), $detail));
    }

    // A diplomat wins a free planet over, or calms down one of the player's own.
    private function diplomaties(): array {
        if(!$this->perso->peut(Perso::ROLE_DIPLOMATE)){
            return array();
        }
        $detail = 'sur '.$this->lieu->getNom();
        if($this->lieu->gouverneur === 0 && !$this->lieu->detruite){
            $bouton = Vue::boutonIcone(Icone::NEGOCIER, 'Faire de la diplomatie', false, '', Tuto::cible(Tuto::CLE_NEGOCIER));
            return array($this->action(Page::FAIRE_DIPLOMATIE, array('action' => Perso::ACTION_CONQUETE), $bouton, $detail));
        }
        if($this->lieu->gouverneur === $this->joueur->id && $this->lieu->perc_revolte > 0){
            $bouton = Vue::boutonIcone(Icone::APAISER, 'Apaiser la révolte', false, Vue::BOUTON_TONAL);
            return array($this->action(Page::FAIRE_DIPLOMATIE, array('action' => Perso::ACTION_APAISER), $bouton, $detail));
        }
        return array();
    }

}
