<?php

// The « Ordres de bataille » panel. Each key holds a radio button: the form works without any script.
class PanneauOrdres {

    const CAMP_VISE = array(Camp::PIRATES => Camp::REBELLION, Camp::EMPIRE => Camp::REBELLION, Camp::REBELLION => Camp::EMPIRE);
    // Where each target stands on the picture of the ship, in percent of its width and of its height.
    const POINTS = array(
        Camp::EMPIRE => array(Bataille::ARMES => '57 46', Bataille::BOUCLIERS => '62 19.5', Bataille::HANGAR => '62 61', Bataille::MOTEURS => '92 36'),
        Camp::REBELLION => array(Bataille::ARMES => '64.5 42', Bataille::BOUCLIERS => '68 18', Bataille::HANGAR => '42 68.5', Bataille::MOTEURS => '89.5 43'),
    );
    // The leader line reaches the side of the ship at the height of its key, then runs on under it.
    const TRAITS = array(Bataille::ARMES => '0 30H-400', Bataille::BOUCLIERS => '100 30H500', Bataille::HANGAR => '0 70H-400', Bataille::MOTEURS => '100 70H500');
    const FORMATIONS = array(
        Ordres::A_DISTANCE => array(
            'tirs' => 'M14 7H41M14 20H41M14 33H41',
            'allies' => 'M3 3L13 7L3 11zM3 16L13 20L3 24zM3 29L13 33L3 37z',
            'ennemis' => 'M43 3h8v8h-8zM43 16h8v8h-8zM43 29h8v8h-8z',
        ),
        Ordres::ENCERCLER => array(
            'tirs' => 'M12 7L24 16M12 33L24 24M44 7L32 16M44 33L32 24',
            'allies' => 'M6.2-1.1L12.1 7.9L1.6 5.4zM1.6 34.6L12.1 32.1L6.2 41.1zM54.4 5.4L43.9 7.9L49.8-1.1zM49.8 41.1L43.9 32.1L54.4 34.6z',
            'ennemis' => 'M24 16h8v8h-8z',
        ),
    );
    const SOLDATS = 3;
    const TAILLE_ICONE = 20;

    private array $donnes;
    private int $campVise;

    public function __construct(Joueur $joueur) {
        $this->donnes = Ordres::tousDe($joueur);
        $this->campVise = self::CAMP_VISE[$joueur->id_camp];
    }

    private function choix(string $champ, int|string $valeur, string $contenu): string {
        $coche = $valeur === $this->donnes[$champ] ? ' checked' : '';
        return '<label class="choix"><input type="radio" class="choix__case" name="'.$champ.'" value="'.$valeur.'"'.$coche.' />'.$contenu.'</label>';
    }

    public function postures(string $champ, array $postures): string {
        $html = '';
        foreach($postures as $cle => $posture){
            $perte = $posture['perte'] === '' ? '' : '<span class="touche__perte">'.$posture['perte'].'</span>';
            $html .= $this->choix($champ, $cle, '<span class="touche">'
                .'<span class="touche__nom">'.Icone::html($posture['icone'], self::TAILLE_ICONE).$posture['nom'].'</span>'
                .'<span class="touche__effets"><span class="touche__gain">'.$posture['gain'].'</span>'.$perte.'</span></span>');
        }
        return $html;
    }

    private function toucheExpliquee(array $infos): string {
        return '<span class="touche__nom">'.$infos['nom'].'</span><span class="touche__effet">'.$infos['effet'].'</span>';
    }

    public function vaisseau(): string {
        return '<img src="'.Vue::cheminVaisseau(Vaisseau::CUIRASSE, $this->campVise).'" alt="" class="vise__vaisseau" />';
    }

    public function cibles(): string {
        $html = '';
        foreach(Ordres::CIBLES as $cle => $cible){
            $point = self::POINTS[$this->campVise][$cle];
            $html .= $this->choix('cible', $cle, '<svg class="repere" viewBox="0 0 100 100" aria-hidden="true">'
                .'<path class="repere__trait" d="M'.$point.'L'.self::TRAITS[$cle].'"/>'
                .'<g transform="translate('.$point.')"><circle class="repere__prise" r="8"/><circle class="repere__point" r="1.7"/>'
                .'<path class="repere__viseur" d="M-7-3.3V-7h3.7M3.3-7H7v3.7M7 3.3V7H3.3M-3.3 7H-7V3.3"/></g></svg>'
                .'<span class="touche touche--'.$cle.'">'.$this->toucheExpliquee($cible).'</span>');
        }
        return $html;
    }

    public function formations(): string {
        $html = '';
        foreach(Ordres::FORMATIONS as $cle => $formation){
            $dessin = self::FORMATIONS[$cle];
            $html .= $this->choix('formation', $cle, '<span class="touche touche--formation">'
                .'<svg class="formation" viewBox="0 -2 56 44" aria-hidden="true"><path class="formation__tirs" d="'.$dessin['tirs'].'"/>'
                .'<path class="formation__allies" d="'.$dessin['allies'].'"/><path class="formation__ennemis" d="'.$dessin['ennemis'].'"/></svg>'
                .'<span>'.$this->toucheExpliquee($formation).'</span></span>');
        }
        return $html;
    }

    public function crans(string $champ): string {
        $html = '';
        foreach(Ordres::RETRAITES as $pertes => $phrase){
            $cran = $pertes === Ordres::JAMAIS ? $phrase : $pertes.' %';
            $html .= $this->choix($champ, $pertes, '<span class="cran">'.$cran.'</span><span class="cran__phrase">'.$phrase.'</span>');
        }
        return $html;
    }

    public function ciblesAuSol(): string {
        $scenes = array(
            Ordres::CHACUN_SA_CIBLE => '<span class="proie__phrase">Chaque arme vise ce qu\'elle abat le mieux</span>',
            Assaut::INFANTERIE => str_repeat($this->proie(Vue::cheminVaisseau(Vaisseau::TROUPE, $this->campVise), 'proie__soldat'), self::SOLDATS),
            Assaut::VEHICULES => $this->proie(Vue::cheminVaisseau(Vaisseau::CHAR_LOURD, $this->campVise), 'proie__engin'),
            Assaut::STRUCTURES => $this->proie(Vue::cheminBatiment(Assaut::TOURELLE_CHAR), 'proie__engin'),
        );
        $html = '';
        foreach(Ordres::CIBLES_AU_SOL as $cle => $nom){
            $viseur = $cle === Ordres::CHACUN_SA_CIBLE ? '' : '<svg class="proie__viseur" viewBox="0 0 40 40" aria-hidden="true"><path d="M3 12V3h9M28 3h9v9M37 28v9h-9M12 37H3v-9"/></svg>';
            $html .= $this->choix('sol_cible', $cle, '<span class="proie">'.$scenes[$cle].$viseur.'</span><span class="touche touche--nom">'.$nom.'</span>');
        }
        return $html;
    }

    private function proie(string $chemin, string $classe): string {
        return '<img src="'.$chemin.'" alt="" class="'.$classe.'" />';
    }

}
