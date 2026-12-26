<?php

// What leaves and from where, as a link « Voyager » or a unit dragged to another planet tells it.
class Depart {

    const DEJA_PARTI = 'Ces unités ne sont plus là.';

    public readonly int $planete;
    public readonly array $nombres;
    public readonly array $flottes;
    public readonly ?int $vaisseau;
    public readonly string $libelle;
    private readonly Joueur $joueur;
    private readonly ?Perso $perso;

    private function __construct(Joueur $joueur, int $planete, string $libelle, array $nombres, array $flottes = array(), ?int $vaisseau = null, ?Perso $perso = null) {
        $this->joueur = $joueur;
        $this->planete = $planete;
        $this->libelle = $libelle;
        $this->nombres = $nombres;
        $this->flottes = $flottes;
        $this->vaisseau = $vaisseau;
        $this->perso = $perso;
    }

    // Null when the request holds no order, or an order about what the player does not have.
    public static function lire(Joueur $joueur, array $requete): ?Depart {
        if(!isset($requete['ordre'])){
            return null;
        }
        $planete = (int) $requete['ordre'];
        if(isset($requete['vaisseau'])){
            return self::duVaisseau($joueur, $planete, (int) $requete['vaisseau']);
        }
        if(isset($requete['flotte'])){
            $flotte = new Flotte((int) $requete['flotte']);
            return $flotte->id_joueur === $joueur->id ? new Depart($joueur, $planete, $flotte->nom, array(), array($flotte->id)) : null;
        }
        if(isset($requete['perso'])){
            $perso = new Perso((int) $requete['perso']);
            return $perso->joueur->id === $joueur->id ? self::duPerso($joueur, $planete, $perso) : null;
        }
        if(isset($requete['type']) && is_string($requete['type']) && isset(Vaisseau::CATALOGUE[$requete['type']])){
            $nombre = max(1, (int) ($requete['nombre'] ?? 1));
            return new Depart($joueur, $planete, $nombre.' × '.Vaisseau::CATALOGUE[$requete['type']]['nom'], array($requete['type'] => $nombre));
        }
        return null;
    }

    // What can go to a planet from here and there: the fleets at rest, then one scout, which is enough to report on it.
    public static function vers(Joueur $joueur, Planete $destination): array {
        $flottes = array();
        foreach(Flotte::auReposParPlanete($joueur->id) as $idPlanete => $surPlace){
            foreach($surPlace as $flotte){
                $flottes[] = array('ordre' => $idPlanete, 'flotte' => $flotte->id);
            }
        }
        $eclaireurs = array();
        foreach(Vaisseau::posees($joueur->id) as $idPlanete => $nombres){
            if(isset($nombres[Vaisseau::RECONNAISSANCE])){
                $eclaireurs[] = array('ordre' => $idPlanete, 'type' => Vaisseau::RECONNAISSANCE);
            }
        }
        $premierEclaireur = array_slice(self::parArrivee($joueur, $destination, $eclaireurs), 0, 1);
        return array_merge(self::parArrivee($joueur, $destination, $flottes), $premierEclaireur);
    }

    // The orders that can be given, the first to arrive on top.
    private static function parArrivee(Joueur $joueur, Planete $destination, array $ordres): array {
        $envois = array();
        foreach($ordres as $ordre){
            $depart = self::lire($joueur, $ordre);
            $apercu = $depart->apercu($destination);
            if(!isset($apercu['refus'])){
                $envois[] = array('ordre' => $ordre, 'depart' => $depart, 'secondes' => $apercu['secondes']);
            }
        }
        usort($envois, fn(array $un, array $deux): int => $un['secondes'] <=> $deux['secondes']);
        return $envois;
    }

    public function types(): array {
        $types = array_keys($this->nombres);
        foreach($this->flottesDuDepart() as $flotte){
            $types = array_merge($types, array_keys($flotte->composition()));
        }
        return $types;
    }

    private static function duVaisseau(Joueur $joueur, int $planete, int $idVaisseau): ?Depart {
        $query = "SELECT id, type, nom FROM vaisseau WHERE id=? AND id_joueur=? AND nom IS NOT NULL";
        $lignes = MyPDO::getInstance()->query($query,$idVaisseau,$joueur->id);
        if(count($lignes) === 0){
            return null;
        }
        return new Depart($joueur, $planete, $lignes[0]->nom, array($lignes[0]->type => 1), vaisseau: (int) $lignes[0]->id);
    }

    // Aboard, he leaves with what carries him; on the ground, he takes a transport first.
    private static function duPerso(Joueur $joueur, int $planete, Perso $perso): ?Depart {
        if(!$perso->embarque){
            return new Depart($joueur, $planete, $perso->nom, array(Vaisseau::TRANSPORT_PERSO => 1), perso: $perso);
        }
        return $perso->peutDescendre() ? self::lire($joueur, $perso->ordreDuVoyage()) : null;
    }

    // How long the trip takes, or why it cannot be made.
    public function apercu(Planete $destination): array {
        $refus = $this->refus($destination);
        if($refus !== null){
            return array('refus' => $refus);
        }
        return array('secondes' => Vaisseau::dureeDuGroupe($this->joueur, new Planete($this->planete), $destination, $this->nombres, array(), $this->flottesDuDepart()));
    }

    public function lancer(Planete $destination): ?string {
        $refus = $this->refus($destination);
        if($refus !== null){
            return $refus;
        }
        if($this->perso !== null){
            $erreur = $this->perso->embarquer();
            return $erreur ?? self::lire($this->joueur, $this->perso->ordreDuVoyage())->lancer($destination);
        }
        $vaisseaux = $this->vaisseau === null ? array() : array($this->vaisseau);
        return Vaisseau::ordonner($this->joueur, new Planete($this->planete), $destination, $this->nombresSansNom(), $this->flottesDuDepart(), $vaisseaux);
    }

    private function refus(Planete $destination): ?string {
        $refus = $this->perso?->refusDEmbarquer();
        return $refus ?? Vaisseau::refus($this->joueur, new Planete($this->planete), $destination, $this->nombresSansNom(), $this->flottesDuDepart());
    }

    // A ship that has a name leaves by its number, not by its type.
    private function nombresSansNom(): array {
        return $this->vaisseau === null ? $this->nombres : array();
    }

    private function flottesDuDepart(): array {
        return array_map(fn(int $id): Flotte => new Flotte($id), $this->flottes);
    }

}
