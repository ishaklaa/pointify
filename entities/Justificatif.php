
<?php

class Justificatif {
    private $id;
    private $nomFichier;
    private $chemin;
    private $dateDepot;
    private $absence_id;

    public function __construct(
        $id,
        $nomFichier,
        $chemin,
        $dateDepot,
        $absence_id
    ) {
        $this->id = $id;
        $this->nomFichier = $nomFichier;
        $this->chemin = $chemin;
        $this->dateDepot = $dateDepot;
        $this->absence_id = $absence_id;
    }

    public function setId($id) {
        $this->id = $id;
    }

    public function setNomFichier($nomFichier) {
        $this->nomFichier = $nomFichier;
    }

    public function setChemin($chemin) {
        $this->chemin = $chemin;
    }

    public function setDateDepot($dateDepot) {
        $this->dateDepot = $dateDepot;
    }

    public function setAbsenceId($absence_id) {
        $this->absence_id = $absence_id;
    }

    public function getId() {
        return $this->id;
    }

    public function getNomFichier() {
        return $this->nomFichier;
    }

    public function getChemin() {
        return $this->chemin;
    }

    public function getDateDepot() {
        return $this->dateDepot;
    }

    public function getAbsenceId() {
        return $this->absence_id;
    }
}
