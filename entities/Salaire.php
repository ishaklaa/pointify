
<?php

class Salaire {
    private $id;
    private $montantBase;
    private $devise;
    private $dateEffet;
    private $employe_id;

    public function __construct(
        $id,
        $montantBase,
        $devise,
        $dateEffet,
        $employe_id
    ) {
        $this->id = $id;
        $this->montantBase = $montantBase;
        $this->devise = $devise;
        $this->dateEffet = $dateEffet;
        $this->employe_id = $employe_id;
    }

    public function setId($id) {
        $this->id = $id;
    }

    public function setMontantBase($montantBase) {
        $this->montantBase = $montantBase;
    }

    public function setDevise($devise) {
        $this->devise = $devise;
    }

    public function setDateEffet($dateEffet) {
        $this->dateEffet = $dateEffet;
    }

    public function setEmployeId($employe_id) {
        $this->employe_id = $employe_id;
    }

    public function getId() {
        return $this->id;
    }

    public function getMontantBase() {
        return $this->montantBase;
    }

    public function getDevise() {
        return $this->devise;
    }

    public function getDateEffet() {
        return $this->dateEffet;
    }

    public function getEmployeId() {
        return $this->employe_id;
    }
}
