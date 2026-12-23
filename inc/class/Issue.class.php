<?php

// How a mission will end, known as soon as it starts: the story told during the wait leads to it.
class Issue {

    public bool $reussie;
    public bool $repere;
    public bool $leurreRepere;
    public bool $trahison;

    public function __construct(bool $reussie, bool $repere, bool $leurreRepere, bool $trahison) {
        $this->reussie = $reussie;
        $this->repere = $repere;
        $this->leurreRepere = $leurreRepere;
        $this->trahison = $trahison;
    }

    public static function sure(): Issue {
        return new Issue(true, false, false, false);
    }

    public static function trahie(): Issue {
        return new Issue(false, false, false, true);
    }

    public static function duLeurre(bool $repere): Issue {
        return new Issue(!$repere, $repere, false, false);
    }

}
