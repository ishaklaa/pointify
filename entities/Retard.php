
<?php

class Retard {
    private $id;
    private $date;
    private $dureeMin;
    private $justification;
    private $employe_id;
    

    public function __construct(
        $id,
        $date,
        $dureeMin,
        $justification,
        $employe_id,
        
    ) {
        $this->id = $id;
        $this->date = $date;
        $this->dureeMin = $dureeMin;
        $this->justification = $justification;
        $this->employe_id = $employe_id;
        
    }

    public function setId($id) {
        $this->id = $id;
    }

    public function setDate($date) {
        $this->date = $date;
    }

    public function setDureeMin($dureeMin) {
        $this->dureeMin = $dureeMin;
    }

    public function setJustification($justification) {
        $this->justification = $justification;
    }

    public function setEmployeId($employe_id) {
        $this->employe_id = $employe_id;
    }

   

    public function getId() {
        return $this->id;
    }

    public function getDate() {
        return $this->date;
    }

    public function getDureeMin() {
        return $this->dureeMin;
    }

    public function getJustification() {
        return $this->justification;
    }

    public function getEmployeId() {
        return $this->employe_id;
    }

    
}
