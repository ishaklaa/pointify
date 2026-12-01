
<?php

class Entreprise {
    private $id;
    private $nom;
    private $statut;
    private $toleranceRetardMin;
    private $precisionMaxM;
    private $fuseauHoraire;

    public function __construct(
        $id,
        $nom,
        $statut,
        $toleranceRetardMin,
        $precisionMaxM,
        $fuseauHoraire
    ) {
        $this->id = $id;
        $this->nom = $nom;
        $this->statut = $statut;
        $this->toleranceRetardMin = $toleranceRetardMin;
        $this->precisionMaxM = $precisionMaxM;
        $this->fuseauHoraire = $fuseauHoraire;
    }

    public function setId($id) {
        $this->id = $id;
    }

    public function setNom($nom) {
        $this->nom = $nom;
    }

    public function setStatut($statut) {
        $this->statut = $statut;
    }

    public function setToleranceRetardMin($toleranceRetardMin) {
        $this->toleranceRetardMin = $toleranceRetardMin;
    }

    public function setPrecisionMaxM($precisionMaxM) {
        $this->precisionMaxM = $precisionMaxM;
    }

    public function setFuseauHoraire($fuseauHoraire) {
        $this->fuseauHoraire = $fuseauHoraire;
    }

    public function getId() {
        return $this->id;
    }

    public function getNom() {
        return $this->nom;
    }

    public function getStatut() {
        return $this->statut;
    }

    public function getToleranceRetardMin() {
        return $this->toleranceRetardMin;
    }

    public function getPrecisionMaxM() {
        return $this->precisionMaxM;
    }

    public function getFuseauHoraire() {
        return $this->fuseauHoraire;
    }
}
