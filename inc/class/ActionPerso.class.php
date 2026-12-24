<?php

// What a free character can do where he stands: one form per possible action.
class ActionPerso {

    const CHAMP_LEURRE = 'leurre';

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
            $this->sauvetages(),
            $this->soulevements(),
            $this->diplomaties(),
            $this->reconnaissances()
        );
    }

    // The ships he can board.
    public function embarquements(): array {
        $actions = array();
        $champs = array('action' => Perso::ACTION_EMBARQUER);
        if(Perso::placesLibres($this->joueur, $this->lieu) > 0){
            $bouton = $this->boutonEmbarquer('Monter dans un transport', Tuto::cible(Tuto::CLE_EMBARQUER_PERSO));
            $actions[] = $this->action(Page::EMBARQUER_PERSO, $champs, $bouton, 'sur '.$this->lieu->getNom());
        }
        else{
            $bouton = $this->boutonEmbarquer('Monter dans un transport', ' disabled');
            $actions[] = $this->action(Page::EMBARQUER_PERSO, $champs, $bouton, 'Aucune place libre sur '.$this->lieu->getNom());
        }
        if(in_array($this->perso->role, Perso::ROLES_A_BORD, true)){
            foreach(Vaisseau::porteursDePersos($this->lieu->id, $this->joueur->id) as $porteur){
                $champs = array('action' => Perso::ACTION_MONTER_A_BORD, 'vaisseau' => $porteur->id);
                $bouton = $this->boutonEmbarquer('Monter à bord', Tuto::cible(Tuto::CLE_MONTER.$porteur->type));
                $actions[] = $this->action(Page::EMBARQUER_PERSO, $champs, $bouton, htmlspecialchars($porteur->nom));
            }
        }
        return $actions;
    }

    private function boutonEmbarquer(string $libelle, string $attributs): string {
        return Vue::boutonTexte(Icone::EMBARQUER, $libelle, Vue::BOUTON_TONAL, $attributs);
    }

    private function action(string $page, array $champs, string $bouton, string $detail): string {
        return Vue::action($page, array('perso' => $this->perso->id) + $champs, $bouton, $detail);
    }

    // A mission the guards may spoil: the decoy chosen on the page goes with it.
    private function mission(string $page, array $champs, string $bouton, string $detail, int $chance): string {
        $infiltration = $this->perso->infiltration();
        if($this->perso->leurre !== null){
            $champs[self::CHAMP_LEURRE] = $this->perso->leurre->id;
        }
        $detail .= ' · réussite '.Vue::pourcent($infiltration->chanceReussite($chance)).', repéré '.Vue::pourcent($infiltration->chanceReperage());
        return $this->action($page, $champs, $bouton, $detail);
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
            $bouton = Vue::boutonTexte(Icone::ASSASSIN, 'Assassiner');
            $chance = $this->perso->chanceAssassinat($cible);
            $actions[] = $this->mission(Page::ASSASSINER, array('cible' => $cible->id), $bouton, $this->nomEtJoueur($cible), $chance);
        }
        return $actions;
    }

    private function assassinatDuGouverneur(): string {
        $endurance = quantite('etoile', 'etoiles', $this->lieu->pnj_endurance);
        $detail = 'Gouverneur de '.htmlspecialchars($this->lieu->nom).' ('.$endurance.')';
        $bouton = Vue::boutonTexte(Icone::ASSASSIN, 'Assassiner', '', Tuto::cible(Tuto::CLE_ASSASSIN));
        return $this->mission(Page::ASSASSINER_GOUVERNEUR, array(), $bouton, $detail, $this->perso->chanceAssassinatGouverneur($this->lieu));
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
            $detail = htmlspecialchars($infos['nom'].' × '.$nombre);
            $bouton = Vue::boutonTexte(Icone::SABOTER, 'Saboter', '', Tuto::cible(Tuto::CLE_SABOTER));
            $actions[] = $this->mission(Page::SABOTER, array('batiment' => $batiment), $bouton, $detail, $this->perso->chanceInfiltration());
        }
        return $actions;
    }

    private function sabotageDuBouclier(): string {
        $detail = 'Bouclier '.$this->lieu->bouclier.' · '.Tools::dureeLisible(Perso::dureeSabotageBouclier());
        $bouton = Vue::boutonTexte(Icone::BOUCLIER, 'Saboter le bouclier', '', Tuto::cible(Tuto::CLE_SABOTER_BOUCLIER));
        return $this->mission(Page::SABOTER_BOUCLIER, array(), $bouton, $detail, $this->perso->chanceSabotageBouclier());
    }

    private function vols(): array {
        $espion = $this->perso->peut(Perso::ROLE_INFILTRATEUR) && Technologie::vole($this->joueur);
        if(!$espion || $this->joueur->palier >= Technologie::PALIER_MAX || !$this->perso->volPossible($this->lieu)){
            return array();
        }
        $palier = $this->joueur->palier + 1;
        $bouton = Vue::boutonTexte(Icone::VOLER, 'Voler le palier '.$palier, '', Tuto::cible(Tuto::CLE_VOLER));
        return array($this->mission(Page::VOLER, array(), $bouton, 'Palier '.$palier, $this->perso->chanceInfiltration()));
    }

    private function captures(): array {
        if(!$this->perso->peutChasser()){
            return array();
        }
        $actions = array();
        if($this->joueur->tuto_agent === $this->lieu->id){
            $bouton = Vue::boutonTexte(Icone::CAPTURER, 'Capturer', '', Tuto::cible(Tuto::CLE_CAPTURER));
            $detail = 'Infiltrateur ennemi · prime '.Vue::prix(Perso::ROLES[Perso::ROLE_INFILTRATEUR]['prix']);
            $actions[] = $this->action(Page::CAPTURER, array('cible' => Perso::CIBLE_AGENT), $bouton, $detail);
        }
        foreach($this->ennemis() as $cible){
            if($cible->isImprisoned()){
                continue;
            }
            $detail = $this->nomEtJoueur($cible).' · prime '.Vue::prix(Perso::primeDe($cible)).', capture sûre';
            $bouton = Vue::boutonTexte(Icone::CAPTURER, 'Capturer');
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
        $champs = array('genre' => $genre);
        $detail = $infos['nom'].' · '.$infos['effet'].' '.Vue::prix($infos['prix']);
        if(!Corruption::estOuverte($this->joueur, $genre)){
            $bouton = Vue::boutonTexte(Icone::CORROMPRE, $infos['nom'], '', ' disabled');
            return $this->action(Page::CORROMPRE, $champs, $bouton, $detail.' · requiert : '.Corruption::nom($infos['requiert']));
        }
        $bouton = Vue::boutonTexte(Icone::CORROMPRE, $infos['nom']);
        return $this->mission(Page::CORROMPRE, $champs, $bouton, $detail, $this->perso->chanceInfiltration());
    }

    private function guerisons(): array {
        if(!$this->perso->peutGuerir($this->lieu)){
            return array();
        }
        $detail = Corruption::nom($this->lieu->corruption).' · '.Vue::prix(Corruption::PRIX_GUERISON);
        return array($this->action(Page::GUERIR, array(), Vue::boutonTexte(Icone::GUERIR, 'Chasser la corruption'), $detail));
    }

    private function sauvetages(): array {
        if(!$this->perso->peut(Perso::ROLE_SABOTEUR)){
            return array();
        }
        $actions = array();
        foreach(Perso::prisonniers($this->joueur, $this->lieu) as $prisonnier){
            $bouton = Vue::boutonTexte(Icone::PERSOS, 'Libérer');
            $champs = array('cible' => $prisonnier->id);
            $actions[] = $this->mission(Page::SAUVER, $champs, $bouton, $this->nomEtJoueur($prisonnier), $this->perso->chanceInfiltration());
        }
        return $actions;
    }

    private function soulevements(): array {
        if(!$this->perso->peut(Perso::ROLE_DIPLOMATE) || !$this->perso->peutSoulever($this->lieu)){
            return array();
        }
        $detail = 'Révolte +'.Vue::pourcent(Planete::POINTS_PAR_TROUPE).' · '.Tools::dureeLisible(Perso::dureeSoulevement());
        $bouton = Vue::boutonTexte(Icone::REVOLTE, 'Soulever la population');
        return array($this->mission(Page::SOULEVER, array(), $bouton, $detail, $this->perso->chanceSoulevement($this->lieu)));
    }

    private function reconnaissances(): array {
        if(!$this->perso->peutReconnaitre($this->lieu)){
            return array();
        }
        $bouton = Vue::boutonTexte(Icone::RECONNAITRE, 'Reconnaître', Vue::BOUTON_TONAL);
        return array($this->mission(Page::RECONNAITRE, array(), $bouton, 'sur '.$this->lieu->getNom(), Chance::MAX));
    }

    // Who draws the guards away during the next mission.
    public function choixDuLeurre(): string {
        $leurres = $this->perso->leurresPossibles();
        if(count($leurres) === 0 || !$this->perso->infiltration()->estGardee()){
            return '';
        }
        $puces = Vue::puce(Page::perso($this->perso->id), 'Sans leurre', $this->perso->leurre === null);
        foreach($leurres as $leurre){
            $lien = Page::lien(Page::PERSO, array('id' => $this->perso->id, self::CHAMP_LEURRE => $leurre->id));
            $puces .= Vue::puce($lien, 'Leurre : '.$leurre->nom, $this->perso->leurre !== null && $this->perso->leurre->id === $leurre->id);
        }
        return '<div class="puces">'.$puces.'</div>';
    }

    // A diplomat wins a free planet over, or calms down one of the player's own.
    private function diplomaties(): array {
        if(!$this->perso->peut(Perso::ROLE_DIPLOMATE)){
            return array();
        }
        if($this->lieu->gouverneur === 0 && !$this->lieu->detruite){
            $detail = $this->detailDeDiplomatie(Perso::ACTION_CONQUETE);
            $bouton = Vue::boutonTexte(Icone::NEGOCIER, 'Faire de la diplomatie', '', Tuto::cible(Tuto::CLE_NEGOCIER));
            return array($this->action(Page::FAIRE_DIPLOMATIE, array('action' => Perso::ACTION_CONQUETE), $bouton, $detail));
        }
        if($this->lieu->gouverneur === $this->joueur->id && $this->lieu->perc_revolte > 0){
            $detail = $this->detailDeDiplomatie(Perso::ACTION_APAISER);
            $bouton = Vue::boutonTexte(Icone::APAISER, 'Apaiser la révolte', Vue::BOUTON_TONAL);
            return array($this->action(Page::FAIRE_DIPLOMATIE, array('action' => Perso::ACTION_APAISER), $bouton, $detail));
        }
        return array();
    }

    private function detailDeDiplomatie(int $action): string {
        return 'sur '.$this->lieu->getNom().' · réussite '.Vue::pourcent($this->perso->chanceDiplomatie($action));
    }

}
