
<?php

class Absence {

    private $id;
    private $dateDebut;
    private $dateFin;
    private $justifiee;
    private $decision;
    private $employe_id;

    
    public function __construct(
        $id,
        $dateDebut,
        $dateFin,
        $justifiee,
        $decision,
        $employe_id
    ) {
        $this->id = $id;
        $this->dateDebut = $dateDebut;
        $this->dateFin = $dateFin;
        $this->justifiee = $justifiee;
        $this->decision = $decision;
        $this->employe_id = $employe_id;
    }

  
    public function setId($id) {
        $this->id = $id;
    }

    public function setDateDebut($dateDebut) {
        $this->dateDebut = $dateDebut;
    }

    public function setDateFin($dateFin) {
        $this->dateFin = $dateFin;
    }

    public function setJustifiee($justifiee) {
        $this->justifiee = $justifiee;
    }

    public function setDecision($decision) {
        $this->decision = $decision;
    }

    public function setEmployeId($employe_id) {
        $this->employe_id = $employe_id;
    }

    
    public function getId() {
        return $this->id;
    }

    public function getDateDebut() {
        return $this->dateDebut;
    }

    public function getDateFin() {
        return $this->dateFin;
    }

    public function getJustifiee() {
        return $this->justifiee;
    }

    public function getDecision() {
        return $this->decision;
    }

    public function getEmployeId() {
        return $this->employe_id;
    }
}
