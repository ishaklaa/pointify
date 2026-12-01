
<?php

class ReposConge {
    private $id;
    private $type;
    private $dateDebut;
    private $dateFin;
    private $statut;
    private $employe_id;

    public function __construct(
        $id,
        $type,
        $dateDebut,
        $dateFin,
        $statut,
        $employe_id
    ) {
        $this->id = $id;
        $this->type = $type;
        $this->dateDebut = $dateDebut;
        $this->dateFin = $dateFin;
        $this->statut = $statut;
        $this->employe_id = $employe_id;
    }

    public function setId($id) {
        $this->id = $id;
    }

    public function setType($type) {
        $this->type = $type;
    }

    public function setDateDebut($dateDebut) {
        $this->dateDebut = $dateDebut;
    }

    public function setDateFin($dateFin) {
        $this->dateFin = $dateFin;
    }

    public function setStatut($statut) {
        $this->statut = $statut;
    }

    public function setEmployeId($employe_id) {
        $this->employe_id = $employe_id;
    }

    public function getId() {
        return $this->id;
    }

    public function getType() {
        return $this->type;
    }

    public function getDateDebut() {
        return $this->dateDebut;
    }

    public function getDateFin() {
        return $this->dateFin;
    }

    public function getStatut() {
        return $this->statut;
    }

    public function getEmployeId() {
        return $this->employe_id;
    }
}
