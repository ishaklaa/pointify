
<?php

class SoldeConge {
    private $id;
    private $annee;
    private $joursAcquis;
    private $joursPris;
    private $employe_id;

    public function __construct(
        $id,
        $annee,
        $joursAcquis,
        $joursPris,
        $employe_id
    ) {
        $this->id = $id;
        $this->annee = $annee;
        $this->joursAcquis = $joursAcquis;
        $this->joursPris = $joursPris;
        $this->employe_id = $employe_id;
    }

    public function setId($id) {
        $this->id = $id;
    }

    public function setAnnee($annee) {
        $this->annee = $annee;
    }

    public function setJoursAcquis($joursAcquis) {
        $this->joursAcquis = $joursAcquis;
    }

    public function setJoursPris($joursPris) {
        $this->joursPris = $joursPris;
    }

    public function setEmployeId($employe_id) {
        $this->employe_id = $employe_id;
    }

    public function getId() {
        return $this->id;
    }

    public function getAnnee() {
        return $this->annee;
    }

    public function getJoursAcquis() {
        return $this->joursAcquis;
    }

    public function getJoursPris() {
        return $this->joursPris;
    }

    public function getEmployeId() {
        return $this->employe_id;
    }
}
